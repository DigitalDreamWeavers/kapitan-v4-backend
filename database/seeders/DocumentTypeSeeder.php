<?php

namespace Database\Seeders;

use App\Models\DocumentType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DocumentTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {




        DocumentType::insert([
            [
                "id" => 1,
                "code" => "DOC-0001",
                "constituent_type_id" => 2,
                "name" => "CLEARANCE",
                "description" => "CLEARANCE",
                "enabled" => 1,
                "view" => json_encode([
                    "header" => "default.header",
                    "sidebar" => "default.sidebar",
                    "content" => "default.content",
                    "footer" => "default.footer",
                    "sidebar_background_color" => null,
                    "index" => "default"
                ]),
                "options" => json_encode([
                    "with_barangay_id" => 0,
                    "with_control_no" => 1,
                    "with_res_cert_no" => 1,
                    "with_or_no" => 0,
                    "with_ctc_no" => 0,
                    "with_ctc_date" => 0,
                    "with_issuance_date" => 1,
                    "with_expiration_date" => 1,
                    "with_applicant_photo" => 1,
                    "with_applicant_signature" => 1,
                    "with_left_thumbmark" => 1,
                    "with_right_thumbmark" => 1,
                    "with_left_approval" => 1,
                    "with_right_approval" => 1,
                    "expiration_date" => [
                        "default" => "months",
                        "specific" => null,
                        "months" => "1"
                    ],
                    "with_left_approval_signature" => 0,
                    "with_right_approval_signature" => 0,
                    "with_qr_code" => 1
                ]),
                "content" => json_encode([
                    "title" => "BARANGAY CLEARANCE",
                    "salutation" => "TO WHOM MAY IT CONCERN:",
                    "body" => '<h2 class="ql-align-center"><strong>{{content_title}}</strong></h2><h6><strong>{{content_salutation}}</strong></h6><p class="ql-align-justify">This is to certify that the person whose name, picture and signature appear hereon has requested a BARANGAY CLEARANCE from this office and the result are listed below.&nbsp;</p><h6 class="ql-align-justify"><span style="color: rgb(0, 0, 0);">NAME</span></h6><p class="ql-indent-1"><strong>{{resident_full_name}}</strong></p><h6 class="ql-align-justify">ADDRESS</h6><p class="ql-indent-1"><strong>{{resident_address}}</strong></p><h6 class="ql-align-justify">DATE AND PLACE OF BIRTH</h6><p class="ql-align-justify ql-indent-1"><strong style="font-size: 1.17em; text-align: left;">{{resident_date_of_birth}} - {{resident_place_of_birth}}</strong></p><h6 class="ql-align-justify">PURPOSE</h6><p class="ql-indent-1"><strong>{{input_purpose}}</strong></p><h6 class="ql-align-justify">REMARKS</h6><p class="ql-indent-1"><strong style="color: rgb(230, 0, 0);">{{input_remarks}}</strong></p>'
                ]),
                "inputs" => json_encode([
                    [
                        "type" => "word",
                        "label" => "PURPOSE",
                        "key" => "input_purpose",
                        "value" => null
                    ],
                    [
                        "type" => "word",
                        "label" => "REMARKS",
                        "key" => "input_remarks",
                        "value" => "NO DEROGATORY RECORD ON FILE"
                    ]
                ]),
                "tables" => null,
                "created_at" => "2021-11-15 07:21:50",
                "created_by" => 1,
                "updated_at" => "2022-07-07 09:16:55",
                "updated_by" => 1,
                "deleted_at" => null,
                "deleted_by" => null
            ],
            [
                "id" => 2,
                "code" => "DOC-0002",
                "constituent_type_id" => 2,
                "name" => "INDIGENCY",
                "description" => "INDIGENCY",
                "enabled" => 1,
                "view" => json_encode([
                    "header" => "default.header",
                    "sidebar" => "default.sidebar",
                    "content" => "default.content",
                    "footer" => "default.footer",
                    "sidebar_background_color" => null,
                    "index" => "default"
                ]),
                "options" => json_encode([
                    "with_barangay_id" => 0,
                    "with_control_no" => 1,
                    "with_res_cert_no" => 1,
                    "with_or_no" => 0,
                    "with_ctc_no" => 0,
                    "with_ctc_date" => 0,
                    "with_issuance_date" => 1,
                    "with_expiration_date" => 1,
                    "with_applicant_photo" => 1,
                    "with_applicant_signature" => 1,
                    "with_left_thumbmark" => 0,
                    "with_right_thumbmark" => 0,
                    "with_left_approval" => 1,
                    "with_right_approval" => 1,
                    "expiration_date" => [
                        "default" => "months",
                        "specific" => null,
                        "months" => "1"
                    ],
                    "with_right_approval_signature" => 0,
                    "with_left_approval_signature" => 0,
                    "with_qr_code" => 1
                ]),
                "content" => json_encode([
                    "title" => "BARANGAY INDIGENCY",
                    "salutation" => "TO WHOM MAY IT CONCERN:",
                    "body" => '<h2 class="ql-align-center"><strong>{{content_title}}</strong></h2><h6 class="ql-align-center"><br></h6><h3><strong>{{content_salutation}}</strong></h3><p><br></p><p class="ql-align-justify">As per record found in this office, this is to certify that <strong>{{resident_full_name}}</strong>, <strong>{{resident_age}}</strong> years old and residing at <strong>{{resident_address}}</strong> is a bonafide resident and law abiding citizen of this community.</p><p class="ql-align-justify">It is further certified that <strong>{{resident_full_name}}</strong> has no permanent source of income and could hardly suffice {{resident_gender_possessive_lower_case}} daily needs. Furthermore, {{resident_gender_pronoun_lower_case}} belongs to the indigent families of this Barangay.</p><p class="ql-align-justify">This certification is being issued upon the request of the above said person for - .&nbsp;<strong>{{input_purpose}}.</strong></p>'
                ]),
                "inputs" => json_encode([
                    [
                        "type" => "word",
                        "label" => "PURPOSE",
                        "key" => "input_purpose",
                        "value" => null
                    ]
                ]),
                "tables" => null,
                "created_at" => "2021-11-16 22:20:16",
                "created_by" => 1,
                "updated_at" => "2021-11-23 09:43:46",
                "updated_by" => 1,
                "deleted_at" => null,
                "deleted_by" => null
            ],
            [
                "id" => 3,
                "code" => "DOC-0003",
                "constituent_type_id" => 2,
                "name" => "RESIDENCY",
                "description" => "RESIDENCY",
                "enabled" => 1,
                "view" => json_encode([
                    "header" => "default.header",
                    "sidebar" => "default.sidebar",
                    "content" => "default.content",
                    "footer" => "default.footer",
                    "sidebar_background_color" => null,
                    "index" => "default"
                ]),
                "options" => json_encode([
                    "with_barangay_id" => 0,
                    "with_control_no" => 1,
                    "with_res_cert_no" => 1,
                    "with_or_no" => 1,
                    "with_ctc_no" => 0,
                    "with_ctc_date" => 0,
                    "with_issuance_date" => 1,
                    "with_expiration_date" => 1,
                    "with_applicant_photo" => 1,
                    "with_applicant_signature" => 1,
                    "with_left_thumbmark" => 1,
                    "with_right_thumbmark" => 1,
                    "with_left_approval" => 1,
                    "with_right_approval" => 1,
                    "expiration_date" => [
                        "default" => "months",
                        "specific" => null,
                        "months" => "1"
                    ],
                    "with_right_approval_signature" => 0,
                    "with_left_approval_signature" => 0,
                    "with_qr_code" => 1
                ]),
                "content" => json_encode([
                    "title" => "BARANGAY RESIDENCY",
                    "salutation" => "TO WHOM MAY IT CONCERN:",
                    "body" => '<h2 class="ql-align-center"><strong>{{content_title}}</strong></h2><h3><strong>{{content_salutation}}</strong></h3><p><br></p><p class="ql-align-justify">As per record found in this office, this is to certify that <strong>{{resident_full_name}}</strong>, <strong>{{resident_age}}</strong> years old and residing at <strong>{{resident_address}}</strong> is a bonafide resident and law abiding citizen of this community.</p><p class="ql-align-justify">This certification is being issued upon the request of the above said person for - .&nbsp;<strong>{{input_purpose}}.</strong></p>'
                ]),
                "inputs" => json_encode([
                    [
                        "type" => "word",
                        "label" => "PURPOSE",
                        "key" => "input_purpose",
                        "value" => null
                    ]
                ]),
                "tables" => null,
                "created_at" => "2021-11-16 22:24:44",
                "created_by" => 1,
                "updated_at" => "2021-11-23 09:43:26",
                "updated_by" => 1,
                "deleted_at" => null,
                "deleted_by" => null
            ],
            [
                "id" => 4,
                "code" => "DOC-0004",
                "constituent_type_id" => 2,
                "name" => "TRANSIENT",
                "description" => "TRANSIENT",
                "enabled" => 1,
                "view" => json_encode([
                    "header" => "default.header",
                    "sidebar" => "default.sidebar",
                    "content" => "default.content",
                    "footer" => "default.footer",
                    "sidebar_background_color" => null,
                    "index" => "default"
                ]),
                "options" => json_encode([
                    "with_barangay_id" => 0,
                    "with_control_no" => 1,
                    "with_res_cert_no" => 1,
                    "with_or_no" => 1,
                    "with_ctc_no" => 0,
                    "with_ctc_date" => 0,
                    "with_issuance_date" => 1,
                    "with_expiration_date" => 1,
                    "with_applicant_photo" => 1,
                    "with_applicant_signature" => 1,
                    "with_left_thumbmark" => 1,
                    "with_right_thumbmark" => 1,
                    "with_left_approval" => 1,
                    "with_right_approval" => 1,
                    "expiration_date" => [
                        "default" => "months",
                        "specific" => null,
                        "months" => "1"
                    ],
                    "with_right_approval_signature" => 0,
                    "with_left_approval_signature" => 0,
                    "with_qr_code" => 1
                ]),
                "content" => json_encode([
                    "title" => "BARANGAY TRANSIENT",
                    "salutation" => "TO WHOM MAY IT CONCERN:",
                    "body" => '<h2 class="ql-align-center"><strong>{{content_title}}</strong></h2><h3><strong>{{content_salutation}}</strong></h3><p><br></p><p class="ql-align-justify">As per record found in this office, this is to certify that <strong>{{resident_full_name}}</strong>, <strong>{{resident_age}}</strong> years old and presently residing at <strong>{{resident_address}}</strong> since <strong>{{input_date_of_settlement}}.</strong></p><p class="ql-align-justify">This certification is being issued upon the request of the above said person for - .&nbsp;<strong>{{input_purpose}}.</strong></p>'
                ]),
                "inputs" => json_encode([
                    [
                        "type" => "word",
                        "label" => "PURPOSE",
                        "key" => "input_purpose",
                        "value" => null
                    ],
                    [
                        "type" => "word",
                        "label" => "DATE OF SETTLEMENT",
                        "key" => "input_date_of_settlement",
                        "value" => null
                    ]
                ]),
                "tables" => null,
                "created_at" => "2021-11-16 22:30:19",
                "created_by" => 1,
                "updated_at" => "2021-11-23 09:43:16",
                "updated_by" => 1,
                "deleted_at" => null,
                "deleted_by" => null
            ],
            [
                "id" => 5,
                "code" => "DOC-0005",
                "constituent_type_id" => 2,
                "name" => "ELECTRIC APPLICATION",
                "description" => "ELECTRIC APPLICATION",
                "enabled" => 1,
                "view" => json_encode([
                    "header" => "default.header",
                    "sidebar" => "default.sidebar",
                    "content" => "default.content",
                    "footer" => "default.footer",
                    "sidebar_background_color" => null,
                    "index" => "default"
                ]),
                "options" => json_encode([
                    "with_barangay_id" => 0,
                    "with_control_no" => 1,
                    "with_res_cert_no" => 1,
                    "with_or_no" => 1,
                    "with_ctc_no" => 0,
                    "with_ctc_date" => 0,
                    "with_issuance_date" => 1,
                    "with_expiration_date" => 1,
                    "with_applicant_photo" => 1,
                    "with_applicant_signature" => 1,
                    "with_left_thumbmark" => 0,
                    "with_right_thumbmark" => 0,
                    "with_left_approval" => 1,
                    "with_right_approval" => 1,
                    "expiration_date" => [
                        "default" => "months",
                        "specific" => null,
                        "months" => "1"
                    ],
                    "with_right_approval_signature" => 0,
                    "with_left_approval_signature" => 0,
                    "with_qr_code" => 1
                ]),
                "content" => json_encode([
                    "title" => "APPLICATION FOR POWERLINE CONNECTION",
                    "salutation" => "TO WHOM MAY IT CONCERN:",
                    "body" => '<h2 class="ql-align-center"><strong>{{content_title}}</strong></h2><h3><strong>{{content_salutation}}</strong></h3><p class="ql-align-justify">As per record found in this office, this is to certify that <strong>{{resident_full_name}}</strong>, <strong>{{resident_age}}</strong> years old and residing at <strong>{{resident_address}}</strong> is a bonafide resident and law abiding citizen of this community.</p><p class="ql-align-justify">This certification is being issued upon the request of the above said person requirement for <strong>{{input_purpose}}</strong> at <strong>{{input_power_station_name}}</strong>.</p>'
                ]),
                "inputs" => json_encode([
                    [
                        "type" => "word",
                        "label" => "PURPOSE",
                        "key" => "input_purpose",
                        "value" => "ELECTRICAL INSTALLATION"
                    ],
                    [
                        "type" => "word",
                        "label" => "POWER STATION NAME",
                        "key" => "input_power_station_name",
                        "value" => null
                    ]
                ]),
                "tables" => null,
                "created_at" => "2021-11-16 22:41:21",
                "created_by" => 1,
                "updated_at" => "2021-11-23 09:43:01",
                "updated_by" => 1,
                "deleted_at" => null,
                "deleted_by" => null
            ],
            [
                "id" => 6,
                "code" => "DOC-0006",
                "constituent_type_id" => 2,
                "name" => "WATER APPLICATION",
                "description" => "WATER APPLICATION",
                "enabled" => 1,
                "view" => json_encode([
                    "header" => "default.header",
                    "sidebar" => "default.sidebar",
                    "content" => "default.content",
                    "footer" => "default.footer",
                    "sidebar_background_color" => null,
                    "index" => "default"
                ]),
                "options" => json_encode([
                    "with_barangay_id" => 0,
                    "with_control_no" => 1,
                    "with_res_cert_no" => 1,
                    "with_or_no" => 1,
                    "with_ctc_no" => 0,
                    "with_ctc_date" => 0,
                    "with_issuance_date" => 1,
                    "with_expiration_date" => 1,
                    "with_applicant_photo" => 1,
                    "with_applicant_signature" => 1,
                    "with_left_thumbmark" => 0,
                    "with_right_thumbmark" => 0,
                    "with_left_approval" => 1,
                    "with_right_approval" => 1,
                    "expiration_date" => [
                        "default" => "months",
                        "specific" => null,
                        "months" => "1"
                    ],
                    "with_right_approval_signature" => 0,
                    "with_left_approval_signature" => 0,
                    "with_qr_code" => 1
                ]),
                "content" => json_encode([
                    "title" => "APPLICATION FOR WATERLINE CONNECTION",
                    "salutation" => "TO WHOM MAY IT CONCERN:",
                    "body" => '<h2 class="ql-align-center"><strong>{{content_title}}</strong></h2><h3><strong>{{content_salutation}}</strong></h3><p class="ql-align-justify">As per record found in this office, this is to certify that <strong>{{resident_full_name}}</strong>, <strong>{{resident_age}}</strong> years old and residing at <strong>{{resident_address}}</strong> is a bonafide resident and law abiding citizen of this community.</p><p class="ql-align-justify">This certification is being issued upon the request of the above said person requirement for <strong>{{input_purpose}}</strong> at <strong>{{input_water_station_name}}</strong>.</p>'
                ]),
                "inputs" => json_encode([
                    ["type" => "word", "label" => "PURPOSE", "key" => "input_purpose", "value" => "WATER INSTALLATION"],
                    ["type" => "word", "label" => "WATER STATION NAME", "key" => "input_water_station_name", "value" => null],
                ]),
                "tables" => null,
                "created_at" => "2021-11-16 22:44:20",
                "created_by" => 1,
                "updated_at" => "2021-11-23 09:42:47",
                "updated_by" => 1,
                "deleted_at" => null,
                "deleted_by" => null
            ]
            ,
            [
                "id" => 7,
                "code" => "DOC-0007",
                "constituent_type_id" => 2,
                "name" => "INDIGENCY WITH RELATIVE",
                "description" => "INDIGENCE WITH RELATIVE",
                "enabled" => 1,
                "view" => json_encode([
                    "header" => "default.header",
                    "sidebar" => "default.sidebar",
                    "content" => "default.content",
                    "footer" => "default.footer",
                    "sidebar_background_color" => null,
                    "index" => "default"
                ]),
                "options" => json_encode([
                    "with_barangay_id" => 0,
                    "with_control_no" => 1,
                    "with_res_cert_no" => 1,
                    "with_or_no" => 0,
                    "with_ctc_no" => 0,
                    "with_ctc_date" => 0,
                    "with_issuance_date" => 1,
                    "with_expiration_date" => 1,
                    "with_applicant_photo" => 1,
                    "with_applicant_signature" => 1,
                    "with_left_thumbmark" => 0,
                    "with_right_thumbmark" => 0,
                    "with_left_approval" => 1,
                    "with_left_approval_signature" => 0,
                    "with_right_approval" => 1,
                    "with_right_approval_signature" => 0,
                    "with_qr_code" => 1,
                    "expiration_date" => [
                        "default" => "months",
                        "specific" => null,
                        "months" => "1"
                    ],
                ]),
                "content" => json_encode([
                    "title" => "BARANGAY INDIGENCY",
                    "salutation" => "TO WHOM MAY IT CONCERN:",
                    "body" => '<h2 class="ql-align-center"><strong>{{content_title}}</strong></h2><h3><strong>{{content_salutation}}</strong></h3><p class="ql-align-justify">As per record found in this office, this is to certify that <strong>{{resident_full_name}}</strong>, <strong>{{resident_age}}</strong> years old and residing at <strong>{{resident_address}}</strong> is a bonafide resident and law abiding citizen of this community.</p><p class="ql-align-justify">It is further certified that <strong>{{resident_full_name}}</strong> has no permanent source of income and could hardly suffice {{resident_gender_possessive_lower_case}} daily needs. Furthermore, {{resident_gender_pronoun_lower_case}} belongs to the indigent families of this Barangay.</p><p>This certification is being issued upon the request of <strong>{{input_relative_name}} - ({{input_relative_relation}})</strong> of the above said person for <strong>{{input_purpose}}</strong> purposes.</p>'
                ]),
                "inputs" => json_encode([
                    ["type" => "word", "label" => "PURPOSE", "key" => "input_purpose", "value" => null],
                    ["type" => "word", "label" => "RELATIVE NAME", "key" => "input_relative_name", "value" => null],
                    ["type" => "word", "label" => "RELATIVE RELATION", "key" => "input_relative_relation", "value" => null]
                ]),
                "tables" => null,
                "created_at" => "2021-11-22 16:17:54",
                "created_by" => 22,
                "updated_at" => "2021-11-23 09:42:16",
                "updated_by" => 1,
                "deleted_at" => null,
                "deleted_by" => null
            ]
            ,
            [
                "id" => 8,
                "code" => "DOC-0008",
                "constituent_type_id" => 2,
                "name" => "CALAMITY",
                "description" => "CALAMITY",
                "enabled" => 1,
                "view" => json_encode([
                    "header" => "default.header",
                    "sidebar" => "default.sidebar",
                    "content" => "default.content",
                    "footer" => "default.footer",
                    "sidebar_background_color" => null,
                    "index" => "default"
                ]),
                "options" => json_encode([
                    "with_barangay_id" => 0,
                    "with_control_no" => 1,
                    "with_res_cert_no" => 1,
                    "with_or_no" => 1,
                    "with_ctc_no" => 0,
                    "with_ctc_date" => 0,
                    "with_issuance_date" => 1,
                    "with_expiration_date" => 1,
                    "with_applicant_photo" => 1,
                    "with_applicant_signature" => 1,
                    "with_left_thumbmark" => 0,
                    "with_right_thumbmark" => 0,
                    "with_left_approval" => 1,
                    "with_left_approval_signature" => 0,
                    "with_right_approval" => 1,
                    "with_right_approval_signature" => 0,
                    "with_qr_code" => 1,
                    "expiration_date" => [
                        "default" => "months",
                        "specific" => null,
                        "months" => "1"
                    ]
                ]),
                "content" => json_encode([
                    "title" => "BARANGAY CERTIFICATION",
                    "salutation" => "TO WHOM MAY IT CONCERN:",
                    "body" => '<h2 class="ql-align-center"><strong>{{content_title}}</strong></h2><h3><strong>{{content_salutation}}</strong></h3><p class="ql-align-justify">As per record found in this office, this is to certify that <strong>{{resident_full_name}}</strong>, <strong>{{resident_age}}</strong> years old and residing at <strong>{{resident_address}}</strong> is a bonafide resident and law abiding citizen of this community.</p><p class="ql-align-justify">It is further certified that <strong>{{resident_full_name}}</strong> resident was <strong>{{input_type_of_calamity}}</strong> due to <strong>{{input_cause_of_calamity}}</strong> last <strong>{{input_date_of_calamity}}</strong>.</p><p>This certification is being issued upon the request of the above said person for <strong>{{input_purpose}}</strong> purposes.</p>'
                ]),
                "inputs" => json_encode([
                    ["type" => "word", "label" => "PURPOSE", "key" => "input_purpose", "value" => null],
                    ["type" => "word", "label" => "TYPE OF CALAMITY", "key" => "input_type_of_calamity", "value" => "FLOODED"],
                    ["type" => "word", "label" => "CAUSE OF CALAMITY", "key" => "input_cause_of_calamity", "value" => "BAGYONG YOLANDA"],
                    ["type" => "word", "label" => "DATE OF CALAMITY", "key" => "input_date_of_calamity", "value" => "MARCH 2021"]
                ]),
                "tables" => null,
                "created_at" => "2021-11-22 16:33:35",
                "created_by" => 22,
                "updated_at" => "2021-11-23 09:42:01",
                "updated_by" => 1,
                "deleted_at" => null,
                "deleted_by" => null
            ],
            [
                "id" => 9,
                "code" => "DOC-0009",
                "constituent_type_id" => 2,
                "name" => "LIVE-IN PARTNER",
                "description" => "LIVE-IN PARTNER",
                "enabled" => 1,
                "view" => json_encode([
                    "header" => "default.header",
                    "sidebar" => "default.sidebar",
                    "content" => "default.content",
                    "footer" => "default.footer",
                    "sidebar_background_color" => null,
                    "index" => "default"
                ]),
                "options" => json_encode([
                    "with_barangay_id" => 0,
                    "with_control_no" => 1,
                    "with_res_cert_no" => 1,
                    "with_or_no" => 1,
                    "with_ctc_no" => 0,
                    "with_ctc_date" => 0,
                    "with_issuance_date" => 1,
                    "with_expiration_date" => 1,
                    "with_applicant_photo" => 1,
                    "with_applicant_signature" => 1,
                    "with_left_thumbmark" => 0,
                    "with_right_thumbmark" => 0,
                    "with_left_approval" => 1,
                    "with_left_approval_signature" => 0,
                    "with_right_approval" => 1,
                    "with_right_approval_signature" => 0,
                    "with_qr_code" => 1,
                    "expiration_date" => ["default" => "months", "specific" => null, "months" => "1"]
                ]),
                "content" => json_encode([
                    "title" => "BARANGAY CERTIFICATION",
                    "salutation" => "TO WHOM MAY IT CONCERN:",
                    "body" => '<h2 class="ql-align-center"><strong>{{content_title}}</strong></h2><h3><strong>{{content_salutation}}</strong></h3><p class="ql-align-justify">As per record found in this office, this is to certify that <strong>{{resident_full_name}}</strong> and {{input_partner_name}} and residing at <strong>{{resident_address}}</strong> both are bonafide resident and law abiding citizen of this community.</p><p class="ql-align-justify">This further certifies that the above named persons are live in partners since <strong>{{input_partner_since}}</strong> up to present.&nbsp;</p><p>This certification is being issued upon the request of the above said person for <strong>{{input_purpose}}</strong> purposes.</p>'
                ]),
                "inputs" => json_encode([
                    ["type" => "word", "label" => "PURPOSE", "key" => "input_purpose", "value" => null],
                    ["type" => "word", "label" => "PARTNER NAME", "key" => "input_partner_name", "value" => null],
                    ["type" => "word", "label" => "PARTNER SINCE", "key" => "input_partner_since", "value" => null],
                ]),
                "tables" => null,
                "created_at" => "2021-11-22 16:41:54",
                "created_by" => 22,
                "updated_at" => "2021-11-23 09:41:44",
                "updated_by" => 1,
                "deleted_at" => null,
                "deleted_by" => null
            ],
            [
                "id" => 10,
                "code" => "DOC-0010",
                "constituent_type_id" => 2,
                "name" => "REQUIREMENTS FOR MARRIAGE",
                "description" => "REQUIREMENTS FOR MARRIAGE",
                "enabled" => 1,
                "view" => json_encode([
                    "header" => "default.header",
                    "sidebar" => "default.sidebar",
                    "content" => "default.content",
                    "footer" => "default.footer",
                    "sidebar_background_color" => null,
                    "index" => "default"
                ]),
                "options" => json_encode([
                    "with_barangay_id" => 0,
                    "with_control_no" => 1,
                    "with_res_cert_no" => 1,
                    "with_or_no" => 1,
                    "with_ctc_no" => 0,
                    "with_ctc_date" => 0,
                    "with_issuance_date" => 1,
                    "with_expiration_date" => 1,
                    "with_applicant_photo" => 1,
                    "with_applicant_signature" => 1,
                    "with_qr_code" => 1,
                    "expiration_date" => ["default" => "months", "specific" => null, "months" => "1"]
                ]),
                "content" => json_encode([
                    "title" => "BARANGAY MARRIAGE REQUIREMENTS",
                    "salutation" => "TO WHOM MAY IT CONCERN:",
                    "body" => '<h2 class="ql-align-center"><strong>{{content_title}}</strong></h2><p>This is to certify that <strong>{{resident_full_name}}</strong> residing at <strong>{{resident_address}}</strong> has requested this certification for marriage requirements. This document is issued for <strong>{{input_purpose}}</strong> purposes only.</p>'
                ]),
                "inputs" => json_encode([
                    ["type" => "word", "label" => "PURPOSE", "key" => "input_purpose", "value" => null]
                ]),
                "tables" => null,
                "created_at" => now(),
                "created_by" => 1,
                "updated_at" => now(),
                "updated_by" => 1,
                "deleted_at" => null,
                "deleted_by" => null
            ],
            [
                "id" => 11,
                "code" => "DOC-0011",
                "constituent_type_id" => 2,
                "name" => "VESSEL",
                "description" => "VESSEL",
                "enabled" => 1,
                "view" => json_encode([
                    "header" => "default.header",
                    "sidebar" => "default.sidebar",
                    "content" => "default.content",
                    "footer" => "default.footer",
                    "sidebar_background_color" => null,
                    "index" => "default"
                ]),
                "options" => json_encode([
                    "with_barangay_id" => 0,
                    "with_control_no" => 1,
                    "with_res_cert_no" => 1,
                    "with_or_no" => 1,
                    "with_ctc_no" => 0,
                    "with_ctc_date" => 0,
                    "with_issuance_date" => 1,
                    "with_expiration_date" => 1,
                    "with_applicant_photo" => 1,
                    "with_applicant_signature" => 1,
                    "with_left_thumbmark" => 0,
                    "with_right_thumbmark" => 0,
                    "with_left_approval" => 1,
                    "with_left_approval_signature" => 0,
                    "with_right_approval" => 1,
                    "with_right_approval_signature" => 0,
                    "with_qr_code" => 1,
                    "expiration_date" => ["default" => "months", "specific" => null, "months" => "12"]
                ]),
                "content" => json_encode([
                    "title" => "VESSEL CLEARANCE",
                    "salutation" => "TO WHOM MAY IT CONCERN:",
                    "body" => '<h2 class="ql-align-center"><strong>{{content_title}}</strong></h2><h3><strong>{{content_salutation}}</strong></h3><p><br></p><p class="ql-align-justify">As per record found in this office, this is to certify that <strong>{{resident_full_name}}</strong>, <strong>{{resident_age}}</strong> years old and residing at <strong>{{resident_address}}</strong> is a bonafide resident and law abiding citizen of this community. </p><p class="ql-align-justify">Fishing vessel with these specifications:&nbsp;</p><p class="ql-align-center">{{table_vessel_info}}</p><p class="ql-align-center">{{table_vessel_engine}}</p><p>This clearance is being issued for the purpose of securing the proper permit from the Office of the City Mayor and the Office of the Coast Guard and subject to suspension or recall for violation of the holder of the safety requirements deemed proper by competent authority.&nbsp;</p>'
                ]),
                "inputs" => null,
                "tables" => json_encode([
                    [
                        "type" => "table",
                        "label" => "VESSEL INFO",
                        "key" => "table_vessel_info",
                        "fields" => [
                            ["label" => "NAME", "key" => "field_name"],
                            ["label" => "COLOR", "key" => "field_color"],
                            ["label" => "LENGTH", "key" => "field_length"],
                            ["label" => "HEIGHT", "key" => "field_height"],
                            ["label" => "BREADTH", "key" => "field_breadth"],
                            ["label" => "DEPTH", "key" => "field_depth"]
                        ],
                        "values" => [],
                        "fieldName" => null
                    ],
                    [
                        "type" => "table",
                        "label" => "VESSEL ENGINE",
                        "key" => "table_vessel_engine",
                        "fields" => [
                            ["label" => "ENGINE TYPE", "key" => "field_engine_type"],
                            ["label" => "ENGINE NO", "key" => "field_engine_no"],
                            ["label" => "CAPACITY", "key" => "field_capacity"],
                            ["label" => "TYPE OF PERMIT", "key" => "field_type_of_permit"]
                        ],
                        "values" => [],
                        "fieldName" => null
                    ]
                ]),
                "created_at" => "2021-11-22 17:05:49",
                "created_by" => 22,
                "updated_at" => "2021-11-27 12:09:22",
                "updated_by" => 1,
                "deleted_at" => null,
                "deleted_by" => null
            ],

            [
                "id" => 12,
                "code" => "DOC-0012",
                "constituent_type_id" => 2,
                "name" => "OCCUPANCY",
                "description" => "OCCUPANCY",
                "enabled" => 1,
                "view" => json_encode([
                    "header" => "default.header",
                    "sidebar" => "default.sidebar",
                    "content" => "default.content",
                    "footer" => "default.footer",
                    "sidebar_background_color" => null,
                    "index" => "default"
                ]),
                "options" => json_encode([
                    "with_barangay_id" => 0,
                    "with_control_no" => 1,
                    "with_res_cert_no" => 1,
                    "with_or_no" => 1,
                    "with_ctc_no" => 0,
                    "with_ctc_date" => 0,
                    "with_issuance_date" => 1,
                    "with_expiration_date" => 1,
                    "with_applicant_photo" => 1,
                    "with_applicant_signature" => 1,
                    "with_left_thumbmark" => 0,
                    "with_right_thumbmark" => 0,
                    "with_left_approval" => 1,
                    "with_left_approval_signature" => 0,
                    "with_right_approval" => 1,
                    "with_right_approval_signature" => 0,
                    "with_qr_code" => 1,
                    "expiration_date" => ["default" => "months", "specific" => null, "months" => "1"]
                ]),
                "content" => json_encode([
                    "title" => "BARANGAY OCCUPANCY",
                    "salutation" => "TO WHOM MAY IT CONCERN:",
                    "body" => '<h2 class="ql-align-center"><strong>{{content_title}}</strong></h2><h3><strong>{{content_salutation}}</strong></h3><p class="ql-align-justify">As per record found in this office, this is to certify that <strong>{{resident_full_name}}</strong>, <strong>{{resident_age}}</strong> years old and residing at <strong>{{resident_address}}</strong> is a bonafide resident and law abiding citizen of this community.</p><p class="ql-align-justify">This further certifies that <strong>{{resident_full_name}}</strong> is an <strong>ACTUAL OCCUPANT</strong> of a parcel of residential lot situated on this Barangay since <strong>{{input_settled_since}}</strong> up to present, containing an area of  <strong>{{input_size_(sqm)}}</strong> square meters more or less under bounded by the following:</p><p class="ql-align-justify">{{table_locations}}</p><p>This is issued upon request of the above person for <strong>{{input_purpose}}</strong> purposes.</p>'
                ]),
                "inputs" => json_encode([
                    ["type" => "word", "label" => "PURPOSE", "key" => "input_purpose", "value" => null],
                    ["type" => "word", "label" => "SIZE (SQM)", "key" => "input_size_(sqm)", "value" => null],
                    ["type" => "word", "label" => "SETTLED SINCE", "key" => "input_settled_since", "value" => null]
                ]),
                "tables" => json_encode([
                    [
                        "type" => "table",
                        "label" => "LOCATIONS",
                        "key" => "table_locations",
                        "fields" => [
                            ["label" => "NORTH", "key" => "field_north"],
                            ["label" => "EAST", "key" => "field_east"],
                            ["label" => "SOUTH", "key" => "field_south"],
                            ["label" => "WEST", "key" => "field_west"]
                        ],
                        "values" => [],
                        "fieldName" => null
                    ]
                ]),
                "created_at" => "2021-11-22 17:32:59",
                "created_by" => 22,
                "updated_at" => "2021-11-23 09:41:22",
                "updated_by" => 1,
                "deleted_at" => null,
                "deleted_by" => null
            ],
            [
                "id" => 13,
                "code" => "DOC-0013",
                "constituent_type_id" => 2,
                "name" => "FISHING",
                "description" => "FISHING",
                "enabled" => 1,
                "view" => json_encode([
                    "header" => "default.header",
                    "sidebar" => "default.sidebar",
                    "content" => "default.content",
                    "footer" => "default.footer",
                    "sidebar_background_color" => null,
                    "index" => "default"
                ]),
                "options" => json_encode([
                    "with_barangay_id" => 0,
                    "with_control_no" => 1,
                    "with_res_cert_no" => 1,
                    "with_or_no" => 1,
                    "with_ctc_no" => 0,
                    "with_ctc_date" => 0,
                    "with_issuance_date" => 1,
                    "with_expiration_date" => 1,
                    "with_applicant_photo" => 1,
                    "with_applicant_signature" => 1,
                    "with_left_thumbmark" => 0,
                    "with_right_thumbmark" => 0,
                    "with_left_approval" => 1,
                    "with_left_approval_signature" => 0,
                    "with_right_approval" => 1,
                    "with_right_approval_signature" => 0,
                    "with_qr_code" => 1,
                    "expiration_date" => ["default" => "months", "specific" => null, "months" => "12"]
                ]),
                "content" => json_encode([
                    "title" => "BARANGAY FISHING CLEARANCE",
                    "salutation" => null,
                    "body" => '<h2 class="ql-align-center">{{content_title}}</h2><h6 class="ql-align-center"><br></h6><p class="ql-align-center">is hereby granted to</p><h6 class="ql-align-center"><br></h6><h3 class="ql-align-center"><strong><u>{{resident_full_name}}</u></strong></h3><h6 class="ql-align-center">NAME OF OWNER</h6><h6 class="ql-align-center"><br></h6><h3 class="ql-align-center"><strong><u>{{resident_address}}</u></strong></h3><h6 class="ql-align-center">ADDRESS</h6><h6 class="ql-align-center"><br></h6><h3 class="ql-align-center"><strong><u>{{input_vessel_name}}</u></strong></h3><h6 class="ql-align-center">NAME OF VESSEL</h6><h6 class="ql-align-center"><br></h6><p class="ql-align-justify">This certifies the fishing vessel\'s homeport is within the jurisdiction of this Barangay and neither the owner not the vessel has been engaged/involved in an illegal fishing activity or in any unlawful act using the fishing vessel. </p><p class="ql-align-justify">This clearance is issued for registration purposes and may be revoked/cancelled anytime should public interest and safety so demands due to violation against any pertinent Law and Ordinance.&nbsp;</p>'
                ]),
                "inputs" => json_encode([
                    ["type" => "word", "label" => "VESSEL NAME", "key" => "input_vessel_name", "value" => null],
                ]),
                "tables" => null,
                "created_at" => "2021-11-22 17:42:03",
                "created_by" => 22,
                "updated_at" => "2021-11-23 09:40:18",
                "updated_by" => 1,
                "deleted_at" => null,
                "deleted_by" => null
            ],
            [
                "id" => 14,
                "code" => "DOC-0014",
                "constituent_type_id" => 2,
                "name" => "LATE LIVE-BIRTH",
                "description" => "Late Registration of Live Birth",
                "enabled" => 1,
                "view" => json_encode([
                    "header" => "default.header",
                    "sidebar" => "default.sidebar",
                    "content" => "default.content",
                    "footer" => "default.footer",
                    "sidebar_background_color" => null,
                    "index" => "default"
                ]),
                "options" => json_encode([
                    "with_barangay_id" => 0,
                    "with_control_no" => 1,
                    "with_res_cert_no" => 1,
                    "with_or_no" => 1,
                    "with_ctc_no" => 0,
                    "with_ctc_date" => 0,
                    "with_issuance_date" => 1,
                    "with_expiration_date" => 1,
                    "with_applicant_photo" => 1,
                    "with_applicant_signature" => 1,
                    "with_left_thumbmark" => 0,
                    "with_right_thumbmark" => 0,
                    "with_left_approval" => 1,
                    "with_left_approval_signature" => 0,
                    "with_right_approval" => 1,
                    "with_right_approval_signature" => 0,
                    "with_qr_code" => 1,
                    "expiration_date" => ["default" => "months", "specific" => null, "months" => "1"]
                ]),
                "content" => json_encode([
                    "title" => "BARANGAY CERTIFICATION",
                    "salutation" => "TO WHOM MAY IT CONCERN:",
                    "body" => '<h2 class="ql-align-center"><strong>{{content_title}}</strong></h2><h3><strong>{{content_salutation}}</strong></h3><p class="ql-align-justify">As per record found in this office, this is to certify that <strong>{{resident_full_name}}</strong>, <strong>{{resident_age}}</strong> years old and residing at <strong>{{resident_address}}</strong> is a bonafide resident and law abiding citizen of this community.</p><p class="ql-align-justify">It is further certified that <strong>{{resident_full_name}}</strong> is the <strong>{{input_relation}}</strong> of <strong>{{input_father_name}}</strong> and <strong>{{input_mother_name}}</strong>.</p><p class="ql-align-justify">This certification is being issued upon the request of the above said person for <strong>{{input_purpose}}</strong> purposes.</p>'
                ]),
                "inputs" => json_encode([
                    ["type" => "word", "label" => "FATHER NAME", "key" => "input_father_name", "value" => null],
                    ["type" => "word", "label" => "MOTHER NAME", "key" => "input_mother_name", "value" => null],
                    ["type" => "word", "label" => "RELATION", "key" => "input_relation", "value" => "son/daughter"]
                ]),
                "tables" => null,
                "created_at" => "2021-11-22 18:00:09",
                "created_by" => 22,
                "updated_at" => "2021-11-27 12:11:57",
                "updated_by" => 1,
                "deleted_at" => null,
                "deleted_by" => null
            ],
            [
                "id" => 15,
                "code" => "DOC-0015",
                "constituent_type_id" => 2,
                "name" => "AMBULANT",
                "description" => "AMBULANT",
                "enabled" => 1,
                "view" => json_encode([
                    "header" => "default.header",
                    "sidebar" => "default.sidebar",
                    "content" => "default.content",
                    "footer" => "default.footer",
                    "sidebar_background_color" => null,
                    "index" => "default"
                ]),
                "options" => json_encode([
                    "with_barangay_id" => 0,
                    "with_control_no" => 1,
                    "with_res_cert_no" => 1,
                    "with_or_no" => 1,
                    "with_ctc_no" => 0,
                    "with_ctc_date" => 0,
                    "with_issuance_date" => 1,
                    "with_expiration_date" => 1,
                    "with_applicant_photo" => 1,
                    "with_applicant_signature" => 1,
                    "with_left_thumbmark" => 0,
                    "with_right_thumbmark" => 0,
                    "with_left_approval" => 1,
                    "with_left_approval_signature" => 0,
                    "with_right_approval" => 1,
                    "with_right_approval_signature" => 0,
                    "with_qr_code" => 1,
                    "expiration_date" => [
                        "default" => "months",
                        "specific" => null,
                        "months" => "1"
                    ]
                ]),
                "content" => json_encode([
                    "title" => "BARANGAY CERTIFICATION",
                    "salutation" => "TO WHOM MAY IT CONCERN:",
                    "body" => '<h2 class="ql-align-center"><strong>{{content_title}}</strong></h2><h3><strong>{{content_salutation}}</strong></h3><p><br></p><h3 class="ql-align-center"><strong><u>{{input_type_of_business}}</u></strong></h3><h4 class="ql-align-center">Type of Business</h4><p class="ql-align-center"><br></p><p class="ql-align-center">Having complied with provisions of existing ordinances, rules and regulations of the Sangguniang Barangay. We hereby granted the privilege in the operation of:</p><p class="ql-align-center"><br></p><h3 class="ql-align-center"><strong>{{resident_full_name}}</strong></h3><h4 class="ql-align-center">Name</h4><p class="ql-align-center"><br></p><h3 class="ql-align-center"><strong>{{resident_address}}</strong></h3><h4 class="ql-align-center">Address</h4>'
                ]),
                "inputs" => json_encode([
                    [
                        "type" => "word",
                        "label" => "TYPE OF BUSINESS",
                        "key" => "input_type_of_business",
                        "value" => null
                    ]
                ]),
                "tables" => null,
                "created_at" => "2021-11-23 12:31:29",
                "created_by" => 22,
                "updated_at" => "2021-11-27 12:11:20",
                "updated_by" => 1,
                "deleted_at" => null,
                "deleted_by" => null
            ],
            [
                "id" => 16,
                "code" => "DOC-0016",
                "constituent_type_id" => 2,
                "name" => "TRANSFER",
                "description" => "Lipat Bahay",
                "enabled" => 1,
                "view" => json_encode([
                    "header" => "default.header",
                    "sidebar" => "default.sidebar",
                    "content" => "default.content",
                    "footer" => "default.footer",
                    "sidebar_background_color" => null,
                    "index" => "default"
                ]),
                "options" => json_encode([
                    "with_barangay_id" => 0,
                    "with_control_no" => 1,
                    "with_res_cert_no" => 1,
                    "with_or_no" => 1,
                    "with_ctc_no" => 0,
                    "with_ctc_date" => 0,
                    "with_issuance_date" => 1,
                    "with_expiration_date" => 1,
                    "with_applicant_photo" => 1,
                    "with_applicant_signature" => 1,
                    "with_left_thumbmark" => 0,
                    "with_right_thumbmark" => 0,
                    "with_left_approval" => 1,
                    "with_left_approval_signature" => 0,
                    "with_right_approval" => 1,
                    "with_right_approval_signature" => 0,
                    "with_qr_code" => 1,
                    "expiration_date" => [
                        "default" => "months",
                        "specific" => null,
                        "months" => "1"
                    ]
                ]),
                "content" => json_encode([
                    "title" => "BARANGAY CERTIFICATION",
                    "salutation" => "TO WHOM MAY IT CONCERN:",
                    "body" => '<h2 class="ql-align-center"><strong>{{content_title}}</strong></h2><h3><strong>{{content_salutation}}</strong></h3><p class="ql-align-justify">As per record found in this office, this is to certify that <strong>{{resident_full_name}}</strong>, <strong>{{resident_age}}</strong> years old and residing at <strong>{{resident_address}}</strong> is a bonafide resident and law abiding citizen of this community.</p><p class="ql-align-justify">It is further certified that <strong>{{resident_full_name}}</strong> is the rightful owner of the following items listed below:</p><p class="ql-align-justify"><strong>{{table_items}}</strong></p><p class="ql-align-justify">Additional Information:</p><p class="ql-align-justify"><strong>{{input_vehicle_type}} - {{input_driver_name}} - {{input_plate_number}}</strong></p><p class="ql-align-justify">This certification is issued upon the request of upon the request for LIPAT BAHAY of the above mentioned items from this BARANGAY to <strong>{{input_point_of_destination}}</strong>, and for whatever legal purpose this may serve.&nbsp;</p>'
                ]),
                "inputs" => json_encode([
                    ["type" => "word", "label" => "POINT OF DESTINATION", "key" => "input_point_of_destination", "value" => null],
                    ["type" => "word", "label" => "VEHICLE TYPE", "key" => "input_vehicle_type", "value" => null],
                    ["type" => "word", "label" => "DRIVER NAME", "key" => "input_driver_name", "value" => null],
                    ["type" => "word", "label" => "PLATE NUMBER", "key" => "input_plate_number", "value" => null],
                ]),
                "tables" => json_encode([
                    [
                        "type" => "table",
                        "label" => "ITEMS",
                        "key" => "table_items",
                        "fields" => [
                            ["label" => "ITEM A", "key" => "field_item_a"],
                            ["label" => "QTY A", "key" => "field_qty_a"],
                            ["label" => "ITEM B", "key" => "field_item_b"],
                            ["label" => "QTY B", "key" => "field_qty_b"],
                        ],
                        "values" => [],
                        "fieldName" => null
                    ]
                ]),
                "created_at" => "2021-11-23 12:42:13",
                "created_by" => 22,
                "updated_at" => "2021-12-15 10:26:04",
                "updated_by" => 1,
                "deleted_at" => null,
                "deleted_by" => null
            ],
            [
                "id" => 17,
                "code" => "DOC-0017",
                "constituent_type_id" => 3,
                "name" => "BUSINESS NEW",
                "description" => "Business New",
                "enabled" => 1,
                "view" => json_encode([
                    "header" => "default.header",
                    "sidebar" => "default.sidebar",
                    "content" => "default.content",
                    "footer" => "default.footer",
                    "sidebar_background_color" => null,
                    "index" => "default"
                ]),
                "options" => json_encode([
                    "with_barangay_id" => 0,
                    "with_control_no" => 1,
                    "with_res_cert_no" => 0,
                    "with_or_no" => 1,
                    "with_ctc_no" => 0,
                    "with_ctc_date" => 0,
                    "with_issuance_date" => 1,
                    "with_expiration_date" => 1,
                    "with_applicant_photo" => 0,
                    "with_applicant_signature" => 0,
                    "with_left_thumbmark" => 0,
                    "with_right_thumbmark" => 0,
                    "with_left_approval" => 1,
                    "with_left_approval_signature" => 0,
                    "with_right_approval" => 1,
                    "with_right_approval_signature" => 0,
                    "with_qr_code" => 1,
                    "expiration_date" => [
                        "default" => "specific",
                        "specific" => "2025-12-31",
                        "months" => "1"
                    ]
                ]),
                "content" => json_encode([
                    "title" => "ENDORSEMENT",
                    "salutation" => null,
                    "body" => '<h5 class="ql-align-center">{{box_checked}} Business New           {{box_unchecked}} Business Renewal</h5><h3 class="ql-align-center"><strong>{{content_title}}</strong></h3><h4 class="ql-align-center">BRT-BPI-2021-{{input_control_number}}</h4><h4 class="ql-align-center"><br></h4><h5 class="ql-align-center"><strong><u>{{establishment_name}}</u></strong></h5><h6 class="ql-align-center">(Business Name or Trade Activity)</h6><h5 class="ql-align-center"><strong><u>{{establishment_address}}</u></strong></h5><h6 class="ql-align-center">(Address)</h6><h5 class="ql-align-center"><strong><u>{{establishment_owner_name}}</u></strong></h5><h6 class="ql-align-center">(Operator/Manager)</h6><h5 class="ql-align-center"><strong><u>{{establishment_owner_address}}</u></strong></h5><h6 class="ql-align-center">(Address)</h6><p><br></p><h5>applying for the corresponding BUSINESS PERMIT that has been found to be:</h5><h5><strong>{{box_unchecked}} COMPLIANT</strong> with the provisions of existing Barangay Ordinance, rules and regulations being enforced in this barangay;</h5><h5><strong>{{box_unchecked}}</strong> <strong>NON-COMPLIANT</strong> with the provisions of existing Barangay Ordinance, rules and regulations being enforced in this barangay;</h5><h5><br></h5><h5>In view of the foregoing, this barangay, thru the undersigned.</h5><h5><strong>{{box_unchecked}}</strong> Interposes <strong>NO OBJECTION</strong> for the issuance of the corresponding Mayor\'s Permit being applied for.</h5><h5><strong>{{box_unchecked}}</strong> Recommends for the <strong>NON-ISSUANCE</strong> of the corresponding Mayor\'s Permit being applied for.</h5><h5><br></h5>'
                ]),
                "inputs" => json_encode([
                    ["type" => "word", "label" => "CONTROL NUMBER", "key" => "input_control_number", "value" => null]
                ]),
                "tables" => null,
                "created_at" => "2021-11-23 13:00:23",
                "created_by" => 22,
                "updated_at" => "2025-03-04 09:36:09",
                "updated_by" => 22,
                "deleted_at" => null,
                "deleted_by" => null
            ],
            [
                "id" => 18,
                "code" => "DOC-0018",
                "constituent_type_id" => 3,
                "name" => "BUSINESS RENEWAL",
                "description" => "BUSINESS RENEWAL",
                "enabled" => 1,
                "view" => json_encode([
                    "header" => "default.header",
                    "sidebar" => "default.sidebar",
                    "content" => "default.content",
                    "footer" => "default.footer",
                    "sidebar_background_color" => null,
                    "index" => "default"
                ]),
                "options" => json_encode([
                    "with_barangay_id" => 0,
                    "with_control_no" => 1,
                    "with_res_cert_no" => 0,
                    "with_or_no" => 1,
                    "with_ctc_no" => 0,
                    "with_ctc_date" => 0,
                    "with_issuance_date" => 1,
                    "with_expiration_date" => 1,
                    "with_applicant_photo" => 0,
                    "with_applicant_signature" => 0,
                    "with_left_thumbmark" => 0,
                    "with_right_thumbmark" => 0,
                    "with_left_approval" => 1,
                    "with_left_approval_signature" => 0,
                    "with_right_approval" => 1,
                    "with_right_approval_signature" => 0,
                    "with_qr_code" => 1,
                    "expiration_date" => [
                        "default" => "specific",
                        "specific" => "2025-12-31",
                        "months" => "1"
                    ]
                ]),
                "content" => json_encode([
                    "title" => "ENDORSEMENT",
                    "salutation" => null,
                    "body" => '<h5 class="ql-align-center">{{box_unchecked}} Business New           {{box_checked}} Business Renewal</h5><h3 class="ql-align-center"><strong>{{content_title}}</strong></h3><h4 class="ql-align-center">BRT-BPI-2021-{{input_control_number}}</h4><h4 class="ql-align-center"><br></h4><h5 class="ql-align-center"><strong><u>{{establishment_name}}</u></strong></h5><h6 class="ql-align-center">(Business Name or Trade Activity)</h6><h5 class="ql-align-center"><strong><u>{{establishment_address}}</u></strong></h5><h6 class="ql-align-center">(Address)</h6><h5 class="ql-align-center"><strong><u>{{establishment_owner_name}}</u></strong></h5><h6 class="ql-align-center">(Operator/Manager)</h6><h5 class="ql-align-center"><strong><u>{{establishment_owner_address}}</u></strong></h5><h6 class="ql-align-center">(Address)</h6><p><br></p><h5>applying for the corresponding BUSINESS PERMIT that has been found to be:</h5><h5><strong>{{box_unchecked}} COMPLIANT</strong> with the provisions of existing Barangay Ordinance, rules and regulations being enforced in this barangay;</h5><h5><strong>{{box_unchecked}}</strong> <strong>NON-COMPLIANT</strong> with the provisions of existing Barangay Ordinance, rules and regulations being enforced in this barangay;</h5><h5><br></h5><h5>In view of the foregoing, this barangay, thru the undersigned.</h5><h5><strong>{{box_unchecked}}</strong> Interposes <strong>NO OBJECTION</strong> for the issuance of the corresponding Mayor\'s Permit being applied for.</h5><h5><strong>{{box_unchecked}}</strong> Recommends for the <strong>NON-ISSUANCE</strong> of the corresponding Mayor\'s Permit being applied for.</h5><h5><br></h5>'
                ]),
                "inputs" => json_encode([
                    ["type" => "word", "label" => "CONTROL NUMBER", "key" => "input_control_number", "value" => null]
                ]),
                "tables" => null,
                "created_at" => "2021-11-23 13:03:22",
                "created_by" => 22,
                "updated_at" => "2025-03-04 09:35:50",
                "updated_by" => 22,
                "deleted_at" => null,
                "deleted_by" => null
            ],
            [
                "id" => 19,
                "code" => "DOC-0019",
                "constituent_type_id" => 3,
                "name" => "BUSINESS CLOSURE",
                "description" => "BUSINESS CLOSURE",
                "enabled" => 1,
                "view" => json_encode([
                    "header" => "default.header",
                    "sidebar" => "default.sidebar",
                    "content" => "default.content",
                    "footer" => "default.footer",
                    "sidebar_background_color" => null,
                    "index" => "default"
                ]),
                "options" => json_encode([
                    "with_barangay_id" => 0,
                    "with_control_no" => 1,
                    "with_res_cert_no" => 0,
                    "with_or_no" => 1,
                    "with_ctc_no" => 0,
                    "with_ctc_date" => 0,
                    "with_issuance_date" => 1,
                    "with_expiration_date" => 1,
                    "with_applicant_photo" => 1,
                    "with_applicant_signature" => 1,
                    "with_left_thumbmark" => 0,
                    "with_right_thumbmark" => 0,
                    "with_left_approval" => 1,
                    "with_left_approval_signature" => 0,
                    "with_right_approval" => 1,
                    "with_right_approval_signature" => 0,
                    "with_qr_code" => 1,
                    "expiration_date" => [
                        "default" => "specific",
                        "specific" => "2025-12-31",
                        "months" => "1"
                    ]
                ]),
                "content" => json_encode([
                    "title" => "BARANGAY CLOSURE",
                    "salutation" => "TO WHOM MAY IT CONCERN:",
                    "body" => '<h2 class="ql-align-center"><strong>{{content_title}}</strong></h2><h3><strong>{{content_salutation}}</strong></h3><p><br></p><p>This is to certify that upon actual verification and inspection of this Office, it was found out that the business establishment registered as <strong>{{establishment_name}}</strong> located at <strong>{{establishment_address}}</strong> and under the management and proprietorship of <strong>{{establishment_owner_name}}</strong> has ceased its business operation last <strong>{{input_date_of_closure}}</strong>.</p><p><br></p><p>This certification is being issued upon the request of <strong>{{input_requestor_name}}</strong> for whatever legal intent this may serve.</p>'
                ]),
                "inputs" => json_encode([
                    ["type" => "word", "label" => "DATE OF CLOSURE", "key" => "input_date_of_closure", "value" => null],
                    ["type" => "word", "label" => "REQUESTOR NAME", "key" => "input_requestor_name", "value" => null]
                ]),
                "tables" => null,
                "created_at" => "2021-11-23 14:37:46",
                "created_by" => 22,
                "updated_at" => "2025-03-04 09:36:28",
                "updated_by" => 22,
                "deleted_at" => null,
                "deleted_by" => null
            ],
            [
                "id" => 20,
                "code" => "DOC-0020",
                "constituent_type_id" => 4,
                "name" => "LOT/BUILDING CLEARANCE",
                "description" => "LOT/BUILDING CLEARANCE",
                "enabled" => 1,
                "view" => json_encode([
                    "header" => "default.header",
                    "sidebar" => "default.sidebar",
                    "content" => "default.content",
                    "footer" => "default.footer",
                    "sidebar_background_color" => null,
                    "index" => "default"
                ]),
                "options" => json_encode([
                    "with_barangay_id" => 0,
                    "with_control_no" => 1,
                    "with_res_cert_no" => 0,
                    "with_or_no" => 1,
                    "with_ctc_no" => 0,
                    "with_ctc_date" => 0,
                    "with_issuance_date" => 1,
                    "with_expiration_date" => 1,
                    "with_applicant_photo" => 0,
                    "with_applicant_signature" => 0,
                    "with_left_thumbmark" => 0,
                    "with_right_thumbmark" => 0,
                    "with_left_approval" => 1,
                    "with_left_approval_signature" => 0,
                    "with_right_approval" => 1,
                    "with_right_approval_signature" => 0,
                    "with_qr_code" => 1,
                    "expiration_date" => ["default" => "months", "specific" => null, "months" => "1"]
                ]),
                "content" => json_encode([
                    "title" => "BARANGAY CLEARANCE",
                    "salutation" => null,
                    "body" => '<h2 class="ql-align-center"><strong>{{content_title}}</strong></h2><p class="ql-align-center"><br></p><p class="ql-align-justify">This is to certify that after the investigation conducted by the Chairman of Committee on Public Works and Engineering, the below named person has complied with the requirements of this office particularly on the provision of Presidential Decree 1098 (National Building Code). This further certifies that this office has no objection regarding the proposed construction over the property technically described as follows:&nbsp;</p><h4 class="ql-align-center"><strong>{{lot_building_owner_name}}</strong></h4><h6 class="ql-align-center">OWNER NAME</h6><p class="ql-align-center"><br></p><h4 class="ql-align-center"><strong>{{lot_building_address}}</strong></h4><h6 class="ql-align-center">ADDRESS</h6><p class="ql-align-center"><br></p><p class="ql-align-justify"><strong>BOUNDED:</strong></p><p class="ql-align-justify">NORTH: <strong>{{lot_building_north}}</strong>                       SOUTH: <strong>{{lot_building_south}}</strong></p><p class="ql-align-justify">EAST:    <strong>{{lot_building_east}}</strong>                         WEST:   <strong>{{lot_building_west}}</strong></p>'
                ]),
                "inputs" => null,
                "tables" => null,
                "created_at" => "2021-11-23 15:06:14",
                "created_by" => 22,
                "updated_at" => "2021-11-23 15:06:14",
                "updated_by" => null,
                "deleted_at" => null,
                "deleted_by" => null
            ],
            [
                "id" => 21,
                "code" => "DOC-0021",
                "constituent_type_id" => 2,
                "name" => "CLEARANCE WORKING",
                "description" => "CLEARANCE WORKING",
                "enabled" => 1,
                "view" => json_encode([
                    "index" => "default",
                    "header" => "default.header",
                    "sidebar" => "default.sidebar",
                    "content" => "default.content",
                    "footer" => "default.footer",
                    "sidebar_background_color" => null
                ]),
                "options" => json_encode([
                    "with_barangay_id" => 0,
                    "with_control_no" => 1,
                    "with_qr_code" => 1,
                    "with_res_cert_no" => 1,
                    "with_or_no" => 0,
                    "with_ctc_no" => 0,
                    "with_ctc_date" => 0,
                    "with_issuance_date" => 1,
                    "with_expiration_date" => 1,
                    "with_applicant_photo" => 1,
                    "with_applicant_signature" => 1,
                    "with_left_thumbmark" => 1,
                    "with_right_thumbmark" => 1,
                    "with_left_approval" => 1,
                    "with_left_approval_signature" => 0,
                    "with_left_approval_substitute" => 0,
                    "with_left_approval_substitute_signature" => 0,
                    "with_right_approval" => 1,
                    "with_right_approval_signature" => 0,
                    "with_right_approval_substitute" => 0,
                    "with_right_approval_substitute_signature" => 0,
                    "expiration_date" => ["default" => "months", "specific" => null, "months" => "1"]
                ]),
                "content" => json_encode([
                    "title" => "BARANGAY CLEARANCE",
                    "salutation" => "TO WHOM MAY IT CONCERN:",
                    "body" => '<h2 class="ql-align-center"><strong>{{content_title}}</strong></h2><p><strong>{{content_salutation}}</strong></p><p class="ql-align-justify"><strong>This is to certify that</strong> <strong>{{resident_full_name}}</strong> born on <strong>{{resident_date_of_birth}}</strong> and working at <strong>{{input_employer_name}}</strong> located at <strong>{{input_employer_location}} </strong>have never been convicted of any crime nor violated any Barangay Ordinance neither a member of any subversive organization as far as the record of this office is concerned to this date. </p><p class="ql-align-justify"><br></p><p class="ql-align-justify">This clearance is being issued upon the request of the above named person for <strong>WORKING PERMIT</strong> PURPOSE.</p>'
                ]),
                "inputs" => json_encode([
                    ["type" => "word", "label" => "EMPLOYER NAME", "key" => "input_employer_name", "value" => null],
                    ["type" => "word", "label" => "EMPLOYER LOCATION", "key" => "input_employer_location", "value" => null]
                ]),
                "tables" => null,
                "created_at" => "2022-01-03 08:29:05",
                "created_by" => 22,
                "updated_at" => "2022-01-03 08:29:05",
                "updated_by" => null,
                "deleted_at" => null,
                "deleted_by" => null
            ],
            [
                "id" => 22,
                "code" => "DOC-0022",
                "constituent_type_id" => 2,
                "name" => "SOLO PARENT",
                "description" => "SOLO PARENT",
                "enabled" => 1,
                "view" => json_encode([
                    "index" => "default",
                    "header" => "default.header",
                    "sidebar" => "default.sidebar",
                    "content" => "default.content",
                    "footer" => "default.footer",
                    "sidebar_background_color" => null
                ]),
                "options" => json_encode([
                    "with_barangay_id" => 0,
                    "with_control_no" => 1,
                    "with_qr_code" => 1,
                    "with_res_cert_no" => 1,
                    "with_or_no" => 0,
                    "with_ctc_no" => 0,
                    "with_ctc_date" => 0,
                    "with_issuance_date" => 1,
                    "with_expiration_date" => 1,
                    "with_applicant_photo" => 1,
                    "with_applicant_signature" => 1,
                    "with_left_thumbmark" => 1,
                    "with_right_thumbmark" => 1,
                    "with_left_approval" => 1,
                    "with_left_approval_signature" => 0,
                    "with_left_approval_substitute" => 0,
                    "with_left_approval_substitute_signature" => 0,
                    "with_right_approval" => 1,
                    "with_right_approval_signature" => 0,
                    "with_right_approval_substitute" => 0,
                    "with_right_approval_substitute_signature" => 0,
                    "expiration_date" => ["default" => "months", "specific" => null, "months" => "1"]
                ]),
                "content" => json_encode([
                    "title" => "BARANGAY CERTIFICATE",
                    "salutation" => "TO WHOM MAY IT CONCERN:",
                    "body" => '<h2 class="ql-align-center"><strong>{{content_title}}</strong></h2><h6 class="ql-align-center"><br></h6><p><strong>{{content_salutation}}</strong></p><p class="ql-align-justify"><strong>This is to certify</strong> that <strong>{{resident_full_name}} </strong>born on <strong>{{resident_date_of_birth}}</strong> at <strong>{{resident_place_of_birth}}</strong>, of legal age is a resident of this Barangay with postal address at  <strong>{{resident_address}}</strong>.</p><p><br></p><p class="ql-align-justify"><strong>{{resident_full_name}} </strong>is known to me to be the sole parental care and custody of <strong>{{input_child_name}}</strong>, <strong>{{input_child_gender}}</strong> born on <strong>{{input_child_dob}}</strong>. The above person is a <strong>SOLO PARENT</strong> since <strong>{{input_since}}</strong>.</p><p class="ql-align-justify"><br></p><p class="ql-align-justify">This certification is being issued upon the request of the above named person for <strong>{{input_purpose}}</strong>.</p>'
                ]),
                "inputs" => json_encode([
                    ["type" => "word", "label" => "CHILD NAME", "key" => "input_child_name", "value" => null],
                    ["type" => "word", "label" => "CHILD GENDER", "key" => "input_child_gender", "value" => null],
                    ["type" => "word", "label" => "CHILD DOB", "key" => "input_child_dob", "value" => null],
                    ["type" => "word", "label" => "SINCE", "key" => "input_since", "value" => null],
                    ["type" => "word", "label" => "PURPOSE", "key" => "input_purpose", "value" => null]
                ]),
                "tables" => null,
                "created_at" => "2022-01-03 11:30:29",
                "created_by" => 22,
                "updated_at" => "2022-01-03 11:30:29",
                "updated_by" => null,
                "deleted_at" => null,
                "deleted_by" => null
            ],
            [
                "id" => 23,
                "code" => "DOC-0023",
                "constituent_type_id" => 2,
                "name" => "FIRST TIME JOB SEEKER",
                "description" => "FIRST TIME JOB SEEKER",
                "enabled" => 1,
                "view" => json_encode([
                    "index" => "default",
                    "header" => "default.header",
                    "sidebar" => "default.sidebar",
                    "content" => "default.content",
                    "footer" => "default.footer",
                    "sidebar_background_color" => null
                ]),
                "options" => json_encode([
                    "with_barangay_id" => 0,
                    "with_control_no" => 1,
                    "with_qr_code" => 1,
                    "with_res_cert_no" => 1,
                    "with_or_no" => 0,
                    "with_ctc_no" => 0,
                    "with_ctc_date" => 0,
                    "with_issuance_date" => 1,
                    "with_expiration_date" => 1,
                    "with_applicant_photo" => 1,
                    "with_applicant_signature" => 1,
                    "with_left_thumbmark" => 1,
                    "with_right_thumbmark" => 1,
                    "with_left_approval" => 1,
                    "with_left_approval_signature" => 0,
                    "with_left_approval_substitute" => 0,
                    "with_left_approval_substitute_signature" => 0,
                    "with_right_approval" => 1,
                    "with_right_approval_signature" => 0,
                    "with_right_approval_substitute" => 0,
                    "with_right_approval_substitute_signature" => 0,
                    "expiration_date" => ["default" => "months", "specific" => null, "months" => "1"]
                ]),
                "content" => json_encode([
                    "title" => "BARANGAY CERTIFICATION",
                    "salutation" => "TO WHOM MAY IT CONCERN:",
                    "body" => '<h2 class="ql-align-center"><strong>{{content_title}}</strong></h2><h6 class="ql-align-center"><br></h6><p class="ql-align-justify"><strong>{{content_salutation}}</strong></p><p class="ql-align-justify"><strong>This is to certify</strong> that <strong>{{resident_full_name}}</strong>, <strong>{{resident_age}}</strong> years old and residing at <strong>{{resident_address}}</strong> is a bonafide resident and law abiding citizen of this community. </p><p class="ql-align-justify">It is further certified that <strong>{{resident_full_name}}</strong> is a qualified to avail the <strong>RA 11261</strong> or the <strong>First Time Jobseekers Assistance Act of 2019.</strong></p><p class="ql-align-justify">This certification is being issued upon the request of the above said person for <strong>{{input_purpose}}.</strong></p>'
                ]),
                "inputs" => json_encode([
                    ["type" => "word", "label" => "PURPOSE", "key" => "input_purpose", "value" => null]
                ]),
                "tables" => null,
                "created_at" => "2022-01-03 11:46:53",
                "created_by" => 22,
                "updated_at" => "2022-01-03 11:46:53",
                "updated_by" => null,
                "deleted_at" => null,
                "deleted_by" => null
            ],
            [
                "id" => 24,
                "code" => "DOC-0024",
                "constituent_type_id" => 2,
                "name" => "CUTTING PERMIT",
                "description" => "Clearance Certification for Cutting Trees",
                "enabled" => 1,
                "view" => json_encode([
                    "index" => "default",
                    "header" => "default.header",
                    "sidebar" => "default.sidebar",
                    "content" => "default.content",
                    "footer" => "default.footer",
                    "sidebar_background_color" => null
                ]),
                "options" => json_encode([
                    "with_barangay_id" => 1,
                    "with_control_no" => 1,
                    "with_qr_code" => 1,
                    "with_res_cert_no" => 1,
                    "with_or_no" => 0,
                    "with_or_amount" => 0,
                    "with_ctc_no" => 0,
                    "with_ctc_date" => 0,
                    "with_ctc_place" => 0,
                    "with_issuance_date" => 1,
                    "with_expiration_date" => 1,
                    "with_applicant_photo" => 0,
                    "with_applicant_signature" => 0,
                    "with_left_thumbmark" => 0,
                    "with_right_thumbmark" => 0,
                    "with_left_approval" => 0,
                    "with_left_approval_signature" => 0,
                    "with_left_approval_substitute" => 0,
                    "with_left_approval_substitute_signature" => 0,
                    "with_right_approval" => 1,
                    "with_right_approval_signature" => 0,
                    "with_right_approval_substitute" => 0,
                    "with_right_approval_substitute_signature" => 0,
                    "expiration_date" => ["default" => "months", "specific" => null, "months" => "1"]
                ]),
                "content" => json_encode([
                    "title" => "CERTIFICATION",
                    "salutation" => "TO WHOM IT MAY CONCERN:",
                    "body" => '<h2 class="ql-align-center"><strong>{{content_title}}</strong></h2><p class="ql-align-center"><br></p><p><strong>{{content_salutation}}</strong></p><p>This is to certify that<strong> {{input_company_name}}, </strong>with office located at <strong>{{input_company_address}} </strong>and represented by its <strong>{{input_representative_position}}{{resident_full_name}}, </strong>of legal age, Filipino Citizen, {{resident_civil_status}} with resident and postal address {{resident_address}}.</p><p>It is further certified that {{input_company_name}} is the owner of the {{input_number_and_name_of_the_trees}} under Tax Declaration No. {{input_tax_declaration}} located at {{input_land_location}}.</p><p>In view of the foregoing the Barangay has <strong>NO OBJECTION </strong>for the cutting of the said {{input_number_and_name_of_the_trees}}.</p><p>This <strong>CERTIFICATION</strong> is being issued upon the request of {{input_company_name}}, thru their{{input_representative_position}},{{resident_full_name}} intended for securing a <strong>Cutting Permit</strong> to proper Authority.</p>'
                ]),
                "inputs" => json_encode([
                    ["type" => "word", "label" => "COMPANY NAME", "key" => "input_company_name", "value" => null],
                    ["type" => "word", "label" => "COMPANY ADDRESS", "key" => "input_company_address", "value" => null],
                    ["type" => "word", "label" => "REPRESENTATIVE POSITION", "key" => "input_representative_position", "value" => null],
                    ["type" => "word", "label" => "NUMBER AND NAME OF THE TREES", "key" => "input_number_and_name_of_the_trees", "value" => null],
                    ["type" => "word", "label" => "TAX DECLARATION", "key" => "input_tax_declaration", "value" => null],
                    ["type" => "word", "label" => "LAND LOCATION", "key" => "input_land_location", "value" => null]
                ]),
                "tables" => null,
                "created_at" => "2024-11-11 12:27:48",
                "created_by" => 22,
                "updated_at" => "2024-11-11 12:28:41",
                "updated_by" => 22,
                "deleted_at" => null,
                "deleted_by" => null
            ]
        ]);

    }
}
