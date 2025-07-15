<?php

namespace App\Http\Controllers;

use App\Models\DocumentType;
use Illuminate\Http\Request;
use App\Models\BarangayPurok;
use App\Models\BarangayStreet;
use App\Models\BarangayCaseMember;
use App\Models\BarangayCaseOfficer;
use App\Models\BarangayBusinessType;

class MyBarangayController extends Controller
{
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
        $officials = tenant()->officials;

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
}
