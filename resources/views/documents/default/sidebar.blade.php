<div class="ap-sidebar-officials"
    style="background: <?php echo hasArrayKey($view, 'sidebar_background_color') ? (is_array($view) ? $view['sidebar_background_color'] : data_get($view, 'sidebar_background_color')) : ''?>">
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
            @if(hasArrayKey($options, 'with_issuance_date') && (is_array($options) ? $options['with_issuance_date'] : data_get($options, 'with_issuance_date')))
                <tr>
                    <td width="40%">
                        <small class="ap-label">
                            DATE ISSUED:
                        </small>
                    </td>
                    <td width="60%">
                        <div class="ap-text">
                            @if(hasArrayKey($content, 'issuance_date') && (is_array($content) ? $content['issuance_date'] : data_get($content, 'issuance_date')))
                                <small>
                                    {{mb_strtoupper((new \Carbon\Carbon(is_array($content, 'UTF-8') ? $content['issuance_date'] : data_get($content, 'issuance_date')))->format('F d, Y'))}}
                                </small>
                            @endif
                        </div>
                    </td>
                </tr>
            @endif

            @if(hasArrayKey($options, 'with_expiration_date') && (is_array($options) ? $options['with_expiration_date'] : data_get($options, 'with_expiration_date')))
                <tr>
                    <td width="40%">
                        <small class="ap-label">
                            VALID UNTIL:
                        </small>
                    </td>
                    <td width="60%">
                        <div class="ap-text">
                            @if(hasArrayKey($content, 'expiration_date') && (is_array($content) ? $content['expiration_date'] : data_get($content, 'expiration_date')))
                                <small>
                                    {{mb_strtoupper((new \Carbon\Carbon(is_array($content, 'UTF-8') ? $content['expiration_date'] : data_get($content, 'expiration_date')))->format('F d, Y'))}}
                                </small>
                            @endif
                        </div>
                    </td>
                </tr>
            @endif
        </table>

    </div>

    @if(hasArrayKey($options, 'with_qr_code') && (is_array($options) ? $options['with_qr_code'] : data_get($options, 'with_qr_code')))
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