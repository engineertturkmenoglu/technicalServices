@extends('layouts.app')

@section('title', 'Taşeron Performans Raporu')
@section('page-title', 'Taşeron Performans Raporu')
@section('breadcrumb', 'Raporlar / Taşeron Performansı')

@section('content')
    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Firma</th>
                        <th>Durum</th>
                        <th>Toplam İş</th>
                        <th>Tamamlanan</th>
                        <th>Tamamlanma %</th>
                        <th>SLA İhlali</th>
                        <th>Ort. Kapatma</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subcontractors as $sc)
                    @php
                        $completionRate = $sc->total_orders > 0 ? round($sc->completed_orders / $sc->total_orders * 100) : 0;
                        $avgHours = $sc->workOrders->first()?->avg_hours;
                    @endphp
                    <tr>
                        <td style="font-weight:600;">{{ $sc->company_name }}</td>
                        <td>
                            <span class="badge badge-{{ match($sc->status) { 'active' => 'green', 'suspended' => 'red', default => 'gray' } }}">
                                {{ match($sc->status) { 'active' => 'Aktif', 'passive' => 'Pasif', 'suspended' => 'Askıda' } }}
                            </span>
                        </td>
                        <td>{{ $sc->total_orders }}</td>
                        <td>{{ $sc->completed_orders }}</td>
                        <td>
                            <div style="display:flex;align-items:center;gap:8px;">
                                <div style="flex:1;height:6px;background:var(--gray-200);border-radius:3px;min-width:60px;">
                                    <div style="width:{{ $completionRate }}%;height:100%;background:var(--success);border-radius:3px;"></div>
                                </div>
                                <span style="font-size:12px;min-width:32px;">{{ $completionRate }}%</span>
                            </div>
                        </td>
                        <td>
                            @if($sc->sla_breached > 0)
                                <span class="badge badge-red">{{ $sc->sla_breached }}</span>
                            @else
                                <span class="badge badge-green">0</span>
                            @endif
                        </td>
                        <td>{{ $avgHours ? number_format($avgHours, 1) . ' saat' : '—' }}</td>
                        <td>
                            <a href="{{ route('subcontractors.performance', $sc) }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-chart-bar"></i> Detay
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8"><div class="empty-state"><i class="fas fa-hard-hat"></i><p>Taşeron bulunamadı.</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
