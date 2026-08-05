<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Review;
use App\Models\ReturnRequest;
use App\Models\UserAddress;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $tab  = $request->get('tab', 'orders');

        $data = match ($tab) {
            'orders'    => ['orders' => Order::where('user_id', $user->id)
                                ->with(['items.product', 'shippingMethod'])
                                ->latest()->paginate(10, ['*'], 'orders_page')],
            'addresses' => ['addresses' => UserAddress::where('user_id', $user->id)->get()],
            'wishlist'  => ['wishlistItems' => Wishlist::where('user_id', $user->id)->with('product')->get()],
            'reviews'   => ['reviews' => Review::where('user_id', $user->id)->with('product')->latest()->get()],
            'returns'   => ['returnRequests' => ReturnRequest::where('user_id', $user->id)
                                ->with(['order', 'product'])->latest()->get()],
            default     => [],
        };

        return view('dashboard.index', array_merge(compact('user', 'tab'), $data));
    }

    // ─── Profile ──────────────────────────────────────────────────────────────

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name'    => 'required|string|max:100',
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
        ]);

        $user->update($validated);

        return back()->with('success', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|min:8|confirmed',
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Current password is incorrect.');
        }

        $user->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Password changed successfully.');
    }

    // ─── Addresses ────────────────────────────────────────────────────────────

    public function storeAddress(Request $request)
    {
        $validated = $request->validate([
            'label'      => 'required|in:home,work,other',
            'name'       => 'required|string|max:100',
            'phone'      => 'required|string|max:20',
            'address'    => 'required|string|max:255',
            'city'       => 'nullable|string|max:100',
            'is_default' => 'nullable|boolean',
        ]);

        if (!empty($validated['is_default'])) {
            UserAddress::where('user_id', Auth::id())->update(['is_default' => false]);
        }

        UserAddress::create(array_merge($validated, ['user_id' => Auth::id()]));

        return back()->with('success', 'Address saved.');
    }

    public function destroyAddress(UserAddress $address)
    {
        if ($address->user_id !== Auth::id()) abort(403);
        $address->delete();
        return back()->with('success', 'Address removed.');
    }
}
