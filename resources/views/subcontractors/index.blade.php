@extends('layouts.app')

@section('title', 'Taşeronlar')
@section('page-title', 'Taşeronlar')
@section('breadcrumb', 'Operasyon / Taşeronlar')

@section('topbar-actions')
    <a href="{{ route('subcontractors.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Yeni Taşeron
    </a>
@endsection

@section('content')
    <form method="GET" class="filter-bar">
        <input type="text" name="search" class="form-control" placeholder="Firma adı veya vergi no..." value="{{ request('search') }}">
        <select name="status" class="form-control">
            <option value="">Tüm Durumlar</option>
            <option value="active"    @selected(request('status') === 'active')>Aktif</option>
            <option value="passive"   @selected(request('status') === 'passive')>Pasif</option>
            <option value="suspended" @selected(request('status') === 'suspended')>Askıya Alındı</option>
        </select>
        <button type="submit" class="btn btn-secondary"><i class="fas fa-filter"></i> Filtrele</button>
        <a href="{{ route('subcontractors.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i></a>
    </form>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Firma Adı</th>
                        <th>Vergi No</th>
                        <th>İletişim</th>
                        <th>Uzmanlık</th>
                        <th>Personel</th>
                        <th>İş Sayısı</th>
                        <th>Sözleşme</th>
                        <th>Durum</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subcontractors as $sc)
                    <tr>
                        <td>
                            <a href="{{ route('subcontractors.show', $sc) }}" style="color:var(--primary);font-weight:600;text-decoration:none;">
                                {{ $sc->company_name }}
                            </a>
                        </td>
                        <td style="color:var(--gray-500);">{{ $sc->tax_number }}</td>
                        <td>
                            <div>{{ $sc->contact_name }}</div>
                            <div style="font-size:12px;color:var(--gray-400);">{{ $sc->phone }}</div>
                        </td>
                        <td>
                            @foreach($sc->expertise_areas ?? [] as $area)
                                <span class="badge badge-blue" style="margin-right:2px;margin-bottom:2px;">{{ $area }}</span>
                            @endforeach
                        </td>
                        <td>{{ $sc->technicians_count }}</td>
                        <td>{{ $sc->work_orders_count }}</td>
                        <td style="font-size:12px;color:var(--gray-400);">
                            @if($sc->contract_end)
                                @if($sc->isContractExpired())
                                    <span class="badge badge-red"><i class="fas fa-exclamation"></i> Süresi Doldu</span>
                                @else
                                    {{ $sc->contract_end->format('d.m.Y') }}
                                @endif
                            @else
                                —
                            @endif
                        </td>
                        <td>
                            @if($sc->status === 'active')
                                <span class="badge badge-green">Aktif</span>
                            @elseif($sc->status === 'suspended')
                                <span class="badge badge-red">Askıda</span>
                            @else
                                <span class="badge badge-gray">Pasif</span>
                            @endif
                        </td>
                        <td>
                            <div style="display:flex;gap:4px;">
                                <a href="{{ route('subcontractors.show', $sc) }}" class="btn btn-secondary btn-sm"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('subcontractors.edit', $sc) }}" class="btn btn-secondary btn-sm"><i class="fas fa-edit"></i></a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9">
                            <div class="empty-state">
                                <i class="fas fa-hard-hat"></i>
                                <p>Taşeron bulunamadı.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($subcontractors->hasPages())
        <div class="pagination-wrap">
            <span>{{ $subcontractors->total() }} taşeron</span>
            {{ $subcontractors->links('pagination::bootstrap-4') }}
        </div>
        @endif
    </div>
@endsection
