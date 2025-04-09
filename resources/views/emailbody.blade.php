<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>

<body>
    <p>Hi Administrator,</p>
    <h1>A new message is received</h1>

    @if ($email_message)
    <p>
        <i>"{{ $email_message }}"</i>
    </p>
    @endif
    @if ($customer_email)
    <p>
        Cutomer email: {{ $customer_email }}
    </p>
    @endif
</body>

</html>