<div class="ap-content-content">
    <!-- <div class="ap-content-watermark">
        @if($barangay->barangay_logo)
            <img src="{{ getDOAsset($barangay->barangay_logo) }}">
        @else
            <img src="{{ asset('assets/app_icon.png') }}">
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
        <div style="margin-top: 30px; padding: 0 15px;">
            <!-- Header Section: No. and Date (Top Right) -->
            <div style="margin-bottom: 20px;">
                <table width="100%" style="border-collapse: collapse;">
                    <tr>
                        <td width="60%"></td>
                        <td width="40%" style="font-size: 11px;">
                            <div style="margin-bottom: 8px;">
                                <span style="font-weight: bold;">No:</span>
                                <span style="border-bottom: 1px solid #000; display: inline-block; width: 70%; margin-left: 5px;"></span>
                            </div>
                            <div>
                                <span style="font-weight: bold;">Date:</span>
                                <span style="border-bottom: 1px solid #000; display: inline-block; width: 65%; margin-left: 5px;"></span>
                            </div>
                        </td>
                    </tr>
                </table>
            </div>

            <!-- Title: CLEARANCE (Bigger and Bold) -->
            <div style="text-align: center; margin-bottom: 25px; margin-top: 30px; text-decoration: underline;">
                <h1 style="font-size: 28px; font-weight: bold; margin: 0; letter-spacing: 10px;">CLEARANCE</h1>
            </div>

            <!-- TO WHOM IT MAY CONCERN (Not Bold, Different Font Style) -->
            <div style="margin-bottom: 25px; font-size: 12px;">
                <p style="margin: 0; font-style: italic; font-family: Georgia, serif; text-align: left;">To whom it may concern:</p>
            </div>
            <!-- Certification Text -->
            <div style="margin-bottom: 25px; font-size: 11px; line-height: 1.6; text-align: justify;">
                <p style="margin: 0;">This is to certify that the person whose name, signature and thumbmarks appear below has requested a clearance from this barangay and the results is/are stated below.</p>
            </div>
            <!-- Form Fields -->
            <table width="100%" style="border-collapse: collapse; font-size: 11px;">
                <!-- Row 1: NAME and ALIAS/ES and BIRTHPLACE -->
                <tr>
                    <td width="33%" style="padding-right: 10px; padding-bottom: 12px;">
                        <span style="font-weight: bold;">NAME: </span>
                        <span style="border-bottom: 1px solid #000; display: inline-block; width: 60%;">{{ $constituent->fullName() }}</span>
                    </td>
                    <td width="33%" style="padding-right: 10px; padding-bottom: 12px;">
                        <span style="font-weight: bold;">ALIAS/ES: </span>
                        <span style="border-bottom: 1px solid #000; display: inline-block; width: 50%;"></span>
                    </td>
                    <td width="33%" style="padding-bottom: 12px;">
                        <span style="font-weight: bold;">BIRTHPLACE: </span>
                        <span style="border-bottom: 1px solid #000; display: inline-block; width: 45%;">{{ strtoupper($constituent->information->place_of_birth ?? '') }}</span>
                    </td>
                </tr>

                <!-- Row 2: BIRTHDATE, AGE -->
                <tr>
                    <td style="padding-right: 10px; padding-bottom: 12px;">
                        <span style="font-weight: bold;">BIRTHDATE: </span>
                        <span style="border-bottom: 1px solid #000; display: inline-block; width: 50%;">{{ (new \Carbon\Carbon($constituent->date_of_birth))->format('F d, Y') }}</span>
                    </td>
                    <td colspan="2" style="padding-bottom: 12px;">
                        <span style="font-weight: bold;">AGE: </span>
                        <span style="border-bottom: 1px solid #000; display: inline-block; width: 40px;">{{ (new \Carbon\Carbon($constituent->date_of_birth))->age }}</span>
                    </td>
                </tr>

                <!-- Row 3: CIVIL STATUS, GENDER, CITIZENSHIP -->
                <tr>
                    <td style="padding-right: 10px; padding-bottom: 12px;">
                        <span style="font-weight: bold;">CIVIL STATUS: </span>
                        <span style="border-bottom: 1px solid #000; display: inline-block; width: 40%;">{{ $constituent->information->civil_status ? strtoupper($constituent->information->civilStatuses[$constituent->information->civil_status]) : '' }}</span>
                    </td>
                    <td style="padding-right: 10px; padding-bottom: 12px;">
                        <span style="font-weight: bold;">GENDER: </span>
                        <span style="border-bottom: 1px solid #000; display: inline-block; width: 40px;">{{ strtoupper($constituent->gender == 1 ? 'M' : 'F') }}</span>
                    </td>
                    <td style="padding-bottom: 12px;">
                        <span style="font-weight: bold;">CITIZENSHIP: </span>
                        <span style="border-bottom: 1px solid #000; display: inline-block; width: 45%;"></span>
                    </td>
                </tr>

                <!-- Row 4: ADDRESS -->
                <tr>
                    <td colspan="3" style="padding-bottom: 12px;">
                        <span style="font-weight: bold;">ADDRESS: </span>
                        <span style="border-bottom: 1px solid #000; display: inline-block; width: 85%;">{{ strtoupper($constituent->address) }}</span>
                    </td>
                </tr>

                <!-- Row 5: REMARKS -->
                <tr>
                    <td colspan="3">
                        <span style="font-weight: bold;">REMARKS: </span>
                        <span style="border-bottom: 1px solid #000; display: inline-block; width: 85%;"></span>
                    </td>
                </tr>
            </table>
        </div>
        @endif
    </div>

    <div class="ap-content-details-photo" style="margin-top: 30px;">
        <table width="100%" style="border-collapse: collapse;">
            <tr>
                <!-- Applicant Photo (Left) -->
                <td width="20%" style="text-align: center; vertical-align: top; padding-right: 15px;">
                    @if(property_exists($options, 'with_applicant_photo') && $options->with_applicant_photo)

                    <div class="ap-content-photo">
                        @if($document->constituent_type_id == 2)
                            @if($constituent->photo)
                                <img src="{{ getDOAsset($constituent->photo)}}" style="width: 100px; height: 100px; border: 1px solid #999;">
                            @else 
                            <div 
                                style="
                                    width: 100px;
                                    height: 100px;
                                    background-color: #f0f0f0;
                                    color: #999;
                                    font-size: 12px;
                                    font-weight: normal;
                                    border: 1px solid #ddd;
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    text-align: center;
                                "
                            >
                                NO PHOTO
                            </div>
                            @endif
                        @elseif($document->constituent_type_id == 3)
                            @if($constituent->owner_photo)
                                <img src="{{ getDOAsset($constituent->owner_photo)}}" style="width: 100px; height: 100px; border: 1px solid #999;">
                            @else
                                 <div 
                                    style="
                                        width: 100px;
                                        height: 100px;
                                        background-color: #f0f0f0;
                                        color: #999;
                                        font-size: 12px;
                                        font-weight: normal;
                                        border: 1px solid #ddd;
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                        text-align: center;
                                    "
                                >
                                    NO PHOTO
                                </div>
                            @endif
                        @elseif($document->constituent_type_id == 4)
                            @if($constituent->owner_photo)
                                <img src="{{ getDOAsset($constituent->owner_photo)}}" style="width: 100px; height: 100px; border: 1px solid #999;">
                            @else 
                                 <div 
                                    style="
                                        width: 100px;
                                        height: 100px;
                                        background-color: #f0f0f0;
                                        color: #999;
                                        font-size: 12px;
                                        font-weight: normal;
                                        border: 1px solid #ddd;
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                        text-align: center;
                                    "
                                >
                                    NO PHOTO
                                </div>
                            @endif
                        @endif
                    </div>

                    @endif
                    
                    @if(property_exists($options, 'with_applicant_signature') && $options->with_applicant_signature)

                    <div class="ap-content-applicant-signature" style="text-align: center;">
                        <div style="width: 100px; height: 20px; border-top: px solid #333; margin: 0 auto; margin-bottom: 3px;"></div>
                        <small style="display: block; font-size: 11px;">
                            Signature
                        </small>
                    </div>

                    @endif
                </td>

                <!-- Thumbmarks Section (Middle/Right) -->
                <td width="45%" style="vertical-align: top; padding-right: 15px;">
                    <table width="100%" style="border: 1px solid #000; border-collapse: collapse;">
                        <tr style="border-bottom: 1px solid #000;">
                            <td width="50%" style="text-align: center; padding: 60px 10px; border-right: 1px solid #000;">
                                @if($constituent->left_thumbmark)
                                    <img src="{{ getDOAsset($constituent->left_thumbmark)}}" style="width: 60px; height: 60px;">
                                @endif
                            </td>
                            <td width="50%" style="text-align: center; padding: 60px 10px;">
                                @if($constituent->right_thumbmark)
                                    <img src="{{ getDOAsset($constituent->right_thumbmark) }}" style="width: 60px; height: 60px;">
                                @endif
                            </td>
                        </tr>
                        <tr style="border-bottom: 1px solid #000;">
                            <td style="text-align: center; padding: 8px; font-size: 11px; font-weight: bold; border-right: 1px solid #000;">Left</td>
                            <td style="text-align: center; padding: 8px; font-size: 11px; font-weight: bold;">Right</td>
                        </tr>
                        <tr>
                            <td colspan="2" style="text-align: center; padding: 8px; font-size: 11px; font-weight: bold;">THUMBMARKS</td>
                        </tr>
                    </table>
                </td>

                <!-- Purpose Section -->
                <td width="55%" style="vertical-align: top;">
                    <div style="font-size: 12px; font-family: 'Courier New', monospace; line-height: 1.6;">
                        <p style="margin: 0 0 12px 0; font-weight: bold; letter-spacing: 0.5px;">THIS CLEARANCE IS HEREBY ISSUED FOR PURPOSES OF:</p>
                        <div style="border-bottom: 2px solid #000; height: 35px;"></div>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <div class="ap-content-details-signature" style="margin-top: 20px;">
        <table width="100%">
            <tr>
                <td width="50%">
                    @if(property_exists($options, 'with_left_approval') && $options->with_left_approval)
                    <div style="text-align: center;">
                        <small style="display: block; font-size: 10px; margin-bottom: 10px;">
                            {{$approvals->left_approval->label}}
                        </small>
                        
                        @if(property_exists($options, 'with_left_approval_signature') && $options->with_left_approval_signature && $document->left_signature)
                        <div class="ap-content-approval-with-signature">
                         
                                @if($document->left_signature)
                                    <div style="height: 60px; margin-bottom: 10px;">
                                        <img src="{{ getDOAsset($document->left_signature, "blank")}}" style="max-height: 60px; max-width: 80px;">
                                    </div>
                                @else 
                                    <div 
                                    style="
                                        width: 80px;
                                        height: 60px;
                                        background-color: #f9f9f9;
                                        color: #ccc;
                                        font-size: 12px;
                                        display: inline-block;
                                        margin-bottom: 10px;
                                    "
                                >
                                </div>
                                @endif
                            
                            <p style="margin: 5px 0; font-size: 11px; font-weight: normal;">
                                {{$approvals->left_approval->name}}
                            </p>
                            <small style="display: block; font-size: 10px;">
                                {{$approvals->left_approval->position}}
                            </small>
                        </div>
                        @else
                        <div class="ap-content-approval-without-signature" style="text-align: center;">
                            <div style="height: 60px; margin-bottom: 10px; border-bottom: 1px solid #333;"></div>
                            <p style="margin: 5px 0; font-size: 11px; font-weight: normal;">
                                {{$approvals->left_approval->name}}
                            </p>
                            <small style="display: block; font-size: 10px;">
                                {{$approvals->left_approval->position}}
                            </small>
                        </div>
                        @endif

                    </div>
                    @endif

                    @if(property_exists($options, 'with_left_approval_substitute') && $options->with_left_approval_substitute)
                    <div class="ap-mtop-10" style="margin-top: 20px; text-align: center;">
                        <small style="display: block; font-size: 10px; margin-bottom: 10px;">
                            {{$approvals->left_approval_substitute->label}}
                        </small>
                        
                        @if(property_exists($options, 'with_left_approval_substitute_signature') && $options->with_left_approval_substitute_signature && $document->left_signature_substitute)
                        <div class="ap-content-approval-with-signature">
                        @if($document->left_signature_substitute)
                        <div style="height: 60px; margin-bottom: 10px;">
                            <img src="{{ getDOAsset($document->left_signature_substitute, "blank") }}" style="max-height: 60px; max-width: 80px;">
                        </div>
                         @else 
                         <div 
                                    style="
                                        width: 80px;
                                        height: 60px;
                                        background-color: #f9f9f9;
                                        color: #ccc;
                                        font-size: 12px;
                                        display: inline-block;
                                        margin-bottom: 10px;
                                    "
                                >
                                </div>
                                @endif  
                            <p style="margin: 5px 0; font-size: 11px; font-weight: normal;">
                                {{$approvals->left_approval_substitute->name}}
                            </p>
                            <small style="display: block; font-size: 10px;">
                                {{$approvals->left_approval_substitute->position}}
                            </small>
                        </div>
                        @else
                        <div class="ap-content-approval-without-signature" style="text-align: center;">
                            <div style="height: 60px; margin-bottom: 10px; border-bottom: 1px solid #333;"></div>
                            <p style="margin: 5px 0; font-size: 11px; font-weight: normal;">
                                {{$approvals->left_approval_substitute->name}}
                            </p>
                            <small style="display: block; font-size: 10px;">
                                {{$approvals->left_approval_substitute->position}}
                            </small>
                        </div>
                        @endif

                    </div>
                    @endif
                </td>
                <td width="50%">
                    @if(property_exists($options, 'with_right_approval') && $options->with_right_approval)
                    <div style="text-align: center;">
                        <small style="display: block; font-size: 10px; margin-bottom: 10px;">
                            {{$approvals->right_approval->label}}
                        </small>
    
                        @if(property_exists($options, 'with_right_approval_signature') && $options->with_right_approval_signature && $document->right_signature)
                        <div class="ap-content-approval-with-signature">
                            <div style="height: 60px; margin-bottom: 10px;">
                                <img src="{{ getDOAsset($document->right_signature, "blank")  }}" style="max-height: 60px; max-width: 80px;">
                            </div>
                            <p style="margin: 5px 0; font-size: 11px; font-weight: normal;">
                                {{$approvals->right_approval->name}}
                            </p>
                            <small style="display: block; font-size: 10px;">
                                {{$approvals->right_approval->position}}
                            </small>
                        </div>
                        @else
                        <div class="ap-content-approval-without-signature" style="text-align: center;">
                            <div style="height: 60px; margin-bottom: 10px; border-bottom: 1px solid #333;"></div>
                            <p style="margin: 5px 0; font-size: 11px; font-weight: normal;">
                                {{$approvals->right_approval->name}}
                            </p>
                            <small style="display: block; font-size: 10px;">
                                {{$approvals->right_approval->position}}
                            </small>
                        </div>
                        @endif

                    </div>
                    @endif

                    @if(property_exists($options, 'with_right_approval_substitute') && $options->with_right_approval_substitute)
                    <div class="ap-mtop-10" style="margin-top: 20px; text-align: center;">
                        <small style="display: block; font-size: 10px; margin-bottom: 10px;">
                            {{$approvals->right_approval_substitute->label}}
                        </small>
    
                        @if(property_exists($options, 'with_right_approval_substitute_signature') && $options->with_right_approval_substitute_signature && $document->right_signature)
                        <div class="ap-content-approval-with-signature">
                            @if($document->right_signature_substitute)
                            <div style="height: 60px; margin-bottom: 10px;">
                                <img src="{{ getDOAsset($document->right_signature_substitute, "blank")  }}" style="max-height: 60px; max-width: 80px;">
                            </div>
                            @else
                            <div 
                                    style="
                                        width: 80px;
                                        height: 60px;
                                        background-color: #f9f9f9;
                                        color: #ccc;
                                        font-size: 12px;
                                        display: inline-block;
                                        margin-bottom: 10px;
                                    "
                                >
                                </div>
                                @endif
                            <p style="margin: 5px 0; font-size: 11px; font-weight: normal;">
                                {{$approvals->right_approval_substitute->name}}
                            </p>
                            <small style="display: block; font-size: 10px;">
                                {{$approvals->right_approval_substitute->position}}
                            </small>
                        </div>
                        @else
                        <div class="ap-content-approval-without-signature" style="text-align: center;">
                            <div style="height: 60px; margin-bottom: 10px; border-bottom: 1px solid #333;"></div>
                            <p style="margin: 5px 0; font-size: 11px; font-weight: normal;">
                                {{$approvals->right_approval_substitute->name}}
                            </p>
                            <small style="display: block; font-size: 10px;">
                                {{$approvals->right_approval_substitute->position}}
                            </small>
                        </div>
                        @endif

                    </div>
                    @endif
                </td>
            </tr>
        </table>
        
        <div class="ap-content-document">
            <table width="100%">
                <tr>
                    <td width="50%"></td>
                    <td width="50%">
                        <table class="ap-content-table" width="100%">
                            @if(property_exists($options, 'with_barangay_id') && $options->with_barangay_id)
                            <tr>
                                <td width="40%">
                                    <small class="ap-label">
                                        BARANGAY ID:
                                    </small>
                                </td>
                                <td width="60%">
                                    <div class="ap-text">
                                        @if(property_exists($content, 'barangay_id') && $content->barangay_id)
                                            <small>
                                                {{$content->barangay_id}}
                                            </small>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endif
                
                            @if(property_exists($options, 'with_or_no') && $options->with_or_no)
                            <tr>
                                <td width="40%">
                                    <small class="ap-label">
                                        O.R. NO:
                                    </small>
                                </td>
                                <td width="60%">
                                    <div class="ap-text">
                                        @if(property_exists($content, 'or_no') && $content->or_no)
                                            <small>
                                                {{$content->or_no}}
                                            </small>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endif
                
                            @if(property_exists($options, 'with_or_amount') && $options->with_or_amount)
                            <tr>
                                <td width="40%">
                                    <small class="ap-label">
                                        O.R. AMOUNT:
                                    </small>
                                </td>
                                <td width="60%">
                                    <div class="ap-text">
                                        @if(property_exists($content, 'or_amount') && $content->or_amount)
                                            <small>
                                                P {{ number_format($content->or_amount, 2) }}
                                            </small>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endif
                            
                            @if($document->constituent_type_id == 2)
                                @if(property_exists($options, 'with_res_cert_no') && $options->with_res_cert_no)
                                <tr>
                                    <td width="40%">
                                        <small class="ap-label">
                                            RESIDENT NO:
                                        </small>
                                    </td>
                                    <td width="60%">
                                        <div class="ap-text">
                                            @if(property_exists($content, 'res_cert_no') && $content->res_cert_no)
                                                <small>
                                                    {{$content->res_cert_no}}
                                                </small>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endif
                            @endif

                            @if(property_exists($options, 'with_control_no') && $options->with_control_no)
                                <tr>
                                    <td width="40%">
                                        <small class="ap-label">
                                            DOCUMENT NO:
                                        </small>
                                    </td>
                                    <td width="60%">
                                        <div class="ap-text">
                                            <small>
                                                {{$document->code}}
                                            </small>
                                        </div>
                                    </td>
                                </tr>
                            @endif

                            @if(property_exists($options, 'with_ctc_no') && $options->with_ctc_no)
                                <tr>
                                    <td width="40%">
                                        <small class="ap-label">
                                            CTC NO:
                                        </small>
                                    </td>
                                    <td width="60%">
                                        <div class="ap-text">
                                            @if(property_exists($content, 'ctc_no') && $content->ctc_no)
                                                <small>
                                                    {{$content->ctc_no}}
                                                </small>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endif

                                @if(property_exists($options, 'with_ctc_date') && $options->with_ctc_date)
                                <tr>
                                    <td width="40%">
                                        <small class="ap-label">
                                            CTC DATE:
                                        </small>
                                    </td>
                                    <td width="60%">
                                        <div class="ap-text">
                                            @if(property_exists($content, 'ctc_date') && $content->ctc_date)
                                                <small>
                                                    {{strtoupper( (new \Carbon\Carbon($content->ctc_date))->format('F d, Y') )}}
                                                </small>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endif

                                @if(property_exists($options, 'with_ctc_place') && $options->with_ctc_place)
                                <tr>
                                    <td width="40%">
                                        <small class="ap-label">
                                            CTC PLACE:
                                        </small>
                                    </td>
                                    <td width="60%">
                                        <div class="ap-text">
                                            @if(property_exists($content, 'ctc_place') && $content->ctc_place)
                                                <small>
                                                    {{strtoupper( $content->ctc_place )}}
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
        
    </div>

    <!-- <div class="ap-content-tagline">
        <p>
            "{{$barangay->tagline}}"
        </p>
    </div> -->

</div>