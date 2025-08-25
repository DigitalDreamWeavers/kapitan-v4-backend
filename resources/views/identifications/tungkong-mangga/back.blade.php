<div class="ap-content">

    <div class="ap-content-watermark">
        @if (tenant()->barangay_logo)
            <img src="{{ getDOAsset(tenant()->barangay_logo) }}">
        @endif
    </div>

    @if($identification->constituent_type_id == 1)

        <div style="text-align: center; font-size: 10px; margin-bottom: 5px; padding: 25px;">
            <p>
                This identification card certifies that the holder is a registered resident of this barangay. 
                It is valid for official transactions, verification, and community-related purposes. 
                If found, please return to the Barangay Hall.
            </p>
        </div>

    @endif

    <div style="margin-top: -15px;">
        <table width="100%">
            <tr>
                <td>
                    @if($options['with_approval'])
                        <div class="ap-approval" style="text-align: right; padding-right: 2rem;">
                            @if(!empty($approvals['signature']))
                                <img src="{{ getDOAsset($approvals['signature'], 'blank') }}" alt="Signature"
                                    style="width: 80px; height: 30px; object-fit: contain; display: inline-block;">
                            @endif

                            <p style="font-weight: bold; margin: 0; font-size: 10px;">{{ $approvals['name'] }}</p>
                            <small style="font-size: 7px;">{{ $approvals['position'] }}</small>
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