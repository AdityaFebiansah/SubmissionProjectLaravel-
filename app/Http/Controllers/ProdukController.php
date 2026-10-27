<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProdukController
  extends Controller
{
  public function index() {
    return view('products.index');
  }
  public function show($id) {
    $product =$id;
    return view('products.show', compact('product'));
  }



}
