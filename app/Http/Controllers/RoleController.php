<?php

namespace App\Http\Controllers;

use App\Http\Resources\Role\ListResource;
use App\Models\Permission;
use App\Models\Role;
use App\Rules\Permission\PermissionExists;
use App\Rules\Role\UniqueRole;
use DB;
use Exception;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index(Request $request)
    {
        $roles = Role::query();

        if ($request->has('name')) {
            $roles->where('name', 'like', '%' . $request->name . '%');
        }

        return ListResource::collection($roles->paginate(10));
    }

    public function show($tenant, $id)
    {
        $role = Role::find($id);

        if (!$role) {
            return response()->json(['message' => 'Role not found'], 404);
        }

        return response()->json($role);
    }

    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $request->merge([
                'permissions' => json_decode($request->input('permissions'), true)
            ]);

            $request->validate([
                'name' => [
                    'required',
                    'string',
                    'max:255',
                    new UniqueRole
                ],
                'permissions' => [
                    'array',
                ]
            ]);

            $role = Role::create([
                'name' => $request->name,
                'barangay_profile_id' => tenant('id'),
            ])->givePermission($request->permissions);

            DB::commit();

            return response()->json([
                'message' => 'Role created successfully',
                'role' => $role
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage(), 'errors' => $e->errors()], 422);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'An error occurred while creating the role ' . $e->getMessage()], 500);
        }
    }

    public function update(Request $request, $tenant, $id)
    {
        DB::beginTransaction();
        try {
            $role = Role::find($id);

            if (!$role) {
                return response()->json(['message' => 'Role not found'], 404);
            }

            $request->merge([
                'permissions' => json_decode($request->input('permissions'), true)
            ]);

            $request->validate([
                'name' => [
                    'required',
                    'string',
                    'max:255',
                    new UniqueRole($id)
                ],
                'permissions' => [
                    'array',
                ]
            ]);

            $role->update([
                'name' => $request->name,
            ]);

            $role->givePermission($request->permissions);

            DB::commit();

            return response()->json([
                'message' => 'Role updated successfully',
                'role' => $role
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage(), 'errors' => $e->errors()], 422);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'An error occurred while updating the role'], 500);
        }
    }

    public function destroy($tenant, $id)
    {
        DB::beginTransaction();
        try {
            $role = Role::find($id);

            if (!$role) {
                return response()->json(['message' => 'Role not found'], 404);
            }

            if ($role->users()->exists()) {
                return response()->json(['message' => 'Role cannot be deleted, it may be in use'], 400);
            }

            $role->delete();

            DB::commit();
            return response()->json(['message' => 'Role deleted successfully']);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Role cannot be deleted, it may be in use'], 400);
        }
    }

    public function togglePermission(Request $request, $tenant, $id)
    {
        DB::beginTransaction();
        try {
            $role = Role::find($id);

            if (!$role) {
                return response()->json(['message' => 'Role not found'], 404);
            }

            $request->validate([
                'permission' => ['required', 'string', new PermissionExists],
            ]);

            $permission = $request->permission;

            if ($role->permissions()->where('name', $permission)->exists()) {
                $role->revokePermission([$permission]);
                DB::commit();
                return response()->json(['message' => 'Permission removed successfully', 'role' => $role]);
            } else {
                $role->givePermission([$permission]);
                DB::commit();
                return response()->json(['message' => 'Permission added successfully', 'role' => $role]);
            }

        } catch (Exception $e) {
            return response()->json(['message' => 'An error occurred while toggling permission'], 500);
        }
    }
}
