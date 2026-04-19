@extends('layouts.admin')

@section('header', 'Edit Membership Plan')

@section('content')
<div style="max-width: 600px; margin: 0 auto;">
    <div class="glass-card">
        <form action="{{ route('admin.plans.update', $plan->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="input-group">
                <label for="name">Plan Name</label>
                <input type="text" id="name" name="name" value="{{ old('name', $plan->name) }}" required>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div class="input-group">
                    <label for="duration_months">Duration (Months)</label>
                    <input type="number" id="duration_months" name="duration_months" value="{{ old('duration_months', $plan->duration_months) }}" min="1" required>
                </div>
                <div class="input-group">
                    <label for="price">Price (₹)</label>
                    <input type="number" id="price" name="price" value="{{ old('price', $plan->price) }}" step="0.01" min="0" required>
                </div>
            </div>

            <div class="input-group">
                <label for="description">Description (Optional)</label>
                <textarea id="description" name="description" style="width: 100%; background: rgba(15, 23, 42, 0.5); border: 1px solid var(--glass-border); border-radius: 12px; padding: 0.8rem 1rem; color: white; outline: none; height: 100px;">{{ old('description', $plan->description) }}</textarea>
            </div>

            <div style="margin-top: 2rem; display: flex; gap: 1rem; justify-content: flex-end;">
                <a href="{{ route('admin.plans.index') }}" class="btn-primary" style="background: var(--glass); color: white;">Cancel</a>
                <button type="submit" class="btn-primary">Update Plan</button>
            </div>
        </form>
    </div>
</div>
@endsection
