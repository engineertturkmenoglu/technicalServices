@extends('layouts.app')

@section('title', 'Düzenle — ' . $material->name)
@section('page-title', 'Malzeme Düzenle')
@section('breadcrumb', 'Malzemeler / ' . $material->name . ' / Düzenle')

@section('topbar-actions')
    <a href="{{ route('materials.show', $material) }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Geri</a>
@endsection

@section('content')
<form action="{{ route('materials.update', $material) }}" method="POST">
    @csrf @method('PUT')
    <div style="max-width:600px;">
        <div class="card">
            <div class="card-header"><span class="card-title">Malzeme Bilgileri</span></div>
            <div class="card-body">
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Malzeme Kodu *</label>
                        <input type="text" name="code" class="form-control {{ $errors->has('code') ? 'is-invalid' : '' }}" value="{{ old('code', $material->code) }}" required>
                        @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Birim *</label>
                        <select name="unit" class="form-control">
                            @foreach(['adet', 'metre', 'kg', 'litre', 'rulo', 'paket', 'kutu'] as $unit)
                            <option value="{{ $unit }}" @selected(old('unit', $material->unit) === $unit)>{{ ucfirst($unit) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Malzeme Adı *</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $material->name) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Kategori</label>
                    <input type="text" name="category" class="form-control" value="{{ old('category', $material->category) }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Açıklama</label>
                    <textarea name="description" class="form-control">{{ old('description', $material->description) }}</textarea>
                </div>
                <div class="form-group">
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $material->is_active) ? 'checked' : '' }}>
                        <span class="form-label" style="margin:0;">Aktif</span>
                    </label>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Kaydet</button>
            </div>
        </div>
    </div>
</form>
@endsection
