<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminUserStoreRequest;
use App\Http\Requests\AdminUserUpdateRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Gate;

class AdminUserController extends Controller
{
    // GET /api/admin/users
    public function index(Request $request)
    {
         if (Gate::denies('admin-only')) {
        return response()->json(['message' => 'Forbidden'], 403);
    }

    return User::paginate(20);
        $perPage = (int) $request->get('per_page', 25);
        $perPage = min(100, max(1, $perPage));

        $users = User::select('id','name','email','role','created_at')
            ->orderBy('id', 'desc')
            ->paginate($perPage);

        return UserResource::collection($users);
    }
       public function show($id)
    {
           if (Gate::denies('admin-only')) {
        return response()->json(['message' => 'Forbidden'], 403);
    }
        $user = User::findOrFail($id);
        return new UserResource($user);
    }

    // POST /api/admin/users
    public function store(AdminUserStoreRequest $request)
{  if (Gate::denies('admin-only')) {
        return response()->json(['message' => 'Forbidden'], 403);
    }


    $validated = $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:6',
        'role' => 'required|in:admin,manager,user',
    ]);

    $user = User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
'password' => Hash::make($validated['password']),
        'role' => $validated['role'],
    ]);
       // return new UserResource($user);

   // return response()->json($user, 201);
   return response()->json([
    'success' => true,
    'message' => 'User created successfully',
], 201);

}

   

    // PUT /api/admin/users/{id}
    public function update(AdminUserUpdateRequest $request, $id)
    {
          if (Gate::denies('admin-only')) {
        return response()->json(['message' => 'Forbidden'], 403);
    }

        $user = User::findOrFail($id);

        $user->name = $request->name ?? $user->name;
        $user->email = $request->email ?? $user->email;
        $user->role = $request->role ?? $user->role;
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->save();
return response()->json([
    'success' => true,
    'message' => 'User updated successfully',
], 200);

      //  return new UserResource($user);
    }

    // DELETE /api/admin/users/{id}
    public function destroy($id)
    {
          if (Gate::denies('admin-only')) {
        return response()->json(['message' => 'Forbidden'], 403);
    }

        $user = User::findOrFail($id);
        $user->delete(); // soft-delete if enabled
        return response()->json(['message' => 'User deleted']);
    }

    // GET /api/admin/users/search?q=...
    public function search(Request $request)
    {
         if (Gate::denies('admin-only')) {
        return response()->json(['message' => 'Forbidden'], 403);
    }
        $q = $request->get('q', '');
        $perPage = (int) $request->get('per_page', 25);
        $perPage = min(100, max(1, $perPage));

        $users = User::where('name', 'like', "%{$q}%")
            ->orWhere('email', 'like', "%{$q}%")
            ->orWhere('role', 'like', "%{$q}%")
            ->select('id','name','email','role','created_at')
            ->orderBy('id', 'desc')
            ->paginate($perPage);

        return UserResource::collection($users);
    }

}