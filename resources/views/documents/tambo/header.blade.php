<div class="ap-header" style="text-align: center; padding-bottom: 1rem;">
    <!-- Logos Row (No Gaps Between) -->
    <div style="display: inline-flex; justify-content: center; align-items: center; gap: 10px;">
        <img src="{{ asset('assets/images/tambo/brgy_logo.jpg') }}" alt="Barangay Logo"
            style="width: 110px; height: 110px; object-fit: contain;" />

        <img src="{{ asset('assets/images/tambo/bagong_pilipinas.jpg') }}" alt="Center Logo"
            style="width: 110px; height: 110px; object-fit: contain;" />

        <img src="{{ asset('assets/images/tambo/city_logo.jpg') }}" alt="City Logo"
            style="width: 110px; height: 110px; object-fit: contain;" />
    </div>

    <!-- Header Text -->
    <div style="margin-top: 0.5rem;">
        <p style="font-size: 13px; margin: 0; font-weight: bold;">REPUBLIC OF THE PHILIPPINES</p>
        <p style="font-size: 25px; margin: 0; font-weight: bold;">CITY OF PARAÑAQUE</p>
        <p style="font-size: 13px; margin: 0; font-weight: 600;">METRO MANILA</p>
        <p style="font-size: 25px; margin: 0; font-weight: bold;">Office of Tambo Barangay Council</p>
    </div>

    <!-- Border Divider -->
    <div class="ap-header-border" style="margin-top: 1rem;">
        @if($template->header_border)
            <img src="{{ getDOAsset($template->header_border) }}" alt="Header Border" style="width: 100%; height: 60px;" />
        @else
            <img src="{{ asset('assets/images/default-border.png') }}" alt="Default Border" style="width: 100%; height: 60px;" />
        @endif
    </div>
</div>
