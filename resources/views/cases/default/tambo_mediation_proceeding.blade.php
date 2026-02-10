{{-- MEDIATION PROCEEDING TEMPLATE FOR BRGY TAMBO --}}
<div class="ap-content" style="font-family: 'Times New Roman', Times, serif; font-size: 11.5pt; line-height: 1.5; letter-spacing: 0.15px;">

    {{-- Main Title --}}
    <div style="text-align: center; margin-bottom: 28px; margin-top: 12px;">
        <h3 style="text-transform: uppercase; font-weight: 700; margin: 0 0 6px 0; font-size: 14pt; letter-spacing: 0.7px;">TANGGAPAN NG PUNONG BARANGAY</h3>
        <h4 style="text-transform: uppercase; font-weight: 700; margin: 6px 0; border-bottom: 2px solid #000; display: inline-block; padding: 0 32px 4px 32px; font-size: 13pt; letter-spacing: 1px;">MEDIATION PROCEEDING</h4>
    </div>

    {{-- Signature Lines for Complainant and Respondent --}}
    <table width="100%" style="margin-bottom: 28px; border-spacing: 20px 0;">
        <tr>
            <td width="50%" style="text-align: center; padding: 10px; vertical-align: bottom;">
                <div style="border-bottom: 1px solid #000; height: 25px; margin: 8px 15px;"></div>
                <div style="border-bottom: 1px solid #000; height: 25px; margin: 8px 15px;"></div>
                <div style="border-bottom: 1px solid #000; height: 25px; margin: 8px 15px;"></div>
                <p style="font-weight: 600; margin-top: 14px; font-size: 11pt; letter-spacing: 0.2px;">Complainant/s</p>
            </td>
            <td width="50%" style="text-align: center; padding: 10px; vertical-align: bottom;">
                <div style="border-bottom: 1px solid #000; height: 25px; margin: 8px 15px;"></div>
                <div style="border-bottom: 1px solid #000; height: 25px; margin: 8px 15px;"></div>
                <div style="border-bottom: 1px solid #000; height: 25px; margin: 8px 15px;"></div>
                <p style="font-weight: 600; margin-top: 14px; font-size: 11pt; letter-spacing: 0.2px;">Respondent/s</p>
            </td>
        </tr>
    </table>

    {{-- Hearing Checkboxes --}}
    <table width="100%" style="margin-bottom: 28px;">
        <tr>
            <td width="33%" style="text-align: center; font-size: 10.8pt;">
                <span style="border: 1.5px solid #000; padding: 3px 8px; display: inline-block; margin-right: 5px; font-size: 10pt;">&nbsp;&nbsp;</span> <strong>FIRST</strong> Hearing
            </td>
            <td width="33%" style="text-align: center; font-size: 10.8pt;">
                <span style="border: 1.5px solid #000; padding: 3px 8px; display: inline-block; margin-right: 5px; font-size: 10pt;">&nbsp;&nbsp;</span> <strong>Second</strong> Hearing
            </td>
            <td width="33%" style="text-align: center; font-size: 10.8pt;">
                <span style="border: 1.5px solid #000; padding: 3px 8px; display: inline-block; margin-right: 5px; font-size: 10pt;">&nbsp;&nbsp;</span> <strong>Third</strong> Hearing
            </td>
        </tr>
    </table>

    {{-- Minutes Title --}}
    <div style="text-align: center; margin: 28px 0; border-top: 2.5px solid #000; border-bottom: 2.5px solid #000; padding: 12px 0;">
        <h4 style="text-transform: uppercase; font-weight: bold; margin: 0; font-size: 13pt; letter-spacing: 1px;">MINUTES OF THE MEDIATION PROCEEDING</h4>
    </div>

    {{-- Dynamic Content Body --}}
    <div style="margin-bottom: 28px; text-align: justify; font-size: 11.2pt; line-height: 1.65;">
        @php
            $modifiedContentBody = str_replace(
                '{{content_title}}',
                $content['title'] ?? '',
                $content['body'] ?? ''
            );

            $modifiedContentBody = str_replace(
                '{{content_subtitle}}',
                $content['subtitle'] ?? '',
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{box_checked}}',
                '<span style="border: 1.5px solid #000; padding: 2px 6px; display: inline-block; margin-right: 3px;">[ ]</span>',
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{box_unchecked}}',
                '<span style="border: 1.5px solid #000; padding: 2px 6px; display: inline-block; margin-right: 3px;">[ ]</span>',
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{complainant_name}}',
                $case->complainant_type == 1
                    ? $case->complainantFullName('FN MN LN')
                    : $case->complainant_group_name,
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{respondent_name}}',
                $case->respondent_type == 1
                    ? $case->respondentFullName('FN MN LN')
                    : $case->respondent_group_name,
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{punong_barangay_name}}',
                $committees['punong_barangay_name'] ?? '',
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{lupon_chairman_name}}',
                $committees['lupon_chairman_name'] ?? '',
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{lupon_secretary_name}}',
                $committees['lupon_secretary_name'] ?? '',
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{pangkat_member_name}}',
                $committees['pangkat_member_name'] ?? '',
                $modifiedContentBody
            );

            $modifiedContentBody = str_replace(
                '{{date_today}}',
                now()->format('F d, Y'),
                $modifiedContentBody
            );

            if(count($inputs ?? [])):
                foreach($inputs as $input):
                    $inputValue = $input['value'] ?? '';
                    $modifiedContentBody = str_replace(
                        '{{' . $input["key"] . '}}',
                        $inputValue,
                        $modifiedContentBody
                    );
                endforeach;
            endif;

            if(count($tables ?? [])):
                foreach($tables as $table):
                    $modifiedContentBody = str_replace(
                        '{{' . $table["key"] . '}}',
                        formDocumentTable($table),
                        $modifiedContentBody
                    );
                endforeach;
            endif;
        @endphp
        
        {!! $modifiedContentBody !!}
    </div>

    {{-- Conclusion/Recommendation Section --}}
    <div style="margin-top: 35px; border-top: 2.5px solid #000; padding-top: 20px;">
        <h4 style="text-transform: uppercase; font-weight: bold; margin-bottom: 20px; font-size: 12pt; letter-spacing: 0.5px;">CONCLUSION/RECOMMENDATION</h4>
        
        <table width="100%" style="margin-bottom: 15px; font-size: 11pt;">
            <tr>
                <td width="4%" style="vertical-align: top; padding-top: 3px;">
                    <span style="border: 1.5px solid #000; padding: 2px 6px; display: inline-block;">&nbsp;&nbsp;</span>
                </td>
                <td style="padding-left: 10px; line-height: 1.6;">
                    Hearing was re-set for the next hearing day on <span style="border-bottom: 1px solid #000; display: inline-block; min-width: 120px; height: 18px; margin: 0 5px;">&nbsp;</span>, 2025
                </td>
            </tr>
        </table>

        <table width="100%" style="margin-bottom: 15px; font-size: 11pt;">
            <tr>
                <td width="4%" style="vertical-align: top; padding-top: 3px;">
                    <span style="border: 1.5px solid #000; padding: 2px 6px; display: inline-block;">&nbsp;&nbsp;</span>
                </td>
                <td style="padding-left: 10px; line-height: 1.6;">
                    Case was referred to Pangkat ng Tagapagkasundo for Conciliation proceedings
                </td>
            </tr>
        </table>

        <table width="100%" style="margin-bottom: 15px; font-size: 11pt;">
            <tr>
                <td width="4%" style="vertical-align: top; padding-top: 3px;">
                    <span style="border: 1.5px solid #000; padding: 2px 6px; display: inline-block;">&nbsp;&nbsp;</span>
                </td>
                <td style="padding-left: 10px; line-height: 1.6;">
                    Case was settled Amicably
                </td>
            </tr>
        </table>
    </div>

    {{-- Date Line --}}
    <div style="margin: 35px 0; font-size: 11pt;">
        <p style="margin: 0;">THIS <span style="border-bottom: 1px solid #000; display: inline-block; min-width: 70px; height: 18px; margin: 0 8px;">&nbsp;</span> DAY OF <span style="border-bottom: 1px solid #000; display: inline-block; min-width: 130px; height: 18px; margin: 0 8px;">&nbsp;</span>, 2026</p>
    </div>

    {{-- Certified Correct & Attested --}}
    <table width="100%" style="margin-top: 50px;">
        <tr>
            <td width="50%" style="vertical-align: top;">
                <p style="font-weight: bold; margin-bottom: 40px; font-size: 11pt;">CERTIFIED CORRECT:</p>
                <div style="border-bottom: 1px solid #000; display: inline-block; min-width: 120px; text-align: center; height: 20px;">
                    <span style="font-weight: bold; text-transform: uppercase; font-size: 12pt;">{{ $committees['lupon_secretary_name'] ?? '' }}</span>
                </div>
                <p style="margin: 5px 0 0 0; font-size: 11pt;">Barangay Secretary</p>
            </td>
            <td width="50%" style="vertical-align: top; text-align: right;">
                <p style="font-weight: bold; margin-bottom: 40px; font-size: 11pt;">ATTESTED:</p>
                <div style="border-bottom: 1px solid #000; display: inline-block; min-width: 270px; text-align: center; height: 20px;">
                    <span style="font-weight: bold; text-transform: uppercase; font-size: 12pt;">{{ $committees['punong_barangay_name'] ?? '' }}</span>
                </div>
                <p style="margin: 5px 0 0 0; font-size: 11pt;">PUNONG BARANGAY/PUNONG LUPON</p>
            </td>
        </tr>
    </table>

    {{-- Attestation Section --}}
    <div style="margin-top: 60px; text-align: center;">
        <h4 style="text-transform: uppercase; font-weight: bold; text-decoration: underline; margin-bottom: 20px; font-size: 12pt; letter-spacing: 0.5px;">ATTESTATION</h4>
        <p style="text-align: justify; font-style: italic; font-size: 11pt; line-height: 1.6; padding: 0 20px;">
            I/WE, hereby attest to be correctness of the foregoing statements/minutes of the "Mediation Proceeding" to the best of my/our knowledge.
        </p>
    </div>

    {{-- Signature Lines --}}
    <table width="100%" style="margin-top: 50px;">
        <tr>
            <td width="50%" style="text-align: center; padding: 0 30px;">
                <div style="border-top: 2px solid #000; padding-top: 8px; margin-top: 60px;">
                    <p style="font-weight: bold; margin: 0; font-size: 11pt;">Signature of Complainant/s</p>
                </div>
            </td>
            <td width="50%" style="text-align: center; padding: 0 30px;">
                <div style="border-top: 2px solid #000; padding-top: 8px; margin-top: 60px;">
                    <p style="font-weight: bold; margin: 0; font-size: 11pt;">Signature of Respondent/s</p>
                </div>
            </td>
        </tr>
    </table>

</div>
