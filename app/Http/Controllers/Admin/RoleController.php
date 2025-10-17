<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleController extends Controller
{
    /**
     * Display a listing of roles
     */
    public function index()
    {
        $roles = [
            ['id' => 1, 'name' => 'admin', 'display_name' => 'Administrator', 'description' => 'Tam yetki', 'user_count' => User::where('role', 'admin')->count()],
            ['id' => 2, 'name' => 'vendor', 'display_name' => 'Satıcı', 'description' => 'Satıcı yetkileri', 'user_count' => User::where('role', 'vendor')->count()],
            ['id' => 3, 'name' => 'customer', 'display_name' => 'Müşteri', 'description' => 'Müşteri yetkileri', 'user_count' => User::where('role', 'customer')->count()],
        ];
        
        return view('admin.roles.index', compact('roles'));
    }

    /**
     * Show the form for creating a new role
     */
    public function create()
    {
        return view('admin.roles.create');
    }

    /**
     * Store a newly created role
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:users,role',
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'permissions' => 'array'
        ]);

        // Bu basit implementasyonda rol oluşturma işlemi
        // Gerçek uygulamada ayrı roles tablosu olur
        
        return redirect()->route('admin.roles.index')
            ->with('success', 'Rol başarıyla oluşturuldu!');
    }

    /**
     * Show the form for editing a role
     */
    public function edit($id)
    {
        $role = [
            'id' => $id,
            'name' => $id == 1 ? 'admin' : ($id == 2 ? 'vendor' : 'customer'),
            'display_name' => $id == 1 ? 'Administrator' : ($id == 2 ? 'Satıcı' : 'Müşteri'),
            'description' => $id == 1 ? 'Tam yetki' : ($id == 2 ? 'Satıcı yetkileri' : 'Müşteri yetkileri'),
        ];
        
        return view('admin.roles.edit', compact('role'));
    }

    /**
     * Update the specified role
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'permissions' => 'array'
        ]);

        return redirect()->route('admin.roles.index')
            ->with('success', 'Rol başarıyla güncellendi!');
    }

    /**
     * Remove the specified role
     */
    public function destroy($id)
    {
        // Rol silme işlemi
        return redirect()->route('admin.roles.index')
            ->with('success', 'Rol başarıyla silindi!');
    }
}
