@extends('layouts.app')

@section('title', 'Depolar')
@section('page-title', 'Depolar')
@section('breadcrumb', 'Depo / Depolar')

@section('topbar-actions')
    <a href="{{ route('warehouses.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Yeni Depo
    </a>
@endsection

@section('content')
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;">
    @forelse($warehouses as $wh)
    <div class="card">
        <div class="card-body">
            <div style="display:flex;align-items:start;justify-content:space-between;margin-bottom:14px;">
                <div>
                    <div style="font-size:15px;font-weight:700;color:var(--gray-800);">{{ $wh->name }}</div>
                    <div style="font-size:12px;color:var(--gray-400);margin-top:2px;">{{ $wh->code }}</div>
                </div>
                <span class="badge {{ $wh->type === 'central' ? 'badge-purple' : ($wh->type === 'regional' ? 'badge-blue' : 'badge-gray') }}">
                    {{ ['central' => 'Merkez', 'regional' => 'Bölgesel', 'field' => 'Saha'][$wh->type] }}
                </span>
            </div>
            <div style="font-size:13px;color:var(--gray-500);margin-bottom:4px;">
                <i class="fas fa-map-marker-alt" style="margin-right:4px;"></i> {{ $wh->city ?? '—' }}
            </div>
            <div style="font-size:13px;color:var(--gray-500);margin-bottom:16px;">
                <i class="fas fa-user" style="margin-right:4px;"></i> {{ $wh->manager?->name ?? 'Sorumlu atanmadı' }}
            </div>
            <div style="background:var(--gray-50);border-radius:8px;padding:12px;margin-bottom:14px;text-align:center;">
                <div style="font-size:24px;font-weight:700;color:var(--gray-800);">{{ $wh->stock_levels_count }}</div>
                <div style="font-size:11px;color:var(--gray-400);">Malzeme Çeşidi</div>
            </div>
            <div style="display:flex;gap:8px;">
                <a href="{{ route('warehouses.show', $wh) }}" class="btn btn-secondary btn-sm" style="flex:1;justify-content:center;">
                    <i class="fas fa-eye"></i> Stok Görüntüle
                </a>
                <a href="{{ route('warehouses.edit', $wh) }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-edit"></i>
                </a>
            </div>
        </div>
    </div>
    @empty
    <div style="grid-column:1/-1;">
        <div class="card">
            <div class="empty-state"><i class="fas fa-warehouse"></i><p>Henüz depo eklenmemiş.</p></div>
        </div>
    </div>
    @endforelse
</div>
@endsection
