<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ProductService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;

class ProductController extends Controller
{
    public function __construct(
        protected ProductService $productService
    ) {}

    public function index(): JsonResponse
    {
        $products = $this->productService->listProducts(15);

        return response()->json([
            'message' => 'Products retrieved successfully.',
            'data'    => $products,
        ], Response::HTTP_OK);
    }

    public function store(Request $request)
    {
        $product = $this->productService->createProduct($request->validated());
        return response()->json([
            'message' => 'Product Create SuccessFully',
            'data' => $product
        ], Response::HTTP_CREATED);
    }

    public function show(string $id)
    {
        $product = $this->productService->showProduct($id);
        return response()->json([
            'message' => 'Product Fetch SuccessFully',
            'data' => $product
        ], Response::HTTP_CREATED);
    }

    public function update(Request $request, string $id)
    {
        $product = $this->productService->updateProduct($id, $request->validated());
        return response()->json([
            'message' => 'Product Updated SuccessFully',
            'data' => $product
        ], Response::HTTP_OK);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->productService->deleteProduct($id);

        return response()->json([
            'message' => 'Product deleted successfully',
        ], Response::HTTP_OK);
    }
}
