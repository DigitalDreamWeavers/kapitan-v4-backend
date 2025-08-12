<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>IDENTIFICATION OF {{$identification->code}} | KAPITAN PH</title>

    <link rel="stylesheet" type="text/css" media="all" href="{{ asset('css/identification/kabataan/default.css') }}">

</head>

<body>
    {{-- Remove the 'ap-paper-preview' if this is for deployment --}}
    <div class="ap-paper">

        @php
            $constituent = $identification->constituent;
            $profile = $identification->profile;
            $view = is_string($identification->view) ? json_decode($identification->view, true) : $identification->view;
            $options = is_string($identification->options) ? json_decode($identification->options, true) : $identification->options;
            $content = is_string($identification->content) ? json_decode($identification->content, true) : $identification->content;
            $approvals = is_string($identification->approvals) ? json_decode($identification->approvals, true) : $identification->approvals;
        @endphp

        <table>
            <tr>
                <td width="50%">
                    <div class="ap-identification ap-identification-front"
                        style="background-image: url({{ asset('assets/images/kabataan-id/background-1.png') }}); background-repeat: no-repeat; background-size: cover; background-position: center; background-color: #fff;">

                        @if($view['header'])
                            @include("identifications.{$view['header']}", [
                                'province' => $profile->province,
                                'city' => $profile->city,
                                'barangay' => $profile->barangay,
                                'profile' => $profile,
                                'view' => $view,
                                'content' => $content,
                            ])
                        @else
                            @include('identifications.default.header', [
                                'province' => $profile->province,
                                'city' => $profile->city,
                                'barangay' => $profile->barangay,
                                'profile' => $profile,
                                'view' => $view,
                                'content' => $content,
                            ])
                        @endif
        
                        @if($view['front'])
                            @include("identifications.{$view['front']}", [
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
                @endif
                    </div>
                </td>
                <td width="50%">
                    <div class="ap-identification ap-identification-back">

                        @if($view['back'])
                            @include("identifications.{$view['back']}", [
                                'constituent' => $constituent,
                                'profile' => $profile,
                                'identification' => $identification,
                                'approvals' => $approvals,
                                'options' => $options,
                                'qrBase64' => $qrBase64 ?? null,
                            ])
                        @else
                            @include('identifications.default.back', [
                                'constituent' => $constituent,
                                'profile' => $profile,
                                'identification' => $identification,
                                'approvals' => $approvals,
                                'options' => $options,
                                'qrBase64' => $qrBase64 ?? null,
                            ])
                        @endif
                    </div>
                </td>
            </tr>
        </table>

    </div>
</body>
</html>