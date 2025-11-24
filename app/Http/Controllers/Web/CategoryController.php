<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        // 🔵 FILTRO DESDE EL BACKEND (REQUERIDO EN EL PARCIAL)
        // También se incluye withCount('phones') para el punto 7 del parcial final
        $query = Category::query()
    ->withCount('phones');
    
    // 🔍 FILTRO POR NOMBRE DESDE BACKEND:
// Si viene ?search= en la URL, filtra buscando coincidencias
// en category_name usando LIKE/ILIKE según la base de datos.
// Si el usuario escribe algo en el buscador, la URL queda como:
    //      /categories?search=texto
    //
    // Entonces filtramos usando ILIKE (PostgreSQL) o LIKE (MySQL).
    // Esto permite buscar coincidencias parciales, por ejemplo:
    //      "elec" encuentra "Electrónica".
    

        if ($search) {
            // PostgreSQL usa ILIKE — si usas MySQL, cambia a LIKE
            $query->where('category_name', 'ilike', "%{$search}%");
        }

        $categories = $query
            ->orderBy('id_category', 'desc')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Categories/Index', [
            'categories' => $categories,
            'filters' => ['search' => $search]
        ]);
    }

    public function create()
    {
        return Inertia::render('Categories/Create');
    }

    public function store(StoreCategoryRequest $request)
    {
        Category::create($request->validated());
        return redirect()
            ->route('categories.index')
            ->with('success', 'Categoría creada correctamente.');
    }

    public function show(Category $category)
    {
        $category->load('phones');

        return Inertia::render('Categories/Show', [
            'category' => $category
        ]);
    }

    public function edit(Category $category)
    {
        return Inertia::render('Categories/Edit', [
            'category' => $category
        ]);
    }

    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $category->update($request->validated());

        return redirect()
    ->route('categories.index')
    ->with('success','Categoría actualizada correctamente.');

    }

    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', 'Categoría eliminada correctamente.');
    }
    public function activeCategories()
{
    return Category::where('category_status', true)
        ->with('phones')
        ->get();
}

}
