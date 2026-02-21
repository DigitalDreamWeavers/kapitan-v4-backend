{{-- NATURE OF CASES AND ACTIONS TAKEN - KP MONITORING FORM / DLG6 REPORT --}}
@php
    $barangayName = $barangay->barangay_name ?? 'TAMBO';
    
    // Get data from inputs if available, otherwise use defaults
    $inputData = [];
    foreach($inputs ?? [] as $input) {
        $inputData[$input['key'] ?? ''] = $input['value'] ?? '';
    }
    
    // Real data from inputs or defaults
    $reportingMonth = $inputData['reporting_month'] ?? mb_strtoupper(date('F', 'UTF-8'));
    $calendarYear = $inputData['calendar_year'] ?? date('Y');
    $dateAccomplished = $inputData['date_accomplished'] ?? mb_strtoupper(date('F', 'UTF-8'));
    
    $casesList = $barangayCases ?? collect([]);
    $totalCases = $casesList->count();
    
    // Calculate totals
    $civilCount = $casesList->where('case_type', 'CIVIL')->count();
    $criminalCount = $casesList->where('case_type', 'CRIMINAL')->count();
    $otherCount = $casesList->whereNotIn('case_type', ['CIVIL', 'CRIMINAL'])->count();
    $mediationCount = $casesList->where('case_level', 'MEDIATION')->count();
    $conciliationCount = $casesList->where('case_level', 'CONCILIATION')->count();
    $arbitrationCount = $casesList->where('case_level', 'ARBITRATION')->count();
    $repudiationCount = $casesList->where('status', 'REPUDIATED')->count();
    $dismissedCount = $casesList->where('status', 'DISMISSED')->count();
    $pendingCount = $casesList->where('status', 'PENDING')->count();
    $certifiedCount = $casesList->where('status', 'CERTIFIED')->count();
    
    // Pagination - 10 cases per page
    $casesPerPage = 10;
    $totalPages = $totalCases > 0 ? ceil($totalCases / $casesPerPage) : 1;
@endphp

<div class="ap-content" style="font-family: 'Times New Roman', Times, serif; font-size: 10.4pt; line-height: 1.25; padding: 0; margin: 0; width: 100%;">

    @for($pageNum = 1; $pageNum <= $totalPages; $pageNum++)
    @php
        $startIndex = ($pageNum - 1) * $casesPerPage;
        $pageCases = $casesList->slice($startIndex, $casesPerPage);
        $isLastPage = ($pageNum == $totalPages);
    @endphp
    
    @if($pageNum > 1)
    <div style="page-break-before: always;"></div>
    @endif

    {{-- Header Section - Compact Single Line Layout --}}
    <table width="100%" style="margin-bottom: 50px; border-collapse: collapse;">
        <tr>
            {{-- Left Side: Reporting Info (Compact) --}}
            <td width="25%" style="vertical-align: top; font-size: 9.4pt; line-height: 1.3;">
                <div style="margin-bottom: 6px;">
                    <span style="font-weight: bold; text-transform: uppercase;">Reporting Month:</span>
                    <span style="border-bottom: 1px solid #000; display: inline-block; min-width: 80px; font-weight: bold;">{{ $reportingMonth }}</span>
                </div>
                <div style="margin-bottom: 6px;">
                    <span style="font-weight: bold; text-transform: uppercase;">Calendar Year:</span>
                    <span style="border-bottom: 1px solid #000; display: inline-block; min-width: 80px; font-weight: bold;">{{ $calendarYear }}</span>
                </div>
                <div>
                    <span style="font-weight: bold; text-transform: uppercase;">Date Accomplished:</span>
                    <span style="border-bottom: 1px solid #000; display: inline-block; min-width: 80px; font-weight: bold;">{{ $dateAccomplished }}</span>
                </div>
            </td>
            
            {{-- Center: Title (Compact) --}}
            <td width="55%" style="vertical-align: middle; text-align: center; padding: 0 12px 6px 12px;">
                <p style="margin: 0 0 7px 0; font-size: 11.3pt; font-weight: 700; text-transform: uppercase; line-height: 1.35; letter-spacing: 0.35px;">
                    Lupon Tagapamayapa Report: Cases Filed/<br>
                    Actions Taken and Problems Encountered on KP Implementation
                </p>
                <p style="margin: 5px 0 0 0; font-size: 10.3pt; font-weight: 700; text-transform: uppercase; letter-spacing: 0.25px;">
                    Barangay {{ $barangayName }}, City of Parañaque
                </p>
            </td>
            
            {{-- Right Side: Page Number (Compact) --}}
            <td width="20%" style="vertical-align: top; text-align: right; font-size: 9.4pt;">
                <span style="font-weight: bold; text-transform: uppercase;">Page:</span>
                <span style="border-bottom: 1px solid #000; display: inline-block; min-width: 50px; font-weight: bold; text-align: center;">{{ $pageNum }}</span>
            </td>
        </tr>
    </table>

    {{-- Main Table --}}
    <table width="100%" style="border-collapse: collapse; border: 2.5px solid #000;">
        {{-- Table Header --}}
        <tr style="background-color: #d9d9d9;">
            <th rowspan="3" style="border: 1.5px solid #000; padding: 10px 5px; font-size: 10.2pt; writing-mode: vertical-rl; text-orientation: mixed; width: 35px; font-weight: bold;">
                CASE No.
            </th>
            <th rowspan="3" style="border: 1.5px solid #000; padding: 10px 5px; font-size: 10.2pt; writing-mode: vertical-rl; text-orientation: mixed; width: 90px; font-weight: bold;">
                COMPLAINANT/ RESPONDENT ET. AL. vs ET.
            </th>
            <th colspan="3" style="border: 1.5px solid #000; padding: 11px 5px; font-size: 11.2pt; text-align: center; font-weight: bold; letter-spacing: 0.5px;">
                NATURE OF CASES
            </th>
            <th colspan="7" style="border: 1.5px solid #000; padding: 11px 5px; font-size: 11.2pt; text-align: center; font-weight: bold; letter-spacing: 0.5px;">
                ACTION TAKEN
            </th>
        </tr>
        <tr style="background-color: #d9d9d9;">
            <th rowspan="2" style="border: 1.5px solid #000; padding: 9px 3px; font-size: 9.2pt; writing-mode: vertical-rl; text-orientation: mixed; width: 30px; font-weight: bold;">
                CIVIL (3a)
            </th>
            <th rowspan="2" style="border: 1.5px solid #000; padding: 9px 3px; font-size: 9.2pt; writing-mode: vertical-rl; text-orientation: mixed; width: 30px; font-weight: bold;">
                CRIMINAL (3b)
            </th>
            <th rowspan="2" style="border: 1.5px solid #000; padding: 9px 3px; font-size: 9.2pt; writing-mode: vertical-rl; text-orientation: mixed; width: 30px; font-weight: bold;">
                OTHER (3c)
            </th>
            <th rowspan="2" style="border: 1.5px solid #000; padding: 9px 3px; font-size: 9.2pt; writing-mode: vertical-rl; text-orientation: mixed; width: 30px; font-weight: bold;">
                THRU MEDIATION (4a)
            </th>
            <th rowspan="2" style="border: 1.5px solid #000; padding: 9px 3px; font-size: 9.2pt; writing-mode: vertical-rl; text-orientation: mixed; width: 30px; font-weight: bold;">
                THRU CONCILIATION (4b)
            </th>
            <th rowspan="2" style="border: 1.5px solid #000; padding: 9px 3px; font-size: 9.2pt; writing-mode: vertical-rl; text-orientation: mixed; width: 30px; font-weight: bold;">
                THRU ARBITRATION (4c)
            </th>
            <th rowspan="2" style="border: 1.5px solid #000; padding: 9px 3px; font-size: 9.2pt; writing-mode: vertical-rl; text-orientation: mixed; width: 30px; font-weight: bold;">
                THRU REPUDIATION (4d)
            </th>
            <th rowspan="2" style="border: 1.5px solid #000; padding: 9px 3px; font-size: 9.2pt; writing-mode: vertical-rl; text-orientation: mixed; width: 30px; font-weight: bold;">
                DISMISSED (4e)
            </th>
            <th rowspan="2" style="border: 1.5px solid #000; padding: 9px 3px; font-size: 9.2pt; writing-mode: vertical-rl; text-orientation: mixed; width: 30px; font-weight: bold;">
                PENDING (4f)
            </th>
            <th rowspan="2" style="border: 1.5px solid #000; padding: 9px 3px; font-size: 9.2pt; writing-mode: vertical-rl; text-orientation: mixed; width: 30px; font-weight: bold;">
                CERTIFIED CASE (4g)
            </th>
        </tr>
        <tr></tr>
        
        {{-- Data Rows --}}
        @forelse($pageCases as $index => $caseItem)
        @php
            $caseNum = $startIndex + $index + 1;
            $isCivil = mb_strtoupper($caseItem->case_type, 'UTF-8') == 'CIVIL' ? 'X' : '';
            $isCriminal = mb_strtoupper($caseItem->case_type, 'UTF-8') == 'CRIMINAL' ? 'X' : '';
            $isOther = (!in_array(mb_strtoupper($caseItem->case_type, 'UTF-8'), ['CIVIL', 'CRIMINAL'])) ? 'X' : '';
            
            $isMediation = mb_strtoupper($caseItem->case_level, 'UTF-8') == 'MEDIATION' ? 'X' : '';
            $isConciliation = mb_strtoupper($caseItem->case_level, 'UTF-8') == 'CONCILIATION' ? 'X' : '';
            $isArbitration = mb_strtoupper($caseItem->case_level, 'UTF-8') == 'ARBITRATION' ? 'X' : '';
            $isRepudiation = mb_strtoupper($caseItem->status, 'UTF-8') == 'REPUDIATED' ? 'X' : '';
            $isDismissed = mb_strtoupper($caseItem->status, 'UTF-8') == 'DISMISSED' ? 'X' : '';
            $isPending = mb_strtoupper($caseItem->status, 'UTF-8') == 'PENDING' ? 'X' : '';
            $isCertified = mb_strtoupper($caseItem->status, 'UTF-8') == 'CERTIFIED' ? 'X' : '';
            
            $complainantName = $caseItem->complainant_type == 1 
                ? $caseItem->complainantFullName('FN LN') 
                : ($caseItem->complainant_group_name ?? '');
            
            $respondentName = $caseItem->respondent_type == 1 
                ? $caseItem->respondentFullName('FN LN') 
                : ($caseItem->respondent_group_name ?? '');
            
            $partyNames = $complainantName;
            if (!empty($respondentName)) {
                $partyNames .= ' vs ' . $respondentName;
            }
            $partyNames = strlen($partyNames) > 45 ? substr($partyNames, 0, 42) . '...' : $partyNames;
        @endphp
        <tr>
            <td style="border: 1.5px solid #000; padding: 4px 4px; text-align: center; height: 34px; font-weight: 600; font-size: 10pt;">{{ $caseNum }}</td>
            <td style="border: 1.5px solid #000; padding: 4px 4px; font-size: 9.2pt; vertical-align: middle; line-height: 1.25;">{{ $partyNames }}</td>
            <td style="border: 1.5px solid #000; padding: 3px; text-align: center; font-weight: bold;">{{ $isCivil }}</td>
            <td style="border: 1.5px solid #000; padding: 3px; text-align: center; font-weight: bold;">{{ $isCriminal }}</td>
            <td style="border: 1.5px solid #000; padding: 3px; text-align: center; font-weight: bold;">{{ $isOther }}</td>
            <td style="border: 1.5px solid #000; padding: 3px; text-align: center; font-weight: bold;">{{ $isMediation }}</td>
            <td style="border: 1.5px solid #000; padding: 3px; text-align: center; font-weight: bold;">{{ $isConciliation }}</td>
            <td style="border: 1.5px solid #000; padding: 3px; text-align: center; font-weight: bold;">{{ $isArbitration }}</td>
            <td style="border: 1.5px solid #000; padding: 3px; text-align: center; font-weight: bold;">{{ $isRepudiation }}</td>
            <td style="border: 1.5px solid #000; padding: 3px; text-align: center; font-weight: bold;">{{ $isDismissed }}</td>
            <td style="border: 1.5px solid #000; padding: 3px; text-align: center; font-weight: bold;">{{ $isPending }}</td>
            <td style="border: 1.5px solid #000; padding: 3px; text-align: center; font-weight: bold;">{{ $isCertified }}</td>
        </tr>
        @empty
        @for($i = 1; $i <= 10; $i++)
        <tr>
            <td style="border: 1.5px solid #000; padding: 4px; text-align: center; height: 34px; font-size: 10pt;">{{ $i }}</td>
            <td style="border: 1.5px solid #000; padding: 3px;"></td>
            <td style="border: 1.5px solid #000; padding: 3px;"></td>
            <td style="border: 1.5px solid #000; padding: 3px;"></td>
            <td style="border: 1.5px solid #000; padding: 3px;"></td>
            <td style="border: 1.5px solid #000; padding: 3px;"></td>
            <td style="border: 1.5px solid #000; padding: 3px;"></td>
            <td style="border: 1.5px solid #000; padding: 3px;"></td>
            <td style="border: 1.5px solid #000; padding: 3px;"></td>
            <td style="border: 1.5px solid #000; padding: 3px;"></td>
            <td style="border: 1.5px solid #000; padding: 3px;"></td>
            <td style="border: 1.5px solid #000; padding: 3px;"></td>
        </tr>
        @endfor
        @endforelse
        
        {{-- Fill remaining rows --}}
        @if($pageCases->count() > 0 && $pageCases->count() < 10)
            @for($i = $pageCases->count() + 1; $i <= 10; $i++)
            <tr>
                <td style="border: 1.5px solid #000; padding: 4px; text-align: center; height: 34px; font-size: 10pt;">{{ $startIndex + $i }}</td>
                <td style="border: 1.5px solid #000; padding: 3px;"></td>
                <td style="border: 1.5px solid #000; padding: 3px;"></td>
                <td style="border: 1.5px solid #000; padding: 3px;"></td>
                <td style="border: 1.5px solid #000; padding: 3px;"></td>
                <td style="border: 1.5px solid #000; padding: 3px;"></td>
                <td style="border: 1.5px solid #000; padding: 3px;"></td>
                <td style="border: 1.5px solid #000; padding: 3px;"></td>
                <td style="border: 1.5px solid #000; padding: 3px;"></td>
                <td style="border: 1.5px solid #000; padding: 3px;"></td>
                <td style="border: 1.5px solid #000; padding: 3px;"></td>
                <td style="border: 1.5px solid #000; padding: 3px;"></td>
            </tr>
            @endfor
        @endif
        
        {{-- TOTAL Row - Only on last page --}}
        @if($isLastPage)
        <tr style="background-color: #e8e8e8;">
            <td colspan="2" style="border: 1.5px solid #000; padding: 6px 5px; text-align: center; font-weight: bold; font-size: 11pt;">TOTAL</td>
            <td style="border: 1.5px solid #000; padding: 3px; text-align: center; font-weight: bold; font-size: 11pt;">{{ $civilCount > 0 ? $civilCount : '' }}</td>
            <td style="border: 1.5px solid #000; padding: 3px; text-align: center; font-weight: bold; font-size: 11pt;">{{ $criminalCount > 0 ? $criminalCount : '' }}</td>
            <td style="border: 1.5px solid #000; padding: 3px; text-align: center; font-weight: bold; font-size: 11pt;">{{ $otherCount > 0 ? $otherCount : '' }}</td>
            <td style="border: 1.5px solid #000; padding: 3px; text-align: center; font-weight: bold; font-size: 11pt;">{{ $mediationCount > 0 ? $mediationCount : '' }}</td>
            <td style="border: 1.5px solid #000; padding: 3px; text-align: center; font-weight: bold; font-size: 11pt;">{{ $conciliationCount > 0 ? $conciliationCount : '' }}</td>
            <td style="border: 1.5px solid #000; padding: 3px; text-align: center; font-weight: bold; font-size: 11pt;">{{ $arbitrationCount > 0 ? $arbitrationCount : '' }}</td>
            <td style="border: 1.5px solid #000; padding: 3px; text-align: center; font-weight: bold; font-size: 11pt;">{{ $repudiationCount > 0 ? $repudiationCount : '' }}</td>
            <td style="border: 1.5px solid #000; padding: 3px; text-align: center; font-weight: bold; font-size: 11pt;">{{ $dismissedCount > 0 ? $dismissedCount : '' }}</td>
            <td style="border: 1.5px solid #000; padding: 3px; text-align: center; font-weight: bold; font-size: 11pt;">{{ $pendingCount > 0 ? $pendingCount : '' }}</td>
            <td style="border: 1.5px solid #000; padding: 3px; text-align: center; font-weight: bold; font-size: 11pt;">{{ $certifiedCount > 0 ? $certifiedCount : '' }}</td>
        </tr>
        @endif
    </table>

    {{-- Signatures Section - Only on last page --}}
    @if($isLastPage)
    <table width="100%" style="margin-top: 18px;">
        <tr>
            <td width="50%" style="vertical-align: top; padding-right: 30px;">
                <p style="margin: 0 0 8px 0; font-size: 10.8pt; font-weight: 600; letter-spacing: 0.2px;">Prepared by:</p>
                <div style="border-bottom: 1.5px solid #000; width: 280px; height: 35px; margin-bottom: 8px;"></div>
                <p style="margin: 0; font-size: 11pt; font-weight: bold;">{{ $committees['lupon_secretary_name'] ?? '_________________________' }}</p>
                <p style="margin: 5px 0 0 0; font-size: 9.8pt;">Barangay Secretary</p>
            </td>
            <td width="50%" style="vertical-align: top; text-align: right; padding-left: 30px;">
                <p style="margin: 0 0 8px 0; font-size: 10.8pt; font-weight: 600; letter-spacing: 0.2px;">Attested by:</p>
                <div style="border-bottom: 1.5px solid #000; width: 280px; height: 35px; margin-bottom: 8px; margin-left: auto;"></div>
                <p style="margin: 0; font-size: 11pt; font-weight: bold;">{{ $committees['punong_barangay_name'] ?? '_________________________' }}</p>
                <p style="margin: 5px 0 0 0; font-size: 9.8pt;">Barangay Captain/Lupon Chairman</p>
            </td>
        </tr>
    </table>
    @endif

    @endfor

</div>
