<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admission Card</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        .card { border:1px solid #333; padding:20px; width:700px; margin:auto; }
        .header { text-align:center; }
        .details { margin-top:20px; }
    </style>
</head>
<body>
    <div class="card">
        <div class="header">
            <h2>University of Dhaka — Arts Faculty</h2>
            <h3>Professional Masters Program — Admission Card</h3>
        </div>
        <div class="details">
            <p><strong>Applicant:</strong> {{ $application->user->name }}</p>
            <p><strong>Email:</strong> {{ $application->user->email }}</p>
            <p><strong>Application ID:</strong> {{ $application->id }}</p>
            <p><strong>Admission Card No:</strong> {{ $application->admission_card_number }}</p>
            <p><strong>Program:</strong> {{ $application->program }}</p>
            <p><strong>Approved At:</strong> {{ $application->approved_at }}</p>
        </div>
    </div>
</body>
</html>
