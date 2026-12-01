@extends('layouts.app')

@section('title', $material->name)
@section('page-title', $material->name)
@section('breadcrumb', 'Malzemeler / ' . $material->name)

@section('topbar-actions')
    <div class="page-actions">
        <a href="{{ route('stock-movements.create') }}" class="btn btn-primary"><i class="fas fa-exchange-alt"></i> Stok Hareketi</a>
        <a href="{{ route('materials.edit', $material) }}" class="btn btn-secondary"><i class="fas fa-edit"></i> Düzenle</a>
        <a href="{{ route('materials.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Geri</a>
    </div>
@endsection

@section('content')
<div style="display:grid;grid-template-columns:1fr 300px;gap:20px;align-items:start;">
    <div style="display:flex;flex-direction:column;gap:16px;">
        <div class="card">
            <div class="card-header"><span class="card-title">Depo Bazlı Stok</span></div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>Depo</th><th>Tür</th><th>Miktar</th><th>Min Stok</th><th>Durum</th></tr>
                    </thead>
                    <tbody>
                        @forelse($stockLevels as $sl)
                        <tr>
                            <td><a href="{{ route('warehouses.show', $sl->warehouse) }}" style="color:var(--primary);text-decoration:none;">{{ $sl->warehouse?->name }}</a></td>
                            <td style="font-size:12px;color:var(--gray-400);">{{ match($sl->warehouse?->type) { 'central' => 'Merkez', 'regional' => 'Bölgesel', default => 'Saha' } }}</td>
                            <td style="font-weight:600;">{{ number_format($sl->quantity, 2) }} {{ $material->unit }}</td>
                            <td>{{ number_format($sl->min_quantity, 2) }}</td>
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
                        <tr><td colspan="5"><div class="empty-state"><i class="fas fa-warehouse"></i><p>Hiçbir depoda stok kaydı yok.</p></div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><span class="card-title">Son Stok Hareketleri</span></div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>Tarih</th><th>Depo</th><th>İşlem</th><th>Miktar</th><th>Sonra</th><th>Kullanıcı</th></tr>
                    </thead>
                    <tbody>
                        @forelse($recentMovements as $mov)
                        <tr>
                            <td style="font-size:12px;">{{ $mov->created_at->format('d.m.Y H:i') }}</td>
                            <td>{{ $mov->warehouse?->name }}</td>
                            <td>
                                @if($mov->isIncoming())
                                    <span class="badge badge-green">{{ $mov->type_label }}</span>
                                @else
                                    <span class="badge badge-red">{{ $mov->type_label }}</span>
                                @endif
                            </td>
                            <td style="font-weight:600;">{{ number_format($mov->quantity, 2) }}</td>
                            <td>{{ number_format($mov->quantity_after, 2) }}</td>
                            <td style="font-size:12px;color:var(--gray-400);">{{ $mov->user?->name }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="6"><div class="empty-state"><i class="fas fa-exchange-alt"></i><p>Hareket yok.</p></div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><span class="card-title">Malzeme Bilgisi</span></div>
        <div class="card-body">
            <dl style="display:flex;flex-direction:column;gap:12px;">
                <div>
                    <dt style="font-size:11px;color:var(--gray-400);font-weight:600;text-transform:uppercase;margin-bottom:2px;">Kod</dt>
                    <dd style="font-family:monospace;font-size:14px;">{{ $material->code }}</dd>
                </div>
                <div>
                    <dt style="font-size:11px;color:var(--gray-400);font-weight:600;text-transform:uppercase;margin-bottom:2px;">Kategori</dt>
                    <dd>{{ $material->category ?? '—' }}</dd>
                </div>
                <div>
                    <dt style="font-size:11px;color:var(--gray-400);font-weight:600;text-transform:uppercase;margin-bottom:2px;">Birim</dt>
                    <dd>{{ $material->unit }}</dd>
                </div>
                @if($material->description)
                <div>
                    <dt style="font-size:11px;color:var(--gray-400);font-weight:600;text-transform:uppercase;margin-bottom:2px;">Açıklama</dt>
                    <dd style="font-size:13px;color:var(--gray-600);">{{ $material->description }}</dd>
                </div>
                @endif
                <div>
                    <dt style="font-size:11px;color:var(--gray-400);font-weight:600;text-transform:uppercase;margin-bottom:2px;">Durum</dt>
                    <dd>
                        @if($material->is_active)
                            <span class="badge badge-green">Aktif</span>
                        @else
                            <span class="badge badge-gray">Pasif</span>
                        @endif
                    </dd>
                </div>
            </dl>
        </div>
    </div>
</div>
@endsection
