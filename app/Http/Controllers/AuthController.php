<?php

namespace App\Http\Controllers;

use App\Mail\EmailVerificationCode;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
use Carbon\Carbon;

class AuthController extends Controller
{
    // show customer registration form
    public function showCustomerRegister() {
        return view('auth.register_customer');
    }

    // show admin registration form
    public function showAdminRegister() {
        return view('auth.register_admin');
    }

    // handle registration
    public function register(Request $request, $role) {
        // $role is 'customer' or 'admin'
        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'email'      => 'required|email|unique:user,email',
            'password'   => ['required','confirmed', Password::min(8)],
        ]);
        

        $code = random_int(100000, 999999); // 6-digit

        $user = User::create([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
            'role'       => $role,
            'verification_code' => (string)$code,
        ]);
        

        // send email
        Mail::to($user->email)->send(new EmailVerificationCode($code, $user->first_name));

        // redirect to verification page with email in query (or session)
        return redirect()->route('verification.form')->with('status', 'Verification code sent to your email')->with('email', $user->email);
    }

    // show verification page
    public function showVerificationForm(Request $request) {
        $email = session('email') ?? $request->query('email');
        return view('auth.verify_code', compact('email'));
    }

    // handle verification POST
    public function verifyCode(Request $request) {
        $request->validate([
            'email' => 'required|email',
            'code'  => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'No user with this email found.']);
        }

        if ($user->email_verified_at) {
            return redirect()->route('admin.login')->with('status', 'Account already verified.');
        }

        if ($user->verification_code !== $request->code) {
            return back()->withErrors(['code' => 'Invalid verification code.']);
        }

        // mark verified
        $user->email_verified_at = Carbon::now();
        $user->verification_code = null;
        $user->save();

        return redirect()->route('admin.login')->with('status', 'Email verified successfully. You can now login.');
    }

    // show admin login form
    public function showAdminLogin() {
        return view('auth.admin_login');
    }

    // handle admin login
    public function adminLogin(Request $request) {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // find user
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            throw ValidationException::withMessages(['email' => 'These credentials do not match our records.']);
        }

        // if user is a customer, prevent login here
        if ($user->role !== 'admin') {
            throw ValidationException::withMessages(['email' => 'You are not allowed to login from here']);
        }

        // if not verified
        if (!$user->email_verified_at) {
            throw ValidationException::withMessages(['email' => 'Your account is not verified.']);
        }

        // attempt login
        if (!Auth::attempt($request->only('email','password'))) {
            throw ValidationException::withMessages(['password' => 'Invalid credentials.']);
        }

        // success
        $request->session()->regenerate();
        return redirect()->intended('/admin/dashboard');
    }

    // simple logout
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return view('auth.admin_login');
    }
}
