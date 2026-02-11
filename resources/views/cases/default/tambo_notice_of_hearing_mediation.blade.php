<div class="ap-content" style="font-family:'Times New Roman', Times, serif; color:#000; font-size:12pt; line-height:1.35;">
    @php
        $inputData = [];
        foreach($inputs ?? [] as $input) {
            $inputData[$input['key'] ?? ''] = $input['value'] ?? '';
        }

        $controlNo = $inputData['control_no'] ?? ($caseDocument->code ?? '');
        $paksa = $inputData['paksa'] ?? '';

        $complainant = $inputData['complainant_name'] ?? ($case->complainant_type == 1 ? $case->complainantFullName('FN MN LN') : ($case->complainant_group_name ?? ''));
        $respondent = $inputData['respondent_name'] ?? ($case->respondent_type == 1 ? $case->respondentFullName('FN MN LN') : ($case->respondent_group_name ?? ''));

        $hearingOrdinal = $inputData['hearing_ordinal'] ?? 'UNA';
        $hearingDay = $inputData['hearing_day'] ?? '';
        $hearingMonth = $inputData['hearing_month'] ?? '';
        $hearingTime = $inputData['hearing_time'] ?? '';

        $issueDay = $inputData['issue_day'] ?? '';
        $issueMonth = $inputData['issue_month'] ?? '';

        $servedTo = $inputData['served_to'] ?? '';
        $servedBy = $inputData['served_by'] ?? '';
        $servedDateTime = $inputData['served_datetime'] ?? '';

        $punongBarangay = $committees['punong_barangay_name'] ?? '_________________________';

        $leftLogo = asset('assets/images/kapitan-ph/logo-without-title.png');
        $rightLogo = asset('assets/images/kapitan-ph/bagong_pilipinas.png');
    @endphp

    <div style="padding: 18px 34px 16px 34px; min-height: 10.45in;">
        <p style="margin: 0 0 16px 0; font-size: 16pt; font-weight: 700;">Notice of Hearing (Mediation)</p>

        <table width="100%" style="border-collapse:collapse; margin-bottom: 12px;">
            <tr>
                <td width="58%"></td>
                <td width="42%" style="font-size: 14pt; font-weight: 700;">
                    Usaping Barangay Blg. <span style="display:inline-block; min-width:170px; border-bottom:1.5px solid #000;">{{ $controlNo }}</span><br>
                    Ukol Sa <span style="display:inline-block; min-width:240px; border-bottom:1.5px solid #000;">{{ $paksa }}</span>
                </td>
            </tr>
        </table>

        <div style="margin-top: 24px; margin-bottom: 18px;">
            <div style="border-bottom:1.5px solid #000; width: 360px; margin-bottom: 3px;">{{ $complainant }}</div>
            <p style="margin:0; text-align:center; width:360px; font-size: 12pt; font-weight: 700;">(Mga) Maysumbong</p>
            <p style="margin:2px 0 0 0; text-align:center; width:360px; font-size: 11.5pt;">Laban Kay/Kina</p>
        </div>

        <div style="margin-top: 14px; margin-bottom: 24px;">
            <div style="border-bottom:1.5px solid #000; width: 360px; margin-bottom: 3px;">{{ $respondent }}</div>
            <p style="margin:0; text-align:center; width:360px; font-size: 12pt; font-weight: 700;">(Mga) Ipinagsusumbon</p>
        </div>

        <h2 style="margin: 0; text-align:center; font-size: 18pt; font-weight:700; text-transform:uppercase; text-decoration: underline; letter-spacing:.4px;">Patalastas Ng Pagdinig</h2>
        <p style="margin: 0 0 18px 0; text-align:center; font-size: 16pt; font-weight:700; text-transform:uppercase;">({{ $hearingOrdinal }}/IKALAWA/IKATLO NA PAGDINIG)</p>

        <p style="margin: 0 0 26px 0; font-size: 16pt; font-weight:700; text-transform:uppercase;">
            Para Kay/Kina: <span style="display:inline-block; min-width:430px; border-bottom:1.5px solid #000; text-transform:none; font-weight:600;">{{ $complainant }}</span>
        </p>

        <p style="margin: 0; text-align:center; font-size: 14pt; line-height:1.6;">
            Ikaw /Kayo ay inaatasang humarap sa akin sa
            <span style="display:inline-block; min-width:80px; border-bottom:1.5px solid #000;">{{ $hearingDay }}</span>
            ika
            <span style="display:inline-block; min-width:85px; border-bottom:1.5px solid #000;"></span>
            ng
            <span style="display:inline-block; min-width:165px; border-bottom:1.5px solid #000;">{{ $hearingMonth }}</span>
            <br>
            sa ganap na ika
            <span style="display:inline-block; min-width:90px; border-bottom:1.5px solid #000;">{{ $hearingTime }}</span>
            ng umaga/hapon para sa pagdinig ng inyong sumbong,
            <br>
            Ngayong ika-
            <span style="display:inline-block; min-width:85px; border-bottom:1.5px solid #000;">{{ $issueDay }}</span>
            ng
            <span style="display:inline-block; min-width:180px; border-bottom:1.5px solid #000;">{{ $issueMonth }}</span>,
            <span style="display:inline-block; min-width:120px; border-bottom:1.5px solid #000;"></span>
        </p>

        <div style="margin-top: 36px; margin-left: 26px; font-size: 16pt;">
            <p style="margin: 0 0 12px 0;">Punong Barangay/Punong Lupon</p>
            <p style="margin: 0; border-bottom:1.5px solid #000; width: 340px;">{{ $punongBarangay }}</p>
        </div>

        <p style="margin: 34px 0 0 84px; font-size: 15pt;">
            Ipinaaalam Ngayong ika-
            <span style="display:inline-block; min-width:90px; border-bottom:1.5px solid #000;"></span>
            ng
            <span style="display:inline-block; min-width:140px; border-bottom:1.5px solid #000;"></span>
        </p>

        <table width="100%" style="border-collapse:collapse; margin-top: 36px; font-size: 16pt;">
            <tr>
                <td width="50%" style="vertical-align:bottom; padding-right:18px;">
                    <p style="margin:0 0 46px 0;">Nagdala ng Pabatid:</p>
                    <div style="border-bottom:1.5px solid #000; width: 300px; margin-bottom: 4px;">{{ $servedBy }}</div>
                    <p style="margin:0 0 30px 0; font-style:italic;">Panagalan at Lagda</p>

                    <div style="border-bottom:1.5px solid #000; width: 300px; margin-bottom: 4px;">{{ $servedDateTime }}</div>
                    <p style="margin:0;">Petsa at Oras na Tinaggap</p>
                </td>
                <td width="50%" style="vertical-align:bottom; padding-left:18px; text-align:right;">
                    <p style="margin:0 0 46px 0;">Maysumbong-</p>
                    <div style="border-bottom:1.5px solid #000; width: 330px; margin: 0 0 4px auto;">{{ $servedTo }}</div>
                    <p style="margin:0; font-style:italic; text-align:left; padding-left:60px;">Pangalan at Lagda</p>
                </td>
            </tr>
        </table>
    </div>
</div>
