@extends('layouts.masterlayout')
@section('title', 'Permissions - List')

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
                            <h2 class="text-xl font-semibold text-gray-800">Permissions</h2>
                            <div class="flex items-center space-x-2  sm:mt-0">
                                <a href="#"
                                    class="border border-dark text-black hover:bg-black hover:text-white px-4 py-2 rounded-md transition filter-btn space-x-1">
                                    <i class="fas fa-filter"></i><span class="filter-btn-text">Filter</span>
                                </a>
                                @can('create permissions')
                                    <a href="{{ route('permissions.create') }}"
                                        class="border border-dark text-black hover:bg-black hover:text-white px-4 py-2 rounded-md transition">
                                        + Create
                                    </a>
                                @endcan
                            </div>
                        </div>


                        {{-- Filter Form --}}
                        <div class="filter-form  p-3 rounded-md mt-3">
                            <h2 class="text-xl font-semibold text-gray-800 mb-4">Filter Permissions</h2>
                            <form action="{{ route('permissions.index') }}" method="GET" id="filter-form"
                                name="filter-form">
                                <div class="flex flex-col sm:flex-row sm:items-end sm:gap-4 gap-4">
                                    <input type="text" name="name" placeholder="Enter Name"
                                        value="{{ request('name') }}"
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
                                        <th class="px-4 py-3 text-left whitespace-nowrap w-[5%]">#ID</th>
                                        <th class="px-4 py-3 text-left whitespace-nowrap w-[80%]">Permission Name</th>
                                        <th class="px-4 py-3 text-center whitespace-nowrap w-[15%]">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @forelse ($permissions as $permission)
                                        <tr id="row-{{ $permission->id }}" class="hover:bg-gray-50 transition-colors">
                                            <td class="px-4 py-3">{{ $permission->id }}</td>
                                            <td class="px-4 py-3 truncate" title="{{ $permission->name }}">
                                                {{ $permission->name }}</td>
                                            <td class="px-4 py-3 flex justify-center space-x-2">
                                                @can('edit permissions')
                                                    <a href="{{ route('permissions.edit', $permission->id) }}"
                                                        class="btn btn-sm btn-outline-dark rounded-full w-8 h-8 flex items-center justify-center"
                                                        aria-label="Edit permission">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                @endcan
                                                @can('delete permissions')
                                                    <button type="button"
                                                        class="btn btn-sm btn-outline-danger delete-btn rounded-full w-8 h-8 flex items-center justify-center"
                                                        data-id="{{ $permission->id }}" data-csrf="{{ csrf_token() }}"
                                                        data-route="{{ route('permissions.destroy', $permission->id) }}"
                                                        aria-label="Delete permission">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                @endcan
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-gray-500 py-4">
                                                No permissions found.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        {{-- Pagination --}}
                        <div class="mt-4">
                            {{ $permissions->links() }}
                        </div>

                    </div>
                </div>
            </div>
        </section>
    </div>

    {{-- Delete Script --}}
    <script>
        document.querySelector('.filter-form').style.display = 'none';
        document.querySelector('.filter-btn').addEventListener('click', function(e) {
            e.preventDefault();
            const filterForm = document.querySelector('.filter-form');
            const btnText = document.querySelector('.filter-btn-text');
            if (filterForm.style.display === 'none' || filterForm.style.display === '') {
                filterForm.style.display = 'block';
                btnText.textContent = "Close";
            } else {
                filterForm.style.display = 'none';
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
            window.location = '{{ route('permissions.index') }}';
        });

        window.addEventListener('DOMContentLoaded', function(e) {
            e.preventDefault();
            const params = new URLSearchParams(window.location.search);
            const form = document.querySelector('.filter-form');
            const btn = document.querySelector('.filter-btn-text');
            if (params.has('name')) {
                form.style.display = 'block';
                btn.textContent = 'Close';
            }
        });

        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', () => {
                if (confirm("Are You Sure You want To Delete The Permission")) {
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
                                        'Permission deleted successfully.';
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
