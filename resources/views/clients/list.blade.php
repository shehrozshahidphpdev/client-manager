@extends('layouts.masterlayout')
@section('title', 'Clients - List')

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
                            <h2 class="text-xl font-semibold text-gray-800">Clients</h2>
                            <div class="flex items-center space-x-2  sm:mt-0">
                                <!-- Filter Button -->
                                <a href="#"
                                    class="border border-dark text-black hover:bg-black hover:text-white px-4 py-2 rounded-md transition filter-form-append filter-form-hiden space-x-1">
                                    <i class="fas fa-filter"></i><span class="filter-btn-text">Filter</span>
                                </a>
                                <!-- Create Button -->

                                <a href="{{ route('clients.create') }}"
                                    class="border border-dark text-black hover:bg-black hover:text-white px-4 py-2 rounded-md transition">
                                    + Create
                                </a>

                            </div>
                        </div>


                        {{-- Filter Form --}}
                        <div class="filter-form  p-3 rounded-md mt-3">
                            <h2 class="text-xl font-semibold text-gray-800 mb-4">Filter clients</h2>
                            <form action="{{ route('clients.index') }}" method="GET" id="filter-form" name="filter-form">
                                <div class="flex flex-col sm:flex-row sm:items-end sm:gap-4 gap-4">
                                    <input type="text" name="client_name" placeholder="Enter Client Name"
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


                        {{-- Table --}}
                        <div class="table-responsive" id="table-container">
                            {{-- @include('users.partials.table') --}}
                            <table class="table table-hover w-full text-sm text-gray-700">
                                <thead
                                    class="bg-gray-50 text-gray-600 text-base font-semibold tracking-wide border-b-2 border-gray-300">
                                    <tr>
                                        <th class="px-6 py-3 text-left whitespace-nowrap" style="width: 5%;">#</th>
                                        <th class="px-6 py-3 text-left whitespace-nowrap" style="width: 20%;">Client Name
                                        </th>
                                        <th class="px-6 py-3 text-left whitespace-nowrap" style="width: 30%;">Email</th>
                                        <th class="px-6 py-3 text-left whitespace-nowrap" style="width: 25%;">Phone No</th>
                                        <th class="px-6 py-3 text-left whitespace-nowrap" style="width: 15%;">Whats App
                                        </th>
                                        <th class="px-6 py-3 text-center whitespace-nowrap" style="width: 5%;">Gender</th>
                                        <th class="px-6 py-3 text-center whitespace-nowrap" style="width: 5%;">Designation
                                        </th>
                                        <th class="px-6 py-3 text-center whitespace-nowrap" style="width: 5%;">City</th>
                                        <th class="px-6 py-3 text-center whitespace-nowrap" style="width: 5%;">Country</th>
                                        <th class="px-6 py-3 text-center whitespace-nowrap" style="width: 5%;">Timezone</th>
                                        <th class="px-6 py-3 text-center whitespace-nowrap" style="width: 5%;">Industry</th>
                                        <th class="px-6 py-3 text-center whitespace-nowrap" style="width: 5%;">Status</th>
                                        <th class="px-6 py-3 text-center whitespace-nowrap" style="width: 5%;">Created_at
                                        </th>
                                        <th class="px-6 py-3 text-center whitespace-nowrap" style="width: 5%;">Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @forelse ($clients as $client)
                                        <tr id="row-{{ $client->id }}" class="hover:bg-gray-50 transition-colors">
                                            <td class="px-6 py-3">{{ $client->id }}</td>
                                            <td class="px-6 py-3 truncate">{{ $client->client_name }}
                                            </td>
                                            <td class="px-6 py-3 truncate">{{ $client->email }}
                                            </td>

                                            <td class="px-6 py-3 truncate">{{ $client->phone_no }}
                                            </td>

                                            <td class="px-6 py-3 truncate">{{ $client->whatsapp }}
                                            </td>

                                            <td class="px-6 py-3 truncate">{{ $client->gender }}
                                            </td>

                                            <td class="px-6 py-3 truncate">{{ $client->designation }}
                                            </td>

                                            <td class="px-6 py-3 truncate">{{ $client->city }}
                                            </td>

                                            <td class="px-6 py-3 truncate">{{ $client->country }}
                                            </td>

                                            {{-- <td class="px-6 py-3 truncate">Localtime: {{ $localtime }} --}}
                                            </td>

                                            <td class="px-6 py-3 truncate">{{ $client->industry }}
                                            </td>

                                            <td class="px-6 py-3 truncate">
                                                <span
                                                    class="badge rounded-pill {{ $client->status === 'Active' ? 'badge-success' : 'badge-danger' }}">

                                                    {{ $client->status }}
                                                </span>

                                            </td>

                                            <td class="px-6 py-3">{{ $client->created_at->format('d M Y') }}</td>
                                            <td class="px-6 py-3 text-right flex justify-end space-x-2">
                                                @can('edit clients')
                                                    <a href="{{ route('clients.edit', $client->id) }}"
                                                        class="btn btn-sm btn-outline-dark me-2 rounded-full w-8 h-8 flex items-center justify-center"
                                                        aria-label="Edit user">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                @endcan
                                                @can('delete clients')
                                                    <button type="button"
                                                        class="btn btn-sm btn-outline-danger delete-btn rounded-full w-8 h-8 flex items-center justify-center"
                                                        data-id="{{ $client->id }}" data-csrf="{{ csrf_token() }}"
                                                        data-route="{{ route('clients.destroy', $client->id) }}"
                                                        aria-label="Delete user">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                @endcan

                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="12" class="text-center text-gray-500 py-4">
                                                No Clients found.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>

                            </table>

                        </div>

                        {{-- Pagination --}}
                        <div class="mt-4" id="pagination-container">
                            {{ $clients->links() }}
                        </div>

                    </div>
                </div>
            </div>
        </section>
    </div>
    {{-- Delete Script --}}
    <script>
        document.querySelector('.filter-form').style.display = 'none';
        document.querySelector('.filter-form-append').addEventListener('click', function(e) {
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
            window.location = '{{ route('clients.index') }}';
        });

        window.addEventListener('DOMContentLoaded', function() {
            const params = new URLSearchParams(window.location.search);
            const filterForm = document.querySelector('.filter-form');
            const btnText = document.querySelector('.filter-btn-text');
            if (params.has('name') || params.has('email')) {
                filterForm.style.display = 'block';
                btnText.textContent = 'Close';
            }
        });

        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', function() {
                if (confirm("Are you sure you want to delete the client?")) {
                    const id = this.getAttribute('data-id');
                    const csrf = this.getAttribute('data-csrf');
                    const route = this.getAttribute('data-route');
                    const trRow = document.getElementById(`row-${id}`);
                    const successDiv = document.getElementById('successMessage');
                    const errorDiv = document.getElementById('errorMessage');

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
                                        'Client deleted successfully.';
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
                            console.error('Delete error:', err);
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
