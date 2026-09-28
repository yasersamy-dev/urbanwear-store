@extends('layouts.auth')

@section('content')

<div class="container auth-section d-flex justify-content-center align-items-center py-5">

    <div class="col-11 col-sm-8 col-md-5 col-lg-4">

        <div class="card auth-card border-0 rounded-4">

            <div class="card-body p-4 p-md-5">

                <h4 class="auth-title text-center mb-2 fw-bold">
                    Welcome Back 👋
                </h4>

                <p class="text-center text-muted small mb-4">
                    Login to your UrbanWear account
                </p>


                <form method="POST" action="{{ route('login') }}">

                    @csrf


                    <!-- Email -->

                    <div class="mb-3">

                       <div class="position-relative">
                   
                           <i class="bi bi-envelope input-icon"></i>
                   
                           <input
                               type="email"
                               name="email"
                               value="{{ old('email') }}"
                               class="form-control ps-5 @error('email') is-invalid @enderror"
                               placeholder="Email address"
                               required
                           >
                   
                       </div>
                   
                       @error('email')
                           <div class="invalid-feedback d-block">
                               {{ $message }}
                           </div>
                       @enderror
                   
                   </div>


                    <!-- Password -->

                    <div class="mb-3 position-relative">

                        <i class="bi bi-lock input-icon position-absolute top-50 start-0 translate-middle-y ms-3"></i>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control ps-5 pe-5 @error('password') is-invalid @enderror"
                            placeholder="Password"
                            required
                        >

                        <i
                            id="passwordIcon"
                            class="bi bi-eye password-toggle position-absolute top-50 end-0 translate-middle-y me-3"
                            onclick="togglePassword()">
                        </i>

                        @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    <!-- Remember / Forgot -->

                    <div class="d-flex justify-content-between align-items-center mb-4">

                        <div class="remember-wrapper d-flex align-items-center gap-2">

                            <input
                                type="checkbox"
                                id="remember"
                                name="remember"
                            >

                            <label for="remember">
                                Remember me
                            </label>

                        </div>


                        <a href="#" class="forgot-link">
                            Forgot password?
                        </a>

                    </div>


                    <!-- Login Button -->

                    <button
                        type="submit"
                        class="btn btn-dark login-btn w-100 rounded-3 fw-semibold">

                        Login

                    </button>

                </form>


                <!-- Register -->

                <div class="text-center mt-4">

                    <small class="register-text">

                        Don't have an account?

                        <a
                            href="{{ route('register') }}"
                            class="register-link">

                            Register

                        </a>

                    </small>

                </div>

            </div>

        </div>

    </div>

</div>


<script>

function togglePassword() {

    const input = document.getElementById('password');
    const icon = document.getElementById('passwordIcon');

    if (input.type === 'password') {

        input.type = 'text';

        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');

    } else {

        input.type = 'password';

        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');

    }

}

</script>

@endsection