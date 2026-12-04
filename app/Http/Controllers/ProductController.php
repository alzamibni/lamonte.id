<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductHistory;
use App\Models\ProductImage;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class ProductController extends Controller
{
    private const CATEGORIES = ['Dress Anak', 'Setelan Anak', 'Atasan', 'Bawahan', 'Bayi', 'Remaja'];
    private const MAX_PRICE = '9999999999999.99';

    public function index(Request $request)
    {
        $query = Product::query();

        // Search produk
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('sku', 'like', '%'.$search.'%')
                    ->orWhere('name', 'like', '%'.$search.'%');
            });
        }

        // Filter kategori
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $sort = $request->input('sort', 'newest');
        $sorts = [
            'newest' => ['created_at', 'desc'],
            'price_desc' => ['price', 'desc'],
            'price_asc' => ['price', 'asc'],
            'stock_desc' => ['stock', 'desc'],
            'stock_asc' => ['stock', 'asc'],
        ];
        [$sortColumn, $sortDirection] = $sorts[$sort] ?? $sorts['newest'];

        $products = $query
            ->with('createdHistory')
            ->orderBy($sortColumn, $sortDirection)
            ->paginate(10)
            ->withQueryString();

        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $request->merge(['sku' => trim((string) $request->input('sku'))]);
        $this->normalizePriceInputs($request);

        $validated = $request->validate([
            'sku' => ['required', 'string', 'max:255', Rule::unique('products', 'sku')],
            'name' => 'required',
            'category' => ['required', Rule::in(self::CATEGORIES)],
            'price' => ['required', 'numeric', 'min:0', 'max:'.self::MAX_PRICE],
            'price_3' => ['nullable', 'numeric', 'min:0', 'max:'.self::MAX_PRICE],
            'price_6' => ['nullable', 'numeric', 'min:0', 'max:'.self::MAX_PRICE],
            'price_12' => ['nullable', 'numeric', 'min:0', 'max:'.self::MAX_PRICE],
            'size' => 'required',
            'stock' => 'required|integer|min:0',
            'stock_note' => 'nullable|string|max:255',
            'description' => 'nullable',
            'images' => 'nullable|array|max:10',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:Aktif,Nonaktif',
        ], [
            'sku.unique' => 'SKU tersebut sudah digunakan. Gunakan SKU lain.',
            'price.max' => 'Harga satuan terlalu besar. Maksimal Rp 9.999.999.999.999,99.',
            'price_3.max' => 'Harga paket 3 pcs terlalu besar. Maksimal Rp 9.999.999.999.999,99.',
            'price_6.max' => 'Harga paket 6 pcs terlalu besar. Maksimal Rp 9.999.999.999.999,99.',
            'price_12.max' => 'Harga paket 12 pcs terlalu besar. Maksimal Rp 9.999.999.999.999,99.',
        ]);

        $uploadedImages = [];
        foreach ($request->file('images', []) as $image) {
            $uploadedImages[] = $image->store('products', 'public');
        }
        $validated['image'] = $uploadedImages[0] ?? null;
        unset($validated['images']);

        $stockNote = $validated['stock_note'] ?? null;
        unset($validated['stock_note']);

        try {
            DB::transaction(function () use ($validated, $stockNote, $request, $uploadedImages) {
                $product = Product::create($validated);

                foreach ($uploadedImages as $position => $path) {
                    $product->images()->create(['path' => $path, 'sort_order' => $position]);
                }

                ProductHistory::create([
                    'product_id' => $product->id,
                    'edited_by' => $request->user()?->id,
                    'action' => 'Dibuat',
                    'sku' => $product->sku,
                    'product_name' => $product->name,
                    'changes' => collect($product->only(['sku', 'name', 'category', 'price', 'price_3', 'price_6', 'price_12', 'size', 'stock', 'status', 'description', 'image']))
                        ->map(fn ($value) => ['sebelum' => null, 'sesudah' => $value])
                        ->all(),
                ]);

                StockMovement::create([
                    'product_id' => $product->id,
                    'created_by' => $request->user()?->id,
                    'sku' => $product->sku,
                    'product_name' => $product->name,
                    'previous_stock' => 0,
                    'new_stock' => $product->stock,
                    'change' => $product->stock,
                    'note' => $stockNote ?: 'Stok awal produk',
                ]);
            });
        } catch (Throwable $exception) {
            if ($uploadedImages !== []) {
                Storage::disk('public')->delete($uploadedImages);
            }

            throw $exception;
        }

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(Product $product)
    {
        $product->load([
            'histories' => fn ($query) => $query->with('editor')->latest(),
            'images',
            'stockMovements' => fn ($query) => $query->with('creator')->latest(),
        ]);

        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $request->merge(['sku' => trim((string) $request->input('sku'))]);
        $this->normalizePriceInputs($request);

        $validated = $request->validate([
            'sku' => ['required', 'string', 'max:255', Rule::unique('products', 'sku')->ignore($product->id)],
            'name' => 'required',
            'category' => ['required', Rule::in(self::CATEGORIES)],
            'price' => ['required', 'numeric', 'min:0', 'max:'.self::MAX_PRICE],
            'price_3' => ['nullable', 'numeric', 'min:0', 'max:'.self::MAX_PRICE],
            'price_6' => ['nullable', 'numeric', 'min:0', 'max:'.self::MAX_PRICE],
            'price_12' => ['nullable', 'numeric', 'min:0', 'max:'.self::MAX_PRICE],
            'size' => 'required',
            'stock_change' => 'required|integer',
            'stock_note' => [
                Rule::requiredIf(fn () => (int) $request->input('stock_change') !== 0),
                'nullable',
                'string',
                'max:255',
            ],
            'description' => 'nullable',
            'images' => 'nullable|array|max:10',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'remove_images' => 'nullable|array',
            'remove_images.*' => 'integer',
            'status' => 'required|in:Aktif,Nonaktif',
        ], [
            'sku.unique' => 'SKU tersebut sudah digunakan. Gunakan SKU lain.',
            'price.max' => 'Harga satuan terlalu besar. Maksimal Rp 9.999.999.999.999,99.',
            'price_3.max' => 'Harga paket 3 pcs terlalu besar. Maksimal Rp 9.999.999.999.999,99.',
            'price_6.max' => 'Harga paket 6 pcs terlalu besar. Maksimal Rp 9.999.999.999.999,99.',
            'price_12.max' => 'Harga paket 12 pcs terlalu besar. Maksimal Rp 9.999.999.999.999,99.',
        ]);

        $uploadedImages = [];
        foreach ($request->file('images', []) as $image) {
            $uploadedImages[] = $image->store('products', 'public');
        }
        $removeImageIds = $validated['remove_images'] ?? [];
        unset($validated['images'], $validated['remove_images']);

        $stockNote = $validated['stock_note'] ?? null;
        unset($validated['stock_note']);

        try {
            $removedImagePaths = [];
            DB::transaction(function () use ($product, &$validated, $stockNote, $request, $uploadedImages, $removeImageIds, &$removedImagePaths) {
                $lockedProduct = Product::query()->lockForUpdate()->findOrFail($product->id);
                $trackedFields = ['sku', 'name', 'category', 'price', 'price_3', 'price_6', 'price_12', 'size', 'stock', 'status', 'description', 'image'];
                $before = $lockedProduct->only($trackedFields);
                $beforeImages = $lockedProduct->images()->pluck('path')->all();
                $primaryWasRemoved = false;
                if ($removeImageIds !== []) {
                    $removedImages = ProductImage::query()->where('product_id', $lockedProduct->id)->whereIn('id', $removeImageIds)->get();
                    $removedImagePaths = $removedImages->pluck('path')->all();
                    $primaryWasRemoved = in_array($lockedProduct->image, $removedImagePaths, true);
                    ProductImage::query()->whereIn('id', $removedImages->modelKeys())->delete();
                }

                $nextPrimary = null;
                if ($primaryWasRemoved || ! $lockedProduct->image) {
                    $nextPrimary = ProductImage::query()->where('product_id', $lockedProduct->id)->orderBy('sort_order')->orderBy('id')->value('path') ?? ($uploadedImages[0] ?? null);
                }
                if ($primaryWasRemoved || (! $lockedProduct->image && $nextPrimary)) {
                    $validated['image'] = $nextPrimary;
                }

                $nextOrder = (int) (ProductImage::query()->where('product_id', $lockedProduct->id)->max('sort_order') ?? -1) + 1;
                foreach ($uploadedImages as $position => $path) {
                    $lockedProduct->images()->create(['path' => $path, 'sort_order' => $nextOrder + $position]);
                }

                $previousStock = (int) $lockedProduct->stock;
                $stockChange = (int) $validated['stock_change'];
                $newStock = $previousStock + $stockChange;
                if ($newStock < 0) {
                    throw ValidationException::withMessages([
                        'stock_change' => "Stok tidak boleh kurang dari 0. Stok saat ini {$previousStock}.",
                    ]);
                }
                unset($validated['stock_change']);
                $validated['stock'] = $newStock;
                $lockedProduct->update($validated);
                $after = $lockedProduct->only($trackedFields);
                $afterImages = $lockedProduct->images()->pluck('path')->all();
                $changes = [];

                foreach ($trackedFields as $field) {
                    if ($before[$field] != $after[$field]) {
                        $changes[$field] = ['sebelum' => $before[$field], 'sesudah' => $after[$field]];
                    }
                }

                if ($beforeImages !== $afterImages) {
                    $changes['images'] = ['sebelum' => $beforeImages, 'sesudah' => $afterImages];
                }

                if ($changes !== []) {
                    ProductHistory::create([
                        'product_id' => $lockedProduct->id,
                        'edited_by' => $request->user()?->id,
                        'action' => 'Diperbarui',
                        'sku' => $lockedProduct->sku,
                        'product_name' => $lockedProduct->name,
                        'changes' => $changes,
                    ]);
                }

                if ($previousStock !== $newStock) {
                    StockMovement::create([
                        'product_id' => $lockedProduct->id,
                        'created_by' => $request->user()?->id,
                        'sku' => $lockedProduct->sku,
                        'product_name' => $lockedProduct->name,
                        'previous_stock' => $previousStock,
                        'new_stock' => $newStock,
                        'change' => $newStock - $previousStock,
                        'note' => $stockNote ?: 'Penyesuaian melalui edit produk',
                    ]);
                }
            });
        } catch (Throwable $exception) {
            if ($uploadedImages !== []) {
                Storage::disk('public')->delete($uploadedImages);
            }

            throw $exception;
        }

        if ($removedImagePaths !== []) {
            Storage::disk('public')->delete($removedImagePaths);
        }

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    private function normalizePriceInputs(Request $request): void
    {
        foreach (['price', 'price_3', 'price_6', 'price_12'] as $field) {
            if ($request->filled($field)) {
                $request->merge([$field => str_replace(',', '', $request->input($field))]);
            }
        }
    }

    public function destroy(Request $request, Product $product)
    {
        $imagePaths = $product->images()->pluck('path')->all();
        if ($product->image) {
            $imagePaths[] = $product->image;
        }
        DB::transaction(function () use ($product, $request) {
            $stock = (int) $product->stock;
            ProductHistory::create([
                'product_id' => $product->id,
                'edited_by' => $request->user()?->id,
                'action' => 'Dihapus',
                'sku' => $product->sku,
                'product_name' => $product->name,
                'changes' => collect($product->only(['sku', 'name', 'category', 'price', 'price_3', 'price_6', 'price_12', 'size', 'stock', 'status', 'description', 'image']))
                    ->map(fn ($value) => ['sebelum' => $value, 'sesudah' => null])
                    ->all(),
            ]);
            StockMovement::create([
                'product_id' => $product->id,
                'created_by' => $request->user()?->id,
                'sku' => $product->sku,
                'product_name' => $product->name,
                'previous_stock' => $stock,
                'new_stock' => 0,
                'change' => -$stock,
                'note' => 'Produk dihapus',
            ]);

            $product->delete();
        });

        if ($imagePaths !== []) {
            Storage::disk('public')->delete(array_unique($imagePaths));
        }

        return redirect()
            ->route('products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
