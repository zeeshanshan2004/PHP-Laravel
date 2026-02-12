<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\SubCategory;

class CategoryController extends Controller

{
    // Show Category Form

public function create()
{
$categories = SubCategory::with('category')->get();
// $categories = Category::with('subcategories')->get();

return $categories;
    return view('category.create', compact('categories'));
}
public function store(Request $request)
{
    Category::create([
        'name' => $request->name
    ]);

    return redirect()->back()->with('success', 'Saved');
}

    // Show SubCategory Form
    public function subCreate()
    {
        $categories = Category::all();
        
        return view('subcategory.create', compact('categories'));
    }

    // Store SubCategory
    public function subStore(Request $request)
    {
        $request->validate([
            'category_id' => 'required',
            'name' => 'required'
        ]);

        SubCategory::create([
            'category_id' => $request->category_id,
            'name' => $request->name
        ]);

        return redirect()->back()->with('success', 'SubCategory Added Successfully');
    }
}
