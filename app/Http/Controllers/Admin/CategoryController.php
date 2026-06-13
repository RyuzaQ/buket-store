<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Category;
use Illuminate\Support\Str;
class CategoryController extends Controller
{
    /**
     * list resource.
     */
    public function index()
    {
        $categories = Category::all();

        return view('admin.categories.index', [
            'categories' => $categories
        ]);
    }

    /**
     * new resource.
     */
    public function create()
    {
         $categories = Category::all();
        return view('admin.categories.create', compact('categories'));
    }

    /**
     * resource ke storage.
     */
    public function store(Request $request)
    {
        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);

        return redirect('/admin/categories');
    }

    /**
     * Display spesifik resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * tampilan editing dari spesifik resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * updetan resource di storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * hapus.
     */
    public function destroy(string $id)
    {
        //
    }
}
