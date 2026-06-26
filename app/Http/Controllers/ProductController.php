<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Cat;
use App\Models\Image;
use Illuminate\Http\Request;
use App\Http\Requests\ProductRequest;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products= Product::with("cat","image")->get();
         return view('dashbord.pages.products.view',compact("products") );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         $cats=Cat::all();

        return view('dashbord.pages.products.add',compact('cats') );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductRequest $request)
    {
      $product = Product::create($request->except('_token', 'img'));
       $product_id = $product->id;

        foreach($request->file('img') as $img){
            $img_name = $img->store("products", "public");  // product/

            Image::create([
                "img" => $img_name,
                "product_id" => $product_id,
            ]);
        }

        return to_route('product.index');
    }

    /**
     * Display the specified resource.
     */


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
       $cats=Cat::all();
       return view('dashbord.pages.products.edit',compact('product','cats') );

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        if($request->hasFile('img')){
        $product->update($request->except('_token', '_method', 'img'));

          Image::deleteFile($product->id);

            Image::where("product_id", $product->id)->delete();

            foreach($request->file('img') as $img){
                $img_name = $img->store("products", "public");  // product/kjv

                Image::create([
                    "img" => $img_name,
                    "product_id" => $product->id,
                ]);
            }
           }else{
               $product->update($request->except('_token', '_method'));
           }

           return to_route('product.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        Image::deleteFile($product->id);
        $product->delete();
        return to_route('product.index');
    }
}
