<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\FileStorage;
use App\PrimeXDrive;
use App\Models\Building;
use App\Models\Resident;
use Illuminate\Http\Request;
use App\Models\Establishment;
use App\Models\BarangayAttachment;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Http\Resources\BarangayAttachment\ListResource;

class BarangayAttachmentController extends Controller
{
    use FileStorage, PrimeXDrive;

    public function index()
    {
        $attachments = BarangayAttachment::query();

        return ListResource::collection($attachments->paginate(10));
    }

    public function upload(Request $request)
    {
        DB::beginTransaction();
        try {
            $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'description' => ['nullable', 'string'],
                'file' => ['required', 'file', 'max:10240', 'mimes:jpg,jpeg,png,gif,bmp,webp,xls,xlsx,pdf'],
                'constituent' => ['required'],
                'constituent_type' => ['required', 'in:resident,establishment,buildings'],
            ]);

            if ($request->constituent_type === 'resident') {
                $constituent = Resident::findOrFail($request->constituent);
                $folder = 'attachments/residents';
                $driveFolder = 'attachments-residents';
            } elseif ($request->constituent_type === 'establishment') {
                $constituent = Establishment::findOrFail($request->constituent);
                $folder = 'attachments/establishments';
                $driveFolder = 'attachments-establishments';
            } elseif ($request->constituent_type === 'buildings') {
                $constituent = Building::findOrFail($request->constituent);
                $folder = 'attachments/buildings';
                $driveFolder = 'attachments-buildings';
            } else {
                return response()->json([
                    'message' => 'Invalid constituent provided.',
                ], 422);
            }

            $newAttachment = BarangayAttachment::create([
                'barangay_profile_id' => tenant('id'),
                'module_type' => get_class($constituent),
                'module_id' => $constituent->id,
                'name' => $request->name,
                'description' => $request->description,
                'path' => $this->saveFileAndPhoto($folder, $request, 'file'),
                'created_by' => auth()->id(),
            ]);

            if ($request->hasFile('file')) {
                $this->uploadPDriveFile([
                    'folder' => $driveFolder,
                    'path' => $newAttachment->path,
                    'name' => $newAttachment->name . '-' . explode('-', $driveFolder)[1] . '-' . Carbon::now()->format('Y-m-d_H-i-s'),
                    'size' => getFileSizeInMB($request, 'file'),
                    'current_path' => null,
                    'mime_type' => $request->file('file')->getClientMimeType(),
                ]);
            }

            DB::commit();

            return response()->json([
                'message' => 'Attachment uploaded successfully.',
                'attachment' => new ListResource($newAttachment),
            ]);

        } catch (ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Validation error: ' . $e->getMessage(),
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Error uploading attachment: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function destroy($tenant, $id)
    {
        DB::beginTransaction();
        try {
            $attachment = BarangayAttachment::find($id);

            if (!$attachment) {
                return response()->json(['message' => 'Attachment not found.'], 404);
            }

            $this->deleteFileAndPhoto($attachment->path);
            $this->deletePDriveFile($attachment->path);

            $attachment->delete();

            DB::commit();

            return response()->json(['message' => 'Attachment deleted successfully.'], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'An error occurred while deleting the attachment.' . $e->getMessage()], 500);
        }
    }
}
