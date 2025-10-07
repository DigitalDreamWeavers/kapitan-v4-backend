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
                            <div class="ap-details">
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
                                <small>
                                    FULL NAME
                                </small>
                                <p>
                                    {{ $name }}
                                </p>
                            </div>
                        </td>
                        <td width="30%">
                            <div class="ap-details">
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
                            <div class="ap-details">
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

    <div style="margin-top: -15px;">
        <table width="100%">
            <tr>
                <td>
                    @if(is_array($options) && hasArrayKey($options, 'with_approval') && $options['with_approval'])
                        <div class="ap-approval" style="text-align: right; padding-right: 2rem;">
                            @if(!empty($approvals['signature']))
                                <img src="{{ getDOAsset($approvals['signature'], 'blank') }}" alt="Signature"
                                    style="width: 80px; height: 30px; object-fit: contain; display: inline-block;">
                            @endif

                            <p style="font-weight: bold; margin: 0; font-size: 10px;">{{ $approvals['name'] }}</p>
                            <small style="font-size: 7px;">{{ $approvals['position'] }}</small>
                        </div>
                    @elseif(is_object($options) && property_exists($options, 'with_approval') && $options->with_approval)
                                    <div class="ap-approval" style="text-align: right; padding-right: 2rem;">
                                        @if(!empty($approvals->signature))
                                            <img src="{{ getDOAsset($approvals->signature, 'blank') }}" alt="Signature"
                                                style="width: 80px; height: 30px; object-fit: contain; display: inline-block;">
                                        @endif

                                        <p style="font-weight: bold; margin: 0; font-size: 10px;">{{ $approvals->name }}</p>
                                        <small style="font-size: 7px;">{{ $approvals->position }}</small>
                                    </div>
                        </table>
                    @endif
        </td>
        </tr>
        </table>
    </div>

    <div class="ap-content-footer">

        <table width="100%">
            <td width="30%">
                <div>
                    <img src="data:image/png;base64, {!! $qrBase64   !!} " width="70" height="70"
                        style="display: block; margin-left: auto; margin-right: auto;">
                </div>
            </td>
            <td width="70%" style="margin-left: 10px;">
                <small>
                    IN CASE OF LOSS, RETURN TO:
                </small>

                <div class="ap-details-first">
                    <small style="font-family: ArialItalic">
                        {{tenant()->address}}
                    </small>
                </div>
                <div class="ap-details">
                    <small style="font-family: ArialItalic">
                        Contact Info: {{tenant()->contact_no}}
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