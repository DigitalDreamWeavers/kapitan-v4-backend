<div class="ap-content" style="font-family: 'Times New Roman', Times, serif; color:#000; font-size:11pt; line-height:1.2;">
    @php
        $inputData = [];
        foreach($inputs ?? [] as $input) {
            $inputData[$input['key'] ?? ''] = $input['value'] ?? '';
        }

        $dateFiled = $inputData['date'] ?? '';
        $timeFiled = $inputData['time'] ?? '';
        $controlNo = $inputData['control_no'] ?? ($caseDocument->code ?? '');
        $contactNo = $inputData['contact_no'] ?? '';
        $reportee = $inputData['reportee'] ?? ($case->complainant_type == 1 ? $case->complainantFullName('FN MN LN') : ($case->complainant_group_name ?? ''));
        $address = $inputData['address'] ?? '';
        $respondents = $inputData['respondents'] ?? ($case->respondent_type == 1 ? $case->respondentFullName('FN MN LN') : ($case->respondent_group_name ?? ''));
        $respondentAddress = $inputData['respondent_address'] ?? '';
        $incidentDate = $inputData['date_of_incident'] ?? '';
        $incidentTime = $inputData['time_of_incident'] ?? '';

        $clerkName = $committees['lupon_secretary_name'] ?? '_________________________';

        $leftLogo = asset('assets/images/kapitan-ph/logo-without-title.png');
        $rightLogo = asset('assets/images/kapitan-ph/bagong_pilipinas.png');
    @endphp

    <div style="padding: 8px 18px 8px 18px; min-height: 10.55in;">
        <table width="100%" style="border-collapse:collapse; margin-bottom:2px;">
            <tr>
                <td width="19%" style="text-align:center; vertical-align:middle;">
                    <img src="{{ $leftLogo }}" alt="Barangay Logo" style="height:58px; width:58px; object-fit:contain;">
                </td>
                <td width="62%" style="text-align:center; vertical-align:middle;">
                    <p style="margin:0; font-size:8.5pt; font-weight:700; text-transform:uppercase; letter-spacing:.2px;">Republic of the Philippines</p>
                    <p style="margin:1px 0 0 0; font-size:22pt; font-weight:700; text-transform:uppercase; line-height:1; letter-spacing:.6px;">City of Parañaque</p>
                    <p style="margin:0; font-size:8.5pt; text-transform:uppercase; letter-spacing:.3px;">Metro Manila</p>
                </td>
                <td width="19%" style="text-align:center; vertical-align:middle;">
                    <img src="{{ $rightLogo }}" alt="City Seal" style="height:58px; width:58px; object-fit:contain;">
                </td>
            </tr>
        </table>

        <p style="margin:3px 0 0 0; text-align:center; font-size:22pt; font-weight:700; text-transform:uppercase; letter-spacing:.9px;">Barangay Tambo</p>

        <div style="margin-top:8px; border-top:2px dotted #666;"></div>

        <table width="100%" style="border-collapse:collapse; margin-top:10px; margin-bottom:2px;">
            <tr>
                <td style="text-align:center; font-size:17pt; font-weight:700; text-transform:uppercase; letter-spacing:.4px;">Blotter Sheet</td>
                <td style="width:40%; text-align:right; font-size:12pt; font-weight:700; text-transform:uppercase;">
                    Control #: <span style="display:inline-block; min-width:170px; border-bottom:1.6px solid #000; font-size:11pt; font-weight:600; text-transform:none;">{{ $controlNo }}</span>
                </td>
            </tr>
        </table>

        <table width="100%" style="border-collapse:collapse; margin-top:9px; font-size:12pt;">
            <tr>
                <td width="52%" style="padding:1px 0; font-weight:700; text-transform:uppercase;">Date: <span style="display:inline-block; min-width:280px; border-bottom:1.4px solid #000; font-weight:600; text-transform:none;">{{ $dateFiled }}</span></td>
                <td width="48%" style="padding:1px 0; font-weight:700; text-transform:uppercase;">Time: <span style="display:inline-block; min-width:220px; border-bottom:1.4px solid #000; font-weight:600; text-transform:none;">{{ $timeFiled }}</span></td>
            </tr>
            <tr>
                <td colspan="2" style="padding:1px 0; font-weight:700; text-transform:uppercase;">Contact Num.: <span style="display:inline-block; width:85%; border-bottom:1.4px solid #000; font-weight:600; text-transform:none;">{{ $contactNo }}</span></td>
            </tr>
            <tr>
                <td colspan="2" style="padding:1px 0; font-weight:700; text-transform:uppercase;">Reportee: <span style="display:inline-block; width:90%; border-bottom:1.4px solid #000; font-weight:600; text-transform:none;">{{ $reportee }}</span></td>
            </tr>
            <tr>
                <td colspan="2" style="padding:1px 0; font-weight:700; text-transform:uppercase;">Address: <span style="display:inline-block; width:91%; border-bottom:1.4px solid #000; font-weight:600; text-transform:none;">{{ $address }}</span></td>
            </tr>
            <tr>
                <td colspan="2" style="padding-top:8px; padding-bottom:1px; font-weight:700; text-transform:uppercase;">Respondents: <span style="display:inline-block; width:85%; border-bottom:1.4px solid #000; font-weight:600; text-transform:none;">{{ $respondents }}</span></td>
            </tr>
            <tr>
                <td colspan="2" style="padding:1px 0; font-weight:700; text-transform:uppercase;">Address: <span style="display:inline-block; width:91%; border-bottom:1.4px solid #000; font-weight:600; text-transform:none;">{{ $respondentAddress }}</span></td>
            </tr>
            <tr>
                <td width="52%" style="padding-top:8px; padding-bottom:1px; font-weight:700; text-transform:uppercase;">Date of Incident: <span style="display:inline-block; min-width:250px; border-bottom:1.4px solid #000; font-weight:600; text-transform:none;">{{ $incidentDate }}</span></td>
                <td width="48%" style="padding-top:8px; padding-bottom:1px; font-weight:700; text-transform:uppercase;">Time of Incident: <span style="display:inline-block; min-width:190px; border-bottom:1.4px solid #000; font-weight:600; text-transform:none;">{{ $incidentTime }}</span></td>
            </tr>
        </table>

        <div style="margin-top:10px;">
            @for($i = 0; $i < 24; $i++)
                <div style="border-bottom:1.3px solid #111; height:22px;"></div>
            @endfor
        </div>

        <table width="100%" style="border-collapse:collapse; margin-top:14px; font-size:12pt;">
            <tr>
                <td width="50%" style="vertical-align:bottom; text-align:left;">
                    <div style="border-bottom:1.4px solid #000; width:250px; height:14px;"></div>
                    <p style="margin:5px 0 0 0; font-size:11pt; font-weight:600;">{{ $clerkName }}</p>
                    <p style="margin:0; font-size:10.5pt; font-style:italic;">Clerk in charge</p>
                </td>
                <td width="50%" style="vertical-align:bottom; text-align:right;">
                    <div style="border-bottom:1.4px solid #000; width:300px; height:14px; margin-left:auto;"></div>
                    <p style="margin:5px 0 0 0; font-size:11pt; font-weight:700; text-transform:uppercase;">Print Name and Signature</p>
                </td>
            </tr>
        </table>
    </div>
</div>
