<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>DOCUMENT FOR {{mb_strtoupper($document->template->name, 'UTF-8')}} | KAPITAN PH</title>

	<link rel="stylesheet" type="text/css" media="all" href="{{ asset('css/consuelo-norte.css') }}">
	<link rel="stylesheet" type="text/css" media="all" href="{{ asset('css/icons.css') }}">
    <link rel="stylesheet" type="text/css" media="all" href="{{ asset('css/fontawesome.css') }}">
	<link rel="stylesheet" type="text/css" media="all" href="{{ asset('css/fa-icons-solid.css') }}">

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
    <div class="ap-paper"
    style="background-image: url({{ asset('assets/images/consuelo-norte/paper-16.png') }}); background-repeat: no-repeat; background-size: cover; background-position: top;">

        @php
            $barangay = $document->profile;
            $constituent = $document->constituent;
            $template = $document->template;

            $view = $document->view
                ? parseData($document->view)
                : null;
            $content = $document->content
                ? parseData($document->content)
                : null;
            $options = $document->options
                ? parseData($document->options)
                : null;
            $inputs = $document->inputs
                ? parseData($document->inputs)
                : [];
            $tables = $document->tables
                ? parseData($document->tables)
                : [];
            $approvals = $document->approvals
                ? parseData($document->approvals)
                : null;
        @endphp

        <table class="ap-document-table" width="100%">
            <tbody>
                <tr>
                    <td width="30%">

                        @if($view['sidebar'])
                            @include("documents.{$view['sidebar']}", [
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

                    <td width="70%">

                        @if($view['header'])
                            @include("documents.{$view['header']}", [
                                'barangay' => $barangay,
                                'template' => $template,
                            ])
                        @else
                            @include('documents.default.header', [
                                'barangay' => $barangay,
                                'template' => $template,
                            ])
                        @endif

                        @if($view['content'])
                            @include("documents.{$view['content']}", [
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

                    </td>
                </tr>
            </tbody>
        </table>

        @if($view['footer'])
            @include("documents.{$view['footer']}", [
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