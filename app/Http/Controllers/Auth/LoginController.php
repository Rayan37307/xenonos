<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    /**
     * Show the login page.
     */
    public function showLogin()
    {
        return response()->view('auth.login');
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

        $user = User::where('email', $credentials['email'])->first();

        if ($user && Hash::check($credentials['password'], $user->password)) {
            $request->session()->put('auth_token', $user->id);
            
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Show dashboard data.
     */
    public function dashboard(Request $request)
    {
        $user = $request->session()->get('auth_token');
        $userModel = User::find($user);

        $stats = [
            'total_projects' => Project::count(),
            'active_projects' => Project::where('status', 'active')->count(),
            'total_tasks' => Task::count(),
            'pending_tasks' => Task::where('status', 'todo')->count(),
        ];

        return response()->json([
            'user' => $userModel,
            'stats' => $stats,
        ]);
    }

    /**
     * Handle logout request.
     */
    public function logout(Request $request)
    {
        $request->session()->forget('auth_token');
        
        return redirect()->route('login');
    }
}
