@extends('layouts.masterlayout')
@section('title', 'Roles - List')

@section('content')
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
                            <h2 class="text-xl font-semibold text-gray-800">Roles</h2>
                            <div class="flex items-center space-x-2  sm:mt-0">
                                <div class="flex items-center space-x-2  sm:mt-0">
                                    <a href="javascript:void(0)"
                                        class="border border-dark text-black hover:bg-black hover:text-white px-4 py-2 rounded-md transition filter-form-append  space-x-1">
                                        <i class="fas fa-filter"></i><span class="filter-btn-text">Filter</span>
                                    </a>
                                    @can('create roles')
                                        <a href="{{ route('roles.create') }}"
                                            class="border border-dark text-black hover:bg-black hover:text-white px-4 py-2 rounded-md transition">
                                            + Create
                                        </a>
                                    @endcan
                                </div>
                            </div>
                        </div>
                        {{-- Filter Form --}}
                        <div class="filter-form  p-3 rounded-md mt-3">
                            <h2 class="text-xl font-semibold text-gray-800 mb-4">Filter Roles</h2>
                            <form action="{{ route('roles.index') }}" method="GET" id="filter-form" name="filter-form">
                                <div class="flex flex-col sm:flex-row sm:items-end sm:gap-4 gap-4">
                                    <input type="text" name="name" placeholder="Enter Name"
                                        value="{{ request('name') }}"
                                        class="w-full sm:w-64 p-2 border border-slate-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <input type="email" name="email" placeholder="Enter Email"
                                        value="{{ request('email') }}"
                                        class="w-full sm:w-64 p-2 border border-slate-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">

                                    <button type="submit" class="btn btn-outline-dark">
                                        Filter
                                    </button>
                                    <button type="submit" class="btn btn-outline-dark reset">
                                        Reset
                                    </button>
                                </div>
                            </form>
                        </div>


                        <div class="table-responsive">
                            <table class="table table-hover w-full text-sm text-gray-700">
                                <thead
                                    class="bg-gray-50 text-gray-600 text-base font-semibold tracking-wide border-b-2 border-gray-300">
                                    <tr>
                                        <th class="px-4 py-3 text-left w-12">#ID</th>
                                        <th class="px-4 py-3 text-left min-w-[120px]">Role Name</th>
                                        <th class="px-4 py-3 text-left">Permissions</th>
                                        <th class="px-4 py-3 text-left min-w-[100px]">Created At</th>
                                        <th class="px-4 py-3 text-center w-32">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @forelse ($roles as $role)
                                        <tr id="row-{{ $role->id }}" class="hover:bg-gray-50 transition-colors">
                                            <td class="px-4 py-3">{{ $role->id }}</td>
                                            <td class="px-4 py-3 truncate max-w-[150px]" title="{{ $role->name }}">
                                                {{ $role->name }}
                                            </td>
                                            <td class="px-4 py-3 max-w-[300px] break-words">
                                                @if ($role->permissions->count())
                                                    @foreach ($role->permissions as $permission)
                                                        <span class="badge badge-secondary me-1 mb-1">
                                                            {{ $permission->name }}
                                                        </span>
                                                    @endforeach
                                                @else
                                                    <span class="badge badge-warning">N/A</span>
                                                @endif
                                            </td>

                                            <td class="px-4 py-3">{{ $role->created_at->format('d M Y') }}</td>
                                            <td class="px-4 py-3">
                                                <div class="flex justify-center items-center space-x-2">
                                                    @can('edit roles')
                                                        <a href="{{ route('roles.edit', $role->id) }}"
                                                            class="btn btn-sm btn-outline-dark rounded-full w-9 h-9 flex items-center justify-center"
                                                            aria-label="Edit role">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                    @endcan
                                                    @can('delete roles')
                                                        <button type="button"
                                                            class="btn btn-sm btn-outline-danger delete-btn rounded-full w-9 h-9 flex items-center justify-center"
                                                            data-id="{{ $role->id }}" data-csrf="{{ csrf_token() }}"
                                                            data-route="{{ route('roles.destroy', $role->id) }}"
                                                            aria-label="Delete role">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    @endcan
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-gray-500 py-4">
                                                No roles found.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{-- Pagination --}}
                        <div class="mt-4">
                            {{ $roles->links() }}
                        </div>

                    </div>
                </div>
            </div>
        </section>
    </div>

    {{-- Delete Script --}}
    <script>
        document.querySelector('.filter-form').style.display = 'none';

        document.querySelector('.filter-form-append').addEventListener('click', function() {
            const btnText = document.querySelector('.filter-btn-text');
            const form = document.querySelector('.filter-form');

            if (form.style.display === 'none' || form.style.display === '') {
                form.style.display = 'block';
                btnText.textContent = 'Close';
            } else {
                form.style.display = 'none';
                btnText.textContent = 'Filter';
            }
        });

        document.querySelector('.reset').addEventListener('click', function(e) {
            e.preventDefault();
            const form = document.getElementById('filter-form');
            const filterForm = document.querySelector('.filter-form');
            const btnText = document.querySelector('.filter-btn-text');
            form.reset();
            filterForm.style.display = 'none';
            btnText.textContent = 'Filter';
            window.location = '{{ route('roles.index') }}';
        });

        window.addEventListener('DOMContentLoaded', function() {
            const params = new URLSearchParams(window.location.search);
            const btnText = document.querySelector('.filter-btn-text');
            const form = document.querySelector('.filter-form');
            if (params.has('name')) {
                form.style.display = 'block';
                btnText.textContent = 'Close';
            }
        })
        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', () => {
                if (confirm("Are YOu Sure You want Delete The User")) {


                    const id = button.getAttribute('data-id');
                    const csrf = button.getAttribute('data-csrf');
                    const route = button.getAttribute('data-route');
                    const trRow = document.getElementById(`row-${id}`);
                    const successDiv = document.getElementById(`successMessage`);
                    const errorDiv = document.getElementById(`errorMessage`);

                    fetch(route, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': csrf,
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                            },
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.status) {
                                if (trRow) trRow.remove();
                                if (successDiv) {
                                    successDiv.textContent = data.success ||
                                        'Role deleted successfully.';
                                    successDiv.style.display = 'block';
                                    setTimeout(() => {
                                        successDiv.style.display = 'none';
                                    }, 5000);
                                }
                            } else {
                                if (errorDiv) {
                                    errorDiv.textContent = data.error || 'Something went wrong.';
                                    errorDiv.style.display = 'block';
                                    setTimeout(() => {
                                        errorDiv.style.display = 'none';
                                    }, 5000);
                                }
                            }
                        })
                        .catch(err => {
                            console.error(err);
                            if (errorDiv) {
                                errorDiv.textContent = 'An error occurred.';
                                errorDiv.style.display = 'block';
                                setTimeout(() => {
                                    errorDiv.style.display = 'none';
                                }, 5000);
                            }
                        });
                }
            });
        });
    </script>
@endsection
