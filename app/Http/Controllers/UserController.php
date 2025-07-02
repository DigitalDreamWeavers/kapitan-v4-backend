<?php

namespace App\Http\Controllers;

use App\Models\User;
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
        return response()->json(ListResource::make($user));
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

            if (!$user) {
                return response()->json(['message' => 'User not found'], 404);
            }

            $response = $this->userRepository->restore($user);

            DB::commit();
            return $response;
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'An error occurred while restoring the user.'], 500);
        }
    }
}
