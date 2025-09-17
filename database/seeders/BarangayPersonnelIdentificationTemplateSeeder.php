<?php

namespace Database\Seeders;

use App\Models\BarangayProfile;
use App\Models\Scopes\TenantScope;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Http\Repositories\Base\BarangayIdentificationTemplateRepository;

class BarangayPersonnelIdentificationTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $barangayProfiles = BarangayProfile::withoutGlobalScope(TenantScope::class)
            ->get();

        foreach ($barangayProfiles as $profile) {
            $repository = new BarangayIdentificationTemplateRepository();

            $templates = $profile->identificationTemplates()->where('constituent_type_id', 2)->count();

            if ($templates < 1) {
                $profile->identificationTemplates()->create([
                    'code' => $repository->generateCode($profile),
                    'constituent_type_id' => 2,
                    'name' => 'Personnel Template 1',
                    'description' => 'Default identification template 1',
                    'view' => [
                        "index" => "template1-personnel",
                        "header" => "template1-personnel.header",
                        "front" => "template1-personnel.front",
                        "back" => "template1-personnel.back",
                        "title_background_color" => "#3bce4c"
                    ],
                    'options' => [
                        'with_barangay_id' => 1,
                        'with_qr_code' => 0,
                        'with_res_cert_no' => 0,
                        'with_issuance_date' => 1,
                        'with_expiration_date' => 0,
                        'with_applicant_photo' => 1,
                        'with_applicant_signature' => 1,
                        'with_approval' => 1,
                        'expiration_date' => [
                            'default' => 'months',
                            'specific' => null,
                            'months' => '12',
                        ],
                    ],
                    'content' => [
                        "title" => "BARANGAY RESIDENT'S CARD",
                        "salutation" => null,
                        "body" => null
                    ],
                    'approvals' => [
                        'name' => '',
                        'position' => '',
                        'signature' => ''
                    ],
                    'left_signature' => null,
                    'right_signature' => 'signature.png',
                    'created_by' => 1,
                ]);

                $profile->identificationTemplates()->create([
                    'code' => $repository->generateCode($profile),
                    'constituent_type_id' => 2,
                    'name' => 'Personnel Template 2',
                    'description' => 'Default identification template 2',
                    'view' => [
                        "index" => "template2-personnel",
                        "header" => "template2-personnel.header",
                        "front" => "template2-personnel.front",
                        "back" => "template2-personnel.back",
                        "title_background_color" => "#3bce4c"
                    ],
                    'options' => [
                        'with_barangay_id' => 1,
                        'with_qr_code' => 0,
                        'with_res_cert_no' => 0,
                        'with_issuance_date' => 1,
                        'with_expiration_date' => 0,
                        'with_applicant_photo' => 1,
                        'with_applicant_signature' => 1,
                        'with_approval' => 1,
                        'expiration_date' => [
                            'default' => 'months',
                            'specific' => null,
                            'months' => '12',
                        ],
                    ],
                    'content' => [
                        "title" => "BARANGAY RESIDENT'S CARD",
                        "salutation" => null,
                        "body" => null
                    ],
                    'approvals' => [
                        'name' => '',
                        'position' => '',
                        'signature' => ''
                    ],
                    'left_signature' => null,
                    'right_signature' => 'signature.png',
                    'created_by' => 1,
                ]);

                $profile->identificationTemplates()->create([
                    'code' => $repository->generateCode($profile),
                    'constituent_type_id' => 2,
                    'name' => 'Personnel Template 3',
                    'description' => 'Default identification template 3',
                    'view' => [
                        "index" => "template3-personnel",
                        "header" => "template3-personnel.header",
                        "front" => "template3-personnel.front",
                        "back" => "template3-personnel.back",
                        "title_background_color" => "#3bce4c"
                    ],
                    'options' => [
                        'with_barangay_id' => 1,
                        'with_qr_code' => 0,
                        'with_res_cert_no' => 0,
                        'with_issuance_date' => 1,
                        'with_expiration_date' => 0,
                        'with_applicant_photo' => 1,
                        'with_applicant_signature' => 1,
                        'with_approval' => 1,
                        'expiration_date' => [
                            'default' => 'months',
                            'specific' => null,
                            'months' => '12',
                        ],
                    ],
                    'content' => [
                        "title" => "BARANGAY RESIDENT'S CARD",
                        "salutation" => null,
                        "body" => null
                    ],
                    'approvals' => [
                        'name' => '',
                        'position' => '',
                        'signature' => ''
                    ],
                    'left_signature' => null,
                    'right_signature' => 'signature.png',
                    'created_by' => 1,
                ]);
            }
        }
    }
}
