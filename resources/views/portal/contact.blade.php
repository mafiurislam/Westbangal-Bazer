@extends('layouts.portal')

@section('title', 'Contact Us | ' . ($settings['site_name'] ?? 'West Bengal Bazar'))
@section('hero_title', 'CONTACT WEST BENGAL BAZAR')

@section('content')
    <div class="wb-pink-heading">📞 CONTACT US</div>

    @if (session('success'))
        <div style="background:#d1fae5; border:2px solid #059669; color:#065f46; padding:12px 16px; border-radius:10px; font-weight:700; margin-bottom:14px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="wb-dir-card" style="max-width:720px; margin:16px auto;">
        <p style="margin-top:0; font-weight:600; color:#475569;">
            Email: <strong>{{ $settings['contact_email'] ?? '' }}</strong> &bull;
            Phone: <strong>{{ $settings['contact_phone'] ?? '' }}</strong>
        </p>

        <form method="POST" action="{{ route('contact.submit') }}" style="display:grid; gap:12px;">
            @csrf
            <div>
                <label style="display:block; font-weight:700; margin-bottom:4px;">Your Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required style="width:100%; padding:10px; border:1.5px solid #cbd5e1; border-radius:8px;">
            </div>
            <div>
                <label style="display:block; font-weight:700; margin-bottom:4px;">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required style="width:100%; padding:10px; border:1.5px solid #cbd5e1; border-radius:8px;">
            </div>
            <div>
                <label style="display:block; font-weight:700; margin-bottom:4px;">Subject</label>
                <input type="text" name="subject" value="{{ old('subject') }}" required style="width:100%; padding:10px; border:1.5px solid #cbd5e1; border-radius:8px;">
            </div>
            <div>
                <label style="display:block; font-weight:700; margin-bottom:4px;">Message</label>
                <textarea name="message" rows="4" required style="width:100%; padding:10px; border:1.5px solid #cbd5e1; border-radius:8px;">{{ old('message') }}</textarea>
            </div>
            <button type="submit" class="wb-btn wb-btn-gold">Send Message</button>
        </form>
    </div>
@endsection
