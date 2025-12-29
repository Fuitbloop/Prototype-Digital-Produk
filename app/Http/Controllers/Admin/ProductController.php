<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\BankAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Daftar Produk
    public function index()
{
    $products = Product::with('bankAccount')->latest()->paginate(20);
    return view('admin.products.index', compact('products'));
}

    // Form Tambah Produk
    public function create()
    {
        $banks = BankAccount::where('is_active', true)->get();
        return view('admin.products.create', compact('banks'));
    }

    // Simpan Produk Baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'           => 'required|string|max:191',
            'description'     => 'nullable|string',
            'price'           => 'required|numeric|min:0',
            'bank_account_id' => 'required|exists:bank_accounts,id',
            'file'            => 'required|file|max:10240',
            'thumbnail'       => 'nullable|image|max:2048',
        ]);

        // Upload file produk
        $filePath = $request->file('file')->store('products/files', 'public');

        // Upload thumbnail jika ada
        $thumbPath = $request->hasFile('thumbnail')
            ? $request->file('thumbnail')->store('products/thumbnails', 'public')
            : null;

        // Buat produk baru
        Product::create([
            'title'           => $data['title'],
            'description'     => $data['description'] ?? null,
            'price'           => $data['price'],
            'bank_account_id' => $data['bank_account_id'],
            'file_path'       => $filePath,
            'thumbnail'       => $thumbPath,
        ]);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    // Form Edit Produk
    public function edit(Product $product)
    {
        $banks = BankAccount::where('is_active', true)->get();
        return view('admin.products.edit', compact('product', 'banks'));
    }

    // Update Produk
    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'title'           => 'required|string|max:191',
            'description'     => 'nullable|string',
            'price'           => 'required|numeric|min:0',
            'bank_account_id' => 'required|exists:bank_accounts,id',
            'file'            => 'nullable|file|max:10240',
            'thumbnail'       => 'nullable|image|max:2048',
        ]);

        // Update file jika ada upload baru
        if ($request->hasFile('file')) {
            Storage::disk('public')->delete($product->file_path);
            $product->file_path = $request->file('file')->store('products/files', 'public');
        }

        // Update thumbnail jika ada upload baru
        if ($request->hasFile('thumbnail')) {
            Storage::disk('public')->delete($product->thumbnail);
            $product->thumbnail = $request->file('thumbnail')->store('products/thumbnails', 'public');
        }

        // Update data produk
        $product->update([
            'title'           => $data['title'],
            'description'     => $data['description'] ?? null,
            'price'           => $data['price'],
            'bank_account_id' => $data['bank_account_id'],
        ]);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    // Hapus Produk
    public function destroy(Product $product)
    {
        Storage::disk('public')->delete([
            $product->file_path,
            $product->thumbnail,
        ]);

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
