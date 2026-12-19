<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderBy('id', 'desc')->paginate(10);

        return view('products.index', compact('products'));

    }

    public function create()
    {
        $categories = Category::orderBy('id' , 'desc')->get();
        return view('products.create' , compact($categories));
    }

    public function store(ProductRequest $request)
    {
        $product = Product::create($request->validated());

        return redirect()->route('products.index')->with('success', 'محصول ایجاد شد');
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $product->update($request->validated());

        return redirect()->route('products.index')->with('success', 'محصول ویرایش شد');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')->with('success', 'محصول حذف شد');
    }
}
