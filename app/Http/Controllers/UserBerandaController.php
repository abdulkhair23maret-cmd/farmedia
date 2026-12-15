<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductReview;
use App\Models\OrderItem;
use App\Models\AdSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;

class UserBerandaController extends Controller
{
    // Suggestion list: Sequential Search pada nama produk, maksimal 5 saran
    public function liveSearch(Request $request)
    {
        $q = $request->query('q');

        if (empty($q)) {
            return response()->json([]);
        }

        $allProducts = Product::select('id', 'nama_produk')->get();
        $suggestions = [];

        foreach ($allProducts as $product) {
            if (stripos($product->nama_produk, $q) !== false) {
                $suggestions[] = [
                    'id' => $product->id,
                    'nama_produk' => $product->nama_produk,
                ];
            }

            if (count($suggestions) >= 5) {
                break;
            }
        }

        return response()->json($suggestions);
    }

    public function index(Request $request)
    {
        $q = $request->query('q');
        $selectedCategory = $request->query('category');

        $productsQuery = Product::with('mitra')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews');

        if ($selectedCategory) {
            $productsQuery->where('kategori_produk', $selectedCategory);
        }

        $allProducts = $productsQuery->orderBy('created_at', 'desc')->get();

        // Sequential Search (Find All): nama, deskripsi, dan harga produk
        if (!empty($q)) {
            $filteredProducts = collect();

            foreach ($allProducts as $product) {
                if (
                    stripos($product->nama_produk, $q) !== false ||
                    stripos((string) $product->deskripsi_produk, $q) !== false ||
                    stripos((string) $product->harga, $q) !== false
                ) {
                    $filteredProducts->push($product);
                }
            }
        } else {
            $filteredProducts = $allProducts;
        }

        $perPage = 18;
        $page = Paginator::resolveCurrentPage('page');
        $paginatedItems = $filteredProducts->slice(($page - 1) * $perPage, $perPage)->values();

        $products = new LengthAwarePaginator(
            $paginatedItems,
            $filteredProducts->count(),
            $perPage,
            $page,
            [
                'path' => Paginator::resolveCurrentPath(),
                'query' => $request->query(),
            ]
        );

        $categories = Product::select('kategori_produk')
            ->whereNotNull('kategori_produk')
            ->where('kategori_produk', '!=', '')
            ->distinct()
            ->orderBy('kategori_produk')
            ->pluck('kategori_produk');

        $now = now();

        // Iklan beranda
        $homeAdProductIds = AdSubmission::where('status', 'active')
            ->where('placement', 'home')
            ->whereNotNull('start_at')
            ->whereNotNull('end_at')
            ->where('start_at', '<=', $now)
            ->where('end_at', '>=', $now)
            ->pluck('product_id')
            ->unique()
            ->values();

        $homeAds = Product::with('mitra')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->whereIn('id', $homeAdProductIds)
            ->get();

        // Iklan kategori
        $categoryAds = collect();

        if ($selectedCategory) {
            $catAdProductIds = AdSubmission::where('status', 'active')
                ->where('placement', 'category')
                ->where('target_kategori', $selectedCategory)
                ->whereNotNull('start_at')
                ->whereNotNull('end_at')
                ->where('start_at', '<=', $now)
                ->where('end_at', '>=', $now)
                ->pluck('product_id')
                ->unique()
                ->values();

            $categoryAds = Product::with('mitra')
                ->withAvg('reviews', 'rating')
                ->withCount('reviews')
                ->whereIn('id', $catAdProductIds)
                ->get();
        }

        return view('user.beranda', [
            'products'         => $products,
            'q'                => $q,
            'categories'       => $categories,
            'selectedCategory' => $selectedCategory,
            'homeAds'          => $homeAds,
            'categoryAds'      => $categoryAds,
        ]);
    }

    public function show(Product $product)
    {
        $product->load([
            'mitra',
            'reviews.user',
            'reviews',
        ]);

        $avgRating = round((float) $product->reviews()->avg('rating'), 1);
        $reviewsCount = (int) $product->reviews()->count();

        $canReview = false;

        if (Auth::check() && Auth::user()->role === 'user') {
            $userId = Auth::id();

            $hasPurchased = OrderItem::where('product_id', $product->id)
                ->whereHas('order', function ($q) use ($userId) {
                    $q->where('user_id', $userId)
                      ->where('status_order', 'selesai');
                })
                ->exists();

            $alreadyReviewed = ProductReview::where('product_id', $product->id)
                ->where('user_id', $userId)
                ->exists();

            $canReview = $hasPurchased && !$alreadyReviewed;
        }

        return view('user.produk.show', compact(
            'product',
            'avgRating',
            'reviewsCount',
            'canReview'
        ));
    }
}