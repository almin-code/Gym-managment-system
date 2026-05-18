@extends("components/header")
<section class="home-login">
    <div class="container">
        <div class="form-wrapper">
            <h1>Admin Login</h1>
            <form action="/" method="POST">
                @csrf
                <div>
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}">
                    @error('email')
                    <p class="error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password">
                </div>

                <div>
                    <button class="btn-primary" type="submit">Login</button>
                </div>
            </form>
        </div>
    </div>
</section>