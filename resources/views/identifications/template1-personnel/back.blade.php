<div class="ap-content">

    <div class="ap-content-watermark">
        @if (tenant()->barangay_logo)
            <img src="{{ getDOAsset(tenant()->barangay_logo) }}">
        @endif
    </div>

    <h3>
        {{ tenant()->barangay->name }}
    </h3>

    @if($identification->constituent_type_id == 2)

        <div class="ap-content-details">
            <div class="ap-other">
                <p style="font-size: 9px; text-align: justify;">
                    This identification card is issued to personnel of the Barangay for official purposes only. It must be
                    worn at all times while on duty and presented when requested by authorities. Unauthorized use, lending,
                    or duplication of this ID is strictly prohibited. In case of loss, please report immediately to the
                    Barangay Office.
                </p>
                <p style="font-size: 10px; text-align: center; margin-top: 10px; font-weight: bold;">
                    {{ tenant()->barangay->name }}<br />
                    Official Personnel Identification card
                </p>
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
                                <img src="{{ getDOAsset($approvals['signature'], 'blank') }}" alt="Signature"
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