<div class="ap-content" style="font-family:'Times New Roman', Times, serif; color:#000; font-size:12pt; line-height:1.35;">
    @php
        $inputData = [];
        foreach($inputs ?? [] as $input) {
            $inputData[$input['key'] ?? ''] = $input['value'] ?? '';
        }

        $reportDate = $inputData['date'] ?? now()->format('F j, Y');
        $reportPeriod = $inputData['report_period'] ?? now()->format('F Y');

        $punongBarangay = $committees['punong_barangay_name'] ?? 'HON. JENNIFER S. QUIZON';

        $leftLogo = asset('assets/images/kapitan-ph/logo-without-title.png');
        $centerLogo = asset('assets/images/kapitan-ph/bagong_pilipinas.png');
        $rightLogo = asset('assets/images/kapitan-ph/logo-with-title.png');

        $caseRows = $barangayCases ?? collect([]);
        if (empty($caseRows) || $caseRows->count() === 0) {
            $caseRows = tenant()->luponCases()
                ->orderBy('updated_at', 'desc')
                ->limit(3)
                ->get();
        }
    @endphp

    <div style="padding: 14px 28px 18px 28px; min-height: 10.5in;">
        <table width="100%" style="border-collapse:collapse; margin-bottom: 6px;">
            <tr>
                <td width="20%" style="text-align:center;"><img src="{{ $leftLogo }}" style="height:58px;width:58px;object-fit:contain;" alt="Logo"></td>
                <td width="20%" style="text-align:center;"><img src="{{ $centerLogo }}" style="height:58px;width:58px;object-fit:contain;" alt="Bagong Pilipinas"></td>
                <td width="20%" style="text-align:center;"><img src="{{ $rightLogo }}" style="height:58px;width:58px;object-fit:contain;" alt="City Seal"></td>
                <td width="40%"></td>
            </tr>
        </table>

        <div style="text-align:center; margin-top: 2px;">
            <p style="margin:0; font-size:18pt; font-weight:700; text-transform:uppercase;">Republic of the Philippines</p>
            <p style="margin:1px 0 0 0; font-size:30pt; font-weight:700; text-transform:uppercase; letter-spacing:.6px; line-height:1;">City of Parañaque</p>
            <p style="margin:0; font-size:14pt; text-transform:uppercase;">Metro Manila</p>
            <p style="margin:16px 0 0 0; font-size:25pt; font-weight:700;">Office of  Tambo Barangay Council</p>
        </div>

        <table width="100%" style="border-collapse:collapse; margin-top: 44px; margin-bottom: 42px;">
            <tr>
                <td style="font-size:15pt;"><strong>Date:</strong> {{ $reportDate }}</td>
            </tr>
        </table>

        <h1 style="text-align:center; margin:0; font-size:40pt; font-weight:700; text-transform:uppercase; letter-spacing:.8px; line-height:1.05;">
            Monthly Transmittal Reports
        </h1>
        <div style="width: 420px; border-bottom:2px solid #000; margin: 8px auto 36px auto;"></div>

        <table width="100%" style="border-collapse:collapse; margin-bottom: 30px;">
            <tr>
                <td width="8%" style="font-size:15pt; vertical-align:top;"><strong>To:</strong></td>
                <td style="font-size:15pt;">
                    <strong>THE BRANCH CLERK OF COURT</strong><br>
                    Metropolitan Trial Court<br>
                    Parañaque City
                </td>
            </tr>
        </table>

        <p style="margin:0 0 18px 0; font-size:15pt; line-height:1.45;">
            We are forwarding copies of the settlement before the Katarungang Pambarangay of Barangay
            Tambo for the Period of <span style="display:inline-block; min-width:230px; border-bottom:1.6px solid #000;">{{ $reportPeriod }}</span>
        </p>

        <table width="100%" style="border-collapse:collapse; border:2px solid #111; margin-top: 8px; font-size:14pt;">
            <tr>
                <th style="width:22%; border:1px solid #111; padding:6px 5px;">Barangay Case #</th>
                <th style="width:48%; border:1px solid #111; padding:6px 5px;">TITLE<br><span style="font-weight:400;">Complainant et al  vs  Respondent et al</span></th>
                <th style="width:30%; border:1px solid #111; padding:6px 5px;">Date of Settlement</th>
            </tr>
            @for($i = 0; $i < 3; $i++)
                @php
                    $row = $caseRows[$i] ?? null;
                    $caseNo = $row->case_no ?? '';
                    $complainantName = $row ? ($row->complainant_type == 1 ? $row->complainantFullName('FN LN') : ($row->complainant_group_name ?? '')) : '';
                    $respondentName = $row ? ($row->respondent_type == 1 ? $row->respondentFullName('FN LN') : ($row->respondent_group_name ?? '')) : '';
                    $title = trim($complainantName . ($respondentName ? '  vs  ' . $respondentName : ''));
                    $settlementDate = $row && $row->updated_at ? \Carbon\Carbon::parse($row->updated_at)->format('F j, Y') : '';
                @endphp
                <tr>
                    <td style="border:1px solid #111; padding:7px 6px; height: 44px;">{{ $caseNo }}</td>
                    <td style="border:1px solid #111; padding:7px 6px;">{{ $title }}</td>
                    <td style="border:1px solid #111; padding:7px 6px;">{{ $settlementDate }}</td>
                </tr>
            @endfor
        </table>

        <div style="margin-top: 50px; font-size:17pt;">
            <p style="margin:0 0 42px 0;">Very Truly Yours</p>
            <p style="margin:0; font-weight:700; text-transform:uppercase;">{{ $punongBarangay }}</p>
            <p style="margin:2px 0 0 0; font-style:italic;">Punong Barangay</p>
        </div>
    </div>
</div>
