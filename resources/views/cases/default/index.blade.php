<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>{{$caseDocument->name}} - {{$case->case_no}} | BCMP</title>

	<link rel="stylesheet" type="text/css" media="all" href="{{ asset('css/cases/default.css') }}">
    <link rel="stylesheet" type="text/css" media="all" href="{{ asset('css/icons.css') }}">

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

        @if($view['index'] && $view['header'])
            @include("cases.{$view['header']}", [
                'barangay' => $barangay,
                'content' => $content
            ])
        @else
            @include('cases.default.header', [
                'barangay' => $barangay,
                'content' => $content
            ])
        @endif

        @if($view['index'] && $view['content'])
            @include("cases.{$view['content']}", [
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