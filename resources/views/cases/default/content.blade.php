@php
    // STRICT TEMPLATE SELECTION - Fresh evaluation every time
    $docName = mb_strtoupper(trim($caseDocument->name ?? '', 'UTF-8'));
    
    // Priority-based detection (most specific first)
    $templateType = 'default';
    if (strpos($docName, 'NATURE OF CASES') !== false || strpos($docName, 'ACTIONS TAKEN') !== false) {
        $templateType = 'nature_of_cases';
    } elseif (strpos($docName, 'BLOTTER') !== false) {
        $templateType = 'blotter_sheet';
    } elseif (strpos($docName, 'LUPON ATTENDANCE') !== false) {
        $templateType = 'lupon_attendance';
    } elseif (strpos($docName, 'MONTHLY TRANSMITTAL') !== false || strpos($docName, 'TRANSMITTAL REPORT') !== false) {
        $templateType = 'monthly_transmittal_reports';
    } elseif (strpos($docName, 'NOTICE OF HEARING') !== false && strpos($docName, 'MEDIATION') !== false) {
        $templateType = 'notice_hearing_mediation';
    } elseif (strpos($docName, 'CONCILIATION') !== false || strpos($docName, 'ATTENDANCE') !== false) {
        $templateType = 'conciliation';
    } elseif (strpos($docName, 'MEDIATION') !== false) {
        $templateType = 'mediation';
    }
    
    // Check if this is Barangay Tambo
    $brgyName = '';
    if (isset($barangay) && is_object($barangay)) {
        $brgyName = $barangay->barangay_name ?? $barangay->name ?? '';
    }
    if (empty($brgyName) && function_exists('tenant') && tenant()) {
        $brgyName = tenant()->barangay->name ?? tenant()->barangay_name ?? '';
    }
    $isTambo = stripos($brgyName, 'tambo') !== false || stripos($brgyName, 'tmb') !== false;
@endphp

@if($isTambo && $templateType === 'nature_of_cases')
    @include('cases.default.tambo_nature_of_cases')
@elseif($isTambo && $templateType === 'blotter_sheet')
    @include('cases.default.tambo_blotter_sheet')
@elseif($isTambo && $templateType === 'lupon_attendance')
    @include('cases.default.tambo_lupon_attendance')
@elseif($isTambo && $templateType === 'monthly_transmittal_reports')
    @include('cases.default.tambo_monthly_transmittal_reports')
@elseif($isTambo && $templateType === 'notice_hearing_mediation')
    @include('cases.default.tambo_notice_of_hearing_mediation')
@elseif($isTambo && $templateType === 'conciliation')
    @include('cases.default.tambo_conciliation_attendance')
@elseif($isTambo && $templateType === 'mediation')
    @include('cases.default.tambo_mediation_proceeding')
@else
    @include('cases.default.default_content')
@endif


