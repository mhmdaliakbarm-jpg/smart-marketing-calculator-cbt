<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

// CRUD data master: kategori produk (khusus admin)
class CategoryController extends Controller
{
    private function meta(): array
    {
        return [
            'title'   => 'Kategori produk',
            'route'   => 'admin.categories',
            'columns' => ['name' => 'Nama', 'description' => 'Deskripsi'],
            'fields'  => [
                ['name' => 'name', 'label' => 'Nama kategori', 'type' => 'text'],
                ['name' => 'description', 'label' => 'Deskripsi (opsional)', 'type' => 'text'],
            ],
        ];
    }

    public function index()
    {
        return view('admin.master.index', ['meta' => $this->meta(), 'rows' => Category::orderBy('name')->get()]);
    }

    public function create()
    {
        return view('admin.master.form', ['meta' => $this->meta(), 'row' => new Category()]);
    }

    public function store(Request $request)
    {
        Category::create($request->validate([
            'name'        => 'required|string|max:60|unique:categories,name',
            'description' => 'nullable|string|max:255',
        ]));

        return redirect()->route('admin.categories.index')->with('status', 'Kategori ditambahkan.');
    }

    public function edit(Category $category)
    {
        return view('admin.master.form', ['meta' => $this->meta(), 'row' => $category]);
    }

    public function update(Request $request, Category $category)
    {
        $category->update($request->validate([
            'name'        => ['required', 'string', 'max:60', Rule::unique('categories', 'name')->ignore($category->id)],
            'description' => 'nullable|string|max:255',
        ]));

        return redirect()->route('admin.categories.index')->with('status', 'Kategori diperbarui.');
    }

    public function destroy(Category $category)
    {
        $category->delete(); // calculations.category_id menjadi NULL (nullOnDelete)

        return back()->with('status', 'Kategori dihapus.');
    }
}
