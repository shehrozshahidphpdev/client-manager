<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Routing\Controllers\HasMiddleware;


class UserController extends Controller
implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view users', only: ['index']),
            new Middleware('permission:edit users', only: ['edit']),
            new Middleware('permission:delete users', only: ['destroy']),
            new Middleware('permission:create users', only: ['create']),
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $roles = Role::all();
        $query = User::query();

        if (!empty($request->name)) {
            $search = $request->input('name');
            $query->where('name', 'like', "%$search%");
        }

        if (!empty($request->email)) {
            $search = $request->input('email');
            $query->where('email', 'like', "%$search%");
        }

        $users = $query->orderBy('name')->paginate(20);
        return view('users.list', compact('users', 'roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::orderBy('name', 'ASC')->where('guard_name', 'web')->get();
        return view('users.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validations = Validator::make($request->all(), [
            'name' => 'required|min:3',
            'email' => 'required|unique:users,email|email',
            'roles' => 'nullable|array',
            'password' => 'required|confirmed|min:8',
        ]);

        if ($validations->fails()) {
            return to_route('users.create')->withInput()->withErrors($validations);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        try {
            $user->syncRoles($request->roles ?? []);
        } catch (\Spatie\Permission\Exceptions\RoleDoesNotExist $e) {
            return redirect()->route('users.create')
                ->withErrors(['roles' => 'One or more selected roles do not exist.']);
        }


        return redirect()->route('users.index')->with('success', 'User created successfully');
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
        $user = User::findOrFail($id);
        $roles = Role::all();

        if (!$user) {
            return to_route('users.index', $id)->with('error', 'User not Found');
        }

        return view('users.edit', compact('user', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $validations = Validator::make($request->all(), [
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'roles' => 'nullable|array',
            'password' => 'nullable|confirmed|min:8',
        ]);

        if ($validations->fails()) {
            return redirect()->route('users.edit', $id)
                ->withInput()
                ->withErrors($validations);
        }


        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $updateData['password'] = bcrypt($request->password);
        }
        // dd($updateData);
        $hello =  $user->update($updateData);

        try {
            $user->syncRoles($request->roles ?? []); // Empty array removes all roles
        } catch (\Spatie\Permission\Exceptions\RoleDoesNotExist $e) {
            return redirect()->route('users.edit', $id)
                ->withErrors(['roles' => 'One or more selected roles do not exist.']);
        }

        return redirect()->route('users.index')->with('success', 'User updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'status' => false,
                'error' => 'Sorry, user not found',
            ]);
        }

        if ($user->delete()) {
            return response()->json([
                'status' => true,
                'success' => 'User Deleted Successfully',
            ], 200);
        } else {
            return response()->json([
                'status' => false,
                'error' => 'Sorry, user not deleted',
            ], 500);
        }
    }
}