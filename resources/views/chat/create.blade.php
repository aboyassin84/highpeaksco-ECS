@extends('layouts.app')
@section('title', 'غرفة محادثة جديدة')

@section('content')
<div class="chat-create">
    <div class="chat-create__hero">
        <a class="chat-create__back" href="{{ route('chat.rooms.index') }}"><i class="fas fa-arrow-right"></i></a>
        <span class="chat-create__seal"><i class="fas fa-comments"></i></span>
        <h1>غرفة جديدة</h1>
        <p>اختر المشاركين والمدة — تُغلق وحدها وتُحفظ في الأرشيف</p>
    </div>

    <form class="chat-create__form" method="POST" action="{{ route('chat.rooms.store') }}">
        @csrf
        <label class="chat-field">
            <span>اسم الغرفة</span>
            <input name="title" required maxlength="80" placeholder="مثال: تنسيق اجتماع الغد" autocomplete="off">
        </label>
        <label class="chat-field">
            <span>الموضوع <em>اختياري</em></span>
            <input name="topic" maxlength="160" placeholder="عن ماذا تتحدث هذه الغرفة؟">
        </label>

        <div class="chat-field">
            <span>مدة الغرفة</span>
            <div class="dur-grid">
                @foreach([15 => ['ربع ساعة', '15 د'], 30 => ['نصف ساعة', '30 د'], 60 => ['ساعة', '60 د'], 120 => ['ساعتان', '120 د']] as $mins => $meta)
                    <label class="dur-tile">
                        <input type="radio" name="duration" value="{{ $mins }}" {{ $mins === 30 ? 'checked' : '' }}>
                        <strong>{{ $meta[1] }}</strong>
                        <small>{{ $meta[0] }}</small>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="chat-field">
            <span>المدعوون</span>
            <select name="members[]" id="members" multiple required>
                @foreach($users as $user)
                    <option value="{{ $user->id }}">
                        {{ $user->profile?->official_name ?? $user->name }}
                        @if($user->profile?->department) — {{ $user->profile->department }} @endif
                    </option>
                @endforeach
            </select>
            <small class="chat-hint">سيصلهم تنبيه للانضمام فوراً.</small>
        </div>

        <button class="chat-create__go" type="submit">بدء المحادثة</button>
    </form>
</div>
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
<style>
    .chat-create {
        max-width: 640px;
        margin: 0 auto;
        padding: 8px 12px 28px;
    }
    .chat-create__hero {
        text-align: center;
        background: linear-gradient(160deg, #1b2129, #12161b);
        color: #eef0f3;
        border-radius: 24px;
        padding: 22px 16px 18px;
        border: 1px solid rgba(212,168,86,.28);
        position: relative;
        margin-bottom: 16px;
    }
    .chat-create__back {
        position: absolute;
        top: 12px; right: 12px;
        width: 40px; height: 40px;
        display: grid; place-items: center;
        color: #f0d39a; text-decoration: none;
        background: rgba(255,255,255,.06);
        border-radius: 12px;
    }
    .chat-create__seal {
        width: 56px; height: 56px; margin: 0 auto 10px; border-radius: 50%;
        display: grid; place-items: center;
        background: radial-gradient(circle at 35% 30%, #f0d39a, #b88a33);
        color: #12161b; font-size: 22px;
    }
    .chat-create__hero h1 { margin: 0; font-size: 1.35rem; }
    .chat-create__hero p { margin: 6px 0 0; color: #8f99a6; font-size: .88rem; }
    .chat-create__form {
        background: #fff;
        border-radius: 22px;
        padding: 18px 14px 16px;
        border: 1px solid rgba(18,22,27,.08);
        box-shadow: 0 12px 28px -18px rgba(18,22,27,.35);
    }
    .chat-field { display: block; margin-bottom: 16px; }
    .chat-field > span {
        display: flex; justify-content: space-between;
        font-weight: 800; font-size: .88rem; margin-bottom: 8px; color: #12161b;
    }
    .chat-field em { font-style: normal; color: #8f99a6; font-weight: 600; font-size: .78rem; }
    .chat-field input[type="text"],
    .chat-field input:not([type="radio"]) {
        width: 100%;
        min-height: 50px;
        border-radius: 14px;
        border: 1px solid #e2e8f0;
        padding: 12px 14px;
        font: inherit;
        font-size: 16px;
        background: #f8fafc;
    }
    .chat-field input:focus {
        outline: none;
        border-color: #d4a856;
        box-shadow: 0 0 0 3px rgba(212,168,86,.2);
        background: #fff;
    }
    .dur-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
    }
    .dur-tile {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 72px;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        cursor: pointer;
        gap: 2px;
    }
    .dur-tile input { position: absolute; opacity: 0; pointer-events: none; }
    .dur-tile strong { font-size: 1.05rem; color: #12161b; }
    .dur-tile small { color: #6f7a88; font-size: 12px; }
    .dur-tile:has(input:checked) {
        border-color: #d4a856;
        background: linear-gradient(180deg, #fff8e8, #f7ecd2);
        box-shadow: 0 0 0 3px rgba(212,168,86,.18);
    }
    .chat-hint { display: block; margin-top: 8px; color: #6f7a88; font-size: 12px; }
    .chat-create__go {
        width: 100%;
        min-height: 54px;
        border: 0;
        border-radius: 16px;
        font: inherit;
        font-weight: 800;
        font-size: 1.05rem;
        color: #1a1407;
        background: linear-gradient(180deg, #f0d39a, #d4a856 50%, #b88a33);
        box-shadow: 0 12px 24px -12px rgba(184,138,51,.7);
    }
    .ts-wrapper .ts-control {
        min-height: 50px;
        border-radius: 14px;
        border-color: #e2e8f0;
        font-size: 16px;
        padding: 8px 10px;
        background: #f8fafc;
    }
    @media (min-width: 768px) {
        .dur-grid { grid-template-columns: repeat(4, 1fr); }
        .chat-create { padding: 16px 12px 32px; }
    }
</style>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        new TomSelect('#members', { plugins: ['remove_button'], persist: false, create: false, placeholder: 'اختر المشاركين...' });
    });
</script>
@endsection
