<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Category;
use App\Models\Brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'brand'])
            ->latest()
            ->paginate(15);

        // Statistics for the dashboard
        $totalProducts = Product::count();
        $activeProducts = Product::where('status', 'active')->count();
        $featuredProducts = Product::where('is_featured', true)->count();
        $outOfStock = Product::where('stock_quantity', '<=', 0)->count();

        return view('admin.product.index', compact(
            'products',
            'totalProducts',
            'activeProducts',
            'featuredProducts',
            'outOfStock'
        ));
    }

    public function create()
    {
        $categories = Category::where('status', 'active')
            ->orderBy('name')
            ->get();

        $brands = Brand::where('status', 'active')
            ->orderBy('name')
            ->get();

        return view('admin.product.create', [
            'product'    => null,
            'variants'   => collect(),
            'categories' => $categories,
            'brands'     => $brands,
        ]);
    }

    public function store(Request $request)
    {
        $validatedData = $this->validateForm($request);

        DB::transaction(function () use ($request, $validatedData) {
            $dbData = [
                'category_id'        => $validatedData['category_id'],
                'brand_id'           => $validatedData['brand_id'],
                'name'               => $validatedData['name'],
                'slug'               => $this->makeUniqueSlug(Str::slug($validatedData['name'])),
                'sku'                => (int) ($validatedData['sku'] ?? 0),
                'price'              => (int) $validatedData['price'],
                'short_description'  => $validatedData['short_description'] ?? null,
                'long_description'   => $validatedData['long_description'],
                'discount_price'     => (int) ($validatedData['discount_price'] ?? 0),
                'stock_quantity'     => isset($validatedData['stock_quantity']) ? (int) $validatedData['stock_quantity'] : 0,
                'status'             => $validatedData['status'],
                'tags'               => $validatedData['tags'] ?? null,
                'meta_title'         => $validatedData['meta_title'] ?? null,
                'meta_description'   => $validatedData['meta_description'] ?? null,
                'is_featured'        => $request->boolean('is_featured') ? 1 : 0,

                // CHANGED: plain arrays, casting will JSON them
                'image'          => $this->handleMainImages($request),
                'specifications' => $this->buildSpecifications(
                    $request->input('spec_names', []),
                    $request->input('spec_values', [])
                ),
                'video'          => $this->normalizeVideos($request->input('video', [])),

                'created_by' => Auth::id() ?? 1,
                'updated_by' => Auth::id() ?? 1,
            ];

            $product = Product::create($dbData);
            $this->syncVariants($request, $product);
        });

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }



    protected function validateForm(Request $request, ?int $productId = null): array
    {
        $uniqueSlugRule = 'unique:products,slug';
        if ($productId) {
            $uniqueSlugRule .= ',' . $productId;
        }

        return $request->validate([
            // Database columns
            'category_id'        => ['required', 'exists:categories,id'],
            'brand_id'           => ['nullable', 'exists:brands,id'],
            'name'               => ['required', 'string', 'max:255'],
            'slug'               => ['nullable', 'string', 'max:255', $uniqueSlugRule],
            'sku'                => ['nullable'],
            'price'              => ['required'],
            'short_description'  => ['nullable', 'string'],
            'long_description'   => ['required', 'string'],
            'discount_price'     => ['nullable'],
            'stock_quantity'     => ['nullable'],
            'status'             => ['required', 'in:active,inactive,draft,deleted'],
            'tags'               => ['nullable', 'string', 'max:255'],
            'meta_title'         => ['nullable', 'string', 'max:255'],
            'meta_description'   => ['nullable', 'string'],
            'is_featured'        => ['nullable', 'boolean'],

            // Form fields (not database columns)
            'image.*'            => ['nullable', 'image', 'max:5120'],
            'video.*'            => ['nullable', 'string'],
            'spec_names.*'       => ['nullable', 'string', 'max:255'],
            'spec_values.*'      => ['nullable', 'string', 'max:255'],
            'variant_name.*'     => ['nullable', 'string', 'max:255'],
            'variant_price.*'    => ['nullable', 'numeric', 'min:0'],
            'variant_discount_price.*' => ['nullable', 'numeric', 'min:0'],
            'variant_stock.*'    => ['nullable'],
            'variant_status.*'   => ['nullable', 'in:active,inactive'],
            'variant_sku.*'      => ['nullable', 'string', 'max:100'],
            'variant_image.*'    => ['nullable', 'image', 'max:5120'],
        ]);
    }

    public function edit(Product $product)
    {
        $categories = Category::where('status', 'active')
            ->orderBy('name')
            ->get();

        $brands = Brand::where('status', 'active')
            ->orderBy('name')
            ->get();

        $variants = $product->variants()->get();

        return view('admin.product.create', [
            'product'    => $product,
            'variants'   => $variants,
            'categories' => $categories,
            'brands'     => $brands,
        ]);
    }


    public function update(Request $request, Product $product)
    {
        $validatedData = $this->validateForm($request, $product->id);

        DB::transaction(function () use ($request, $validatedData, $product) {
            $dbData = [
                'category_id'        => $validatedData['category_id'],
                'brand_id'           => $validatedData['brand_id'],
                'name'               => $validatedData['name'],
                'slug'               => $this->makeUniqueSlug(Str::slug($validatedData['name']), $product->id),
                'sku'                => (int) ($validatedData['sku'] ?? 0),
                'price'              => (int) $validatedData['price'],
                'short_description'  => $validatedData['short_description'] ?? null,
                'long_description'   => $validatedData['long_description'],
                'discount_price'     => (int) ($validatedData['discount_price'] ?? 0),
                'stock_quantity'     => isset($validatedData['stock_quantity']) ? (int) $validatedData['stock_quantity'] : 0,
                'status'             => $validatedData['status'],
                'tags'               => $validatedData['tags'] ?? null,
                'meta_title'         => $validatedData['meta_title'] ?? null,
                'meta_description'   => $validatedData['meta_description'] ?? null,
                'is_featured'        => $request->boolean('is_featured') ? 1 : 0,
            ];

            // ---------- IMAGES ----------
            // existing images (cast gives array)
            if (is_array($product->image)) {
                $existingImages = $product->image;
            } elseif (is_string($product->image) && $product->image !== '') {
                $existingImages = json_decode($product->image, true) ?: [];
            } else {
                $existingImages = [];
            }

            // remove deleted
            $removed = $request->input('removed_images', []);
            if (!empty($removed)) {
                foreach ($removed as $filename) {
                    $filename = basename($filename);
                    $key = array_search($filename, $existingImages, true);
                    if ($key !== false) {
                        unset($existingImages[$key]);
                        // CHANGED: Delete from public/storage/products/
                        $filePath = public_path('storage/products/' . $filename);
                        if (File::exists($filePath)) {
                            File::delete($filePath);
                        }
                    }
                }
                $existingImages = array_values($existingImages);
            }

            // add new
            $newImages = $this->handleMainImages($request);
            $dbData['image'] = array_merge($existingImages, $newImages);

            // ---------- SPECIFICATIONS ----------
            $dbData['specifications'] = $this->buildSpecifications(
                $request->input('spec_names', []),
                $request->input('spec_values', [])
            );

            // ---------- VIDEOS ----------
            $newVideos = $this->normalizeVideos($request->input('video', []));

            // Only use new videos if they're different from existing ones
            if (!empty($newVideos)) {
                $dbData['video'] = $newVideos;
            } else {
                // Keep existing videos if no new ones provided
                if (is_array($product->video)) {
                    $dbData['video'] = $product->video;
                } elseif (is_string($product->video) && $product->video !== '') {
                    $dbData['video'] = json_decode($product->video, true) ?: [];
                } else {
                    $dbData['video'] = [];
                }
            }

            // audit
            $dbData['updated_by'] = Auth::id() ?? 1;

            $product->update($dbData);

            $product->variants()->delete();
            $this->syncVariants($request, $product);
        });

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        // CHANGED: Delete physical images from public/storage/products/
        $images = $product->image;
        foreach ($images as $filename) {
            $filePath = public_path('storage/products/' . $filename);
            if (File::exists($filePath)) {
                File::delete($filePath);
            }
        }

        $product->variants()->delete();
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Product deleted successfully.');
    }

    // -------------------- Helper Methods --------------------

    protected function validateProduct(Request $request, ?int $productId = null): array
    {
        $uniqueSlugRule = 'unique:products,slug';
        if ($productId) {
            $uniqueSlugRule .= ',' . $productId;
        }

        return $request->validate([
            'category_id'        => ['required', 'exists:categories,id'],
            'brand_id'           => ['nullable', 'exists:brands,id'],
            'name'               => ['required', 'string', 'max:255'],
            'slug'               => ['nullable', 'string', 'max:255', $uniqueSlugRule],
            'sku'                => ['nullable'],
            'price'              => ['required', 'integer', 'min:0'],
            'short_description'  => ['nullable', 'string'],
            'long_description'   => ['required', 'string'],
            'discount_price'     => ['nullable', 'integer', 'min:0'],
            'stock_quantity'     => ['nullable', 'integer', 'min:0'],
            'status'             => ['required', 'in:active,inactive,draft,deleted'],
            'tags'               => ['nullable', 'string', 'max:255'],
            'meta_title'         => ['nullable', 'string', 'max:255'],
            'meta_description'   => ['nullable', 'string'],
            'is_featured'        => ['nullable', 'boolean'],

            // Main images
            'image.*'            => ['nullable', 'image', 'max:5120'],

            // Videos
            'video.*'            => ['nullable', 'string'],

            // Specifications
            'spec_names.*'       => ['nullable', 'string', 'max:255'],
            'spec_values.*'      => ['nullable', 'string', 'max:255'],

            // Variants
            'variant_name.*'           => ['nullable', 'string', 'max:255'],
            'variant_price.*'          => ['nullable', 'numeric', 'min:0'],
            'variant_discount_price.*' => ['nullable', 'numeric', 'min:0'],
            'variant_stock.*'          => ['nullable', 'integer', 'min:0'],
            'variant_status.*'         => ['nullable', 'in:active,inactive'],
            'variant_sku.*'            => ['nullable', 'string', 'max:100'],
            'variant_image.*'          => ['nullable', 'image', 'max:5120'],
        ], [
            'stock_quantity.required' => 'Stock quantity is required.',
            'long_description.required' => 'Product description is required.',
        ]);
    }

    // CHANGED: Save directly to public/storage/products/
    protected function handleMainImages(Request $request): array
    {
        $files = $request->file('image', []);
        $stored = [];

        // Create directory if it doesn't exist
        $uploadPath = public_path('storage/products');
        if (!File::exists($uploadPath)) {
            File::makeDirectory($uploadPath, 0755, true);
        }

        foreach ($files as $file) {
            if (!$file) {
                continue;
            }

            $filename = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move($uploadPath, $filename);
            $stored[] = $filename;
        }

        return $stored;
    }

    protected function buildSpecifications(array $names, array $values): array
    {
        $specs = [];

        $count = max(count($names), count($values));
        for ($i = 0; $i < $count; $i++) {
            $name = trim($names[$i] ?? '');
            $value = trim($values[$i] ?? '');

            if ($name !== '' && $value !== '') {
                $specs[] = [
                    'name'  => $name,
                    'value' => $value,
                ];
            }
        }

        return $specs;
    }

    protected function normalizeVideos(array $urls): array
    {
        $result = [];

        foreach ($urls as $url) {
            $url = trim((string) $url);
            if ($url === '') {
                continue;
            }

            // YouTube long URL
            if (str_contains($url, 'youtube.com/watch')) {
                $query = parse_url($url, PHP_URL_QUERY);
                parse_str($query ?? '', $params);
                if (!empty($params['v'])) {
                    $result[] = 'https://www.youtube.com/embed/' . $params['v'];
                    continue;
                }
            }

            // YouTube short URL
            if (str_contains($url, 'youtu.be/')) {
                $path = trim((string) parse_url($url, PHP_URL_PATH), '/');
                if ($path !== '') {
                    $result[] = 'https://www.youtube.com/embed/' . $path;
                    continue;
                }
            }

            // Fallback - use original URL
            $result[] = $url;
        }

        return $result;
    }

    // CHANGED: Save variant images directly to public/storage/products/
    protected function syncVariants(Request $request, Product $product): void
    {
        $names = $request->input('variant_name', []);
        $prices = $request->input('variant_price', []);
        $skus = $request->input('variant_sku', []);
        $stocks = $request->input('variant_stock', []);
        $discounts = $request->input('variant_discount_price', []);
        $statuses = $request->input('variant_status', []);
        $files = $request->file('variant_image', []);
        $existingImages = $request->input('variant_existing_image', []);

        $count = count($names);

        // Create directory if it doesn't exist
        $uploadPath = public_path('storage/products');
        if (!File::exists($uploadPath)) {
            File::makeDirectory($uploadPath, 0755, true);
        }

        for ($i = 0; $i < $count; $i++) {
            $name = trim($names[$i] ?? '');
            if ($name === '') {
                continue;
            }

            $price = $prices[$i] ?? 0;
            $sku = $skus[$i] ?? '';
            $stock = $stocks[$i] ?? 0;
            $discount = $discounts[$i] ?? null;
            $status = $statuses[$i] ?? 'active';

            $imgJson = null;

            // Handle variant image
            $file = $files[$i] ?? null;
            if ($file && is_array($file)) {
                $file = $file[0] ?? null;
            }

            if ($file) {
                // New image uploaded
                $filename = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
                $file->move($uploadPath, $filename);
                $imgJson = json_encode([$filename]);
            } elseif (!empty($existingImages[$i])) {
                // No new image, keep existing image
                $imgJson = $existingImages[$i];
            }

            ProductVariant::create([
                'product_id'     => $product->id,
                'variant_name'   => $name,
                'sku'            => $sku ?: 'VAR-' . Str::random(8),
                'price'          => $price,
                'discount_price' => $discount ?: null,
                'stock_quantity' => $stock,
                'status'         => $status,
                'image'          => $imgJson,
            ]);
        }
    }

    protected function makeUniqueSlug(string $slug, ?int $ignoreId = null): string
    {
        $base = Str::slug($slug);
        $unique = $base;
        $counter = 1;

        while (
            Product::where('slug', $unique)
            ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
            ->exists()
        ) {
            $unique = $base . '-' . $counter++;
        }

        return $unique;
    }
}