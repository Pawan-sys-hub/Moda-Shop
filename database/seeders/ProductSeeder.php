<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure categories exist
        $men         = Category::firstOrCreate(['slug' => 'men'],         ['name' => 'Men']);
        $women       = Category::firstOrCreate(['slug' => 'women'],       ['name' => 'Women']);
        $accessories = Category::firstOrCreate(['slug' => 'accessories'], ['name' => 'Accessories']);

        $this->seedMen($men->id);
        $this->seedWomen($women->id);
        $this->seedAccessories($accessories->id);
    }

    private function seedMen(int $catId): void
    {
        // First 6 use locally-generated images (asset paths served from public/)
        $menProducts = [
            ['name' => 'Classic Navy Dress Shirt',     'price' => 2499, 'image' => 'images/products/men/navy-shirt.png',     'featured' => true],
            ['name' => 'Slim Black Chinos',            'price' => 2999, 'image' => 'images/products/men/black-chinos.png',   'featured' => false],
            ['name' => 'White Linen Casual Shirt',     'price' => 1999, 'image' => 'images/products/men/white-linen-shirt.png', 'featured' => false],
            ['name' => 'Beige Classic Chinos',         'price' => 2799, 'image' => 'images/products/men/beige-chinos.png',   'featured' => true],
            ['name' => 'Dark Grey Wool Blazer',        'price' => 6999, 'image' => 'images/products/men/grey-blazer.png',    'featured' => false],
            ['name' => 'Slim Black Polo Shirt',        'price' => 1799, 'image' => 'images/products/men/black-polo.png',     'featured' => false],
            // Remaining 4 use curated fashion Unsplash images
            ['name' => 'Olive Bomber Jacket',          'price' => 5499, 'image' => 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=600&q=80', 'featured' => false],
            ['name' => 'Dark Grey Slim Joggers',       'price' => 2299, 'image' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?w=600&q=80', 'featured' => false],
            ['name' => 'Navy Striped Crew-Neck Tee',   'price' => 1299, 'image' => 'https://images.unsplash.com/photo-1576566588028-4147f3842f27?w=600&q=80', 'featured' => true],
            ['name' => 'Charcoal Premium Hoodie',      'price' => 3299, 'image' => 'https://images.unsplash.com/photo-1556821840-3a63f15732ce?w=600&q=80', 'featured' => false],
        ];

        foreach ($menProducts as $i => $p) {
            $existing = Product::where('slug', Str::slug($p['name']) . '-men')->first();
            if ($existing) continue;
            Product::create([
                'category_id' => $catId,
                'name'        => $p['name'],
                'slug'        => Str::slug($p['name']) . '-men',
                'description' => 'Premium quality ' . $p['name'] . ' crafted for everyday elegance. Made from finest materials with meticulous attention to detail.',
                'price'       => $p['price'],
                'stock'       => rand(10, 80),
                'image'       => $p['image'],
                'is_featured' => $p['featured'],
            ]);
        }
    }

    private function seedWomen(int $catId): void
    {
        $items = [
            ['name' => 'Floral Wrap Midi Dress',        'price' => 3499, 'image' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=600&q=80', 'featured' => true],
            ['name' => 'Structured Black Blazer',       'price' => 5999, 'image' => 'https://images.unsplash.com/photo-1580651315530-69c8e0026377?w=600&q=80', 'featured' => false],
            ['name' => 'High-Rise Skinny Jeans',        'price' => 2999, 'image' => 'https://images.unsplash.com/photo-1541099649105-f69ad21f3246?w=600&q=80', 'featured' => false],
            ['name' => 'Satin Slip Dress',              'price' => 4299, 'image' => 'https://images.unsplash.com/photo-1539109136881-3be0616acf4b?w=600&q=80', 'featured' => true],
            ['name' => 'Off-Shoulder Ruched Blouse',    'price' => 2199, 'image' => 'https://images.unsplash.com/photo-1485230895905-ec40ba36b9bc?w=600&q=80', 'featured' => false],
            ['name' => 'Ribbed Knit Bodycon Dress',     'price' => 3199, 'image' => 'https://images.unsplash.com/photo-1566206091558-7f218b696731?w=600&q=80', 'featured' => false],
            ['name' => 'Wide-Leg Linen Trousers',       'price' => 2699, 'image' => 'https://images.unsplash.com/photo-1509631179647-0177331693ae?w=600&q=80', 'featured' => false],
            ['name' => 'Cropped Denim Jacket',          'price' => 3799, 'image' => 'https://images.unsplash.com/photo-1551698618-1dfe5d97d256?w=600&q=80', 'featured' => false],
            ['name' => 'Flared Floral Midi Skirt',      'price' => 2499, 'image' => 'https://images.unsplash.com/photo-1583496661160-fb5886a0aaaa?w=600&q=80', 'featured' => true],
            ['name' => 'Velvet Evening Dress',          'price' => 7499, 'image' => 'https://images.unsplash.com/photo-1568252542512-9fe8fe9c87bb?w=600&q=80', 'featured' => false],
        ];

        foreach ($items as $p) {
            $existing = Product::where('slug', Str::slug($p['name']) . '-women')->first();
            if ($existing) continue;
            Product::create([
                'category_id' => $catId,
                'name'        => $p['name'],
                'slug'        => Str::slug($p['name']) . '-women',
                'description' => 'Premium quality ' . $p['name'] . ' designed for the modern woman. Versatile, elegant, and made to impress.',
                'price'       => $p['price'],
                'stock'       => rand(10, 60),
                'image'       => $p['image'],
                'is_featured' => $p['featured'],
            ]);
        }
    }

    private function seedAccessories(int $catId): void
    {
        $items = [
            ['name' => 'Leather Bifold Wallet',        'price' => 1599, 'image' => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=600&q=80', 'featured' => false],
            ['name' => 'Canvas Tote Bag',              'price' => 1999, 'image' => 'https://images.unsplash.com/photo-1590874103328-eac38a683ce7?w=600&q=80', 'featured' => false],
            ['name' => 'Classic Leather Belt',         'price' => 1299, 'image' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=600&q=80', 'featured' => false],
            ['name' => 'Silk Printed Scarf',           'price' => 2199, 'image' => 'https://images.unsplash.com/photo-1601370690183-1c7796ecec61?w=600&q=80', 'featured' => true],
            ['name' => 'Silver Chain Necklace',        'price' => 2999, 'image' => 'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=600&q=80', 'featured' => false],
            ['name' => 'Gold Hoop Earrings',           'price' => 1899, 'image' => 'https://images.unsplash.com/photo-1573408301185-9519f94249c8?w=600&q=80', 'featured' => false],
            ['name' => 'Aviator Sunglasses',           'price' => 3499, 'image' => 'https://images.unsplash.com/photo-1473496169904-658ba7574b0d?w=600&q=80', 'featured' => false],
            ['name' => 'Structured Leather Handbag',   'price' => 8999, 'image' => 'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?w=600&q=80', 'featured' => true],
            ['name' => 'Monogram Wool Beanie',         'price' => 1099, 'image' => 'https://images.unsplash.com/photo-1576872381149-7847515ce5d8?w=600&q=80', 'featured' => false],
            ['name' => 'Leather Card Holder',          'price' => 899,  'image' => 'https://images.unsplash.com/photo-1627123424574-724758594e93?w=600&q=80', 'featured' => false],
        ];

        foreach ($items as $p) {
            $existing = Product::where('slug', Str::slug($p['name']) . '-acc')->first();
            if ($existing) continue;
            Product::create([
                'category_id' => $catId,
                'name'        => $p['name'],
                'slug'        => Str::slug($p['name']) . '-acc',
                'description' => 'Premium ' . $p['name'] . ' — the perfect finishing touch to any outfit. Crafted with care and built to last.',
                'price'       => $p['price'],
                'stock'       => rand(15, 100),
                'image'       => $p['image'],
                'is_featured' => $p['featured'],
            ]);
        }
    }
}
