<div class="ap-content">

    @if($identification->constituent_type_id == 2)

        <table class="ap-content-table">
            <tr>
                <td width="70%">

                    <div class="ap-content-details">
                        <div class="ap-name">
                            <p>
                                {{ $constituent->name}}
                            </p>
                            <p style="font-weight: normal;">
                                {{ $constituent->position->name }}
                            </p>
                        </div>
                        <hr />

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
                                    <td width="40%">
                                        @if($options['with_expiration_date'])
                                            <div class="ap-details">
                                                <small>
                                                    ISSUANCE DATE:
                                                </small>
                                                @php
                                                    $issuanceDate = Carbon\Carbon::now()->format('M d, Y');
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
                            <img src="{{ getDOAsset(null, "blank") }}"
                                style="width: 80px; height: 5px; object-fit: contain; display: block;">
                        @endif
                        <div class="ap-line"></div>
                        <small style="font-size: 7px;">
                            {{ $constituent->code }}
                        </small>
                    </div>
                </td>
            </tr>
        </table>

    @endif
</div>