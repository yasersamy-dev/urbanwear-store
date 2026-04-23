@extends('layouts.auth')

@section('content')
<div class="container py-5 d-flex justify-content-center align-items-center" style="min-height: 90vh;">

    <div class="col-md-4">

        <div class="card border-0 shadow-lg rounded-4">
            <div class="card-body p-4">

                <h4 class="text-center mb-4 fw-bold">Create Account 🚀</h4>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <input type="text" name="name" class="form-control mb-2" placeholder="Full Name" required>

                    <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>

                    <div class="position-relative mb-2">
                        <input type="password" id="pass" name="password" class="form-control" placeholder="Password" required>
                        <i class="bi bi-eye position-absolute top-50 end-0 translate-middle-y me-3"
                           onclick="toggle('pass')"></i>
                    </div>

                    <div class="position-relative mb-3">
                        <input type="password" id="confirm" name="password_confirmation" class="form-control" placeholder="Confirm Password" required>
                        <i class="bi bi-eye position-absolute top-50 end-0 translate-middle-y me-3"
                           onclick="toggle('confirm')"></i>
                    </div>

                    <button class="btn btn-dark w-100 rounded-3">Register</button>

                </form>

                <div class="text-center mt-3">
                    <small>
                        Already have account?
                        <a href="{{ route('login') }}">Login</a>
                    </small>
                </div>

            </div>
        </div>

    </div>

</div>

<script>
function toggle(id){
    let input = document.getElementById(id);
    input.type = input.type === 'password' ? 'text' : 'password';
}
</script>
@endsection