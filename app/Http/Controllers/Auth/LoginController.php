<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function __construct(
        private AuthService $authService
    ) {}

    /**
     * Show the login page.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Handle login request.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        try {
            $result = $this->authService->login($credentials);
            
            $request->session()->put('auth_token', $result['token']);
            $request->session()->put('user', $result['user']);

            return redirect()->intended('/dashboard');
        } catch (ValidationException $e) {
            return back()->withErrors([
                'email' => 'The provided credentials are incorrect.',
            ])->onlyInput('email');
        }
    }

    /**
     * Handle logout request.
     */
    public function logout(Request $request)
    {
        $user = $request->session()->get('user');
        
        if ($user) {
            $this->authService->logout($user);
        }

        $request->session()->forget(['auth_token', 'user']);

        return redirect()->route('login');
    }
}
