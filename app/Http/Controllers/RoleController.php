<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;


class RoleController extends Controller
implements HasMiddleware

{
    public static function middleware(): array
    {
        return  [
            new Middleware('permission:view roles', only: ['index']),
            new Middleware('permission:edit roles', only: ['edit']),
            new Middleware('permission:create roles', only: ['create']),
            new Middleware('permission:delete roles', only: ['destroy']),
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $permissions = Permission::all();
        $query = Role::query();

        if (!empty($request->name)) {
            $search = $request->input('name');
            $query->where('name', 'like', "%$search%");
        }
        $roles = $query->orderBy('name', 'ASC')->paginate(10);

        return view('roles.list', compact('roles', 'permissions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()

    {
        $permissions = Permission::orderBy('name', 'ASC')->get();
        return view('roles.create', compact('permissions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|unique:roles,name',
        ]);

        $role = Role::create([
            'name' => $request->name,
            'guard_name' => 'web',
        ]);

        if (!empty($request->permissions)) {
            $permissions = Permission::whereIn('id', $request->permissions)
                ->where('guard_name', 'web')
                ->get();

            $role->syncPermissions($permissions);
        }

        return to_route('roles.index')->with('success', 'Role Created Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $role = Role::with('permissions')->findOrFail($id);
        $hasPermissions = $role->permissions->pluck('name')->toArray();
        $permissions = Permission::all();

        return  view('roles.edit', compact('role', 'hasPermissions', 'permissions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $validated = $request->validate([
            'name' => 'required|unique:roles,name,' . $id,
        ]);


        $role = Role::findById($id, 'web');

        if (!$role) {
            return to_route('roles.edit', $id)->with('error', 'Role not Found');
        }


        $role->name = $request->name;
        $role->guard_name = 'web';
        $role->save();


        if (!empty($request->permissions)) {

            $permissions = Permission::whereIn('id', $request->permissions)
                ->where('guard_name', 'web')
                ->get();

            $role->syncPermissions($permissions);
        }

        return redirect()->route('roles.index')->with('success', 'Role Updated Successfully');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $role = Role::findById($id, 'web');

        if (!$role) {
            return response()->json([
                'status' => false,
                'error' => 'Sorry role not found',
            ]);
        }

        if ($role->delete()) {
            return response()->json([
                'status' => true,
                'success' => 'role Deleted Successfully',
            ], 200);
        } else {
            return response()->json([
                'status' => false,
                'error' => 'Sorry role not Deleted',
            ], 500);
        }
    }
}
