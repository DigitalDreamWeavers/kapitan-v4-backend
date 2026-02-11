<!-------- resources/views/documents/tambo/header.blade.php ---------->
@php
    // Convert Windows path to file:// URL for wkhtmltopdf
    $brgyLogoPath = 'file:///' . str_replace('\\', '/', public_path('assets/images/tambo/brgy_logo.jpg'));
    $bagongPilipinasPath = 'file:///' . str_replace('\\', '/', public_path('assets/images/tambo/bagong_pilipinas.jpg'));
    $cityLogoPath = 'file:///' . str_replace('\\', '/', public_path('assets/images/tambo/city_logo.jpg'));
@endphp

<div class="ap-header" style="text-align: center; padding-bottom: 1rem;">
    <!-- Logos Row (No Gaps Between) -->
    <div style="display: inline-flex; justify-content: center; align-items: center; gap: 10px;">
        <img src="{{ $brgyLogoPath }}" alt="Barangay Logo"
            style="width: 125px; height: 125px; object-fit: contain;" />

        <img src="{{ $bagongPilipinasPath }}" alt="Center Logo"
            style="width: 125px; height: 125px; object-fit: contain;" />

        <img src="{{ $cityLogoPath }}" alt="City Logo"
            style="width: 125px; height: 125px; object-fit: contain;" />
    </div>

    <!-- Header Text -->
    <div style="margin-top: 0.5rem; font-family: 'Noto Serif', serif, cursive;">
        <p style="font-size: 13px; margin: 0; font-weight: bold;">REPUBLIC OF THE PHILIPPINES</p>
        <p style="font-size: 25px; margin: 0; font-weight: bold;">CITY OF PARAA`AQUE</p>
        <p style="font-size: 13px; margin: 0; font-weight: 600;">METRO MANILA</p>
        <p style="font-size: 25px; margin: 0; font-weight: bold;">OFFICE OF TAMBO BARANGAY COUNCIL</p>
    </div>

    <!-- Border Divider -->
    <!-- <div class="ap-header-border" style="margin-top: 1rem;">
        <img src="{{ asset('assets/images/default-border.png') }}" alt="Default Border" style="width: 100%; height: 60px;" />
    </div> -->
</div>
