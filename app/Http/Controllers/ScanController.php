<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ScanController extends Controller
{
    public function handle(Request $request)
    {
        $barcode = $request->barcode;

        $product = Product::where(
            'product_barcode_symbology',
            $barcode
        )->first();

        if ($product) {
            $product->increment('product_quantity');

            return response()->json([
                'message' => 'Stok ' . $product->product_name . ' bertambah'
            ]);
        }

        Product::create([
            'product_name' => 'Produk Baru ' . $barcode,
            'product_barcode_symbology' => $barcode,
            'product_quantity' => 1
        ]);

        return response()->json([
            'message' => 'Produk baru berhasil ditambahkan'
        ]);
    }
}
