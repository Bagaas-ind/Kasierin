<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class PosController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'integer', Rule::exists('categories', 'id')->where('store_id', $request->user()->store_id)],
        ]);

        $search = trim((string) $request->query('q', ''));

        $products = Product::query()
            ->where('is_active', true)
            ->when($search !== '', fn ($query) => $query->where(fn ($q) => $q
                ->where('name', 'like', '%'.$search.'%')
                ->orWhere('sku', 'like', '%'.$search.'%')
                ->orWhere('barcode', $search)))
            ->when($request->filled('category'), fn ($query) => $query->where('category_id', $request->integer('category')))
            ->orderBy('name')
            ->paginate(30)
            ->withQueryString();

        $categories = Category::query()->orderBy('name')->get(['id', 'name']);

        return view('pos.index', compact('products', 'categories'));
    }

    public function offlineCatalog(Request $request): JsonResponse
    {
        $storeId = (int) $request->user()->store_id;
        abort_unless($storeId > 0, 403, 'Akun belum terhubung ke toko.');

        $products = Product::query()
            ->where('store_id', $storeId)
            ->where('is_active', true)
            ->orderBy('name')
            ->limit(2000)
            ->get(['id', 'category_id', 'name', 'sku', 'barcode', 'unit', 'selling_price', 'stock', 'minimum_stock'])
            ->map(fn (Product $product) => [
                'id' => $product->id,
                'category_id' => $product->category_id,
                'name' => $product->name,
                'sku' => $product->sku,
                'barcode' => $product->barcode,
                'unit' => $product->unit,
                'price' => (int) round((float) $product->selling_price),
                'stock' => (int) $product->stock,
                'minimum_stock' => (int) $product->minimum_stock,
            ]);

        $categories = Category::query()
            ->where('store_id', $storeId)
            ->orderBy('name')->get(['id', 'name']);

        return response()->json([
            'store_id' => $storeId,
            'generated_at' => now()->toIso8601String(),
            'products' => $products,
            'categories' => $categories,
        ])->header('Cache-Control', 'private, no-store');
    }
}
