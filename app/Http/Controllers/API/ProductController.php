<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Models\Product;

class ProductController extends Controller
{

    // Tampilkan semua product
    public function index()
    {

        $products = Product::all();

        // Tambahkan image_url
        $products->each(function ($product) {

            $product->image_url = $product->image
                ? asset('storage/' . $product->image)
                : null;
        });

        return response()->json([
            'success' => true,
            'data' => $products,
            'message' => 'Data product berhasil diambil'
        ], 200);
    }

    // Simpan product
    public function store(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'descriptions' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($validator->fails()) {

            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $product = new Product();

        $product->name = $request->name;
        $product->descriptions = $request->descriptions;
        $product->price = $request->price;
        $product->stock = $request->stock;

        // Upload gambar
        if ($request->hasFile('image')) {

            $path = $request
                ->file('image')
                ->store('products', 'public');

            $product->image = $path;
        }

        $product->save();

        $product->image_url = $product->image
            ? asset('storage/' . $product->image)
            : null;

        return response()->json([
            'success' => true,
            'data' => $product,
            'message' => 'Product created successfully'
        ], 201);
    }

    // Detail product
    public function show(string $id)
    {

        $product = Product::find($id);

        if (!$product) {

            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        }

        $product->image_url = $product->image
            ? asset('storage/' . $product->image)
            : null;

        return response()->json([
            'success' => true,
            'data' => $product
        ], 200);
    }

    // Update product
    public function update(Request $request, string $id)
    {

        $product = Product::find($id);

        if (!$product) {

            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'descriptions' => 'nullable|string',
            'price' => 'sometimes|required|numeric|min:0',
            'stock' => 'sometimes|required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($validator->fails()) {

            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Update text
        if ($request->has('name')) {
            $product->name = $request->name;
        }

        if ($request->has('descriptions')) {
            $product->descriptions = $request->descriptions;
        }

        if ($request->has('price')) {
            $product->price = $request->price;
        }

        if ($request->has('stock')) {
            $product->stock = $request->stock;
        }

        // Upload gambar baru
        if ($request->hasFile('image')) {

            // Hapus gambar lama
            if (
                $product->image &&
                Storage::disk('public')->exists($product->image)
            ) {

                Storage::disk('public')->delete($product->image);
            }

            $path = $request
                ->file('image')
                ->store('products', 'public');

            $product->image = $path;
        }

        $product->save();

        $product->image_url = $product->image
            ? asset('storage/' . $product->image)
            : null;

        return response()->json([
            'success' => true,
            'data' => $product,
            'message' => 'Product updated successfully'
        ], 200);
    }

    // Hapus product
    public function destroy(string $id)
    {

        $product = Product::find($id);

        if (!$product) {

            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        }

        // Hapus gambar
        if (
            $product->image &&
            Storage::disk('public')->exists($product->image)
        ) {

            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product deleted successfully'
        ], 200);
    }

    // Reduce stock
    public function reduceStock(Request $request, string $id)
    {

        $product = Product::find($id);

        if (!$product) {

            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'quantity' => 'required|integer|min:1'
        ]);

        if ($validator->fails()) {

            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $quantity = $request->quantity;

        if ($product->stock < $quantity) {

            return response()->json([
                'success' => false,
                'message' => 'Insufficient stock'
            ], 400);
        }

        $product->stock -= $quantity;

        $product->save();

        return response()->json([
            'success' => true,
            'data' => $product,
            'message' => 'Stock reduced'
        ], 200);
    }
}