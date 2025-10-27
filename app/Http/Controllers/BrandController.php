<?php

namespace App\Http\Controllers;

use App\Models\brand;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $brand = brand::all();
        return response()->json(['brand' => $brand]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        brand::create($request->all());
        return response()->json(['message' => 'brand berhasil disimpan'], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(brand $brand,string $id)
    {
        $brand = brand::findOrFail($id);

        if ($brand) {
            return response()->json(['category' => $brand]);
        } else {
            return response()->json(['message' => 'category tidak ditemukan'], 404);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(brand $brand)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, brand $brand, string $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $brand = brand::findOrFail($id);
        $brand->update($request->all());
        return response()->json(['message' => 'brand berhasil diupdate'], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(brand $brand ,string $id)
    {
        try {
            //code...
            $brand = brand::findOrFail($id);
        } catch (\Throwable $th) {
            //throw $th;
             return response()->json(['message' => 'brand tidak ditemukan'], 404);
        }



        $brand->delete();
        return response()->json(['message' => 'brand berhasil dihapus']);
    }
}
