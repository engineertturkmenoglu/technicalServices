@extends('layouts.app')

@section('title', 'Düzenle — ' . $location->name)
@section('page-title', 'Mağaza Düzenle')
@section('breadcrumb', 'Mağazalar / ' . $location->name . ' / Düzenle')

@section('topbar-actions')
    <a href="{{ route('locations.show', $location) }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Geri</a>
@endsection

@section('content')
<form action="{{ route('locations.update', $location) }}" method="POST">
    @csrf @method('PUT')
    <div style="max-width:700px;">
        <div class="card">
            <div class="card-header"><span class="card-title">Mağaza Bilgileri</span></div>
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label">Mağaza Adı *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $location->name) }}" required>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Mağaza Kodu</label>
                        <input type="text" name="code" class="form-control {{ $errors->has('code') ? 'is-invalid' : '' }}" value="{{ old('code', $location->code) }}">
                        @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Şehir *</label>
                        <input type="text" name="city" class="form-control" value="{{ old('city', $location->city) }}" required>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">İlçe</label>
                    <input type="text" name="district" class="form-control" value="{{ old('district', $location->district) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Adres *</label>
                    <textarea name="address" class="form-control" required>{{ old('address', $location->address) }}</textarea>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Sorumlu Kişi</label>
                        <input type="text" name="contact_name" class="form-control" value="{{ old('contact_name', $location->contact_name) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Sorumlu Telefon</label>
                        <input type="text" name="contact_phone" class="form-control" value="{{ old('contact_phone', $location->contact_phone) }}">
                    </div>
                </div>
                <div class="form-group">
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $location->is_active) ? 'checked' : '' }}>
                        <span class="form-label" style="margin:0;">Aktif</span>
                    </label>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Kaydet</button>
            </div>
        </div>
    </div>
</form>
@endsection
