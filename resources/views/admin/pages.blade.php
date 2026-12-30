@extends('layouts.admin')

@section('title', 'Pages & Contact Messages')
@section('page_title', 'Static Pages CRUD & Visitor Messages')

@section('content')
    <div class="adm-card" style="border:2px solid #06b6d4;">
        <h2>➕ Create New Static Info Page</h2>
        <form method="POST" action="{{ route('admin.pages.store') }}" style="display:grid; gap:10px;">
            @csrf
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:10px;">
                <div>
                    <label style="font-size:0.78rem; font-weight:700;">Page Title</label>
                    <input type="text" name="title" placeholder="e.g. Market Timing Rules" class="adm-input" required>
                </div>
                <div>
                    <label style="font-size:0.78rem; font-weight:700;">URL Slug (optional)</label>
                    <input type="text" name="slug" placeholder="market-timing-rules" class="adm-input">
                </div>
            </div>
            <div>
                <label style="font-size:0.78rem; font-weight:700;">Page Content</label>
                <textarea name="content" rows="4" class="adm-textarea" required></textarea>
            </div>
            <div>
                <button type="submit" class="adm-btn adm-btn-cyan">+ Create Page</button>
            </div>
        </form>
    </div>

    <div class="adm-card">
        <h2>Editable Info Pages ({{ $pages->count() }})</h2>
        <div style="display:grid; gap:14px;">
            @foreach ($pages as $page)
                <div style="border:1.5px solid #cbd5e1; border-radius:12px; padding:14px;">
                    <form method="POST" action="{{ route('admin.pages.update', $page) }}">
                        @csrf
                        @method('PUT')
                        <div style="display:flex; flex-wrap:wrap; gap:10px; align-items:center; margin-bottom:8px;">
                            <a href="{{ route('page.show', $page->slug) }}" target="_blank" style="color:#1e3a8a; font-weight:800;">/{{ $page->slug }} ↗</a>
                            <input type="text" name="title" value="{{ $page->title }}" class="adm-input" style="max-width:340px;">
                        </div>
                        <textarea name="content" rows="4" class="adm-textarea" style="margin-bottom:8px;">{{ $page->content }}</textarea>
                        <button type="submit" class="adm-btn adm-btn-emerald adm-btn-sm">Update Page</button>
                    </form>
                    <form method="POST" action="{{ route('admin.pages.delete', $page) }}" style="margin-top:6px;" onsubmit="return confirm('Delete page /{{ $page->slug }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Delete Page</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>

    <div class="adm-card">
        <h2>Visitor Contact Messages ({{ $messages->count() }})</h2>
        @if ($messages->isEmpty())
            <p style="color:#64748b;">No messages received yet.</p>
        @else
            <div style="overflow-x:auto;">
                <table class="adm-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>From</th>
                            <th>Subject &amp; Message</th>
                            <th>Actions</th>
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
                                <td style="white-space:nowrap;">
                                    @if ($msg->is_read)
                                        <span style="color:#059669; font-weight:800; margin-right:6px;">Read</span>
                                    @else
                                        <form method="POST" action="{{ route('admin.messages.read', $msg) }}" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="adm-btn adm-btn-gold adm-btn-sm">Mark Read</button>
                                        </form>
                                    @endif
                                    <form method="POST" action="{{ route('admin.messages.delete', $msg) }}" style="display:inline;" onsubmit="return confirm('Delete this message?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Del</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
