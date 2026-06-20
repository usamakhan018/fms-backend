<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use App\Http\Resources\RoleResource;
use App\Http\Resources\UserRoleResource;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::query();
        if (request()->has('query')) {
            $query = request()->input('query');
            $roles = $roles
                ->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($query) . '%'])
                ->where('name', '!=', 'Super Admin')
                ->with('permissions')
                ->orderBy('id', 'desc')
                ->get();
        } else {
            $roles = $roles
                ->where('name', '!=', 'Super Admin')
                ->with('permissions')
                ->orderBy('id', 'desc')
                ->paginate(8);
        }

        return sendResponse("Roles reterived successfully.", new RoleResource($roles), []);
    }

    public function store(StoreRoleRequest $request)
    {
        if (Gate::denies("Role create")) {
            return sendResponse("You don't have the permission to perform this action.", []);
        }

        $request->validated();
        try {
            $role = Role::create([
                'name' => $request->name,
                'company_id' => Auth::id(),
                'guard_name' => 'web'
            ]);
        } catch (QueryException $e) {
            return sendResponse("Error Occured.", [], [$e->getMessage()], 400);
        }

        $perms = $request->permissions ? $request->permissions : [];
        $permissions = [];
        foreach ($perms as $perm) {
            $permissions[] = Permission::find($perm);
            $role->syncPermissions($permissions);
        }
        return sendResponse("Role created successfully.", [$role->load('permissions')]);
    }

    public function update(UpdateRoleRequest $request)
    {
        if (Gate::denies("Role update")) {
            return sendResponse("You don't have the permission to perform this action.", []);
        }

        $request->validated();
        try {
            $role = Role::find($request->id);
            $role->update($request->all());
        } catch (QueryException $e) {
            return sendResponse("Error Occured.", [], [$e->getMessage()]);
        }

        $perms = $request->permissions ? $request->permissions : [];
        $permissions = [];
        foreach ($perms as $perm) {
            $permissions[] = Permission::find($perm);
        }
        $role->syncPermissions($permissions);
        return sendResponse("Role updated successfully.", [$role->load('permissions')]);
    }

    public function edit($id)
    {
        $role = Role::with('permissions')->find($id);
        return sendResponse("Role", new UserRoleResource($role));
    }

    public function delete(Request $request)
    {
        if (Gate::denies("Role delete")) {
            return sendResponse("You don't have the permission to perform this action.", []);
        }

        try {
            Role::where('id', $request->id)->delete();
        } catch (QueryException $e) {
            return sendResponse("Error Occured.", [], [$e->getMessage()]);
        }
        return sendResponse("Role deleted successfully.", []);
    }

    public function perms()
    {
        if (Gate::denies("Permission access")) {
            return sendResponse("You don't have the permission to perform this action.", []);
        }
        return sendResponse("Permissions", Permission::all());
    }

    public function all()
    {
        return sendResponse("Roles", Role::where('name', '!=', 'Driver')->where('name', '!=', 'Investor')->where('name', '!=', 'Company')->get());
    }
}
