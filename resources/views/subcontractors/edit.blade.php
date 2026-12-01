@extends('layouts.app')

@section('title', 'Taşeron Düzenle — ' . $subcontractor->company_name)
@section('page-title', 'Taşeron Düzenle')
@section('breadcrumb', 'Taşeronlar / ' . $subcontractor->company_name . ' / Düzenle')

@section('topbar-actions')
    <a href="{{ route('subcontractors.show', $subcontractor) }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Geri
    </a>
@endsection

@section('content')
<form action="{{ route('subcontractors.update', $subcontractor) }}" method="POST">
    @csrf @method('PUT')
    <div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;align-items:start;">

        <div style="display:flex;flex-direction:column;gap:16px;">
            <div class="card">
                <div class="card-header"><span class="card-title">Firma Bilgileri</span></div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">Firma Adı *</label>
                        <input type="text" name="company_name" class="form-control {{ $errors->has('company_name') ? 'is-invalid' : '' }}" value="{{ old('company_name', $subcontractor->company_name) }}" required>
                        @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label class="form-label">Vergi Numarası *</label>
                            <input type="text" name="tax_number" class="form-control {{ $errors->has('tax_number') ? 'is-invalid' : '' }}" value="{{ old('tax_number', $subcontractor->tax_number) }}" required>
                            @error('tax_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Vergi Dairesi</label>
                            <input type="text" name="tax_office" class="form-control" value="{{ old('tax_office', $subcontractor->tax_office) }}">
                        </div>
                    </div>
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label class="form-label">Yetkili Kişi *</label>
                            <input type="text" name="contact_name" class="form-control" value="{{ old('contact_name', $subcontractor->contact_name) }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Telefon *</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $subcontractor->phone) }}" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">E-posta</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $subcontractor->email) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Adres</label>
                        <textarea name="address" class="form-control">{{ old('address', $subcontractor->address) }}</textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Notlar</label>
                        <textarea name="notes" class="form-control">{{ old('notes', $subcontractor->notes) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><span class="card-title">Sözleşme</span></div>
                <div class="card-body">
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label class="form-label">Başlangıç Tarihi</label>
                            <input type="date" name="contract_start" class="form-control" value="{{ old('contract_start', $subcontractor->contract_start?->format('Y-m-d')) }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Bitiş Tarihi</label>
                            <input type="date" name="contract_end" class="form-control" value="{{ old('contract_end', $subcontractor->contract_end?->format('Y-m-d')) }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div style="display:flex;flex-direction:column;gap:16px;">
            <div class="card">
                <div class="card-header"><span class="card-title">Durum & Hizmet</span></div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">Durum</label>
                        <select name="status" class="form-control">
                            <option value="active"    @selected(old('status', $subcontractor->status) === 'active')>Aktif</option>
                            <option value="passive"   @selected(old('status', $subcontractor->status) === 'passive')>Pasif</option>
                            <option value="suspended" @selected(old('status', $subcontractor->status) === 'suspended')>Askıya Alındı</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Hizmet Bölgeleri</label>
                        @php $regions = old('service_regions', $subcontractor->service_regions ?? []); @endphp
                        @foreach(['İstanbul', 'Ankara', 'İzmir', 'Bursa', 'Antalya', 'Adana', 'Konya', 'Gaziantep'] as $city)
                        <label style="display:flex;align-items:center;gap:8px;margin-bottom:6px;cursor:pointer;">
                            <input type="checkbox" name="service_regions[]" value="{{ $city }}" {{ in_array($city, $regions) ? 'checked' : '' }}>
                            {{ $city }}
                        </label>
                        @endforeach
                    </div>
                    <div class="form-group">
                        <label class="form-label">Uzmanlık Alanları</label>
                        @php $areas = old('expertise_areas', $subcontractor->expertise_areas ?? []); @endphp
                        @foreach(['Elektrik', 'Klima', 'Soğutma', 'Tesisat', 'Bina', 'Güvenlik', 'Yangın', 'Asansör'] as $area)
                        <label style="display:flex;align-items:center;gap:8px;margin-bottom:6px;cursor:pointer;">
                            <input type="checkbox" name="expertise_areas[]" value="{{ $area }}" {{ in_array($area, $areas) ? 'checked' : '' }}>
                            {{ $area }}
                        </label>
                        @endforeach
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">
                <i class="fas fa-save"></i> Değişiklikleri Kaydet
            </button>
        </div>
    </div>
</form>
@endsection
