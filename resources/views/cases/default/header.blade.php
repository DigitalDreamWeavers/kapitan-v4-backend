<div class="ap-header" style="font-family: 'Times New Roman', Times, serif; margin-bottom: 20px;">
    <table class="ap-header-table" width="100%" style="border-collapse: collapse;">
        <tbody>
            <tr>
                <td width="18%" style="text-align: center; vertical-align: middle; padding: 10px;">
                    <div class="ap-header-logo">
                        <img src="{{ getDOAsset($barangay->barangay_logo) }}" height="140" width="140" style="object-fit: contain;">
                    </div>
                </td>
                <td width="64%" style="text-align: center; vertical-align: middle; padding: 10px;">
                    <p style="margin: 0 0 5px 0; font-size: 13pt; text-transform: uppercase; letter-spacing: 1px;">Republic of the Philippines</p>
                    <p style="margin: 0 0 5px 0; font-size: 14pt; font-weight: bold; text-transform: uppercase;">{{mb_strtoupper($barangay->city_name, 'UTF-8')}}</p>
                    <p style="margin: 0 0 5px 0; font-size: 14pt; font-weight: bold; text-transform: uppercase;">Barangay {{mb_strtoupper($barangay->barangay_name, 'UTF-8')}}</p>
                    <p style="margin: 10px 0 0 0; font-size: 12pt; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;">OFFICE OF THE LUPONG TAGAPAMAYAPA</p>
                </td>
                <td width="18%" style="text-align: center; vertical-align: middle; padding: 10px;">
                    <div class="ap-header-logo">
                        <img src="{{ getDOAsset($barangay->city_logo) }}" height="140" width="140" style="object-fit: contain;">
                    </div>
                </td>
            </tr>
        </tbody>
    </table>

    <div class="ap-header-border" style="margin-top: 15px; text-align: center;">
        @if($barangay->caseSetting->header_border)
            <img src="{{ getDOAsset($barangay->caseSetting->header_border) }}" style="max-width: 100%; height: auto;">
        @else
            <div style="border-bottom: 3px double #000; height: 5px; margin: 10px 0;"></div>
        @endif
    </div>
</div>
