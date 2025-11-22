<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;

use App\Http\Resources\UserResource;

use App\Models\User;

class AuthController extends Controller
{
   public function register(RegisterRequest $request)
{
   // dd($request->all());

    $cached = Cache::pull('captcha_'.$request->captcha_key);
    if($cached === null || intval($request->captcha_answer) !== intval($cached)){
        return response()->json(['message'=>'Captcha failed'],422);
    }

    $user = User::create([
        'name'=>$request->name,
        'email'=>$request->email,
        'password'=>Hash::make($request->password),
        'role'=>'user',
    ]);

    $token = $user->createToken('api-token')->plainTextToken;
return response()->json([
    'user' => new UserResource($user),
    'token' => $token
]);

}
 public function login(LoginRequest $request)
    {
        // validate captcha
        $cached = Cache::pull('captcha_'.$request->captcha_key);
        if ($cached === null || (int)$request->captcha_answer !== (int)$cached) {
            return response()->json(['message' => 'Invalid captcha'], 422);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Invalid credentials'],
            ]);
        }

        // revoke old tokens if you want (optional)
        // $user->tokens()->delete();

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => new UserResource($user)
        ]);
    }
      public function user(Request $request)
    {
        return new UserResource($request->user());
    }
    
    public function logout(Request $request)
    {
        $user = $request->user();
        if ($user && $request->user()->currentAccessToken()) {
            $request->user()->currentAccessToken()->delete();
        }
        return response()->json(['message' => 'Logged out.']);
    }
    public function profile(Request $request)
{
    return new UserResource($request->user());
}
public function updateProfile(Request $request)
{
    $user = $request->user();

    $request->validate([
        'name' => 'sometimes|string|max:255',
        'email' => 'sometimes|email|unique:users,email,' . $user->id,
    ]);

    $user->update($request->only('name', 'email'));

    return response()->json([
        'message' => 'Profile updated successfully',
        'user' => new UserResource($user),
    ]);
}

}
