@extends('layouts.app')

@section('title', 'Dashboard — Teknik Servis')
@section('page-title', 'Dashboard')

@section('topbar-actions')
    <span style="font-size:12px;color:var(--gray-400);">
        <i class="fas fa-clock"></i> {{ now()->format('d.m.Y, H:i') }}
    </span>
@endsection

@section('content')
    {{-- İstatistik Kartları --}}
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="fas fa-clipboard-list"></i></div>
            <div>
                <div class="stat-value">{{ $stats['open_orders'] }}</div>
                <div class="stat-label">Açık İş Emri</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
            <div>
                <div class="stat-value">{{ $stats['completed_today'] }}</div>
                <div class="stat-label">Bugün Tamamlanan</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon red"><i class="fas fa-exclamation-triangle"></i></div>
            <div>
                <div class="stat-value">{{ $stats['overdue_orders'] }}</div>
                <div class="stat-label">SLA Aşılan</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon yellow"><i class="fas fa-boxes"></i></div>
            <div>
                <div class="stat-value">{{ $stats['critical_stocks'] }}</div>
                <div class="stat-label">Kritik Stok Uyarısı</div>
            </div>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:2fr 1fr;gap:16px;">
        {{-- Son İş Emirleri --}}
        <div class="card">
            <div class="card-header">
                <span class="card-title">Son İş Emirleri</span>
                <a href="{{ route('work-orders.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Yeni İş Emri
                </a>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Mağaza</th>
                            <th>Başlık</th>
                            <th>Öncelik</th>
                            <th>Durum</th>
                            <th>Tarih</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders as $order)
                        <tr>
                            <td>
                                <a href="{{ route('work-orders.show', $order) }}" style="color:var(--primary);font-weight:600;text-decoration:none;">
                                    {{ $order->order_no }}
                                </a>
                            </td>
                            <td>{{ $order->location?->name }}</td>
                            <td style="max-width:180px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $order->title }}</td>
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
                                    $statusClass = match($order->status) {
                                        'pending'   => 'badge-yellow',
                                        'assigned'  => 'badge-blue',
                                        'en_route'  => 'badge-purple',
                                        'started'   => 'badge-orange',
                                        'completed' => 'badge-green',
                                        'cancelled' => 'badge-gray',
                                        default     => 'badge-gray',
                                    };
                                @endphp
                                <span class="badge {{ $statusClass }}">{{ $order->status_label }}</span>
                                @if($order->sla_breached)
                                    <span class="badge badge-red" style="margin-left:4px;"><i class="fas fa-clock"></i> SLA</span>
                                @endif
                            </td>
                            <td style="color:var(--gray-400);font-size:12px;">{{ $order->created_at->format('d.m H:i') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <i class="fas fa-clipboard-list"></i>
                                    <p>Henüz iş emri yok.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div style="padding:12px 20px;border-top:1px solid var(--gray-100);">
                <a href="{{ route('work-orders.index') }}" style="font-size:13px;color:var(--primary);text-decoration:none;">
                    Tüm iş emirlerini gör <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>

        {{-- Durum Dağılımı --}}
        <div style="display:flex;flex-direction:column;gap:16px;">
            <div class="card">
                <div class="card-header">
                    <span class="card-title">Durum Dağılımı</span>
                </div>
                <div class="card-body">
                    @php
                        $statusLabels = [
                            'pending'  => ['label' => 'Bekliyor',  'class' => 'badge-yellow'],
                            'assigned' => ['label' => 'Atandı',    'class' => 'badge-blue'],
                            'en_route' => ['label' => 'Yolda',     'class' => 'badge-purple'],
                            'started'  => ['label' => 'Başlandı',  'class' => 'badge-orange'],
                        ];
                    @endphp
                    @foreach($statusLabels as $key => $info)
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
                        <span class="badge {{ $info['class'] }}">{{ $info['label'] }}</span>
                        <span style="font-size:20px;font-weight:700;color:var(--gray-800);">
                            {{ $ordersByStatus[$key] ?? 0 }}
                        </span>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <span class="card-title">Öncelik Dağılımı</span>
                </div>
                <div class="card-body">
                    @php
                        $priorityInfo = [
                            'urgent'  => ['label' => 'Acil',          'class' => 'badge-red'],
                            'normal'  => ['label' => 'Normal',         'class' => 'badge-gray'],
                            'planned' => ['label' => 'Planlı Bakım',  'class' => 'badge-blue'],
                        ];
                    @endphp
                    @foreach($priorityInfo as $key => $info)
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
                        <span class="badge {{ $info['class'] }}">{{ $info['label'] }}</span>
                        <span style="font-size:20px;font-weight:700;color:var(--gray-800);">
                            {{ $ordersByPriority[$key] ?? 0 }}
                        </span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
