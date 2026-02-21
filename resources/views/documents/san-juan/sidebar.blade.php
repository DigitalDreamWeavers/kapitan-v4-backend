<div class="ap-sidebar">
    <img src="{{ asset('assets/images/san-juan/sidebar.png') }}" style="width: 100%;" alt="Tagline">
    
</div>

<div class="ap-sidebar-document">
    <hr>
    <div class="ap-mtop-15">
        <table class="ap-document-table" width="100%">
            @if(data_get($options, 'with_issuance_date'))
            <tr>
                <td width="40%">
                    <small class="ap-label">
                        DATE ISSUED:
                    </small>
                </td>
                <td width="60%">
                    <div class="ap-text">
                        @if(data_get($content, 'issuance_date'))
                            <small>
                                {{mb_strtoupper((new \Carbon\Carbon(data_get($content, 'issuance_date', 'UTF-8')))->format('F d, Y') )}}
                            </small>
                        @endif
                    </div>
                </td>
            </tr>
            @endif

            @if(data_get($options, 'with_expiration_date'))
            <tr>
                <td width="40%">
                    <small class="ap-label">
                        VALID UNTIL:
                    </small>
                </td>
                <td width="60%">
                    <div class="ap-text">
                        @if(data_get($content, 'expiration_date'))
                            <small>
                                {{mb_strtoupper((new \Carbon\Carbon(data_get($content, 'expiration_date', 'UTF-8')))->format('F d, Y') )}}
                            </small>
                        @endif
                    </div>
                </td>
            </tr>
            @endif
        </table>
    
    </div>

    @if(data_get($options, 'with_qr_code'))
    <div class="ap-seal">
        <small>
            SCAN TO VERIFY
        </small>
    </div>

    <div class="ap-mtop-15">
        @php
            $url = env('BARANGAY_ONLINE_URL') . '/documents/' . $document->slug->code;
            $base64encode = base64_encode(\QrCode::format('png')
                                            // ->merge(asset('image/logo/vh-favicon.jpg'), 0.2, true)
                                            ->size(120)
                                            ->errorCorrection('H')
                                            ->generate($url));
        @endphp
        <img src="data:image/png;base64, {!! $base64encode !!} " width="120" height="120" style="display: block; margin-left: auto; margin-right: auto;">
    </div>
    @endif
</div>