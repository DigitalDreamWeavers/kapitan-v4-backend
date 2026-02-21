<div class="ap-content-content">
    <!-- <div class="ap-content-watermark">
        @if($barangay->barangay_logo)
            <img src="{{ getDOAsset($barangay->barangay_logo) }}">
        @else
            <img src="{{ asset('assets/app_icon.png') }}">
        @endif
    </div> -->

    {{-- <p class="ap-content-title">
        @if(hasArrayKey($content, 'title') && $content['title'])
            {{mb_strtoupper($content['title'], 'UTF-8')}}
        @endif
    </p>

    <p class="ap-content-salutation">
        @if(hasArrayKey($content, 'salutation') && $content['salutation'])
            {{$content['salutation']}}
        @endif
    </p> --}}

    <div class="ap-content-body">
        @php

            $modifiedContentBody = str_replace(
                '{{content_title}}',
                $content['title'] ?? '',
                $content['body'] ?? ''
            );

            $modifiedContentBody = str_replace(
                '{{content_salutation}}',
                $content['salutation'] ?? '',
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{box_checked}}',
                '<span class="bx bx-checkbox-checked" style="font-size: 60px; line-height: 38px; vertical-align: middle;"></span>',
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{box_unchecked}}',
                '<span class="bx bx-checkbox" style="font-size: 60px; line-height: 38px; vertical-align: middle;"></span>',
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
                    mb_strtoupper((new \Carbon\Carbon($constituent->date_of_birth, 'UTF-8'))->format('F d, Y')),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{resident_place_of_birth}}',
                    mb_strtoupper($constituent->information->place_of_birth, 'UTF-8'),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{resident_address}}',
                    mb_strtoupper($constituent->address, 'UTF-8'),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{resident_gender}}',
                    mb_strtoupper($constituent->gender == 1 ? 'MALE':'FEMALE', 'UTF-8'),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{resident_civil_status}}',
                    $constituent->information->civil_status
                        ? mb_strtoupper($constituent->information->civilStatuses[$constituent->information->civil_status], 'UTF-8')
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
                    mb_strtoupper($constituent->name, 'UTF-8'),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{establishment_type}}',
                    mb_strtoupper($constituent->type, 'UTF-8'),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{establishment_address}}',
                    mb_strtoupper($constituent->address, 'UTF-8'),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{establishment_owner_name}}',
                    mb_strtoupper($constituent->owner_name, 'UTF-8'),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{establishment_owner_contact_no}}',
                    mb_strtoupper($constituent->owner_contact_no, 'UTF-8'),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{establishment_owner_address}}',
                    mb_strtoupper($constituent->owner_address, 'UTF-8'),
                    $modifiedContentBody
                );

            elseif($template->constituent_type_id == 4):

                $modifiedContentBody = str_replace(
                    '{{lot_building_address}}',
                    mb_strtoupper($constituent->address, 'UTF-8'),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{lot_building_north}}',
                    mb_strtoupper($constituent->landmark_north, 'UTF-8'),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{lot_building_south}}',
                    mb_strtoupper($constituent->landmark_south, 'UTF-8'),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{lot_building_east}}',
                    mb_strtoupper($constituent->landmark_east, 'UTF-8'),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{lot_building_west}}',
                    mb_strtoupper($constituent->landmark_west, 'UTF-8'),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{lot_building_size}}',
                    mb_strtoupper($constituent->size, 'UTF-8'),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{lot_building_owner_name}}',
                    mb_strtoupper($constituent->owner_name, 'UTF-8'),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{lot_building_owner_contact_no}}',
                    mb_strtoupper($constituent->owner_contact_no, 'UTF-8'),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{lot_building_owner_address}}',
                    mb_strtoupper($constituent->owner_address, 'UTF-8'),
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
        
        {!! $modifiedContentBody !!}
    </div>

    <div class="ap-content-details-photo">
        <table width="100%">
            <tr>
                <td width="50%">
                    @if(hasArrayKey($options, 'with_applicant_photo') && $options['with_applicant_photo'])

                    <div class="ap-content-photo">
                        @if($document->constituent_type_id == 2)
                            @if($constituent->photo)
                                <img src="{{ getDOAsset($constituent->photo)}}">
                            @else 
                            <div 
                                style="
                                    width: 80px;
                                    height: 80px;
                                    background-color: #e5e5e5;
                                    color: #555;
                                    font-size: 14px;
                                    font-weight: bold;
                                    border-radius: 50%;
                                    display: flex;
                                    align-items: center;
                                    justify-content: center;
                                    text-align: center;
                                "
                            >
                                {{ $initials ?: 'NO LOGO' }}
                            </div>
                            @endif
                        @elseif($document->constituent_type_id == 3)
                            @if($constituent->owner_photo)
                                <img src="{{ getDOAsset($constituent->owner_photo)}}">
                            @else
                                 <div 
                                    style="
                                        width: 80px;
                                        height: 80px;
                                        background-color: #e5e5e5;
                                        color: #555;
                                        font-size: 14px;
                                        font-weight: bold;
                                        border-radius: 50%;
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                        text-align: center;
                                    "
                                >
                                    {{ $initials ?: 'NO LOGO' }}
                                </div>
                            @endif
                        @elseif($document->constituent_type_id == 4)
                            @if($constituent->owner_photo)
                                <img src="{{ getDOAsset($constituent->owner_photo)}}">
                            @else 
                                 <div 
                                    style="
                                        width: 80px;
                                        height: 80px;
                                        background-color: #e5e5e5;
                                        color: #555;
                                        font-size: 14px;
                                        font-weight: bold;
                                        border-radius: 50%;
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                        text-align: center;
                                    "
                                >
                                    {{ $initials ?: 'NO LOGO' }}
                                </div>
                            @endif
                        @endif
                    </div>

                    @endif
                    
                    @if(hasArrayKey($options, 'with_applicant_signature') && $options['with_applicant_signature'])

                    <div class="ap-content-applicant-signature">
                        
                        <small>
                            APPLICANT SIGNATURE
                        </small>
                    </div>

                    @endif

                    
                </td>
                <td width="25%">
                    @if(hasArrayKey($options, 'with_left_thumbmark') && $options['with_left_thumbmark'])

                        @if($constituent->left_thumbmark)
                        <div class="ap-content-thumbmark-container">
                            <small>
                                LEFT THUMB
                            </small>
                            <div class="ap-content-photo">
                                <img src="{{ getDOAsset($constituent->left_thumbmark)}}">
                            </div>
                        </div>
                        @else
                        <div class="ap-content-without-thumbmark-container">
                            <small>
                                LEFT THUMB
                            </small>
                            <div class="ap-content-thumbmark">
                                
                            </div>
                        </div>
                        @endif
                    
                    @endif
                </td>
                <td width="25%">
                    @if(hasArrayKey($options, 'with_right_thumbmark') && $options['with_right_thumbmark'])

                        @if($constituent->right_thumbmark)
                        <div class="ap-content-thumbmark-container">
                            <small>
                                RIGHT THUMB
                            </small>
                            <div class="ap-content-photo">
                                <img src="{{ getDOAsset($constituent->right_thumbmark) }}">
                            </div>
                        </div>
                        @else
                        <div class="ap-content-without-thumbmark-container">
                            <small>
                                RIGHT THUMB
                            </small>
                            <div class="ap-content-thumbmark">
                                
                            </div>
                        </div>
                        @endif
                    
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <div class="ap-content-details-signature">
        <table width="100%">
            <tr>
                <td width="50%">
                    @if(hasArrayKey($options, 'with_left_approval') && $options['with_left_approval'])
                    <div>
                        <small>
                            {{$approvals['left_approval']['label'] ?? ''}}
                        </small>
                        
                        @if(hasArrayKey($options, 'with_left_approval_signature') && $options['with_left_approval_signature'] && $document->left_signature)
                        <div class="ap-content-approval-with-signature">
                         
                                @if($document->left_signature)
                                    <img src="{{ getDOAsset($document->left_signature, "blank")}}">
                                @else 
                                    <div 
                                    style="
                                        width: 80px;
                                        height: 80px;
                                        background-color: #e5e5e5;
                                        color: #555;
                                        font-size: 14px;
                                        font-weight: bold;
                                        border-radius: 50%;
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                        text-align: center;
                                    "
                                >
                                    {{ $initials ?: 'NO LOGO' }}
                                </div>
                                @endif
                            
                            <p>
                                {{data_get($approvals, 'left_approval.name')}}
                            </p>
                            <small>
                                {{data_get($approvals, 'left_approval.position')}}
                            </small>
                        </div>
                        @else
                        <div class="ap-content-approval-without-signature">
                            <p>
                                {{data_get($approvals, 'left_approval.name')}}
                            </p>
                            <small>
                                {{data_get($approvals, 'left_approval.position')}}
                            </small>
                        </div>
                        @endif

                    </div>
                    @endif

                    @if(hasArrayKey($options, 'with_left_approval_substitute') && $options['with_left_approval_substitute'])
                    <div class="ap-mtop-10">
                        <small>
                            {{$approvals['left_approval_substitute']['label'] ?? ''}}
                        </small>
                        
                        @if(hasArrayKey($options, 'with_left_approval_substitute_signature') && $options['with_left_approval_substitute_signature'] && $document->left_signature_substitute)
                        <div class="ap-content-approval-with-signature">
                        @if($document->left_signature_substitute)
                        <img src="{{ getDOAsset($document->left_signature_substitute, "blank") }}">
                         @else 
                         <div 
                                    style="
                                        width: 80px;
                                        height: 80px;
                                        background-color: #e5e5e5;
                                        color: #555;
                                        font-size: 14px;
                                        font-weight: bold;
                                        border-radius: 50%;
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                        text-align: center;
                                    "
                                >
                                    {{ $initials ?: 'NO LOGO' }}
                                </div>
                                @endif  
                            <p>
                                {{data_get($approvals, 'left_approval_substitute.name')}}
                            </p>
                            <small>
                                {{data_get($approvals, 'left_approval_substitute.position')}}
                            </small>
                        </div>
                        @else
                        <div class="ap-content-approval-without-signature">
                            <p>
                                {{data_get($approvals, 'left_approval_substitute.name')}}
                            </p>
                            <small>
                                {{data_get($approvals, 'left_approval_substitute.position')}}
                            </small>
                        </div>
                        @endif

                    </div>
                    @endif
                </td>
                <td width="50%">
                    @if(hasArrayKey($options, 'with_right_approval') && $options['with_right_approval'])
                    <div>
                        <small>
                            {{$approvals['right_approval']['label'] ?? ''}}
                        </small>
    
                        @if(hasArrayKey($options, 'with_right_approval_signature') && $options['with_right_approval_signature'] && $document->right_signature)
                        <div class="ap-content-approval-with-signature">
                            <img src="{{ getDOAsset($document->right_signature, "blank")  }}">
                            <p>
                                {{data_get($approvals, 'right_approval.name')}}
                            </p>
                            <small>
                                {{data_get($approvals, 'right_approval.position')}}
                            </small>
                        </div>
                        @else
                        <div class="ap-content-approval-without-signature">
                            <p>
                                {{data_get($approvals, 'right_approval.name')}}
                            </p>
                            <small>
                                {{data_get($approvals, 'right_approval.position')}}
                            </small>
                        </div>
                        @endif

                    </div>
                    @endif

                    @if(hasArrayKey($options, 'with_right_approval_substitute') && $options['with_right_approval_substitute'])
                    <div class="ap-mtop-10">
                        <small>
                            {{$approvals['right_approval_substitute']['label'] ?? ''}}
                        </small>
    
                        @if(hasArrayKey($options, 'with_right_approval_substitute_signature') && $options['with_right_approval_substitute_signature'] && $document->right_signature)
                        <div class="ap-content-approval-with-signature">
                            @if($document->right_signature_substitute)
                            <img src="{{ getDOAsset($document->right_signature_substitute, "blank")  }}">
                            @else
                            <div 
                                    style="
                                        width: 80px;
                                        height: 80px;
                                        background-color: #e5e5e5;
                                        color: #555;
                                        font-size: 14px;
                                        font-weight: bold;
                                        border-radius: 50%;
                                        display: flex;
                                        align-items: center;
                                        justify-content: center;
                                        text-align: center;
                                    "
                                >
                                    {{ $initials ?: 'NO LOGO' }}
                                </div>
                                @endif
                            <p>
                                {{data_get($approvals, 'right_approval_substitute.name')}}
                            </p>
                            <small>
                                {{data_get($approvals, 'right_approval_substitute.position')}}
                            </small>
                        </div>
                        @else
                        <div class="ap-content-approval-without-signature">
                            <p>
                                {{data_get($approvals, 'right_approval_substitute.name')}}
                            </p>
                            <small>
                                {{data_get($approvals, 'right_approval_substitute.position')}}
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
                            @if(hasArrayKey($options, 'with_barangay_id') && $options['with_barangay_id'])
                            <tr>
                                <td width="40%">
                                    <small class="ap-label">
                                        BARANGAY ID:
                                    </small>
                                </td>
                                <td width="60%">
                                    <div class="ap-text">
                                        @if(hasArrayKey($content, 'barangay_id') && $content['barangay_id'])
                                            <small>
                                                {{$content['barangay_id']}}
                                            </small>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endif
                
                            @if(hasArrayKey($options, 'with_control_no') && $options['with_control_no'])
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
                
                            @if(hasArrayKey($options, 'with_or_no') && $options['with_or_no'])
                            <tr>
                                <td width="40%">
                                    <small class="ap-label">
                                        O.R. NO:
                                    </small>
                                </td>
                                <td width="60%">
                                    <div class="ap-text">
                                        @if(hasArrayKey($content, 'or_no') && $content['or_no'])
                                            <small>
                                                {{$content['or_no']}}
                                            </small>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endif
                
                            @if(hasArrayKey($options, 'with_or_amount') && $options['with_or_amount'])
                            <tr>
                                <td width="40%">
                                    <small class="ap-label">
                                        O.R. AMOUNT:
                                    </small>
                                </td>
                                <td width="60%">
                                    <div class="ap-text">
                                        @if(hasArrayKey($content, 'or_amount') && $content['or_amount'])
                                            <small>
                                                P {{ number_format($content['or_amount'], 2) }}
                                            </small>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endif
                            
                            @if($document->constituent_type_id == 2)
                                @if(hasArrayKey($options, 'with_res_cert_no') && $options['with_res_cert_no'])
                                <tr>
                                    <td width="40%">
                                        <small class="ap-label">
                                            RESIDENT NO:
                                        </small>
                                    </td>
                                    <td width="60%">
                                        <div class="ap-text">
                                            @if(hasArrayKey($content, 'res_cert_no') && $content['res_cert_no'])
                                                <small>
                                                    {{$content['res_cert_no']}}
                                                </small>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endif
                            @endif
 
                            @if(hasArrayKey($options, 'with_ctc_no') && $options['with_ctc_no'])
                                <tr>
                                    <td width="40%">
                                        <small class="ap-label">
                                            CTC NO:
                                        </small>
                                    </td>
                                    <td width="60%">
                                        <div class="ap-text">
                                            @if(hasArrayKey($content, 'ctc_no') && $content['ctc_no'])
                                                <small>
                                                    {{$content['ctc_no']}}
                                                </small>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endif
 
                                @if(hasArrayKey($options, 'with_ctc_date') && $options['with_ctc_date'])
                                <tr>
                                    <td width="40%">
                                        <small class="ap-label">
                                            CTC DATE:
                                        </small>
                                    </td>
                                    <td width="60%">
                                        <div class="ap-text">
                                            @if(hasArrayKey($content, 'ctc_date') && $content['ctc_date'])
                                                <small>
                                                    {{mb_strtoupper((new \Carbon\Carbon($content['ctc_date'], 'UTF-8'))->format('F d, Y') )}}
                                                </small>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endif
 
                                @if(hasArrayKey($options, 'with_ctc_place') && $options['with_ctc_place'])
                                <tr>
                                    <td width="40%">
                                        <small class="ap-label">
                                            CTC PLACE:
                                        </small>
                                    </td>
                                    <td width="60%">
                                        <div class="ap-text">
                                            @if(hasArrayKey($content, 'ctc_place') && $content['ctc_place'])
                                                <small>
                                                    {{mb_strtoupper($content['ctc_place'] , 'UTF-8')}}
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