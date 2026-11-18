<?php

namespace App\Http\Controllers\Cashier\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /**
     * Show the cashier login form.
     */
    public function showLoginForm()
    {
        if (Auth::guard('cashier')->check()) {
            return redirect()->route('cashier.dashboard');
        }

        return view('pages.cashier.auth.login');
    }

    /**
     * Process the cashier login request.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'البريد الإلكتروني مطلوب.',
            'email.email' => 'البريد الإلكتروني غير صالح.',
            'password.required' => 'كلمة المرور مطلوبة.',
        ]);

        $remember = $request->has('remember');

        if (Auth::guard('cashier')->attempt($credentials, $remember)) {
            // Check status of cashier
            $cashier = Auth::guard('cashier')->user();
            if (!$cashier->status) {
                Auth::guard('cashier')->logout();
                throw ValidationException::withMessages([
                    'email' => ['هذا الحساب معطل حالياً من قبل الإدارة.'],
                ]);
            }

            $request->session()->regenerate();

            return redirect()->intended(route('cashier.dashboard'))
                ->with('success', 'تم تسجيل الدخول بنجاح! مرحباً بك.');
        }

        throw ValidationException::withMessages([
            'email' => ['بيانات الاعتماد المدخلة غير صحيحة.'],
        ]);
    }

    /**
     * Handle cashier logout.
     */
    public function logout(Request $request)
    {
        Auth::guard('cashier')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('cashier.login')
            ->with('success', 'تم تسجيل الخروج بنجاح.');
    }
}
