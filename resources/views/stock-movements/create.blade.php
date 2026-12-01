@extends('layouts.app')

@section('title', 'Stok Hareketi Ekle')
@section('page-title', 'Stok Hareketi Ekle')
@section('breadcrumb', 'Stok Hareketleri / Yeni')

@section('topbar-actions')
    <a href="{{ route('stock-movements.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Geri</a>
@endsection

@section('content')
<form action="{{ route('stock-movements.store') }}" method="POST">
    @csrf
    <div style="max-width:600px;">
        <div class="card">
            <div class="card-header"><span class="card-title">Hareket Bilgileri</span></div>
            <div class="card-body">
                <div class="form-group">
                    <label class="form-label">Depo *</label>
                    <select name="warehouse_id" class="form-control {{ $errors->has('warehouse_id') ? 'is-invalid' : '' }}" required>
                        <option value="">— Depo Seçin —</option>
                        @foreach($warehouses as $wh)
                            <option value="{{ $wh->id }}" @selected(old('warehouse_id') == $wh->id)>{{ $wh->name }}</option>
                        @endforeach
                    </select>
                    @error('warehouse_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Malzeme *</label>
                    <select name="material_id" class="form-control {{ $errors->has('material_id') ? 'is-invalid' : '' }}" required>
                        <option value="">— Malzeme Seçin —</option>
                        @foreach($materials as $mat)
                            <option value="{{ $mat->id }}" @selected(old('material_id') == $mat->id)>{{ $mat->name }} ({{ $mat->code }})</option>
                        @endforeach
                    </select>
                    @error('material_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">İşlem Türü *</label>
                    <select name="type" class="form-control {{ $errors->has('type') ? 'is-invalid' : '' }}" required>
                        <option value="">— Seçin —</option>
                        <optgroup label="Giriş">
                            <option value="in_purchase" @selected(old('type') === 'in_purchase')>Satın Alma Girişi</option>
                            <option value="in_return"   @selected(old('type') === 'in_return')>İade Girişi</option>
                        </optgroup>
                        <optgroup label="Çıkış">
                            <option value="out_work_order" @selected(old('type') === 'out_work_order')>İş Emri Kullanımı</option>
                            <option value="out_scrap"      @selected(old('type') === 'out_scrap')>Hurda / Fire</option>
                        </optgroup>
                    </select>
                    @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Miktar *</label>
                    <input type="number" name="quantity" class="form-control {{ $errors->has('quantity') ? 'is-invalid' : '' }}" value="{{ old('quantity') }}" step="0.01" min="0.01" required>
                    @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Referans No (Fatura/İrsaliye)</label>
                    <input type="text" name="reference_no" class="form-control" value="{{ old('reference_no') }}" placeholder="INV-2026-001">
                </div>
                <div class="form-group">
                    <label class="form-label">Notlar</label>
                    <textarea name="notes" class="form-control">{{ old('notes') }}</textarea>
                </div>

                <div style="padding:12px;background:var(--gray-50);border-radius:8px;margin-bottom:16px;font-size:13px;color:var(--gray-500);">
                    <i class="fas fa-info-circle"></i>
                    Giriş işlemleri stok miktarını artırır; çıkış işlemleri azaltır. Yetersiz stok durumunda işlem reddedilir.
                </div>

                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Hareketi Kaydet</button>
            </div>
        </div>
    </div>
</form>
@endsection
