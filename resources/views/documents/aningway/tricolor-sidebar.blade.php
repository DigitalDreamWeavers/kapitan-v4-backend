<div style="
  background-image: url({{ asset('assets/images/aningway/tricolor-sidebar.jpg') }}); 
  background-repeat: no-repeat; background-size: cover; background-position: center; 
  background-color: #cccccc;
  padding: 5px;
  text-align: center;
  border: 1px solid black;
">
    <div style="margin-top: 5px; padding: 0;">
        <p class="ap-sidebar-title" style="font-weight: bold; margin: 0; padding: 0;">
            BARANGAY OFFICIALS
        </p>
        <p class="ap-sidebar-subtitle" style="font-weight: bold; margin: 0; padding: 0;">
            {{$barangay->start_term}} - {{$barangay->end_term}}
        </p>
    </div>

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
                <div class="ap-list-item" style="padding: 5px 8px;">
                    <p class="ap-list-item-title item-first" style="
                              font-weight: bolder;
                              margin-bottom: 0;
                              white-space: nowrap;
                              overflow: hidden;
                              text-overflow: ellipsis;
                              width: 100%;
                          ">
                        {{ mb_strtoupper($official->prefix, 'UTF-8') }} {{ mb_strtoupper($official->name, 'UTF-8') }}
                    </p>

                    @if($official->show_certificate_position)
                        <small class="ap-list-item-subtitle" style="
                                                  margin-top: 0;
                                                  display: block;
                                                  white-space: nowrap;
                                                  overflow: hidden;
                                                  text-overflow: ellipsis;
                                              ">
                            {{ $official->position->name }}
                        </small>
                    @endif
                </div>
            @endif
        @endforeach
    </div>
</div>

<div class="ap-sidebar-document">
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
                                    {{mb_strtoupper((new \Carbon\Carbon(data_get($content, 'issuance_date', 'UTF-8')))->format('F d, Y'))}}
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
                                    {{mb_strtoupper((new \Carbon\Carbon(data_get($content, 'expiration_date', 'UTF-8')))->format('F d, Y'))}}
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

            @endphp

            <img src="data:image/png;base64,{{ $qrBase64 }}" width="100" height="100"
                style="display: block; margin-left: auto; margin-right: auto;">
        </div>
    @endif
</div>


