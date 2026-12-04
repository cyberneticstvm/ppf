<!DOCTYPE html>
<html>

<head>
    <title>PPF Kuwait {{ $forRenewal ? 'Membership Renewal Pending' : 'Membership Application Status Update' }}</title>
</head>

<body>
    <p>Dear {{ $memberName }},</p>
    @if ($forRenewal)
        <p>Your PPF Kuwait membership renewal is pending. We will email you when your renewal is complete.</p>
    @else
        <p>Your PPF Kuwait membership application is pending review. Our membership team will email you once a decision has been made.</p>
    @endif
    <p>Kind regards,<br />PPF Kuwait Membership Team</p>
</body>

</html>
