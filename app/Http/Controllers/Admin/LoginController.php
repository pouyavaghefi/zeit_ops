<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;

class LoginController extends Controller
{
    public function show(Request $request)
    {
        $number1 = random_int(1, 15);
        $number2 = random_int(1, 15);

        $request->session()->put([
            'admin_captcha_question' => "$number1 + $number2",
            'admin_captcha_answer' => $number1 + $number2,
            'admin_login_expires_at' => now()->addSeconds(15)->timestamp,
        ]);

        return response()
            ->view('admin.auth.login')
            ->header('Cache-Control', 'no-store, private');
    }

    public function submit(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Consume Single-Use Challenge
        |--------------------------------------------------------------------------
        */

        $expiresAt = $request->session()->pull(
            'admin_login_expires_at'
        );

        $expectedAnswer = $request->session()->pull(
            'admin_captcha_answer'
        );

        $request->session()->forget(
            'admin_captcha_question'
        );

        /*
        |--------------------------------------------------------------------------
        | Check Expiration
        |--------------------------------------------------------------------------
        */

        if (!$expiresAt || now()->timestamp >= $expiresAt) {
            return redirect('/');
        }

        /*
        |--------------------------------------------------------------------------
        | Validate Request
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            'uname' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
            'captcha' => ['required', 'integer'],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Verify CAPTCHA
        |--------------------------------------------------------------------------
        */

        if (
            $expectedAnswer === null ||
            (int) $validated['captcha'] !== (int) $expectedAnswer
        ) {
            return redirect()
                ->route('admin.login')
                ->withErrors([
                    'captcha' => 'Incorrect security verification.',
                ])
                ->withInput($request->only('uname'));
        }

        /*
        |--------------------------------------------------------------------------
        | Authenticate Administrator
        |--------------------------------------------------------------------------
        */

        if (Auth::guard('admin')->attempt([
            'uname' => $validated['uname'],
            'password' => $validated['password'],
        ], $request->boolean('remember'))) {

            $request->session()->regenerate();

            return redirect()->route('admin.dashboard');
        }

        return redirect()
            ->route('admin.login')
            ->withErrors([
                'uname' => 'Invalid administrator credentials.',
            ])
            ->withInput($request->only('uname'));
    }
}
