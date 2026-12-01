@extends('layouts.app')

@section('title', 'İş Emri Düzenle')
@section('page-title', 'İş Emri Düzenle')
@section('breadcrumb', 'İş Emirleri / ' . $workOrder->order_no . ' / Düzenle')

@section('topbar-actions')
    <a href="{{ route('work-orders.show', $workOrder) }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Geri
    </a>
@endsection

@section('content')
<div class="card" style="max-width:760px;">
    <div class="card-header">
        <span class="card-title">{{ $workOrder->order_no }} — Düzenle</span>
    </div>
    <div class="card-body">
        <form action="{{ route('work-orders.update', $workOrder) }}" method="POST">
            @csrf @method('PUT')

            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label">Mağaza</label>
                    <input type="text" class="form-control" value="{{ $workOrder->location?->name }}" disabled>
                </div>
                <div class="form-group">
                    <label class="form-label">Kategori</label>
                    <select name="category" class="form-control">
                        <option value="">Seçiniz...</option>
                        @foreach(['Elektrik', 'Klima / Soğutma', 'Tesisat', 'Asansör', 'Güvenlik Sistemi', 'Aydınlatma', 'Genel Bakım', 'Diğer'] as $cat)
                            <option value="{{ $cat }}" @selected(old('category', $workOrder->category) === $cat)>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Başlık <span style="color:red">*</span></label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $workOrder->title) }}" required>
                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Açıklama <span style="color:red">*</span></label>
                <textarea name="description" class="form-control" rows="4" required>{{ old('description', $workOrder->description) }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label">Öncelik</label>
                    <select name="priority" class="form-control">
                        <option value="normal"  @selected(old('priority', $workOrder->priority) === 'normal')>Normal</option>
                        <option value="urgent"  @selected(old('priority', $workOrder->priority) === 'urgent')>🔴 Acil</option>
                        <option value="planned" @selected(old('priority', $workOrder->priority) === 'planned')>🔵 Planlı Bakım</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">SLA Süresi (Saat)</label>
                    <input type="number" name="sla_hours" class="form-control" value="{{ old('sla_hours', $workOrder->sla_hours) }}" min="1">
                </div>
            </div>

            <div style="display:flex;gap:10px;margin-top:8px;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Kaydet</button>
                <a href="{{ route('work-orders.show', $workOrder) }}" class="btn btn-secondary">İptal</a>
            </div>
        </form>
    </div>
</div>
@endsection
