@extends('layouts.app')

@section('title', 'Transfer #' . $stockTransfer->id)
@section('page-title', 'Transfer Detayı #' . $stockTransfer->id)
@section('breadcrumb', 'Transferler / #' . $stockTransfer->id)

@section('topbar-actions')
    <div class="page-actions">
        @if($stockTransfer->status === 'pending')
        <form action="{{ route('stock-transfers.approve', $stockTransfer) }}" method="POST">
            @csrf @method('PATCH')
            <button class="btn btn-success" onclick="return confirm('Onayla?')"><i class="fas fa-check"></i> Onayla</button>
        </form>
        @endif
        @if($stockTransfer->status === 'approved')
        <form action="{{ route('stock-transfers.complete', $stockTransfer) }}" method="POST">
            @csrf @method('PATCH')
            <button class="btn btn-primary" onclick="return confirm('Transferi tamamla ve stokları güncelle?')"><i class="fas fa-truck-loading"></i> Tamamla</button>
        </form>
        @endif
        @if($stockTransfer->status === 'pending')
        <form action="{{ route('stock-transfers.destroy', $stockTransfer) }}" method="POST">
            @csrf @method('DELETE')
            <button class="btn btn-danger" onclick="return confirm('İptal et?')"><i class="fas fa-times"></i> İptal</button>
        </form>
        @endif
        <a href="{{ route('stock-transfers.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Geri</a>
    </div>
@endsection

@section('content')
<div style="display:grid;grid-template-columns:1fr 300px;gap:20px;align-items:start;">
    <div class="card">
        <div class="card-header"><span class="card-title">Transfer Kalemleri</span></div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Malzeme Kodu</th><th>Malzeme Adı</th><th>Miktar</th></tr>
                </thead>
                <tbody>
                    @forelse($stockTransfer->items as $item)
                    <tr>
                        <td style="font-family:monospace;font-size:12px;color:var(--gray-400);">{{ $item->material?->code }}</td>
                        <td>{{ $item->material?->name }}</td>
                        <td style="font-weight:600;">{{ number_format($item->quantity, 2) }} {{ $item->material?->unit }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="3"><div class="empty-state"><i class="fas fa-boxes"></i><p>Kalem yok.</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div style="display:flex;flex-direction:column;gap:16px;">
        <div class="card">
            <div class="card-header"><span class="card-title">Transfer Bilgisi</span></div>
            <div class="card-body">
                <dl style="display:flex;flex-direction:column;gap:12px;">
                    <div>
                        <dt style="font-size:11px;color:var(--gray-400);font-weight:600;text-transform:uppercase;margin-bottom:2px;">Durum</dt>
                        <dd>
                            @php $sc = match($stockTransfer->status) { 'pending' => 'badge-yellow', 'approved' => 'badge-blue', 'completed' => 'badge-green', 'cancelled' => 'badge-gray', default => 'badge-gray' }; @endphp
                            <span class="badge {{ $sc }}">{{ match($stockTransfer->status) { 'pending' => 'Bekliyor', 'approved' => 'Onaylandı', 'completed' => 'Tamamlandı', 'cancelled' => 'İptal', default => $stockTransfer->status } }}</span>
                        </dd>
                    </div>
                    <div>
                        <dt style="font-size:11px;color:var(--gray-400);font-weight:600;text-transform:uppercase;margin-bottom:2px;">Kaynak Depo</dt>
                        <dd>{{ $stockTransfer->fromWarehouse?->name }}</dd>
                    </div>
                    <div>
                        <dt style="font-size:11px;color:var(--gray-400);font-weight:600;text-transform:uppercase;margin-bottom:2px;">Hedef Depo</dt>
                        <dd>{{ $stockTransfer->toWarehouse?->name }}</dd>
                    </div>
                    <div>
                        <dt style="font-size:11px;color:var(--gray-400);font-weight:600;text-transform:uppercase;margin-bottom:2px;">Transfer Tarihi</dt>
                        <dd>{{ $stockTransfer->transfer_date?->format('d.m.Y') ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt style="font-size:11px;color:var(--gray-400);font-weight:600;text-transform:uppercase;margin-bottom:2px;">Talep Eden</dt>
                        <dd>{{ $stockTransfer->requestedBy?->name }}</dd>
                    </div>
                    @if($stockTransfer->approvedBy)
                    <div>
                        <dt style="font-size:11px;color:var(--gray-400);font-weight:600;text-transform:uppercase;margin-bottom:2px;">Onaylayan</dt>
                        <dd>{{ $stockTransfer->approvedBy?->name }}</dd>
                    </div>
                    @endif
                    @if($stockTransfer->notes)
                    <div>
                        <dt style="font-size:11px;color:var(--gray-400);font-weight:600;text-transform:uppercase;margin-bottom:2px;">Notlar</dt>
                        <dd style="font-size:13px;color:var(--gray-600);">{{ $stockTransfer->notes }}</dd>
                    </div>
                    @endif
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection
