<?php

namespace App\Http\Repositories\Base;

use Carbon\Carbon;
use App\FileStorage;
use App\PrimeXDrive;
use App\Models\BarangayPurok;
use App\Models\Establishment;
use App\Models\BarangayStreet;
use App\Http\Resources\BarangayDocument\ListResource;
use App\Http\Resources\BarangayAttachment\ListResource as AttachmentListResource;

class EstablishmentRepository
{
    use FileStorage, PrimeXDrive;
    public function store($request)
    {
        $newEstablishment = Establishment::create([
            'code' => $this->generateCode(),
            'province_id' => tenant('province_id'),
            'city_id' => tenant('city_id'),
            'barangay_id' => tenant('barangay_id'),
            'barangay_purok_id' => $request['purok'],
            'barangay_street_id' => $request['street'],
            'house_number' => strtoupper($request['house_number']),
            'address' => $this->getAddress(
                $request['purok'],
                $request['street'],
                $request['house_number']
            ),
            'latitude' => $request['latitude'] ?? null,
            'longitude' => $request['longitude'] ?? null,
            'name' => strtoupper($request['name']),
            'type' => $request['type'],
            'contact_no' => $request['contact_no'],
            'email' => strtolower($request['email']),
            'owner_name' => strtoupper($request['owner_name']),
            'owner_contact_no' => $request['owner_contact_no'],
            'owner_email' => strtolower($request['owner_email']),
            'owner_address' => strtoupper($request['owner_address']),
            'owner_photo' => $this->saveFileAndPhoto(
                'establishment/owner',
                $request,
                'owner_photo'
            ),
            'created_by' => auth()->user()->id,
        ]);

        if ($request->hasFile('owner_photo')) {
            $this->uploadPDriveFile(
                [
                    'folder' => 'establishment-owners',
                    'path' => $newEstablishment->owner_photo,
                    'name' => $newEstablishment->owner_name . '-' . Carbon::now()->format('Y-m-d_H-i-s'),
                    'size' => getFileSizeInMB($request, 'owner_photo'),
                    'current_path' => null,
                    'mime_type' => $request->file('owner_photo')->getClientMimeType(),
                ]
            );
        }

        return response()->json([
            'message' => 'Establishment created successfully',
            'establishment' => $newEstablishment,
        ], 201);
    }

    public function update($request, Establishment $establishment)
    {
        $currentOwnerPhoto = $establishment->owner_photo;

        $establishment->update([
            'province_id' => tenant('province_id'),
            'city_id' => tenant('city_id'),
            'barangay_id' => tenant('barangay_id'),
            'barangay_purok_id' => $request['purok'],
            'barangay_street_id' => $request['street'],
            'house_number' => strtoupper($request['house_number']),
            'address' => $this->getAddress(
                $request['purok'],
                $request['street'],
                $request['house_number']
            ),
            'latitude' => $request['latitude'] ?? null,
            'longitude' => $request['longitude'] ?? null,
            'name' => strtoupper($request['name']),
            'type' => $request['type'],
            'contact_no' => $request['contact_no'],
            'email' => strtolower($request['email']),
            'owner_name' => strtoupper($request['owner_name']),
            'owner_contact_no' => $request['owner_contact_no'],
            'owner_email' => strtolower($request['owner_email']),
            'owner_address' => strtoupper($request['owner_address']),
            'owner_photo' => $this->updateFileAndPhoto(
                $request,
                $establishment->owner_photo,
                'establishment/owner',
                'owner_photo'
            ),
            'created_by' => auth()->user()->id,
        ]);

        if ($request->hasFile('owner_photo')) {
            $this->uploadPDriveFile(
                [
                    'folder' => 'establishment-owners',
                    'path' => $establishment->owner_photo,
                    'name' => $establishment->owner_name . '-' . Carbon::now()->format('Y-m-d_H-i-s'),
                    'size' => getFileSizeInMB($request, 'owner_photo'),
                    'current_path' => $currentOwnerPhoto,
                    'mime_type' => $request->file('owner_photo')->getClientMimeType(),
                ]
            );
        }

        return response()->json([
            'message' => 'Establishment updated successfully',
            'establishment' => $establishment,
        ]);
    }

    public function generateCode()
    {
        $count = Establishment::where('barangay_id', tenant('barangay_id'))->withTrashed()->count();

        return 'EST-' . tenant()->barangay->psgc_code . '-' . leadingZeros($count + 1);
    }

    private function getAddress($purokId, $streetId, $houseNumber)
    {
        $address = '';

        if ($houseNumber) {
            $address .= $houseNumber . ', ';
        }

        if ($streetId) {
            $street = BarangayStreet::find($streetId);
            $address .= $street->name . ', ';
        }

        if ($purokId) {
            $purok = BarangayPurok::find($purokId);
            $address .= $purok->name . ', ';
        }

        $address .= tenant()->barangay->name . ', ';
        $address .= tenant()->city->name . ', ';
        $address .= tenant()->province->name . ', ';

        return rtrim(strtoupper($address), ', ');
    }

    public function edit($id)
    {
        $establishment = Establishment::find($id);

        if (!$establishment) {
            return response()->json(['message' => 'Establishment not found'], 404);
        }

        return response()->json([
            'id' => $establishment->id,
            'name' => $establishment->name,
            'latitude' => $establishment->latitude,
            'longitude' => $establishment->longitude,
            'purok' => $establishment->barangay_purok_id,
            'street' => $establishment->barangay_street_id,
            'type' => $establishment->type,
            'contact_no' => $establishment->contact_no,
            'house_number' => $establishment->house_number,
            'email' => $establishment->email,
            'owner_name' => $establishment->owner_name,
            'owner_contact_no' => $establishment->owner_contact_no,
            'owner_email' => $establishment->owner_email,
            'owner_address' => $establishment->owner_address,
            'owner_photo' => $establishment->owner_photo ? getDOAsset($establishment->owner_photo) : null,
        ]);
    }

    public function basicInfo($id)
    {
        $establishment = Establishment::find($id);

        if (!$establishment) {
            return response()->json(['message' => 'Establishment not found'], 404);
        }

        return response()->json([
            'id' => $establishment->id,
            'name' => $establishment->name,
            'owner_name' => $establishment->owner_name,
            'address' => $establishment->address,
            'latitude' => $establishment->latitude,
            'longitude' => $establishment->longitude,
            'photo' => $establishment->owner_photo ? getDOAsset($establishment->owner_photo) : null,
            'lates_transaction' => $establishment->latestTransaction() ? $establishment->latestTransaction()->created_at->diffForHumans() : 'N/A',
            'created_at' => $establishment->created_at
                ? Carbon::parse($establishment->created_at)->format('F, d Y')
                : null,
        ]);
    }

    public function businessInfo($id)
    {
        $establishment = Establishment::find($id);

        if (!$establishment) {
            return response()->json(['message' => 'Establishment not found'], 404);
        }

        return response()->json([
            'id' => $establishment->id,
            'name' => $establishment->name,
            'code' => $establishment->code,
            'type' => $establishment->type,
            'contact_no' => $establishment->contact_no,
            'email' => $establishment->email,
            'purok' => $establishment->purok ? $establishment->purok->name : null,
            'street' => $establishment->street ? $establishment->street->name : null,
            'address' => $establishment->address,
            'latitude' => $establishment->latitude,
            'longitude' => $establishment->longitude,

            'owner_name' => $establishment->owner_name,
            'owner_contact_no' => $establishment->owner_contact_no,
            'owner_email' => $establishment->owner_email,
            'owner_address' => $establishment->owner_address,
        ]);
    }

    public function establishmentContactDetails($id)
    {
        $establishment = Establishment::find($id);

        if (!$establishment) {
            return response()->json(['message' => 'Establishment not found'], 404);
        }

        return response()->json([
            'id' => $establishment->id,
            'name' => $establishment->name,
            'contact_no' => $establishment->contact_no,
        ]);
    }

    public function ownerContactInfo($id)
    {
        $establishment = Establishment::find($id);

        if (!$establishment) {
            return response()->json(['message' => 'Establishment not found'], 404);
        }

        return response()->json([
            'id' => $establishment->id,
            'owner_name' => $establishment->owner_name,
            'owner_contact_no' => $establishment->owner_contact_no,
        ]);
    }

    public function documents($id)
    {
        $establishment = Establishment::find($id);

        if (!$establishment) {
            return response()->json([
                'message' => 'Establishment not found'
            ], 404);
        }

        return ListResource::collection($establishment->documents()->orderBy('created_at', 'desc')->paginate(10));
    }

    public function attachments($id)
    {
        $establishment = Establishment::find($id);

        if (!$establishment) {
            return response()->json([
                'message' => 'Establishment not found'
            ], 404);
        }

        return AttachmentListResource::collection($establishment->attachments()->orderBy('created_at', 'desc')->paginate(10));
    }
}
