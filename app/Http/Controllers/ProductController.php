<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

use App\Models\Product;
use Ramsey\Uuid\Uuid as UUID;

class ProductController extends Controller {

    /** Data functions **/

    public function index() {

        // Check if the user has permission to view all products
        $this->checkSinglePermission('products.index');

        // Check if the user is an admin
        $products = Product::all(); 

        if (API_RESPONSE) {
            return response()->json([
                'status' => 'success',
                'data' => $products
            ]);
        }
        return view('pages.account.products.index', compact('products'));
    }

    public function show($id) {

        // Check if the user has permission to view a specific product
        $this->checkSinglePermission('products.show');

        // Check if the user is an admin
        $product = Product::find($id);

        if (!$product) {
            if (API_RESPONSE) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Product not found'
                ], 404);
            }
            return redirect()->route('dashboard.products')->with('error', 'Product not found');
        }

        if (API_RESPONSE) {
            return response()->json([
                'status' => 'success',
                'data' => $product
            ]);
        }
        return view('pages.account.products.manage', ['mode' => 'view', 'product' => $product]);
    }






    public function create() {

        // Check if the user has permission to get the page to create products
        $this->checkSinglePermission('products.create');

        return view('pages.account.products.manage', ['mode' => 'add']);
    }

    public function store(Request $request) {

        // Check if the user has permission to create products
        $this->checkSinglePermission('products.store');

        $data = $request->only('name', 'description', 'specifications', 'stock', 'price', 'media_id');

        $validation = $this->validate($data, [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'specifications' => ['nullable', 'string'],
            'stock' => ['required', 'integer', 'min:0', 'max:2147483647'],
            'price' => ['required', 'decimal:0,2', 'min:0', 'max:100000000000'],
            'media_id' => ['required', 'exists:media,id'],
        ]);

        if ($validation['success'] == false) return $validation['redirect'];

        // Create the product
        $product = Product::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'specifications' => $data['specifications'] ?? null,
            'stock' => $data['stock'],
            'price' => $data['price'],
            'media_id' => $data['media_id'],
        ]);

        // Send the admins an email about the new product
        //event(new ProductStored($product));

        if (API_RESPONSE) {
            return response()->json([
                'status' => 'success',
                'message' => 'Product has been created',
                'data' => $product
            ]);
        }
        return redirect()->route('dashboard.products')->with('success', 'Product has been created');

    }






    public function edit($id) {

        // Check if the user has permission to get the page to update the products
        $this->checkSinglePermission('products.edit');

        $product = Product::find($id);

        if (!$product) {
            return redirect()->route('dashboard.products')->with('error', 'Product not found');
        }

        return view('pages.account.products.manage', ['mode' => 'edit', 'product' => $product]);
    }

    public function update(Request $request, $id) {

        // Check if the user has permission to update the products
        $this->checkSinglePermission('products.update');

        $product = Product::find($id);

        if (!$product) {
            if (API_RESPONSE) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Product not found'
                ], 404);
            }
            return redirect()->route('dashboard.products')->with('error', 'Product not found');
        }

        $data = $request->only('name', 'description', 'specifications', 'stock', 'price', 'media_id');

        $validation = $this->validate($data, [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'specifications' => ['nullable', 'string'],
            'stock' => ['required', 'integer', 'min:0', 'max:2147483647'],
            'price' => ['required', 'decimal:0,2', 'min:0', 'max:100000000000'],
            'media_id' => ['required', 'exists:media,id'],
        ]);

        if ($validation['success'] == false) return $validation['redirect'];

        $product->update([
            'name' => $data['name'] ?? $product->name,
            'description' => $data['description'] ?? $product->description,
            'specifications' => $data['specifications'] ?? $product->specifications,
            'stock' => $data['stock'] ?? $product->stock,
            'price' => $data['price'] ?? $product->price,
            'media_id' => $data['media_id'] ?? $product->media_id,
        ]);

        if (API_RESPONSE) {
            return response()->json([
                'status' => 'success',
                'message' => 'Product has been updated',
                'data' => $product
            ]);
        }
        return redirect()->route('dashboard.products')->with('success', 'Product has been updated');

    }






    public function trash($id) {

        // Check if the user has permission to get the page to delete products
        $this->checkSinglePermission('products.trash');

        $product = Product::find($id);

        if (!$product) {
            return redirect()->route('dashboard.products')->with('error', 'Product not found');
        }

        return view('pages.account.products.manage', ['mode' => 'delete', 'product' => $product]);
    }

    public function destroy($id) {

        // Check if the user has permission to delete products
        $this->checkSinglePermission('products.destroy');

        $product = Product::find($id);

        if (!$product) {
            if (API_RESPONSE) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Product not found'
                ], 404);
            }
            return redirect()->route('dashboard.products')->with('error', 'Product not found');
        }

        $product->delete();

        if (API_RESPONSE) {
            return response()->json([
                'status' => 'success',
                'message' => 'Product has been deleted'
            ]);
        }
        return redirect()->route('dashboard.products')->with('success', 'Product has been deleted');
    }

}
