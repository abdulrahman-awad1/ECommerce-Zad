@extends('layouts.master')

@section('title', 'الرئيسية')
@section('body_class', 'page-home')

@section('content')
    @include('user.partials.home-content')
@endsection
