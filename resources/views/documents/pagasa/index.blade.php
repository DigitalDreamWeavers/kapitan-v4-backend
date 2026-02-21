<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>DOCUMENT FOR {{mb_strtoupper($document->template->name, 'UTF-8')}} | KAPITAN PH</title>

	<link rel="stylesheet" type="text/css" media="all" href="{{ asset('css/pagasa-2.css') }}">
	<link rel="stylesheet" type="text/css" media="all" href="{{ asset('css/icons.css') }}">

</head>
<style>
  body {
        background: url("{{ getDOAsset($document->profile->barangay_logo, "blank") }}") no-repeat;
        background-size: 700px auto;
        background-position: 80% center; /* less than 50% means move left */
    }
</style>
<body>
    {{-- Remove the 'ap-paper-preview' if this is for deployment --}}
    <div class="ap-paper" style="
        font-family: Arial, sans-serif;
        background-color: rgba(255, 255, 255, 0.8); /* white, 80% opaque */ ">

        @php
            $barangay = $document->profile;
            $constituent = $document->constituent;
            $template = $document->template;

            $barangayName = $barangay->barangay->name ?? '';
            $initials = collect(explode(' ', $barangayName))->map(fn($w) => mb_strtoupper($w[0] ?? '', 'UTF-8'))->join('');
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

        @if(data_get($view, 'header'))
            @include("documents.{data_get($view, 'header')}", [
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
                                'qrCodeBase64' => $qrBase64,
                                'initials' => $initials,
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
                                'qrCodeBase64' => $qrBase64,
                                'initials' => $initials,
                            ])
                        @endif
                        
                    </td>

                    <td width="75%">

                        @if(data_get($view, 'content'))
                            @include("documents.{data_get($view, 'content')}", [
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
                            @include("documents.default.content", [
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

        @if(data_get($view, 'footer'))
            @include("documents.{data_get($view, 'footer')}", [
                'barangay' => $barangay,
            ])
        @else
            @include('documents.default.footer', [
                'barangay' => $barangay,
            ])
        @endif

    </div>
</body>
</html>