@component('mail::message')

Hi <b>{{ $user->name }}</b>,

<p>We Understand it happens.</p>

@component('mail::button', ['url' => url('reset/'.base64_encode($user->remember_token))])
Reset Your Password
@endcomponent

<p>In case you have any issues recovering your password, please contact us.</p>

Thanks,<br>
{{ config('app.name') }}
@endcomponent