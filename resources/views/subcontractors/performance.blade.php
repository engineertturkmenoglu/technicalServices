@extends('layouts.app')

@section('title', $subcontractor->company_name . ' — Performans')
@section('page-title', $subcontractor->company_name . ' — Performans Raporu')
@section('breadcrumb', 'Taşeronlar / ' . $subcontractor->company_name . ' / Performans')

@section('topbar-actions')
    <a href="{{ route('subcontractors.show', $subcontractor) }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Geri
    </a>
@endsection

@section('content')
<div class="stats-grid" style="grid-template-columns:repeat(3,1fr);">
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-clipboard-list"></i></div>
        <div>
            <div class="stat-value">{{ $stats['total_orders'] }}</div>
            <div class="stat-label">Toplam İş Emri</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
        <div>
            <div class="stat-value">{{ $stats['completed_orders'] }}</div>
            <div class="stat-label">Tamamlanan</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i class="fas fa-exclamation-triangle"></i></div>
        <div>
            <div class="stat-value">{{ $stats['sla_breached'] }}</div>
            <div class="stat-label">SLA İhlali</div>
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
    <div class="card">
        <div class="card-header"><span class="card-title">Aylık İş Dağılımı</span></div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Dönem</th><th>Toplam</th><th>Tamamlanan</th><th>Tamamlanma %</th></tr>
                </thead>
                <tbody>
                    @forelse($monthlyOrders as $row)
                    <tr>
                        <td>{{ $row->year }}/{{ str_pad($row->month, 2, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $row->total }}</td>
                        <td>{{ $row->completed }}</td>
                        <td>
                            @php $pct = $row->total > 0 ? round($row->completed / $row->total * 100) : 0; @endphp
                            <div style="display:flex;align-items:center;gap:8px;">
                                <div style="flex:1;height:6px;background:var(--gray-200);border-radius:3px;">
                                    <div style="width:{{ $pct }}%;height:100%;background:var(--success);border-radius:3px;"></div>
                                </div>
                                <span style="font-size:12px;color:var(--gray-500);min-width:36px;">{{ $pct }}%</span>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4"><div class="empty-state"><i class="fas fa-chart-bar"></i><p>Veri yok.</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><span class="card-title">Performans Özeti</span></div>
        <div class="card-body">
            <div style="margin-bottom:20px;">
                <div style="font-size:12px;color:var(--gray-400);margin-bottom:6px;">Tamamlanma Oranı</div>
                @php $completionRate = $stats['total_orders'] > 0 ? round($stats['completed_orders'] / $stats['total_orders'] * 100) : 0; @endphp
                <div style="display:flex;align-items:center;gap:12px;">
                    <div style="flex:1;height:10px;background:var(--gray-200);border-radius:5px;">
                        <div style="width:{{ $completionRate }}%;height:100%;background:var(--success);border-radius:5px;"></div>
                    </div>
                    <span style="font-size:18px;font-weight:700;color:var(--success);">{{ $completionRate }}%</span>
                </div>
            </div>

            @php $slaRate = $stats['total_orders'] > 0 ? round($stats['sla_breached'] / $stats['total_orders'] * 100) : 0; @endphp
            <div style="margin-bottom:20px;">
                <div style="font-size:12px;color:var(--gray-400);margin-bottom:6px;">SLA İhlal Oranı</div>
                <div style="display:flex;align-items:center;gap:12px;">
                    <div style="flex:1;height:10px;background:var(--gray-200);border-radius:5px;">
                        <div style="width:{{ $slaRate }}%;height:100%;background:var(--danger);border-radius:5px;"></div>
                    </div>
                    <span style="font-size:18px;font-weight:700;color:var(--danger);">{{ $slaRate }}%</span>
                </div>
            </div>

            @if($stats['avg_closure_hours'])
            <div style="text-align:center;padding:16px;background:var(--gray-50);border-radius:10px;">
                <div style="font-size:32px;font-weight:700;color:var(--primary);">{{ number_format($stats['avg_closure_hours'], 1) }}</div>
                <div style="font-size:13px;color:var(--gray-400);">Ortalama Kapatma Süresi (saat)</div>
            </div>
            @endif

            <div style="margin-top:16px;display:grid;grid-template-columns:1fr 1fr;gap:12px;">
                <div style="padding:12px;background:var(--gray-50);border-radius:8px;text-align:center;">
                    <div style="font-size:20px;font-weight:700;">{{ $stats['open_orders'] }}</div>
                    <div style="font-size:12px;color:var(--gray-400);">Açık İş</div>
                </div>
                <div style="padding:12px;background:var(--gray-50);border-radius:8px;text-align:center;">
                    <div style="font-size:20px;font-weight:700;">{{ $stats['cancelled_orders'] }}</div>
                    <div style="font-size:12px;color:var(--gray-400);">İptal</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
