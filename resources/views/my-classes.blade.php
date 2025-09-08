@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold mb-6">My Classes</h1>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">{{ session('error') }}</div>
    @endif

    @if($enrollments->isEmpty())
        <p class="text-[var(--text-secondary)]">You have not enrolled in any classes yet.</p>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($enrollments as $enrollment)
                @php 
                    $c = $enrollment->jlptClass; 
                    $s = $enrollment->sswClass;
                @endphp
                <div class="bg-white rounded-xl shadow border p-6">
                    @if($c)
                        <h2 class="text-xl font-bold text-[var(--primary-color)]">JLPT {{ $c->level }}</h2>
                        <p class="mt-2 text-[var(--text-secondary)]">{{ $c->day }} {{ \Carbon\Carbon::createFromFormat('H:i:s', $c->start_time)->format('g:i A') }} - {{ \Carbon\Carbon::createFromFormat('H:i:s', $c->end_time)->format('g:i A') }}</p>
                        <p class="text-[var(--text-secondary)]">Teacher: {{ $c->teacher }}</p>
                        <p class="text-[var(--text-secondary)]">Location: {{ $c->location }}</p>
                        <p class="mt-2 font-bold">Rp {{ number_format($c->price, 0, ',', '.') }}</p>
                    @elseif($s)
                        <h2 class="text-xl font-bold text-[var(--primary-color)]">SSW - {{ $s->program }}</h2>
                        <p class="mt-2 text-[var(--text-secondary)]">{{ $s->day }} {{ \Carbon\Carbon::createFromFormat('H:i:s', $s->start_time)->format('g:i A') }} - {{ \Carbon\Carbon::createFromFormat('H:i:s', $s->end_time)->format('g:i A') }}</p>
                        <p class="text-[var(--text-secondary)]">Teacher: {{ $s->teacher }}</p>
                        <p class="text-[var(--text-secondary)]">Location: {{ $s->location }}</p>
                        <p class="mt-2 font-bold">Rp {{ number_format($s->price, 0, ',', '.') }}</p>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection


