@extends('layouts.app')

@section('title', 'Yeni Mağaza')
@section('page-title', 'Yeni Mağaza Ekle')
@section('breadcrumb', 'Mağazalar / Yeni')

@section('topbar-actions')
    <a href="{{ route('locations.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Geri</a>
@endsection

@section('content')
<form action="{{ route('locations.store') }}" method="POST">
    @csrf
    <div style="max-width:700px;">
        <div class="card">
            <div class="card-header"><span class="card-title">Mağaza Bilgileri</span></div>
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label">Mağaza Adı *</label>
                    <input type="text" name="name" class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" value="{{ old('name') }}" placeholder="Market - Kadıköy M1" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Mağaza Kodu</label>
                        <input type="text" name="code" class="form-control {{ $errors->has('code') ? 'is-invalid' : '' }}" value="{{ old('code') }}" placeholder="MKT-KDK-001">
                        @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Şehir *</label>
                        <input type="text" name="city" class="form-control" value="{{ old('city') }}" required>
                    </div>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">İlçe</label>
                        <input type="text" name="district" class="form-control" value="{{ old('district') }}">
                    </div>
                    <div></div>
                </div>
                <div class="form-group">
                    <label class="form-label">Adres *</label>
                    <textarea name="address" class="form-control" required>{{ old('address') }}</textarea>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Enlem (Latitude)</label>
                        <input type="number" name="latitude" class="form-control" value="{{ old('latitude') }}" step="any" placeholder="41.0082">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Boylam (Longitude)</label>
                        <input type="number" name="longitude" class="form-control" value="{{ old('longitude') }}" step="any" placeholder="28.9784">
                    </div>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Sorumlu Kişi</label>
                        <input type="text" name="contact_name" class="form-control" value="{{ old('contact_name') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Sorumlu Telefon</label>
                        <input type="text" name="contact_phone" class="form-control" value="{{ old('contact_phone') }}">
                    </div>
                </div>
                <div style="margin-top:8px;">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Kaydet</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
