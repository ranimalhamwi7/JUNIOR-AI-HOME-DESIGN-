<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;

class CompanyController extends Controller
{
    
    public function dashboard(Request $request)
    {
        $company = Company::with('products')
            ->where('user_id', $request->user()->user_id)
            ->first();

        if (!$company) {
            return response()->json([
                'message' => 'Company profile not found'
            ], 404);
        }

        return response()->json([
            'message' => 'Company dashboard',
            'company' => $company,
            'products_count' => $company->products->count()
        ]);
    }

    
    public function show(Request $request)
    {
        $company = Company::with('products')
            ->where('user_id', $request->user()->user_id)
            ->first();

        if (!$company) {
            return response()->json([
                'message' => 'Company profile not found'
            ], 404);
        }

        return response()->json([
            'company' => $company
        ]);
    }

    // تعديل الملف الشخصي للشركة
    public function update(Request $request)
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

        $validated = $request->validate([
            'company_name' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|nullable|string',
            'portfolio_images' => 'sometimes|nullable|string',
        ]);

        $company->update($validated);

        return response()->json([
            'message' => 'Company profile updated successfully',
            'company' => $company
        ]);
    }
    // Display projects for the logged-in company
    public function publishedProjects(Request $request)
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

    $projects = \App\Models\Project::with([
        'client.user',
        'house'
    ])->latest()->get();

    return response()->json([
        'message' => 'Projects retrieved successfully',
        'projects' => $projects
    ], 200);
}
}