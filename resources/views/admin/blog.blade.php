@extends('layouts.admin')

@section('title', 'Blog Articles Manager')
@section('page_title', 'Blog Articles & Market Guides (CRUD)')

@section('content')
    <div class="adm-card">
        <h2>➕ Publish New Blog Guide</h2>
        <form method="POST" action="{{ route('admin.blog.store') }}" style="display:grid; gap:10px;">
            @csrf
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:10px;">
                <div>
                    <label style="font-size:0.78rem; font-weight:700;">Title</label>
                    <input type="text" name="title" placeholder="Article title" class="adm-input" required>
                </div>
                <div>
                    <label style="font-size:0.78rem; font-weight:700;">Category</label>
                    <input type="text" name="category" value="Chart Guide" class="adm-input" required>
                </div>
            </div>
            <div>
                <label style="font-size:0.78rem; font-weight:700;">Short Excerpt</label>
                <input type="text" name="excerpt" placeholder="Summary shown on blog cards" class="adm-input" required>
            </div>
            <div>
                <label style="font-size:0.78rem; font-weight:700;">Full Content</label>
                <textarea name="content" rows="5" class="adm-textarea" required></textarea>
            </div>
            <div>
                <button type="submit" class="adm-btn adm-btn-gold">🚀 Publish Article</button>
            </div>
        </form>
    </div>

    <div class="adm-card">
        <h2>Published Articles ({{ $posts->count() }})</h2>
        @foreach ($posts as $post)
            <div style="border:1.5px solid #cbd5e1; border-radius:12px; padding:14px; margin-bottom:12px;">
                <form method="POST" action="{{ route('admin.blog.update', $post) }}" style="display:grid; gap:8px;">
                    @csrf
                    @method('PUT')
                    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:8px;">
                        <input type="text" name="title" value="{{ $post->title }}" class="adm-input" required>
                        <input type="text" name="category" value="{{ $post->category }}" class="adm-input" required>
                    </div>
                    <input type="text" name="excerpt" value="{{ $post->excerpt }}" class="adm-input" required>
                    <textarea name="content" rows="3" class="adm-textarea" required>{{ $post->content }}</textarea>
                    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
                        <label style="font-size:0.8rem; font-weight:700;">
                            <input type="checkbox" name="is_published" value="1" {{ $post->is_published ? 'checked' : '' }}> Published (/blog/{{ $post->slug }})
                        </label>
                        <div style="display:flex; gap:8px;">
                            <button type="submit" class="adm-btn adm-btn-emerald adm-btn-sm">Save Changes</button>
                        </div>
                    </div>
                </form>
                <form method="POST" action="{{ route('admin.blog.delete', $post) }}" style="margin-top:6px;" onsubmit="return confirm('Delete this blog post?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Delete Post</button>
                </form>
            </div>
        @endforeach
    </div>
@endsection
