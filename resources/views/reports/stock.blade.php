@extends('layouts.app')

@section('title', 'Stok Raporu')
@section('page-title', 'Stok ve Tüketim Raporu')
@section('breadcrumb', 'Raporlar / Stok')

@section('topbar-actions')
    <a href="{{ route('reports.stock.export') . '?' . http_build_query(request()->all()) }}" class="btn btn-secondary">
        <i class="fas fa-download"></i> CSV İndir
    </a>
@endsection

@section('content')
<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">
    <div class="card">
        <div class="card-header"><span class="card-title">En Çok Tüketilen Malzemeler</span></div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Malzeme</th><th>Toplam Tüketim</th></tr>
                </thead>
                <tbody>
                    @forelse($consumptionByMaterial as $item)
                    <tr>
                        <td>
                            <a href="{{ route('materials.show', $item->material) }}" style="color:var(--primary);text-decoration:none;">{{ $item->material?->name }}</a>
                        </td>
                        <td style="font-weight:600;">{{ number_format($item->total_consumed, 2) }} {{ $item->material?->unit }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="2"><div class="empty-state"><i class="fas fa-boxes"></i><p>Veri yok.</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><span class="card-title">Filtrele</span></div>
        <div class="card-body">
            <form method="GET">
                <div class="form-group">
                    <label class="form-label">Başlangıç Tarihi</label>
                    <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                </div>
                <div class="form-group">
                    <label class="form-label">Bitiş Tarihi</label>
                    <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                </div>
                <div style="display:flex;gap:8px;">
                    <button type="submit" class="btn btn-secondary"><i class="fas fa-filter"></i> Filtrele</button>
                    <a href="{{ route('reports.stock') }}" class="btn btn-secondary"><i class="fas fa-times"></i></a>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><span class="card-title">Stok Hareketleri</span></div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Tarih</th><th>Depo</th><th>Malzeme</th><th>İşlem</th><th>Miktar</th><th>Önceki</th><th>Sonraki</th><th>Kullanıcı</th></tr>
            </thead>
            <tbody>
                @forelse($movements as $mov)
                <tr>
                    <td style="font-size:12px;">{{ $mov->created_at->format('d.m.Y H:i') }}</td>
                    <td>{{ $mov->warehouse?->name }}</td>
                    <td>{{ $mov->material?->name }}</td>
                    <td>
                        @if($mov->isIncoming())
                            <span class="badge badge-green">{{ $mov->type_label }}</span>
                        @else
                            <span class="badge badge-red">{{ $mov->type_label }}</span>
                        @endif
                    </td>
                    <td style="font-weight:600;">{{ number_format($mov->quantity, 2) }}</td>
                    <td style="color:var(--gray-400);">{{ number_format($mov->quantity_before, 2) }}</td>
                    <td>{{ number_format($mov->quantity_after, 2) }}</td>
                    <td style="font-size:12px;color:var(--gray-400);">{{ $mov->user?->name }}</td>
                </tr>
                @empty
                <tr><td colspan="8"><div class="empty-state"><i class="fas fa-exchange-alt"></i><p>Hareket bulunamadı.</p></div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($movements->hasPages())
    <div class="pagination-wrap">
        <span>{{ $movements->total() }} kayıt</span>
        {{ $movements->links('pagination::bootstrap-4') }}
    </div>
    @endif
</div>
@endsection
