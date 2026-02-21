<div class="ap-header">
    <table class="ap-header-table">
        <tbody>
            <tr>
                <td width="20%">
                    <div class="ap-header-logo">
                        <img src="{{ getDOAsset($barangay->barangay_logo) }}" height="120" width="120">
                    </div>
                    
                </td>
                <td class="ap-header-table-text" width="60%">
                    <p class="ap-header-republic">Republic of the Philippines</p>
                    <p class="ap-header-city">{{mb_strtoupper($barangay->province_name, 'UTF-8')}}</p>
                    <p class="ap-header-city">{{mb_strtoupper($barangay->city_name, 'UTF-8')}}</p>
                    <p class="ap-header-barangay">BARANGAY {{mb_strtoupper($barangay->barangay_name, 'UTF-8')}}</p>
                    <p class="ap-header-office">OFFICE OF THE PUNONG BARANGAY</p>
                </td>
                <td width="20%">
                    <div class="ap-header-logo">
                        <img src="{{ getDOAsset($barangay->city_logo) }}" height="120" width="120">
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
</div>