<?php

namespace App\Http\Controllers;

use DB;
use Exception;
use Carbon\Carbon;
use App\FileStorage;
use App\PrimeXDrive;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Http\Requests\MyAccount\UpdateProfileRequest;
use App\Http\Requests\MyAccount\UpdatePasswordRequest;

class MyAccountController extends Controller
{
    use FileStorage, PrimeXDrive;

    public function index()
    {
        return auth()->user();
    }

    public function updateProfile(UpdateProfileRequest $request)
    {
        DB::beginTransaction();
        try {
            $user = auth()->user();

            $user->update([
                'username' => $request->username,
                'email' => $request->email,
            ]);

            $user->profile()->update([
                'first_name' => $request->first_name,
                'middle_name' => $request->middle_name,
                'last_name' => $request->last_name,
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Profile updated successfully.',
                'user' => $user,
            ]);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'An error occurred while updating the profile.' . $e->getMessage()], 500);
        }
    }

    public function updateAvatar(Request $request)
    {
        DB::beginTransaction();
        try {
            $request->validate([
                'photo' => ['required', 'image', 'max:2048', 'mimes:jpeg,png,jpg'],
            ]);

            $user = auth()->user();

            if ($request->hasFile('photo')) {
                $currentPhoto = $user->profile->photo;

                $newPhotoPath = $this->updateFileAndPhoto(
                    $request,
                    $currentPhoto,
                    'account/photo'
                );

                $user->profile()->update([
                    'photo' => $newPhotoPath
                ]);

                $user->load('profile'); 

                $this->uploadPDriveFile([
                    'folder' => 'account-photos',
                    'path' => $newPhotoPath,
                    'name' => $user->username . '-' . Carbon::now()->format('Y-m-d_H-i-s'),
                    'size' => getFileSizeInMB($request, 'photo'),
                    'current_path' => $currentPhoto,
                    'mime_type' => $request->file('photo')->getClientMimeType(),
                ]);
            }

            DB::commit();

            return response()->json([
                'message' => 'Avatar updated successfully.',
                'photo' => getDOAsset($user->profile->photo), // now returns updated path
            ]);
        } catch (ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'message' => $e->getMessage(),
                'errors' => $e->errors(),
            ], 422);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'An error occurred while updating the avatar.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function updatePassword(UpdatePasswordRequest $request)
    {
        DB::beginTransaction();
        try {
            $request->validated();

            $user = auth()->user();

            if (!Hash::check($request->current_password, $user->password)) {
                return response()->json(['message' => 'Current password is incorrect.'], 422);
            }

            $user->update([
                'password' => Hash::make($request->password),
            ]);

            DB::commit();

            return response()->json(['message' => 'Password updated successfully.']);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'An error occurred while updating the password.' . $e->getMessage()], 500);
        }
    }
}
