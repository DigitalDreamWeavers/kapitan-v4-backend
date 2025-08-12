<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>HOUSEHOLD ID OF {{$identification->code}} | KAPITAN PH</title>

    <link rel="stylesheet" type="text/css" media="all" href="{{ asset('css/identification-household-4.css') }}">

</head>

<body>
    {{-- Remove the 'ap-paper-preview' if this is for deployment --}}
    <div class="ap-paper">

        @php
            $constituent = $identification->constituent;
            $profile = $identification->profile;
            $view = parseData($identification->view);
            $options = parseData($identification->options);
            $content = parseData($identification->content);
            $approvals = parseData($identification->approvals);
        @endphp

        <table>
            <tr>
                <td width="100%">
                    <div class="ap-identification ap-front">

                        @if($view['front'])
                            @include("identifications.{$view['front']}", [
                                'province' => $profile->province,
                                'city' => $profile->city,
                                'barangay' => $profile->barangay,
                                'profile' => $profile,
                                'view' => $view,
                                'content' => $content,
                                'qrBase64' => $qrBase64 ?? null,
                            ])
                           @else
                         @include('identifications.default.front', [
                            'province' => $profile->province,
                            'city' => $profile->city,
                            'barangay' => $profile->barangay,
                            'profile' => $profile,
                            'view' => $view,
                            'content' => $content,
                            'approvals' => $approvals,
                            'qrBase64' => $qrBase64 ?? null,
                        ])
                    @endif
            
                        {{-- @if($view->front)
                            @include("identifications.{$view->front}", [
                                'constituent' => $constituent,
                                'identification' => $identification,
       
                         'content' => $content,
                                'options' => $options,
                            ])
                        @else
                            @include('identifications.default.front', [
                                'constituent' => $constituent,
                                'identification' => $identification,
                                'content' => $content,
                                'options' => $options,
                            ])
                        @endif --}}
                    </div>
                </td>
            </tr>
        </table>

    </div>
</body>
</html>