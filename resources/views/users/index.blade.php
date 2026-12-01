@extends('layouts.app')

@section('title', 'Kullanıcılar')
@section('page-title', 'Kullanıcı Yönetimi')
@section('breadcrumb', 'Sistem / Kullanıcılar')

@section('topbar-actions')
    <a href="{{ route('users.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Yeni Kullanıcı</a>
@endsection

@section('content')
    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Ad Soyad</th><th>E-posta</th><th>Telefon</th><th>Rol</th><th>Son Giriş</th><th>Durum</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td style="font-weight:600;">{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td style="color:var(--gray-400);">{{ $user->phone ?? '—' }}</td>
                        <td>
                            @if($user->role)
                                <span class="badge badge-blue">{{ $user->role->display_name }}</span>
                            @else
                                <span style="color:var(--gray-300);">—</span>
                            @endif
                        </td>
                        <td style="font-size:12px;color:var(--gray-400);">
                            {{ $user->last_login_at?->format('d.m.Y H:i') ?? 'Henüz giriş yok' }}
                        </td>
                        <td>
                            @if($user->is_active)
                                <span class="badge badge-green">Aktif</span>
                            @else
                                <span class="badge badge-gray">Pasif</span>
                            @endif
                        </td>
                        <td>
                            <div style="display:flex;gap:4px;">
                                <a href="{{ route('users.edit', $user) }}" class="btn btn-secondary btn-sm"><i class="fas fa-edit"></i></a>
                                @if($user->id !== auth()->id())
                                <form action="{{ route('users.destroy', $user) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Kullanıcıyı pasif yap?')"><i class="fas fa-ban"></i></button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7"><div class="empty-state"><i class="fas fa-users"></i><p>Kullanıcı bulunamadı.</p></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
        <div class="pagination-wrap">
            <span>{{ $users->total() }} kullanıcı</span>
            {{ $users->links('pagination::bootstrap-4') }}
        </div>
        @endif
    </div>
@endsection
