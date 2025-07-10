<!DOCTYPE html>
<html>

<head>
    <title>ID: {{ $resident->code }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
        }

        .id-container {
            width: 85.6mm;
            height: 54mm;
            border: 1px solid #000;
            padding: 10px;
            display: flex;
            justify-content: space-between;
        }

        .section {
            width: 48%;
            font-size: 10px;
        }

        .photo {
            width: 80px;
            height: 80px;
            background: #eee;
            margin-bottom: 10px;
            object-fit: cover;
        }

        .label {
            font-weight: bold;
            font-size: 9px;
        }

        .value {
            margin-bottom: 5px;
        }
    </style>
</head>

<body>
    <div class="id-container">
        <div class="section">
            -->
            <div class="label">Name</div>
            <div class="value">
                {{ $resident->first_name }} {{ $resident->middle_name }} {{ $resident->last_name }} {{ $resident->suffix }}
            </div>

            <div class="label">Birthdate</div>
            <div class="value">{{ $resident->date_of_birth }}</div>

            <div class="label">Gender</div>
            <div class="value">{{ ucfirst($resident->gender) }}</div>

            <div class="label">Barangay</div>
            <div class="value">{{ $resident->barangay->name ?? 'N/A' }}</div>

            <div class="label">Code</div>
            <div class="value">{{ $resident->code }}</div>
        </div>

        <div class="section">
            <div class="label">Blood Type</div>
            <div class="value">{{ $resident->information->blood_type ?? 'N/A' }}</div>

            <div class="label">Citizenship</div>
            <div class="value">{{ $resident->information->citizenship ?? 'N/A' }}</div>

            <div class="label">Contact No</div>
            <div class="value">{{ $resident->contact_no }}</div>

            <div class="label">Place of Birth</div>
            <div class="value">{{ $resident->information->place_of_birth ?? 'N/A' }}</div>

            <div class="label">Signature</div>
            <!-- @if($resident->information->signature)
                <img src="{{ asset('storage/' . $resident->information->signature) }}" alt="Signature" height="40">
            @else
                <div class="value">N/A</div>
            @endif -->
        </div>
    </div>
</body>

</html>