<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>{{$caseDocument->name}} - {{$case->case_no}} | BCMP</title>

	<link rel="stylesheet" type="text/css" media="all" href="{{ asset('css/cases/default.css') }}">
    <link rel="stylesheet" type="text/css" media="all" href="{{ asset('css/icons.css') }}">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            line-height: 1.4;
            color: #000;
        }
        
        .ap-paper {
            width: 100%;
            max-width: 100%;
            margin: 0 auto;
            padding: 0.5in;
            background: #fff;
        }
        
        @media print {
            .ap-paper {
                width: 100%;
                max-width: 100%;
                padding: 0.3in;
            }
        }
    </style>

</head>
<body>
    {{-- Remove the 'ap-paper-preview' if this is for deployment --}}
    <div class="ap-paper">

        @php
            $barangay = $case->profile;
            $view = $caseDocument->view
                ? parseData($caseDocument->view)
                : null;
            $options = $caseDocument->options
                ? parseData($caseDocument->options)
                : null;
            $content = $caseDocument->content
                ? parseData($caseDocument->content)
                : null;
            $committees = $caseDocument->committees
                ? parseData($caseDocument->committees)
                : null;
            $inputs = $caseDocument->inputs
                ? parseData($caseDocument->inputs)
                : [];
            $tables = $caseDocument->tables
                ? parseData($caseDocument->tables)
                : [];
        @endphp

        @php
            $headerView = $view['header'] ?? null;
            $contentView = $view['content'] ?? null;
            
            // Only allow alphanumeric characters and dots in view names
            // Reject view names with spaces or that contain uppercase letters (like "CONCLUSION.RECCOMENDATION")
            $isValidView = function($viewName) {
                if (empty($viewName)) return false;
                // Must be all lowercase, only contain letters, numbers, dots, underscores, hyphens
                return preg_match('/^[a-z0-9._-]+$/', $viewName);
            };
            
            $hasValidHeader = $isValidView($headerView);
            $hasValidContent = $isValidView($contentView);
        @endphp

        {{-- Skip the default header - content has its own title section --}}
        
        {{-- FORCED TEMPLATE OVERRIDE --}}
        @if(!empty($_forcedTemplateView))
            @include($_forcedTemplateView, [
                'case' => $case,
                'caseDocument' => $caseDocument,
                'barangay' => $barangay,
                'content' => $content,
                'inputs' => $inputs,
                'options' => $options,
                'tables' => $tables,
                'committees' => $committees,
                'barangayCases' => $barangayCases ?? collect([]),
            ])
        @elseif($hasValidContent)
            @include("cases.{$contentView}", [
                'case' => $case,
                'barangay' => $barangay,
                'content' => $content,
                'inputs' => $inputs,
                'options' => $options,
                'tables' => $tables,
                'committees' => $committees
            ])
        @else
            @include('cases.default.content', [
                'case' => $case,
                'barangay' => $barangay,
                'content' => $content,
                'inputs' => $inputs,
                'options' => $options,
                'tables' => $tables,
                'committees' => $committees
            ])
        @endif

    </div>
</body>
</html>
