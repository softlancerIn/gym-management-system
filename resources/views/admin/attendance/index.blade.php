@extends('layouts.admin')

@section('header', 'Daily Attendance Management')

@section('content')
<div style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center;">
    <div style="display: flex; gap: 1rem; align-items: center;">
        <span class="badge" style="background: rgba(34, 197, 94, 0.1); color: #4ade80;">
            <i class="fa-solid fa-users"></i> Total Logs Today: {{ \App\Models\Attendance::where('date', now()->toDateString())->count() }}
        </span>
    </div>
    
    <form action="{{ route('admin.attendance.index') }}" method="GET" style="display: flex; gap: 0.5rem;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or phone..." 
               style="background: var(--glass); border: 1px solid var(--glass-border); padding: 0.6rem 1rem; border-radius: 12px; color: white; width: 300px;">
        <button type="submit" class="btn-primary">Search</button>
    </form>
</div>

<div class="glass-card" style="padding: 0;">
    <div class="table-container" style="border: none; border-radius: 20px;">
        <table>
            <thead>
                <tr>
                    <th>Member</th>
                    <th>Entry Time</th>
                    <th style="text-align: right;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($members as $member)
                    @php 
                        $attendance = $member->todayAttendance();
                        $isIn = $member->isPunchedIn();
                    @endphp
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 1rem;">
                                <div style="width: 40px; height: 40px; border-radius: 10px; background: var(--glass); display: flex; align-items: center; justify-content: center; font-weight: 700;">
                                    {{ substr($member->name, 0, 1) }}
                                </div>
                                <div>
                                    <p style="font-weight: 600; margin: 0;">{{ $member->name }}</p>
                                    <p style="font-size: 0.75rem; color: var(--text-dim); margin: 0;">{{ $member->phone }}</p>
                                </div>
                            </div>
                        </td>
                        <td>{{ $attendance && $attendance->punch_in ? \Carbon\Carbon::parse($attendance->punch_in)->format('h:i A') : '---' }}</td>
                        <td style="text-align: right;">
                            <form action="{{ route('admin.users.attendance.punch', $member->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-primary" 
                                        style="background: rgba(34, 197, 94, 0.1); 
                                               color: #4ade80; 
                                               border: 1px solid var(--glass-border);
                                               padding: 0.5rem 1rem;
                                               font-size: 0.8rem;">
                                    <i class="fa-solid fa-right-to-bracket"></i>
                                    Record Entry
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 3rem; color: var(--text-dim);">
                            No members found matching your criteria.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="pagination-container">
    {{ $members->links() }}
</div>
@endsection
