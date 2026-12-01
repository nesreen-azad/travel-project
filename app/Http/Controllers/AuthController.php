<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\Auth\UserResource;
//use App\Mail\WelcomeMail;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends Controller
{

    public function register(RegisterRequest $request): JsonResponse
    {
        DB::beginTransaction();

        $user = User::create($request->validated());

        $authToken = $user->createToken('token_auth')->plainTextToken;

        DB::commit();

        return $this->created([
            new UserResource($user),
            'token' => $authToken,
        ]);

    }

    public function login(LoginRequest $request): JsonResponse
    {

        $user = User::where('email', $request->input('email'))->first();

        if (! $user || ! Hash::check($request->input('password'), $user->password)) {
            return $this->error(401);
        }

        $authToken = $user->createToken('auth_token')->plainTextToken;
        // Mail::to('nesreen.azad@gmail.com')->send(new WelcomeMail);

        return $this->success([
            new UserResource($user),
            'token' => $authToken,
        ]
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
    public function logout(): Response
    {
        /** @var User $user */
        $user = Auth::user();

        /** @var PersonalAccessToken $token */
        $token = $user->currentAccessToken();
        $token->delete();

        return response()->noContent();
    }
}
