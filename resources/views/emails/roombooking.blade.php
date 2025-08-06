@component('mail::message')

<!DOCTYPE html>
<html>
<head>
	<title>{{config('app.name')}}</title>
</head>
<body>
	<h3>Booking</h3>

	Name :  {{ $body['first_name'] ?? '' }} {{ $body['last_name'] ?? '' }}
	Email :  {{ $body['email'] ?? '' }}
	Contact No :  {{ $body['phone'] ?? '' }}
	Address :  {{ $body['address'] ?? '' }}
	Message :  {{ $body['message'] ?? '' }}
		
	More Information
	Check In :  {{ $body['check_in'] ?? '' }}
	Check Out :  {{ $body['check_out'] ?? '' }}
	Adults :  {{ $body['adults'] ?? '' }}
	Children :  {{ $body['children'] ?? '' }}
	
	Room Price :  ${{ $body['rooms_price'] ?? '' }}
	Rooms :  {{ $body['rooms_name'] ?? '' }}
	
	No of Room  :  {{ $body['room'] ?? '' }}
	Total Room Price  :  ${{ $body['total_room_price'] ?? '' }}
	@if (isset($body['redirect_url']) && !empty($body['redirect_url']))
    Room Url : {{ $body['redirect_url'] ?? ''}}
    @endif
	IP Address :  {{ $body['ip_address'] ?? '' }}
</body>
</html>

@endcomponent