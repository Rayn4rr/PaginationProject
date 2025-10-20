<?php

namespace App\Http\Controllers;

use App\Models\Products;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, Products $products)
    {
        // $products = Products::all();
        $keyword = $request->input('keyword');
        $sorting = $request->input('sorting');
        // $products = Products::where('name', 'like', "%{$keyword}%")->orderBy('name')->get();
        if ($keyword) {
            $products = $products->where('name', 'like', "%{$keyword}%");
        }
        if ($sorting) {
            if ($sorting == "descending") {
                $products = $products->orderByDesc('name');
            } else {
                $products = $products->orderBy('name');
            }
        }
        $result = $products->paginate(10);
        return response()->json(['product' => $result]);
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Products $products, Request $request)
    {
        $keyword = $request->input('keyword');
        $sorting = $request->input('sorting');
        // $descending = $request->input('sorting');
        // dd($keyword,$sorting);
        // $products = Products::where('name', 'like', "%{$keyword}%")->orderBy('name')->paginate(10);
        if ($keyword) {
            $products = $products->where('name', 'like', "%{$keyword}%");
        }
         if ($sorting) {
            if ($sorting == "descending") {
                $products = $products->orderByDesc('price');
            } else {
                $products = $products->orderBy('price');
            }
        }
        $result = $products->paginate(10);

        return view('productView', ['product' => $result]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Products $products)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Products $products)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Products $products)
    {
        //
    }
}
