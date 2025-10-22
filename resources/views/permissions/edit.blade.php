@extends('layouts.masterlayout')

@section('content')
    <!-- Content Wrapper -->
    <div class="content-wrapper">
        <section class="content">
            <div class="container-fluid mt-5">
                <div class="card shadow-sm">
                    <div class="card-body">
                        {{-- Header --}}
                        <div class="flex justify-between items-center pb-3 border-b-4 border-gray-200">
                            <h2 class="text-xl font-semibold text-gray-800">
                                <a href="{{ route('permissions.index') }}">Permissions</a> / Edit
                            </h2>
                            <a href="{{ route('permissions.index') }}"
                                class="border border-dark text-black hover:bg-black hover:text-white px-4 py-2 rounded-md transition">
                                Back
                            </a>
                        </div>

                        <form action="{{ route('permissions.update', $permission->id) }}" method="POST"
                            class="max-w-lg ml-4 mt-6">
                            @csrf
                            @method('PUT')
                            <label for="name" class="text-sm">Name</label>
                            <div class="mb-3">
                                <input type="text" name="name" placeholder="Enter Permission Name"
                                    value="{{ old('name', $permission->name) }}"
                                    class="w-80 p-2 border border-slate-500 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                @error('name')
                                    <div class="text-red-500 text-medium mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-outline-dark  my-2">Submit</button>
                        </form>

                    </div>
                </div>
            </div>

        </section>
    </div>
@endsection
