@extends('layouts.main')

@section('container')
<html>
  <head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>MyProject</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="css/login.css" class="style" />
  </head>
  <body>
    {{--Notif Login  --}}
    @if(session()->has('success'))
    <div class="alert alert-success alert-dismissible fade show " role="alert">
      {{session('success')}}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if(session()->has('loginError'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      {{session('loginError')}}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif
    {{-- From Login --}}
        <div id="card">
          <div id="card-content">
            <div id="card-title">
              <h2>LOGIN</h2>
              <div class="underline-title"></div>
            </div>
            <form action="/login" method="post" class="form">
              @csrf
              <label for="email" style="padding-top: 13px"> &nbsp;Email </label>
              <input id="email" class="form-content @error('email') is-invalid @enderror" type="email" name="email" autocomplete="on" autofocus required value="{{ old('email') }}"/>
              <div class="form-border"></div> 
              @error('email')
              <div class="invalid-feedback">
                {{ $message }}
              </div>
              @enderror
              <label for="password" style="padding-top: 22px">&nbsp;Password </label>
              <input id="password" class="form-content" type="password" name="password" required />
              <div class="form-border"></div>
              
              {{-- <a href="#">
                <legend id="forgot-pass">Lupa Password?</legend>
              </a> --}}
              <input id="submit-btn" type="submit" name="submit" value="LOGIN" />
              <a href="/registrasi" id="signup">Belom Punya Akun?</a>
              {{-- <p class="mt-5 mb-3 text-muted" id="signup">&copy; MyBlog</p> --}}
            </form>
          </div>
        </div>
      </>
    </html>

@endsection