<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Permission;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class PermissionController extends Controller
implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view permissions', only: ['index']),
            new Middleware('permission:edit permissions', only: ['edit']),
            new Middleware('permission:delete permissions', only: ['destroy']),
            new Middleware('permission:create permissions', only: ['create']),
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Permission::query();

        if (!empty($request->name)) {
            $search = $request->input('name');
            $query->where('name', 'like', "%$search%");
        }
        $permissions = $query->orderBy('name', 'ASC')->paginate(25);
        return view('permissions.list', compact('permissions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('permissions.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:permissions,name',
        ]);

        $names = array_map('trim', explode(',', $request->name));
        $created = [];

        foreach ($names as $name) {
            if (!Permission::where('name', $name)->exists()) {
                $created[] = Permission::create([
                    'name' => $name,
                    'guard_name' => 'web',
                ]);
            }
        }

        return redirect()->route('permissions.index')->with('success', count($created) . ' permission(s) created.');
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
        $permission = Permission::findById($id, 'web');
        return view('permissions.edit', compact('permission'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validations = Validator::make($request->all(), [
            'name' => 'required|unique:permissions,name',
        ]);

        $permission = Permission::findById($id, 'web');

        if (!$permission) {
            return to_route('permissions.index')->with('error', 'Permission not found.');
        }

        if ($validations->fails()) {
            return to_route('permissions.edit', $permission->id)->withInput()->withErrors($validations);
        }

        $permission->update([
            'name' => $request->name,
            'guard_name' => 'web',
        ]);

        return to_route('permissions.index')->with('success', 'Permission Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $permission = Permission::findById($id, 'web');

        if (!$permission) {
            return response()->json([
                'status' => false,
                'error' => 'Sorry Permission not found',
            ]);
        }

        if ($permission->delete()) {
            return response()->json([
                'status' => true,
                'success' => 'Permission Deleted Successfully',
            ], 200);
        } else {
            return response()->json([
                'status' => false,
                'error' => 'Sorry Permission not Deleted',
            ], 500);
        }
    }

    public function search() {}
}
