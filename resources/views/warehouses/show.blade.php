@extends('layouts.app')

@section('title', $warehouse->name)
@section('page-title', $warehouse->name)
@section('breadcrumb', 'Depolar / ' . $warehouse->name)

@section('topbar-actions')
    <div class="page-actions">
        <a href="{{ route('stock-movements.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Stok Hareketi</a>
        <a href="{{ route('warehouses.edit', $warehouse) }}" class="btn btn-secondary"><i class="fas fa-edit"></i> Düzenle</a>
        <a href="{{ route('warehouses.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Geri</a>
    </div>
@endsection

@section('content')
    @if($criticalCount > 0)
    <div class="alert alert-warning">
        <i class="fas fa-exclamation-triangle"></i>
        Bu depoda <strong>{{ $criticalCount }}</strong> malzeme kritik stok seviyesinin altında!
    </div>
    @endif

    <div style="display:grid;grid-template-columns:1fr 280px;gap:20px;align-items:start;">
        <div class="card">
            <div class="card-header">
                <span class="card-title">Stok Durumu</span>
                <span style="font-size:13px;color:var(--gray-400);">{{ $stockLevels->total() }} malzeme</span>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>Malzeme Kodu</th><th>Malzeme Adı</th><th>Birim</th><th>Miktar</th><th>Min Stok</th><th>Durum</th></tr>
                    </thead>
                    <tbody>
                        @forelse($stockLevels as $sl)
                        <tr>
                            <td style="font-size:12px;color:var(--gray-400);font-family:monospace;">{{ $sl->material?->code }}</td>
                            <td><a href="{{ route('materials.show', $sl->material) }}" style="color:var(--primary);text-decoration:none;">{{ $sl->material?->name }}</a></td>
                            <td>{{ $sl->material?->unit }}</td>
                            <td style="font-weight:600;">{{ number_format($sl->quantity, 2) }}</td>
                            <td style="color:var(--gray-400);">{{ number_format($sl->min_quantity, 2) }}</td>
                            <td>
                                @if($sl->quantity <= 0)
                                    <span class="badge badge-red">Stok Yok</span>
                                @elseif($sl->quantity <= $sl->min_quantity)
                                    <span class="badge badge-yellow">Kritik</span>
                                @else
                                    <span class="badge badge-green">Normal</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6"><div class="empty-state"><i class="fas fa-boxes"></i><p>Stok kaydı yok.</p></div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($stockLevels->hasPages())
            <div class="pagination-wrap">
                <span>{{ $stockLevels->total() }} kayıt</span>
                {{ $stockLevels->links('pagination::bootstrap-4') }}
            </div>
            @endif
        </div>

        <div style="display:flex;flex-direction:column;gap:16px;">
            <div class="card">
                <div class="card-header"><span class="card-title">Depo Bilgisi</span></div>
                <div class="card-body">
                    <dl style="display:flex;flex-direction:column;gap:10px;">
                        <div>
                            <dt style="font-size:11px;color:var(--gray-400);font-weight:600;text-transform:uppercase;margin-bottom:2px;">Kod</dt>
                            <dd style="font-family:monospace;">{{ $warehouse->code }}</dd>
                        </div>
                        <div>
                            <dt style="font-size:11px;color:var(--gray-400);font-weight:600;text-transform:uppercase;margin-bottom:2px;">Tür</dt>
                            <dd>{{ match($warehouse->type) { 'central' => 'Merkez Depo', 'regional' => 'Bölgesel Depo', default => 'Saha' } }}</dd>
                        </div>
                        <div>
                            <dt style="font-size:11px;color:var(--gray-400);font-weight:600;text-transform:uppercase;margin-bottom:2px;">Şehir</dt>
                            <dd>{{ $warehouse->city ?? '—' }}</dd>
                        </div>
                        @if($warehouse->manager)
                        <div>
                            <dt style="font-size:11px;color:var(--gray-400);font-weight:600;text-transform:uppercase;margin-bottom:2px;">Sorumlu</dt>
                            <dd>{{ $warehouse->manager->name }}</dd>
                        </div>
                        @endif
                        <div>
                            <dt style="font-size:11px;color:var(--gray-400);font-weight:600;text-transform:uppercase;margin-bottom:2px;">Kritik Stok</dt>
                            <dd>
                                @if($criticalCount > 0)
                                    <span class="badge badge-red">{{ $criticalCount }} ürün</span>
                                @else
                                    <span class="badge badge-green">Normal</span>
                                @endif
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>
            <a href="{{ route('stock-transfers.create') }}" class="btn btn-secondary" style="justify-content:center;">
                <i class="fas fa-truck"></i> Transfer Talebi Oluştur
            </a>
        </div>
    </div>
@endsection
