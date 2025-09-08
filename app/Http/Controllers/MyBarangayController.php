<?php

namespace App\Http\Controllers;

use App\Http\Resources\BarangayEvent\ListResource;
use Exception;
use Carbon\Carbon;
use App\FileStorage;
use App\Models\Role;
use App\PrimeXDrive;
use App\Models\CaseType;
use App\Models\DocumentType;
use Illuminate\Http\Request;
use App\Models\BarangayEvent;
use App\Models\BarangayPurok;
use App\Models\BarangayStreet;
use App\Models\BarangayPosition;
use App\Models\BarangayCaseMember;
use Illuminate\Support\Facades\DB;
use App\Models\BarangayCaseOfficer;
use App\Models\BarangayBusinessType;
use App\Http\Requests\MyBarangay\UpdateRequest;

class MyBarangayController extends Controller
{
    use FileStorage, PrimeXDrive;
    public function index()
    {
        return response()->json(tenant());
    }

    public function updateProfile(UpdateRequest $request)
    {
        DB::beginTransaction();
        try {
            $request->validated();

            $currentBarangayLogo = tenant()->barangay_logo;
            $currentCityLogo = tenant()->city_logo;

            tenant()->update([
                'address' => $request->address ? $request->address : tenant()->address,
                'contact_no' => $request->contact_no ? $request->contact_no : tenant()->contact_no,
                'tagline' => $request->tagline ? $request->tagline : tenant()->tagline,
                'start_term' => $request->start_term ? $request->start_term : tenant()->start_term,
                'end_term' => $request->end_term ? $request->end_term : tenant()->end_term,
                'barangay_logo' => $request->hasFile('barangay_logo') ? $this->updateFileAndPhoto(
                    $request,
                    tenant()->barangay_logo,
                    'logo/barangay',
                    'barangay_logo'
                ) : tenant()->barangay_logo,
                'city_logo' => $request->hasFile('city_logo') ? $this->updateFileAndPhoto(
                    $request,
                    tenant()->city_logo,
                    'logo/city',
                    'city_logo'
                ) : tenant()->city_logo,
            ]);

            if ($request->hasFile('barangay_logo')) {
                $this->uploadPDriveFile(
                    [
                        'folder' => 'logo-barangay',
                        'path' => tenant()->barangay_logo,
                        'name' => tenant()->barangay->name . '-barangay-logo-' . Carbon::now()->format('Y-m-d_H-i-s'),
                        'size' => getFileSizeInMB($request, 'barangay_logo'),
                        'current_path' => $currentBarangayLogo,
                        'mime_type' => $request->file('barangay_logo')->getClientMimeType(),
                    ]
                );
            }

            if ($request->hasFile('city_logo')) {
                $this->uploadPDriveFile(
                    [
                        'folder' => 'logo-city',
                        'path' => tenant()->city_logo,
                        'name' => tenant()->city->name . '-city-logo-' . Carbon::now()->format('Y-m-d_H-i-s'),
                        'size' => getFileSizeInMB($request, 'city_logo'),
                        'current_path' => $currentCityLogo,
                        'mime_type' => $request->file('city_logo')->getClientMimeType(),
                    ]
                );
            }

            DB::commit();

            return response()->json([
                'message' => 'Profile updated successfully.',
                'data' => tenant()
            ]);
        } catch (Exception $e) {
            return response()->json([
                'message' => 'Failed to update profile.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function getPuroks()
    {
        $puroks = BarangayPurok::all();

        return response()->json($puroks->map(function ($purok) {
            return [
                'id' => $purok->id,
                'name' => $purok->name,
            ];
        }));
    }

    public function getStreets()
    {
        $streets = BarangayStreet::all();

        return response()->json($streets->map(function ($street) {
            return [
                'id' => $street->id,
                'name' => $street->name,
            ];
        }));
    }

    public function getBusinessTypes()
    {
        $businessTypes = BarangayBusinessType::all();

        return response()->json($businessTypes->map(function ($businessType) {
            return [
                'id' => $businessType->id,
                'name' => $businessType->name,
            ];
        }));

    }

    public function getOfficials()
    {
        $officials = tenant()->currentOfficials()->orderBy('order_no', 'asc')->get();

        return response()->json(
            $officials->map(function ($official) {
                return [
                    'id' => $official->id,
                    'name' => trim(($official->prefix ?? '') . ' ' . $official->name),
                    'position' => $official->position->name,
                    'order_no' => $official->order_no,
                    'photo' => $official->photo ? getDOAsset($official->photo) : null,
                    'show_certificate' => $official->show_certificate,
                    'show_certificate_position' => $official->show_certificate_position,
                    'show_certificate_photo' => $official->show_certificate_photo,
                    'show_certificate_committees' => $official->show_certificate_committees,
                ];
            })
        );
    }

    public function getAccounts()
    {
        $accounts = tenant()->profiles;

        return response()->json($accounts->map(function ($account) {
            return [
                'id' => $account->id,
                'name' => $account->fullName(),
                'role' => $account->user->role->name,
            ];
        }));
    }

    public function getDocumentTypes()
    {
        $docTypes = DocumentType::all();

        return response()->json(
            $docTypes->map(function ($docType) {
                return [
                    'id' => $docType->id,
                    'code' => $docType->code,
                    'constituent_type' => [
                        'id' => $docType->constituent_type_id,
                        'name' => $docType->constituentTypes[$docType->constituent_type_id]
                    ],
                    'name' => $docType->name,
                    'description' => $docType->description,
                    'created_at' => $docType->created_at->toDateTimeString(),
                    'updated_at' => $docType->updated_at ? $docType->updated_at->toDateTimeString() : $docType->created_at->toDateTimeString(),
                    'view' => $docType->view,
                    'options' => $docType->options,
                    'content' => $docType->content,
                    'inputs' => $docType->inputs,
                    'tables' => $docType->tables,
                    'approvals' => $docType->approvals,
                    'left_signature' => $docType->left_signature,
                    'right_signature' => $docType->right_signature,
                ];
            })
        );
    }

    public function getCaseTypes()
    {
        $caseTypes = CaseType::all();

        return response()->json(
            $caseTypes->map(function ($case) {
                return [
                    'id' => $case->id,
                    'code' => $case->code,
                    'case_level' => $case->case_level,
                    'name' => $case->name,
                    'description' => $case->description,
                    'created_at' => $case->created_at->toDateTimeString(),
                    'updated_at' => $case->updated_at ? $case->updated_at->toDateTimeString() : $case->created_at->toDateTimeString(),
                    'view' => $case->view,
                    'options' => $case->options,
                    'content' => $case->content,
                    'inputs' => $case->inputs,
                    'tables' => $case->tables,
                ];
            })
        );
    }

    public function getCaseMembers(Request $request)
    {
        $caseMembers = BarangayCaseMember::all();

        return response()->json($caseMembers->map(function ($member) {
            return [
                'id' => $member->id,
                'name' => $member->name,
            ];
        }));
    }

    public function getCaseOfficers(Request $request)
    {
        $caseOfficers = BarangayCaseOfficer::all();

        return response()->json($caseOfficers->map(function ($officers) {
            return [
                'id' => $officers->id,
                'name' => $officers->name,
            ];
        }));
    }

    public function getRoles()
    {
        $roles = Role::all();

        return response()->json($roles->map(function ($role) {
            return [
                'id' => $role->id,
                'name' => $role->name,
            ];
        }));
    }


    public function positions()
    {
        $positions = BarangayPosition::all();

        if ($positions->isEmpty()) {
            return response()->json([
                'message' => 'No positions found',
            ], 404);
        }

        return response()->json($positions);
    }

    public function upcomingEvents()
    {
        $events = BarangayEvent::query();

        $events->whereDate('start_date', '>=', Carbon::today())
            ->orderBy('start_date', 'asc')->limit(5);

        return ListResource::collection($events->get());
    }
}
