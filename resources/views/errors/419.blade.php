@extends('errors.layout')

@section('title', 'Session Expired')
@section('code', '419')
@section('heading', 'Your session has expired')
@section('message', 'For your security, the page timed out. Please go back, refresh the page and try again.')
@section('action')
<a href="{{ url()->previous() }}" class="btn">Go Back</a>
<a href="/" class="btn btn-light">Home</a>
@endsection
