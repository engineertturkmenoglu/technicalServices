@extends('layouts.app')

@section('title', 'Raporlar')
@section('page-title', 'Raporlar')
@section('breadcrumb', 'Analiz / Raporlar')

@section('content')
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;">

    <a href="{{ route('reports.work-orders') }}" style="text-decoration:none;">
        <div class="card" style="padding:28px;cursor:pointer;transition:box-shadow 0.2s;" onmouseover="this.style.boxShadow='0 4px 16px rgba(0,0,0,0.1)'" onmouseout="this.style.boxShadow=''">
            <div style="width:52px;height:52px;border-radius:14px;background:#eff6ff;display:flex;align-items:center;justify-content:center;margin-bottom:16px;">
                <i class="fas fa-clipboard-list" style="font-size:22px;color:#2563eb;"></i>
            </div>
            <div style="font-size:16px;font-weight:700;color:var(--gray-800);">İş Emri Raporu</div>
            <div style="font-size:13px;color:var(--gray-400);margin-top:6px;">Tarih aralığı, durum ve önceliğe göre filtrelenebilir iş emri listesi. CSV export dahil.</div>
        </div>
    </a>

    <a href="{{ route('reports.subcontractor-performance') }}" style="text-decoration:none;">
        <div class="card" style="padding:28px;cursor:pointer;transition:box-shadow 0.2s;" onmouseover="this.style.boxShadow='0 4px 16px rgba(0,0,0,0.1)'" onmouseout="this.style.boxShadow=''">
            <div style="width:52px;height:52px;border-radius:14px;background:#f0fdf4;display:flex;align-items:center;justify-content:center;margin-bottom:16px;">
                <i class="fas fa-chart-bar" style="font-size:22px;color:#16a34a;"></i>
            </div>
            <div style="font-size:16px;font-weight:700;color:var(--gray-800);">Taşeron Performansı</div>
            <div style="font-size:13px;color:var(--gray-400);margin-top:6px;">Toplam iş, tamamlama oranı, ortalama kapanış süresi ve SLA aşımları.</div>
        </div>
    </a>

    <a href="{{ route('reports.stock') }}" style="text-decoration:none;">
        <div class="card" style="padding:28px;cursor:pointer;transition:box-shadow 0.2s;" onmouseover="this.style.boxShadow='0 4px 16px rgba(0,0,0,0.1)'" onmouseout="this.style.boxShadow=''">
            <div style="width:52px;height:52px;border-radius:14px;background:#fffbeb;display:flex;align-items:center;justify-content:center;margin-bottom:16px;">
                <i class="fas fa-boxes" style="font-size:22px;color:#d97706;"></i>
            </div>
            <div style="font-size:16px;font-weight:700;color:var(--gray-800);">Stok Raporu</div>
            <div style="font-size:13px;color:var(--gray-400);margin-top:6px;">Depo bazlı stok hareketleri, tüketim analizi ve malzeme bazlı CSV export.</div>
        </div>
    </a>

</div>
@endsection
