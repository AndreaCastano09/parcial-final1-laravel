<?php

namespace App\Http\Controllers;

use App\Models\Phone;
use Illuminate\Http\Request;
use App\Http\Requests\StorePhoneRequest;
use App\Http\Requests\UpdatePhoneRequest;
use Inertia\Inertia;


class PhoneController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Phone::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePhoneRequest $request)
{
    $phone = Phone::create($request->validated());
    return response()->json([
        'message' => 'Phone created successfully',
        'data' => $phone
    ], 201);
}

    /**
     * Display the specified resource.
     */
    public function show(Phone $phone)
    {
        return $phone->load('category');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePhoneRequest $request, Phone $phone)
{
    $phone->update($request->validated());

    return response()->json([
        'message' => 'Phone updated successfully',
        'data' => $phone
    ]);
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Phone $phone)
    {
        $phone->delete();
        return response()->json(['message' => 'Teléfono eliminado correctamente']);
    }
}
