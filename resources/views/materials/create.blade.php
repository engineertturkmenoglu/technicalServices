@extends('layouts.app')

@section('title', 'Yeni Malzeme')
@section('page-title', 'Yeni Malzeme Ekle')
@section('breadcrumb', 'Malzemeler / Yeni')

@section('topbar-actions')
    <a href="{{ route('materials.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Geri</a>
@endsection

@section('content')
<form action="{{ route('materials.store') }}" method="POST">
    @csrf
    <div style="max-width:600px;">
        <div class="card">
            <div class="card-header"><span class="card-title">Malzeme Bilgileri</span></div>
            <div class="card-body">
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Malzeme Kodu *</label>
                        <input type="text" name="code" class="form-control {{ $errors->has('code') ? 'is-invalid' : '' }}" value="{{ old('code') }}" placeholder="MAT-001" required>
                        @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Birim *</label>
                        <select name="unit" class="form-control">
                            @foreach(['adet', 'metre', 'kg', 'litre', 'rulo', 'paket', 'kutu'] as $unit)
                            <option value="{{ $unit }}" @selected(old('unit') === $unit)>{{ ucfirst($unit) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Malzeme Adı *</label>
                    <input type="text" name="name" class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" value="{{ old('name') }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Kategori</label>
                    <input type="text" name="category" class="form-control" value="{{ old('category') }}" placeholder="Elektrik, Klima, Tesisat...">
                </div>
                <div class="form-group">
                    <label class="form-label">Açıklama</label>
                    <textarea name="description" class="form-control">{{ old('description') }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Malzeme Ekle</button>
            </div>
        </div>
    </div>
</form>
@endsection
