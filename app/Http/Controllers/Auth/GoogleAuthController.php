<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    /**
     * Redirect to Google OAuth.
     */
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle the Google OAuth callback.
     * 
     * Flow:
     * 1. Get user info from Google
     * 2. Find or create user by email
     * 3. Log user into Laravel session
     * 4. Redirect to Filament admin dashboard
     * 5. Filament's canAccessPanel() handles authorization
     */
    public function callback(): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            return redirect()->route('login')
                ->with('error', 'Failed to authenticate with Google. Please try again.');
        }

        // Find or create user by email
        $user = User::where('email', $googleUser->getEmail())->first();

        if (!$user) {
            // Create new user from Google data
            // Note: New users are NOT admins by default (is_admin = false)
            // They must be manually promoted to access Filament
            $user = User::create([
                'name' => $googleUser->getName(),
                'email' => $googleUser->getEmail(),
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                'email_verified_at' => now(), // Google emails are verified
                'password' => bcrypt(str()->random(24)), // Random password for security
            ]);
        } else {
            // Update existing user with Google data
            $user->update([
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
            ]);
        }

        // Log the user in with remember token
        Auth::login($user, remember: true);

        // Always redirect to Filament admin dashboard
        // Filament's canAccessPanel() will handle authorization
        // If user is not authorized, Filament will show 403 error
        return redirect()->intended('/admin');
    }
}
