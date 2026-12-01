@extends('layouts.app')

@section('title', 'Yeni İş Emri')
@section('page-title', 'Yeni İş Emri')
@section('breadcrumb', 'İş Emirleri / Yeni')

@section('topbar-actions')
    <a href="{{ route('work-orders.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Geri
    </a>
@endsection

@section('content')
<div class="card" style="max-width:760px;">
    <div class="card-header">
        <span class="card-title">İş Emri Oluştur</span>
    </div>
    <div class="card-body">
        <form action="{{ route('work-orders.store') }}" method="POST">
            @csrf

            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label">Mağaza / Lokasyon <span style="color:red">*</span></label>
                    <select name="location_id" class="form-control {{ $errors->has('location_id') ? 'is-invalid' : '' }}" required>
                        <option value="">Seçiniz...</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" @selected(old('location_id') == $loc->id)>
                                {{ $loc->name }} ({{ $loc->city }})
                            </option>
                        @endforeach
                    </select>
                    @error('location_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Kategori</label>
                    <select name="category" class="form-control">
                        <option value="">Seçiniz...</option>
                        @foreach(['Elektrik', 'Klima / Soğutma', 'Tesisat', 'Asansör', 'Güvenlik Sistemi', 'Aydınlatma', 'Genel Bakım', 'Diğer'] as $cat)
                            <option value="{{ $cat }}" @selected(old('category') === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Başlık <span style="color:red">*</span></label>
                <input type="text" name="title" class="form-control {{ $errors->has('title') ? 'is-invalid' : '' }}"
                    value="{{ old('title') }}" placeholder="Kısa ve açıklayıcı başlık" required>
                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Açıklama <span style="color:red">*</span></label>
                <textarea name="description" class="form-control {{ $errors->has('description') ? 'is-invalid' : '' }}"
                    rows="4" placeholder="Arıza / bakım detayları, mağaza sorumlusunun aktardıkları..." required>{{ old('description') }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label">Öncelik <span style="color:red">*</span></label>
                    <select name="priority" class="form-control" required>
                        <option value="normal"  @selected(old('priority', 'normal') === 'normal')>Normal</option>
                        <option value="urgent"  @selected(old('priority') === 'urgent')>🔴 Acil</option>
                        <option value="planned" @selected(old('priority') === 'planned')>🔵 Planlı Bakım</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">SLA Süresi (Saat)</label>
                    <input type="number" name="sla_hours" class="form-control"
                        value="{{ old('sla_hours') }}" min="1" placeholder="Örn: 24">
                    <div style="font-size:11px;color:var(--gray-400);margin-top:4px;">Boş bırakırsanız SLA takibi yapılmaz.</div>
                </div>
            </div>

            <div style="display:flex;gap:10px;margin-top:8px;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> İş Emri Oluştur
                </button>
                <a href="{{ route('work-orders.index') }}" class="btn btn-secondary">İptal</a>
            </div>
        </form>
    </div>
</div>
@endsection
