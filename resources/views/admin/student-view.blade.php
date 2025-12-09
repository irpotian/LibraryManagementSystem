@extends('layout')

@section('content')

<style>
/* WRAPPER */
.glass-wrapper {
    max-width: 900px;
    margin: 25px auto;
    font-family: 'Inter', sans-serif;
}

/* GLASS CARD */
.glass-card {
    background: rgba(255, 255, 255, 0.25);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    border-radius: 18px;
    padding: 25px 30px;
    margin-bottom: 25px;
    border: 1px solid rgba(255, 255, 255, 0.35);
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
}

/* USER INFO */
.glass-name {
    font-size: 26px;
    font-weight: 700;
    color: #1f2937;
}

.glass-email {
    font-size: 14px;
    color: #4b5563;
    margin-bottom: 15px;
}

/* ROLE BADGE */
.glass-role {
    padding: 6px 14px;
    border-radius: 20px;
    background: rgba(255,255,255,0.5);
    font-size: 13px;
    font-weight: 600;
    color: #1f2937;
    border: 1px solid rgba(255,255,255,0.6);
}

/* SECTION TITLE */
.glass-section {
    font-size: 20px;
    font-weight: 600;
    margin-bottom: 15px;
    color: #1f2937;
}

/* ACTIVITY LIST */
.glass-activity {
    list-style: none;
    padding: 0;
    margin: 0;
}

.glass-activity-item {
    padding: 14px 18px;
    border-radius: 14px;
    background: rgba(255,255,255,0.45);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255,255,255,0.4);
    margin-bottom: 12px;
    display: flex;
    justify-content: space-between;
    transition: 0.2s ease;
}

.glass-activity-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(0,0,0,0.12);
}

/* LEFT SIDE */
.glass-left {
    display: flex;
    flex-direction: column;
}

.glass-book {
    font-weight: 600;
    color: #111827;
}

.glass-status {
    font-size: 13px;
    color: #4b5563;
}

/* TIME */
.glass-time {
    font-size: 12px;
    color: #6b7280;
}
</style>


<div class="glass-wrapper">

    {{-- USER CARD --}}
    <div class="glass-card">
        <h3 class="glass-name">{{ $user->name }}</h3>
        <p class="glass-email">{{ $user->email }}</p>

        <span class="glass-role">
            {{ ucfirst($user->role) }}
        </span>
    </div>

    {{-- ACTIVITIES --}}
    <div class="glass-card">
        <h5 class="glass-section">Student Activities</h5>

        @if($activities->count())
            <ul class="glass-activity">
                @foreach($activities as $borrow)
                    <li class="glass-activity-item">
                        <div class="glass-left">
                            <span class="glass-book">{{ $borrow->book->title }}</span>
                            <span class="glass-status">Status: {{ ucfirst($borrow->status) }}</span>
                        </div>

                        <span class="glass-time">
                            {{ $borrow->created_at->diffForHumans() }}
                        </span>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="text-muted fst-italic">No activities recorded.</p>
        @endif
    </div>

</div>

@endsection