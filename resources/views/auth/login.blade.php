@extends('layouts.app')

@section('title', 'Login')

@section('content')
<section class="grid" style="place-items: center; min-height: 60vh;">
    <article class="card" style="width: 100%; max-width: 400px;">
        <div class="card-header">
            <h2 style="margin: 0; text-align: center;">Masuk</h2>
        </div>
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div>
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required style="width: 100%;">
                </div>
                <div>
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required style="width: 100%;">
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem;">Masuk</button>
            </form>
        </div>
    </article>
</section>
@endsection

