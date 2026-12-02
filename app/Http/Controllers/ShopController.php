<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    /**
     * Display the WikramaShop catalog / home page.
     */
    public function index(Request $request): View
    {
        $categories = Category::withCount('products')->get();

        $query = Product::with('category')->where('is_active', true);

        // Search filter (SQL Injection safe via Eloquent parameter binding)
        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($request->filled('category')) {
            $catSlug = $request->input('category');
            $query->whereHas('category', function ($q) use ($catSlug): void {
                $q->where('slug', $catSlug);
            });
        }

        // Sorting
        $sort = $request->input('sort', 'latest');
        if ($sort === 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($sort === 'price_desc') {
            $query->orderBy('price', 'desc');
        } else {
            $query->latest();
        }

        $products = $query->paginate(12)->withQueryString();

        // Top promotional banners (matching Figma hero section)
        $promos = [
            [
                'title' => 'Lip & Glow Series',
                'subtitle' => 'Rangkaian produk perawatan dan riasan',
                'tag' => 'PERSONAL CARE',
                'image' => asset('images/promos/lip-glow.webp'),
            ],
            [
                'title' => 'Merchandise Resmi Wikrama',
                'subtitle' => 'Lanyard, Tumbler & Kriya Siswa',
                'tag' => 'OFFICIAL MERCH',
                'image' => asset('images/promos/merchandise.webp'),
            ],
            [
                'title' => 'Seragam & Perlengkapan Belajar',
                'subtitle' => 'Batik Wikrama & Tas Sekolah Siap Pakai',
                'tag' => 'BACK TO SCHOOL',
                'image' => asset('images/promos/seragam.webp'),
            ],
        ];

        $currentCategory = $request->input('category');
        $searchQuery = $request->input('search');

        return view('shop.index', compact('categories', 'products', 'promos', 'currentCategory', 'searchQuery'));
    }

    /**
     * Menampilkan detail satu produk.
     */
    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        $product->load('category');
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->take(4)
            ->get();

        return view('shop.show', compact('product', 'relatedProducts'));
    }
}

