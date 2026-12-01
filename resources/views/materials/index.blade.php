@extends('layouts.app')

@section('title', 'Malzemeler')
@section('page-title', 'Malzeme / Yedek Parça')
@section('breadcrumb', 'Depo / Malzemeler')

@section('topbar-actions')
    <a href="{{ route('materials.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Yeni Malzeme</a>
@endsection

@section('content')
    <form method="GET" class="filter-bar">
        <input type="text" name="search" class="form-control" placeholder="Kod veya malzeme adı..." value="{{ request('search') }}">
        <select name="category" class="form-control">
            <option value="">Tüm Kategoriler</option>
            @foreach($categories as $cat)
                <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-secondary"><i class="fas fa-filter"></i> Filtrele</button>
        <a href="{{ route('materials.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i></a>
    </form>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Kod</th><th>Malzeme Adı</th><th>Kategori</th><th>Birim</th><th>Toplam Stok</th><th>Durum</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse($materials as $mat)
                    <tr>
                        <td style="font-family:monospace;font-size:12px;color:var(--gray-500);">{{ $mat->code }}</td>
                        <td>
                            <a href="{{ route('materials.show', $mat) }}" style="color:var(--primary);font-weight:600;text-decoration:none;">{{ $mat->name }}</a>
                        </td>
                        <td><span class="badge badge-gray">{{ $mat->category ?? '—' }}</span></td>
                        <td>{{ $mat->unit }}</td>
                        <td style="font-weight:600;">{{ number_format($mat->total_stock ?? 0, 2) }}</td>
                        <td>
                            @if($mat->is_active)
                                <span class="badge badge-green">Aktif</span>
                            @else
                                <span class="badge badge-gray">Pasif</span>
                            @endif
                        </td>
                        <td>
                            <div style="display:flex;gap:4px;">
                                <a href="{{ route('materials.show', $mat) }}" class="btn btn-secondary btn-sm"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('materials.edit', $mat) }}" class="btn btn-secondary btn-sm"><i class="fas fa-edit"></i></a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7"><div class="empty-state"><i class="fas fa-boxes"></i><p>Malzeme bulunamadı.</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($materials->hasPages())
        <div class="pagination-wrap">
            <span>{{ $materials->total() }} malzeme</span>
            {{ $materials->links('pagination::bootstrap-4') }}
        </div>
        @endif
    </div>
@endsection
