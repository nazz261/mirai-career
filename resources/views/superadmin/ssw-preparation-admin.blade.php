@extends('layouts.app')

@section('hide_footer', true)

@section('content')
<main class="max-w-6xl mx-auto py-10 font-['Plus_Jakarta_Sans']">
    <h1 class="text-3xl md:text-4xl font-extrabold text-[var(--primary-color)] mb-8 text-center">Manage SSW Preparation Classes</h1>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Add / Edit Class -->
    <div class="bg-white shadow-xl rounded-2xl p-8 mb-12 border border-gray-200">
        <h2 class="text-xl md:text-2xl font-bold text-[var(--primary-color)] mb-6">
            {{ isset($editClass) ? 'Edit SSW Class' : 'Add New SSW Class' }}
        </h2>
        <form method="POST" 
              action="{{ isset($editClass) ? route('ssw-classes.update', $editClass->id) : route('ssw-classes.store') }}">
            @csrf
            @if(isset($editClass))
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block font-semibold mb-1 text-[var(--text-primary)]">Program</label>
                    <select name="program" class="border p-3 rounded-lg w-full" required>
                        <option value="">Select Program</option>
                        @php $pg = old('program', $editClass->program ?? ''); @endphp
                        @foreach([
                            'Nursing Care',
                            'Building Cleaning Management',
                            'Construction',
                            'Machine Parts and Tooling',
                            'Industrial Machinery',
                            'Electric and Information Industries',
                            'Shipbuilding and Ship Machinery',
                            'Automobile Repair and Maintenance',
                            'Aviation',
                            'Accommodation',
                            'Agriculture and Aquaculture',
                            'Food and Beverage Manufacturing',
                            'Food Service',
                            'Automotive Transport Business',
                            'Railway',
                            'Forestry',
                            'Wood Industry',
                        ] as $program)
                            <option value="{{ $program }}" {{ $pg === $program ? 'selected' : '' }}>{{ $program }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block font-semibold mb-1 text-[var(--text-primary)]">Day</label>
                    <select name="day" class="border p-3 rounded-lg w-full" required>
                        <option value="">Select Day</option>
                        @foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $day)
                            <option value="{{ $day }}" {{ old('day', $editClass->day ?? '') == $day ? 'selected' : '' }}>
                                {{ $day }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex gap-2 items-end">
                    <div class="flex-1">
                        <label class="block font-semibold mb-1 text-[var(--text-primary)]">Start Time</label>
                        <input type="time" name="start_time" value="{{ old('start_time', $editClass->start_time ?? '') }}" class="border p-3 rounded-lg w-full" required>
                    </div>
                    <span class="mb-3 font-bold text-[var(--primary-color)]">to</span>
                    <div class="flex-1">
                        <label class="block font-semibold mb-1 text-[var(--text-primary)]">End Time</label>
                        <input type="time" name="end_time" value="{{ old('end_time', $editClass->end_time ?? '') }}" class="border p-3 rounded-lg w-full" required>
                    </div>
                </div>

                <div>
                    <label class="block font-semibold mb-1 text-[var(--text-primary)]">Teacher</label>
                    <input type="text" name="teacher" 
                           value="{{ old('teacher', $editClass->teacher ?? '') }}" 
                           placeholder="Teacher Name" 
                           class="border p-3 rounded-lg w-full" required>
                </div>

                <div>
                    <label class="block font-semibold mb-1 text-[var(--text-primary)]">Location</label>
                    <input type="text" name="location" 
                           value="{{ old('location', $editClass->location ?? '') }}" 
                           placeholder="Location" 
                           class="border p-3 rounded-lg w-full" required>
                </div>

                <div>
                    <label class="block font-semibold mb-1 text-[var(--text-primary)]">Seats Available</label>
                    <input type="number" name="seats" min="0"
                           value="{{ old('seats', $editClass->seats ?? '') }}" 
                           placeholder="Seats Available" 
                           class="border p-3 rounded-lg w-full" required
                           oninput="updateStatusDisplay(this)">
                </div>

                <div>
                    <label class="block font-semibold mb-1 text-[var(--text-primary)]">Price</label>
                    <input type="text" name="price" 
                           value="{{ old('price', $editClass->price ?? '') }}" 
                           placeholder="Price" 
                           class="border p-3 rounded-lg w-full" required>
                </div>

                <div>
                    <label class="block font-semibold mb-1 text-[var(--text-primary)]">Status</label>
                    <input type="text" id="statusDisplay" class="border p-3 rounded-lg w-full bg-gray-100"
                        value="{{ (old('seats', $editClass->seats ?? '') === '') ? '-' : ((old('seats', $editClass->seats ?? '') == 0) ? 'Full' : 'Available') }}"
                        readonly>
                </div>
            </div>

            <div class="mt-8 flex gap-2">
                <button class="bg-[var(--primary-color)] text-white px-6 py-3 rounded-lg font-bold hover:bg-pink-700 transition">
                    {{ isset($editClass) ? 'Update Class' : 'Add Class' }}
                </button>

                @if(isset($editClass))
                    <a href="{{ route('ssw.admin') }}" 
                       class="bg-gray-500 text-white px-6 py-3 rounded-lg font-bold hover:bg-gray-600 transition">
                        Cancel
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Existing Classes -->
    <div class="bg-white shadow-xl rounded-2xl p-8 border border-gray-200">
        <h2 class="text-xl md:text-2xl font-bold text-[var(--primary-color)] mb-4">Existing SSW Classes</h2>
        <div class="mb-6 flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M10 2a8 8 0 105.293 14.293l4.707 4.707 1.414-1.414-4.707-4.707A8 8 0 0010 2zm0 2a6 6 0 110 12A6 6 0 0110 4z"/></svg>
                </span>
                <input type="text" id="ssw-search" value="{{ $q ?? '' }}" placeholder="Search program, day, teacher, location, status..." class="w-full border border-gray-300 rounded-xl pl-10 pr-4 py-2.5 shadow-sm focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-pink-300"/>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full border rounded-xl overflow-hidden">
                <thead>
                    <tr class="bg-[var(--primary-color)] text-white">
                        <th class="p-3">Program</th>
                        <th class="p-3">Day</th>
                        <th class="p-3">Time</th>
                        <th class="p-3">Teacher</th>
                        <th class="p-3">Location</th>
                        <th class="p-3">Seats</th>
                        <th class="p-3">Price</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sswClasses as $class)
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="p-3 font-bold text-[var(--primary-color)]">{{ $class->program }}</td>
                        <td class="p-3">{{ $class->day }}</td>
                        <td class="p-3">{{ $class->start_time }} - {{ $class->end_time }}</td>
                        <td class="p-3">{{ $class->teacher }}</td>
                        <td class="p-3">{{ $class->location }}</td>
                        <td class="p-3">{{ $class->seats }}</td>
                        <td class="p-3">Rp {{ number_format($class->price, 0, ',', '.') }}</td>
                        <td class="p-3">
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-bold {{ $class->seats == 0 ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                                {{ $class->seats == 0 ? 'Full' : 'Available' }}
                            </span>
                        </td>
                        <td class="p-3 flex gap-2">
                            <a href="{{ route('ssw-classes.edit', $class->id) }}" class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600 transition">Edit</a>
                            <form method="POST" action="{{ route('ssw-classes.destroy', $class->id) }}">
                                @csrf
                                @method('DELETE')
                                <button onclick="return confirm('Are you sure?')" class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700 transition">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="p-6 text-center text-gray-500">No SSW classes found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- SSW Enrollments Management -->
    <div class="bg-white shadow-xl rounded-2xl p-8 border border-gray-200 mt-12">
        <h2 class="text-xl md:text-2xl font-bold text-[var(--primary-color)] mb-6">SSW Enrollments Management</h2>
        <div class="mb-6 flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M10 2a8 8 0 105.293 14.293l4.707 4.707 1.414-1.414-4.707-4.707A8 8 0 0010 2zm0 2a6 6 0 110 12A6 6 0 0110 4z"/></svg>
                </span>
                <input type="text" id="ssw-enrollments-search" placeholder="Search user, email, program, teacher, location..." class="w-full border border-gray-300 rounded-xl pl-10 pr-4 py-2 focus:outline-none focus:ring-2 focus:ring-pink-300 focus:border-pink-300"/>
            </div>
            <button id="clear-ssw-enrollments-search" class="px-5 py-2 rounded-xl border border-gray-300 text-[var(--text-secondary)] hover:bg-gray-50 transition" style="display: none;">Clear</button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full border rounded-xl overflow-hidden">
                <thead>
                    <tr class="bg-[var(--primary-color)] text-white">
                        <th class="p-3 text-left">User</th>
                        <th class="p-3 text-left">Email</th>
                        <th class="p-3 text-left">Program</th>
                        <th class="p-3 text-left">Teacher</th>
                        <th class="p-3 text-left">Schedule</th>
                        <th class="p-3 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sswEnrollments as $en)
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="p-3">{{ $en->user->name ?? '-' }}</td>
                            <td class="p-3">{{ $en->user->email ?? '-' }}</td>
                            <td class="p-3">{{ optional($en->sswClass)->program }}</td>
                            <td class="p-3">{{ optional($en->sswClass)->teacher ?? '-' }}</td>
                            <td class="p-3">{{ optional($en->sswClass)->day }} {{ optional($en->sswClass)->start_time }} - {{ optional($en->sswClass)->end_time }}</td>
                            <td class="p-3">
                                <form method="POST" action="{{ route('superadmin.enrollments.delete', $en) }}" onsubmit="return confirm('Delete this enrollment?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="px-3 py-1 bg-red-600 text-white rounded text-xs">Delete</button>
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
        <div class="mt-6">{{ method_exists($sswEnrollments, 'links') ? $sswEnrollments->links() : '' }}</div>
    </div>
</main>

<script>
function updateStatusDisplay(input) {
    const statusDisplay = document.getElementById('statusDisplay');
    if (input.value === '' || input.value === null) {
        statusDisplay.value = '-';
    } else if (parseInt(input.value) === 0) {
        statusDisplay.value = 'Full';
    } else {
        statusDisplay.value = 'Available';
    }
}

// Searches
document.addEventListener('DOMContentLoaded', function() {
    // Classes search
    const searchInput = document.getElementById('ssw-search');
    const classesTableBody = document.querySelectorAll('table')[0]?.querySelector('tbody');
    const classRows = classesTableBody ? Array.from(classesTableBody.querySelectorAll('tr')) : [];
    function performSearch() {
        const q = (searchInput?.value || '').toLowerCase();
        classRows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(q) ? '' : 'none';
        });
    }
    if (searchInput) searchInput.addEventListener('input', performSearch);

    // Enrollments search
    const enrollSearch = document.getElementById('ssw-enrollments-search');
    const enrollClear = document.getElementById('clear-ssw-enrollments-search');
    const enrollTableBody = document.querySelectorAll('table')[1]?.querySelector('tbody');
    const enrollRows = enrollTableBody ? Array.from(enrollTableBody.querySelectorAll('tr')) : [];
    function performEnrollSearch() {
        const term = (enrollSearch?.value || '').toLowerCase();
        enrollRows.forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(term) ? '' : 'none';
        });
        if (enrollClear) enrollClear.style.display = term ? 'block' : 'none';
    }
    if (enrollSearch) enrollSearch.addEventListener('input', performEnrollSearch);
    if (enrollClear) enrollClear.addEventListener('click', function() { enrollSearch.value=''; performEnrollSearch(); });
});
</script>
@endsection
