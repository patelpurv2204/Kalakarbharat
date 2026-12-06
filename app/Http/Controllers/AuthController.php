<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Rules\ValidPincode;
use App\Support\Pincode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }
        return view('pages.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            if (! Auth::user()->is_active) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors(['email' => 'Your account has been suspended. Please contact support.']);
            }

            $request->session()->regenerate();
            return $this->redirectByRole(Auth::user());
        }

        return back()->withErrors(['email' => 'Invalid credentials.']);
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }
        return view('pages.auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => ['required', 'string', 'regex:/^[6-9][0-9]{9}$/'],
            'password' => 'required|confirmed|min:8',
            'role' => 'required|in:creator,brand',
            'craft' => 'nullable|string|max:255',
            'pincode' => ['required', 'string', new ValidPincode(true)],
        ]);

        // Validate avatar only if a file was actually uploaded
        if ($request->hasFile('avatar')) {
            $request->validate([
                'avatar' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            ]);
        }

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'craft' => $request->craft ?? null,
            'pincode' => Pincode::normalise($request->pincode),
        ];

        // Handle avatar upload on registration
        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user = User::create($data);

        // Creators without an uploaded photo get an original illustrated avatar.
        if ($user->role === 'creator' && ! $user->avatar) {
            $user->update(['avatar' => \App\Support\AvatarArt::generateFor($user)]);
        }

        Auth::login($user);

        // Welcome them and ask them to confirm their email before they can
        // post, apply, fund or withdraw.
        \App\Support\Mailer::deliver($user, new \App\Mail\WelcomeMail($user->name, $user->email, $user->isBrand()));
        $user->sendEmailVerificationNotification();

        return $this->redirectByRole($user);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    private function redirectByRole(User $user)
    {
        return match ($user->role) {
            'creator' => redirect()->route('creator.dashboard'),
            'brand' => redirect()->route('brand.dashboard'),
            'admin' => redirect()->route('admin.dashboard'),
            default => redirect('/'),
        };
    }
}
