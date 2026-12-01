@extends('layouts.app')

@section('title', $subcontractor->company_name)
@section('page-title', $subcontractor->company_name)
@section('breadcrumb', 'Taşeronlar / ' . $subcontractor->company_name)

@section('topbar-actions')
    <div class="page-actions">
        <a href="{{ route('subcontractors.performance', $subcontractor) }}" class="btn btn-secondary">
            <i class="fas fa-chart-bar"></i> Performans
        </a>
        <a href="{{ route('subcontractors.edit', $subcontractor) }}" class="btn btn-secondary">
            <i class="fas fa-edit"></i> Düzenle
        </a>
        <a href="{{ route('subcontractors.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Geri
        </a>
    </div>
@endsection

@section('content')
<div style="display:grid;grid-template-columns:1fr 360px;gap:20px;align-items:start;">

    <div style="display:flex;flex-direction:column;gap:16px;">
        <div class="card">
            <div class="card-header">
                <span class="card-title">Firma Bilgileri</span>
                @if($subcontractor->status === 'active')
                    <span class="badge badge-green">Aktif</span>
                @elseif($subcontractor->status === 'suspended')
                    <span class="badge badge-red">Askıda</span>
                @else
                    <span class="badge badge-gray">Pasif</span>
                @endif
            </div>
            <div class="card-body">
                <dl style="display:grid;grid-template-columns:1fr 1fr;gap:12px 24px;">
                    <div>
                        <dt style="font-size:11px;color:var(--gray-400);font-weight:600;text-transform:uppercase;margin-bottom:4px;">Vergi No</dt>
                        <dd>{{ $subcontractor->tax_number }} / {{ $subcontractor->tax_office ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt style="font-size:11px;color:var(--gray-400);font-weight:600;text-transform:uppercase;margin-bottom:4px;">Yetkili</dt>
                        <dd>{{ $subcontractor->contact_name }}</dd>
                    </div>
                    <div>
                        <dt style="font-size:11px;color:var(--gray-400);font-weight:600;text-transform:uppercase;margin-bottom:4px;">Telefon</dt>
                        <dd>{{ $subcontractor->phone }}</dd>
                    </div>
                    <div>
                        <dt style="font-size:11px;color:var(--gray-400);font-weight:600;text-transform:uppercase;margin-bottom:4px;">E-posta</dt>
                        <dd>{{ $subcontractor->email ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt style="font-size:11px;color:var(--gray-400);font-weight:600;text-transform:uppercase;margin-bottom:4px;">Hizmet Bölgeleri</dt>
                        <dd>
                            @foreach($subcontractor->service_regions ?? [] as $region)
                                <span class="badge badge-blue" style="margin-right:2px;">{{ $region }}</span>
                            @endforeach
                        </dd>
                    </div>
                    <div>
                        <dt style="font-size:11px;color:var(--gray-400);font-weight:600;text-transform:uppercase;margin-bottom:4px;">Uzmanlık</dt>
                        <dd>
                            @foreach($subcontractor->expertise_areas ?? [] as $area)
                                <span class="badge badge-purple" style="margin-right:2px;">{{ $area }}</span>
                            @endforeach
                        </dd>
                    </div>
                    @if($subcontractor->contract_start)
                    <div>
                        <dt style="font-size:11px;color:var(--gray-400);font-weight:600;text-transform:uppercase;margin-bottom:4px;">Sözleşme</dt>
                        <dd>
                            {{ $subcontractor->contract_start->format('d.m.Y') }} —
                            @if($subcontractor->contract_end)
                                {{ $subcontractor->contract_end->format('d.m.Y') }}
                                @if($subcontractor->isContractExpired())
                                    <span class="badge badge-red">Süresi Doldu</span>
                                @endif
                            @else
                                Belirsiz
                            @endif
                        </dd>
                    </div>
                    @endif
                    @if($subcontractor->address)
                    <div style="grid-column:1/-1;">
                        <dt style="font-size:11px;color:var(--gray-400);font-weight:600;text-transform:uppercase;margin-bottom:4px;">Adres</dt>
                        <dd>{{ $subcontractor->address }}</dd>
                    </div>
                    @endif
                </dl>
            </div>
        </div>

        {{-- Personel --}}
        <div class="card">
            <div class="card-header">
                <span class="card-title">Teknik Personel ({{ $subcontractor->technicians->count() }})</span>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>Ad Soyad</th><th>Telefon</th><th>Uzmanlık</th><th>Durum</th></tr>
                    </thead>
                    <tbody>
                        @forelse($subcontractor->technicians as $tech)
                        <tr>
                            <td>{{ $tech->name }}</td>
                            <td>{{ $tech->phone }}</td>
                            <td>
                                @foreach($tech->skills ?? [] as $skill)
                                    <span class="badge badge-blue" style="margin-right:2px;">{{ $skill }}</span>
                                @endforeach
                            </td>
                            <td>
                                @if($tech->is_active)
                                    <span class="badge badge-green">Aktif</span>
                                @else
                                    <span class="badge badge-gray">Pasif</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4"><div class="empty-state"><i class="fas fa-user-hard-hat"></i><p>Kayıtlı personel yok.</p></div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Son İş Emirleri --}}
        <div class="card">
            <div class="card-header">
                <span class="card-title">Son İş Emirleri</span>
                <a href="{{ route('work-orders.index', ['subcontractor_id' => $subcontractor->id]) }}" style="font-size:13px;color:var(--primary);text-decoration:none;">Tümü</a>
            </div>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>No</th><th>Mağaza</th><th>Başlık</th><th>Durum</th><th>Tarih</th></tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders as $order)
                        <tr>
                            <td><a href="{{ route('work-orders.show', $order) }}" style="color:var(--primary);font-weight:600;text-decoration:none;">{{ $order->order_no }}</a></td>
                            <td>{{ $order->location?->name }}</td>
                            <td>{{ Str::limit($order->title, 40) }}</td>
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

    {{-- Sağ Sütun --}}
    <div style="display:flex;flex-direction:column;gap:16px;">
        <div class="card">
            <div class="card-header"><span class="card-title">Özet İstatistik</span></div>
            <div class="card-body">
                <div style="text-align:center;padding:12px 0;">
                    <div style="font-size:36px;font-weight:700;color:var(--primary);">{{ $subcontractor->workOrders()->count() }}</div>
                    <div style="font-size:13px;color:var(--gray-400);">Toplam İş Emri</div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:8px;">
                    <div style="text-align:center;padding:12px;background:var(--gray-50);border-radius:8px;">
                        <div style="font-size:22px;font-weight:700;color:var(--success);">{{ $subcontractor->completed_orders_count }}</div>
                        <div style="font-size:12px;color:var(--gray-400);">Tamamlanan</div>
                    </div>
                    <div style="text-align:center;padding:12px;background:var(--gray-50);border-radius:8px;">
                        <div style="font-size:22px;font-weight:700;color:var(--gray-600);">{{ $subcontractor->technicians->count() }}</div>
                        <div style="font-size:12px;color:var(--gray-400);">Personel</div>
                    </div>
                </div>
                @if($subcontractor->avg_closure_hours)
                <div style="text-align:center;margin-top:12px;padding:12px;background:var(--gray-50);border-radius:8px;">
                    <div style="font-size:20px;font-weight:700;">{{ number_format($subcontractor->avg_closure_hours, 1) }} saat</div>
                    <div style="font-size:12px;color:var(--gray-400);">Ort. Kapatma Süresi</div>
                </div>
                @endif
            </div>
        </div>
        @if($subcontractor->notes)
        <div class="card">
            <div class="card-header"><span class="card-title">Notlar</span></div>
            <div class="card-body">
                <p style="font-size:13.5px;color:var(--gray-600);line-height:1.6;">{{ $subcontractor->notes }}</p>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
