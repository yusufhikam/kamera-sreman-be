<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class OAuthController extends Controller
{
    public function redirectToGoogle(){
        /** @var \Laravel\Socialite\Two\GoogleProvider  */

        $google = Socialite::driver('google');
        return $google->stateless()->redirect();
    }

    public function handleGoogleCallback(Request $request) {
        try {
            if($request->has('error')){
                return redirect(env('FRONTEND_URL').'login?error='.urlencode($request->error));
            }

            
             /** @var \Laravel\Socialite\Two\GoogleProvider  */
            $google = Socialite::driver('google');

            $googleUser = $google->stateless()->user();

            

            $user = User::firstOrCreate([
                'email' => $googleUser->getEmail(),
            ], [
                'name' => $googleUser->getName(),
                'password' => bcrypt(uniqid()),
                'google_id' => $googleUser->getId(),
                'google_avatar' => $googleUser->getAvatar(),
                'phone' => null
            ]);

            Auth::login($user, true);

            return redirect(env('FRONTEND_URL').'/oauth/google/callback');
        } catch (\Exception $e) {
            return redirect(env('FRONTEND_URL').'sign-in?error='.urlencode($e->getMessage()));
        }
    }



    public function update(Request $request): JsonResponse{
        $userId = Auth::id();
        
        $user = User::findOrFail($userId);

        abort_if(!$user, 401);
        
        $validated = $request->validate([
            'phone' => ['required', 'string', 'max:25']
        ]);

        $user->update([
            'phone' => $validated['phone']
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Phone number updated successfully',
            'data' => $user
        ]);
    }
}