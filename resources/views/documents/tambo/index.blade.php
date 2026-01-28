<!------- /resources/views/documents/tambo/index.blade.php -------->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>DOCUMENT FOR {{strtoupper($document->template->name)}} | KAPITAN PH</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Changa+One&family=Gravitas+One&family=Noto+Serif:ital,wght@0,100..900;1,100..900&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" type="text/css" media="all" href="{{ asset('css/tambo-doc.css') }}">
	<link rel="stylesheet" type="text/css" media="all" href="{{ asset('css/icons.css') }}">
</head>
<style>
    .ap-content-body {
        text-align: justify;
        font-size: 14pt;
        line-height: 2;
        word-break: break-word;
        overflow-wrap: break-word;
    }

    .no-page-break {
        page-break-inside: avoid;
        page-break-before: avoid;
        page-break-after: avoid;
    }

    body {
        background: url("{{ getDOAsset($document->profile->barangay_logo, "blank") }}") no-repeat;
        background-size: 700px auto;
        background-position: 80% center; /* less than 50% means move left */
    }
</style>
<body>
    {{-- Remove the 'ap-paper-preview' if this is for deployment --}}
    <div class="no-page-break ap-paper" style="font-family: Arial, sans-serif; background-color: rgba(255, 255, 255, 0.8); /* white, 80% opaque */">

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
                    <td width="28%">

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

                    <td width="72%">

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

        @if($view->footer)
            @include("documents.{$view->footer}", [
                'barangay' => $barangay,
            ])
        @else
            @include('documents.tambo.footer', [
                'barangay' => $barangay,
            ])
        @endif

    </div>
</body>
</html>

