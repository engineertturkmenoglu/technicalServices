@extends('layouts.app')

@section('title', 'İş Emri Kapat — ' . $workOrder->order_no)
@section('page-title', 'İş Emri Kapat')
@section('breadcrumb', 'İş Emirleri / ' . $workOrder->order_no . ' / Kapat')

@section('topbar-actions')
    <a href="{{ route('work-orders.show', $workOrder) }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Geri
    </a>
@endsection

@section('content')
<div class="card" style="max-width:640px;">
    <div class="card-header">
        <span class="card-title">{{ $workOrder->order_no }} — Kapatma Formu</span>
        <span class="badge badge-blue">{{ $workOrder->location?->name }}</span>
    </div>
    <div class="card-body">
        <div style="background:var(--gray-50);border-radius:8px;padding:14px;margin-bottom:20px;font-size:13px;">
            <strong>{{ $workOrder->title }}</strong><br>
            <span style="color:var(--gray-500);">{{ $workOrder->description }}</span>
        </div>

        <form action="{{ route('work-orders.close', $workOrder) }}" method="POST">
            @csrf

            <div class="form-group">
                <label class="form-label">Kapanış Notu <span style="color:red">*</span></label>
                <textarea name="closure_notes" class="form-control {{ $errors->has('closure_notes') ? 'is-invalid' : '' }}"
                    rows="5" placeholder="Yapılan işlemler, kullanılan malzemeler, müşteri geri bildirimi..." required>{{ old('closure_notes') }}</textarea>
                @error('closure_notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Mağaza Yetkilisi (Onaylayan) <span style="color:red">*</span></label>
                <input type="text" name="customer_approved_by" class="form-control {{ $errors->has('customer_approved_by') ? 'is-invalid' : '' }}"
                    value="{{ old('customer_approved_by') }}" placeholder="Onay veren kişinin adı" required>
                @error('customer_approved_by') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div style="display:flex;gap:10px;margin-top:8px;">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-check"></i> İş Emrini Kapat
                </button>
                <a href="{{ route('work-orders.show', $workOrder) }}" class="btn btn-secondary">İptal</a>
            </div>
        </form>
    </div>
</div>
@endsection
