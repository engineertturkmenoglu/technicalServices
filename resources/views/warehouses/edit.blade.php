@extends('layouts.app')

@section('title', 'Düzenle — ' . $warehouse->name)
@section('page-title', 'Depo Düzenle')
@section('breadcrumb', 'Depolar / ' . $warehouse->name . ' / Düzenle')

@section('topbar-actions')
    <a href="{{ route('warehouses.show', $warehouse) }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Geri</a>
@endsection

@section('content')
<form action="{{ route('warehouses.update', $warehouse) }}" method="POST">
    @csrf @method('PUT')
    <div style="max-width:600px;">
        <div class="card">
            <div class="card-header"><span class="card-title">Depo Bilgileri</span></div>
            <div class="card-body">
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Depo Adı *</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $warehouse->name) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Depo Kodu *</label>
                        <input type="text" name="code" class="form-control {{ $errors->has('code') ? 'is-invalid' : '' }}" value="{{ old('code', $warehouse->code) }}" required>
                        @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Tür</label>
                        <select name="type" class="form-control">
                            <option value="central"  @selected(old('type', $warehouse->type) === 'central')>Merkez Depo</option>
                            <option value="regional" @selected(old('type', $warehouse->type) === 'regional')>Bölgesel Depo</option>
                            <option value="field"    @selected(old('type', $warehouse->type) === 'field')>Saha Deposu</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Şehir</label>
                        <input type="text" name="city" class="form-control" value="{{ old('city', $warehouse->city) }}">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Adres</label>
                    <textarea name="address" class="form-control">{{ old('address', $warehouse->address) }}</textarea>
                </div>
                <div class="form-group">
                    <label class="form-label">Depo Sorumlusu</label>
                    <select name="manager_id" class="form-control">
                        <option value="">— Seçin —</option>
                        @foreach($managers as $m)
                            <option value="{{ $m->id }}" @selected(old('manager_id', $warehouse->manager_id) == $m->id)>{{ $m->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $warehouse->is_active) ? 'checked' : '' }}>
                        <span class="form-label" style="margin:0;">Aktif</span>
                    </label>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Kaydet</button>
            </div>
        </div>
    </div>
</form>
@endsection
