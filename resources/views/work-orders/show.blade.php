@extends('layouts.app')

@section('title', $workOrder->order_no . ' — İş Emri')
@section('page-title', $workOrder->order_no)
@section('breadcrumb', 'İş Emirleri / ' . $workOrder->order_no)

@section('topbar-actions')
    <div class="page-actions">
        @if(!in_array($workOrder->status, ['completed', 'cancelled']))
            <a href="{{ route('work-orders.show-close', $workOrder) }}" class="btn btn-success">
                <i class="fas fa-check"></i> Kapat
            </a>
        @endif
        <a href="{{ route('work-orders.edit', $workOrder) }}" class="btn btn-secondary">
            <i class="fas fa-edit"></i> Düzenle
        </a>
        <a href="{{ route('work-orders.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Geri
        </a>
    </div>
@endsection

@section('content')
<div style="display:grid;grid-template-columns:1fr 360px;gap:20px;align-items:start;">

    {{-- Sol Kolon --}}
    <div style="display:flex;flex-direction:column;gap:16px;">

        {{-- Genel Bilgiler --}}
        <div class="card">
            <div class="card-header">
                <span class="card-title">İş Emri Detayları</span>
                @php
                    $sc = match($workOrder->status) {
                        'pending'   => 'badge-yellow',
                        'assigned'  => 'badge-blue',
                        'en_route'  => 'badge-purple',
                        'started'   => 'badge-orange',
                        'completed' => 'badge-green',
                        default     => 'badge-gray',
                    };
                @endphp
                <span class="badge {{ $sc }}" style="font-size:13px;padding:5px 14px;">{{ $workOrder->status_label }}</span>
            </div>
            <div class="card-body">
                <dl style="display:grid;grid-template-columns:1fr 1fr;gap:12px 24px;">
                    <div>
                        <dt style="font-size:11px;color:var(--gray-400);font-weight:600;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:4px;">Mağaza</dt>
                        <dd style="font-weight:500;">{{ $workOrder->location?->name }}</dd>
                        <dd style="font-size:12px;color:var(--gray-400);">{{ $workOrder->location?->address }}</dd>
                    </div>
                    <div>
                        <dt style="font-size:11px;color:var(--gray-400);font-weight:600;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:4px;">Kategori</dt>
                        <dd>{{ $workOrder->category ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt style="font-size:11px;color:var(--gray-400);font-weight:600;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:4px;">Öncelik</dt>
                        <dd>
                            @if($workOrder->priority === 'urgent')
                                <span class="badge badge-red">Acil</span>
                            @elseif($workOrder->priority === 'planned')
                                <span class="badge badge-blue">Planlı Bakım</span>
                            @else
                                <span class="badge badge-gray">Normal</span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt style="font-size:11px;color:var(--gray-400);font-weight:600;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:4px;">SLA</dt>
                        <dd>
                            @if($workOrder->sla_due_at)
                                @if($workOrder->sla_breached)
                                    <span class="badge badge-red"><i class="fas fa-exclamation-triangle"></i> SLA Aşıldı</span>
                                @else
                                    {{ $workOrder->sla_due_at->format('d.m.Y H:i') }}
                                @endif
                            @else
                                <span style="color:var(--gray-400);">Tanımsız</span>
                            @endif
                        </dd>
                    </div>
                    <div style="grid-column:1/-1;">
                        <dt style="font-size:11px;color:var(--gray-400);font-weight:600;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:4px;">Açıklama</dt>
                        <dd style="white-space:pre-line;">{{ $workOrder->description }}</dd>
                    </div>
                    @if($workOrder->closure_notes)
                    <div style="grid-column:1/-1;">
                        <dt style="font-size:11px;color:var(--gray-400);font-weight:600;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:4px;">Kapanış Notu</dt>
                        <dd style="white-space:pre-line;">{{ $workOrder->closure_notes }}</dd>
                        <dd style="font-size:12px;color:var(--gray-400);margin-top:4px;">
                            Onaylayan: {{ $workOrder->customer_approved_by }} — {{ $workOrder->customer_approved_at?->format('d.m.Y H:i') }}
                        </dd>
                    </div>
                    @endif
                </dl>
            </div>
        </div>

        {{-- Taşeron / Atama --}}
        <div class="card">
            <div class="card-header">
                <span class="card-title">Atama</span>
                @if(!in_array($workOrder->status, ['completed', 'cancelled']))
                <button onclick="document.getElementById('assign-modal').style.display='flex'" class="btn btn-secondary btn-sm">
                    <i class="fas fa-user-plus"></i> Taşeron Ata
                </button>
                @endif
            </div>
            <div class="card-body">
                @if($workOrder->subcontractor)
                    <div style="display:flex;gap:12px;align-items:start;">
                        <div style="width:40px;height:40px;border-radius:10px;background:var(--gray-100);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="fas fa-hard-hat" style="color:var(--gray-500);"></i>
                        </div>
                        <div>
                            <div style="font-weight:600;">{{ $workOrder->subcontractor->company_name }}</div>
                            <div style="font-size:12px;color:var(--gray-400);margin-top:2px;">
                                @if($workOrder->technician)
                                    <i class="fas fa-user"></i> {{ $workOrder->technician->name }}
                                    &nbsp;|&nbsp;
                                    <i class="fas fa-phone"></i> {{ $workOrder->technician->phone }}
                                @endif
                            </div>
                            @if($workOrder->assigned_at)
                            <div style="font-size:11px;color:var(--gray-400);margin-top:4px;">
                                Atandı: {{ $workOrder->assigned_at->format('d.m.Y H:i') }}
                            </div>
                            @endif
                        </div>
                    </div>
                @else
                    <div style="color:var(--gray-400);font-size:13px;text-align:center;padding:12px 0;">
                        <i class="fas fa-user-slash" style="margin-right:6px;"></i> Henüz taşeron atanmadı.
                    </div>
                @endif
            </div>
        </div>

        {{-- Ekler --}}
        @if($workOrder->attachments->count())
        <div class="card">
            <div class="card-header"><span class="card-title">Ekler</span></div>
            <div class="card-body" style="display:flex;flex-wrap:wrap;gap:10px;">
                @foreach($workOrder->attachments as $att)
                    @if($att->file_type === 'image')
                        <a href="{{ asset('storage/' . $att->file_path) }}" target="_blank">
                            <img src="{{ asset('storage/' . $att->file_path) }}" alt="{{ $att->file_name }}"
                                style="width:80px;height:80px;object-fit:cover;border-radius:8px;border:1px solid var(--gray-200);">
                        </a>
                    @else
                        <a href="{{ asset('storage/' . $att->file_path) }}" target="_blank" class="btn btn-secondary btn-sm">
                            <i class="fas fa-file"></i> {{ $att->file_name }}
                        </a>
                    @endif
                @endforeach
            </div>
        </div>
        @endif
    </div>

    {{-- Sağ Kolon: Durum Geçmişi + Hızlı Aksiyonlar --}}
    <div style="display:flex;flex-direction:column;gap:16px;">

        {{-- Hızlı Durum Güncelle --}}
        @if(!in_array($workOrder->status, ['completed', 'cancelled']))
        <div class="card">
            <div class="card-header"><span class="card-title">Durum Güncelle</span></div>
            <div class="card-body">
                <form action="{{ route('work-orders.update-status', $workOrder) }}" method="POST">
                    @csrf @method('PATCH')
                    <div class="form-group">
                        <label class="form-label">Yeni Durum</label>
                        <select name="status" class="form-control" required>
                            @foreach(['pending' => 'Bekliyor', 'assigned' => 'Atandı', 'en_route' => 'Yolda', 'started' => 'Başlandı', 'cancelled' => 'İptal'] as $val => $label)
                                <option value="{{ $val }}" @selected($workOrder->status === $val)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Not (opsiyonel)</label>
                        <textarea name="note" class="form-control" rows="2"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%;">
                        <i class="fas fa-sync"></i> Güncelle
                    </button>
                </form>
            </div>
        </div>
        @endif

        {{-- Durum Zaman Çizelgesi --}}
        <div class="card">
            <div class="card-header"><span class="card-title">Durum Geçmişi</span></div>
            <div class="card-body">
                <ul class="timeline">
                    @forelse($workOrder->statusLogs->sortBy('created_at') as $log)
                    <li class="timeline-item">
                        <div class="timeline-dot done"><i class="fas fa-check" style="font-size:10px;"></i></div>
                        <div class="timeline-content">
                            <div style="font-weight:600;font-size:13px;">
                                @if($log->from_status) <span style="color:var(--gray-400);">{{ ucfirst($log->from_status) }} →</span> @endif
                                {{ ucfirst($log->to_status) }}
                            </div>
                            @if($log->note)
                                <div style="font-size:12px;color:var(--gray-600);margin-top:2px;">{{ $log->note }}</div>
                            @endif
                            <div class="ts">{{ $log->user?->name }} · {{ $log->created_at->format('d.m.Y H:i') }}</div>
                        </div>
                    </li>
                    @empty
                    <li style="color:var(--gray-400);font-size:13px;">Kayıt yok.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>

{{-- Taşeron Atama Modal --}}
<div id="assign-modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:200;align-items:center;justify-content:center;">
    <div style="background:white;border-radius:16px;padding:28px;width:460px;max-width:90vw;">
        <h3 style="font-size:15px;font-weight:600;margin-bottom:20px;">Taşeron / Teknisyen Ata</h3>
        <form action="{{ route('work-orders.update-status', $workOrder) }}" method="POST">
            @csrf @method('PATCH')
            <input type="hidden" name="status" value="assigned">
            <div class="form-group">
                <label class="form-label">Taşeron</label>
                <select name="assigned_subcontractor_id" class="form-control" id="subcontractor-select">
                    <option value="">Seçiniz...</option>
                    @foreach($subcontractors as $sc)
                        <option value="{{ $sc->id }}" @selected($workOrder->assigned_subcontractor_id == $sc->id)>
                            {{ $sc->company_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Not</label>
                <textarea name="note" class="form-control" rows="2" placeholder="Atama notu..."></textarea>
            </div>
            <div style="display:flex;gap:8px;">
                <button type="submit" class="btn btn-primary">Ata</button>
                <button type="button" onclick="document.getElementById('assign-modal').style.display='none'" class="btn btn-secondary">İptal</button>
            </div>
        </form>
    </div>
</div>
@endsection
