<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddUserReqest;
use App\Http\Requests\ChangeUserStatusRequest;
use App\Http\Requests\IndexPermissionRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\Auth\UserResource;
use App\Http\Resources\PermissionResource;
use App\Models\Permission;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function addUser(AddUserReqest $request): JsonResponse
    {
        DB::beginTransaction();
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'is_active' => $request->is_active,
            'password' => $request->password,
        ]);

        $user->permissions()->attach($request->permissions);

        DB::commit();

        return $this->success(UserResource::make($user));
    }

    public function update(UpdateUserRequest $request, User $user): JsonResponse
    {
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'is_active' => $request->is_active,
        ]);

        $user->permissions()->sync($request->permissions);

        return $this->success(UserResource::make($user));

    }

    public function changeStatus(ChangeUserStatusRequest $request, User $user): JsonResponse
    {
        $user->update([
            'is_active' => $request->status,
        ]);

        return $this->success(new UserResource($user));
    }

    public function showPermissions(IndexPermissionRequest $request): JsonResponse
    {
        return $this->success(PermissionResource::collection(Permission::all()));
    }
}
