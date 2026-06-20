<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePermissionRequest;
use App\Http\Requests\UpdatePermissionRequest;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    public function index()
    {
        $permissions = Permission::query();
        if (request()->has('query')) {
            $query = request()->input('query');
            $permissions = $permissions
                ->whereRaw('LOWER(name) LIKE ?', ['%' . strtolower($query) . '%'])
                ->orderBy('id', 'desc')
                ->get();
        } else {
            $permissions = $permissions->orderBy('id', 'desc')->paginate(8);
        }

        return sendResponse("Permissions reterived successfully.", [$permissions], []);
    }

    public function store(StorePermissionRequest $request)
    {
        $request->validated();
        try {
            $permission = Permission::create([
                'name' => $request->name,
                'guard_name' => 'web'
            ]);
        } catch (QueryException $e) {
            return sendResponse("Error Occured.", [], [$e->getMessage()]);
        }
        return sendResponse("Permission created successfully.", [$permission]);
    }

    public function update(UpdatePermissionRequest $request)
    {
        $request->validated();
        try {
            $permission = Permission::find($request->id);
            $permission->update(['name' => $request->name ? $request->name : $permission->name]);
        } catch (QueryException $e) {
            return sendResponse("Error Occured.", [], [$e->getMessage()]);
        }

        return sendResponse("Permission updated successfully.", [$permission]);
    }

    public function delete(Request $request)
    {
        try {
            Permission::where('id', $request->id)->delete();
        } catch (QueryException $e) {
            return sendResponse("Error Occured.", [], [$e->getMessage()]);
        }

        return sendResponse("Permission deleted successfully.", []);
    }
    public function all()
    {
        return sendResponse("Permissions", Permission::all());
    }
}
