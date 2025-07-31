<div class="ap-content" style="
    background: url('{{ asset('assets/images/tambo/bg_back.jpg') }}') no-repeat center center;
    background-size: 100% 100%;
    padding: 1rem;
    font-family: Arial, sans-serif;
    font-size: 10px;
    position: relative;
">

    <div style="text-align: center;">
        <h1 style="font-weight: bold;">TO WHOM IT MAY CONCERN</h1>
    </div>

    <div style="margin-top: 10px;">
        <p style="text-align: center; margin: 0;">
            This is to certify that the bearer whose name, address and photo appears on this card is a bonafide resident
            of this Barangay. Bearer has no derogatory records as of the issuance. Any courtesy and assistance
            extended to him/her is highly appreciated.
        </p>
    </div>

    @if($options['with_approval'])
        <div class="ap-approval" style="margin-top: 20px; text-align: right; padding-right: 2rem;">
            @if(!empty($approvals['signature']))
                <img src="{{ getDOAsset($approvals['signature'], 'blank') }}" alt="Signature"
                    style="width: 80px; height: 30px; object-fit: contain; display: inline-block;">
            @endif

            <p style="font-weight: bold; margin: 0;">{{ $approvals['name'] }}</p>
            <small>{{ $approvals['position'] }}</small>
        </div>
    @endif

    <!-- Date Issued & Expiration -->
    @if($options['with_issuance_date'] && $options['with_expiration_date'])
        @php
            $expirationDate = null;

            if (isset($options['expiration_date'])) {
                if (($options['expiration_date']['default'] ?? '') === 'months') {
                    $expirationDate = now()->addMonths((int) ($options['expiration_date']['months'] ?? 12))->format('F d, Y');
                } elseif (($options['expiration_date']['default'] ?? '') === 'specific') {
                    $expirationDate = (new \Carbon\Carbon($options['expiration_date']['specific'] ?? now()))->format('F d, Y');
                } else {
                    $expirationDate = now()->addMonths(12)->format('F d, Y');
                }
            }
        @endphp

        <div style="position: absolute; bottom: 0px; right: 1rem; text-align: right; font-size: 10px;">
            <p style="margin: 0;">
                <strong>Date Issued:</strong> {{ now()->format('F d, Y') }} —
                <strong>Valid Until:</strong> {{ $expirationDate }}
            </p>
        </div>
    @endif

</div>