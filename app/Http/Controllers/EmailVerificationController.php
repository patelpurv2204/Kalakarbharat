<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;

class EmailVerificationController extends Controller
{
    public function notice(Request $request)
    {
        $user = $request->user();

        return $user->hasVerifiedEmail()
            ? redirect()->route($this->dashboardRoute($user))
            : view('pages.auth.verify-email', compact('user'));
    }

    /**
     * Handle the signed link from the verification email.
     *
     * The link carries the account id and an email hash, so it works even
     * when it is opened on another device or in a browser where nobody is
     * signed in. In that case the verified person is signed in right away.
     */
    public function verify(Request $request, string $id, string $hash)
    {
        $user = User::findOrFail($id);

        if (! Setting::emailVerificationEnabled()) {
            return $request->user()
                ? redirect()->route($this->dashboardRoute($request->user()))->with('success', 'Email verification is currently turned off, so you already have full access.')
                : redirect()->route('login')->with('success', 'Email verification is currently turned off. Please log in.');
        }

        abort_unless(hash_equals(sha1($user->getEmailForVerification()), $hash), 403);

        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
            event(new Verified($user));
        }

        if (! $user->is_active) {
            return redirect()->route('login')->withErrors([
                'email' => 'Your email is verified, but this account is suspended. Please contact support.',
            ]);
        }

        $current = $request->user();

        if (! $current) {
            Auth::login($user);
            $request->session()->regenerate();
            $current = $user;
        }

        if ($current->id !== $user->id) {
            return redirect()
                ->route($this->dashboardRoute($current))
                ->with('success', 'The address '.$user->email.' is now verified. You are still signed in as '.$current->email.'.');
        }

        return redirect()
            ->route($this->dashboardRoute($user))
            ->with('success', 'Email verified. Everything on KalakarBharat is unlocked.');
    }

    public function send(Request $request)
    {
        $user = $request->user();

        if ($user->hasVerifiedEmail()) {
            return redirect()->route($this->dashboardRoute($user));
        }

        // The admin decides how many links one account may request per hour.
        $limit = Setting::emailVerificationResendPerHour();
        $key = 'email-verification-send:'.$user->id;

        if (RateLimiter::tooManyAttempts($key, $limit)) {
            $minutes = max(1, (int) ceil(RateLimiter::availableIn($key) / 60));

            return back()->withErrors([
                'email' => 'You have requested too many verification emails. Please try again in '.$minutes.' minute'.($minutes === 1 ? '' : 's').'.',
            ]);
        }

        try {
            $user->sendEmailVerificationNotification();
        } catch (\Throwable $e) {
            report($e);

            return back()->withErrors([
                'email' => 'We could not send the verification email right now. Please try again in a moment.',
            ]);
        }

        RateLimiter::hit($key, 3600);

        return back()->with('success', 'A fresh verification link is on its way to '.$user->email.'.');
    }

    private function dashboardRoute(User $user): string
    {
        return match (true) {
            $user->isAdmin() => 'admin.dashboard',
            $user->isBrand() => 'brand.dashboard',
            default => 'creator.dashboard',
        };
    }
}
