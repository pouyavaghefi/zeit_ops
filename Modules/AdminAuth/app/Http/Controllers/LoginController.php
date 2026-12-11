<?php

namespace Modules\AdminAuth\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Modules\AdminAuth\Http\Requests\LoginRequest;

class LoginController extends Controller
{
    public function index(): View
    {
        return view('adminauth::login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $credentials = [
            'uname' => $validated['uname'],
            'password' => $validated['password'],
            'is_active' => true,
        ];

        if (! Auth::guard('admin')->attempt(
            $credentials,
            $request->boolean('remember')
        )) {
            return back()
                ->withErrors([
                    'uname' => 'Invalid username or password.',
                ])
                ->onlyInput('uname');
        }

        $request->session()->regenerate();

        Auth::guard('admin')->user()->update([
            'last_login_at' => now(),
        ]);

        return redirect()->route('admin.dashboard');
    }


    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
