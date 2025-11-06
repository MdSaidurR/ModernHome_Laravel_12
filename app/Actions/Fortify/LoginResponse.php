<?php

namespace App\Actions\Fortify;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class LoginResponse implements LoginResponseContract
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Redirect user after login based on user type.
     */
    public function toResponse($request)
    {
        $user = $request->user();

        if ($user->status !== 'active') {
        Auth::logout(); // Optional: log them out
        return redirect()->route('login')->withErrors([
            'email' => 'Your account is inactive. Please contact the administrator.',
        ]);
      }

        if ($user->utype === 'Admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->utype === 'User') {
            return redirect()->route('user.dashboard');
        }

        abort(403, 'Unauthorized');
    }
}
