@extends('layouts.masterlayout')

@section('content')
    @if (session('message'))
        <script>
            Swal.fire({
                toast: true,
                position: 'top-right',
                icon: 'success',
                title: '{{ session('message') }}',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                customClass: {
                    popup: 'swal2-toast swal2-rounded'
                }
            });
        </script>
    @endif
@endsection
