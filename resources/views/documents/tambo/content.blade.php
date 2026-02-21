<!-------- /resources/views/documents/tambo/content.blade.php ---------->

<div class="ap-content-content" style="font-family: 'Times New Roman', Times, serif; color: #000;">
    <!-- <div class="ap-content-watermark">
        @if($barangay->barangay_logo)
            <img src="{{ getDOAssetBase64($barangay->barangay_logo) }}">
        @else
            @php $appIconPath = 'file:///' . str_replace('\\', '/', public_path('assets/app_icon.png')); @endphp
            <img src="{{ $appIconPath }}">
        @endif
    </div> -->

    {{-- <p class="ap-content-title">
        @if(data_get($content, 'title'))
            {{mb_strtoupper(data_get($content, 'title'))}}
        @endif
    </p>

    <p class="ap-content-salutation">
        @if(data_get($content, 'salutation'))
            {{data_get($content, 'salutation')}}
        @endif
    </p> --}}

    <div class="ap-content-body">
        @php

            $modifiedContentBody = str_replace(
                '{{content_title}}',
                data_get($content, 'title'),
                data_get($content, 'body')
            );

            $modifiedContentBody = str_replace(
                '{{content_salutation}}',
                data_get($content, 'salutation'),
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{box_checked}}',
                '<span class="bx bx-checkbox-checked" style="font-size: 20px; line-height: 38px; vertical-align: middle;"></span>',
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{box_unchecked}}',
                '<span class="bx bx-checkbox" style="font-size: 20px; line-height: 38px; vertical-align: middle;"></span>',
                $modifiedContentBody
            );

            if($template->constituent_type_id == 2):

                $modifiedContentBody = str_replace(
                    '{{resident_full_name}}',
                    $constituent ? $constituent->fullName() : 'N/A',
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{resident_age}}',
                    $constituent ? (new \Carbon\Carbon($constituent->date_of_birth))->age : 'N/A',
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{resident_date_of_birth}}',
                    $constituent ? mb_strtoupper((new \Carbon\Carbon($constituent->date_of_birth))->format('F d, Y')) : 'N/A',
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{resident_place_of_birth}}',
                    $constituent ? mb_strtoupper($constituent->information->place_of_birth ?? 'N/A', 'UTF-8') : 'N/A',
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{resident_address}}',
                    $constituent ? mb_strtoupper($constituent->address ?? 'N/A', 'UTF-8') : 'N/A',
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{resident_gender}}',
                    $constituent ? mb_strtoupper($constituent->gender == 1 ? 'MALE':'FEMALE', 'UTF-8') : 'N/A',
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{resident_civil_status}}',
                    ($constituent && $constituent->information && $constituent->information->civil_status)
                        ? mb_strtoupper($constituent->information->civilStatuses[$constituent->information->civil_status], 'UTF-8')
                        : 'N/A',
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{resident_gender_pronoun_title_case}}',
                    $constituent ? ($constituent->gender == 1 ? 'He':'She') : 'He/She',
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{resident_gender_pronoun_lower_case}}',
                    $constituent ? ($constituent->gender == 1 ? 'he':'she') : 'he/she',
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{resident_gender_possessive_title_case}}',
                    $constituent ? ($constituent->gender == 1 ? 'His':'Her') : 'His/Her',
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{resident_gender_possessive_lower_case}}',
                    $constituent ? ($constituent->gender == 1 ? 'his':'her') : 'his/her',
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{resident_gender_possessive_pronoun_title_case}}',
                    $constituent ? ($constituent->gender == 1 ? 'Him':'Her') : 'Him/Her',
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{resident_gender_possessive_pronoun_lower_case}}',
                    $constituent ? ($constituent->gender == 1 ? 'him':'her') : 'him/her',
                    $modifiedContentBody
                );

            elseif($template->constituent_type_id == 3):

                $modifiedContentBody = str_replace(
                    '{{establishment_name}}',
                    $constituent ? mb_strtoupper($constituent->name ?? 'N/A', 'UTF-8') : 'N/A',
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{establishment_type}}',
                    $constituent ? mb_strtoupper($constituent->type ?? 'N/A', 'UTF-8') : 'N/A',
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{establishment_address}}',
                    $constituent ? mb_strtoupper($constituent->address ?? 'N/A', 'UTF-8') : 'N/A',
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{establishment_owner_name}}',
                    $constituent ? mb_strtoupper($constituent->owner_name ?? 'N/A', 'UTF-8') : 'N/A',
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{establishment_owner_contact_no}}',
                    $constituent ? mb_strtoupper($constituent->owner_contact_no ?? 'N/A', 'UTF-8') : 'N/A',
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{establishment_owner_address}}',
                    $constituent ? mb_strtoupper($constituent->owner_address ?? 'N/A', 'UTF-8') : 'N/A',
                    $modifiedContentBody
                );

            elseif($template->constituent_type_id == 4):

                $modifiedContentBody = str_replace(
                    '{{lot_building_address}}',
                    $constituent ? mb_strtoupper($constituent->address ?? 'N/A', 'UTF-8') : 'N/A',
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{lot_building_north}}',
                    $constituent ? mb_strtoupper($constituent->landmark_north ?? 'N/A', 'UTF-8') : 'N/A',
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{lot_building_south}}',
                    $constituent ? mb_strtoupper($constituent->landmark_south ?? 'N/A', 'UTF-8') : 'N/A',
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{lot_building_east}}',
                    $constituent ? mb_strtoupper($constituent->landmark_east ?? 'N/A', 'UTF-8') : 'N/A',
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{lot_building_west}}',
                    $constituent ? mb_strtoupper($constituent->landmark_west ?? 'N/A', 'UTF-8') : 'N/A',
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{lot_building_size}}',
                    $constituent ? mb_strtoupper($constituent->size ?? 'N/A', 'UTF-8') : 'N/A',
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{lot_building_owner_name}}',
                    $constituent ? mb_strtoupper($constituent->owner_name ?? 'N/A', 'UTF-8') : 'N/A',
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{lot_building_owner_contact_no}}',
                    $constituent ? mb_strtoupper($constituent->owner_contact_no ?? 'N/A', 'UTF-8') : 'N/A',
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{lot_building_owner_address}}',
                    $constituent ? mb_strtoupper($constituent->owner_address ?? 'N/A', 'UTF-8') : 'N/A',
                    $modifiedContentBody
                );

            endif;

            if(count($inputs)):
                foreach($inputs as $input):

                $modifiedContentBody = str_replace(
                    formatPlaceholder($input['key']),
                    $input['value'],
                    $modifiedContentBody
                );

                endforeach;
                
            endif;

            if(count($tables)):

                foreach($tables as $table):

                    $modifiedContentBody = str_replace(
                        '{{' . $table["key"] . '}}',
                        formDocumentTable($table),
                        $modifiedContentBody
                    );

                endforeach;

            endif;

        @endphp
        
        @if($template->constituent_type_id == 2)
        <div style="margin-top: 0x; padding: 0 40px;">
            <!-- Header Section: No. and Date (Top Right) -->
            <div style="margin-bottom: 25px;">
                <table width="100%" style="border-collapse: collapse;">
                    <tr>
                        <td width="55%"></td>
                        <td width="45%" style="font-size: 16px; font-family: 'Noto Serif', serif, cursive;">
                            <div style="margin-bottom: 10px;">
                                <span style="font-weight: bold;">No:</span>
                                <span style="border-bottom: 1.5px solid #000; display: inline-block; width: 72%; margin-left: 8px; line-height: 1.2;">
                                    @if(data_get($options, 'with_control_no'))
                                        <span style="display: inline-block; padding-left: 4px;">
                                            {{$document->code}}
                                        </span>
                                    @endif
                                </span>
                            </div>
                            <div>
                                <span style="font-weight: bold;">Date:</span>
                                <span style="border-bottom: 1.5px solid #000; display: inline-block; width: 68%; margin-left: 8px; line-height: 1.2;">
                                    @if(data_get($options, 'with_issuance_date'))
                                        @if(data_get($content, 'issuance_date'))
                                            <span style="display: inline-block; padding-left: 4px;">
                                                {{mb_strtoupper((new \Carbon\Carbon(data_get($content, 'issuance_date')))->format('F d, Y'))}}
                                            </span>
                                        @endif
                                    @endif
                                </span>
                            </div>
                        </td>
                    </tr>
                </table>
            </div>

            <!-- Title: {{ mb_strtoupper($template->name, 'UTF-8') }} -->
            <div style="text-align: center; margin-bottom: 35px; margin-top: 40px;">
                <h1 style="font-size: 32px; font-weight: bold; margin: 0; letter-spacing: 14px; padding: 0; font-family: 'Archivo Black', sans-serif;
                           font-weight: 400; font-style: normal; text-decoration: underline;    ">{{ mb_strtoupper($template->name, 'UTF-8') }}</h1>
            </div>

            <!-- TO WHOM IT MAY CONCERN -->
            <div style="margin-bottom: 18px;  margin-top: 40px; margin-left: -50px; font-size: 22px; font-family: 'Noto Serif', serif, cursive;">
                <p style="margin: 0; font-style: italic; text-align: left; line-height: 1.5;">To whom it may concern:</p>
            </div>

            <!-- Certification Text -->
            <div style="margin-bottom: 30px; font-size: 14px; line-height: 1.8; text-align: justify; font-family: 'Noto Serif', serif, cursive; text-indent: 40px; ">
                <p style="margin: 0;">This is to certify that the person whose name, signature and thumbmarks appear below has requested a {{ strtolower($template->name) }} from this barangay and the results is/are stated below.</p>
            </div>

            <!-- Form Fields -->
            <table width="100%" style="border-collapse: collapse; font-size: 16px; font-family: 'Noto Serif', serif, cursive; margin-top: 25px;">
                <!-- Row 1: NAME, ALIAS/ES, BIRTHPLACE -->
                <tr>
                    <td width="38%" style="padding-right: 15px; padding-bottom: 16px;">
                        <span style="font-weight: bold;">NAME:</span>
                        <span style="border-bottom: 1.5px solid #000; display: inline-block; width: 66%; margin-left: 5px; padding-bottom: 2px;">{{ $constituent ? $constituent->fullName() : 'N/A' }}</span>
                    </td>
                    <td width="28%" style="padding-right: 15px; padding-bottom: 16px;">
                        <span style="font-weight: bold;">ALIAS/ES:</span>
                        <span style="border-bottom: 1.5px solid #000; display: inline-block; width: 48%; margin-left: 5px; padding-bottom: 2px;"></span>
                    </td>
                    <td width="34%" style="padding-bottom: 16px;">
                        <span style="font-weight: bold;">BIRTHPLACE:</span>
                        <span style="border-bottom: 1.5px solid #000; display: inline-block; width: 45%; margin-left: 5px; padding-bottom: 2px;">{{ mb_strtoupper($constituent->information->place_of_birth ?? 'N/A', 'UTF-8') }}</span>
                    </td>
                </tr>

                <!-- Row 2: BIRTHDATE, AGE -->
                <tr>
                    <td style="padding-right: 15px; padding-bottom: 16px;">
                        <span style="font-weight: bold;">BIRTHDATE:</span>
                        <span style="border-bottom: 1.5px solid #000; display: inline-block; width: 54%; margin-left: 5px; padding-bottom: 2px;">{{ $constituent ? (new \Carbon\Carbon($constituent->date_of_birth))->format('F d, Y') : 'N/A' }}</span>
                    </td>
                    <td colspan="2" style="padding-bottom: 16px;">
                        <span style="font-weight: bold;">AGE:</span>
                        <span style="border-bottom: 1.5px solid #000; display: inline-block; width: 60px; margin-left: 5px; padding-bottom: 2px; text-align: center;">{{ $constituent ? (new \Carbon\Carbon($constituent->date_of_birth))->age : 'N/A' }}</span>
                    </td>
                </tr>

                <!-- Row 3: CIVIL STATUS, GENDER, CITIZENSHIP -->
                <tr>
                    <td style="padding-right: 15px; padding-bottom: 16px;">
                        <span style="font-weight: bold;">CIVIL STATUS:</span>
                        <span style="border-bottom: 1.5px solid #000; display: inline-block; width: 44%; margin-left: 5px; padding-bottom: 2px;">{{ ($constituent && $constituent->information && $constituent->information->civil_status) ? mb_strtoupper($constituent->information->civilStatuses[$constituent->information->civil_status], 'UTF-8') : 'N/A' }}</span>
                    </td>
                    <td style="padding-right: 15px; padding-bottom: 16px;">
                        <span style="font-weight: bold;">GENDER:</span>
                        <span style="border-bottom: 1.5px solid #000; display: inline-block; width: 55px; margin-left: 5px; padding-bottom: 2px; text-align: center;">{{ mb_strtoupper(($constituent ? ($constituent->gender == 1 ? 'M' : 'F') : 'N/A'), 'UTF-8') }}</span>
                    </td>
                    <td style="padding-bottom: 16px;">
                        <span style="font-weight: bold;">CITIZENSHIP:</span>
                        <span style="border-bottom: 1.5px solid #000; display: inline-block; width: 45%; margin-left: 5px; padding-bottom: 2px;"></span>
                    </td>
                </tr>

                <!-- Row 4: ADDRESS -->
                <tr>
                    <td colspan="3" style="padding-bottom: 16px;">
                        <span style="font-weight: bold;">ADDRESS:</span>
                        <span style="border-bottom: 1.5px solid #000; display: inline-block; width: 87%; margin-left: 5px; padding-bottom: 2px;">{{ mb_strtoupper($constituent->address ?? 'N/A', 'UTF-8') }}</span>
                    </td>
                </tr>

                @php
                    $purposeValue = '';
                    $remarksValue = '';
                    if (isset($inputs) && count($inputs)) {
                        foreach ($inputs as $input) {
                            $inputKey = isset($input['key']) ? $input['key'] : null;
                            $inputLabel = isset($input['label']) ? strtolower(trim($input['label'])) : null;
                            if (!$purposeValue && (in_array($inputKey, ['input_purpose', 'purpose'], true) || $inputLabel === 'purpose')) {
                                $purposeValue = $input['value'] ?? '';
                            }
                            if (!$remarksValue && (in_array($inputKey, ['input_remarks', 'remarks'], true) || $inputLabel === 'remarks')) {
                                $remarksValue = $input['value'] ?? '';
                            }
                        }
                    }
                @endphp

                <!-- Row 5: REMARKS -->
                <tr>
                    <td colspan="3" style="padding-bottom: 50px;">
                        <span style="font-weight: bold;">REMARKS:</span>
                        <span style="border-bottom: 1.5px solid #000; display: inline-block; width: 87%; margin-left: 5px; padding-bottom: 2px;">{{ mb_strtoupper($remarksValue, 'UTF-8') }}</span>
                    </td>
                </tr>
            </table>
        </div>
        @endif
    </div>

    <div class="ap-content-details-photo" style="margin-top: 20px; padding: 0 40px;">
        <table width="100%" style="border-collapse: collapse; font-family: 'Noto Serif', serif, cursive;">
            <tr>
                <!-- Applicant Photo and Signature (Left) -->
                <td width="22%" style="text-align: center; vertical-align: top; padding-right: 20px;">
                    @if(data_get($options, 'with_applicant_photo'))

                    <div class="ap-content-photo" style="margin-bottom: 15px;">
                        @if($document->constituent_type_id == 2)
                            @if($constituent->photo)
                                <img src="{{ getDOAssetBase64($constituent->photo)}}" style="width: 120px; height: 120px; border: 2px solid #333; object-fit: cover; display: block; margin: 0 auto;">
                            @else 
                            <div 
                                style="
                                    width: 120px;
                                    height: 120px;
                                    background-color: #f5f5f5;
                                    color: #999;
                                    font-size: 16px;
                                    font-weight: normal;
                                    border: 2px solid #333;
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    text-align: center;
                                    font-family: 'Times New Roman', Times, serif;
                                "
                            >
                                NO PHOTO
                            </div>
                            @endif
                        @elseif($document->constituent_type_id == 3)
                            @if($constituent->owner_photo)
                                <img src="{{ getDOAssetBase64($constituent->owner_photo)}}" style="width: 120px; height: 120px; border: 2px solid #333; object-fit: cover; display: block; margin: 0 auto;">
                            @else
                                 <div 
                                    style="
                                        width: 120px;
                                        height: 120px;
                                        background-color: #f5f5f5;
                                        color: #999;
                                        font-size: 16px;
                                        font-weight: normal;
                                        border: 2px solid #333;
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                        text-align: center;
                                        font-family: 'Noto Serif', serif, cursive;
                                    "
                                >
                                    NO PHOTO
                                </div>
                            @endif
                        @elseif($document->constituent_type_id == 4)
                            @if($constituent->owner_photo)
                                <img src="{{ getDOAssetBase64($constituent->owner_photo)}}" style="width: 120px; height: 120px; border: 2px solid #333; object-fit: cover; display: block; margin: 0 auto;">
                            @else 
                                 <div 
                                    style="
                                        width: 120px;
                                        height: 120px;
                                        background-color: #f5f5f5;
                                        color: #999;
                                        font-size: 16px;
                                        font-weight: normal;
                                        border: 2px solid #333;
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                        text-align: center;
                                        font-family: 'Noto Serif', serif, cursive;
                                    "
                                >
                                    NO PHOTO
                                </div>
                            @endif
                        @endif
                    </div>

                    @endif
                    
                    @if(data_get($options, 'with_applicant_signature'))

                   <div class="ap-content-applicant-signature" style="text-align: center; margin-top: 45px;">
                    <div style=" width: 150px; border-top: 0px solid #000; margin: 0 auto 4px auto; "></div>
                    <small style="font-size: 16px; font-family: 'Noto Serif', serif, cursive;  font-weight: bold;  display: block;">
                                Signature
                        </small>
                    </div>
                    @endif
                </td>

                <!-- Thumbmarks Section (Middle) -->
                <td width="60%" style="vertical-align: top; padding-right: 20px;">
                    <table width="100%" style="border: 2px solid #000; border-collapse: collapse;">
                        <tr style="border-bottom: 2px solid #000;">
                            <td width="50%" style="text-align: center; padding: 65px 15px; border-right: 2px solid #000;">
                                @if($constituent && $constituent->left_thumbmark)
                                    <img src="{{ getDOAssetBase64($constituent->left_thumbmark)}}" style="width: 70px; height: 70px;">
                                @endif
                            </td>
                            <td width="50%" style="text-align: center; padding: 65px 15px;">
                                @if($constituent && $constituent->right_thumbmark)
                                    <img src="{{ getDOAssetBase64($constituent->right_thumbmark) }}" style="width: 70px; height: 70px;">
                                @endif
                            </td>
                        </tr>
                        <tr style="border-bottom: 2px solid #000;">
                            <td style="text-align: center; padding: 10px; font-size: 16px; font-weight: bold; border-right: 2px solid #000; font-family: 'Noto Serif', serif, cursive;">Left</td>
                            <td style="text-align: center; padding: 10px; font-size: 16px; font-weight: bold; font-family: 'Noto Serif', serif, cursive;">Right</td>
                        </tr>
                        <tr>
                            <td colspan="2" style="text-align: center; padding: 10px; font-size: 16px; font-weight: bold; font-family: 'Noto Serif', serif, cursive;">THUMBMARKS</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>

    <!-- Purpose Section (Full Width) -->
    @php
        $showPurpose = true;
        if (data_get($options, 'with_purpose_input')) {
            $showPurpose = (bool) data_get($options, 'with_purpose_input');
        }
    @endphp

    @if($showPurpose)
    <div class="ap-content-purpose" style="margin-top: 3%; padding: 0 40px;">
        <div style="font-size: 16px; font-family: 'Noto Serif', serif, cursive; line-height: 1.6;">
            <p style="margin: 0 0 12px 0; font-weight: bold; letter-spacing: 0.5px;">THIS {{ mb_strtoupper($template->name, 'UTF-8') }} IS HEREBY ISSUED FOR PURPOSES OF:</p>
            <div style="border-bottom: 2px solid #000; height: 25px;">{{ mb_strtoupper($purposeValue, 'UTF-8') }}</div>
            <div class="note" style="font-size: 16px; font-family: 'Noto Serif', serif, cursive; font-style: italic; margin-top: 12px;"> 
                <p>Note: This {{ strtolower($template->name) }} is good</p>
            </div>
        </div>
    </div>
    @endif

    @php
        $orAmountValue = null;
        if (data_get($content, 'or_amount')) {
            $orAmountValue = data_get($content, 'or_amount');
        } elseif (data_get($content, 'orAmount')) {
            $orAmountValue = data_get($content, 'orAmount');
        } elseif (data_get($content, 'or_amt')) {
            $orAmountValue = data_get($content, 'or_amt');
        } elseif (data_get($content, 'amount_no')) {
            $orAmountValue = data_get($content, 'amount_no');
        } elseif (data_get($content, 'amountNo')) {
            $orAmountValue = data_get($content, 'amountNo');
        }
        if ($orAmountValue === null || $orAmountValue === '') {
            if (isset($inputs) && count($inputs)) {
                foreach ($inputs as $input) {
                    $inputKey = isset($input['key']) ? $input['key'] : null;
                    $inputLabel = isset($input['label']) ? $input['label'] : null;
                    $normalizedLabel = $inputLabel ? strtolower(trim($inputLabel)) : null;
                    if (in_array($inputKey, ['or_amount', 'orAmount', 'or_amt', 'amount_no', 'amountNo'], true)
                        || in_array($normalizedLabel, ['or amount', 'or amount:', 'or amt', 'or amt.', 'o.r. amount', 'o.r amount', 'amount number', 'amount no', 'amount no.'], true)) {
                        $orAmountValue = isset($input['value']) ? $input['value'] : null;
                        break;
                    }
                }
            }
        }
    @endphp

    <div style="padding: 0 40px; margin-top: 10px;">
        <table width="100%" style="border-collapse: collapse; font-family: 'Noto Serif', serif, cursive;">
            <tr>
                <td width="45%" style="vertical-align: top; padding-right: 20px;">
                    <div class="ap-sidebar-document">
                        <div class="ap-mtop-15">
                            <table class="ap-document-table" width="100%">
                                @if(data_get($options, 'with_expiration_date'))
                                    <tr>
                                        <td width="40%">
                                            <small class="ap-label" style="font-size: 16px;">
                                                VALID UNTIL:
                                            </small>
                                        </td>
                                        <td width="60%">
                                            <div class="ap-text" style="font-size: 16px;">
                                                @if(data_get($content, 'expiration_date'))
                                                    <small style="font-size: 16px;">
                                                        {{mb_strtoupper((new \Carbon\Carbon(data_get($content, 'expiration_date')))->format('F d, Y'))}}
                                                    </small>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endif
                            </table>
                        </div>

                        @if(data_get($options, 'with_qr_code'))
                            <div class="ap-seal" style="text-align: center; margin-top: 10px;">
                                <small style="font-size: 16px;">
                                    SCAN TO VERIFY
                                </small>
                            </div>

                            <div class="ap-mtop-15">
                                <img src="data:image/png;base64,{{ $qrBase64 }}" width="100" height="100"
                                    style="display: block; margin-left: auto; margin-right: auto;">
                            </div>
                        @endif
                    </div>
                </td>
                <td width="55%" style="vertical-align: top; padding-left: 20px;">
                    <table class="ap-content-table" width="100%">
                        @if(data_get($options, 'with_or_no'))
                        <tr>
                            <td width="45%" style="padding-bottom: 8px;">
                                <small class="ap-label" style="font-size: 16px; font-weight: bold;">
                                    O.R. NO:
                                </small>
                            </td>
                            <td width="55%" style="padding-bottom: 8px;">
                                <div class="ap-text">
                                    @if(data_get($content, 'or_no'))
                                        <small style="font-size: 16px;">
                                            {{data_get($content, 'or_no')}}
                                        </small>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endif

                        @if(
                            (data_get($options, 'with_or_amount'))
                            || ($orAmountValue !== null && $orAmountValue !== '')
                        )
                        <tr>
                            <td width="45%" style="padding-bottom: 8px;">
                                <small class="ap-label" style="font-size: 16px; font-weight: bold;">
                                    AMOUNT NO:
                                </small>
                            </td>
                            <td width="55%" style="padding-bottom: 8px;">
                                <div class="ap-text">
                                    @if($orAmountValue !== null && $orAmountValue !== '')
                                        <small style="font-size: 16px;">
                                            P {{
                                                is_numeric($orAmountValue)
                                                    ? number_format($orAmountValue, 2)
                                                    : $orAmountValue
                                            }}
                                        </small>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endif

                        @if($document->constituent_type_id == 2)
                            @if(data_get($options, 'with_res_cert_no'))
                            <tr>
                                <td width="45%" style="padding-bottom: 8px;">
                                    <small class="ap-label" style="font-size: 16px; font-weight: bold;">
                                        RESIDENT NO:
                                    </small>
                                </td>
                                <td width="55%" style="padding-bottom: 8px;">
                                    <div class="ap-text">
                                        @if(data_get($content, 'res_cert_no'))
                                            <small style="font-size: 16px;">
                                                {{data_get($content, 'res_cert_no')}}
                                            </small>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endif
                        @endif

                    </table>
                </td>
            </tr>
        </table>
    </div>
    

    <div class="ap-content-details-signature" style="margin-top: 3%; padding: 0 40px;">
        <div class="ap-content-document" style="margin-bottom: 25px;">
            <table width="100%" style="font-family: 'Noto Serif', serif, cursive;">
                <tr>
                    <td width="50%"></td>
                    <td width="50%">
                        <table class="ap-content-table" width="100%">
                            @if(data_get($options, 'with_barangay_id'))
                            <tr>
                                <td width="45%" style="padding-bottom: 8px;">
                                    <small class="ap-label" style="font-size: 16px; font-weight: bold;">
                                        BARANGAY ID:
                                    </small>
                                </td>
                                <td width="55%" style="padding-bottom: 8px;">
                                    <div class="ap-text">
                                        @if(data_get($content, 'barangay_id'))
                                            <small style="font-size: 16px;">
                                                {{data_get($content, 'barangay_id')}}
                                            </small>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endif
                
                            @if(data_get($options, 'with_ctc_no'))
                                <tr>
                                    <td width="45%" style="padding-bottom: 8px;">
                                        <small class="ap-label" style="font-size: 16px; font-weight: bold;">
                                            CTC NO:
                                        </small>
                                    </td>
                                    <td width="55%" style="padding-bottom: 8px;">
                                        <div class="ap-text">
                                            @if(data_get($content, 'ctc_no'))
                                                <small style="font-size: 16px;">
                                                    {{data_get($content, 'ctc_no')}}
                                                </small>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endif

                                @if(data_get($options, 'with_ctc_date'))
                                <tr>
                                    <td width="45%" style="padding-bottom: 8px;">
                                        <small class="ap-label" style="font-size: 16px; font-weight: bold;">
                                            CTC DATE:
                                        </small>
                                    </td>
                                    <td width="55%" style="padding-bottom: 8px;">
                                        <div class="ap-text">
                                            @if(data_get($content, 'ctc_date'))
                                                <small style="font-size: 16px;">
                                                    {{mb_strtoupper((new \Carbon\Carbon(data_get($content, 'ctc_date')))->format('F d, Y') )}}
                                                </small>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endif
                        </table>
                    </td>
                </tr>
            </table>
        </div>

        <table width="100%" style="font-family: 'Noto Serif', serif, cursive; margin-top: 0;">
            <tr>
                <td width="50%" style="padding-right: 20px; vertical-align: top;">
                    @if(data_get($options, 'with_left_approval'))
                    <div style="text-align: center;">
                        <small style="display: block; font-size: 16px; margin-bottom: 20px; font-weight: normal;">
                            {{data_get($approvals, 'left_approval.label')}}
                        </small>
                        
                        @if(data_get($options, 'with_left_approval_signature') && $document->left_signature)
                        <div class="ap-content-approval-with-signature">
                         
                                @if($document->left_signature)
                                    <div style="height: 70px; margin-bottom: 12px;">
                                        <img src="{{ getDOAssetBase64($document->left_signature, "blank")}}" style="max-height: 70px; max-width: 100px;">
                                    </div>
                                @else 
                                    <div 
                                    style="
                                        width: 100px;
                                        height: 70px;
                                        background-color: #fcfcfc;
                                        color: #ddd;
                                        font-size: 16px;
                                        display: inline-block;
                                        margin-bottom: 12px;
                                    "
                                >
                                </div>
                                @endif
                            
                            <p style="margin: 8px 0; font-size: 16px; font-weight: bold; border-top: 2px solid #000; padding-top: 5px; display: inline-block; min-width: 200px;">
                                {{data_get($approvals, 'left_approval.name')}}
                            </p>
                            <small style="display: block; font-size: 14px; margin-top: 5px;">
                                {{data_get($approvals, 'left_approval.position')}}
                            </small>
                        </div>
                        @else
                        <div class="ap-content-approval-without-signature" style="text-align: center;">
                            <div style="height: 70px; margin-bottom: 12px;"></div>
                            <p style="margin: 8px 0; font-size: 16px; font-weight: bold; border-top: 2px solid #000; padding-top: 5px; display: inline-block; min-width: 200px;">
                                {{data_get($approvals, 'left_approval.name')}}
                            </p>
                            <small style="display: block; font-size: 14px; margin-top: 5px;">
                                {{data_get($approvals, 'left_approval.position')}}
                            </small>
                        </div>
                        @endif

                    </div>
                    @endif

                    @if(data_get($options, 'with_left_approval_substitute'))
                    <div class="ap-mtop-10" style="margin-top: 30px; text-align: center;">
                        <small style="display: block; font-size: 16px; margin-bottom: 15px; font-weight: normal;">
                            {{data_get($approvals, 'left_approval_substitute.label')}}
                        </small>
                        
                        @if(data_get($options, 'with_left_approval_substitute_signature') && $document->left_signature_substitute)
                        <div class="ap-content-approval-with-signature">
                        @if($document->left_signature_substitute)
                        <div style="height: 70px; margin-bottom: 16px;">
                            <img src="{{ getDOAssetBase64($document->left_signature_substitute, "blank") }}" style="max-height: 70px; max-width: 100px;">
                        </div>
                         @else 
                         <div 
                                    style="
                                        width: 100px;
                                        height: 70px;
                                        background-color: #fcfcfc;
                                        color: #ddd;
                                        font-size: 16px;
                                        display: inline-block;
                                        margin-bottom: 12px;
                                    "
                                >
                                </div>
                                @endif  
                            <p style="margin: 8px 0; font-size: 16px; font-weight: bold; border-top: 2px solid #000; padding-top: 8px; display: inline-block; min-width: 200px;">
                                {{data_get($approvals, 'left_approval_substitute.name')}}
                            </p>
                            <small style="display: block; font-size: 14px; margin-top: 5px;">
                                {{data_get($approvals, 'left_approval_substitute.position')}}
                            </small>
                        </div>
                        @else
                        <div class="ap-content-approval-without-signature" style="text-align: center;">
                            <div style="height: 70px; margin-bottom: 12px;"></div>
                            <p style="margin: 8px 0; font-size: 16px; font-weight: bold; border-top: 2px solid #000; padding-top: 8px; display: inline-block; min-width: 200px;">
                                {{data_get($approvals, 'left_approval_substitute.name')}}
                            </p>
                            <small style="display: block; font-size: 14px; margin-top: 5px;">
                                {{data_get($approvals, 'left_approval_substitute.position')}}
                            </small>
                        </div>
                        @endif

                    </div>
                    @endif
                </td>
                <td width="50%" style="padding-left: 20px; vertical-align: top;">
                    @if(data_get($options, 'with_right_approval'))
                    <div style="text-align: center;">
                        <small style="display: block; font-size: 16px; margin-bottom: 20px; font-weight: normal;">
                            {{data_get($approvals, 'right_approval.label')}}
                        </small>
    
                        @if(data_get($options, 'with_right_approval_signature') && $document->right_signature)
                        <div class="ap-content-approval-with-signature">
                            <div style="height: 70px; margin-bottom: 12px;">
                                <img src="{{ getDOAssetBase64($document->right_signature, "blank")  }}" style="max-height: 70px; max-width: 100px;">
                            </div>
                            <p style="margin: 8px 0; font-size: 16px; font-weight: bold; border-top: 2px solid #000; padding-top: 8px; display: inline-block; min-width: 200px;">
                                {{data_get($approvals, 'right_approval.name')}}
                            </p>
                            <small style="display: block; font-size: 14px; margin-top: 5px;">
                                {{data_get($approvals, 'right_approval.position')}}
                            </small>
                        </div>
                        @else
                        <div class="ap-content-approval-without-signature" style="text-align: center;">
                            <div style="height: 70px; margin-bottom: 12px;"></div>
                            <p style="margin: 8px 0; font-size: 16px; font-weight: bold; border-top: 2px solid #000; padding-top: 8px; display: inline-block; min-width: 200px;">
                                {{data_get($approvals, 'right_approval.name')}}
                            </p>
                            <small style="display: block; font-size: 14px; margin-top: 5px;">
                                {{data_get($approvals, 'right_approval.position')}}
                            </small>
                        </div>
                        @endif

                    </div>
                    @endif

                    @if(data_get($options, 'with_right_approval_substitute'))
                    <div class="ap-mtop-10" style="text-align: center;">
                        <small style="display: block; font-size: 16px; margin-bottom: 15px; font-weight: normal;">
                            {{data_get($approvals, 'right_approval_substitute.label')}}
                        </small>
    
                        @if(data_get($options, 'with_right_approval_substitute_signature') && $document->right_signature)
                        <div class="ap-content-approval-with-signature">
                            @if($document->right_signature_substitute)
                            <div style="height: 70px; margin-bottom: 12px;">
                                <img src="{{ getDOAssetBase64($document->right_signature_substitute, "blank")  }}" style="max-height: 70px; max-width: 100px;">
                            </div>
                            @else
                            <div 
                                    style="
                                        width: 100px;
                                        height: 70px;
                                        background-color: #fcfcfc;
                                        color: #ddd;
                                        font-size: 16px;
                                        display: inline-block;
                                        margin-bottom: 12px;
                                    "
                                >
                                </div>
                                @endif
                            <p style="font-size: 16x; font-weight: bold; border-top: 2px solid #000; display: inline-block; min-width: 200px;">
                                {{data_get($approvals, 'right_approval_substitute.name')}}
                            </p>
                            <small style="display: block; font-size: 14px; margin-top: 5px;">
                                {{data_get($approvals, 'right_approval_substitute.position')}}
                            </small>
                        </div>
                        @else
                        <div class="ap-content-approval-without-signature" style="text-align: center;">
                            <div style="height: 70px; margin-bottom: 12px;"></div>
                            <p style=" font-size: 16px; font-weight: bold; border-top: 2px solid #000;  display: inline-block; min-width: 200px;">
                                {{data_get($approvals, 'right_approval_substitute.name')}}
                            </p>
                            <small style="display: block; font-size: 14px; margin-top: 2px;">
                                {{data_get($approvals, 'right_approval_substitute.position')}}
                            </small>
                        </div>
                        @endif

                    </div>
                    @endif
                </td>
            </tr>
        </table>
        
    </div>

    <!-- <div class="ap-content-tagline">
        <p>
            "{{$barangay->tagline}}"
        </p>
    </div> -->

</div> 
