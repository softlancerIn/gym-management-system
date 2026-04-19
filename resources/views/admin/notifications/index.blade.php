@extends('layouts.admin')

@section('header', 'Send Notifications')

@section('content')
<div style="max-width: 800px; margin: 0 auto;">
    <div class="glass-card">
        <h4 style="margin-bottom: 1.5rem; color: var(--primary);">Broadcast Message</h4>
        
        <form action="{{ route('admin.notifications.send') }}" method="POST">
            @csrf

            <div class="input-group">
                <label for="template_select">Select Template (Optional)</label>
                <select id="template_select" style="width: 100%; background: rgba(15, 23, 42, 0.5); border: 1px solid var(--glass-border); border-radius: 12px; padding: 0.8rem 1rem; color: white;">
                    <option value="">-- Choose a template --</option>
                    @foreach($templates as $template)
                        <option value="{{ $template->id }}" data-title="{{ $template->title }}" data-message="{{ $template->message }}">
                            {{ $template->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="input-group">
                <label for="target">Target Audience</label>
                <select id="target" name="target" style="width: 100%; background: rgba(15, 23, 42, 0.5); border: 1px solid var(--glass-border); border-radius: 12px; padding: 0.8rem 1rem; color: white;">
                    <option value="all">All Members</option>
                    <option value="active">Active Members Only</option>
                    <option value="expired">Members with Expired Plans</option>
                    <option value="birthday">Today's Birthdays 🎂</option>
                    <option value="near_expiry">Expiring within 3 Days ⚠️</option>
                </select>
            </div>

            <div class="input-group">
                <label for="title">Notification Title</label>
                <input type="text" id="title" name="title" placeholder="e.g. Gym Holiday Alert" required>
            </div>

            <div class="input-group">
                <label for="message">Message Body</label>
                <textarea id="message" name="message" rows="4" style="width: 100%; background: rgba(15, 23, 42, 0.5); border: 1px solid var(--glass-border); border-radius: 12px; padding: 0.8rem 1rem; color: white; outline: none;" placeholder="Type your message here..." required></textarea>
                <div style="margin-top: 0.5rem; display: flex; gap: 0.5rem; flex-wrap: wrap;">
                    <span style="font-size: 0.7rem; background: rgba(139, 92, 246, 0.1); color: var(--primary); padding: 0.2rem 0.5rem; border-radius: 4px; cursor: help;" title="Replaced with member's full name">{name}</span>
                    <span style="font-size: 0.7rem; background: rgba(139, 92, 246, 0.1); color: var(--primary); padding: 0.2rem 0.5rem; border-radius: 4px; cursor: help;" title="Replaced with active plan name">{plan}</span>
                    <span style="font-size: 0.7rem; background: rgba(139, 92, 246, 0.1); color: var(--primary); padding: 0.2rem 0.5rem; border-radius: 4px; cursor: help;" title="Replaced with expiry date">{expiry}</span>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 2rem;">
                <div style="background: rgba(139, 92, 246, 0.05); border: 1px solid rgba(139, 92, 246, 0.1); padding: 1rem; border-radius: 16px;">
                    <h5 style="font-size: 0.85rem; color: var(--primary); margin-bottom: 0.5rem;"><i class="fa-solid fa-wand-magic-sparkles"></i> Dynamic Personalization</h5>
                    <p style="font-size: 0.75rem; color: var(--text-dim); line-height: 1.4;">Insert tags like <strong>{name}</strong> to personalize messages. Each member will see their own details.</p>
                </div>
                <div style="background: rgba(34, 197, 94, 0.05); border: 1px solid rgba(34, 197, 94, 0.1); padding: 1rem; border-radius: 16px;">
                    <h5 style="font-size: 0.85rem; color: #4ade80; margin-bottom: 0.5rem;"><i class="fa-solid fa-shield-halved"></i> Delivery Insight</h5>
                    <p style="font-size: 0.75rem; color: var(--text-dim); line-height: 1.4;">Notifications are saved to the member's in-app inbox and sent via Push (FCM) to active devices.</p>
                </div>
            </div>

            <div style="margin-top: 2rem; display: flex; justify-content: flex-end;">
                <button type="submit" class="btn-primary" style="padding: 1rem 3rem;">
                    <i class="fa-solid fa-paper-plane"></i> Send Broadcast
                </button>
            </div>
        </form>
    </div>
</div>
    <script>
        document.getElementById('template_select').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const title = selectedOption.getAttribute('data-title');
            const message = selectedOption.getAttribute('data-message');
            
            if (title) document.querySelector('input[name="title"]').value = title;
            if (message) document.querySelector('textarea[name="message"]').value = message;
        });
    </script>
@endsection
