@extends('base')
@section('content')
	<script type="text/javascript">
		var $toastContent = $('<span>I am toast content</span>').add($('<button class="btn-flat toast-action">Undo</button>'));
		Materialize.toast($toastContent, 10000);
	</script> 
@stop