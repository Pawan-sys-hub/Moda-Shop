<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use App\Models\Product;
use App\Models\Category;
use App\Models\Post;

class SitemapController extends Controller
{
    public function sitemap(): Response
    {
        $products   = Product::select('slug', 'updated_at')->get();
        $categories = Category::select('slug', 'updated_at')->get();
        $posts      = Post::published()->select('slug', 'published_at')->get();

        $content = view('sitemap.xml', compact('products', 'categories', 'posts'))->render();

        return response($content, 200)->header('Content-Type', 'application/xml');
    }

    public function robots(): Response
    {
        $content = implode("\n", [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin/',
            'Disallow: /cart',
            'Disallow: /checkout',
            '',
            'Sitemap: ' . url('/sitemap.xml'),
        ]);

        return response($content, 200)->header('Content-Type', 'text/plain');
    }
}
