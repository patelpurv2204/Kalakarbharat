<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Http\Request;

class EmailVerificationController extends Controller
{
    public function notice(Request $request)
    {
        $user = $request->user();

        return $user->hasVerifiedEmail()
            ? redirect()->route($this->dashboardRoute($user))
            : view('pages.auth.verify-email', compact('user'));
    }

    public function verify(Request $request)
    {
        $user = $request->user();

        abort_unless(hash_equals((string) $request->route('hash'), sha1($user->getEmailForVerification())), 403);

        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
            event(new Verified($user));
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

        $user->sendEmailVerificationNotification();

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
