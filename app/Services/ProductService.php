<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ProductService
{
    public function listProducts(int $perpage = 10): LengthAwarePaginator
    {
        return Product::latest()->paginate($perpage);
    }

    public function createProduct(array $data): array
    {
        $product = Product::create([
            'title' => $data['title'],
            'slug' => Str::slug($data['name']),
            'description' => $data['description'],
            'status' => $data['status'],
        ]);
        return $product;
    }

    public function updateProduct(int $id, array $data): array
    {
        $product = Product::findOrFail($id);
        $product->update([
            'title'       => $data['title'] ?? $product->title,
            'slug'        => isset($data['title']) ? Str::slug($data['title']) : $product->slug,
            'description' => $data['description'] ?? $product->description,
            'status'      => $data['status'] ?? $product->status,
        ]);
        return $product->fresh();
    }

    public function showProduct(int $id): Product
    {
        $product = Product::findOrFail($id);
        return $product;
    }

    public function deleteProduct(int $id): Product
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return $product;
    }
}
