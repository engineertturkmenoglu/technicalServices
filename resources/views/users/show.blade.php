@extends('layouts.app')

@section('title', $user->name)
@section('page-title', $user->name)
@section('breadcrumb', 'Kullanıcılar / ' . $user->name)

@section('topbar-actions')
    <div class="page-actions">
        <a href="{{ route('users.edit', $user) }}" class="btn btn-secondary"><i class="fas fa-edit"></i> Düzenle</a>
        <a href="{{ route('users.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Geri</a>
    </div>
@endsection

@section('content')
<div style="max-width:500px;">
    <div class="card">
        <div class="card-header">
            <span class="card-title">Kullanıcı Bilgileri</span>
            @if($user->is_active)
                <span class="badge badge-green">Aktif</span>
            @else
                <span class="badge badge-gray">Pasif</span>
            @endif
        </div>
        <div class="card-body">
            <dl style="display:flex;flex-direction:column;gap:12px;">
                <div>
                    <dt style="font-size:11px;color:var(--gray-400);font-weight:600;text-transform:uppercase;margin-bottom:2px;">Ad Soyad</dt>
                    <dd style="font-weight:600;">{{ $user->name }}</dd>
                </div>
                <div>
                    <dt style="font-size:11px;color:var(--gray-400);font-weight:600;text-transform:uppercase;margin-bottom:2px;">E-posta</dt>
                    <dd>{{ $user->email }}</dd>
                </div>
                <div>
                    <dt style="font-size:11px;color:var(--gray-400);font-weight:600;text-transform:uppercase;margin-bottom:2px;">Telefon</dt>
                    <dd>{{ $user->phone ?? '—' }}</dd>
                </div>
                <div>
                    <dt style="font-size:11px;color:var(--gray-400);font-weight:600;text-transform:uppercase;margin-bottom:2px;">Rol</dt>
                    <dd>
                        @if($user->role)
                            <span class="badge badge-blue">{{ $user->role->display_name }}</span>
                        @else
                            —
                        @endif
                    </dd>
                </div>
                <div>
                    <dt style="font-size:11px;color:var(--gray-400);font-weight:600;text-transform:uppercase;margin-bottom:2px;">Son Giriş</dt>
                    <dd>{{ $user->last_login_at?->format('d.m.Y H:i') ?? 'Henüz giriş yapılmamış' }}</dd>
                </div>
                <div>
                    <dt style="font-size:11px;color:var(--gray-400);font-weight:600;text-transform:uppercase;margin-bottom:2px;">Kayıt Tarihi</dt>
                    <dd>{{ $user->created_at->format('d.m.Y') }}</dd>
                </div>
            </dl>
        </div>
    </div>
</div>
@endsection
