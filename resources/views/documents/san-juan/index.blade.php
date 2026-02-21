<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>DOCUMENT FOR {{mb_strtoupper($document->template->name, 'UTF-8')}} | KAPITAN PH</title>

	<link rel="stylesheet" type="text/css" media="all" href="{{ asset('css/san-juan.css') }}">
	<link rel="stylesheet" type="text/css" media="all" href="{{ asset('css/icons.css') }}">

</head>
<body>
    {{-- Remove the 'ap-paper-preview' if this is for deployment --}}
    <div class="ap-paper"
    style="background-image: url({{ asset('assets/images/san-juan/full.png') }}); background-repeat: no-repeat; background-position: top;">

        @php
            $barangay = $document->profile;
            $constituent = $document->constituent;
            $template = $document->template;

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
                ? json_decode($document->tables)
                : [];
            $approvals = $document->approvals
                ? json_decode($document->approvals)
                : null;
        @endphp

        <div class="ap-document">

            <div class="ap-watermark">
                @if ($barangay->barangay_logo)
                    <img src="{{ env('CDN_URL', '') . '/storage/' . $barangay->barangay_logo }}">
                @endif
            </div>

            <table class="ap-document-table" width="100%">
                <tbody>
                    <tr>
                        <td width="25%">

                            @if(data_get($view, 'sidebar'))
                                @include("documents.{data_get($view, 'sidebar')}", [
                                    'barangay' => $barangay,
                                    'constituent' => $constituent,
                                    'document' => $document,
                                    'template' => $template,
                                    'view' => $view,
                                    'content' => $content,
                                    'options' => $options,
                                    'inputs' => $inputs,
                                ])
                            @else
                                @include('documents.default.sidebar', [
                                    'barangay' => $barangay,
                                    'constituent' => $constituent,
                                    'document' => $document,
                                    'template' => $template,
                                    'view' => $view,
                                    'content' => $content,
                                    'options' => $options,
                                    'inputs' => $inputs,
                                ])
                            @endif
                            
                        </td>

                        <td width="75%" style="border-left: 1px solid black;">

                            @if(data_get($view, 'header'))
                                @include("documents.{data_get($view, 'header')}", [
                                    'barangay' => $barangay,
                                    'template' => $template,
                                ])
                            @else
                                @include('documents.default.header', [
                                    'barangay' => $barangay,
                                    'template' => $template,
                                ])
                            @endif

                            @if(data_get($view, 'content'))
                                @include("documents.{data_get($view, 'content')}", [
                                    'barangay' => $barangay,
                                    'constituent' => $constituent,
                                    'document' => $document,
                                    'template' => $template,
                                    'document' => $document,
                                    'content' => $content,
                                    'options' => $options,
                                    'inputs' => $inputs,
                                    'approvals' => $approvals,
                                ])
                            @else
                                @include("documents.default.content", [
                                    'barangay' => $barangay,
                                    'constituent' => $constituent,
                                    'document' => $document,
                                    'template' => $template,
                                    'document' => $document,
                                    'content' => $content,
                                    'options' => $options,
                                    'inputs' => $inputs,
                                    'approvals' => $approvals,
                                ])
                            @endif

                            @if(data_get($view, 'footer'))
                                @include("documents.{data_get($view, 'footer')}", [
                                    'barangay' => $barangay,
                                ])
                            @else
                                @include('documents.default.footer', [
                                    'barangay' => $barangay,
                                ])
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        

    </div>
</body>
</html>