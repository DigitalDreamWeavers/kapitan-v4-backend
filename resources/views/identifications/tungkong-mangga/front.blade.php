<div class="ap-content">

    @if($identification->constituent_type_id == 1)

        <table class="ap-content-table">
            <tr>
                <td width="70%">

                    <div class="ap-content-details">
                        <div class="ap-name">

                            <p>
                                {{ $constituent->fullName()}}
                            </p>
                        </div>

                        <div class="ap-other">
                            <table width="100%">
                                <tr>
                                    <td width="40%">
                                        <div class="ap-details">
                                            <small>
                                                DATE OF BIRTH
                                            </small>
                                            <p>
                                                {{ (new \Carbon\Carbon($constituent->date_of_birth))->format('M d, Y')}}
                                            </p>
                                        </div>

                                    </td>
                                    <td width="40%">
                                        <div class="ap-details">
                                            <small>
                                                CIVIL STATUS
                                            </small>
                                            <p>
                                                {{ $constituent->civil_status ? $constituent->civilStatuses[$constituent->civil_status] : 'N/A' }}
                                            </p>
                                        </div>

                                    </td>
                                    <td width="20%">
                                        <div class="ap-details">
                                            <small>
                                                GENDER
                                            </small>
                                            <p>
                                                {{ $constituent->genders[$constituent->gender]}}
                                            </p>
                                        </div>

                                    </td>
                                </tr>

                                <tr>
                                    <td colspan="2" width="100%">
                                        <div class="ap-details">
                                            <small>
                                                ADDRESS
                                            </small>
                                            <p>
                                                {{ $constituent->address }}
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            </table>

                            <table width="100%">
                                <tr>
                                    <td width="60%">
                                        <div class="ap-details">
                                            <small>
                                                PRECINCT NO.
                                            </small>
                                            <p>
                                                {{ $constituent->precinct_no ?: 'N/A' }}
                                            </p>
                                        </div>
                                    </td>
                                    <td width="40%">
                                        @if($options['with_expiration_date'])
                                            <div class="ap-details">
                                                <small>
                                                    VALID UNTIL
                                                </small>
                                                @php
                                                    $expirationDate = null;

                                                    if (isset($options['expiration_date'])) {
                                                        if (($options['expiration_date']['default'] ?? '') === 'months') {
                                                            $expirationDate = now()->addMonths((int) ($options['expiration_date']['months'] ?? 12))->format('M d, Y');
                                                        } elseif (($options['expiration_date']['default'] ?? '') === 'specific') {
                                                            $expirationDate = (new \Carbon\Carbon($options['expiration_date']['specific'] ?? now()))->format('M d, Y');
                                                        } else {
                                                            $expirationDate = now()->addMonths(12)->format('M d, Y');
                                                        }
                                                    }
                                                @endphp
                                                <p>
                                                    {{mb_strtoupper($expirationDate, 'UTF-8')}}
                                                </p>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </td>

                <td width="30%">

                    <div class="ap-content-photo">
                        <img src="{{ getDOAsset($constituent->photo)}}">
                    </div>

                    <div class="ap-content-signature">
                         @if($options['with_applicant_signature'])
                            <img src="{{ getDOAsset($constituent->information->signature, "blank") }}"
                                style="width: 80px; height: 5px; object-fit: contain; display: block;">
                        @endif
                        <div class="ap-line"></div>
                        <small>
                            {{ $constituent->code }}
                        </small>
                    </div>
                </td>
            </tr>
        </table>

    @endif
</div>