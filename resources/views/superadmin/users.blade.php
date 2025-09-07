@extends('layouts.app')

@section('content')
@section('hide_footer', true)
<main class="max-w-7xl mx-auto py-10 font-['Plus_Jakarta_Sans']">
    <h1 class="text-3xl md:text-4xl font-extrabold text-[var(--primary-color)] mb-8 text-center">User Management</h1>

    <div class="mb-6 flex flex-col sm:flex-row gap-3">
        <div class="relative flex-1">
            <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M10 2a8 8 0 105.293 14.293l4.707 4.707 1.414-1.414-4.707-4.707A8 8 0 0010 2zm0 2a6 6 0 110 12A6 6 0 0110 4z"/></svg>
            </span>
            <input type="text" id="users-search" value="{{ $q ?? '' }}" placeholder="Search name, email, or role..." class="w-full border border-gray-300 rounded-xl pl-10 pr-4 py-2 focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-pink-300"/>
        </div>
        <button id="clear-users-search" class="px-5 py-2 rounded-xl border border-gray-300 text-[var(--text-secondary)] hover:bg-gray-50 transition" style="display: none;">Clear</button>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">{{ session('error') }}</div>
    @endif

    <div class="bg-white shadow-xl rounded-2xl p-8 border border-gray-200">
        <div class="overflow-x-auto">
            <table class="w-full border rounded-xl overflow-hidden">
                <thead>
                    <tr class="bg-[var(--primary-color)] text-white">
                        <th class="p-3 text-left">Name</th>
                        <th class="p-3 text-left">Email</th>
                        <th class="p-3 text-center">Role</th>
                        <th class="p-3 text-center hidden md:table-cell">Status</th>
                        <th class="p-3 text-center hidden md:table-cell">Last Login</th>
                        <th class="p-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($users as $user)
                    @php
                        $isOnline = $user->last_seen_at && $user->last_seen_at->gt(now()->subMinutes(5));
                    @endphp
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="p-3 font-bold text-[var(--primary-color)]">{{ $user->name }}</td>
                        <td class="p-3">{{ $user->email }}</td>
                        <td class="p-3">
                            <form action="{{ route('superadmin.users.role', $user) }}" method="POST" class="flex items-center gap-2">
                                @csrf
                                <select name="role" class="border-gray-300 rounded-lg px-2 pr-8 py-1 focus:outline-none focus:ring-2 focus:ring-pink-300">
                                    @foreach(['superadmin','admin','viewer'] as $role)
                                        <option value="{{ $role }}" @selected($user->role === $role)
                                            class="capitalize">{{ ucfirst($role) }}</option>
                                    @endforeach
                                </select>
                                <button class="px-3 py-1 bg-[var(--primary-color)] text-white rounded-lg shadow hover:bg-opacity-90 transition">Update</button>
                            </form>
                        </td>
                        <td class="p-3 hidden md:table-cell">
                            @if($isOnline)
                                <span class="inline-flex items-center text-green-700 bg-green-50 px-2.5 py-1 rounded-full text-xs font-semibold"><span class="w-2 h-2 bg-green-600 rounded-full mr-2"></span>Online</span>
                            @else
                                <span class="inline-flex items-center text-gray-600 bg-gray-100 px-2.5 py-1 rounded-full text-xs font-semibold"><span class="w-2 h-2 bg-gray-400 rounded-full mr-2"></span>Offline</span>
                            @endif
                        </td>
                        <td class="p-3 hidden md:table-cell">{{ optional($user->last_login_at)->diffForHumans() ?? '-' }}</td>
                        <td class="p-3">
                            <div class="flex flex-col gap-2">
                                <form action="{{ route('superadmin.users.password', $user) }}" method="POST" class="flex flex-col sm:flex-row items-start sm:items-center gap-2">
                                    @csrf
                                    <input type="password" name="password" placeholder="New password" class="border-gray-300 rounded-lg px-2 py-1 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300 w-full sm:w-auto" required>
                                    <input type="password" name="password_confirmation" placeholder="Confirm" class="border-gray-300 rounded-lg px-2 py-1 text-sm focus:outline-none focus:ring-2 focus:ring-blue-300 w-full sm:w-auto" required>
                                    <button class="px-2 py-1 bg-blue-600 text-white rounded text-xs hover:bg-blue-700 transition">Change</button>
                                </form>
                                <form action="{{ route('superadmin.users.delete', $user) }}" method="POST" onsubmit="return confirm('Delete user {{ $user->email }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="px-2 py-1 bg-red-600 text-white rounded text-xs hover:bg-red-700 transition">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-6 text-center text-gray-500">No users found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>
        <div class="mt-6">{{ method_exists($users, 'links') ? $users->links() : '' }}</div>
    </div>
</main>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Real-time search functionality
    const searchInput = document.getElementById('users-search');
    const clearButton = document.getElementById('clear-users-search');
    const usersTable = document.querySelector('table tbody');
    const originalRows = Array.from(usersTable.querySelectorAll('tr'));

    function performSearch() {
        const searchTerm = searchInput.value.toLowerCase().trim();
        
        originalRows.forEach(row => {
            const cells = row.querySelectorAll('td');
            let matches = false;
            
            cells.forEach(cell => {
                const cellText = cell.textContent.toLowerCase();
                if (cellText.includes(searchTerm)) {
                    matches = true;
                }
            });
            
            row.style.display = matches ? '' : 'none';
        });

        // Show/hide clear button
        clearButton.style.display = searchTerm ? 'block' : 'none';
    }

    // Clear search
    clearButton.addEventListener('click', function() {
        searchInput.value = '';
        performSearch();
    });

    // Debounce search to avoid too many calls
    let searchTimeout;
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(performSearch, 300);
    });

    // Initial search if there's a value
    if (searchInput.value) {
        performSearch();
    }

    // Save scroll position before page unload
    window.addEventListener('beforeunload', function() {
        sessionStorage.setItem('usersPageScrollPosition', window.pageYOffset);
    });

    // Restore scroll position on page load
    document.addEventListener('DOMContentLoaded', function() {
        const savedScrollPosition = sessionStorage.getItem('usersPageScrollPosition');
        if (savedScrollPosition) {
            setTimeout(function() {
                window.scrollTo(0, parseInt(savedScrollPosition));
                sessionStorage.removeItem('usersPageScrollPosition');
            }, 100);
        }
    });
});
</script>
@endpush

@endsection


