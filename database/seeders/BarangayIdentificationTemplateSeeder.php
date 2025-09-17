<?php

namespace Database\Seeders;

use App\Http\Repositories\Base\BarangayIdentificationTemplateRepository;
use App\Models\BarangayProfile;
use App\Models\Scopes\TenantScope;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BarangayIdentificationTemplateSeeder extends Seeder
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

            $templates = $profile->identificationTemplates()->where('constituent_type_id', 1)->count();

            if ($templates < 1) {
                $profile->identificationTemplates()->create([
                    'code' => $repository->generateCode($profile),
                    'name' => 'Template 1',
                    'description' => 'Default identification template 1',
                    'view' => [
                        "index" => "template1",
                        "header" => "template1.header",
                        "front" => "template1.front",
                        "back" => "template1.back",
                        "title_background_color" => "#3bce4c"
                    ],
                    'options' => [
                        'with_barangay_id' => 1,
                        'with_qr_code' => 0,
                        'with_res_cert_no' => 0,
                        'with_issuance_date' => 1,
                        'with_expiration_date' => 1,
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
                    'name' => 'Template 2',
                    'description' => 'Default identification template 2',
                    'view' => [
                        "index" => "template2",
                        "header" => "template2.header",
                        "front" => "template2.front",
                        "back" => "template2.back",
                        "title_background_color" => "#3bce4c"
                    ],
                    'options' => [
                        'with_barangay_id' => 1,
                        'with_qr_code' => 0,
                        'with_res_cert_no' => 0,
                        'with_issuance_date' => 1,
                        'with_expiration_date' => 1,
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
                    'name' => 'Template 3',
                    'description' => 'Default identification template 3',
                    'view' => [
                        "index" => "template3",
                        "header" => "template3.header",
                        "front" => "template3.front",
                        "back" => "template3.back",
                        "title_background_color" => "#3bce4c"
                    ],
                    'options' => [
                        'with_barangay_id' => 1,
                        'with_qr_code' => 0,
                        'with_res_cert_no' => 0,
                        'with_issuance_date' => 1,
                        'with_expiration_date' => 1,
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
