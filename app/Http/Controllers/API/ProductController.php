<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{

    // GET /api/products
    public function index()
    {
        return response()->json(Product::all());
    }

    // POST /api/products
    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string',
            'detail' => 'required|string',
        ]);

        $product = Product::create($request->all());

        return response()->json($product, 201);
    }

    // GET /api/products/{id}
    public function show($id)
    {
        $product = Product::find($id) ? Product::find($id) : "Not Available";
        return response()->json($product);
    }

    // PUT/PATCH /api/products/{id}
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'   => 'sometimes|required|string',
            'detail' => 'sometimes|required|string',
        ]);

        $product = Product::find($id);

        if (! $product) {
            return response()->json([
                'message' => 'Product not found'
            ], 404);
        }

        $product->update($request->only(['name', 'detail']));

        return response()->json([
            'message' => 'Product updated successfully',
            'product' => $product
        ]);
    }


    // DELETE /api/products/{id}
    public function destroy(Product $product)
    {
        $product->delete();
        return response()->json(['message' => 'Product deleted']);
    }
 


}
