@extends('layouts.admin')

@section('header', 'Gym Members')

@section('content')
<div class="glass-card" style="margin-bottom: 2rem; padding: 1.5rem;">
    <form action="{{ route('admin.users.index') }}" method="GET" style="display: flex; gap: 1rem; flex-wrap: wrap;">
        <div style="flex: 1; min-width: 250px;">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or phone..." style="width: 100%; background: rgba(15, 23, 42, 0.5); border: 1px solid var(--glass-border); border-radius: 12px; padding: 0.8rem 1rem; color: white; outline: none;">
        </div>
        <div style="width: 150px;">
            <select name="status" style="width: 100%; background: rgba(15, 23, 42, 0.5); border: 1px solid var(--glass-border); border-radius: 12px; padding: 0.8rem 1rem; color: white; outline: none; appearance: none;">
                <option value="">All Status</option>
                <option value="Active" {{ request('status') == 'Active' ? 'selected' : '' }}>Active</option>
                <option value="Inactive" {{ request('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                <option value="Expired" {{ request('status') == 'Expired' ? 'selected' : '' }}>Expired</option>
            </select>
        </div>
        <button type="submit" class="btn-primary">
            <i class="fa-solid fa-magnifying-glass"></i> Filter
        </button>
    </form>
</div>

<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem; margin-bottom: 2rem;">
    <!-- Export / Import Card -->
    <div class="glass-card" style="padding: 1.5rem; display: flex; align-items: center; justify-content: space-between; gap: 2rem;">
        <div style="display: flex; gap: 1rem; align-items: center;">
            <a href="{{ route('admin.users.export') }}" class="btn-primary" style="background: var(--glass); color: white;">
                <i class="fa-solid fa-file-export"></i> Export Members
            </a>
            <div style="width: 1px; height: 30px; background: var(--glass-border);"></div>
            <form action="{{ route('admin.users.import') }}" method="POST" enctype="multipart/form-data" style="display: flex; gap: 1rem; align-items: center;">
                @csrf
                <input type="file" name="file" required style="font-size: 0.8rem; color: var(--text-dim);">
                <button type="submit" class="btn-primary" style="background: var(--primary); padding: 0.5rem 1rem;">
                    <i class="fa-solid fa-file-import"></i> Import
                </button>
            </form>
        </div>
        <a href="{{ route('admin.users.template') }}" style="font-size: 0.8rem; color: var(--primary); text-decoration: none;">
            <i class="fa-solid fa-download"></i> Download Template
        </a>
    </div>

    <div class="glass-card" style="padding: 1.5rem; display: flex; align-items: center; justify-content: flex-end;">
        <a href="{{ route('admin.users.create') }}" class="btn-primary">
            <i class="fa-solid fa-user-plus"></i> Manual Admission
        </a>
    </div>
</div>

<div class="glass-card" style="padding: 0; overflow: hidden;">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Member</th>
                    <th>Phone</th>
                    <th>Plan</th>
                    <th>Expiry</th>
                    <th>Status</th>
                    <th>Fingerprint</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    @php
                        $sub = $user->activeSubscription();
                    @endphp
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 1rem;">
                                <div style="width: 40px; height: 40px; border-radius: 10px; overflow: hidden; background: var(--glass);">
                                    @if($user->profile_photo)
                                        <img src="{{ asset($user->profile_photo) }}" alt="" style="width: 100%; height: 100%; object-fit: cover;">
                                    @else
                                        <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; font-weight: 700;">
                                            {{ substr($user->name, 0, 1) }}
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <p style="font-weight: 600;">{{ $user->name }}</p>
                                    <p style="font-size: 0.75rem; color: var(--text-dim);">Joined {{ $user->created_at->format('M Y') }}</p>
                                </div>
                            </div>
                        </td>
                        <td>{{ $user->phone }}</td>
                        <td>
                            @if($sub)
                                {{ $sub->plan->name }}
                            @else
                                <span style="color: var(--text-dim);">No Plan</span>
                            @endif
                        </td>
                        <td>
                            @if($sub)
                                <span style="{{ \Carbon\Carbon::parse($sub->expiry_date)->isPast() ? 'color: #f87171;' : '' }}">
                                    {{ \Carbon\Carbon::parse($sub->expiry_date)->format('d M, Y') }}
                                </span>
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $user->status === 'Active' ? 'badge-success' : ($user->status === 'Expired' ? 'badge-danger' : 'badge-warning') }}">
                                {{ $user->status }}
                            </span>
                        </td>
                        <td>
                            @if($user->fingerprint_id)
                                <span style="color: #4ade80;"><i class="fa-solid fa-fingerprint"></i> {{ $user->fingerprint_id }}</span>
                            @else
                                <span style="color: var(--text-dim);"><i class="fa-solid fa-circle-xmark"></i> Missing</span>
                            @endif
                        </td>
                        <td>
                            <div style="display: flex; gap: 0.5rem;">
                                <a href="{{ route('admin.users.show', $user->id) }}" class="btn-primary" style="padding: 0.4rem 0.8rem; font-size: 0.8rem; background: var(--glass);">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.users.edit', $user->id) }}" class="btn-primary" style="padding: 0.4rem 0.8rem; font-size: 0.8rem; background: var(--glass);">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <form action="{{ route('admin.users.attendance.punch', $user->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn-primary" style="padding: 0.4rem 0.8rem; font-size: 0.8rem; background: rgba(34, 197, 94, 0.1); color: #4ade80; border: 1px solid rgba(255,255,255,0.1);" title="Punch In">
                                        <i class="fa-solid fa-right-to-bracket"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.users.toggle-status', $user->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn-primary" style="padding: 0.4rem 0.8rem; font-size: 0.8rem; background: {{ $user->status === 'Active' ? 'rgba(239, 68, 68, 0.1)' : 'rgba(34, 197, 94, 0.1)' }}; color: {{ $user->status === 'Active' ? '#f87171' : '#4ade80' }}; border: 1px solid rgba(255,255,255,0.1);">
                                        <i class="fa-solid {{ $user->status === 'Active' ? 'fa-user-slash' : 'fa-user-check' }}"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 3rem; color: var(--text-dim);">No members found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="pagination-container">
    {{ $users->links() }}
</div>
@endsection
