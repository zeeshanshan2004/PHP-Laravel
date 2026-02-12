<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;



class FormController extends Controller
{

public function index()
{
    $categories = Category::all();
return view('form');

}


public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'category' => 'required',
    ]);

    $data = [
        'name' => $request->name,
        'category' => $request->category,
    ];

    return $data;
}

}
