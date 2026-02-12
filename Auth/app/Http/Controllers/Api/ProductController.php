<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    // Saari Categories dikhane ke liye
    public function getCategories()
    {
        $categories = Category::all();
        return response()->json($categories);
    }

    // Saare Products dikhane ke liye
    public function getProducts()
    {
        // 'with' se category ki details bhi sath ayengi
        $products = Product::with('category')->get();
        return response()->json($products);
    }

    // Naya Product add karna
    public function storeProduct(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'stock_quantity' => 'required|integer',
        ]);

        $product = Product::create($request->all());

        return response()->json(['message' => 'Product added!', 'product' => $product], 201);
    }


    public function updateProduct(Request $request, $id)
{
    $product = Product::find($id);

    if (!$product) {
        return response()->json(['message' => 'Product not found!'], 404);
    }

    // Validation: Yahan hum fields ko optional (nullable) rakhte hain
    $request->validate([
        'category_id' => 'nullable|exists:categories,id',
        'name' => 'nullable|string|max:255',
        'price' => 'nullable|numeric',
        'wholesale_price' => 'nullable|numeric',
        'stock_quantity' => 'nullable|integer',
    ]);

    // Update sirf wahi data karega jo request mein bheja gaya hai
    $product->update($request->all());

    return response()->json([
        'message' => 'Product updated successfully!',
        'product' => $product
    ]);
}

// 8. Product Delete karne ke liye
public function deleteProduct($id)
{
    $product = Product::find($id);

    if (!$product) {
        return response()->json(['message' => 'Product not found!'], 404);
    }

    $product->delete();

    return response()->json([
        'message' => 'Product deleted successfully!'
    ]);
}

    // Nayi Category add karna
    public function storeCategory(Request $request)
{
    // 1. Validation check karein
    $request->validate([
        'name' => 'required|string|unique:categories,name',
    ]);

    // 2. Data create karein
    $category = Category::create([
        'name' => $request->name,
        'slug' => \Illuminate\Support\Str::slug($request->name),
    ]);

    // 3. Ye return hona zaroori hai response dekhne ke liye
    return response()->json([
        'message' => 'Category created!',
        'category' => $category
    ], 201);
}

// 5. Category Update karne ke liye
public function updateCategory(Request $request, $id)
{
    // Pehle check karein ke category exist karti hai?
    $category = Category::find($id);

    if (!$category) {
        return response()->json(['message' => 'Category not found!'], 404);
    }

    // Validation
    $request->validate([
        'name' => 'required|string|unique:categories,name,' . $id,
    ]);

    // Update karein
    $category->update([
        'name' => $request->name,
        'slug' => \Illuminate\Support\Str::slug($request->name),
    ]);

    return response()->json([
        'message' => 'Category updated successfully!',
        'category' => $category
    ]);
}

// 6. Category Delete karne ke liye
public function deleteCategory($id)
{
    $category = Category::find($id);

    if (!$category) {
        return response()->json(['message' => 'Category not found!'], 404);
    }

    // Delete karne se pehle socho: Kya is category mein products hain?
    // Agar migration mein 'cascade' lagaya hai to products bhi ud jayenge
    $category->delete();

    return response()->json([
        'message' => 'Category deleted successfully!'
    ]);
}


}