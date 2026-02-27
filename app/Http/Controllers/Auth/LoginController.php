<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @return string
     */
    protected function redirectTo()
    {
        $user = Auth::user();
        
        if ($user && $user->role === 'admin') {
            return '/admin/dashboard';
        }
        
        return '/user/dashboard';
    }

    /**
     * Add active check to credentials so deactivated users can't login
     */
    protected function credentials(
        \Illuminate\Http\Request $request
    ) {
        return array_merge(
            $request->only($this->username(), 'password'),
            ['active' => 1]
        );
    }

    /**
     * Override failed login response to give clear message when account inactive.
     */
    protected function authenticated(\Illuminate\Http\Request $request, $user)
    {
        // update last login timestamp
        $user->last_login = now();
        $user->save();
    }

    protected function sendFailedLoginResponse(\Illuminate\Http\Request $request)
    {
        $user = \App\Models\User::where('email', $request->email)->first();
        if ($user && !$user->active) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                $this->username() => [trans('auth.inactive')],
            ]);
        }

        return parent::sendFailedLoginResponse($request);
    }

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }
}
