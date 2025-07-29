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
    position: relative;
    z-index: 1;
  }

  .ap-content-body p {
    margin-bottom: 10px;
  }

  .ap-content-body strong {
    font-weight: bold;
  }

  .no-page-break {
    page-break-inside: avoid;
    page-break-before: avoid;
    page-break-after: avoid;
  }

  .ap-content-container {
    position: relative;
    z-index: 0;
}

.ap-content-watermark {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: -1; /* Push behind all content */
    pointer-events: none; /* Prevent blocking clicks */
}

.ap-content-watermark img {
    opacity: 0.25;
    filter: alpha(opacity=25); /* For old IE */
    width: 675px;
    height: 675px;
    position: absolute;
    top: 125px;
    left: 7.5%;
}
</style>
<body>
    {{-- Remove the 'ap-paper-preview' if this is for deployment --}}
    <div class="no-page-break ap-paper" style="font-family: Arial, sans-serif;">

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

