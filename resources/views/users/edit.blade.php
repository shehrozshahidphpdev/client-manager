@extends('layouts.masterlayout')
@section('title', 'User - Edit')
@section('content')
    <div class="content-wrapper">
        <section class="content">
            <div class="container-fluid mt-5">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <!-- Success Message -->
                        @if (session('success'))
                            <div class="alert alert-success bg-green-200 text-black border-start ps-3 small shadow-sm mb-4 d-flex justify-content-between align-items-center"
                                id="successMessage">
                                <span>{{ session('success') }}</span>
                                <button type="button" class="btn-close"
                                    onclick="document.getElementById('successMessage').style.display='none';"
                                    aria-label="Close"></button>
                            </div>
                            @push('scripts')
                                <script>
                                    setTimeout(() => {
                                        const message = document.getElementById('successMessage');
                                        message.style.transition = 'opacity 0.5s';
                                        message.style.opacity = '0';
                                        setTimeout(() => {
                                            message.style.display = 'none';
                                        }, 500);
                                    }, 5000); // Fade out after 5 seconds
                                </script>
                            @endpush
                        @endif

                        {{-- Header --}}
                        <div class="flex justify-between items-center pb-3 border-b-4 border-gray-200">
                            <h2 class="text-xl font-semibold text-gray-800">
                                <a href="{{ route('users.index') }}">Users</a> / Edit
                            </h2>
                            <a href="{{ route('users.index') }}"
                                class="border border-dark text-black hover:bg-black hover:text-white px-4 py-2 rounded-md transition">
                                Back
                            </a>
                        </div>

                        <form action="{{ route('users.update', $user->id) }}" method="POST" class="max-w-4xl  mt-2 p-4">
                            @csrf
                            @method('PUT')

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                {{-- User Name --}}
                                <div class="mb-3">
                                    <label for="name" class="text-sm">Name</label>
                                    <input type="text" name="name" id="name" placeholder="Enter User Name"
                                        class="w-full p-2 border border-slate-500 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                        value="{{ old('name', $user->name) }}">
                                    @error('name')
                                        <div class="text-red-500 text-medium mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Email --}}
                                <div class="mb-3">
                                    <label for="email" class="text-sm">Email</label>
                                    <input type="email" name="email" id="email" placeholder="name@example.com"
                                        class="w-full p-2 border border-slate-500 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                        value="{{ old('email', $user->email) }}">
                                    @error('email')
                                        <div class="text-red-500 text-medium mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Password --}}
                                <div class="mb-3">
                                    <label for="password" class="text-sm">Password <span
                                            class="text-gray-500 text-xs">(Leave blank to keep current
                                            password)</span></label>
                                    <input type="password" name="password" id="password" placeholder="Enter New Password"
                                        class="w-full p-2 border border-slate-500 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    @error('password')
                                        <div class="text-red-500 text-medium mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Password Confirmation --}}
                                <div class="mb-3">
                                    <label for="password_confirmation" class="text-sm">Confirm Password <span
                                            class="text-gray-500 text-xs">(Leave blank to keep current
                                            password)</span></label>
                                    <input type="password" name="password_confirmation" id="password_confirmation"
                                        placeholder="Confirm New Password"
                                        class="w-full p-2 border border-slate-500 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    @error('password_confirmation')
                                        <div class="text-red-500 text-medium mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            {{-- Roles Checkboxes --}}
                            <label class="text-sm font-semibold">Roles</label>
                            <div class="grid grid-cols-4 gap-x-10 mb-3">
                                @forelse ($roles as $role)
                                    <div class="flex items-center space-x-2">
                                        <input type="checkbox" name="roles[]" value="{{ $role->name }}"
                                            id="role_{{ $role->id }}"
                                            {{ in_array($role->name, old('roles', $user->roles->pluck('name')->toArray())) ? 'checked' : '' }}
                                            class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                        <label for="role_{{ $role->id }}" class="font-medium text-gray-700"
                                            style="font-weight: 500">
                                            {{ $role->name }}
                                        </label>
                                    </div>
                                @empty
                                    <p class="text-center col-span-4">No Roles Found.</p>
                                @endforelse
                            </div>

                            {{-- Submit Button --}}
                            <div class="flex justify-end">
                                <button type="submit" class="btn btn-outline-dark my-2">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
