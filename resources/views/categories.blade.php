@extends('layouts.main')

@section('container')
<h1 class="mb-5">Post Categories</h1>

<div class="container">
    <div class="row">
        @foreach ($categories as $category)
        <div class="col-md-4">
            <div class="card bg-dark text-white">
                <img src="https://source.unsplash.com/500x300?{{ $category->name }}" alt="{{ $category->name }} ">
                <div class="card-img-overlay d-flex align-item-center">
                    <h5 class="card-title"> <a class="text-decoration-none text-dark" href="/posts?categories={{ $category->slug }}">{{ $category->name }}</a></h5>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
    {{-- @foreach ($categories as $category)
    <ul>
        <li>
            <a href="/categories/{{ $category->slug }}" class="text-decoration-none">{{ $category->name }}</a>
        </li>
    </ul>
    @endforeach --}}
@endsection