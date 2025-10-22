@extends('layouts.masterlayout')
@section('title', 'User - Create')
@section('content')
    <div class="content-wrapper">
        <section class="content">
            <div class="container-fluid mt-5">
                <div class="card shadow-sm">
                    <div class="card-body">

                        {{-- Success Message --}}
                        @if (session('success'))
                            <div class="alert alert-success bg-green-200 text-black border-start ps-3 small shadow-sm mb-4"
                                id="successMessage">
                                {{ session('success') }}
                            </div>
                            <script>
                                setTimeout(() => {
                                    document.getElementById('successMessage').style.display = 'none';
                                }, 5000); // Hide after 5 seconds
                            </script>
                        @endif

                        {{-- Header --}}
                        <div class="flex justify-between items-center pb-3 border-b-4 border-gray-200">
                            <h2 class="text-xl font-semibold text-gray-800">
                                <a href="{{ route('users.index') }}">Users</a> / Create
                            </h2>
                            <a href="{{ route('users.index') }}"
                                class="border border-dark text-black hover:bg-black hover:text-white px-4 py-2 rounded-md transition">
                                Back
                            </a>
                        </div>

                        <form action="{{ route('users.store') }}" method="POST" class="max-w-4xl  mt-2 p-4">
                            @csrf

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                {{-- User Name --}}
                                <div class="mb-4">
                                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                                    <input type="text" name="name" id="name" placeholder="Enter User Name"
                                        class="w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                                        value="{{ old('name') }}">
                                    @error('name')
                                        <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Email --}}
                                <div class="mb-4">
                                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                    <input type="email" name="email" id="email" placeholder="name@example.com"
                                        class="w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                                        value="{{ old('email') }}">
                                    @error('email')
                                        <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Password --}}
                                <div class="mb-4">
                                    <label for="password"
                                        class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                                    <input type="password" name="password" id="password" placeholder="Enter Password"
                                        class="w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                                    @error('password')
                                        <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Password Confirmation --}}
                                <div class="mb-4">
                                    <label for="password_confirmation"
                                        class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                                    <input type="password" name="password_confirmation" id="password_confirmation"
                                        placeholder="Confirm Password"
                                        class="w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                                    @error('password_confirmation')
                                        <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Roles Checkboxes --}}
                            <div class="mb-6">
                                <label class="block text-sm font-semibold text-gray-700 mb-3">Roles</label>
                                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                                    @forelse ($roles as $role)
                                        <div class="flex items-center space-x-2">
                                            <input type="checkbox" name="roles[]" value="{{ $role->name }}"
                                                id="role_{{ $role->id }}"
                                                class="w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                            <label for="role_{{ $role->id }}"
                                                class="text-sm font-medium text-gray-700">
                                                {{ $role->name }}
                                            </label>
                                        </div>
                                    @empty
                                        <p class="text-center col-span-full text-gray-500">No Roles Found.</p>
                                    @endforelse
                                </div>
                                @error('roles')
                                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="flex justify-end">
                                <button type="submit" class="btn btn-outline-dark">
                                    Submit
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
