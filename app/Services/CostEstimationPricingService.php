<?php

namespace App\Services;


use App\Models\PriceItem;
use Exception;

class CostEstimationPricingService
{
    public function calculate(array $aiItems): array
    {
        $result = [];
        $unmatchedItems = [];

        foreach ($aiItems as $item) {
            $name = trim($item['name']);
            $category = $item['category'] ?? null;
            $quality = $item['quality'] ?? null;
            $quantity = (float) $item['quantity'];

            if ($quantity <= 0) {
                continue;
            }

            // Get active, specific products only.
            $query = PriceItem::where('is_active', true)
                ->where('is_fallback', false);

            if ($category) {
                $query->where('category', $category);
            }

            $candidates = $query->get();

            // 1. Exact product name match.
            $priceItem = $candidates->first(function ($candidate) use ($name) {
                return mb_strtolower(trim($candidate->name))
                    === mb_strtolower($name);
            });

            // 2. Search alternative names stored in keywords.
            if (!$priceItem) {
                $priceItem = $candidates->first(
                    function ($candidate) use ($name) {
                        $keywords = $candidate->keywords ?? [];

                        if (!is_array($keywords)) {
                            return false;
                        }

                        foreach ($keywords as $keyword) {
                            if (
                                mb_strtolower(trim($keyword))
                                === mb_strtolower($name)
                            ) {
                                return true;
                            }
                        }

                        return false;
                    }
                );
            }

            // 3. Prefer the requested quality when available.
            if ($priceItem && $quality) {
                $qualityMatch = $candidates->first(
                    function ($candidate) use ($priceItem, $quality) {
                        return $candidate->id === $priceItem->id
                            && $candidate->quality === $quality;
                    }
                );

                if (!$qualityMatch) {
                    $qualityMatch = $candidates->first(
                        function ($candidate) use ($priceItem, $quality) {
                            return mb_strtolower(trim($candidate->name))
                                === mb_strtolower(trim($priceItem->name))
                                && $candidate->quality === $quality;
                        }
                    );
                }

                if ($qualityMatch) {
                    $priceItem = $qualityMatch;
                }
            }

            $isFallback = false;

            // 4. Use generic category price only if no product matched.
            if (!$priceItem && $category) {
                $priceItem = PriceItem::where('is_active', true)
                    ->where('is_fallback', true)
                    ->where('category', $category)
                    ->first();

                $isFallback = $priceItem !== null;
            }

            // 5. Never invent a price.
            if (!$priceItem) {
                $unmatchedItems[] = [
                    'name' => $name,
                    'category' => $category,
                ];

                continue;
            }

            $minUnitPrice = (float) $priceItem->min_price;
            $maxUnitPrice = (float) $priceItem->max_price;

            $result[] = [
                'price_item_id' => $priceItem->id,
                'name' => $priceItem->name,
                'name_ar' => $priceItem->name_ar ?? $priceItem->name,
                'category' => $priceItem->category,
                'category_ar' => $priceItem->category_ar ?? $priceItem->category,
                'unit' => $priceItem->unit,
                'quantity' => $quantity,
                'min_unit_price' => $minUnitPrice,
                'max_unit_price' => $maxUnitPrice,
                'min_total_price' => round(
                    $minUnitPrice * $quantity,
                    2
                ),
                'max_total_price' => round(
                    $maxUnitPrice * $quantity,
                    2
                ),
                'is_fallback' => $isFallback,
            ];
        }

        if (empty($result)) {
            throw new Exception(
                'No matching prices were found for the requested items.'
            );
        }

        return [
            'items' => $result,
            'unmatched_items' => $unmatchedItems,
            'min_total' => round(
                array_sum(array_column($result, 'min_total_price')),
                2
            ),
            'max_total' => round(
                array_sum(array_column($result, 'max_total_price')),
                2
            ),
        ];
    }
}
