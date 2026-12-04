<!DOCTYPE html>
<html>

<head>
    <title>PPF Kuwait Membership Renewal Confirmed</title>
</head>

<body>
    <p>Dear {{ $memberName }},</p>
    <p>Your PPF Kuwait membership has been successfully renewed. Thank you for continuing to be part of PPF Kuwait.</p>
    @if ($nextRenewalDate !== null)
        <p>Your next renewal date is {{ $nextRenewalDate }}.</p>
    @endif
    <p>Kind regards,<br />PPF Kuwait Membership Team</p>
</body>

</html>
