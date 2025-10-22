<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <title>TeamSync | Register</title>
    @include('layouts.partials.links')
    <style>
        body {
            background-color: rgb(12, 119, 155);
        }

        .card {
            border-radius: 15px;
            border: 100px solid rgb(48, 144, 176);
        }
    </style>
</head>

<body>
    <div class="container d-flex align-items-center justify-content-center min-vh-100">
        <div class="card shadow-sm border-0" style="width: 100%; max-width: 400px;">
            <div class="card-body p-5">
                <h1 class="text-center mb-4 fw-bold">TeamSync</h1>
                <p class="text-center text-muted mb-4">Sign up for your account</p>

                <form id="registerForm">
                    @csrf
                    <div class="form-floating mb-3">
                        <label for="name">Name</label>
                        <input type="text" class="form-control" id="name" name="name"
                            placeholder="Enter Your Name">
                        <span class="text-danger" id="name-error"></span>
                    </div>
                    <div class="form-floating mb-3">
                        <label for="email">Email address</label>
                        <input type="email" class="form-control" id="email" name="email"
                            placeholder="name@example.com">
                        <span class="text-danger" id="email-error"></span>
                    </div>
                    <div class="form-floating mb-3">
                        <label for="password">Password</label>
                        <input type="password" class="form-control" id="password" name="password"
                            placeholder="Password">
                        <span class="text-danger" id="password-error"></span>
                    </div>
                    <div class="form-floating mb-4">
                        <label for="password_confirmation">Confirm Password</label>
                        <input type="password" class="form-control" id="password_confirmation"
                            name="password_confirmation" placeholder="Confirm Password">
                        <span class="text-danger" id="password_confirmation-error"></span>
                    </div>
                    <div class="d-grid mb-3">
                        <button class="btn btn-primary btn-lg" type="submit">Register</button>
                    </div>
                    <div class="text-center">
                        Already have an account? <a href="{{ route('login') }}">Login</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('input[name="_token"]').val()
                }
            });

            let registerUrl = "{{ route('account.register') }}";

            $('#registerForm').submit(function(e) {
                e.preventDefault();
                $('.text-danger').text('');
                $('.form-control').removeClass('is-invalid');

                $.ajax({
                    type: "POST",
                    url: registerUrl,
                    data: $(this).serialize(),
                    dataType: "json",
                    success: function(response) {
                        if (response.status) {
                            // alert('hello');
                            // window.location.href = "{{ route('dashboard') }}";
                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: response.message,
                                position: 'top-end',
                                showConfirmButton: false,
                                timer: 3000,
                                toast: true,
                                background: '#fff',
                                customClass: {
                                    popup: 'colored-toast'
                                }
                            }).then(() => {
                                window.location.href = "{{ route('dashboard') }}";
                            });
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function(key, value) {
                                $(`#${key}-error`).text(value[0]);
                                $(`#${key}`).addClass('is-invalid');
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error!',
                                text: 'Registration failed. Please try again.',
                                position: 'top-end',
                                showConfirmButton: false,
                                timer: 3000,
                                toast: true,
                                background: '#fff',
                                customClass: {
                                    popup: 'colored-toast'
                                }
                            });
                        }
                    }
                });
            });
        });
    </script>
</body>

</html>
