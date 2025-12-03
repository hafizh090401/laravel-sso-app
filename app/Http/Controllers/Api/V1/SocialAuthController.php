<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    /**
     * Redirect to Google OAuth.
     */
    public function redirectToGoogle(): RedirectResponse
    {
        return Socialite::driver('google')
            ->stateless()
            ->redirect();
    }

    /**
     * Handle Google OAuth callback (redirect flow).
     */
    public function googleCallback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')
                ->stateless()
                ->user();

            $result = $this->handleSocialUserRedirect($googleUser, 'google');

            // Redirect to frontend with token
            return redirect('/demo/dashboard?token=' . $result['access_token']);
        } catch (\Exception $e) {
            return redirect('/demo/login?error=' . urlencode('Google login failed: ' . $e->getMessage()));
        }
    }

    /**
     * Redirect to Facebook OAuth.
     */
    public function redirectToFacebook(): RedirectResponse
    {
        return Socialite::driver('facebook')
            ->stateless()
            ->redirect();
    }

    /**
     * Handle Facebook OAuth callback (redirect flow).
     */
    public function facebookCallback(Request $request)
    {
        try {
            $facebookUser = Socialite::driver('facebook')
                ->stateless()
                ->user();

            $result = $this->handleSocialUserRedirect($facebookUser, 'facebook');

            // Redirect to frontend with token
            return redirect('/demo/dashboard?token=' . $result['access_token']);
        } catch (\Exception $e) {
            return redirect('/demo/login?error=' . urlencode('Facebook login failed: ' . $e->getMessage()));
        }
    }

    /**
     * @OA\Post(
     *     path="/auth/google",
     *     summary="Authenticate with Google",
     *     description="Authenticate user using Google OAuth access token",
     *     operationId="googleAuth",
     *     tags={"Social Authentication"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"access_token"},
     *             @OA\Property(property="access_token", type="string", description="Google OAuth access token")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Authentication successful",
     *         @OA\JsonContent(
     *             @OA\Property(property="access_token", type="string"),
     *             @OA\Property(property="token_type", type="string", example="bearer"),
     *             @OA\Property(property="expires_in", type="integer", example=3600),
     *             @OA\Property(property="user", ref="#/components/schemas/User")
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Invalid token",
     *         @OA\JsonContent(
     *             @OA\Property(property="error", type="string", example="Invalid Google token")
     *         )
     *     )
     * )
     */
    public function handleGoogleCallback(Request $request): JsonResponse
    {
        $request->validate([
            'access_token' => 'required|string',
        ]);

        try {
            $googleUser = Socialite::driver('google')
                ->stateless()
                ->userFromToken($request->access_token);

            return $this->handleSocialUser($googleUser, 'google');
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Invalid Google token',
                'message' => $e->getMessage(),
            ], 401);
        }
    }

    /**
     * @OA\Post(
     *     path="/auth/facebook",
     *     summary="Authenticate with Facebook",
     *     description="Authenticate user using Facebook OAuth access token",
     *     operationId="facebookAuth",
     *     tags={"Social Authentication"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"access_token"},
     *             @OA\Property(property="access_token", type="string", description="Facebook OAuth access token")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Authentication successful",
     *         @OA\JsonContent(
     *             @OA\Property(property="access_token", type="string"),
     *             @OA\Property(property="token_type", type="string", example="bearer"),
     *             @OA\Property(property="expires_in", type="integer", example=3600),
     *             @OA\Property(property="user", ref="#/components/schemas/User")
     *         )
     *     ),
     *     @OA\Response(
     *         response=401,
     *         description="Invalid token",
     *         @OA\JsonContent(
     *             @OA\Property(property="error", type="string", example="Invalid Facebook token")
     *         )
     *     )
     * )
     */
    public function handleFacebookCallback(Request $request): JsonResponse
    {
        $request->validate([
            'access_token' => 'required|string',
        ]);

        try {
            $facebookUser = Socialite::driver('facebook')
                ->stateless()
                ->userFromToken($request->access_token);

            return $this->handleSocialUser($facebookUser, 'facebook');
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Invalid Facebook token',
                'message' => $e->getMessage(),
            ], 401);
        }
    }

    /**
     * Handle social user for redirect flow (returns array).
     */
    protected function handleSocialUserRedirect($socialUser, string $provider): array
    {
        $user = $this->findOrCreateSocialUser($socialUser, $provider);
        $token = auth('api')->login($user);

        return [
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60,
            'user' => $user,
        ];
    }

    /**
     * Handle social user authentication/registration.
     */
    protected function handleSocialUser($socialUser, string $provider): JsonResponse
    {
        $user = $this->findOrCreateSocialUser($socialUser, $provider);
        $token = auth('api')->login($user);

        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60,
            'user' => $user,
        ]);
    }

    /**
     * Find or create user from social provider.
     */
    protected function findOrCreateSocialUser($socialUser, string $provider): User
    {
        // Find existing user by provider_id or email
        $user = User::where('provider', $provider)
            ->where('provider_id', $socialUser->getId())
            ->first();

        if (!$user) {
            // Check if user exists with same email
            $user = User::where('email', $socialUser->getEmail())->first();

            if ($user) {
                // Update existing user with social provider info
                $user->update([
                    'provider' => $provider,
                    'provider_id' => $socialUser->getId(),
                    'avatar' => $socialUser->getAvatar(),
                ]);
            } else {
                // Create new user
                $user = User::create([
                    'name' => $socialUser->getName(),
                    'email' => $socialUser->getEmail(),
                    'username' => $this->generateUniqueUsername($socialUser->getEmail()),
                    'provider' => $provider,
                    'provider_id' => $socialUser->getId(),
                    'avatar' => $socialUser->getAvatar(),
                    'email_verified_at' => now(),
                ]);
            }
        } else {
            // Update avatar if changed
            $user->update([
                'avatar' => $socialUser->getAvatar(),
            ]);
        }

        return $user;
    }

    /**
     * Generate a unique username from email.
     */
    protected function generateUniqueUsername(string $email): string
    {
        $baseUsername = Str::before($email, '@');
        $baseUsername = Str::slug($baseUsername, '');
        $username = $baseUsername;
        $counter = 1;

        while (User::where('username', $username)->exists()) {
            $username = $baseUsername . $counter;
            $counter++;
        }

        return $username;
    }
}
