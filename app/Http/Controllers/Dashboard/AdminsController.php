<?php

namespace App\Http\Controllers\Dashboard;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Role;
use Exception;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class AdminsController extends Controller
{
    public function index()
    {
        $request = request();
        $filters = $request->only('name', 'status');
        $admins = Admin::withCount('roles');
        if (!empty($filters['name'])) {
            $admins->where('name', 'like', "%$filters[name]%");
        }
        if (!empty($filters['status'])) {
            $admins->where('status', $filters['status']);
        }
        $admins = $admins->paginate(10);
        return view('dashboard.admins.index', compact('admins'));
    }


    public function create()
    {
        $roles = Role::all();
        return view('dashboard.admins.create', compact('roles'));
    }


    public function store()
    {
        DB::transaction(function () {
            $data = request()->validate([
                'name' => 'required|string|max:255',
                'username' => 'required|string|max:255|unique:admins,username',
                'email' => 'required|string|email|max:255|unique:admins,email',
                'password' => 'required|string|min:8|confirmed',
                'phone_number' => 'required|string|min:11|max:20|unique:admins,phone_number',
                'status' => 'in:active,inactive',
                'roles' => 'nullable|array',
                'roles.*' => 'exists:roles,id',
            ]);

            $data['password'] = bcrypt($data['password']);
            $roleIds = Arr::pull($data, 'roles', []);
            $data['super_admin'] = false;
            $admin = Admin::create($data);
            $admin->roles()->sync($roleIds);
        });


        return redirect()->route('dashboard.admins.index')->with('success', 'Admin created successfully.');
    }

    public function show(Admin $admin)
    {
        $admin->load('roles');
        return view('dashboard.admins.show', compact('admin'));
    }

    public function edit(Admin $admin)
    {
        $roles = Role::all();
        return view('dashboard.admins.edit', compact('admin', 'roles'));
    }
    public function update(Request $request, Admin $admin)
    {
        $data = request()->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:admins,username,' . $admin->id,
            'email' => 'required|string|email|max:255|unique:admins,email,' . $admin->id,
            'phone_number' => 'required|string|min:11|max:13|unique:admins,phone_number,' . $admin->id,
            'password' => 'nullable|string|min:8|confirmed',
            'status' => 'sometimes|in:active,inactive',
            'roles' => 'sometimes|array',
            'roles.*' => 'exists:roles,id',

        ]);

        DB::transaction(function () use ($admin, $request, $data) {

            $rolesId = Arr::pull($data, 'roles');
            if (empty($data['password'])) {
                unset($data['password']);
            } else {
                $data['password'] = bcrypt($data['password']);
            }
            $admin->update($data);
            if ($request->exists('roles_present')) {
                $admin->roles()->sync($rolesId ?? []);
            }
        });

        return redirect()->route('dashboard.admins.index')->with('success', 'Admin updated successfully.');
    }

    public function destroy($id)
    {
        Admin::destroy($id);
        return redirect()
        ->route('dashboard.admins.index')
        ->with('success', 'Admin deleted successfully.');
    }
}
