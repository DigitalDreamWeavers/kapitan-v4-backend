<!------- /resources/views/documents/tambo/index.blade.php -------->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>DOCUMENT FOR {{mb_strtoupper($document->template->name, 'UTF-8')}} | KAPITAN PH</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo+Black&family=Changa+One&family=Gravitas+One&family=Noto+Serif:ital,wght@0,100..900;1,100..900&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
    
    {{-- Inline CSS for wkhtmltopdf - most reliable method --}}
    <style>
        {!! file_get_contents(public_path('css/tambo-doc.css')) !!}
    </style>
    <style>
        {!! file_get_contents(public_path('css/icons.css')) !!}
    </style>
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
        background: url("{{ ($document->profile && $document->profile->barangay_logo) ? getDOAssetBase64($document->profile->barangay_logo, 'blank') : '' }}") no-repeat;
        background-size: 700px auto;
        background-position: 50% center;
    }
</style>
<body>
    {{-- Remove the 'ap-paper-preview' if this is for deployment --}}
    <div class="ap-paper" style="font-family: Arial, sans-serif; background-color: rgba(255, 255, 255, 0.8);">

        @php
            $barangay = $document->profile;
            $constituent = $document->constituent;
            $template = $document->template;

            $barangayName = $barangay->barangay->name ?? '';
            $initials = collect(explode(' ', $barangayName))->map(fn($w) => mb_strtoupper($w[0] ?? '', 'UTF-8'))->join('');
            $view = $document->view ? parseData($document->view) : null;
            $content = $document->content ? parseData($document->content) : null;
            $options = $document->options ? parseData($document->options) : null;
            $inputs = $document->inputs ? parseData($document->inputs) : [];
            $tables = $document->tables ? parseData($document->tables) : [];
            $approvals = $document->approvals ? parseData($document->approvals) : null;
        @endphp

        @php
            $headerView = data_get($view, 'header');
            if ($headerView && !view()->exists("documents." . $headerView)) {
                $headerView = "tambo.header";
            }
        @endphp

        @if($headerView)
            @include("documents." . $headerView, [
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

        <div class="ap-document-content" style="width: 100%; margin: 0 auto; text-align: center;">
                    @php
                        $contentView = data_get($view, 'content');
                        if ($contentView && !view()->exists("documents." . $contentView)) {
                            $contentView = null;
                        }
                    @endphp

                    @if($contentView)
                        @include("documents." . $contentView, [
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
        </div>

        @php
            $footerView = data_get($view, 'footer');
            if ($footerView && !view()->exists("documents." . $footerView)) {
                $footerView = null;
            }
        @endphp

        @if($footerView)
            @include("documents." . $footerView, [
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
