@extends('layouts.masterlayout')
@section('title', 'Roles - Create')
@section('content')
    <!-- Content Wrapper -->
    <div class="content-wrapper">
        <section class="content">
            <div class="container-fluid mt-5"> <!-- Added margin-top for spacing -->
                <div class="card shadow-sm">
                    <div class="card-body">
                        {{-- Header --}}
                        <div class="flex justify-between items-center pb-3 border-b-4 border-gray-200">
                            <h2 class="text-xl font-semibold text-gray-800">
                                <a href="{{ route('roles.index') }}">Roles</a> / Edit
                            </h2>
                            <a href="{{ route('roles.index') }}"
                                class="border border-dark text-black hover:bg-black hover:text-white px-4 py-2 rounded-md transition">
                                Back
                            </a>
                        </div>

                        <form action="{{ route('roles.update', $role->id) }}" method="POST" class="max-w-2lg ml-2 mt-4">
                            @csrf
                            @method('PUT')
                            {{-- Role Name --}}
                            <label for="name" class="text-sm">Name</label>
                            <div class="mb-3">
                                <input type="text" name="name" placeholder="Enter Role Name"
                                    class="w-full max-w-md p-2 border border-slate-500 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                    value="{{ old('name', $role->name) }}">
                                @error('name')
                                    <div class="text-red-500 text-medium mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Permissions Checkboxes --}}
                            <label class="text-sm font-semibold">Permissions</label>
                            <div class="grid grid-cols-4 gap-x-10 mb-3">
                                @forelse ($permissions as $permission)
                                    <div class="flex items-center space-x-2">
                                        <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                                            id="perm_{{ $permission->id }}"
                                            {{ in_array($permission->name, $hasPermissions) ? 'checked' : '' }}
                                            class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                        <label for="perm_{{ $permission->id }}" class="font-medium text-gray-700"
                                            style="font-weight: 500">
                                            {{ $permission->name }}
                                        </label>
                                    </div>
                                @empty
                                    <p class="text-center col-span-4">No Permissions Found.</p>
                                @endforelse
                            </div>

                            <div class="flex justify-end">
                                {{-- Submit Button --}}
                                <button type="submit" class="btn btn-outline-dark  my-2">Submit</button>
                            </div>
                        </form>


                    </div>
                </div>
            </div>

        </section>
    </div>
@endsection
