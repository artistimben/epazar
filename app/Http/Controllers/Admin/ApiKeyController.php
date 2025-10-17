<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ApiKeyController extends Controller
{
    public function index(): View
    {
        $apiKeys = DB::table('api_keys')
            ->orderBy('created_at', 'desc')
            ->get();

        $stats = [
            'total_keys' => $apiKeys->count(),
            'active_keys' => $apiKeys->where('is_active', true)->count(),
            'expired_keys' => $apiKeys->where('expires_at', '<', now())->count(),
        ];

        return view('admin.api-keys.index', compact('apiKeys', 'stats'));
    }

    public function create(): View
    {
        return view('admin.api-keys.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'permissions' => 'required|array',
            'permissions.*' => 'in:read,write,delete,admin',
            'expires_at' => 'nullable|date|after:now',
            'is_active' => 'boolean',
        ]);

        $apiKey = Str::random(64);
        $hashedKey = hash('sha256', $apiKey);

        DB::table('api_keys')->insert([
            'name' => $request->name,
            'description' => $request->description,
            'api_key' => $hashedKey,
            'permissions' => json_encode($request->permissions),
            'expires_at' => $request->expires_at,
            'is_active' => $request->boolean('is_active', true),
            'last_used_at' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.api-keys.index')
            ->with('success', 'API anahtarı oluşturuldu.')
            ->with('api_key', $apiKey); // Show the key only once
    }

    public function edit($id): View
    {
        $apiKey = DB::table('api_keys')->find($id);
        
        if (!$apiKey) {
            abort(404);
        }

        $apiKey->permissions = json_decode($apiKey->permissions, true);

        return view('admin.api-keys.edit', compact('apiKey'));
    }

    public function update(Request $request, $id)
    {
        $apiKey = DB::table('api_keys')->find($id);
        
        if (!$apiKey) {
            abort(404);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'permissions' => 'required|array',
            'permissions.*' => 'in:read,write,delete,admin',
            'expires_at' => 'nullable|date|after:now',
            'is_active' => 'boolean',
        ]);

        DB::table('api_keys')->where('id', $id)->update([
            'name' => $request->name,
            'description' => $request->description,
            'permissions' => json_encode($request->permissions),
            'expires_at' => $request->expires_at,
            'is_active' => $request->boolean('is_active', true),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.api-keys.index')
            ->with('success', 'API anahtarı güncellendi.');
    }

    public function destroy($id)
    {
        $apiKey = DB::table('api_keys')->find($id);
        
        if (!$apiKey) {
            abort(404);
        }

        DB::table('api_keys')->where('id', $id)->delete();

        return redirect()->route('admin.api-keys.index')
            ->with('success', 'API anahtarı silindi.');
    }

    public function toggle($id)
    {
        $apiKey = DB::table('api_keys')->find($id);
        
        if (!$apiKey) {
            abort(404);
        }

        DB::table('api_keys')->where('id', $id)->update([
            'is_active' => !$apiKey->is_active,
            'updated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'is_active' => !$apiKey->is_active
        ]);
    }

    public function regenerate($id)
    {
        $apiKey = DB::table('api_keys')->find($id);
        
        if (!$apiKey) {
            abort(404);
        }

        $newApiKey = Str::random(64);
        $hashedKey = hash('sha256', $newApiKey);

        DB::table('api_keys')->where('id', $id)->update([
            'api_key' => $hashedKey,
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.api-keys.index')
            ->with('success', 'API anahtarı yenilendi.')
            ->with('api_key', $newApiKey); // Show the new key only once
    }

    public function usage($id): View
    {
        $apiKey = DB::table('api_keys')->find($id);
        
        if (!$apiKey) {
            abort(404);
        }

        $usage = DB::table('api_usage_logs')
            ->where('api_key_id', $id)
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.api-keys.usage', compact('apiKey', 'usage'));
    }
}