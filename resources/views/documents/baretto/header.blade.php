<div class="ap-header" style="text-align: center; padding-bottom: 1rem;">
    <div style="display: inline-flex; justify-content: center; align-items: center; gap: 10px;">
        <img src="{{ getDOAsset($barangay->barangay_logo) }}" alt="Barangay Logo"
            style="width: 112px; height: 112px; object-fit: contain;" />

        <img src="{{ asset('assets/images/bagong_pilipinas.jpg') }}" alt="Center Logo"
            style="width: 112px; height: 112px; object-fit: contain;" />

        <img src="{{ getDOAsset($barangay->city_logo) }}" alt="City Logo"
            style="width: 112px; height: 112px; object-fit: contain;" />
    </div>

    <!-- Header Text -->
    <div style="margin-top: 0.5rem;">
        <p class="ap-header-republic" style="font-weight: bold; font-size: 17px; margin:0;">REPUBLIC OF THE PHILIPPINES
        </p>
        <p class="ap-header-city" style="font-weight: bold; font-size: 17px; margin:0;">{{ mb_strtoupper($barangay->city->name, 'UTF-8') }}</p>
        <p class="ap-header-barangay" style="font-weight: bold; font-size: 17px; margin:0;">BARANGAY {{ mb_strtoupper($barangay->barangay->name, 'UTF-8') }}</p>
        <p class="ap-header-office" style="font-weight: bold; font-size: 23px;">OFFICE OF THE PUNONG BARANGAY</p>
    </div>

    <div class="ap-header-border">
        @if($template->header_border)
            <img src="{{ getDOAsset($template->header_border) }}">
        @else
            <img src="{{ asset('assets/images/default-border.png') }}">
        @endif
    </div>
</div>