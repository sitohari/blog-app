@extends('layouts.main')

@section('container')
<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>MyProject</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="css/register.css" class="style" />
  </head>

  <body>
    <div id="card">
      <div id="card-content">
        <div id="card-title">
          <h2>REGISTER</h2>
          <div class="underline-title"></div>
        </div>
        <form action="/registrasi" method="post" class="form">
          @csrf
          {{-- name --}}
          <label for="name" style="padding-top: 13px"> &nbsp;Name</label>
            <input id="name" class="form-content @error('name') is-invalid @enderror" type="text" name="name" autocomplete="on" required value="{{ old('name')}}"/>
          <div class="form-border"></div>
          @error('name')
          <div class="invalid-feedback">
            {{ $message }}
          </div>
          @enderror
          {{-- username --}}
          <label for="username" style="padding-top: 13px"> &nbsp;Username</label>
            <input id="username" class="form-content @error('username') is-invalid @enderror" type="text" name="username" autocomplete="on" required value="{{ old('username')}}"/>
          <div class="form-border"></div>
          @error('username')
          <div class="invalid-feedback">
            {{ $message }}
          </div>
          @enderror
          {{-- email --}}
          <label for="user-email" style="padding-top: 13px"> &nbsp;Email </label>
            <input id="user-email" class="form-content @error('email') is-invalid @enderror" type="email" name="email" autocomplete="on" required value="{{ old('email')}}"/>
          <div class="form-border"></div>
          @error('email')
          <div class="invalid-feedback">
            {{ $message }}
          </div>
          @enderror
          {{-- password --}}
          <label for="user-password" style="padding-top: 22px">&nbsp;Password </label> 
            <input id="user-password" class="form-content @error('password') is-invalid @enderror" type="password" name="password" required value="{{ old('password')}}"/>
          <div class="form-border"></div>
          @error('password')
          <div class="invalid-feedback">
            {{ $message }}
          </div>
          @enderror
          
            <input id="submit-btn" type="submit" name="submit" value="Register" />
          {{-- <p class="mt-5 mb-3 text-muted" id="signup">&copy;MyBlog</p> --}}
        </form>
      </div>
    </div>
  </body>
</html>

@endsection