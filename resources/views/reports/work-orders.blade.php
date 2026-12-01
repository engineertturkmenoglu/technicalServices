@extends('layouts.app')

@section('title', 'İş Emri Raporu')
@section('page-title', 'İş Emri Raporu')
@section('breadcrumb', 'Raporlar / İş Emirleri')

@section('topbar-actions')
    <a href="{{ route('reports.work-orders.export') . '?' . http_build_query(request()->all()) }}" class="btn btn-secondary">
        <i class="fas fa-download"></i> CSV İndir
    </a>
@endsection

@section('content')
    <form method="GET" class="filter-bar">
        <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}" title="Başlangıç">
        <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}" title="Bitiş">
        <select name="status" class="form-control">
            <option value="">Tüm Durumlar</option>
            <option value="pending"   @selected(request('status') === 'pending')>Bekliyor</option>
            <option value="assigned"  @selected(request('status') === 'assigned')>Atandı</option>
            <option value="completed" @selected(request('status') === 'completed')>Tamamlandı</option>
            <option value="cancelled" @selected(request('status') === 'cancelled')>İptal</option>
        </select>
        <select name="priority" class="form-control">
            <option value="">Tüm Öncelikler</option>
            <option value="urgent"  @selected(request('priority') === 'urgent')>Acil</option>
            <option value="normal"  @selected(request('priority') === 'normal')>Normal</option>
            <option value="planned" @selected(request('priority') === 'planned')>Planlı</option>
        </select>
        <button type="submit" class="btn btn-secondary"><i class="fas fa-filter"></i> Filtrele</button>
        <a href="{{ route('reports.work-orders') }}" class="btn btn-secondary"><i class="fas fa-times"></i></a>
    </form>

    <div class="stats-grid" style="grid-template-columns:repeat(4,1fr);margin-bottom:20px;">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="fas fa-clipboard-list"></i></div>
            <div><div class="stat-value">{{ $summary['total'] }}</div><div class="stat-label">Toplam</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green"><i class="fas fa-check"></i></div>
            <div><div class="stat-value">{{ $summary['completed'] }}</div><div class="stat-label">Tamamlanan</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon red"><i class="fas fa-exclamation"></i></div>
            <div><div class="stat-value">{{ $summary['overdue'] }}</div><div class="stat-label">SLA Aşılan</div></div>
        </div>
        <div class="stat-card">
            <div class="stat-icon yellow"><i class="fas fa-clock"></i></div>
            <div>
                <div class="stat-value">{{ $summary['avg_hours'] ? number_format($summary['avg_hours'], 1) : '—' }}</div>
                <div class="stat-label">Ort. Kapatma (saat)</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>No</th><th>Mağaza</th><th>Başlık</th><th>Öncelik</th><th>Durum</th><th>Taşeron</th><th>SLA</th><th>Oluşturulma</th><th>Tamamlanma</th></tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td><a href="{{ route('work-orders.show', $order) }}" style="color:var(--primary);font-weight:600;text-decoration:none;">{{ $order->order_no }}</a></td>
                        <td>{{ $order->location?->name }}</td>
                        <td style="max-width:180px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $order->title }}</td>
                        <td><span class="badge badge-{{ match($order->priority) { 'urgent' => 'red', 'planned' => 'blue', default => 'gray' } }}">{{ $order->priority_label }}</span></td>
                        <td><span class="badge badge-{{ match($order->status) { 'completed' => 'green', 'cancelled' => 'gray', 'pending' => 'yellow', default => 'blue' } }}">{{ $order->status_label }}</span>
                            @if($order->sla_breached)<span class="badge badge-red" style="margin-left:2px;">SLA</span>@endif
                        </td>
                        <td>{{ $order->subcontractor?->company_name ?? '—' }}</td>
                        <td style="font-size:12px;">{{ $order->sla_due_at?->format('d.m H:i') ?? '—' }}</td>
                        <td style="font-size:12px;color:var(--gray-400);">{{ $order->created_at->format('d.m.Y') }}</td>
                        <td style="font-size:12px;color:var(--gray-400);">{{ $order->completed_at?->format('d.m.Y') ?? '—' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="9"><div class="empty-state"><i class="fas fa-clipboard-list"></i><p>Sonuç bulunamadı.</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($orders->hasPages())
        <div class="pagination-wrap">
            <span>{{ $orders->total() }} kayıt</span>
            {{ $orders->links('pagination::bootstrap-4') }}
        </div>
        @endif
    </div>
@endsection
