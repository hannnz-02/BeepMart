<?php

namespace App\Controllers;

class Product extends BaseController
{
    private function getProducts()
    {
        return [
            [
                'parent_asin' => 'B0BEAUTY001',
                'title' => 'Hydrating Facial Cleanser',
                'main_category' => 'All Beauty',
                'categories' => ['Beauty', 'Skin Care', 'Cleansers'],
                'description' => 'Gentle facial cleanser to help clean the skin while maintaining moisture.',
                'features' => [
                    'Gentle cleansing formula',
                    'Helps maintain skin moisture',
                    'Suitable for daily use'
                ],
                'price' => 12.99,
                'average_rating' => 4.5,
                'rating_number' => 1250,
                'images' => [
                    'https://images.unsplash.com/photo-1556228720-195a672e8a03?w=700'
                ],
                'store' => 'Beauty Essentials'
            ],
            [
                'parent_asin' => 'B0BEAUTY002',
                'title' => 'Vitamin C Face Serum',
                'main_category' => 'All Beauty',
                'categories' => ['Beauty', 'Skin Care', 'Serums'],
                'description' => 'A lightweight facial serum designed for everyday skincare routines.',
                'features' => [
                    'Lightweight texture',
                    'Vitamin C formula',
                    'Daily skincare use'
                ],
                'price' => 18.50,
                'average_rating' => 4.7,
                'rating_number' => 980,
                'images' => [
                    'https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?w=700'
                ],
                'store' => 'Glow Beauty'
            ],
            [
                'parent_asin' => 'B0BEAUTY003',
                'title' => 'Daily Moisturizing Cream',
                'main_category' => 'All Beauty',
                'categories' => ['Beauty', 'Skin Care', 'Moisturizers'],
                'description' => 'Moisturizing cream for daily facial skincare.',
                'features' => [
                    'Moisturizing formula',
                    'Cream texture',
                    'Daily application'
                ],
                'price' => 15.00,
                'average_rating' => 4.6,
                'rating_number' => 760,
                'images' => [
                    'https://images.unsplash.com/photo-1601049541289-9b1b7bbbfe19?w=700'
                ],
                'store' => 'Skin Care Studio'
            ],
            [
                'parent_asin' => 'B0BEAUTY004',
                'title' => 'Matte Liquid Lipstick',
                'main_category' => 'All Beauty',
                'categories' => ['Beauty', 'Makeup', 'Lip Color'],
                'description' => 'Liquid lipstick with a smooth matte finish.',
                'features' => [
                    'Matte finish',
                    'Liquid formula',
                    'Smooth application'
                ],
                'price' => 9.99,
                'average_rating' => 4.3,
                'rating_number' => 540,
                'images' => [
                    'https://images.unsplash.com/photo-1586495777744-4413f21062fa?w=700'
                ],
                'store' => 'Color Beauty'
            ],
            [
                'parent_asin' => 'B0BEAUTY005',
                'title' => 'Volumizing Mascara',
                'main_category' => 'All Beauty',
                'categories' => ['Beauty', 'Makeup', 'Eye Makeup'],
                'description' => 'Mascara designed to enhance the appearance of eyelashes.',
                'features' => [
                    'Volumizing effect',
                    'Easy application',
                    'Eye makeup product'
                ],
                'price' => 11.50,
                'average_rating' => 4.4,
                'rating_number' => 620,
                'images' => [
                    'https://images.unsplash.com/photo-1512496015851-a90fb38ba796?w=700'
                ],
                'store' => 'Beauty Essentials'
            ],
            [
                'parent_asin' => 'B0BEAUTY006',
                'title' => 'Nourishing Hair Shampoo',
                'main_category' => 'All Beauty',
                'categories' => ['Beauty', 'Hair Care', 'Shampoo'],
                'description' => 'Hair shampoo for regular hair cleansing.',
                'features' => [
                    'Hair cleansing',
                    'Nourishing formula',
                    'Regular hair care'
                ],
                'price' => 13.75,
                'average_rating' => 4.2,
                'rating_number' => 430,
                'images' => [
                    'https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?w=700'
                ],
                'store' => 'Hair Care Lab'
            ],
            [
                'parent_asin' => 'B0BEAUTY007',
                'title' => 'Body Moisturizing Lotion',
                'main_category' => 'All Beauty',
                'categories' => ['Beauty', 'Body Care', 'Lotions'],
                'description' => 'Body lotion for everyday skin moisturizing.',
                'features' => [
                    'Moisturizing formula',
                    'Body care product',
                    'Daily application'
                ],
                'price' => 14.25,
                'average_rating' => 4.5,
                'rating_number' => 870,
                'images' => [
                    'https://images.unsplash.com/photo-1601049541289-9b1b7bbbfe19?w=700'
                ],
                'store' => 'Daily Beauty'
            ],
            [
                'parent_asin' => 'B0BEAUTY008',
                'title' => 'Facial Sunscreen SPF 50',
                'main_category' => 'All Beauty',
                'categories' => ['Beauty', 'Skin Care', 'Sunscreen'],
                'description' => 'Facial sunscreen for daily sun protection routines.',
                'features' => [
                    'SPF 50',
                    'Facial sunscreen',
                    'Daily sun protection'
                ],
                'price' => 16.99,
                'average_rating' => 4.8,
                'rating_number' => 1450,
                'images' => [
                    'https://images.unsplash.com/photo-1556229010-6c3f2c9ca5f8?w=700'
                ],
                'store' => 'Sun Care Beauty'
            ]
        ];
    }

    private function getApiData($endpoint)
    {
        $client = \Config\Services::curlrequest();

        try {
            $response = $client->get(
                rtrim(config('Api')->baseUrl, '/') . '/' . ltrim($endpoint, '/'),
                [
                    'headers' => [
                        'Accept' => 'application/json'
                    ],
                    'timeout' => 10
                ]
            );

            return json_decode($response->getBody(), true);

        } catch (\Throwable $e) {
            log_message(
                'error',
                'BeepMart API Error: ' . $e->getMessage()
            );

            return null;
        }
    }

    public function index()
    {
        return view('products', [
            'title' => 'Beauty Products - BeepMart',
            'products' => $this->getProducts()
        ]);
    }

    public function detail($parentAsin)
    {
        $products = $this->getProducts();
        $product = null;

        foreach ($products as $item) {
            if ($item['parent_asin'] === $parentAsin) {
                $product = $item;
                break;
            }
        }

        if (!$product) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $reviews = [
            [
                'user_id' => 'USER001',
                'parent_asin' => $parentAsin,
                'rating' => 5,
                'title' => 'Great product!',
                'text' => 'I really like this product. It works well for my daily beauty routine.',
                'timestamp' => '2026-11-20',
                'helpful_vote' => 24,
                'verified_purchase' => true
            ],
            [
                'user_id' => 'USER002',
                'parent_asin' => $parentAsin,
                'rating' => 4,
                'title' => 'Good quality',
                'text' => 'The quality is good and the product is easy to use.',
                'timestamp' => '2026-11-15',
                'helpful_vote' => 12,
                'verified_purchase' => true
            ],
            [
                'user_id' => 'USER003',
                'parent_asin' => $parentAsin,
                'rating' => 5,
                'title' => 'Worth trying',
                'text' => 'A nice addition to my beauty collection.',
                'timestamp' => '2026-11-10',
                'helpful_vote' => 8,
                'verified_purchase' => false
            ]
        ];

        $relatedProducts = array_filter($products, function ($item) use ($product) {
            return $item['parent_asin'] !== $product['parent_asin']
                && count(array_intersect(
                    $item['categories'],
                    $product['categories']
                )) > 0;
        });

        return view('product_detail', [
            'title' => $product['title'] . ' - BeepMart',
            'product' => $product,
            'relatedProducts' => $relatedProducts,
            'reviews' => $reviews
        ]);
    }

    public function profile()
    {
        $products = $this->getProducts();

        $customer = [
            'user_id' => 'USER001',
            'name' => 'Alya Putri',
            'email' => 'alya@example.com',
            'joined_date' => 'November 2026',
            'favorite_categories' => [
                'Skin Care',
                'Makeup',
                'Hair Care'
            ],
            'favorite_products' => [
                'B0BEAUTY001',
                'B0BEAUTY002',
                'B0BEAUTY008'
            ]
        ];

        $favoriteProducts = array_filter($products, function ($product) use ($customer) {
            return in_array(
                $product['parent_asin'],
                $customer['favorite_products']
            );
        });

        $activities = [
            [
                'activity' => 'Melihat produk',
                'product' => 'Volumizing Mascara',
                'date' => '10 Desember 2026'
            ],
            [
                'activity' => 'Melihat produk',
                'product' => 'Vitamin C Face Serum',
                'date' => '9 Desember 2026'
            ],
            [
                'activity' => 'Menambahkan ke favorit',
                'product' => 'Hydrating Facial Cleanser',
                'date' => '8 Desember 2026'
            ]
        ];

        return view('profile', [
            'title' => 'Profil Pelanggan - BeepMart',
            'customer' => $customer,
            'favoriteProducts' => $favoriteProducts,
            'activities' => $activities
        ]);
    }

    // HALAMAN PREFERENCES
    public function preferences()
    {
        $products = $this->getProducts();

        $savedPreferences = session()->get('user_preferences') ?? [
            'categories' => [],
            'brands' => [],
            'needs' => [],
            'priorities' => [],
            'minimum_rating' => 'any'
        ];

        $selectedCategories = $savedPreferences['categories'] ?? [];

        // Kategori berdasarkan pilihan onboarding
        $categoryStats = [];

        foreach ($selectedCategories as $category) {
            $categoryStats[$category] = 1;
        }

        // Statistik rating dari katalog dummy
        $ratingStats = [
            '4.5 - 5.0' => 0,
            '4.0 - 4.4' => 0,
            'Di bawah 4.0' => 0
        ];

        foreach ($products as $product) {
            $rating = $product['average_rating'];

            if ($rating >= 4.5) {
                $ratingStats['4.5 - 5.0']++;
            } elseif ($rating >= 4.0) {
                $ratingStats['4.0 - 4.4']++;
            } else {
                $ratingStats['Di bawah 4.0']++;
            }
        }

        // Produk yang sesuai kategori pilihan
        $favoriteProducts = array_filter(
            $products,
            function ($product) use ($selectedCategories) {
                return !empty(array_intersect(
                    $product['categories'],
                    $selectedCategories
                ));
            }
        );

        $customer = [
            'user_id' => 'USER001',
            'name' => 'Pelanggan BeepMart',
            'favorite_categories' => $categoryStats,
            'favorite_stores' => [],
            'favorite_products' => array_column(
                $favoriteProducts,
                'parent_asin'
            ),
            'needs' => $savedPreferences['needs'] ?? [],
            'priorities' => $savedPreferences['priorities'] ?? [],
            'minimum_rating' => $savedPreferences['minimum_rating'] ?? 'any'
        ];

        return view('preferences', [
            'title' => 'Analisis Preferensi Pelanggan - BeepMart',
            'customer' => $customer,
            'categoryStats' => $categoryStats,
            'storeStats' => [],
            'ratingStats' => $ratingStats,
            'favoriteProducts' => $favoriteProducts,
            'savedPreferences' => $savedPreferences
        ]);
    }

    // HALAMAN RECOMMENDATIONS
    public function recommendations()
    {
        $products = $this->getProducts();

        $savedPreferences = session()->get('user_preferences');

        if (!$savedPreferences) {
            $savedPreferences = [
                'categories' => [],
                'brands' => [],
                'needs' => [],
                'priorities' => [],
                'minimum_rating' => 'any'
            ];
        }

        $selectedCategories = $savedPreferences['categories'] ?? [];
        $minimumRating = $savedPreferences['minimum_rating'] ?? 'any';

        $ratingLimit = $minimumRating === 'any'
            ? 0
            : (float) $minimumRating;

        $preferences = [
            'favorite_categories' => $selectedCategories,
            'favorite_store' => null,
            'preferred_rating' => $ratingLimit,
            'needs' => $savedPreferences['needs'] ?? [],
            'priorities' => $savedPreferences['priorities'] ?? []
        ];

        // Rekomendasi berdasarkan preferensi pengguna
        $recommendedProducts = [];

        foreach ($products as $product) {
            $matchedCategories = array_intersect(
                $product['categories'],
                $selectedCategories
            );

            if (
                !empty($selectedCategories) &&
                empty($matchedCategories)
            ) {
                continue;
            }

            if ($product['average_rating'] < $ratingLimit) {
                continue;
            }

            $reasons = [];

            if (!empty($matchedCategories)) {
                $reasons[] = 'Sesuai dengan kategori yang kamu sukai';
            }

            if ($product['average_rating'] >= 4.0) {
                $reasons[] = 'Memiliki rating pelanggan yang tinggi';
            }

            if (!empty($reasons)) {
                $product['recommendation_reasons'] = $reasons;
                $recommendedProducts[] = $product;
            }
        }

        // Gunakan API jika tersedia
        $apiResult = $this->getApiData('/recommendations');

        if (
            is_array($apiResult) &&
            ($apiResult['success'] ?? false) === true &&
            isset($apiResult['data']) &&
            is_array($apiResult['data'])
        ) {
            $recommendedProducts = $apiResult['data'];

            foreach ($recommendedProducts as &$product) {
                if (isset($product['reasons'])) {
                    $product['recommendation_reasons'] = $product['reasons'];
                }

                if (!isset($product['recommendation_reasons'])) {
                    $product['recommendation_reasons'] = [];
                }
            }

            unset($product);
        }

        // Produk populer dummy
        $popularProducts = $products;

        usort($popularProducts, function ($a, $b) {
            return $b['rating_number'] <=> $a['rating_number'];
        });

        // Produk serupa berdasarkan kategori pilihan
        $similarProducts = [];

        foreach ($products as $product) {
            if (
                empty($selectedCategories) ||
                !empty(array_intersect(
                    $product['categories'],
                    $selectedCategories
                ))
            ) {
                $similarProducts[] = $product;
            }
        }

        $frequentlyBoughtTogether = array_slice($products, 1, 3);

        return view('recommendations', [
            'title' => 'Rekomendasi Produk - BeepMart',
            'recommendedProducts' => $recommendedProducts,
            'popularProducts' => array_slice($popularProducts, 0, 4),
            'similarProducts' => array_slice($similarProducts, 0, 4),
            'frequentlyBoughtTogether' => $frequentlyBoughtTogether,
            'preferences' => $preferences
        ]);
    }

    // HALAMAN ONBOARDING / UPDATE PREFERENCES
    public function onboarding()
    {
        $existingPreferences = session()->get('user_preferences') ?? [];
        $isUpdate = !empty($existingPreferences);

        return view('onboarding', [
            'title' => $isUpdate
                ? 'Perbarui Preferensi - BeepMart'
                : 'Kenali Preferensimu - BeepMart',
            'existingPreferences' => $existingPreferences,
            'isUpdate' => $isUpdate
        ]);
    }

    // SIMPAN PREFERENSI
    public function savePreferences()
    {
        $categories = $this->request->getPost('categories') ?? [];
        $needs = $this->request->getPost('needs') ?? [];
        $priorities = $this->request->getPost('priorities') ?? [];
        $minimumRating = (string) (
            $this->request->getPost('minimum_rating') ?? 'any'
        );

        $categories = is_array($categories) ? $categories : [];
        $needs = is_array($needs) ? $needs : [];
        $priorities = is_array($priorities) ? $priorities : [];

        $allowedCategories = [
            'Skin Care',
            'Hair Care',
            'Makeup',
            'Beauty Tools',
            'Body Care',
            'Nail Care'
        ];

        $allowedNeeds = [
            'Perawatan wajah',
            'Perawatan rambut',
            'Makeup sehari-hari',
            'Perawatan tubuh',
            'Perawatan kuku'
        ];

        $allowedPriorities = [
            'Rating dan ulasan pelanggan',
            'Popularitas produk',
            'Merek produk',
            'Harga produk',
            'Kesesuaian dengan kebutuhan'
        ];

        $preferences = [
            'categories' => array_values(
                array_intersect($allowedCategories, $categories)
            ),

            'brands' => [],

            'needs' => array_values(
                array_intersect($allowedNeeds, $needs)
            ),

            'priorities' => array_values(
                array_intersect($allowedPriorities, $priorities)
            ),

            'minimum_rating' => in_array(
                $minimumRating,
                ['any', '3', '4', '4.5'],
                true
            ) ? $minimumRating : 'any'
        ];

        session()->set('user_preferences', $preferences);

        return redirect()->to('/preferences')
            ->with('success', 'Preferensimu berhasil diperbarui!');
    }
}
