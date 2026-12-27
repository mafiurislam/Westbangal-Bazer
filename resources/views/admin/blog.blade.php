@extends('layouts.admin')

@section('title', 'Blog Articles Manager')
@section('page_title', 'Blog Articles & Market Guides')

@section('content')
    <div class="adm-card">
        <h2>+ Publish New Blog Guide</h2>
        <form method="POST" action="{{ route('admin.blog.store') }}" style="display:grid; gap:10px;">
            @csrf
            <div style="display:grid; grid-template-columns:2fr 1fr; gap:10px;">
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
                <button type="submit" class="adm-btn adm-btn-gold">Publish Article</button>
            </div>
        </form>
    </div>

    <div class="adm-card">
        <h2>Published Articles ({{ $posts->count() }})</h2>
        <table class="adm-table">
            <thead>
                <tr><th>Title</th><th>Category</th><th>Published</th><th>Action</th></tr>
            </thead>
            <tbody>
                @foreach ($posts as $post)
                    <tr>
                        <td>
                            <strong>{{ $post->title }}</strong><br>
                            <small style="color:#64748b;">/blog/{{ $post->slug }}</small>
                        </td>
                        <td>{{ $post->category }}</td>
                        <td>{{ optional($post->published_at)->format('d M Y') }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.blog.delete', $post) }}" onsubmit="return confirm('Delete this blog post?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
