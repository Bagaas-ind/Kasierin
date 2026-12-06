<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class PosController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::where('is_active', true)
            ->when($request->filled('q'), fn($query) => $query->where(fn($q) => $q
                ->where('name','like','%'.$request->q.'%')
                ->orWhere('sku','like','%'.$request->q.'%')
                ->orWhere('barcode','like','%'.$request->q.'%')))
            ->orderBy('name')->paginate(24)->withQueryString();

        return view('pos.index', compact('products'));
    }
}
