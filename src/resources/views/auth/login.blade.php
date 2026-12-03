@extends('layouts.app')

@section('title', 'เข้าสู่ระบบ - PocketLog')
@section('body-class', 'bg-light d-flex align-items-center vh-100')

@section('content')
<div class="container" style="max-width: 400px;">
    <div class="card border-0 shadow-sm p-4">
        <h4 class="text-center text-primary fw-bold mb-3">💰 PocketLog</h4>
        <p class="text-center text-muted small mb-4">เข้าสู่ระบบเพื่อจัดการบัญชีของคุณ</p>

        @if($errors->any())
            <div class="alert alert-danger py-2 small">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">อีเมล</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label">รหัสผ่าน</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100 mb-3">เข้าสู่ระบบ</button>
        </form>

        <div class="text-center small">
            ยังไม่มีบัญชี? <a href="{{ route('register') }}" class="text-decoration-none">สมัครสมาชิก</a>
        </div>
    </div>
</div>
@endsection
