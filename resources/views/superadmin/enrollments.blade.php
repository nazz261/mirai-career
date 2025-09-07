@extends('layouts.app')

@section('hide_footer', true)

@section('content')
<main class="max-w-6xl mx-auto py-10 font-['Plus_Jakarta_Sans']">
    <h1 class="text-3xl md:text-4xl font-extrabold text-[var(--primary-color)] mb-8 text-center">Enrollments Management</h1>

    <div class="mb-6 flex flex-col sm:flex-row gap-3">
        <div class="relative flex-1">
            <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-gray-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M10 2a8 8 0 105.293 14.293l4.707 4.707 1.414-1.414-4.707-4.707A8 8 0 0010 2zm0 2a6 6 0 110 12A6 6 0 0110 4z"/></svg>
            </span>
            <input type="text" id="enrollments-search" value="{{ $q ?? '' }}" placeholder="Search user, email, level, teacher, location..." class="w-full border border-gray-300 rounded-xl pl-10 pr-4 py-2 focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-pink-300"/>
        </div>
        <button id="clear-enrollments-search" class="px-5 py-2 rounded-xl border border-gray-300 text-[var(--text-secondary)] hover:bg-gray-50 transition" style="display: none;">Clear</button>
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-50 text-green-700 border border-green-200 rounded">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-4 p-4 bg-red-50 text-red-700 border border-red-200 rounded">{{ session('error') }}</div>
    @endif

    <div class="bg-white shadow-xl rounded-2xl p-8 border border-gray-200">
        <div class="overflow-x-auto">
            <table class="w-full border rounded-xl overflow-hidden">
                <thead>
                    <tr class="bg-[var(--primary-color)] text-white">
                        <th class="p-3">User</th>
                        <th class="p-3">Level</th>
                        <th class="p-3">Schedule</th>
                        <th class="p-3">Teacher</th>
                        <th class="p-3">Location</th>
                        <th class="p-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($enrollments as $enrollment)
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="p-3">
                            <div class="font-bold text-[var(--primary-color)]">{{ $enrollment->user->name ?? '—' }}</div>
                            <div class="text-xs text-gray-500">{{ $enrollment->user->email ?? '' }}</div>
                        </td>
                        <td class="p-3 font-bold text-[var(--primary-color)]">{{ $enrollment->jlptClass->level ?? '—' }}</td>
                        <td class="p-3">
                            @if($enrollment->jlptClass)
                                {{ $enrollment->jlptClass->day }}
                                {{ \Carbon\Carbon::createFromFormat('H:i:s', $enrollment->jlptClass->start_time)->format('g:i A') }} -
                                {{ \Carbon\Carbon::createFromFormat('H:i:s', $enrollment->jlptClass->end_time)->format('g:i A') }}
                            @else
                                —
                            @endif
                        </td>
                        <td class="p-3">{{ $enrollment->jlptClass->teacher ?? '—' }}</td>
                        <td class="p-3">{{ $enrollment->jlptClass->location ?? '—' }}</td>
                        <td class="p-3">
                            <form method="POST" action="{{ route('superadmin.enrollments.delete', $enrollment) }}" onsubmit="return confirm('Delete this enrollment? This will free one seat in the class.');" class="inline">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-700 hover:text-red-800 font-semibold bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-6 text-center text-gray-500">No enrollments found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>
        <div class="mt-6">{{ method_exists($enrollments, 'links') ? $enrollments->links() : '' }}</div>
    </div>
</main>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Real-time search functionality
    const searchInput = document.getElementById('enrollments-search');
    const clearButton = document.getElementById('clear-enrollments-search');
    const enrollmentsTable = document.querySelector('table tbody');
    const originalRows = Array.from(enrollmentsTable.querySelectorAll('tr'));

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
        sessionStorage.setItem('enrollmentsPageScrollPosition', window.pageYOffset);
    });

    // Restore scroll position on page load
    document.addEventListener('DOMContentLoaded', function() {
        const savedScrollPosition = sessionStorage.getItem('enrollmentsPageScrollPosition');
        if (savedScrollPosition) {
            setTimeout(function() {
                window.scrollTo(0, parseInt(savedScrollPosition));
                sessionStorage.removeItem('enrollmentsPageScrollPosition');
            }, 100);
        }
    });
});
</script>
@endpush

@endsection


