<?php

namespace App\Http\Repositories\Base;

use App\FileStorage;
use App\Models\BarangayAccount;
use App\Models\Profile;
use App\Models\User;
use Hash;

class UserRepository
{
    use FileStorage;
    public function store($request)
    {
        $user = User::create([
            'username' => $request['username'],
            'email' => $request['email'],
            'password' => Hash::make($request['password']),
        ])->assignRole($request['role']);

        Profile::create([
            'user_id' => $user->id,
            'first_name' => strtoupper($request['first_name']),
            'middle_name' => $request['middle_name'] ? strtoupper($request['middle_name']) : null,
            'last_name' => strtoupper($request['last_name']),
            'photo' => $this->storeAndGetImgUrl(
                $request->file('photo'),
                'account/photo'
            ),
            'barangay_profile_id' => tenant('id'),
        ]);


        return response()->json([
            'message' => 'User created successfully',
            'user' => $user->load('profile'),
        ]);

    }

    public function update($request, $id)
    {
        $user = User::findOrFail($id);

        $user->update([
            'username' => $request['username'],
            'email' => $request['email'],
            'password' => $request['password'] ? Hash::make($request['password']) : $user->password,
            'updated_by' => auth()->user()->id,
        ]);

        $user->assignRole($request['role']);

        $user->profile->update([
            'first_name' => strtoupper($request['first_name']),
            'middle_name' => $request['middle_name'] ? strtoupper($request['middle_name']) : null,
            'last_name' => strtoupper($request['last_name']),
            'photo' => $this->storeAndGetImgUrl(
                $request->file('photo'),
                'account/photo',
                $user->profile->photo
            ),
            'updated_by' => auth()->user()->id,
        ]);

        return response()->json([
            'message' => 'User updated successfully',
            'user' => $user->load('profile'),
        ]);
    }

    private function storeAndGetImgUrl($uploadedFile, $path, $existingPhotoPath = null)
    {
        $photoPath = $existingPhotoPath;

        if ($uploadedFile) {

            if ($existingPhotoPath) {
                // Delete old photo if exists
                $this->deleteFile($existingPhotoPath);
            }

            $photo = $uploadedFile;
            $fileName = randomFileName();
            $filePath = randomFilePath($path, $fileName);

            $photoPath = $this->saveFile(
                $filePath,
                $photo,
                true
            );
        }

        return $photoPath;
    }

    public function delete(User $user)
    {

        // $user->profile->barangayAccount()->delete();

        $user->profile->delete();

        $user->delete();

        return response()->json(['message' => 'User deleted successfully']);
    }

    public function restore(User $user)
    {
        $user->restore();

        $user->profile()->restore();

        return response()->json(['message' => 'User restored successfully']);
    }
}
