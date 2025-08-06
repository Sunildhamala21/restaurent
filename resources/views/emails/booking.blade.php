<!DOCTYPE html>
<html>
<head>
    <title>{{ config('app.name') }}</title>
</head>
<body>
    <h3>Booking Confirmation</h3>

    <p><strong>Name:</strong> {{ $body->first_name ?? '' }} {{ $body->last_name ?? '' }}</p>
    <p><strong>Email:</strong> {{ $body->email ?? '' }}</p>
    <p><strong>Contact No:</strong> {{ $body->phone ?? '' }}</p>
    <p><strong>Address:</strong> {{ $body->address ?? '' }}</p>
    <p><strong>Message:</strong> {{ $body->message ?? 'N/A' }}</p>

    <h4>Booking Details</h4>
    <p><strong>Check In:</strong> {{ $body->check_in ?? '' }}</p>
    <p><strong>Check Out:</strong> {{ $body->check_out ?? '' }}</p>
    <p><strong>Adults:</strong> {{ $body->adults ?? '' }}</p>
    <p><strong>Children:</strong> {{ $body->children ?? '' }}</p>

    <h4>Room Details</h4>
    @php
        $rooms = json_decode($body->rooms, true);
    @endphp
    @if(!empty($rooms))
        <table border="1" cellpadding="5" cellspacing="0">
            <tr>
                <th>Room Name</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
            </tr>
            @foreach($rooms as $room)
                <tr>
                    <td>{{ $room['name'] }}</td>
                    <td>${{ number_format($room['price'], 2) }}</td>
                    <td>{{ $room['quantity'] }}</td>
                    <td>${{ number_format($room['total'], 2) }}</td>
                </tr>
            @endforeach
        </table>
    @else
        <p>No rooms selected.</p>
    @endif

    <p><strong>Total Room Price:</strong> ${{ number_format($body->total_price, 2) }}</p>

    @if (!empty($body->redirect_url))
        <p><strong>Room URL:</strong> <a href="{{ $body->redirect_url }}">{{ $body->redirect_url }}</a></p>
    @endif

    <p><strong>IP Address:</strong> {{ $body->ip_address ?? '' }}</p>
</body>
</html>
