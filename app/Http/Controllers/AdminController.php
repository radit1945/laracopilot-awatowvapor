<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $stats = [
            'total_products' => 125,
            'total_orders' => 48,
            'total_customers' => 32,
            'revenue' => '$12,450'
        ];

        $recent_orders = [
            ['id' => 1001, 'customer' => 'John Doe', 'date' => '2023-11-15', 'total' => '$125.00', 'status' => 'Completed'],
            ['id' => 1002, 'customer' => 'Jane Smith', 'date' => '2023-11-16', 'total' => '$89.99', 'status' => 'Processing'],
            ['id' => 1003, 'customer' => 'Robert Johnson', 'date' => '2023-11-17', 'total' => '$245.50', 'status' => 'Shipped']
        ];

        return view('admin.dashboard', compact('stats', 'recent_orders'));
    }

    public function products()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $products = [
            ['id' => 1, 'name' => 'Premium Widget', 'category' => 'Widgets', 'price' => '$19.99', 'stock' => 50],
            ['id' => 2, 'name' => 'Deluxe Gadget', 'category' => 'Gadgets', 'price' => '$49.99', 'stock' => 30],
            ['id' => 3, 'name' => 'Ultimate Tool', 'category' => 'Tools', 'price' => '$99.99', 'stock' => 20],
            ['id' => 4, 'name' => 'Basic Widget', 'category' => 'Widgets', 'price' => '$9.99', 'stock' => 100],
            ['id' => 5, 'name' => 'Standard Gadget', 'category' => 'Gadgets', 'price' => '$29.99', 'stock' => 60]
        ];

        return view('admin.products', compact('products'));
    }

    public function orders()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $orders = [
            ['id' => 1001, 'customer' => 'John Doe', 'date' => '2023-11-15', 'total' => '$125.00', 'status' => 'Completed'],
            ['id' => 1002, 'customer' => 'Jane Smith', 'date' => '2023-11-16', 'total' => '$89.99', 'status' => 'Processing'],
            ['id' => 1003, 'customer' => 'Robert Johnson', 'date' => '2023-11-17', 'total' => '$245.50', 'status' => 'Shipped'],
            ['id' => 1004, 'customer' => 'Emily Davis', 'date' => '2023-11-18', 'total' => '$59.99', 'status' => 'Pending'],
            ['id' => 1005, 'customer' => 'Michael Wilson', 'date' => '2023-11-19', 'total' => '$199.99', 'status' => 'Completed']
        ];

        return view('admin.orders', compact('orders'));
    }

    public function customers()
    {
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        $customers = [
            ['id' => 1, 'name' => 'John Doe', 'email' => 'john@example.com', 'phone' => '(555) 123-4567', 'orders' => 5],
            ['id' => 2, 'name' => 'Jane Smith', 'email' => 'jane@example.com', 'phone' => '(555) 234-5678', 'orders' => 3],
            ['id' => 3, 'name' => 'Robert Johnson', 'email' => 'robert@example.com', 'phone' => '(555) 345-6789', 'orders' => 7],
            ['id' => 4, 'name' => 'Emily Davis', 'email' => 'emily@example.com', 'phone' => '(555) 456-7890', 'orders' => 2],
            ['id' => 5, 'name' => 'Michael Wilson', 'email' => 'michael@example.com', 'phone' => '(555) 567-8901', 'orders' => 4]
        ];

        return view('admin.customers', compact('customers'));
    }
}