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
        //read
         $products = Products::query();
        // return response()->json(['products' => $products]);

        // Searching
        // $products = Products::all();
        $keyword = $request->input('keyword');
        $sorting = $request->input('sorting');
        $filterCategory = $request->input('category_id');
        // dd($keyword,$sorting,$filterCategory,$request->all());
        // $products = Products::where('name', 'like', "%{$keyword}%")->orderBy('name')->get();
        if ($keyword) {
            $products = $products->where('name', 'like', "%{$keyword}%");
        }
        if ($filterCategory) {
            $products = $products->where('category_id', $filterCategory);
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
        // dd($request->all());
        //create
        Products::create($request->all());
        return response()->json(['message' => 'produk berhasil disimpan'], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Products $products, Request $request, string $id)
    {
        //
        $product = Products::findOrFail($id);

        if ($product) {
            return response()->json(['product' => $product]);
        } else {
            return response()->json(['message' => 'produk tidak ditemukan'], 404);
        }

        //sorting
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
    public function update(Request $request, Products $products, string $id)
    {
        Products::where('id',$id)->update([
            "name"=>$request->name,
            "price"=>$request->price,
            "stock"=>$request->stock,
            "brand_id"=>$request->brand_id,
            "category_id"=>$request->category_id
        ]);
        return response()->json(['message' => 'produk berhasil diperbarui'], 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Products $products ,string $id)
    {
        try {
            //code...
            $products = Products::findOrFail($id);
        } catch (\Throwable $th) {
            //throw $th;
             return response()->json(['message' => 'produk tidak ditemukan'], 404);
        }



        $products->delete();
        return response()->json(['message' => 'produk berhasil dihapus']);
    }
}
