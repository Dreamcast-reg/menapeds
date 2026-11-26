<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            $apiService = app(\App\Services\DreamcastApiService::class);
            $categoriesList = $apiService->getCategories();
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning("CategorySeeder: Failed to fetch categories from API, using fallback data. Error: " . $e->getMessage());
            $categoriesList = [];
        }

        $seededCount = 0;

        if (!empty($categoriesList)) {
            foreach ($categoriesList as $cat) {
                $parentId = $cat['id'] ?? $cat['category_id'] ?? null;
                $parentTitle = $cat['title'] ?? $cat['name'] ?? '';
                if ($parentId) {
                    try {
                        $subs = $apiService->getSubcategories($parentId);
                        if (!empty($subs)) {
                            foreach ($subs as $sub) {
                                $subId = $sub['id'] ?? $sub['category_id'] ?? null;
                                $title = $sub['title'] ?? $sub['name'] ?? '';
                                $slug = Str::slug(trim($parentTitle . ' ' . $title));
                                $dates = $sub['dates'] ?? [];

                                if ($subId) {
                                    $slugTakenByOther = Category::where('slug', $slug)
                                        ->where('category_id', '!=', (string) $subId)
                                        ->exists();
                                    if ($slugTakenByOther) {
                                        $slug .= '-' . $subId;
                                    }
                                }

                                if ($subId) {
                                    Category::updateOrCreate(
                                        ['category_id' => (string) $subId],
                                        [
                                            'parent_id' => (string) $parentId,
                                            'title' => $title,
                                            'slug' => $slug,
                                            'dates' => $dates,
                                        ]
                                    );
                                    $seededCount++;
                                }
                            }
                        }
                    } catch (\Exception $e) {
                        \Illuminate\Support\Facades\Log::warning("CategorySeeder: Failed to fetch subcategories for category ID {$parentId}. Error: " . $e->getMessage());
                    }
                }
            }
        }
    }
}
