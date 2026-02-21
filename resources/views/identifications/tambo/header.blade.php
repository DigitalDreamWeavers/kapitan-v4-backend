<div class="ap-header"
    style="background: url('{{ asset('assets/images/tambo/id-header.jpg') }}') no-repeat center center;margin: 0; padding: 0; font-family: Arial, sans-serif;">
    <table class="ap-header-table" style="border-collapse: collapse; width: 100%; padding: 0; margin: 0;">
        <tbody>
            <tr>
                <td width="20%" style="padding: 0; margin: 0;">
                    <div class="ap-header-logo" style="text-align: center; padding: 0; margin: 0;">
                        <img src="{{ getDOAsset($profile->barangay_logo) }}" height="30" width="30"
                            style="display: block; margin: 0 auto;">
                    </div>
                </td>
                <td class="ap-header-table-text" width="60%" style="text-align: center; padding: 0; margin: 0;">
                    <p style="font-weight: bold; font-size: 10px; margin: 0;">REPUBLIC OF THE PHILIPPINES</p>
                    <p style="font-weight: bold; font-size: 10px; margin: 0;">NATIONAL CAPITAL REGION</p>
                    <p style="font-weight: bold; font-size: 10px; margin: 0;">City/Municipality of PARAÑAQUE</p>
                    <p style="font-weight: bold; font-size: 10px; color: blue; margin: 0;">BARANGAY
                        {{ mb_strtoupper($profile->barangay->name, 'UTF-8') }}
                    </p>
                </td>
                <td width="20%" style="padding: 0; margin: 0;">
                    <div class="ap-header-logo" style="text-align: center; padding: 0; margin: 0;">
                        <img src="{{ getDOAsset($profile->city_logo) }}" height="30" width="30"
                            style="display: block; margin: 0 auto;">
                    </div>
                </td>
            </tr>
        </tbody>
    </table>

    <div class="ap-header-title" style="background: darkblue; padding: 2px 0; text-align: center; margin: 0;">
        <p style="color: white; font-weight: bold; font-size: 12px; margin: 0;">
            BARANGAY I.D
        </p>
    </div>
</div>