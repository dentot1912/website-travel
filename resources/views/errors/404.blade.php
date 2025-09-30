@extends('layouts.main')

@section('title', '404 - Ticket Indonesia')
@section('link')
  <link rel="stylesheet" href="{{ asset ('frontend/css/styles.css') }}" />
  <link rel="stylesheet" href="{{ asset ('frontend/css/404.css') }}" />
@endsection

@section('logo', '/frontend/assets/logo2.svg')
@section('content')
  <header>
    <div class="section__container">
      <div class="header__content">
      <div class="notFound">
        <h1>Page Not Found</h1>
        <p>We are sorry, the page you acre trying to access is not found. This may caused by a wrong link or the page is no longer available.</p>
        <a href="{{ route('frontend.index') }}">Back to Homepage</a>
      </div>
    </div>
  </header>
  <img class="bg" src="{{ asset('frontend/assets/404.png') }}" alt="">

  <a href="#" class="toTopBtn"><i class="ri-arrow-up-s-line"></i>  </a>
@endsection