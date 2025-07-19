<div class="ap-content">

    <div class="ap-content-watermark">
        @if (tenant()->barangay_logo)
            <img src="{{ getDOAsset(tenant()->barangay_logo) }}">
        @endif
    </div>

    <h3>
        IN CASE OF EMERGENCY
    </h3>

    @if($identification->constituent_type_id == 1)

        <div class="ap-content-details">
            <div class="ap-other">
                <table width="100%">
                    <tr>
                        <td width="70%">
                            @php
                                $name = 'N/A';

                                if (!empty($constituent->information->emergency_contact)) {
                                    $contact = $constituent->information->emergency_contact;

                                    if (is_array($contact) && !empty($contact['name'])) {
                                        $name = $contact['name'];
                                    } elseif (is_object($contact) && !empty($contact->name)) {
                                        $name = $contact->name;
                                    }
                                }
                            @endphp
                            <div class="ap-details">
                                <small>
                                    FULL NAME
                                </small>
                                <p>
                                    {{ $name }}
                                </p>
                            </div>
                        </td>
                        <td width="30%">
                            @php
                                $contact_no = 'N/A';

                                if (!empty($constituent->information->emergency_contact)) {
                                    $contact = $constituent->information->emergency_contact;

                                    if (is_array($contact) && !empty($contact['contact_no'])) {
                                        $contact_no = $contact['contact_no'];
                                    } elseif (is_object($contact) && !empty($contact->contact_no)) {
                                        $contact_no = $contact->contact_no;
                                    }
                                }
                            @endphp
                            <div class="ap-details">
                                <small>
                                    CONTACT NO
                                </small>
                                <p>
                                    {{ $contact_no }}
                                </p>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td colspan="2" width="100%">
                            @php
                                $address = 'N/A';

                                if (!empty($constituent->information->emergency_contact)) {
                                    $contact = $constituent->information->emergency_contact;

                                    if (is_array($contact) && !empty($contact['address'])) {
                                        $address = $contact['address'];
                                    } elseif (is_object($contact) && !empty($contact->address)) {
                                        $address = $contact->address;
                                    }
                                }
                            @endphp
                            <div class="ap-details">
                                <small>
                                    ADDRESS
                                </small>
                                <p>
                                    {{ $address }}
                                </p>
                            </div>
                        </td>
                    </tr>
                </table>
            </div>

        </div>

    @endif

    <div class="ap-content-approvals">

        <table width="100%">
            <tr>
                <td>
                    @if($options['with_approval'])
                        <div class="ap-approval" style="margin-top: 20px; text-align: right; padding-right: 2rem;">
                            @if(!empty($approvals['signature']))
                                <img src="{{ getDOAsset($approvals['signature']) }}" alt="Signature"
                                    style="width: 80px; height: 30px; object-fit: contain; display: inline-block;">
                            @endif

                            <p style="font-weight: bold; margin: 0;">{{ $approvals['name'] }}</p>
                            <small>{{ $approvals['position'] }}</small>
                        </div>
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <div class="ap-content-footer">

        <table width="100%">
            <td width="30%">
                <div>
                    <img src="data:image/png;base64, {!! $base64encode !!} " width="70" height="70"
                        style="display: block; margin-left: auto; margin-right: auto;">
                </div>
            </td>
            <td width="70%" style="margin-left: 10px;">
                <small>
                    IN CASE OF LOSS, RETURN TO:
                </small>

                <div class="ap-details-first">
                    <small style="font-family: ArialItalic">
                        {{$profile->address}}
                    </small>
                </div>
                <div class="ap-details">
                    <small style="font-family: ArialItalic">
                        Contact Info: {{$profile->contact_no}}
                    </small>
                </div>
                <div class="ap-details-last">
                    <small style="font-family: ArialItalic">
                        &copy; Barangay Comprehensive Management Platform (BCMP)
                    </small>
                </div>
            </td>
        </table>


    </div>
</div>