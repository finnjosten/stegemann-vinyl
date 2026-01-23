<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

use App\Models\Order;
use App\Models\Product;
use Ramsey\Uuid\Uuid as UUID;

class OrderController extends Controller {

    /** Data functions **/

    public function index() {

        // Check if the user has permission to view all orders
        $this->checkSinglePermission('orders.index');

        $isAdmin = $this->checkSinglePermission('orders.index.admin', false);
        $canViewSelf = $this->checkSinglePermission('orders.index.self', false) || $this->checkSinglePermission('orders.index', false);
        $showAll = request()->boolean('all');

        if ($isAdmin && $showAll) {
            // User is admin, can view any orders
            $orders = Order::all();
        } elseif ($canViewSelf) {
            // User is not admin, can only view their own orders
            $orders = Order::where('user_id', Auth::id())->get();
        } else {
            if (API_RESPONSE) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'You do not have permission to view orders'
                ], 403);
            }
            return redirect()->route('dashboard')->with('error', 'You do not have permission to view orders');
        }

        if (API_RESPONSE) {
            return response()->json([
                'status' => 'success',
                'data' => $orders
            ]);
        }
        return view('pages.account.orders.index', compact('orders'));
    }

    public function show($id) {

        // Check if the user has permission to view a specific order
        $this->checkSinglePermission('orders.show');

        $isAdmin = $this->checkSinglePermission('orders.show.admin', false);
        $canViewSelf = $this->checkSinglePermission('orders.show.self', false) || $this->checkSinglePermission('orders.show', false);

        if ($isAdmin) {
            // User is admin, can view any order
            $order = Order::find($id);
        } elseif ($canViewSelf) {
            // User is not admin, can only view their own order
            $order = Order::where('id', $id)->where('user_id', Auth::id())->first();
        } else {
            if (API_RESPONSE) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'You do not have permission to view this order'
                ], 403);
            }
            return redirect()->route('dashboard.orders')->with('error', 'You do not have permission to view this order');
        }

        if (!$order) {
            if (API_RESPONSE) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Order not found'
                ], 404);
            }
            return redirect()->route('dashboard.orders')->with('error', 'Order not found');
        }

        if (API_RESPONSE) {
            return response()->json([
                'status' => 'success',
                'data' => $order
            ]);
        }
        return view('pages.account.orders.manage', ['mode' => 'view', 'order' => $order]);
    }






    public function create() {

        // Check if the user has permission to get the page to create orders
        $this->checkSinglePermission('orders.create');

        return view('pages.account.orders.manage', ['mode' => 'add']);
    }

    public function storePublic(Request $request) {
        $data = $request->only("email", "products", "price");

        $validation = $this->validate($data, [
            'email' => ['required', 'email'],
            'price' => ['required', 'numeric'],
            'products' => ['required', 'json'],
        ]);

        if ($validation['success'] == false) return $validation['redirect'];



        // Price check step 1: Decode products and calculate total price
        // Reason: Check if client side changed price input but not products
        // Technically redundant as DB check is better but it cant hurt to do this.
        $products = json_decode($data['products'], true);
        $calculatedTotal = 0;
        $missedProducts = false;
        foreach ($products as $product) {
            if (isset($product['price']) && isset($product['quantity'])) {
                $calculatedTotal += $product['price'] * $product['quantity'];
            } else {
                $missedProducts = true;
            }
        }

        // Initial check for missed products
        if ($missedProducts) {
            if (API_RESPONSE) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'One or more products are missing price or quantity information. Order could not be completed.'
                ], 400);
            }
            return redirect()->back()->with('error', 'One or more products are missing price or quantity information. Order could not be completed.')->withInput();
        }

        // Initial price comparison
        if (round($calculatedTotal, 2) != round($data['price'], 2)) {
            if (API_RESPONSE) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'The provided total price does not match the calculated total price. Order could not be completed.'
                ], 400);
            }
            return redirect()->back()->with('error', 'The provided total price does not match the calculated total price. Order could not be completed.')->withInput();
        }



        // Price check step 2: Get products based on ID from the DB and calculate total price again (to prevent manipulation)
        // Reason: Client side price can be manipulated, so we need to get the real prices from the DB
        $products = json_decode($data['products'], true);
        $realProducts = [];
        $calculatedTotal = 0;
        $missedProducts = false;

        foreach ($products as $product) {
            $dbProduct = Product::find($product['id']);
            if ($dbProduct && isset($product['quantity'])) {
                $calculatedTotal += $dbProduct->price * $product['quantity'];

                // Add product to the real products list with quantity
                $dbProduct->quantity = $product['quantity'];
                $realProducts[] = $dbProduct;
            } else {
                $missedProducts = true;
            }
        }

        // Final check for missed products
        if ($missedProducts) {
            if (API_RESPONSE) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'One or more products could not be found in our system. Order could not be completed.'
                ], 400);
            }
            return redirect()->back()->with('error', 'One or more products could not be found in our system. Order could not be completed.')->withInput();
        }

        // Final price comparison
        if (round($calculatedTotal, 2) != round($data['price'], 2)) {
            if (API_RESPONSE) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'The provided total price does not match the calculated total price from our system. Order could not be completed.'
                ], 400);
            }
            return redirect()->back()->with('error', 'The provided total price does not match the calculated total price from our system. Order could not be completed.')->withInput();
        }



        // Create the order
        $order = Order::create([
            'email' => $data['email'],
            'user_id' => Auth::id() ?? null,
            'products' => $data['products'],
            'status_id' => 1, // Default status 'Pending'
            'price' => $data['price'],
        ]);



        // Link products to order in pivot table
        foreach ($realProducts as $product) {
            if (!$product) {
                // Remove the created order due to invalid product
                $order->delete();

                if (API_RESPONSE) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Something went wrong with setting up the link from order to product. Please try again later!'
                    ], 400);
                }
                return redirect()->back()->with('error', 'Something went wrong with setting up the link from order to product. Please try again later!')->withInput();
            }

            // Add pivot table entry
            DB::table('order_product')->insert([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'product_quantity' => $product->quantity,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }

        // Send the user an email about their account creation
        //event(new UserStored($user));

        if (API_RESPONSE) {
            return response()->json([
                'status' => 'success',
                'message' => 'Order has been created',
                'data' => $order
            ]);
        }

        if (Auth::check()) {
            return redirect()->route('dashboard.orders')->with('success', 'Order has been created');
        }
        return redirect()->route('redirects.home')->with('success', 'Order has been created');
    }

    public function store(Request $request) {

        if (API_RESPONSE) {
            return response()->json([
                'status' => 'error',
                'message' => 'Not yet implemented'
            ], 400);
        }
        return redirect()->route('dashboard.orders')->with('error', 'Not yet implemented.');

        /* // Check if the user has permission to create orders
        $this->checkSinglePermission('orders.store');

        $data = $request->only('name', 'email', 'uuid', 'password', 'password_confirmation', 'role_id', 'blocked', 'verified');

        $validation = $this->validate($data, [
            'name' => ['required'],
            'email' => ['required', 'email', 'unique:users'],
            'role_id' => ['required', 'exists:roles,id'],
            'uuid' => ['nullable', 'unique:users'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        if ($validation['success'] == false) return $validation['redirect'];

        // Directly use request data for checkboxes instead of validation
        // This handles the case when checkboxes are unchecked
        $admin = $request->has('admin') ? true : false;
        $blocked = $request->has('blocked') ? true : false;
        $verified = $request->has('verified') ? true : false;

        foreach (['admin', 'blocked', 'verified'] as $field) {
            $$field = false; // Default to current value
            if ($request->has($field)) {
                $$field = ($request->input($field) == 'on' || $request->input($field) == '1') ? true : false;
            }
        }

        if (!isset($data['uuid']) || empty($data['uuid'])) $data['uuid'] = UUID::uuid4()->toString();

        // Create the order
        $order = Order::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'uuid' => $data['uuid'] ?? UUID::uuid4()->toString(),
            'password' => bcrypt($data['password']),
            'role_id' => $data['role_id'],
            'blocked' => $blocked,
            'verified' => $verified,
        ]);

        // Send the user an email about their account creation
        //event(new UserStored($user));

        if (API_RESPONSE) {
            return response()->json([
                'status' => 'success',
                'message' => 'Order has been created',
                'data' => $order
            ]);
        }
        return redirect()->route('dashboard.orders')->with('success', 'Order has been created'); */

    }






    public function edit($id) {

        // Check if the user has permission to get the page to update the orders
        $this->checkSinglePermission('orders.edit');

        $order = Order::find($id);

        if (!$order) {
            return redirect()->route('dashboard.orders')->with('error', 'Order not found');
        }

        return view('pages.account.orders.manage', ['mode' => 'edit', 'order' => $order]);
    }

    public function update(Request $request, $id) {

        // Check if the user has permission to update the orders
        $this->checkSinglePermission('orders.update');

        $order = Order::find($id);

        if (!$order) {
            if (API_RESPONSE) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Order not found'
                ], 404);
            }
            return redirect()->route('dashboard.orders')->with('error', 'Order not found');
        }

        $data = $request->only('name', 'email', 'role_id', 'blocked', 'verified');

        $validation = $this->validate($data, [
            'name' => 'required',
            'email' => 'required|email',
            'role_id' => 'required|exists:roles,id',
        ]);

        if ($validation['success'] == false) return $validation['redirect'];

        // Directly use request data for checkboxes instead of validation
        // This handles the case when checkboxes are unchecked
        $admin = $request->has('admin') ? true : false;
        $blocked = $request->has('blocked') ? true : false;
        $verified = $request->has('verified') ? true : false;

        foreach (['admin', 'blocked', 'verified'] as $field) {
            $$field = $user->$field; // Default to current value
            if ($request->has($field)) {
                $$field = ($request->input($field) == 'on' || $request->input($field) == '1') ? true : false;
            }
        }

        $order->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'role_id' => $data['role_id'],
            'blocked' => $blocked,
            'verified' => $verified,
        ]);

        if (API_RESPONSE) {
            return response()->json([
                'status' => 'success',
                'message' => 'Order has been updated',
                'data' => $order
            ]);
        }
        return redirect()->route('dashboard.orders')->with('success', 'Order has been updated');

    }






    public function trash($id) {

        // Check if the user has permission to get the page to delete orders
        $this->checkSinglePermission('orders.trash');

        $order = Order::find($id);

        if (!$order) {
            return redirect()->route('dashboard.orders')->with('error', 'Order not found');
        }

        return view('pages.account.orders.manage', ['mode' => 'delete', 'order' => $order]);
    }

    public function destroy($id) {

        // Check if the user has permission to delete orders
        $this->checkSinglePermission('orders.destroy');

        $order = Order::find($id);

        if (!$order) {
            if (API_RESPONSE) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Order not found'
                ], 404);
            }
            return redirect()->route('dashboard.orders')->with('error', 'Order not found');
        }

        $order->delete();

        if (API_RESPONSE) {
            return response()->json([
                'status' => 'success',
                'message' => 'Order has been deleted'
            ]);
        }
        return redirect()->route('dashboard.orders')->with('success', 'Order has been deleted');
    }

}
