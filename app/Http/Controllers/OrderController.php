<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

use App\Models\Order;
use Ramsey\Uuid\Uuid as UUID;

class OrderController extends Controller {

    /** Data functions **/

    public function index() {

        // Check if the user has permission to view all orders
        $this->checkSinglePermission('orders.index');

        // Check if the user is an admin
        $orders = Order::all(); 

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

        // Check if the user is an admin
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

    public function store(Request $request) {

        // Check if the user has permission to create orders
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
        return redirect()->route('dashboard.orders')->with('success', 'Order has been created');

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
