<!---------- /resources/views/documents/tambo/sidebar.blade.php ---------->

<div style="
  /* background-image: url({{ url('assets/images/tambo/sidebar.png') }});  */
  /* background-repeat: no-repeat; background-size: cover; background-position: center;  */
  /* background-color: #cccccc; */
  padding: 20px;
  text-align: left;
  /* border: 1px solid black; */
">
    <div style="margin-top: 50px; padding: 0; font-family: 'Noto Serif', serif, cursive;">
        <p class="ap-sidebar-title" style="font-weight: bold; margin: 0; padding: 0; padding-left: 5px;">
            BARANGAY OFFICIALS
        </p>
        <p class="ap-sidebar-subtitle" style="font-size: 14px; font-weight: bold; font-family: 'Playwrite IN Guides', cursive; margin: 0; padding: 0; padding-left: 5px;">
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
                <div class="ap-list-item" style="padding: 20px 8px; font-size: 18px; font-family: 'Noto Serif', serif, cursive;">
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
