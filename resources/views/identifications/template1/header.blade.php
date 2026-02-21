<div class="ap-header">
    <table class="ap-header-table">
        <tbody>
            <tr>
                <td width="20%">
                    <div class="ap-header-logo">
                        <img src="{{ getDOAsset($profile->barangay_logo) }}" height="40" width="40">
                    </div>

                </td>
                <td class="ap-header-table-text" width="60%">
                    <p class="ap-header-republic">REPUBLIC OF THE PHILIPPINES</p>
                    <p class="ap-header-city">{{mb_strtoupper($profile->city->name, 'UTF-8')}}</p>
                    <p class="ap-header-barangay">BARANGAY {{mb_strtoupper($profile->barangay->name, 'UTF-8')}}</p>
                </td>
                <td width="20%">
                    <div class="ap-header-logo">
                        <img src="{{ getDOAsset($profile->city_logo) }}" height="40" width="40">
                    </div>
                </td>
            </tr>
        </tbody>
    </table>

    <div class="ap-header-title"
        style="background: <?php $view['title_background_color'] ? $view['title_background_color'] : ''?>">
        <p>
            {{$content['title']}}
        </p>
    </div>
</div>