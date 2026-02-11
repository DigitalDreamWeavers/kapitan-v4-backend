<!-------- /resources/views/documents/tambo/content.blade.php ---------->

<div class="ap-content-content" style="font-family: 'Times New Roman', Times, serif; color: #000;">
    <!-- <div class="ap-content-watermark">
        @if($barangay->barangay_logo)
            <img src="{{ getDOAsset($barangay->barangay_logo) }}">
        @else
            @php $appIconPath = 'file:///' . str_replace('\\', '/', public_path('assets/app_icon.png')); @endphp
            <img src="{{ $appIconPath }}">
        @endif
    </div> -->

    {{-- <p class="ap-content-title">
        @if(property_exists($content, 'title') && $content->title)
            {{strtoupper($content->title)}}
        @endif
    </p>

    <p class="ap-content-salutation">
        @if(property_exists($content, 'salutation') && $content->salutation)
            {{$content->salutation}}
        @endif
    </p> --}}

    <div class="ap-content-body">
        r
        @php

            $modifiedContentBody = str_replace(
                '{{content_title}}',
                $content->title,
                $content->body
            );

            $modifiedContentBody = str_replace(
                '{{content_salutation}}',
                $content->salutation,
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
                    $constituent->fullName(),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{resident_age}}',
                    (new \Carbon\Carbon($constituent->date_of_birth))->age,
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{resident_date_of_birth}}',
                    strtoupper((new \Carbon\Carbon($constituent->date_of_birth))->format('F d, Y')),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{resident_place_of_birth}}',
                    strtoupper($constituent->information->place_of_birth),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{resident_address}}',
                    strtoupper($constituent->address),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{resident_gender}}',
                    strtoupper($constituent->gender == 1 ? 'MALE':'FEMALE'),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{resident_civil_status}}',
                    $constituent->information->civil_status
                        ? strtoupper($constituent->information->civilStatuses[$constituent->information->civil_status])
                        : '',
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{resident_gender_pronoun_title_case}}',
                    $constituent->gender == 1 ? 'He':'She',
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{resident_gender_pronoun_lower_case}}',
                    $constituent->gender == 1 ? 'he':'she',
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{resident_gender_possessive_title_case}}',
                    $constituent->gender == 1 ? 'His':'Her',
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{resident_gender_possessive_lower_case}}',
                    $constituent->gender == 1 ? 'his':'her',
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{resident_gender_possessive_pronoun_title_case}}',
                    $constituent->gender == 1 ? 'Him':'Her',
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{resident_gender_possessive_pronoun_lower_case}}',
                    $constituent->gender == 1 ? 'him':'her',
                    $modifiedContentBody
                );

            elseif($template->constituent_type_id == 3):

                $modifiedContentBody = str_replace(
                    '{{establishment_name}}',
                    strtoupper($constituent->name),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{establishment_type}}',
                    strtoupper($constituent->type),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{establishment_address}}',
                    strtoupper($constituent->address),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{establishment_owner_name}}',
                    strtoupper($constituent->owner_name),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{establishment_owner_contact_no}}',
                    strtoupper($constituent->owner_contact_no),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{establishment_owner_address}}',
                    strtoupper($constituent->owner_address),
                    $modifiedContentBody
                );

            elseif($template->constituent_type_id == 4):

                $modifiedContentBody = str_replace(
                    '{{lot_building_address}}',
                    strtoupper($constituent->address),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{lot_building_north}}',
                    strtoupper($constituent->landmark_north),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{lot_building_south}}',
                    strtoupper($constituent->landmark_south),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{lot_building_east}}',
                    strtoupper($constituent->landmark_east),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{lot_building_west}}',
                    strtoupper($constituent->landmark_west),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{lot_building_size}}',
                    strtoupper($constituent->size),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{lot_building_owner_name}}',
                    strtoupper($constituent->owner_name),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{lot_building_owner_contact_no}}',
                    strtoupper($constituent->owner_contact_no),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{lot_building_owner_address}}',
                    strtoupper($constituent->owner_address),
                    $modifiedContentBody
                );

            endif;

            if(count($inputs)):
                foreach($inputs as $input):

                $modifiedContentBody = str_replace(
                    formatPlaceholder($input->key),
                    $input->value,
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
                                    @if(property_exists($options, 'with_control_no') && $options->with_control_no)
                                        <span style="display: inline-block; padding-left: 4px;">
                                            {{$document->code}}
                                        </span>
                                    @endif
                                </span>
                            </div>
                            <div>
                                <span style="font-weight: bold;">Date:</span>
                                <span style="border-bottom: 1.5px solid #000; display: inline-block; width: 68%; margin-left: 8px; line-height: 1.2;">
                                    @if(property_exists($options, 'with_issuance_date') && $options->with_issuance_date)
                                        @if(property_exists($content, 'issuance_date') && $content->issuance_date)
                                            <span style="display: inline-block; padding-left: 4px;">
                                                {{strtoupper((new \Carbon\Carbon($content->issuance_date))->format('F d, Y'))}}
                                            </span>
                                        @endif
                                    @endif
                                </span>
                            </div>
                        </td>
                    </tr>
                </table>
            </div>

            <!-- Title: CLEARANCE -->
            <div style="text-align: center; margin-bottom: 35px; margin-top: 40px;">
                <h1 style="font-size: 32px; font-weight: bold; margin: 0; letter-spacing: 14px; padding: 0; font-family: 'Archivo Black', sans-serif;
                           font-weight: 400; font-style: normal; text-decoration: underline;    ">CLEARANCE</h1>
            </div>

            <!-- TO WHOM IT MAY CONCERN -->
            <div style="margin-bottom: 18px;  margin-top: 40px; margin-left: -50px; font-size: 22px; font-family: 'Noto Serif', serif, cursive;">
                <p style="margin: 0; font-style: italic; text-align: left; line-height: 1.5;">To whom it may concern:</p>
            </div>

            <!-- Certification Text -->
            <div style="margin-bottom: 30px; font-size: 14px; line-height: 1.8; text-align: justify; font-family: 'Noto Serif', serif, cursive; text-indent: 40px; ">
                <p style="margin: 0;">This is to certify that the person whose name, signature and thumbmarks appear below has requested a clearance from this barangay and the results is/are stated below.</p>
            </div>

            <!-- Form Fields -->
            <table width="100%" style="border-collapse: collapse; font-size: 16px; font-family: 'Noto Serif', serif, cursive; margin-top: 25px;">
                <!-- Row 1: NAME, ALIAS/ES, BIRTHPLACE -->
                <tr>
                    <td width="38%" style="padding-right: 15px; padding-bottom: 16px;">
                        <span style="font-weight: bold;">NAME:</span>
                        <span style="border-bottom: 1.5px solid #000; display: inline-block; width: 66%; margin-left: 5px; padding-bottom: 2px;">{{ $constituent->fullName() }}</span>
                    </td>
                    <td width="28%" style="padding-right: 15px; padding-bottom: 16px;">
                        <span style="font-weight: bold;">ALIAS/ES:</span>
                        <span style="border-bottom: 1.5px solid #000; display: inline-block; width: 48%; margin-left: 5px; padding-bottom: 2px;"></span>
                    </td>
                    <td width="34%" style="padding-bottom: 16px;">
                        <span style="font-weight: bold;">BIRTHPLACE:</span>
                        <span style="border-bottom: 1.5px solid #000; display: inline-block; width: 45%; margin-left: 5px; padding-bottom: 2px;">{{ strtoupper($constituent->information->place_of_birth ?? '') }}</span>
                    </td>
                </tr>

                <!-- Row 2: BIRTHDATE, AGE -->
                <tr>
                    <td style="padding-right: 15px; padding-bottom: 16px;">
                        <span style="font-weight: bold;">BIRTHDATE:</span>
                        <span style="border-bottom: 1.5px solid #000; display: inline-block; width: 54%; margin-left: 5px; padding-bottom: 2px;">{{ (new \Carbon\Carbon($constituent->date_of_birth))->format('F d, Y') }}</span>
                    </td>
                    <td colspan="2" style="padding-bottom: 16px;">
                        <span style="font-weight: bold;">AGE:</span>
                        <span style="border-bottom: 1.5px solid #000; display: inline-block; width: 60px; margin-left: 5px; padding-bottom: 2px; text-align: center;">{{ (new \Carbon\Carbon($constituent->date_of_birth))->age }}</span>
                    </td>
                </tr>

                <!-- Row 3: CIVIL STATUS, GENDER, CITIZENSHIP -->
                <tr>
                    <td style="padding-right: 15px; padding-bottom: 16px;">
                        <span style="font-weight: bold;">CIVIL STATUS:</span>
                        <span style="border-bottom: 1.5px solid #000; display: inline-block; width: 44%; margin-left: 5px; padding-bottom: 2px;">{{ $constituent->information->civil_status ? strtoupper($constituent->information->civilStatuses[$constituent->information->civil_status]) : '' }}</span>
                    </td>
                    <td style="padding-right: 15px; padding-bottom: 16px;">
                        <span style="font-weight: bold;">GENDER:</span>
                        <span style="border-bottom: 1.5px solid #000; display: inline-block; width: 55px; margin-left: 5px; padding-bottom: 2px; text-align: center;">{{ strtoupper($constituent->gender == 1 ? 'M' : 'F') }}</span>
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
                        <span style="border-bottom: 1.5px solid #000; display: inline-block; width: 87%; margin-left: 5px; padding-bottom: 2px;">{{ strtoupper($constituent->address) }}</span>
                    </td>
                </tr>

                @php
                    $purposeValue = '';
                    $remarksValue = '';
                    if (isset($inputs) && count($inputs)) {
                        foreach ($inputs as $input) {
                            $inputKey = property_exists($input, 'key') ? $input->key : null;
                            $inputLabel = property_exists($input, 'label') ? strtolower(trim($input->label)) : null;
                            if (!$purposeValue && (in_array($inputKey, ['input_purpose', 'purpose'], true) || $inputLabel === 'purpose')) {
                                $purposeValue = $input->value ?? '';
                            }
                            if (!$remarksValue && (in_array($inputKey, ['input_remarks', 'remarks'], true) || $inputLabel === 'remarks')) {
                                $remarksValue = $input->value ?? '';
                            }
                        }
                    }
                @endphp

                <!-- Row 5: REMARKS -->
                <tr>
                    <td colspan="3" style="padding-bottom: 50px;">
                        <span style="font-weight: bold;">REMARKS:</span>
                        <span style="border-bottom: 1.5px solid #000; display: inline-block; width: 87%; margin-left: 5px; padding-bottom: 2px;">{{ strtoupper($remarksValue) }}</span>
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
                    @if(property_exists($options, 'with_applicant_photo') && $options->with_applicant_photo)

                    <div class="ap-content-photo" style="margin-bottom: 15px;">
                        @if($document->constituent_type_id == 2)
                            @if($constituent->photo)
                                <img src="{{ getDOAsset($constituent->photo)}}" style="width: 120px; height: 120px; border: 2px solid #333; object-fit: cover; display: block; margin: 0 auto;">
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
                                <img src="{{ getDOAsset($constituent->owner_photo)}}" style="width: 120px; height: 120px; border: 2px solid #333; object-fit: cover; display: block; margin: 0 auto;">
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
                                <img src="{{ getDOAsset($constituent->owner_photo)}}" style="width: 120px; height: 120px; border: 2px solid #333; object-fit: cover; display: block; margin: 0 auto;">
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
                    
                    @if(property_exists($options, 'with_applicant_signature') && $options->with_applicant_signature)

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
                                @if($constituent->left_thumbmark)
                                    <img src="{{ getDOAsset($constituent->left_thumbmark)}}" style="width: 70px; height: 70px;">
                                @endif
                            </td>
                            <td width="50%" style="text-align: center; padding: 65px 15px;">
                                @if($constituent->right_thumbmark)
                                    <img src="{{ getDOAsset($constituent->right_thumbmark) }}" style="width: 70px; height: 70px;">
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
        if (property_exists($options, 'with_purpose_input')) {
            $showPurpose = (bool) $options->with_purpose_input;
        }
    @endphp

    @if($showPurpose)
    <div class="ap-content-purpose" style="margin-top: 3%; padding: 0 40px;">
        <div style="font-size: 16px; font-family: 'Noto Serif', serif, cursive; line-height: 1.6;">
            <p style="margin: 0 0 12px 0; font-weight: bold; letter-spacing: 0.5px;">THIS CLEARANCE IS HEREBY ISSUED FOR PURPOSES OF:</p>
            <div style="border-bottom: 2px solid #000; height: 25px;">{{ strtoupper($purposeValue) }}</div>
            <div class="note" style="font-size: 16px; font-family: 'Noto Serif', serif, cursive; font-style: italic; margin-top: 12px;"> 
                <p>Note: This clearance is good</p>
            </div>
        </div>
    </div>
    @endif

    @php
        $orAmountValue = null;
        if (property_exists($content, 'or_amount')) {
            $orAmountValue = $content->or_amount;
        } elseif (property_exists($content, 'orAmount')) {
            $orAmountValue = $content->orAmount;
        } elseif (property_exists($content, 'or_amt')) {
            $orAmountValue = $content->or_amt;
        } elseif (property_exists($content, 'amount_no')) {
            $orAmountValue = $content->amount_no;
        } elseif (property_exists($content, 'amountNo')) {
            $orAmountValue = $content->amountNo;
        }
        if ($orAmountValue === null || $orAmountValue === '') {
            if (isset($inputs) && count($inputs)) {
                foreach ($inputs as $input) {
                    $inputKey = property_exists($input, 'key') ? $input->key : null;
                    $inputLabel = property_exists($input, 'label') ? $input->label : null;
                    $normalizedLabel = $inputLabel ? strtolower(trim($inputLabel)) : null;
                    if (in_array($inputKey, ['or_amount', 'orAmount', 'or_amt', 'amount_no', 'amountNo'], true)
                        || in_array($normalizedLabel, ['or amount', 'or amount:', 'or amt', 'or amt.', 'o.r. amount', 'o.r amount', 'amount number', 'amount no', 'amount no.'], true)) {
                        $orAmountValue = property_exists($input, 'value') ? $input->value : null;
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
                                @if(property_exists($options, 'with_expiration_date') && $options->with_expiration_date)
                                    <tr>
                                        <td width="40%">
                                            <small class="ap-label" style="font-size: 16px;">
                                                VALID UNTIL:
                                            </small>
                                        </td>
                                        <td width="60%">
                                            <div class="ap-text" style="font-size: 16px;">
                                                @if(property_exists($content, 'expiration_date') && $content->expiration_date)
                                                    <small style="font-size: 16px;">
                                                        {{strtoupper((new \Carbon\Carbon($content->expiration_date))->format('F d, Y'))}}
                                                    </small>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endif
                            </table>
                        </div>

                        @if(property_exists($options, 'with_qr_code') && $options->with_qr_code)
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
                        @if(property_exists($options, 'with_or_no') && $options->with_or_no)
                        <tr>
                            <td width="45%" style="padding-bottom: 8px;">
                                <small class="ap-label" style="font-size: 16px; font-weight: bold;">
                                    O.R. NO:
                                </small>
                            </td>
                            <td width="55%" style="padding-bottom: 8px;">
                                <div class="ap-text">
                                    @if(property_exists($content, 'or_no') && $content->or_no)
                                        <small style="font-size: 16px;">
                                            {{$content->or_no}}
                                        </small>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endif

                        @if(
                            (property_exists($options, 'with_or_amount') && $options->with_or_amount)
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
                            @if(property_exists($options, 'with_res_cert_no') && $options->with_res_cert_no)
                            <tr>
                                <td width="45%" style="padding-bottom: 8px;">
                                    <small class="ap-label" style="font-size: 16px; font-weight: bold;">
                                        RESIDENT NO:
                                    </small>
                                </td>
                                <td width="55%" style="padding-bottom: 8px;">
                                    <div class="ap-text">
                                        @if(property_exists($content, 'res_cert_no') && $content->res_cert_no)
                                            <small style="font-size: 16px;">
                                                {{$content->res_cert_no}}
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
                            @if(property_exists($options, 'with_barangay_id') && $options->with_barangay_id)
                            <tr>
                                <td width="45%" style="padding-bottom: 8px;">
                                    <small class="ap-label" style="font-size: 16px; font-weight: bold;">
                                        BARANGAY ID:
                                    </small>
                                </td>
                                <td width="55%" style="padding-bottom: 8px;">
                                    <div class="ap-text">
                                        @if(property_exists($content, 'barangay_id') && $content->barangay_id)
                                            <small style="font-size: 16px;">
                                                {{$content->barangay_id}}
                                            </small>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endif
                
                            @if(property_exists($options, 'with_ctc_no') && $options->with_ctc_no)
                                <tr>
                                    <td width="45%" style="padding-bottom: 8px;">
                                        <small class="ap-label" style="font-size: 16px; font-weight: bold;">
                                            CTC NO:
                                        </small>
                                    </td>
                                    <td width="55%" style="padding-bottom: 8px;">
                                        <div class="ap-text">
                                            @if(property_exists($content, 'ctc_no') && $content->ctc_no)
                                                <small style="font-size: 16px;">
                                                    {{$content->ctc_no}}
                                                </small>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endif

                                @if(property_exists($options, 'with_ctc_date') && $options->with_ctc_date)
                                <tr>
                                    <td width="45%" style="padding-bottom: 8px;">
                                        <small class="ap-label" style="font-size: 16px; font-weight: bold;">
                                            CTC DATE:
                                        </small>
                                    </td>
                                    <td width="55%" style="padding-bottom: 8px;">
                                        <div class="ap-text">
                                            @if(property_exists($content, 'ctc_date') && $content->ctc_date)
                                                <small style="font-size: 16px;">
                                                    {{strtoupper( (new \Carbon\Carbon($content->ctc_date))->format('F d, Y') )}}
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
                    @if(property_exists($options, 'with_left_approval') && $options->with_left_approval)
                    <div style="text-align: center;">
                        <small style="display: block; font-size: 16px; margin-bottom: 20px; font-weight: normal;">
                            {{$approvals->left_approval->label}}
                        </small>
                        
                        @if(property_exists($options, 'with_left_approval_signature') && $options->with_left_approval_signature && $document->left_signature)
                        <div class="ap-content-approval-with-signature">
                         
                                @if($document->left_signature)
                                    <div style="height: 70px; margin-bottom: 12px;">
                                        <img src="{{ getDOAsset($document->left_signature, "blank")}}" style="max-height: 70px; max-width: 100px;">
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
                                {{$approvals->left_approval->name}}
                            </p>
                            <small style="display: block; font-size: 14px; margin-top: 5px;">
                                {{$approvals->left_approval->position}}
                            </small>
                        </div>
                        @else
                        <div class="ap-content-approval-without-signature" style="text-align: center;">
                            <div style="height: 70px; margin-bottom: 12px;"></div>
                            <p style="margin: 8px 0; font-size: 16px; font-weight: bold; border-top: 2px solid #000; padding-top: 5px; display: inline-block; min-width: 200px;">
                                {{$approvals->left_approval->name}}
                            </p>
                            <small style="display: block; font-size: 14px; margin-top: 5px;">
                                {{$approvals->left_approval->position}}
                            </small>
                        </div>
                        @endif

                    </div>
                    @endif

                    @if(property_exists($options, 'with_left_approval_substitute') && $options->with_left_approval_substitute)
                    <div class="ap-mtop-10" style="margin-top: 30px; text-align: center;">
                        <small style="display: block; font-size: 16px; margin-bottom: 15px; font-weight: normal;">
                            {{$approvals->left_approval_substitute->label}}
                        </small>
                        
                        @if(property_exists($options, 'with_left_approval_substitute_signature') && $options->with_left_approval_substitute_signature && $document->left_signature_substitute)
                        <div class="ap-content-approval-with-signature">
                        @if($document->left_signature_substitute)
                        <div style="height: 70px; margin-bottom: 16px;">
                            <img src="{{ getDOAsset($document->left_signature_substitute, "blank") }}" style="max-height: 70px; max-width: 100px;">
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
                                {{$approvals->left_approval_substitute->name}}
                            </p>
                            <small style="display: block; font-size: 14px; margin-top: 5px;">
                                {{$approvals->left_approval_substitute->position}}
                            </small>
                        </div>
                        @else
                        <div class="ap-content-approval-without-signature" style="text-align: center;">
                            <div style="height: 70px; margin-bottom: 12px;"></div>
                            <p style="margin: 8px 0; font-size: 16px; font-weight: bold; border-top: 2px solid #000; padding-top: 8px; display: inline-block; min-width: 200px;">
                                {{$approvals->left_approval_substitute->name}}
                            </p>
                            <small style="display: block; font-size: 14px; margin-top: 5px;">
                                {{$approvals->left_approval_substitute->position}}
                            </small>
                        </div>
                        @endif

                    </div>
                    @endif
                </td>
                <td width="50%" style="padding-left: 20px; vertical-align: top;">
                    @if(property_exists($options, 'with_right_approval') && $options->with_right_approval)
                    <div style="text-align: center;">
                        <small style="display: block; font-size: 16px; margin-bottom: 20px; font-weight: normal;">
                            {{$approvals->right_approval->label}}
                        </small>
    
                        @if(property_exists($options, 'with_right_approval_signature') && $options->with_right_approval_signature && $document->right_signature)
                        <div class="ap-content-approval-with-signature">
                            <div style="height: 70px; margin-bottom: 12px;">
                                <img src="{{ getDOAsset($document->right_signature, "blank")  }}" style="max-height: 70px; max-width: 100px;">
                            </div>
                            <p style="margin: 8px 0; font-size: 16px; font-weight: bold; border-top: 2px solid #000; padding-top: 8px; display: inline-block; min-width: 200px;">
                                {{$approvals->right_approval->name}}
                            </p>
                            <small style="display: block; font-size: 14px; margin-top: 5px;">
                                {{$approvals->right_approval->position}}
                            </small>
                        </div>
                        @else
                        <div class="ap-content-approval-without-signature" style="text-align: center;">
                            <div style="height: 70px; margin-bottom: 12px;"></div>
                            <p style="margin: 8px 0; font-size: 16px; font-weight: bold; border-top: 2px solid #000; padding-top: 8px; display: inline-block; min-width: 200px;">
                                {{$approvals->right_approval->name}}
                            </p>
                            <small style="display: block; font-size: 14px; margin-top: 5px;">
                                {{$approvals->right_approval->position}}
                            </small>
                        </div>
                        @endif

                    </div>
                    @endif

                    @if(property_exists($options, 'with_right_approval_substitute') && $options->with_right_approval_substitute)
                    <div class="ap-mtop-10" style="text-align: center;">
                        <small style="display: block; font-size: 16px; margin-bottom: 15px; font-weight: normal;">
                            {{$approvals->right_approval_substitute->label}}
                        </small>
    
                        @if(property_exists($options, 'with_right_approval_substitute_signature') && $options->with_right_approval_substitute_signature && $document->right_signature)
                        <div class="ap-content-approval-with-signature">
                            @if($document->right_signature_substitute)
                            <div style="height: 70px; margin-bottom: 12px;">
                                <img src="{{ getDOAsset($document->right_signature_substitute, "blank")  }}" style="max-height: 70px; max-width: 100px;">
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
                                {{$approvals->right_approval_substitute->name}}
                            </p>
                            <small style="display: block; font-size: 14px; margin-top: 5px;">
                                {{$approvals->right_approval_substitute->position}}
                            </small>
                        </div>
                        @else
                        <div class="ap-content-approval-without-signature" style="text-align: center;">
                            <div style="height: 70px; margin-bottom: 12px;"></div>
                            <p style=" font-size: 16px; font-weight: bold; border-top: 2px solid #000;  display: inline-block; min-width: 200px;">
                                {{$approvals->right_approval_substitute->name}}
                            </p>
                            <small style="display: block; font-size: 14px; margin-top: 2px;">
                                {{$approvals->right_approval_substitute->position}}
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
