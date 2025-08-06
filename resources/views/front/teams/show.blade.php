<?php
if (session()->has('success')) {
	$session_success = session('success');
	session()->forget('success');
}

if (session()->has('error')) {
	$session_error = session('error');
	session()->forget('error');
}
?>
@push('style')

@endpush

@section('meta_og_title', $team->name)
@extends('front.layouts.front_inner')
@section('content')


@endsection

@section('script')
<script>
	$(document).ready(function() {
		$('.datepicker').datepicker({
			format: 'mm/dd/yyyy',
			autoclose: true
		});
	});
</script>
<script type="text/javascript">
	$(function() {
		var session_success = '{{ $session_success ?? '' }}';
		var session_error = '{{ $session_error ?? '' }}';

		var Toast = Swal.mixin({
			toast: true,
			// position: 'top-end',
			showConfirmButton: false,
			timer: 3000,
			timerProgressBar: true
		});

		if (session_success) {
			Toast.fire({
				icon: 'success',
				title: session_success
			});
		}
		if (session_error) {
			Toast.fire({
				icon: 'error',
				title: session_error
			});
		}
	});
</script>

@endsection