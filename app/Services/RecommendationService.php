<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * "You may also like" — simple, explainable scoring (no AI needed).
 *
 * Each candidate product gets points:
 *   +3  same category                 (Men → Men)
 *   +3  for each shared name word    ("Slim Black Chinos" ↔ "Beige Classic Chinos" share "chinos")
 *   +2  price within 25%              (similar budget)
 *   +1  price within 50%
 *   +1  featured / best seller        (small boost for popular items)
 * The 4 highest scores are shown. Fast, free, and easy to explain.
 */
class RecommendationService
{
    // Common words that say nothing about the TYPE of product, so they don't count
    private const IGNORE_WORDS = [
        'the', 'and', 'with', 'for', 'classic', 'premium', 'slim', 'fit',
        'casual', 'formal', 'mini', 'set', 'style', 'new',
    ];

    public function forProduct(Product $product, int $limit = 4): Collection
    {
        $price = (float) $product->price;

        // 1. Pick candidates: in stock, not this product, and either the
        //    same category or a similar price (keeps the list small and fast).
        $candidates = Product::query()
            ->where('id', '!=', $product->id)
            ->where('stock', '>', 0)
            ->where(function ($q) use ($product, $price) {
                $q->where('category_id', $product->category_id)
                  ->orWhereBetween('price', [$price * 0.5, $price * 1.5]);
            })
            ->limit(100)
            ->get();

        // 2. Score every candidate
        $myWords = $this->nameWords($product->name);

        $scored = $candidates->map(function (Product $candidate) use ($product, $price, $myWords) {
            $score = 0;

            if ($candidate->category_id == $product->category_id) {
                $score += 3;
            }

            $shared = count(array_intersect($myWords, $this->nameWords($candidate->name)));
            $score += $shared * 3;

            if ($price > 0) {
                $difference = abs($candidate->price - $price) / $price; // 0.2 = 20% different
                if ($difference <= 0.25) {
                    $score += 2;
                } elseif ($difference <= 0.5) {
                    $score += 1;
                }
            }

            if ($candidate->is_featured) {
                $score += 1;
            }

            $candidate->score = $score; // temporary value, only used for sorting
            return $candidate;
        });

        // 3. Highest score first; if two are equal, the closer price wins
        return $scored
            ->sortBy([
                ['score', 'desc'],
                fn ($a, $b) => abs($a->price - $price) <=> abs($b->price - $price),
            ])
            ->take($limit)
            ->values();
    }

    /**
     * "Slim Black Chinos" → ['black', 'chino']
     */
    private function nameWords(string $name): array
    {
        return collect(preg_split('/[^a-z]+/', strtolower($name)))
            ->filter(fn ($w) => strlen($w) >= 3 && !in_array($w, self::IGNORE_WORDS))
            ->map(fn ($w) => Str::singular($w)) // "chinos"/"chino", "dresses"/"dress" count as the same word
            ->unique()
            ->values()
            ->all();
    }
}
