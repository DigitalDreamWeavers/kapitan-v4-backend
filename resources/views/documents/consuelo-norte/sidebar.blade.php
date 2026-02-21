<div class="ap-sidebar-officials"
    style="background-image: url({{ asset('assets/images/consuelo-norte/sidebar-2.jpg') }}); background-repeat: no-repeat; background-size: cover; background-position: center; background-color: #cccccc;">
    <p class="ap-sidebar-title">
        BARANGAY OFFICIALS
    </p>
    <p class="ap-sidebar-subtitle">
        {{$barangay->start_term}} - {{$barangay->end_term}}
    </p>

    @php
        $officials = $barangay->currentOfficials()->orderBy('order_no', 'asc')->get();
    @endphp

    <div class="ap-sidebar-list">
        @foreach($officials as $index => $official)
            @php
                $officialName = $official->name ?? '';
                $initials = collect(explode(' ', $officialName))->map(fn($w) => mb_strtoupper($w[0] ?? '', 'UTF-8'))->join('');
            @endphp
            @if($official->show_certificate)

                @if($official->show_certificate_photo)
                    <div class="ap-list-image">
                        @if($official->photo)
                            <img src="{{ getDOAsset($official->photo) }}" alt="">
                        @endif
                    </div>
                @endif

                <div class="ap-list-item">
                    <p class="ap-list-item-title item-first">
                        {{ mb_strtoupper($official->prefix, 'UTF-8') }} {{ mb_strtoupper($official->name, 'UTF-8') }}
                    </p>
                    @if($official->show_certificate_position)
                        <small class="ap-list-item-subtitle">{{ $official->position->name }}</small>
                    @endif
                </div>

                <!-- <div class="ap-list-item">
                            <p class="ap-list-item-title">
                                {{ mb_strtoupper($official->prefix, 'UTF-8') }} {{ mb_strtoupper($official->name, 'UTF-8') }}
                            </p>

                            @if($official?->show_certificate_committees)
                                @php
                                    $committees = $official->committees
                                        ? explode('~', $official->committees)
                                        : [];
                                @endphp

                                @foreach($committees as $committee)
                                    <div class="ap-list-item-label">{{ $committee }}</div>
                                @endforeach
                            @endif
                        </div> -->
            @endif
        @endforeach
    </div>
</div>

<div class="ap-sidebar-document">
    <div class="ap-mtop-15">
        <table class="ap-document-table" width="100%">
            @if(hasArrayKey($options, 'with_issuance_date') && $options['with_issuance_date'])
                <tr>
                    <td width="40%">
                        <small class="ap-label">
                            DATE ISSUED:
                        </small>
                    </td>
                    <td width="60%">
                        <div class="ap-text">
                            @if(hasArrayKey($content, 'issuance_date') && $content['issuance_date'])
                                <small>
                                    {{mb_strtoupper((new \Carbon\Carbon(data_get($content, 'issuance_date', 'UTF-8')))->format('F d, Y'))}}
                                </small>
                            @endif
                        </div>
                    </td>
                </tr>
            @endif

            @if(hasArrayKey($options, 'with_expiration_date') && $options['with_expiration_date'])
                <tr>
                    <td width="40%">
                        <small class="ap-label">
                            VALID UNTIL:
                        </small>
                    </td>
                    <td width="60%">
                        <div class="ap-text">
                            @if(hasArrayKey($content, 'expiration_date') && $content['expiration_date'])
                                <small>
                                    {{mb_strtoupper((new \Carbon\Carbon(data_get($content, 'expiration_date', 'UTF-8')))->format('F d, Y'))}}
                                </small>
                            @endif
                        </div>
                    </td>
                </tr>
            @endif
        </table>

    </div>

    @if(hasArrayKey($options, 'with_qr_code') && $options['with_qr_code'])
        <div class="ap-seal">
            <small>
                SCAN TO VERIFY
            </small>
        </div>

        <div class="ap-mtop-15">
            @php

            @endphp

            <img src="data:image/png;base64,{{ $qrBase64 }}" width="100" height="100"
                style="display: block; margin-left: auto; margin-right: auto;">
        </div>
    @endif
</div>