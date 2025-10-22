@extends('layouts.masterlayout')
@section('title', 'Permission - Create')

@section('content')
    <!-- Content Wrapper -->
    <div class="content-wrapper">
        <section class="content">
            <div class="container-fluid mt-5">
                <div class="card shadow-sm border-0 rounded-md">
                    <div class="card-body">
                        {{-- Success Message --}}
                        <div class="alert bg-green-100 text-green-800 border-l-4 border-green-500 p-3 mb-4 rounded-md shadow-sm text-sm"
                            id="successMessage" style="display: {{ session('success') ? 'block' : 'none' }};">
                            {{ session('success') ?? '' }}
                        </div>

                        {{-- Error Message --}}
                        <div class="alert bg-red-100 text-red-800 border-l-4 border-red-500 p-3 mb-4 rounded-md shadow-sm text-sm"
                            id="errorMessage" style="display: {{ session('error') ? 'block' : 'none' }};">
                            {{ session('error') ?? '' }}
                        </div>

                        {{-- Header --}}
                        <div class="flex justify-between items-center pb-3 border-b-4 border-gray-200">
                            <h2 class="text-xl font-semibold text-gray-800">
                                <a href="{{ route('permissions.index') }}">Permissions</a> / Create
                            </h2>
                            <a href="{{ route('permissions.index') }}"
                                class="border border-dark text-black hover:bg-black hover:text-white px-4 py-2 rounded-md transition">
                                Back
                            </a>
                        </div>

                        <form action="{{ route('permissions.store') }}" method="POST" class="max-w-lg mx-auto mt-6">
                            @csrf

                            <div class="mb-3">
                                <label for="name" class="block text-sm text-gray-700">Enter Permissions
                                    (comma-separated)</label>
                                <textarea name="name" id="name" rows="4"
                                    placeholder="e.g., post.create, post.edit, post.delete"
                                    class="w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>

                                @error('name')
                                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="flex justify-end">
                                <button type="submit" class="btn btn-outline-dark my-2 w-full sm:w-auto">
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