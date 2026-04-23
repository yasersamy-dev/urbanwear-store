@extends('layouts.auth')

@section('content')
<div class="container py-5 d-flex justify-content-center align-items-center" style="min-height: 90vh;">

    <div class="col-md-4">

        <div class="card border-0 shadow-lg rounded-4">
            <div class="card-body p-4">

                <h4 class="text-center mb-4 fw-bold">Welcome Back 👋</h4>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    
                    <div class="mb-3 position-relative">
                        <i class="bi bi-envelope position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>

                        <input type="email"
                               name="email"
                               class="form-control ps-5 @error('email') is-invalid @enderror"
                               placeholder="Email"
                               value="{{ old('email') }}"
                               required>

                        @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    
                    <div class="mb-3 position-relative">
                        <i class="bi bi-lock position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>

                        <input type="password"
                               id="password"
                               name="password"
                               class="form-control ps-5 @error('password') is-invalid @enderror"
                               placeholder="Password"
                               required>

                        
                        <i class="bi bi-eye position-absolute top-50 end-0 translate-middle-y me-3 cursor-pointer"
                           onclick="togglePassword()"></i>

                        @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    
                    <div class="d-flex justify-content-between mb-3">
                        <div>
                            <input type="checkbox" name="remember">
                            <label>Remember me</label>
                        </div>

                        <a href="#" class="small">Forgot?</a>
                    </div>

                    <button class="btn btn-dark w-100 rounded-3">
                        Login
                    </button>

                </form>

                <div class="text-center mt-3">
                    <small>
                        Don't have account?
                        <a href="{{ route('register') }}">Register</a>
                    </small>
                </div>

            </div>
        </div>

    </div>

</div>

<script>
function togglePassword(){
    let input = document.getElementById('password');
    input.type = input.type === 'password' ? 'text' : 'password';
}
</script>
@endsection