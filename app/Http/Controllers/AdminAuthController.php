<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        if (session('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = [
            'admin@business.com' => ['password' => 'admin123', 'name' => 'Admin User', 'role' => 'admin'],
            'manager@business.com' => ['password' => 'manager123', 'name' => 'Manager User', 'role' => 'manager'],
            'supervisor@business.com' => ['password' => 'supervisor123', 'name' => 'Supervisor User', 'role' => 'supervisor']
        ];

        if (isset($credentials[$request->email]) && $credentials[$request->email]['password'] === $request->password) {
            session([
                'admin_logged_in' => true,
                'admin_user' => $credentials[$request->email]['name'],
                'admin_email' => $request->email,
                'admin_role' => $credentials[$request->email]['role']
            ]);
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function logout()
    {
        session()->forget(['admin_logged_in', 'admin_user', 'admin_email', 'admin_role']);
        return redirect()->route('admin.login');
    }
}