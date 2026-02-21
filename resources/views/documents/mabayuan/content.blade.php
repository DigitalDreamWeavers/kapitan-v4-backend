<div class="ap-content-content">

    <div class="ap-content-watermark">
        @if ($barangay->barangay_logo)
            <img src="{{ env('CDN_URL', '') . '/storage/' . $barangay->barangay_logo }}">
        @endif
    </div>

    {{-- <p class="ap-content-title">
        @if(data_get($content, 'title'))
            {{mb_strtoupper(data_get($content, 'title', 'UTF-8'))}}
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
                    mb_strtoupper($constituent->place_of_birth, 'UTF-8'),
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
                    $constituent->civil_status
                        ? mb_strtoupper($constituent->civilStatuses[$constituent->civil_status], 'UTF-8')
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
                    mb_strtoupper($constituent->north, 'UTF-8'),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{lot_building_south}}',
                    mb_strtoupper($constituent->south, 'UTF-8'),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{lot_building_east}}',
                    mb_strtoupper($constituent->east, 'UTF-8'),
                    $modifiedContentBody
                );

                $modifiedContentBody = str_replace(
                    '{{lot_building_west}}',
                    mb_strtoupper($constituent->west, 'UTF-8'),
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
                    '{{' . $input['key'] . '}}',
                    $input['value'],
                    $modifiedContentBody
                );

                endforeach;
                
            endif;

            if(count($tables)):

                foreach($tables as $table):

                    $modifiedContentBody = str_replace(
                        '{{' . $table['key'] . '}}',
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
                    @if(data_get($options, 'with_applicant_photo'))

                    <div class="ap-content-photo">
                        @if($document->constituent_type_id == 2)
                            @if($constituent->photo)
                                <img src="{{ env('CDN_URL', '') . '/storage/' . $constituent->photo}}">
                            @endif
                        @elseif($document->constituent_type_id == 3)
                            @if($constituent->owner_photo)
                                <img src="{{ env('CDN_URL', '') . '/storage/' . $constituent->owner_photo}}">
                            @endif
                        @elseif($document->constituent_type_id == 4)
                            @if($constituent->owner_photo)
                                <img src="{{ env('CDN_URL', '') . '/storage/' . $constituent->owner_photo}}">
                            @endif
                        @endif
                    </div>

                    @endif

                </td>
                <td width="50%" style="vertical-align: middle;">
                    
                    <table width="100%">
                        @if(data_get($options, 'with_barangay_id'))
                        <tr>
                            <td width="40%">
                                <small class="ap-label">
                                    Barangay ID
                                </small>
                            </td>
                            <td width="5%">
                                <small class="ap-label">
                                    :
                                </small>
                            </td>
                            <td width="55%">
                                @if(data_get($content, 'barangay_id'))
                                    <small class="ap-text">
                                        {{data_get($content, 'barangay_id')}}
                                    </small>
                                @endif
                            </td>
                        </tr>
                        @endif

                        @if(data_get($options, 'with_control_no'))
                        <tr>
                            <td width="40%">
                                <small class="ap-label">
                                    Control No.
                                </small>
                            </td>
                            <td width="5%">
                                <small class="ap-label">
                                    :
                                </small>
                            </td>
                            <td width="55%">
                                <small class="ap-text">
                                    {{$document->code}}
                                </small>
                            </td>
                        </tr>
                        @endif
            
                        @if(data_get($options, 'with_or_no'))
                        <tr>
                            <td width="35%">
                                <small class="ap-label">
                                    O.R. No.
                                </small>
                            </td>
                            <td width="5%">
                                <small class="ap-label">
                                    :
                                </small>
                            </td>
                            <td width="60%">
                                @if(data_get($content, 'or_no'))
                                    <small class="ap-text">
                                        {{data_get($content, 'or_no')}}
                                    </small>
                                @endif
                            </td>
                        </tr>
                        @endif

                        @if(data_get($options, 'with_ctc_no'))
                        <tr>
                            <td width="35%">
                                <small class="ap-label">
                                CTC No.
                                </small>
                            </td>
                            <td width="5%">
                                <small class="ap-label">
                                    :
                                </small>
                            </td>
                            <td width="60%">
                                @if(data_get($content, 'ctc_no'))
                                    <small class="ap-text">
                                        {{data_get($content, 'ctc_no')}}
                                    </small>
                                @endif
                            </td>
                        </tr>
                        @endif

                        @if(data_get($options, 'with_ctc_date'))
                        <tr>
                            <td width="35%">
                                <small class="ap-label">
                                CTC Date
                                </small>
                            </td>
                            <td width="5%">
                                <small class="ap-label">
                                    :
                                </small>
                            </td>
                            <td width="60%">
                                @if(data_get($content, 'ctc_date'))
                                    <small class="ap-text">
                                        {{data_get($content, 'ctc_date')}}
                                    </small>
                                @endif
                            </td>
                        </tr>
                        @endif
                    </table>
                </td>
            </tr>
        </table>
    </div>

    <div class="ap-content-signature">
        <table width="100%">
            <tr>
                <td width="50%">
                    @if(data_get($options, 'with_applicant_signature'))
    
                    <div class="ap-content-applicant-signature">
                        
                        <small>
                            Applicant Signature
                        </small>
                    </div>
    
                    @endif
                </td>
                <td width="50%"></td>
            </tr>
        </table>
    </div>

    <div class="ap-content-details-signature">
        <table width="100%">
            <tr>
                <td width="50%">
                    @if(data_get($options, 'with_left_approval'))
                    <div>
                        <small>
                            {{data_get($approvals, 'left_approval.label')}}
                        </small>
                        
                        @if(data_get($options, 'with_left_approval_signature') && $document->left_signature)
                        <div class="ap-content-approval-with-signature">
                            <img src="{{ env('CDN_URL', '') . '/storage/' . $document->left_signature}}">
                            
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

                    @if(data_get($options, 'with_left_approval_substitute'))
                    <div class="ap-mtop-10">
                        <small>
                            {{data_get($approvals, 'left_approval_substitute.label')}}
                        </small>
                        
                        @if(data_get($options, 'with_left_approval_substitute_signature') && $document->left_signature_substitute)
                        <div class="ap-content-approval-with-signature">
                            <img src="{{ env('CDN_URL', '') . '/storage/' . $document->left_signature_substitute}}">
                            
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
                    @if(data_get($options, 'with_right_approval'))
                    <div>
                        <small>
                            {{data_get($approvals, 'right_approval.label')}}
                        </small>
    
                        @if(data_get($options, 'with_right_approval_signature') && $document->right_signature)
                        <div class="ap-content-approval-with-signature">
                            <img src="{{ env('CDN_URL', '') . '/storage/' . $document->right_signature }}">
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

                    @if(data_get($options, 'with_right_approval_substitute'))
                    <div class="ap-mtop-10">
                        <small>
                            {{data_get($approvals, 'right_approval_substitute.label')}}
                        </small>
    
                        @if(data_get($options, 'with_right_approval_substitute_signature') && $document->right_signature)
                        <div class="ap-content-approval-with-signature">
                            <img src="{{ env('CDN_URL', '') . '/storage/' . $document->right_signature_substitute }}">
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
        
    </div>

    <div class="ap-content-tagline">
        <img src="{{ asset('assets/images/mabayuan/tagline.jpg') }}" width="320" height="70" alt="Tagline">
    </div>

</div>