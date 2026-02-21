<div class="ap-header" style="text-align: center; padding-bottom: 1rem;">
    <!-- Logos Row (No Gaps Between) -->
    <div style="display: inline-flex; justify-content: center; align-items: center; gap: 10px;">
        <img src="{{ asset('assets/images/tambo/brgy_logo.jpg') }}" alt="Barangay Logo"
            style="width: 125px; height: 125px; object-fit: contain;" />

        <img src="{{ asset('assets/images/tambo/bagong_pilipinas.jpg') }}" alt="Center Logo"
            style="width: 125px; height: 125px; object-fit: contain;" />

        <img src="{{ asset('assets/images/tambo/city_logo.jpg') }}" alt="City Logo"
            style="width: 125px; height: 125px; object-fit: contain;" />
    </div>

    <!-- Header Text -->
    <div style="margin-top: 0.5rem;">
        <p class="ap-header-republic">REPUBLIC OF THE PHILIPPINES</p>
        <p class="ap-header-city">{{mb_strtoupper($barangay->city_name, 'UTF-8')}}</p>
        <p class="ap-header-barangay">BARANGAY {{mb_strtoupper($barangay->barangay_name, 'UTF-8')}}</p>
        <p class="ap-header-office">OFFICE OF THE PUNONG BARANGAY</p>
    </div>

    <!-- Border Divider -->
    <div class="ap-header-border" style="margin-top: 1rem;">
        <img src="{{ asset('assets/images/default-border.png') }}" alt="Default Border" style="width: 100%; height: 60px;" />
    </div>
</div>

                        