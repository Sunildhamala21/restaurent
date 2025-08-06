@component('mail::message')

<!DOCTYPE html>
<html>
<head>
	<title>{{config('app.name')}}</title>
</head>
<body>
	<h3>Quick Enquiry</h3>

	Name : {{ $body['name'] ?? '' }}
	Email : {{ $body['email'] ?? '' }}
	Address :  {{ $body['address'] ?? '' }}
	Phone No :  {{ $body['phone'] ?? '' }}
	Quantity :  {{ $body['quantity'] ?? '' }}
	Message :  {{ $body['message'] ?? '' }}

	More Information
	@if (isset($body['redirect_url']) && !empty($body['redirect_url']))
    Url : {{ $body['redirect_url'] ?? ''}}
    @endif
	IP Address :  {{ $body['ip_address'] ?? '' }}
</body>
</html>

@endcomponent