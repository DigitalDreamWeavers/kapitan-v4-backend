<div class="ap-header">
    <table class="ap-header-table">
        <tbody>
            <tr>
                <td width="20%">
                    <div class="ap-header-logo">
                        @if($barangay->barangay_logo)
                            <img src="{{ getDOAsset($barangay->barangay_logo) }} }}" height="150" width="150">
                        @else
                            <div style="
                                                    width: 100px;
                                                    height: 100px;
                                                    background-color: #e5e5e5;
                                                    color: #555;
                                                    font-size: 14px;
                                                    font-weight: bold;
                                                    border-radius: 50%;
                                                    display: flex;
                                                    align-items: center;
                                                    justify-content: center;
                                                    text-align: center;
                                                ">
                                {{ $initials ?: 'NO LOGO' }}
                            </div>
                        @endif
                    </div>

                </td>
                <td class="ap-header-table-text" width="60%">
                    <p class="ap-header-republic">REPUBLIC OF THE PHILIPPINES</p>
                    <p class="ap-header-city">{{strtoupper($barangay->barangay->name)}}</p>
                    <p class="ap-header-barangay">BARANGAY {{strtoupper($barangay->city->name)}}</p>
                    <p class="ap-header-office">OFFICE OF THE PUNONG BARANGAY</p>
                </td>
                <td width="20%">
                    <div class="ap-header-logo">
                        @if($barangay->city_logo)
                            <img src="{{ getDOAsset($barangay->city_logo)  }}" height="150" width="150">
                        @else
                            <div style="
                                                    width: 100px;
                                                    height: 100px;
                                                    background-color: #e5e5e5;
                                                    color: #555;
                                                    font-size: 14px;
                                                    font-weight: bold;
                                                    border-radius: 50%;
                                                    display: flex;
                                                    align-items: center;
                                                    justify-content: center;
                                                    text-align: center;
                                                ">
                                {{ $initials ?: 'NO LOGO' }}
                            </div>
                        @endif
                    </div>
                </td>
            </tr>
        </tbody>
    </table>

    <div class="ap-header-border">
        @if($template->header_border)
            <img src="{{ getDOAsset($template->header_border) }}">
        @else
            <img src="{{ asset('assets/images/default-border.png') }}">
        @endif
    </div>
</div>