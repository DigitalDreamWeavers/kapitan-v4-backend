<div class="ap-content" style="font-family: 'Times New Roman', Times, serif; color:#000; font-size:11pt; line-height:1.2;">
    @php
        $inputData = [];
        foreach($inputs ?? [] as $input) {
            $inputData[$input['key'] ?? ''] = $input['value'] ?? '';
        }

        $meetingDate = $inputData['meeting_date'] ?? now()->format('F j, Y');
        $meetingTime = $inputData['meeting_time'] ?? now()->format('h:i A');

        $leftLogo = asset('assets/images/kapitan-ph/logo-without-title.png');
        $rightLogo = asset('assets/images/kapitan-ph/bagong_pilipinas.png');
    @endphp

    <div style="padding: 8px 16px 8px 16px; min-height: 10.55in;">
        <table width="100%" style="border-collapse:collapse; margin-bottom:2px;">
            <tr>
                <td width="17%" style="text-align:center; vertical-align:middle;">
                    <img src="{{ $leftLogo }}" alt="Barangay Logo" style="height:56px; width:56px; object-fit:contain;">
                </td>
                <td width="66%" style="text-align:center; vertical-align:middle;">
                    <p style="margin:0; font-size:9pt; font-weight:700; text-transform:uppercase;">Republic of the Philippines</p>
                    <p style="margin:0; font-size:22pt; font-weight:700; text-transform:uppercase; letter-spacing:.6px; line-height:1;">City of Parañaque</p>
                    <p style="margin:0; font-size:9pt; text-transform:uppercase;">Metro Manila</p>
                </td>
                <td width="17%" style="text-align:center; vertical-align:middle;">
                    <img src="{{ $rightLogo }}" alt="City Seal" style="height:56px; width:56px; object-fit:contain;">
                </td>
            </tr>
        </table>

        <p style="margin:8px 0 0 0; text-align:center; font-size:20pt; font-weight:700; text-transform:uppercase; letter-spacing:.8px;">Office of Lupon Tagapamayapa</p>

        <table width="100%" style="border-collapse: collapse; margin-top: 14px; margin-bottom: 8px;">
            <tr>
                <td style="font-size:16pt; font-weight:700; text-transform:uppercase; text-decoration: underline;">Lupon Attendance</td>
            </tr>
            <tr>
                <td style="font-size:12pt; font-weight:700; text-transform:uppercase; letter-spacing:.3px; padding-top:3px;">
                    Monthly Meeting {{ mb_strtoupper($meetingDate, 'UTF-8') }} @ {{ mb_strtoupper($meetingTime, 'UTF-8') }}
                </td>
            </tr>
        </table>

        <table width="100%" style="border-collapse: collapse; border: 2px solid #111; font-size: 11pt;">
            <tr style="background:#f2f2f2;">
                <th style="width:6%; border:1px solid #111; padding:6px 3px;"></th>
                <th style="width:40%; border:1px solid #111; padding:6px 5px; text-transform:uppercase; font-size:12pt;">Name</th>
                <th style="width:27%; border:1px solid #111; padding:6px 5px; text-transform:uppercase; font-size:12pt;">Designation</th>
                <th style="width:27%; border:1px solid #111; padding:6px 5px; text-transform:uppercase; font-size:12pt;">Signature</th>
            </tr>

            @for($i = 1; $i <= 26; $i++)
            <tr>
                <td style="border:1px solid #111; text-align:center; height:31px; font-weight:700;">{{ $i }}</td>
                <td style="border:1px solid #111;"></td>
                <td style="border:1px solid #111;"></td>
                <td style="border:1px solid #111;"></td>
            </tr>
            @endfor

            @for($i = 0; $i < 4; $i++)
            <tr>
                <td style="border:1px solid #111; height:31px;"></td>
                <td style="border:1px solid #111;"></td>
                <td style="border:1px solid #111;"></td>
                <td style="border:1px solid #111;"></td>
            </tr>
            @endfor
        </table>
    </div>
</div>
