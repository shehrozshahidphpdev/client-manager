<table class="table table-hover w-full text-sm text-gray-700">
    <thead class="bg-gray-50 text-gray-600 text-base font-semibold tracking-wide border-b-2 border-gray-300">
        <tr>
            <th class="px-6 py-3 text-left whitespace-nowrap" style="width: 5%;">#</th>
            <th class="px-6 py-3 text-left whitespace-nowrap" style="width: 20%;">Name</th>
            <th class="px-6 py-3 text-left whitespace-nowrap" style="width: 30%;">Email</th>
            <th class="px-6 py-3 text-left whitespace-nowrap" style="width: 25%;">Roles</th>
            <th class="px-6 py-3 text-left whitespace-nowrap" style="width: 15%;">Created At</th>
            <th class="px-6 py-3 text-center whitespace-nowrap" style="width: 5%;">Actions</th>
        </tr>
    </thead>
    <tbody class="divide-y divide-gray-200">
        @forelse ($users as $user)
            <tr id="row-{{ $user->id }}" class="hover:bg-gray-50 transition-colors">
                <td class="px-6 py-3">{{ $user->id }}</td>
                <td class="px-6 py-3 truncate" title="{{ $user->name }}">{{ $user->name }}</td>
                <td class="px-6 py-3 truncate" title="{{ $user->email }}">{{ $user->email }}</td>
                <td class="px-6 py-3 truncate" title="{{ $user->roles->pluck('name')->implode(', ') ?? 'No Roles' }}">
                    {{ $user->roles->pluck('name')->implode(', ') ?? 'No Roles' }}
                </td>
                <td class="px-6 py-3">{{ $user->created_at->format('d M Y') }}</td>
                <td class="px-6 py-3 text-right flex justify-end space-x-2">
                    <a href="{{ route('users.edit', $user->id) }}"
                        class="btn btn-sm btn-outline-dark me-2 rounded-full w-8 h-8 flex items-center justify-center"
                        aria-label="Edit user">
                        <i class="fas fa-edit"></i>
                    </a>
                    <button type="button"
                        class="btn btn-sm btn-outline-danger delete-btn rounded-full w-8 h-8 flex items-center justify-center"
                        data-id="{{ $user->id }}" data-csrf="{{ csrf_token() }}"
                        data-route="{{ route('users.destroy', $user->id) }}" aria-label="Delete user">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center text-gray-500 py-4">
                    No users found.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
