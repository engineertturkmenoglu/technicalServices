@extends('layouts.app')

@section('title', 'Stok Hareketleri')
@section('page-title', 'Stok Hareketleri')
@section('breadcrumb', 'Depo / Stok Hareketleri')

@section('topbar-actions')
    <a href="{{ route('stock-movements.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Yeni Hareket</a>
@endsection

@section('content')
    <form method="GET" class="filter-bar">
        <select name="warehouse_id" class="form-control">
            <option value="">Tüm Depolar</option>
            @foreach($warehouses as $wh)
                <option value="{{ $wh->id }}" @selected(request('warehouse_id') == $wh->id)>{{ $wh->name }}</option>
            @endforeach
        </select>
        <select name="material_id" class="form-control">
            <option value="">Tüm Malzemeler</option>
            @foreach($materials as $mat)
                <option value="{{ $mat->id }}" @selected(request('material_id') == $mat->id)>{{ $mat->name }}</option>
            @endforeach
        </select>
        <select name="type" class="form-control">
            <option value="">Tüm İşlemler</option>
            <option value="in_purchase"    @selected(request('type') === 'in_purchase')>Satın Alma</option>
            <option value="in_return"      @selected(request('type') === 'in_return')>İade Girişi</option>
            <option value="in_transfer"    @selected(request('type') === 'in_transfer')>Transfer Girişi</option>
            <option value="out_work_order" @selected(request('type') === 'out_work_order')>İş Emri Kullanımı</option>
            <option value="out_scrap"      @selected(request('type') === 'out_scrap')>Hurda</option>
            <option value="out_transfer"   @selected(request('type') === 'out_transfer')>Transfer Çıkışı</option>
        </select>
        <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}" title="Başlangıç">
        <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}" title="Bitiş">
        <button type="submit" class="btn btn-secondary"><i class="fas fa-filter"></i> Filtrele</button>
        <a href="{{ route('stock-movements.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i></a>
    </form>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Tarih</th><th>Depo</th><th>Malzeme</th><th>İşlem</th><th>Miktar</th><th>Önceki</th><th>Sonraki</th><th>Ref No</th><th>Kullanıcı</th></tr>
                </thead>
                <tbody>
                    @forelse($movements as $mov)
                    <tr>
                        <td style="font-size:12px;color:var(--gray-500);">{{ $mov->created_at->format('d.m.Y H:i') }}</td>
                        <td>{{ $mov->warehouse?->name }}</td>
                        <td>
                            <a href="{{ route('materials.show', $mov->material) }}" style="color:var(--primary);text-decoration:none;">{{ $mov->material?->name }}</a>
                        </td>
                        <td>
                            @if($mov->isIncoming())
                                <span class="badge badge-green">{{ $mov->type_label }}</span>
                            @else
                                <span class="badge badge-red">{{ $mov->type_label }}</span>
                            @endif
                        </td>
                        <td style="font-weight:600;">{{ number_format($mov->quantity, 2) }}</td>
                        <td style="color:var(--gray-400);">{{ number_format($mov->quantity_before, 2) }}</td>
                        <td style="font-weight:600;">{{ number_format($mov->quantity_after, 2) }}</td>
                        <td style="font-size:12px;color:var(--gray-400);">{{ $mov->reference_no ?? '—' }}</td>
                        <td style="font-size:12px;color:var(--gray-400);">{{ $mov->user?->name }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="9"><div class="empty-state"><i class="fas fa-exchange-alt"></i><p>Stok hareketi bulunamadı.</p></div></td></tr>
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
