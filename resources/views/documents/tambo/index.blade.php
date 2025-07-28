<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>DOCUMENT FOR {{strtoupper($document->template->name)}} | KAPITAN PH</title>

	<link rel="stylesheet" type="text/css" media="all" href="{{ asset('css/tambo-doc.css') }}">
	<link rel="stylesheet" type="text/css" media="all" href="{{ asset('css/icons.css') }}">
</head>
<style>
  .ap-content-body {
    text-align: justify;
    font-family: Arial, sans-serif;
    font-size: 12pt;
    line-height: 1.6;
    word-break: break-word;
    overflow-wrap: break-word;
  }

  .ap-content-body p {
    margin-bottom: 10px;
  }

  .ap-content-body strong {
    font-weight: bold;
  }
  body {
        font-family: Arial, sans-serif;
        font-size: 10pt;
        text-align: center;
        margin: 0;
        padding: 0;
    }

  .footer-container {
            position: absolute;
            bottom: 0;
            width: 100%;
            font-family: Arial, sans-serif;
            font-size: 10pt;
            text-align: center;
            border-top: 1px solid black;
            padding-top: 5px;
        }
</style>
<body>
    {{-- Remove the 'ap-paper-preview' if this is for deployment --}}
    <div class="ap-paper" style="font-family: Arial, sans-serif;">

        @php
            $barangay = $document->profile;
            $constituent = $document->constituent;
            $template = $document->template;

            $barangayName = $barangay->barangay->name ?? '';
            $initials = collect(explode(' ', $barangayName))->map(fn($w) => strtoupper($w[0] ?? ''))->join('');
            $view = $document->view
                ? json_decode($document->view)
                : null;
            $content = $document->content
                ? json_decode($document->content)
                : null;
            $options = $document->options
                ? json_decode($document->options)
                : null;
            $inputs = $document->inputs
                ? json_decode($document->inputs)
                : [];
            $tables = $document->tables
                ? parseData($document->tables)
                : [];
            $approvals = $document->approvals
                ? json_decode($document->approvals)
                : null;
        @endphp

        @if($view->header)
            @include("documents.{$view->header}", [
                'barangay' => $barangay,
                'template' => $template,
                'initials' => $initials,
            ])
        @else
            @include('documents.default.header', [
                'barangay' => $barangay,
                'template' => $template,
                'initials' => $initials,
            ])
        @endif

        <table class="ap-document-table" width="100%">
            <tbody>
                <tr>
                    <td width="25%">

                        @if($view->sidebar)
                            @include("documents.{$view->sidebar}", [
                                'barangay' => $barangay,
                                'constituent' => $constituent,
                                'document' => $document,
                                'template' => $template,
                                'view' => $view,
                                'content' => $content,
                                'options' => $options,
                                'inputs' => $inputs,
                                'qrCodeBase64' => $qrBase64,
                                'initials' => $initials,
                            ])
                        @else
                            @include('documents.tambo.sidebar', [
                                'barangay' => $barangay,
                                'constituent' => $constituent,
                                'document' => $document,
                                'template' => $template,
                                'view' => $view,
                                'content' => $content,
                                'options' => $options,
                                'inputs' => $inputs,
                                'qrCodeBase64' => $qrBase64,
                                'initials' => $initials,
                            ])
                        @endif
                        
                    </td>

                    <td width="75%">

                        @if($view->content)
                            @include("documents.{$view->content}", [
                                'barangay' => $barangay,
                                'constituent' => $constituent,
                                'document' => $document,
                                'template' => $template,
                                'content' => $content,
                                'options' => $options,
                                'inputs' => $inputs,
                                'approvals' => $approvals,
                                'initials' => $initials,
                            ])
                        @else
                            @include("documents.tambo.content", [
                                'barangay' => $barangay,
                                'constituent' => $constituent,
                                'document' => $document,
                                'template' => $template,
                                'content' => $content,
                                'options' => $options,
                                'inputs' => $inputs,
                                'approvals' => $approvals,
                                'initials' => $initials,
                            ])
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="footer-container">
            <strong>Barangay Hall, Tambo, City of Parañaque, Philippines</strong><br>
            <strong>Seaside Coastal: Tel. Nos. 825-30503 • 8733-7943 • Hotline (0977) 7232933 / (0960) 2547401</strong>
            <p style="margin-top: 5px;">&copy; 2025 Barangay Tambo. All rights reserved.</p>
        </div>

    </div>
</body>
</html>

