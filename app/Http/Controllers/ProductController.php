<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller{
public function index(){
        return view('dashboard');
    }
   public function save(request $request){
    $request->validate([
        'name'=>'required',
        'description'=>'required',                  
        'price'=>'required|numeric',
    ],[
        'name.required'=>'name is required',
        'description.required'=>'Description is required',
        'price.required'=>'Price is required',
        'price.numeric'=>'Price must be a number',
     ]
    );
        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;
        return redirect()->route('dashboard');
       }
}
    