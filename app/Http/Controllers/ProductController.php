<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Tampilkan semua data
    public function index(Request $request)
    {
        $product = Product::all();

        // Jika dipanggil dari Flutter (API), kembalikan JSON
        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json(['data' => $product], 200);
        }

        return view('product.index', compact('product'));
    }

    // Form tambah data
    public function create()
    {
        return view('product.create');
    }

    // Simpan data
    public function store(Request $request)
    {
        $validate = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            'descriptions' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0'
        ]);

        if ($request->hasFile('image')) {
            $validate['image'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create($validate);

        // Jika dipanggil dari Flutter (API)
        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json(['data' => $product], 201);
        }

        return redirect()->route('product.index')->with('success', 'Data Product berhasil ditambahkan!');
    }

    // Form edit
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('product.edit', compact('product'));
    }

    // Update data
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validate = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
            'descriptions' => 'nullable|string',
            'price' => 'sometimes|required|numeric|min:0',
            'stock' => 'sometimes|required|integer|min:0'
        ]);

        // Update gambar
        if ($request->hasFile('image')) {
            // hapus gambar lama
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $validate['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($validate);

        // Jika dipanggil dari Flutter (API)
        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json(['data' => $product], 200);
        }

        return redirect()->route('product.index')->with('success', 'Data Product berhasil diperbarui!');
    }

    // Detail data
    public function show(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json(['data' => $product], 200);
        }

        return view('product.show', compact('product'));
    }

    // Hapus data
    public function destroy(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        if ($request->wantsJson() || $request->is('api/*')) {
            return response()->json(['message' => 'Data Product berhasil dihapus!'], 200);
        }

        return redirect()->route('product.index')->with('success', 'Data Product berhasil dihapus!');
    }


    // ==========================================
    // FUNGSI TAMBAHAN KHUSUS UNTUK FLUTTER (API)
    // ==========================================

    // Upload Gambar secara terpisah
    public function uploadImage(Request $request, $id)
    {
        try {
            $product = Product::findOrFail($id);

            if ($request->hasFile('image')) {
                if ($product->image && Storage::disk('public')->exists($product->image)) {
                    Storage::disk('public')->delete($product->image);
                }

                $path = $request->file('image')->store('products', 'public');
                $product->image = $path;
                $product->save();

                return response()->json([
                    'message' => 'Upload berhasil',
                    'image_url' => asset('storage/' . $path),
                    'data' => $product
                ], 200);
            }

            return response()->json(['message' => 'Tidak ada gambar'], 400);

        } catch (\Exception $e) {
            return response()->json(['message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    // Mengurangi stok melalui Option Menu
    public function reduceStock(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $quantity = $request->quantity ?? 1;

        if ($product->stock < $quantity) {
            return response()->json(['message' => 'Stok tidak mencukupi'], 400);
        }

        $product->stock -= $quantity;
        $product->save();

        return response()->json([
            'message' => 'Stok berhasil dikurangi',
            'data' => $product
        ], 200);
    }
}