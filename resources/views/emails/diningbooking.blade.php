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
	Time :  {{ $body['dining_time'] ?? '' }}
	Adults :  {{ $body['adults'] ?? '' }}
	Children :  {{ $body['children'] ?? '' }}
	
	Dining Price :  ${{ $body['dining_price'] ?? '' }}
	Dining :  {{ $body['dining_name'] ?? '' }}
	
	@if (isset($body['redirect_url']) && !empty($body['redirect_url']))
    Dining Url : {{ $body['redirect_url'] ?? ''}}
    @endif
	IP Address :  {{ $body['ip_address'] ?? '' }}
</body>
</html>

@endcomponent