<?php

namespace App\Http\Controllers\Cms;

use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use App\Http\Controllers\Controller;
use App\Http\Requests\CreateAdminRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): Factory|View
    {
        $query = User::query()->role('admin');

        // Filter by name
        if ($request->filled('name')) {
            $query->where('name', 'like', '%'.$request->input('name').'%');
        }

        // Filter by email
        if ($request->filled('email')) {
            $query->where('email', 'like', '%'.$request->input('email').'%');
        }

        $admins = $query->orderBy('created_at', 'desc')->get();

        return view('admins.index', ['admins' => $admins]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateAdminRequest $request): RedirectResponse
    {
        $admin = User::query()->create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => Hash::make($request->input('password')),
        ]);

        $admin->assignRole('admin');

        return redirect()->route('dashboard.admins.index')->with('success', 'Admin created successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): RedirectResponse
    {
        $admin = User::query()->findOrFail($id);
        $admin->delete();

        return redirect()->route('dashboard.admins.index')->with('success', 'Admin deleted successfully.');
    }
}
