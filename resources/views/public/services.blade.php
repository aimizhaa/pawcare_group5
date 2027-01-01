@extends('layout')
@section('title', 'Services')
@section('content')
@include('partials.page-hero',['heading'=>'Our Services','subtitle'=>'Four ways we help animals in need.'])
<div class="container sec">@include('partials.services')</div>
@endsection
