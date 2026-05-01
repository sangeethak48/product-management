@extends('layout.app')
@section('title','login' )

@section('content')
    <div class="form-wrapper">
        <div class="form-card">
            <h2>User Login</h2>

            @if ($errors->any())
                <div class="error-box">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form method="POST" action="/login">
                @csrf
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" >
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" id="password" name="password" >
                </div>

                <button type="submit">Login</button>
            </form>
            <p>Don't have an account?<a href="/">Sign up</a></p>
        </div>
    </div>
@endsection