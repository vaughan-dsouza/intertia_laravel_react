<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


class AuthController extends Controller
{
    public function getLogin()
    {
       return inertia('Auth/Login');
    }

    public function register(Request $request){
        $fields = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|confirmed',
        ]);

        $fields['password'] = Hash::make($fields['password']);
        $user = User::create($fields);
        $token = $user->createToken($request->name);

        return response()->json([
            'user' => $user,
            'token' => $token
        ], 201);
    }


    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Log in via web guard (session)
        if (! Auth::attempt($credentials, remember: true)) {
            return response()->json([
                'message' => 'The provided credentials are incorrect.',
            ], 422);
        }

        $request->session()->regenerate();

        $user = $request->user(); //equivalent to auth()->user() or Auth::user()

        // Optional: token for API clients
        $user->tokens()->delete(); // if you want 1 token at a time
        $token = $user->createToken($user->name)->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
        ]);
    }


    public function logout(Request $request)
    {
        // Revoke current Sanctum token (if using token auth)
        if ($request->user() && $request->user()->currentAccessToken()) {
            $request->user()->currentAccessToken()->delete();
        }

        // Log out of the web guard (session)
        Auth::guard('web')->logout();

        // Invalidate and regenerate session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'message' => 'You are logged out.',
        ]);
    }

}


/* Auth::attempt($credentials, remember: true) 
After the normal session expires or the browser is closed, if the user comes back and the normal laravel_session cookie is missing 
but the remember_web_* cookie is still present:
Laravel reads that cookie, matches the user + token against the database, and automatically logs the user back in.
A new remember token is generated and stored on the user and updated in the cookie (so it can’t be replayed indefinitely).

-Auth() (or Auth::) is Laravel’s authentication façade:
It’s a front for the auth manager, which knows about your different guards (web, api, sanctum, etc.) and providers (how to fetch users from storage).​
Auth::guard('web') returns the web guard; Auth::guard('api') returns the api guard, etc.
Auth::user() / auth()->user() read the currently authenticated user from the active guard, which means:
It looks in the session (for the web guard) for the stored user ID.
It loads the user model via the configured user provider.

Common methods:
attempt($credentials, $remember) — try to log in with given credentials; sets session (and optionally remember cookie) on success.
login($user, $remember) — log in a specific user model instance.
check() — returns true if a user is currently authenticated.
id() — returns the authenticated user’s primary key.
logout() — clears the user from the guard and (for web) from the session.​ 

-Why invalidate() and regenerateToken() on logout?
invalidate():
Clears all data associated with the current session and marks the session ID as invalid so it can’t be reused.
regenerateToken():
Generates a new CSRF token and stores it in the new (empty) session.
Ensures the old CSRF token (which might be known or stored in browser history) cannot be used against a new user or session.

Together, these steps:
After login:
New session ID → safe, authenticated session.
After logout:
Old session and CSRF token are fully discarded.

Any lingering tabs or requests with the old ID/token are useless. */