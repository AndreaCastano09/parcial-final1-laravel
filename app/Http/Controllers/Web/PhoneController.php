<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Phone;
use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Http\Requests\StorePhoneRequest;
use App\Http\Requests\UpdatePhoneRequest;

class PhoneController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = Phone::query()
            ->with('category')   // Load category relationship
            ->select(
                'id_phone',
                'phone_brand',
                'phone_model',
                'phone_price',
                'phone_display_size',
                'phone_is_smartphone',
                'category_id',
                'barcode',
                'created_at'
            );

        if ($search) {
            // PostgreSQL → ilike | MySQL → like
            $query->where('phone_name', 'ilike', "%{$search}%");
        }

        $phones = $query->orderBy('id_phone', 'desc')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Phones/Index', [
            'phones' => $phones,
            'filters' => ['search' => $search]
        ]);
    }

    public function create()
    {
        // Necesitamos enviar categorías disponibles para elegir
        $categories = Category::select('id_category', 'category_name')
            ->orderBy('category_name', 'asc')
            ->get();

        return Inertia::render('Phones/Create', [
            'categories' => $categories
        ]);
    }

    public function store(StorePhoneRequest $request)
    {
        Phone::create($request->validated());

        return redirect()
            ->route('phones.index')
            ->with('success', 'Teléfono creado correctamente.');
    }

    public function show(Phone $phone)
    {
        $phone->load('category');

        return Inertia::render('Phones/Show', [
            'phone' => $phone
        ]);
    }

    public function edit(Phone $phone)
    {
        $categories = Category::select('id_category', 'category_name')
            ->orderBy('category_name', 'asc')
            ->get();

        return Inertia::render('Phones/Edit', [
            'phone' => $phone,
            'categories' => $categories
        ]);
    }

    public function update(UpdatePhoneRequest $request, Phone $phone)
    {
        $phone->update($request->validated());

        return redirect()
    ->route('phones.index')
    ->with('success','Teléfono actualizado correctamente.');

    }

    public function destroy(Phone $phone)
    {
        $phone->delete();

        return redirect()
            ->route('phones.index')
            ->with('success', 'Teléfono eliminado correctamente.');
    }
}
