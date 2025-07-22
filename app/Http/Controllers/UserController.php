<?php

namespace App\Http\Controllers;

use App\FileStorage;
use App\Models\Role;
use App\Models\User;
use App\PrimeXDrive;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\User\StoreRequest;
use App\Http\Requests\User\UpdateRequest;
use App\Http\Resources\User\ListResource;
use App\Http\Repositories\Base\UserRepository;

class UserController extends Controller
{
    private $userRepository;

    public function __construct()
    {
        $this->userRepository = new UserRepository();
    }

    public function index(Request $request)
    {
        $model = new User();

        $model->query()
            ->with([
                'profile',
                'roles',
            ])
            ->where('id', '!=', auth()->user()->id)
            ->orderBy('updated_at', 'asc');

        return ListResource::collection($model->paginate(10));
    }

    public function store(StoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $request->validated();

            $response = $this->userRepository->store($request);

            DB::commit();

            return $response;
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'An error occurred while creating the user.'], 500);
        }
    }

    public function update(UpdateRequest $request, $tenant, $id)
    {
        DB::beginTransaction();
        try {
            $user = User::find($id);

            if (!$user) {
                return response()->json(['message' => 'User not found'], 404);
            }

            $request->validated();

            $response = $this->userRepository->update($request, $id);

            DB::commit();
            return $response;
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'An error occurred while updating the user.'], 500);
        }
    }

    public function show($tenant, $id)
    {
        $user = User::with('profile')->find($id);
        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }
        return response()->json($user);
    }

    public function personalInfo($tenant, $id)
    {
        $user = User::with(['profile', 'role'])->find($id); // include 'role' if you access it later

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        return response()->json([
            'first_name' => $user->profile->first_name,
            'middle_name' => $user->profile->middle_name,
            'last_name' => $user->profile->last_name,
            'mobile_no' => $user->profile->mobile_no,
            'email' => $user->email
        ]);
    }

    public function basicInfo($tenant, $id)
    {
        $user = User::with(['profile', 'role'])->find($id); // include 'role' if you access it later

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        return response()->json([
            'username' => $user->username,
            'role' => $user->role ? $user->role->name : null,
            'photo' => $user->profile->photo ? getDOAsset($user->profile->photo) : null,
            'created_at' => $user->created_at,
            'updated_at' => $user->updated_at,
        ]);
    }

    public function rolesPermissions($tenant, $id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }
        return response()->json($user->role->load('permissions'));
    }

    public function logs($tenant, $id)
    {
        $user = User::with('activities')->find($id);
        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }
        return response()->json(
            $user->activities()->orderBy('created_at', 'desc')->get()
        );
    }

    public function destroy($tenant, $id)
    {
        DB::beginTransaction();
        try {
            $user = User::find($id);
            if (!$user) {
                return response()->json(['message' => 'User not found'], 404);
            }

            $response = $this->userRepository->delete($user);

            DB::commit();

            return $response;
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'An error occurred while deleting the user.'], 500);
        }
    }

    public function restore($tenant, $id)
    {
        DB::beginTransaction();
        try {
            $user = User::withTrashed()->find($id);

            // if (!$user) {
            //     return response()->json(['message' => 'User not found'], 404);
            // }

            $response = $this->userRepository->restore($user);

            DB::commit();
            return $response;
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'An error occurred while restoring the user.'], 500);
        }
    }

    public function getRoles()
    {
        $roles = Role::all();

        return response()->json(\App\Http\Resources\Role\ListResource::collection($roles), 200);
    }
}
