@extends('layouts.app')

@section('title', 'Yeni Transfer Talebi')
@section('page-title', 'Yeni Transfer Talebi')
@section('breadcrumb', 'Transferler / Yeni')

@section('topbar-actions')
    <a href="{{ route('stock-transfers.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Geri</a>
@endsection

@section('content')
<form action="{{ route('stock-transfers.store') }}" method="POST" id="transferForm">
    @csrf
    <div style="max-width:700px;">
        <div class="card" style="margin-bottom:16px;">
            <div class="card-header"><span class="card-title">Transfer Bilgileri</span></div>
            <div class="card-body">
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Kaynak Depo *</label>
                        <select name="from_warehouse_id" class="form-control {{ $errors->has('from_warehouse_id') ? 'is-invalid' : '' }}" required>
                            <option value="">— Seçin —</option>
                            @foreach($warehouses as $wh)
                                <option value="{{ $wh->id }}" @selected(old('from_warehouse_id') == $wh->id)>{{ $wh->name }}</option>
                            @endforeach
                        </select>
                        @error('from_warehouse_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Hedef Depo *</label>
                        <select name="to_warehouse_id" class="form-control {{ $errors->has('to_warehouse_id') ? 'is-invalid' : '' }}" required>
                            <option value="">— Seçin —</option>
                            @foreach($warehouses as $wh)
                                <option value="{{ $wh->id }}" @selected(old('to_warehouse_id') == $wh->id)>{{ $wh->name }}</option>
                            @endforeach
                        </select>
                        @error('to_warehouse_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label">Transfer Tarihi</label>
                        <input type="date" name="transfer_date" class="form-control" value="{{ old('transfer_date', today()->format('Y-m-d')) }}">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Notlar</label>
                    <textarea name="notes" class="form-control">{{ old('notes') }}</textarea>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <span class="card-title">Transfer Edilecek Malzemeler</span>
                <button type="button" class="btn btn-secondary btn-sm" onclick="addItem()">
                    <i class="fas fa-plus"></i> Satır Ekle
                </button>
            </div>
            <div class="card-body" id="itemsContainer">
                @if(old('items'))
                    @foreach(old('items') as $i => $item)
                    <div class="transfer-item" style="display:grid;grid-template-columns:1fr 120px 32px;gap:8px;margin-bottom:8px;">
                        <select name="items[{{ $i }}][material_id]" class="form-control" required>
                            <option value="">— Malzeme Seçin —</option>
                            @foreach($materials as $mat)
                                <option value="{{ $mat->id }}" @selected($item['material_id'] == $mat->id)>{{ $mat->name }}</option>
                            @endforeach
                        </select>
                        <input type="number" name="items[{{ $i }}][quantity]" class="form-control" value="{{ $item['quantity'] }}" placeholder="Miktar" step="0.01" min="0.01" required>
                        <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.transfer-item').remove()" style="padding:8px;"><i class="fas fa-trash"></i></button>
                    </div>
                    @endforeach
                @else
                <div class="transfer-item" style="display:grid;grid-template-columns:1fr 120px 32px;gap:8px;margin-bottom:8px;">
                    <select name="items[0][material_id]" class="form-control" required>
                        <option value="">— Malzeme Seçin —</option>
                        @foreach($materials as $mat)
                            <option value="{{ $mat->id }}">{{ $mat->name }} ({{ $mat->code }})</option>
                        @endforeach
                    </select>
                    <input type="number" name="items[0][quantity]" class="form-control" placeholder="Miktar" step="0.01" min="0.01" required>
                    <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.transfer-item').remove()" style="padding:8px;"><i class="fas fa-trash"></i></button>
                </div>
                @endif
            </div>
            <div style="padding:16px;border-top:1px solid var(--gray-100);">
                <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Transfer Talebi Oluştur</button>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    let itemCount = {{ old('items') ? count(old('items')) : 1 }};
    const materialOptions = `@foreach($materials as $mat)<option value="{{ $mat->id }}">{{ $mat->name }} ({{ $mat->code }})</option>@endforeach`;

    function addItem() {
        const container = document.getElementById('itemsContainer');
        const div = document.createElement('div');
        div.className = 'transfer-item';
        div.style.cssText = 'display:grid;grid-template-columns:1fr 120px 32px;gap:8px;margin-bottom:8px;';
        div.innerHTML = `
            <select name="items[${itemCount}][material_id]" class="form-control" required>
                <option value="">— Malzeme Seçin —</option>
                ${materialOptions}
            </select>
            <input type="number" name="items[${itemCount}][quantity]" class="form-control" placeholder="Miktar" step="0.01" min="0.01" required>
            <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('.transfer-item').remove()" style="padding:8px;"><i class="fas fa-trash"></i></button>
        `;
        container.appendChild(div);
        itemCount++;
    }
</script>
@endpush
