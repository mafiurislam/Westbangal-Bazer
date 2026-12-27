@extends('layouts.admin')

@section('title', 'Pages & Contact Messages')
@section('page_title', 'Static Pages Editor & Visitor Messages')

@section('content')
    <div class="adm-card">
        <h2>Editable Info Pages</h2>
        <div style="display:grid; gap:14px;">
            @foreach ($pages as $page)
                <form method="POST" action="{{ route('admin.pages.update', $page) }}" style="border:1px solid #cbd5e1; border-radius:12px; padding:14px;">
                    @csrf
                    @method('PUT')
                    <div style="display:flex; gap:10px; align-items:center; margin-bottom:8px;">
                        <strong style="color:#1e3a8a;">/{{ $page->slug }}</strong>
                        <input type="text" name="title" value="{{ $page->title }}" class="adm-input" style="max-width:340px;">
                    </div>
                    <textarea name="content" rows="4" class="adm-textarea" style="margin-bottom:8px;">{{ $page->content }}</textarea>
                    <button type="submit" class="adm-btn adm-btn-primary adm-btn-sm">Update Page</button>
                </form>
            @endforeach
        </div>
    </div>

    <div class="adm-card">
        <h2>Visitor Contact Messages ({{ $messages->count() }})</h2>
        @if ($messages->isEmpty())
            <p style="color:#64748b;">No messages received yet.</p>
        @else
            <table class="adm-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>From</th>
                        <th>Subject &amp; Message</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($messages as $msg)
                        <tr>
                            <td>{{ $msg->created_at->format('d M Y H:i') }}</td>
                            <td>
                                <strong>{{ $msg->name }}</strong><br>
                                <small>{{ $msg->email }}</small>
                            </td>
                            <td>
                                <strong>{{ $msg->subject }}</strong><br>
                                <span style="color:#475569;">{{ $msg->message }}</span>
                            </td>
                            <td>
                                @if ($msg->is_read)
                                    <span style="color:#059669; font-weight:700;">Read</span>
                                @else
                                    <form method="POST" action="{{ route('admin.messages.read', $msg) }}">
                                        @csrf
                                        <button type="submit" class="adm-btn adm-btn-gold adm-btn-sm">Mark Read</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
