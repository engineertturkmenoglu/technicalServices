@extends('layouts.app')

@section('title', 'Yeni Taşeron')
@section('page-title', 'Yeni Taşeron')
@section('breadcrumb', 'Taşeronlar / Yeni')

@section('topbar-actions')
    <a href="{{ route('subcontractors.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Geri
    </a>
@endsection

@section('content')
<form action="{{ route('subcontractors.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;align-items:start;">

        <div style="display:flex;flex-direction:column;gap:16px;">
            <div class="card">
                <div class="card-header"><span class="card-title">Firma Bilgileri</span></div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="form-label">Firma Adı *</label>
                        <input type="text" name="company_name" class="form-control {{ $errors->has('company_name') ? 'is-invalid' : '' }}" value="{{ old('company_name') }}" required>
                        @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label class="form-label">Vergi Numarası *</label>
                            <input type="text" name="tax_number" class="form-control {{ $errors->has('tax_number') ? 'is-invalid' : '' }}" value="{{ old('tax_number') }}" required>
                            @error('tax_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Vergi Dairesi</label>
                            <input type="text" name="tax_office" class="form-control" value="{{ old('tax_office') }}">
                        </div>
                    </div>
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label class="form-label">Yetkili Kişi *</label>
                            <input type="text" name="contact_name" class="form-control {{ $errors->has('contact_name') ? 'is-invalid' : '' }}" value="{{ old('contact_name') }}" required>
                            @error('contact_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label class="form-label">Telefon *</label>
                            <input type="text" name="phone" class="form-control {{ $errors->has('phone') ? 'is-invalid' : '' }}" value="{{ old('phone') }}" required>
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">E-posta</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Adres</label>
                        <textarea name="address" class="form-control">{{ old('address') }}</textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Notlar</label>
                        <textarea name="notes" class="form-control">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><span class="card-title">Sözleşme</span></div>
                <div class="card-body">
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label class="form-label">Başlangıç Tarihi</label>
                            <input type="date" name="contract_start" class="form-control" value="{{ old('contract_start') }}">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Bitiş Tarihi</label>
                            <input type="date" name="contract_end" class="form-control" value="{{ old('contract_end') }}">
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
                            <option value="active" @selected(old('status', 'active') === 'active')>Aktif</option>
                            <option value="passive" @selected(old('status') === 'passive')>Pasif</option>
                            <option value="suspended" @selected(old('status') === 'suspended')>Askıya Alındı</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Hizmet Bölgeleri</label>
                        <p style="font-size:12px;color:var(--gray-400);margin-bottom:8px;">Virgülle ayırın (örn: İstanbul, Ankara)</p>
                        @php $regions = old('service_regions', []); @endphp
                        @foreach(['İstanbul', 'Ankara', 'İzmir', 'Bursa', 'Antalya', 'Adana', 'Konya', 'Gaziantep'] as $city)
                        <label style="display:flex;align-items:center;gap:8px;margin-bottom:6px;cursor:pointer;">
                            <input type="checkbox" name="service_regions[]" value="{{ $city }}" {{ in_array($city, $regions) ? 'checked' : '' }}>
                            {{ $city }}
                        </label>
                        @endforeach
                    </div>
                    <div class="form-group">
                        <label class="form-label">Uzmanlık Alanları</label>
                        @php $areas = old('expertise_areas', []); @endphp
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
                <i class="fas fa-save"></i> Taşeronu Kaydet
            </button>
        </div>
    </div>
</form>
@endsection
