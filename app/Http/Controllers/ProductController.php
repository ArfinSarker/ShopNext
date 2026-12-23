<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * RESTful Action: index (Section 4.4 Product Browsing)
     * Browse, search, filter, sort products
     */
    public function index(Request $request)
    {
        $category = $request->query('category');
        $search = $request->query('search');
        $sellerFilter = $request->query('seller');
        $scope = $request->query('scope');
        $sort = $request->query('sort', 'latest');
        $inStock = $request->query('in_stock');

        $query = Product::with(['seller:id,name,store_name,store_slug,store_logo', 'categoryModel:id,name,slug'])->latest();

        if ($scope === 'my' && Auth::check()) {
            $query->where('seller_id', Auth::id());
        } elseif ($sellerFilter) {
            $query->where(function ($q) use ($sellerFilter) {
                $q->where('seller_id', $sellerFilter)
                  ->orWhereHas('seller', function ($sq) use ($sellerFilter) {
                      $sq->where('store_slug', $sellerFilter);
                  });
            });
        }

        if ($category && $category !== 'All') {
            $query->category($category);
        }

        if ($search) {
            $query->search($search);
        }

        if ($inStock == '1') {
            $query->where('stock', '>', 0)->where('status', 'active');
        }

        // Sorting (Section 4.4 Item 5)
        match ($sort) {
            'price_low' => $query->reorder('price', 'asc'),
            'price_high' => $query->reorder('price', 'desc'),
            'rating' => $query->reorder('rating_avg', 'desc'),
            default => $query->reorder('created_at', 'desc'),
        };

        $products = $query->paginate(12)->withQueryString();

        $categories = Category::where('is_active', true)->get();
        if ($categories->isEmpty()) {
            $categories = Product::select('category')->distinct()->pluck('category')->map(function ($cat) {
                return (object) ['name' => $cat, 'slug' => Str::slug($cat)];
            });
        }

        $productStats = Product::selectRaw("COUNT(*) as total_count, SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) as active_count")->first();
        $totalCount = (int) ($productStats->total_count ?? 0);
        $activeCount = (int) ($productStats->active_count ?? 0);

        $response = response()->view('products.index', compact(
            'products',
            'categories',
            'category',
            'search',
            'scope',
            'sort',
            'totalCount',
            'activeCount'
        ));

        if (!Auth::check() && $scope !== 'my') {
            $response->headers->set('Cache-Control', 'public, max-age=60, stale-while-revalidate=120');
        }

        return $response;
    }

    /**
     * RESTful Action: create (Section 4.6 Product Management)
     */
    public function create()
    {
        if (!Auth::check() || (!Auth::user()->isSeller() && !Auth::user()->isAdmin())) {
            return redirect()->route('login')->with('error', 'Only verified sellers and admins can list products.');
        }

        $categories = Category::where('is_active', true)->get();
        $defaultCategories = $categories->pluck('name')->toArray();

        return view('products.create', compact('categories', 'defaultCategories'));
    }

    /**
     * RESTful Action: store
     */
    public function store(Request $request)
    {
        if (!Auth::check() || (!Auth::user()->isSeller() && !Auth::user()->isAdmin())) {
            abort(403, 'Unauthorized to add products.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'category' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'unit' => 'required|string|max:50',
            'sku' => 'nullable|string|max:100|unique:products,sku',
            'short_description' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'specifications' => 'nullable|string',
            'sizes' => 'nullable|string',
            'image_url' => 'nullable|string|max:1000',
            'gallery_urls' => 'nullable|string',
            'image_files' => 'nullable',
            'image_files.*' => 'nullable|file|mimes:jpeg,png,jpg,webp,gif,jfif,avif,svg|max:51200',
            'image_file' => 'nullable|file|mimes:jpeg,png,jpg,webp,gif,jfif,avif,svg|max:51200',
            'image' => 'nullable|file|mimes:jpeg,png,jpg,webp,gif,jfif,avif,svg|max:51200',
            'status' => 'required|in:active,draft,out_of_stock',
            'is_featured' => 'nullable|boolean',
        ], [
            'image_files.*.max' => 'Each uploaded image must not exceed 50MB.',
            'image_files.*.mimes' => 'Images must be in JPG, PNG, WebP, GIF, or AVIF format.',
            'image_files.*.file' => 'One of the selected files is invalid or corrupt.',
        ]);

        // Auto link or create Category if not exists
        $categoryName = trim($validated['category']);
        $categoryModel = Category::firstOrCreate(
            ['name' => $categoryName],
            [
                'slug' => Str::slug($categoryName),
                'icon' => '📦',
                'created_by' => Auth::id(),
                'is_active' => true,
            ]
        );
        $validated['category_id'] = $categoryModel->id;
        $validated['category'] = $categoryModel->name;

        $validated['seller_id'] = Auth::id();
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['cost_price'] = $request->cost_price ?? 0.00;

        // Process Direct Image Uploads and/or Image URLs
        $images = [];

        if ($request->hasFile('image_files')) {
            $files = $request->file('image_files');
            if (!is_array($files)) {
                $files = [$files];
            }
            foreach ($files as $file) {
                if ($file && $file->isValid()) {
                    $path = $file->store('products', 'public');
                    $images[] = '/storage/' . $path;
                }
            }
        }

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            if ($file && $file->isValid()) {
                $path = $file->store('products', 'public');
                $images[] = '/storage/' . $path;
            }
        }

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            if ($file && $file->isValid()) {
                $path = $file->store('products', 'public');
                $images[] = '/storage/' . $path;
            }
        }

        if ($request->filled('image_url')) {
            $urls = array_filter(array_map('trim', preg_split('/[\r\n,]+/', $request->input('image_url'))));
            foreach ($urls as $url) {
                if (filter_var($url, FILTER_VALIDATE_URL) || str_starts_with($url, '/storage/')) {
                    $images[] = $url;
                }
            }
        }

        if ($request->filled('gallery_urls')) {
            $urls = array_filter(array_map('trim', preg_split('/[\r\n,]+/', $request->input('gallery_urls'))));
            foreach ($urls as $url) {
                if (filter_var($url, FILTER_VALIDATE_URL) || str_starts_with($url, '/storage/')) {
                    $images[] = $url;
                }
            }
        }

        $images = array_values(array_unique(array_filter($images)));

        if (empty($images)) {
            $images = ['https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=800&auto=format&fit=crop&q=80'];
        }

        $validated['images'] = $images;
        $validated['image_url'] = $images[0];
        $validated['gallery_images'] = json_encode($images);

        $product = Product::create($validated);

        return redirect()->route('products.show', $product)
            ->with('success', "Product '{$product->name}' created successfully!");
    }

    /**
     * RESTful Action: show (Section 4.5 Product Details)
     */
    public function show(Product $product)
    {
        $product->load(['seller', 'categoryModel']);

        $sortedReviews = $product->reviews()
            ->with(['user', 'replies.user', 'reactions'])
            ->withCount(['replies', 'reactions'])
            ->get()
            ->sortByDesc(function ($rev) {
                return (($rev->replies_count + $rev->reactions_count) * 10000000000) + $rev->created_at->timestamp;
            })
            ->values();

        $topReview = $sortedReviews->first();
        $topHighlightedReviewId = ($topReview && ($topReview->replies_count + $topReview->reactions_count) > 0)
            ? $topReview->id
            : null;

        $relatedProducts = Product::where('category', $product->category)
            ->where('id', '!=', $product->id)
            ->where('status', 'active')
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'sortedReviews', 'topHighlightedReviewId', 'relatedProducts'));
    }

    /**
     * RESTful Action: edit
     */
    public function edit(Product $product)
    {
        if (Auth::id() !== $product->seller_id && !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized.');
        }

        $categories = Category::where('is_active', true)->get();

        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * RESTful Action: update
     */
    public function update(Request $request, Product $product)
    {
        if (Auth::id() !== $product->seller_id && !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'category' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'unit' => 'required|string|max:50',
            'sku' => 'nullable|string|max:100|unique:products,sku,' . $product->id,
            'short_description' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'specifications' => 'nullable|string',
            'sizes' => 'nullable|string',
            'image_url' => 'nullable|string|max:1000',
            'gallery_urls' => 'nullable|string',
            'image_files' => 'nullable',
            'image_files.*' => 'nullable|file|mimes:jpeg,png,jpg,webp,gif,jfif,avif,svg|max:51200',
            'image_file' => 'nullable|file|mimes:jpeg,png,jpg,webp,gif,jfif,avif,svg|max:51200',
            'image' => 'nullable|file|mimes:jpeg,png,jpg,webp,gif,jfif,avif,svg|max:51200',
            'status' => 'required|in:active,draft,out_of_stock',
            'is_featured' => 'nullable|boolean',
        ], [
            'image_files.*.max' => 'Each uploaded image must not exceed 50MB.',
            'image_files.*.mimes' => 'Images must be in JPG, PNG, WebP, GIF, or AVIF format.',
            'image_files.*.file' => 'One of the selected files is invalid or corrupt.',
        ]);

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['cost_price'] = $request->cost_price ?? $product->cost_price;

        // Process Direct Image Uploads and/or Image URLs
        $existingImages = $product->all_images;
        $newImages = [];

        if ($request->hasFile('image_files')) {
            $files = $request->file('image_files');
            if (!is_array($files)) {
                $files = [$files];
            }
            foreach ($files as $file) {
                if ($file && $file->isValid()) {
                    $path = $file->store('products', 'public');
                    $newImages[] = '/storage/' . $path;
                }
            }
        }

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            if ($file && $file->isValid()) {
                $path = $file->store('products', 'public');
                $newImages[] = '/storage/' . $path;
            }
        }

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            if ($file && $file->isValid()) {
                $path = $file->store('products', 'public');
                $newImages[] = '/storage/' . $path;
            }
        }

        if ($request->filled('image_url')) {
            $urls = array_filter(array_map('trim', preg_split('/[\r\n,]+/', $request->input('image_url'))));
            foreach ($urls as $url) {
                if (filter_var($url, FILTER_VALIDATE_URL) || str_starts_with($url, '/storage/')) {
                    $newImages[] = $url;
                }
            }
        }

        if ($request->filled('gallery_urls')) {
            $urls = array_filter(array_map('trim', preg_split('/[\r\n,]+/', $request->input('gallery_urls'))));
            foreach ($urls as $url) {
                if (filter_var($url, FILTER_VALIDATE_URL) || str_starts_with($url, '/storage/')) {
                    $newImages[] = $url;
                }
            }
        }

        if (!empty($newImages)) {
            $finalImages = array_values(array_unique(array_filter($newImages)));
        } elseif ($request->boolean('gallery_managed')) {
            $finalImages = [];
        } else {
            $finalImages = $existingImages;
        }

        $validated['images'] = $finalImages;
        $validated['image_url'] = $finalImages[0] ?? null;
        $validated['gallery_images'] = json_encode($finalImages);

        // Auto link or create Category if not exists
        $categoryName = trim($validated['category']);
        $categoryModel = Category::firstOrCreate(
            ['name' => $categoryName],
            [
                'slug' => Str::slug($categoryName),
                'icon' => '📦',
                'created_by' => Auth::id(),
                'is_active' => true,
            ]
        );
        $validated['category_id'] = $categoryModel->id;
        $validated['category'] = $categoryModel->name;

        $product->update($validated);

        return redirect()->route('products.show', $product)
            ->with('success', "Product '{$product->name}' updated successfully!");
    }

    /**
     * RESTful Action: destroy
     */
    public function destroy(Product $product)
    {
        if (Auth::id() !== $product->seller_id && !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized.');
        }

        $productName = $product->name;
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', "Product '{$productName}' deleted successfully.");
    }
}
