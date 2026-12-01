@extends('layouts.app')

@section('title', 'Depolar Arası Transfer')
@section('page-title', 'Depolar Arası Transfer')
@section('breadcrumb', 'Depo / Transferler')

@section('topbar-actions')
    <a href="{{ route('stock-transfers.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Yeni Transfer</a>
@endsection

@section('content')
    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Talep No</th><th>Kaynak Depo</th><th>Hedef Depo</th><th>Tarih</th><th>Talep Eden</th><th>Durum</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse($transfers as $transfer)
                    <tr>
                        <td style="font-weight:600;color:var(--primary);">
                            <a href="{{ route('stock-transfers.show', $transfer) }}" style="color:var(--primary);text-decoration:none;">#{{ $transfer->id }}</a>
                        </td>
                        <td>{{ $transfer->fromWarehouse?->name }}</td>
                        <td>{{ $transfer->toWarehouse?->name }}</td>
                        <td style="font-size:12px;color:var(--gray-400);">{{ $transfer->transfer_date?->format('d.m.Y') ?? '—' }}</td>
                        <td>{{ $transfer->requestedBy?->name }}</td>
                        <td>
                            @php $sc = match($transfer->status) { 'pending' => 'badge-yellow', 'approved' => 'badge-blue', 'in_transit' => 'badge-purple', 'completed' => 'badge-green', 'cancelled' => 'badge-gray', default => 'badge-gray' }; @endphp
                            <span class="badge {{ $sc }}">{{ match($transfer->status) { 'pending' => 'Bekliyor', 'approved' => 'Onaylandı', 'in_transit' => 'Yolda', 'completed' => 'Tamamlandı', 'cancelled' => 'İptal', default => $transfer->status } }}</span>
                        </td>
                        <td>
                            <div style="display:flex;gap:4px;">
                                <a href="{{ route('stock-transfers.show', $transfer) }}" class="btn btn-secondary btn-sm"><i class="fas fa-eye"></i></a>
                                @if($transfer->status === 'pending')
                                <form action="{{ route('stock-transfers.approve', $transfer) }}" method="POST" style="display:inline;">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Transferi onaylıyor musunuz?')"><i class="fas fa-check"></i></button>
                                </form>
                                @endif
                                @if($transfer->status === 'approved')
                                <form action="{{ route('stock-transfers.complete', $transfer) }}" method="POST" style="display:inline;">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-primary btn-sm" onclick="return confirm('Transfer tamamlandı olarak işaretlensin mi? Stoklar güncellenecek.')"><i class="fas fa-truck-loading"></i> Tamamla</button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7"><div class="empty-state"><i class="fas fa-truck"></i><p>Transfer kaydı bulunamadı.</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($transfers->hasPages())
        <div class="pagination-wrap">
            <span>{{ $transfers->total() }} transfer</span>
            {{ $transfers->links('pagination::bootstrap-4') }}
        </div>
        @endif
    </div>
@endsection
