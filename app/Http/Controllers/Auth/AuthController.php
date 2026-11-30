<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\ImageRequest;
use App\Http\Resources\Auth\LoginResource;
use App\Http\Resources\Auth\RegisterResource;
use App\Mail\WelcomeMail;
use App\Models\User;
use App\Traits\ApiGenelarResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends Controller
{
    use ApiGenelarResponse;

    public function register(RegisterRequest $request): JsonResponse
    {
        DB::beginTransaction();
        // todo send the welcome email to register

        $user = User::create($request->validated());

        $authToken = $user->createToken('token_auth')->plainTextToken;

        DB::commit();

        return $this->created([
            new RegisterResource($user),
            'token' => $authToken,
        ]);

    }

    public function login(LoginRequest $request): JsonResponse
    {

        $user = User::where('email', $request->input('email'))->first();

        if (! $user || ! Hash::check($request->input('password'), $user->password)) {
            return $this->error('Invalid credentials provided.', 401);
        }

        $authToken = $user->createToken('auth_token')->plainTextToken;
        // Mail::to('nesreen.azad@gmail.com')->send(new WelcomeMail);

        return $this->success([
            new LoginResource($user),
            'token' => $authToken,
        ], 'Authenticated successfully.'
        );

    }
/*
    public function imageLoad(ImageRequest $request)
    {
        $userExist = User::find($request->user_id);
        if (empty($userExist)) {
            return $this->coreResponse(false, "user does't exist ", [], [], 404);
        }
        if ($request->hasFile('image')) {
            // $image = $request->file('image')->storeAs('app/public');
            $image = Storage::disk('public')->put('app/public', $request->image);

            $user = User::where('id', '=', $request->user_id)->update([
                'image' => $image,
            ]);
        }

        return Storage::url($image);
    }

    public function deleteImage($id)
    {
        $user = User::where('id', '=', $id)->first();
        Storage::disk('local')->delete($user->image);

        return response()->json([
            'deleted',
        ]);
    }
*/
    public function logout(): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();

        /** @var PersonalAccessToken $token */
        $token = $user->currentAccessToken();
        $token->delete();

        return $this->success(null, 'Logged out successfully and token revoked.');
    }
}
