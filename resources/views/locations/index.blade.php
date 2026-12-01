@extends('layouts.app')

@section('title', 'Mağazalar')
@section('page-title', 'BİM Mağazaları')
@section('breadcrumb', 'Operasyon / Mağazalar')

@section('topbar-actions')
    <a href="{{ route('locations.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Yeni Mağaza
    </a>
@endsection

@section('content')
    <form method="GET" class="filter-bar">
        <input type="text" name="search" class="form-control" placeholder="Mağaza adı veya kod..." value="{{ request('search') }}">
        <select name="city" class="form-control">
            <option value="">Tüm Şehirler</option>
            @foreach($cities as $city)
                <option value="{{ $city }}" @selected(request('city') === $city)>{{ $city }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-secondary"><i class="fas fa-filter"></i> Filtrele</button>
        <a href="{{ route('locations.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i></a>
    </form>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kod</th><th>Mağaza Adı</th><th>Şehir / İlçe</th><th>İletişim</th><th>İş Emri</th><th>Durum</th><th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($locations as $loc)
                    <tr>
                        <td style="color:var(--gray-500);font-size:12px;">{{ $loc->code ?? '—' }}</td>
                        <td>
                            <a href="{{ route('locations.show', $loc) }}" style="color:var(--primary);font-weight:600;text-decoration:none;">{{ $loc->name }}</a>
                        </td>
                        <td>{{ $loc->city }}{{ $loc->district ? ' / ' . $loc->district : '' }}</td>
                        <td>
                            @if($loc->contact_name)
                                <div>{{ $loc->contact_name }}</div>
                                <div style="font-size:12px;color:var(--gray-400);">{{ $loc->contact_phone }}</div>
                            @else
                                <span style="color:var(--gray-300);">—</span>
                            @endif
                        </td>
                        <td>{{ $loc->work_orders_count }}</td>
                        <td>
                            @if($loc->is_active)
                                <span class="badge badge-green">Aktif</span>
                            @else
                                <span class="badge badge-gray">Pasif</span>
                            @endif
                        </td>
                        <td>
                            <div style="display:flex;gap:4px;">
                                <a href="{{ route('locations.show', $loc) }}" class="btn btn-secondary btn-sm"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('locations.edit', $loc) }}" class="btn btn-secondary btn-sm"><i class="fas fa-edit"></i></a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7"><div class="empty-state"><i class="fas fa-store"></i><p>Mağaza bulunamadı.</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($locations->hasPages())
        <div class="pagination-wrap">
            <span>{{ $locations->total() }} mağaza</span>
            {{ $locations->links('pagination::bootstrap-4') }}
        </div>
        @endif
    </div>
@endsection
