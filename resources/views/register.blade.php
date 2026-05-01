@extends('layout.app')

@section('title' )

@section('content')
    <div class="form-wrapper">
        <div class="form-card">
            <h2>User Registration</h2>

            @if ($errors->any())
                <div class="error-box">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="/register" onsubmit="return checkPassword()">
                @csrf

                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="name" >
                </div>

                <div class="form-group">
                    <label>Phone No.</label>
                    <input type="text" name="phone" >
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" >
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" id="password" name="password" >
                </div>

                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" id="confirm_password" name="password_confirmation">
                </div>

                <p id="message"></p>

<form method="POST" action="/login" onsubmit="return checkPassword()">
                @csrf
                <button type="submit">Register</button>
            </form>
        </div>
    </div>
@endsection
    <script>
        function checkPassword() {
            let password = document.getElementById("password").value;
            let confirmPassword = document.getElementById("confirm_password").value;
            let message = document.getElementById("message");

            if (password !== confirmPassword) {
                message.innerHTML = "Passwords do not match";
                message.style.color = "red";
                return false; 
            }

            message.innerHTML = "Passwords matched";                
            message.style.color = "green";
            return true; 
        }
    </script>