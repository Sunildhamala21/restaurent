@component('mail::message')

<!DOCTYPE html>
<html>
<head>
	<title>{{config('app.name')}}</title>
</head>
<body>
	<h3>Booking</h3>

	Name :  {{ $body['name'] ?? '' }}
	Email :  {{ $body['email'] ?? '' }}
	Contact No :  {{ $body['phone'] ?? '' }}
	Message :  {{ $body['message'] ?? '' }}
		
	More Information
	Check In :  {{ $body['check_in'] ?? '' }}
	Time :  {{ $body['dining_time'] ?? '' }}
	Adults :  {{ $body['people'] ?? '' }}
	
	@if (isset($body['redirect_url']) && !empty($body['redirect_url']))
    Url : {{ $body['redirect_url'] ?? ''}}
    @endif
	IP Address :  {{ $body['ip_address'] ?? '' }}
</body>
</html>

@endcomponent