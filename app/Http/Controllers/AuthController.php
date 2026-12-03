<?php

namespace App\Http\Controllers;

use App\Exceptions\NotFoundException;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\Auth\UserResource;
// use App\Mail\WelcomeMail;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    public function register(RegisterRequest $request): JsonResponse
    {
        DB::beginTransaction();

        $user = User::create($request->validated());

        $authToken = $user->createToken('token_auth')->plainTextToken;

        DB::commit();

        return $this->success([
            UserResource::make($user), 'token' => $authToken]);

    }

    public function login(LoginRequest $request): JsonResponse
    {

        $user = User::where('email', $request->input('email'))->first();

        if (! $user || ! Hash::check($request->input('password'), $user->password)) {
            throw new NotFoundException(404, "the user {$request->email} is not found ");
        }

        $authToken = $user->createToken('auth_token')->plainTextToken;
        // Mail::to('nesreen.azad@gmail.com')->send(new WelcomeMail);

        return $this->success([UserResource::make($user), 'token' => $authToken]);

    }

    public function logout(): Response
    {
        Auth::user()->tokens()->delete();

        return response()->noContent();
    }
}
