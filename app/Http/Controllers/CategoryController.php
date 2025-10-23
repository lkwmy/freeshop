<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function savecategory (Request $request) {
        $request->validate([
            'category_name' => 'required'
        ]);
        // Insértion dans la base de donnée 
        Category::create([
            'category_name' => $request->category_name
        ]);
        return view('admin.addcategorie')->with('status', 'le category ' .$request->category_name. ' avec success');
    }

    public function getcategory() {
        $categories = Category::all();
        return view('admin.categories',compact('categories'));
    }

    public function destroy($id) {
        $categories = Category::findOrFail($id);
        $categories->delete();
        return redirect('/admin/categories');
    }
}
