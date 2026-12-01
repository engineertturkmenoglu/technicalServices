@extends('layouts.app')

@section('title', 'Yeni Depo')
@section('page-title', 'Yeni Depo Ekle')
@section('breadcrumb', 'Depolar / Yeni')

@section('topbar-actions')
    <a href="{{ route('warehouses.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Geri</a>
@endsection

@section('content')
<form action="{{ route('warehouses.store') }}" method="POST">
    @csrf
    <div style="max-width:600px;">
        <div class="card">
            <div class="card-header"><span class="card-title">Depo Bilgileri</span></div>
            <div class="card-body">
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Depo Adı *</label>
                        <input type="text" name="name" class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" value="{{ old('name') }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Depo Kodu *</label>
                        <input type="text" name="code" class="form-control {{ $errors->has('code') ? 'is-invalid' : '' }}" value="{{ old('code') }}" placeholder="WH-001" required>
                        @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Tür</label>
                        <select name="type" class="form-control">
                            <option value="central"  @selected(old('type') === 'central')>Merkez Depo</option>
                            <option value="regional" @selected(old('type', 'regional') === 'regional')>Bölgesel Depo</option>
                            <option value="field"    @selected(old('type') === 'field')>Saha Deposu</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Şehir</label>
                        <input type="text" name="city" class="form-control" value="{{ old('city') }}">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Adres</label>
                    <textarea name="address" class="form-control">{{ old('address') }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Depo Sorumlusu</label>
                    <select name="manager_id" class="form-control">
                        <option value="">— Seçin —</option>
                        @foreach($managers as $m)
                            <option value="{{ $m->id }}" @selected(old('manager_id') == $m->id)>{{ $m->name }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Depo Oluştur</button>
            </div>
        </div>
    </div>
</form>
@endsection
