<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Product;
use App\Models\Company;

class ProductController extends Controller
{
    // =====================================
    // Client: View all products
    // =====================================

    public function index()
    {
        $products = Product::with('company')->get();

        return response()->json([
            'message' => 'Products retrieved successfully',
            'products' => $products
        ], 200);
    }

    // =====================================
    // Client: View one product
    // =====================================

    public function show($productId)
    {
        $product = Product::with('company')
            ->find($productId);

        if (!$product) {
            return response()->json([
                'message' => 'Product not found'
            ], 404);
        }

        return response()->json([
            'message' => 'Product retrieved successfully',
            'product' => $product
        ], 200);
    }

    // =====================================
    // Company: View its own products
    // =====================================

    public function myProducts(Request $request)
    {
        $company = Company::where(
            'user_id',
            $request->user()->user_id
        )->first();

        if (!$company) {
            return response()->json([
                'message' => 'Company profile not found'
            ], 404);
        }

        $products = $company->products()->get();

        return response()->json([
            'message' => 'Company products retrieved successfully',
            'products' => $products
        ], 200);
    }

    // =====================================
    // Company: Add product
    // =====================================

    public function store(Request $request)
    {
        $company = Company::where(
            'user_id',
            $request->user()->user_id
        )->first();

        if (!$company) {
            return response()->json([
                'message' => 'Company profile not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $product = $company->products()->create(
            $validator->validated()
        );

        return response()->json([
            'message' => 'Product created successfully',
            'product' => $product
        ], 201);
    }

    // =====================================
    // Company: Update its own product
    // =====================================

    public function update(Request $request, $productId)
    {
        $company = Company::where(
            'user_id',
            $request->user()->user_id
        )->first();

        if (!$company) {
            return response()->json([
                'message' => 'Company profile not found'
            ], 404);
        }

        $product = $company->products()
            ->where('product_id', $productId)
            ->first();

        if (!$product) {
            return response()->json([
                'message' => 'Product not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'price' => 'sometimes|required|numeric|min:0',
            'description' => 'sometimes|nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $product->update($validator->validated());

        return response()->json([
            'message' => 'Product updated successfully',
            'product' => $product
        ], 200);
    }

    // =====================================
    // Company: Delete its own product
    // =====================================

    public function destroy(Request $request, $productId)
    {
        $company = Company::where(
            'user_id',
            $request->user()->user_id
        )->first();

        if (!$company) {
            return response()->json([
                'message' => 'Company profile not found'
            ], 404);
        }

        $product = $company->products()
            ->where('product_id', $productId)
            ->first();

        if (!$product) {
            return response()->json([
                'message' => 'Product not found'
            ], 404);
        }

        $product->delete();

        return response()->json([
            'message' => 'Product deleted successfully'
        ], 200);
    }
}