<div class="ap-content">

    @if($identification->constituent_type_id == 1)

        <table class="ap-content-table" style="width: 100%; font-family: Arial, sans-serif;">
            <tr>
                <td width="30%">
                    <div class="ap-content-photo" style="text-align: center;">
                        <img src="{{ getDOAsset($constituent->photo) }}"
                            style="width: 100px; height: auto; object-fit: cover;">
                    </div>

                    <div class="ap-content-signature" style="text-align: center;">
                        @if($options['with_applicant_signature'])
                            <img src="{{ getDOAsset($constituent->information->signature) }}"
                                style="width: 80px; height: 30px; object-fit: contain; display: block; margin: 0 auto 0.2rem;">
                        @endif

                        <div class="ap-line" style="width: 100px; border-top: 1px solid #000; margin: 0 auto 0.2rem;"></div>

                        <small style="font-size: 10px;">
                            Bearer’s Signature
                        </small>
                    </div>
                </td>
                <td width="70%">
                    <span style="background-color: darkblue; font-weight: bold; color: white; font-size: 10px;">I.D.
                        NO.</span>
                    <span style="font-weight: bold; font-size: 10px;">{{ $constituent->code ?: 'N/A' }}</span>
                    <div class="ap-content-details"
                        style="font-size: 12px; line-height: 1.4; border: 1px solid #ccc; border-radius: 5px; padding: 10px; border-color: darkblue;">

                        @php
                            $fields = [
                                'NAME' => $constituent->fullName(),
                                'ADDRESS' => $constituent->address,
                                'PLACE OF BIRTH' => $constituent->information->place_of_birth ?? 'N/A',
                                'DATE OF BIRTH' => $constituent->date_of_birth,
                            ];
                        @endphp

                        @foreach($fields as $label => $value)
                            <div class="ap-detail-row" style="margin-bottom: 0.3rem;">
                                <b style="font-size: 10px">{{ $label }}:</b>
                                <span style="display: inline-block; text-indent: -60px; padding-left: 60px; font-size: 10px">
                                    <u>{{ $value }}</u>
                                </span>
                            </div>
                        @endforeach
                    </div>
                </td>
            </tr>
        </table>
    @endif
</div>