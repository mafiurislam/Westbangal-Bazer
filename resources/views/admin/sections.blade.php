@extends('layouts.admin')

@section('title', 'Website Sections Manager — On/Off, Edit, Delete & Create')
@section('page_title', 'All Website Sections Manager (On / Off, Edit, Delete & Create)')

@section('content')
    {{-- Create New Custom Section --}}
    <div class="adm-card" style="border:2px solid #2563eb; background:linear-gradient(180deg, #eff6ff 0%, #ffffff 100%);">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:10px;">
            <h2 style="margin:0;">➕ Create New Website Section</h2>
            <form method="POST" action="{{ route('admin.sections.restore') }}">
                @csrf
                <button type="submit" class="adm-btn adm-btn-gold adm-btn-sm">↻ Restore Any Deleted Default Sections</button>
            </form>
        </div>

        <form method="POST" action="{{ route('admin.sections.store') }}" style="display:grid; gap:10px;">
            @csrf
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(180px, 1fr)); gap:10px;">
                <div>
                    <label style="font-size:0.78rem; font-weight:700;">Section Title</label>
                    <input type="text" name="name" placeholder="e.g. Today Special Notice" class="adm-input" required>
                </div>
                <div>
                    <label style="font-size:0.78rem; font-weight:700;">Subtitle / Badge (optional)</label>
                    <input type="text" name="subtitle" placeholder="e.g. Official Night Update" class="adm-input">
                </div>
                <div>
                    <label style="font-size:0.78rem; font-weight:700;">Theme Color</label>
                    <select name="theme_color" class="adm-select">
                        <option value="gold">Gold / Yellow</option>
                        <option value="blue">Royal Blue</option>
                        <option value="pink">Magenta / Pink</option>
                        <option value="emerald">Emerald Green</option>
                        <option value="black">Dark Black</option>
                    </select>
                </div>
                <div>
                    <label style="font-size:0.78rem; font-weight:700;">Sort Order</label>
                    <input type="number" name="sort_order" value="20" min="0" max="999" class="adm-input">
                </div>
            </div>

            <div>
                <label style="font-size:0.78rem; font-weight:700;">Section Content / Body Text</label>
                <textarea name="content" rows="3" placeholder="Enter any announcement, rules, links, or numbers for this new website section..." class="adm-textarea"></textarea>
            </div>

            <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px;">
                <label style="font-size:0.84rem; font-weight:800;">
                    <input type="checkbox" name="is_enabled" value="1" checked> Show ON Website Immediately
                </label>
                <button type="submit" class="adm-btn adm-btn-primary">➕ Create Section</button>
            </div>
        </form>
    </div>

    {{-- Section-by-Section On/Off, Edit, Delete Table --}}
    <div class="adm-card" style="border:2px solid #10b981;">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:12px;">
            <h2 style="margin:0;">🎛 All Website Sections ({{ $sections->count() }}) — Instant On / Off, Edit &amp; Delete</h2>
            <a href="{{ route('home') }}" target="_blank" class="adm-btn adm-btn-cyan adm-btn-sm">🌐 View Live Website ↗</a>
        </div>

        <div style="display:grid; gap:12px;">
            @foreach ($sections as $sec)
                <div style="border:2px solid {{ $sec->is_enabled ? '#10b981' : '#cbd5e1' }}; border-radius:12px; padding:14px; background:{{ $sec->is_enabled ? '#f0fdf4' : '#f8fafc' }};">
                    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:10px;">
                        <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
                            <span style="padding:3px 10px; border-radius:999px; font-size:0.74rem; font-weight:900; color:#ffffff; background:{{ $sec->is_enabled ? '#059669' : '#64748b' }};">
                                {{ $sec->is_enabled ? '● ON (SHOWING)' : '○ OFF (HIDDEN)' }}
                            </span>
                            <strong style="font-size:1rem; color:#0f172a;">{{ $sec->name }}</strong>
                            <span style="font-size:0.72rem; background:#e2e8f0; padding:2px 8px; border-radius:6px; font-weight:700; color:#334155;">
                                {{ strtoupper($sec->section_type) }} &bull; Order: {{ $sec->sort_order }}
                            </span>
                        </div>

                        <div style="display:flex; gap:6px; flex-wrap:wrap;">
                            <form method="POST" action="{{ route('admin.sections.toggle', $sec) }}">
                                @csrf
                                <button type="submit" class="adm-btn {{ $sec->is_enabled ? 'adm-btn-gold' : 'adm-btn-emerald' }} adm-btn-sm">
                                    {{ $sec->is_enabled ? 'Turn OFF (Hide)' : 'Turn ON (Show)' }}
                                </button>
                            </form>

                            <form method="POST" action="{{ route('admin.sections.delete', $sec) }}" onsubmit="return confirm('Delete section {{ $sec->name }} from the website?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Delete / Remove</button>
                            </form>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('admin.sections.update', $sec) }}" style="display:grid; gap:8px;">
                        @csrf
                        @method('PUT')
                        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(170px, 1fr)); gap:8px; align-items:end;">
                            <div>
                                <label style="font-size:0.74rem; font-weight:700;">Display Name / Heading</label>
                                <input type="text" name="name" value="{{ $sec->name }}" class="adm-input" style="padding:7px 10px;" required>
                            </div>
                            <div>
                                <label style="font-size:0.74rem; font-weight:700;">Subtitle / Note</label>
                                <input type="text" name="subtitle" value="{{ $sec->subtitle }}" class="adm-input" style="padding:7px 10px;">
                            </div>
                            <div>
                                <label style="font-size:0.74rem; font-weight:700;">Theme</label>
                                <select name="theme_color" class="adm-select" style="padding:7px 10px;">
                                    @foreach (['gold' => 'Gold', 'blue' => 'Blue', 'pink' => 'Pink', 'emerald' => 'Emerald', 'black' => 'Black'] as $tv => $tl)
                                        <option value="{{ $tv }}" {{ $sec->theme_color === $tv ? 'selected' : '' }}>{{ $tl }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label style="font-size:0.74rem; font-weight:700;">Sort Order</label>
                                <input type="number" name="sort_order" value="{{ $sec->sort_order }}" class="adm-input" style="padding:7px 10px;" required>
                            </div>
                            <div style="display:flex; align-items:center; gap:8px;">
                                <label style="font-size:0.8rem; font-weight:800;">
                                    <input type="checkbox" name="is_enabled" value="1" {{ $sec->is_enabled ? 'checked' : '' }}> ON
                                </label>
                                <button type="submit" class="adm-btn adm-btn-primary adm-btn-sm" style="flex:1;">Save Changes</button>
                            </div>
                        </div>

                        @if ($sec->section_type === 'custom' || ! empty($sec->content))
                            <div>
                                <label style="font-size:0.74rem; font-weight:700;">Custom Section Content</label>
                                <textarea name="content" rows="2" class="adm-textarea" style="padding:7px 10px;">{{ $sec->content }}</textarea>
                            </div>
                        @endif
                    </form>
                </div>
            @endforeach
        </div>
    </div>
@endsection
