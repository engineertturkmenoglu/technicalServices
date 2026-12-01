@extends('layouts.app')

@section('title', 'İş Emirleri')
@section('page-title', 'İş Emirleri')
@section('breadcrumb', 'Operasyon / İş Emirleri')

@section('topbar-actions')
    <a href="{{ route('work-orders.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Yeni İş Emri
    </a>
@endsection

@section('content')
    {{-- Filtreler --}}
    <form method="GET" class="filter-bar">
        <input type="text" name="search" class="form-control" placeholder="Ara: no, başlık..." value="{{ request('search') }}">
        <select name="status" class="form-control">
            <option value="">Tüm Durumlar</option>
            <option value="pending"   @selected(request('status') === 'pending')>Bekliyor</option>
            <option value="assigned"  @selected(request('status') === 'assigned')>Atandı</option>
            <option value="en_route"  @selected(request('status') === 'en_route')>Yolda</option>
            <option value="started"   @selected(request('status') === 'started')>Başlandı</option>
            <option value="completed" @selected(request('status') === 'completed')>Tamamlandı</option>
            <option value="cancelled" @selected(request('status') === 'cancelled')>İptal</option>
        </select>
        <select name="priority" class="form-control">
            <option value="">Tüm Öncelikler</option>
            <option value="urgent"  @selected(request('priority') === 'urgent')>Acil</option>
            <option value="normal"  @selected(request('priority') === 'normal')>Normal</option>
            <option value="planned" @selected(request('priority') === 'planned')>Planlı Bakım</option>
        </select>
        <select name="location_id" class="form-control">
            <option value="">Tüm Mağazalar</option>
            @foreach($locations as $loc)
                <option value="{{ $loc->id }}" @selected(request('location_id') == $loc->id)>{{ $loc->name }}</option>
            @endforeach
        </select>
        <select name="subcontractor_id" class="form-control">
            <option value="">Tüm Taşeronlar</option>
            @foreach($subcontractors as $sc)
                <option value="{{ $sc->id }}" @selected(request('subcontractor_id') == $sc->id)>{{ $sc->company_name }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-secondary"><i class="fas fa-filter"></i> Filtrele</button>
        <a href="{{ route('work-orders.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i></a>
    </form>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>İş Emri No</th>
                        <th>Mağaza</th>
                        <th>Başlık</th>
                        <th>Öncelik</th>
                        <th>Durum</th>
                        <th>Taşeron</th>
                        <th>SLA</th>
                        <th>Tarih</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td>
                            <a href="{{ route('work-orders.show', $order) }}" style="color:var(--primary);font-weight:600;text-decoration:none;">
                                {{ $order->order_no }}
                            </a>
                        </td>
                        <td>{{ $order->location?->name }}</td>
                        <td style="max-width:200px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $order->title }}</td>
                        <td>
                            @if($order->priority === 'urgent')
                                <span class="badge badge-red">Acil</span>
                            @elseif($order->priority === 'planned')
                                <span class="badge badge-blue">Planlı</span>
                            @else
                                <span class="badge badge-gray">Normal</span>
                            @endif
                        </td>
                        <td>
                            @php
                                $sc = match($order->status) {
                                    'pending'   => 'badge-yellow',
                                    'assigned'  => 'badge-blue',
                                    'en_route'  => 'badge-purple',
                                    'started'   => 'badge-orange',
                                    'completed' => 'badge-green',
                                    default     => 'badge-gray',
                                };
                            @endphp
                            <span class="badge {{ $sc }}">{{ $order->status_label }}</span>
                        </td>
                        <td>{{ $order->subcontractor?->company_name ?? '—' }}</td>
                        <td>
                            @if($order->sla_due_at)
                                @if($order->sla_breached)
                                    <span class="badge badge-red"><i class="fas fa-exclamation"></i> Aşıldı</span>
                                @else
                                    <span style="font-size:12px;color:var(--gray-500);">{{ $order->sla_due_at->format('d.m H:i') }}</span>
                                @endif
                            @else
                                <span style="color:var(--gray-300);">—</span>
                            @endif
                        </td>
                        <td style="font-size:12px;color:var(--gray-400);">{{ $order->created_at->format('d.m.Y') }}</td>
                        <td>
                            <a href="{{ route('work-orders.show', $order) }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9">
                            <div class="empty-state">
                                <i class="fas fa-clipboard-list"></i>
                                <p>Filtrelerle eşleşen iş emri bulunamadı.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($orders->hasPages())
        <div class="pagination-wrap">
            <span>{{ $orders->total() }} kayıt, {{ $orders->currentPage() }}/{{ $orders->lastPage() }} sayfa</span>
            {{ $orders->links('pagination::bootstrap-4') }}
        </div>
        @endif
    </div>
@endsection
