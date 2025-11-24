<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use Inertia\Inertia;




class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $search = $request->input('search');

    $query = Category::query()
        ->withCount('phones')
        ->select('id_category', 'category_name', 'category_status', 'category_order', 'category_description');


    if ($search) {
        // Filtrado en servidor usando ilike (PostgreSQL) o like (MySQL)
        $query->where('category_name', 'ilike', "%{$search}%"); // PostgreSQL
        // Para MySQL sería: $query->where('category_name', 'like', "%{$search}%");
    }

    $categories = $query->orderBy('id_category', 'desc')
        ->paginate(10)
        ->withQueryString();

    return Inertia::render('Categories/Index', [
        'categories' => $categories,
        'filters' => ['search' => $search]
    ]);
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCategoryRequest $request)
    {
        $category = Category::create($request->validated());
        return response()->json($category, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        return $category->load('phones');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $category->update($request->validated());
        return response()->json($category);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        $category->delete();
        return response()->json(['message' => 'Categoría eliminada correctamente']);
    }

    public function activeCategories()
    {
        $categories = Category::where('category_status', true)
        ->with('phones')
        ->get();
        return response()->json($categories, 200);
    }

    
}
