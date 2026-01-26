<?php

namespace App\Http\Repositories\Base;

use Hash;
use Carbon\Carbon;
use App\FileStorage;
use App\Models\User;
use App\PrimeXDrive;
use App\Models\Profile;
use App\Models\BarangayAccount;

class UserRepository
{
    use FileStorage, PrimeXDrive;
    public function store($request)
    {
        $user = User::create([
            'username' => $request['username'],
            'email' => $request['email'],
            'password' => Hash::make($request['password']),
        ])->assignRole($request['role']);

        $profile = Profile::create([
            'user_id' => $user->id,
            'first_name' => strtoupper($request['first_name']),
            'middle_name' => $request['middle_name'] ? strtoupper($request['middle_name']) : '',
            'last_name' => strtoupper($request['last_name']),
            'photo' => $this->saveFileAndPhoto('account/photo', $request),
            'registrant_photo' => $this->saveFileAndPhoto('account/registrant-photo', $request, 'registrant_photo'),
            'valid_id_photo' => $this->saveFileAndPhoto('account/valid-id-photo', $request, 'valid_id_photo'),
            'barangay_profile_id' => tenant('id'),
        ]);

        // Upload photo to PrimeX Drive
        if ($request->hasFile('photo')) {
            $this->uploadPDriveFile(
                [
                    'folder' => 'account-photos',
                    'path' => $profile->photo,
                    'name' => $profile->fullName() . '-' . Carbon::now()->format('Y-m-d_H-i-s'),
                    'size' => getFileSizeInMB($request, 'photo'),
                    'current_path' => $profile,
                    'mime_type' => $request->file('photo')->getClientMimeType(),
                ]
            );
        }

        // Upload registrant photo to PrimeX Drive
        if ($request->hasFile('registrant_photo')) {
            $this->uploadPDriveFile(
                [
                    'folder' => 'account-registrant-photos',
                    'path' => $profile->registrant_photo,
                    'name' => $profile->fullName() . '-registrant-' . Carbon::now()->format('Y-m-d_H-i-s'),
                    'size' => getFileSizeInMB($request, 'registrant_photo'),
                    'current_path' => $profile,
                    'mime_type' => $request->file('registrant_photo')->getClientMimeType(),
                ]
            );
        }

        // Upload valid ID photo to PrimeX Drive
        if ($request->hasFile('valid_id_photo')) {
            $this->uploadPDriveFile(
                [
                    'folder' => 'account-valid-id-photos',
                    'path' => $profile->valid_id_photo,
                    'name' => $profile->fullName() . '-valid-id-' . Carbon::now()->format('Y-m-d_H-i-s'),
                    'size' => getFileSizeInMB($request, 'valid_id_photo'),
                    'current_path' => $profile,
                    'mime_type' => $request->file('valid_id_photo')->getClientMimeType(),
                ]
            );
        }


        return response()->json([
            'message' => 'User created successfully',
            'user' => $user->load('profile'),
        ]);

    }

    public function update($request, $id)
    {
        $user = User::findOrFail($id);

        $currentPhoto = $user->profile->photo;

        $user->update([
            'username' => $request['username'],
            'email' => $request['email'],
            'password' => $request['password'] ? Hash::make($request['password']) : $user->password,
            'updated_by' => auth()->user()->id,
        ]);

        $user->assignRole($request['role']);

        $user->profile->update([
            'first_name' => strtoupper($request['first_name']),
            'middle_name' => $request['middle_name'] ? strtoupper($request['middle_name']) : '',
            'last_name' => strtoupper($request['last_name']),
            'photo' => $this->updateFileAndPhoto(
                $request,
                $user->profile->photo,
                'account/photo'
            ),
            'updated_by' => auth()->user()->id,
        ]);

        if ($request->hasFile('photo')) {
            $this->uploadPDriveFile(
                [
                    'folder' => 'account-photos',
                    'path' => $user->profile->photo,
                    'name' => $user->profile->fullName() . '-' . Carbon::now()->format('Y-m-d_H-i-s'),
                    'size' => getFileSizeInMB($request, 'photo'),
                    'current_path' => $currentPhoto,
                    'mime_type' => $request->file('photo')->getClientMimeType(),
                ]
            );
        }

        return response()->json([
            'message' => 'User updated successfully',
            'user' => $user->load('profile'),
        ]);
    }

    public function delete(User $user)
    {

        // $user->profile->barangayAccount()->delete();

        $this->deleteFileAndPhoto($user->profile->photo);
        $this->deletePDriveFile($user->profile->photo);
        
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
