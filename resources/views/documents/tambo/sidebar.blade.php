<div style="background: {{ property_exists($view, 'sidebar_background_color') ? $view->sidebar_background_color : '' }};
  padding: 5px;
  text-align: start;
  border: 1px solid black;">
  
  @php
      $officials = $barangay->officials()->orderBy('order_no', 'asc')->get();
  @endphp

  <div class="ap-sidebar-list">
      @foreach($officials as $index => $official)
          @php
              $officialName = $official->name ?? '';
              $initials = collect(explode(' ', $officialName))->map(fn($w) => strtoupper($w[0] ?? ''))->join('');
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
                      {{ strtoupper($official->prefix) }} {{ strtoupper($official->name) }}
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
