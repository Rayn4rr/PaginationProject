<?php

namespace App\Http\Controllers;

use App\Models\category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $category = category::all();
        return response()->json(['category' => $category]);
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

        category::create($request->all());
        return response()->json(['message' => 'category berhasil disimpan'], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(category $category, string $id)
    {
        $category = category::findOrFail($id);

        if ($category) {
            return response()->json(['category' => $category]);
        } else {
            return response()->json(['message' => 'category tidak ditemukan'], 404);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(category $category)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, category $category, string $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $category = category::findOrFail($id);
        $category->update($request->all());
        return response()->json(['message' => 'category berhasil diupdate'], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(category $category, string $id)
    {
        try {
            //code...
            $category = category::findOrFail($id);
        } catch (\Throwable $th) {
            //throw $th;
             return response()->json(['message' => 'category tidak ditemukan'], 404);
        }



        $category->delete();
        return response()->json(['message' => 'category berhasil dihapus']);
    }
}
