@extends('errors.layout')

@section('title', 'Under Maintenance')
@section('code', '503')
@section('heading', 'We’ll be back shortly')
@section('message', 'We’re carrying out scheduled maintenance to improve our services. Please check back soon.')
@section('action')
<a href="mailto:info@nexacoretech.co.ke" class="btn">Contact Us</a>
@endsection
