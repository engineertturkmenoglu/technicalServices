@extends('layouts.app')

@section('title', $location->name)
@section('page-title', $location->name)
@section('breadcrumb', 'Mağazalar / ' . $location->name)

@section('topbar-actions')
    <div class="page-actions">
        <a href="{{ route('work-orders.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> İş Emri Oluştur</a>
        <a href="{{ route('locations.edit', $location) }}" class="btn btn-secondary"><i class="fas fa-edit"></i> Düzenle</a>
        <a href="{{ route('locations.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Geri</a>
    </div>
@endsection

@section('content')
<div style="display:grid;grid-template-columns:1fr 320px;gap:20px;align-items:start;">
    <div>
        <div class="card" style="margin-bottom:16px;">
            <div class="card-header"><span class="card-title">Son İş Emirleri</span></div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>No</th><th>Başlık</th><th>Taşeron</th><th>Durum</th><th>Tarih</th></tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders as $order)
                        <tr>
                            <td><a href="{{ route('work-orders.show', $order) }}" style="color:var(--primary);font-weight:600;text-decoration:none;">{{ $order->order_no }}</a></td>
                            <td>{{ Str::limit($order->title, 40) }}</td>
                            <td>{{ $order->subcontractor?->company_name ?? '—' }}</td>
                            <td><span class="badge badge-{{ match($order->status) { 'completed' => 'green', 'cancelled' => 'gray', 'pending' => 'yellow', default => 'blue' } }}">{{ $order->status_label }}</span></td>
                            <td style="font-size:12px;color:var(--gray-400);">{{ $order->created_at->format('d.m.Y') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="5"><div class="empty-state"><i class="fas fa-clipboard-list"></i><p>İş emri yok.</p></div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div style="display:flex;flex-direction:column;gap:16px;">
        <div class="card">
            <div class="card-header"><span class="card-title">Mağaza Bilgisi</span></div>
            <div class="card-body">
                <dl style="display:flex;flex-direction:column;gap:12px;">
                    @if($location->code)
                    <div>
                        <dt style="font-size:11px;color:var(--gray-400);font-weight:600;text-transform:uppercase;margin-bottom:2px;">Kod</dt>
                        <dd style="font-family:monospace;">{{ $location->code }}</dd>
                    </div>
                    @endif
                    <div>
                        <dt style="font-size:11px;color:var(--gray-400);font-weight:600;text-transform:uppercase;margin-bottom:2px;">Şehir / İlçe</dt>
                        <dd>{{ $location->city }}{{ $location->district ? ' / ' . $location->district : '' }}</dd>
                    </div>
                    <div>
                        <dt style="font-size:11px;color:var(--gray-400);font-weight:600;text-transform:uppercase;margin-bottom:2px;">Adres</dt>
                        <dd style="font-size:13px;color:var(--gray-600);">{{ $location->address }}</dd>
                    </div>
                    @if($location->contact_name)
                    <div>
                        <dt style="font-size:11px;color:var(--gray-400);font-weight:600;text-transform:uppercase;margin-bottom:2px;">Mağaza Sorumlusu</dt>
                        <dd>{{ $location->contact_name }}</dd>
                        <dd style="font-size:12px;color:var(--gray-400);">{{ $location->contact_phone }}</dd>
                    </div>
                    @endif
                    <div>
                        <dt style="font-size:11px;color:var(--gray-400);font-weight:600;text-transform:uppercase;margin-bottom:2px;">Durum</dt>
                        <dd>
                            @if($location->is_active)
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
</div>
@endsection
