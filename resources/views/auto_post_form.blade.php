@extends('layouts.app')

@section('content')

<form id="postForm" method="POST" action="{{ $url }}">
    @csrf
    <input type="hidden" name="order_id" value="{{ $order_id }}">
</form>

<script>
    document.getElementById('postForm').submit();
</script>

@endsection

