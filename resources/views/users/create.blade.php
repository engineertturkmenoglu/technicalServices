@extends('layouts.app')

@section('title', 'Yeni Kullanıcı')
@section('page-title', 'Yeni Kullanıcı Oluştur')
@section('breadcrumb', 'Kullanıcılar / Yeni')

@section('topbar-actions')
    <a href="{{ route('users.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Geri</a>
@endsection

@section('content')
<form action="{{ route('users.store') }}" method="POST">
    @csrf
    <div style="max-width:500px;">
        <div class="card">
            <div class="card-header"><span class="card-title">Kullanıcı Bilgileri</span></div>
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label">Ad Soyad *</label>
                    <input type="text" name="name" class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" value="{{ old('name') }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">E-posta *</label>
                    <input type="email" name="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}" value="{{ old('email') }}" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Telefon</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Rol *</label>
                    <select name="role_id" class="form-control {{ $errors->has('role_id') ? 'is-invalid' : '' }}" required>
                        <option value="">— Rol Seçin —</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" @selected(old('role_id') == $role->id)>{{ $role->display_name }}</option>
                        @endforeach
                    </select>
                    @error('role_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Şifre *</label>
                    <input type="password" name="password" class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}" required>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Şifre Tekrar *</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Kullanıcı Oluştur</button>
            </div>
        </div>
    </div>
</form>
@endsection
