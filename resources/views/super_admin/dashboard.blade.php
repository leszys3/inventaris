@extends('super_admin.layout')

@section('title','Dashboard')

@section('content')

<style>
/* ============ STYLE INSTANSI (RAPI, FORMAL, SMOOTH) ============ */
:root{
  --ease: cubic-bezier(.22, 1, .36, 1);
  --dur: 900ms;
  --dur2: 1200ms;
  --shadow: 0 12px 30px rgba(0,0,0,.08);
  --shadowDark: 0 18px 45px rgba(0,0,0,.55);
}

/* reduce motion */
@media (prefers-reduced-motion: reduce){
  .reveal{opacity:1 !important; transform:none !important; transition:none !important;}
  .progress-bar{transition:none !important; width: var(--w, 0%) !important;}
}

/* Header resmi */
.gov-header{
  border-radius:18px;
  padding:18px 18px;
  border:1px solid rgba(0,0,0,.08);
  background: rgba(255,255,255,.85);
  backdrop-filter: blur(10px);
  box-shadow: var(--shadow);
}
body.dark .gov-header{
  background: rgba(30,41,59,.90);
  border:1px solid rgba(255,255,255,.10);
  box-shadow: var(--shadowDark);
}

/* Label kecil */
.gov-subtitle{ color:#64748b; }
body.dark .gov-subtitle{ color:#cbd5e1; }

/* Reveal halus */
.reveal{
  opacity:0;
  transform: translateY(12px);
  transition: opacity var(--dur) var(--ease), transform var(--dur) var(--ease);
}
.reveal.in{ opacity:1; transform: translateY(0); }

/* Card */
.gov-card{
  border-radius:18px;
  border:1px solid rgba(11,44,82,.18);
  background: rgba(255,255,255,.92);
  box-shadow: 0 14px 34px rgba(0,0,0,.10);
  padding:18px;
}
body.dark .gov-card{
  background: rgba(30,41,59,.92);
  border:1px solid rgba(255,255,255,.10);
  box-shadow: var(--shadowDark);
}

/* klik KPI */
.gov-card.gov-clickable{
  cursor:pointer;
  transition: transform .18s var(--ease), box-shadow .18s var(--ease), border-color .18s var(--ease);
}
.gov-card.gov-clickable:hover{
  transform: translateY(-2px);
  box-shadow: 0 18px 45px rgba(0,0,0,.14);
  border-color: rgba(11,44,82,.30);
}

/* KPI */
.kpi-title{
  font-size:13px;
  font-weight:700;
  color:#334155;
  margin-bottom:8px;
}
body.dark .kpi-title{ color:#f1f5f9; }

.kpi-value{
  font-weight:800;
  font-variant-numeric: tabular-nums;
  margin:0;
}
.kpi-note{
  font-size:12px;
  color:#64748b;
}
body.dark .kpi-note{ color:#cbd5e1; }

/* Activity list */
.activity-item{
  padding:10px 0;
  border-bottom:1px solid rgba(0,0,0,.08);
}
body.dark .activity-item{ border-color: rgba(255,255,255,.08); }
.activity-item:last-child{ border-bottom:none; }

/* chart size */
.chart-wrap{
  height:280px;
  position:relative;
}
#chartBarang, #chartPermohonan{
  width:100% !important;
  height:280px !important;
}

/* info angka bawah chart */
.breakdown{
  margin-top:10px;
  display:flex;
  gap:10px;
  flex-wrap:wrap;
}
.chip{
  display:flex;
  align-items:center;
  gap:8px;
  padding:8px 10px;
  border-radius:12px;
  border:1px solid rgba(0,0,0,.08);
  background: rgba(255,255,255,.65);
  font-size:12px;
}
body.dark .chip{
  background: rgba(15,23,42,.35);
  border-color: rgba(255,255,255,.10);
}
.dot{
  width:10px;
  height:10px;
  border-radius:50%;
  display:inline-block;
}
.no-data{
  font-size:12px;
  color:#64748b;
  margin-bottom:8px;
}
body.dark .no-data{ color:#cbd5e1; }
</style>

<!-- ============ HEADER ============ -->
<div class="gov-header mb-4 reveal">
  <div class="d-flex justify-content-between align-items-center">
    <div>
      <h4 class="fw-bold mb-1">Ringkasan Sistem Inventaris</h4>
      <div class="gov-subtitle small">
        Informasi singkat kondisi inventaris dan permohonan (update saat ini).
      </div>
    </div>

    <div class="d-flex gap-2">
      <a href="{{ route('super.admin.activity.index') }}" class="btn btn-outline-primary btn-sm">
        <i class="bi bi-clock-history"></i> Activity Log
      </a>

      <a href="{{ route('super.admin.dashboard') }}?export=pdf" class="btn btn-danger btn-sm">
        <i class="bi bi-file-earmark-pdf"></i> Export PDF
      </a>
    </div>
  </div>
</div>

<!-- ============ KPI UTAMA ============ -->
<div class="row g-4 mb-4">

  <div class="col-md-4 reveal">
    <div class="gov-card position-relative gov-clickable">
      <div class="kpi-title">Total Personel</div>
      <h2 class="kpi-value" data-count="{{ (int)$totalPersonel }}">{{ $totalPersonel }}</h2>
      <div class="kpi-note">{{ $totalAdmin }} Personel Aktif</div>
      <a href="{{ route('super.admin.personel.umum.index') }}" class="stretched-link" aria-label="Manajemen Personel"></a>
    </div>
  </div>

  <div class="col-md-4 reveal">
    <div class="gov-card position-relative gov-clickable">
      <div class="kpi-title">Total Barang</div>
      <h2 class="kpi-value" data-count="{{ (int)$totalBarang }}">{{ $totalBarang }}</h2>
      <div class="kpi-note">Baik: {{ $barangBaik }} | Rusak: {{ $barangRusak }}</div>
      <a href="{{ route('super.admin.barang.index') }}" class="stretched-link" aria-label="Inventaris Barang"></a>
    </div>
  </div>

  <div class="col-md-4 reveal">
    <div class="gov-card position-relative gov-clickable">
      <div class="kpi-title">Permohonan Pending</div>
      <h2 class="kpi-value text-warning" data-count="{{ (int)$pending }}">{{ $pending }}</h2>
      <div class="kpi-note">Menunggu persetujuan</div>
      <a href="{{ route('super.admin.permohonan.index', ['status' => 'Pending']) }}" class="stretched-link" aria-label="Permohonan Pending"></a>
    </div>
  </div>

  <div class="col-md-4 reveal">
    <div class="gov-card position-relative gov-clickable">
      <div class="kpi-title">Permohonan Disetujui</div>
      <h2 class="kpi-value text-success" data-count="{{ (int)$disetujui }}">{{ $disetujui }}</h2>
      <div class="kpi-note">Total disetujui</div>
      <a href="{{ route('super.admin.permohonan.index', ['status' => 'Disetujui']) }}" class="stretched-link" aria-label="Permohonan Disetujui"></a>
    </div>
  </div>

  <div class="col-md-4 reveal">
    <div class="gov-card position-relative gov-clickable">
      <div class="kpi-title">Permohonan Ditolak</div>
      <h2 class="kpi-value text-danger" data-count="{{ (int)$ditolak }}">{{ $ditolak }}</h2>
      <div class="kpi-note">Total ditolak</div>
      <a href="{{ route('super.admin.permohonan.index', ['status' => 'Ditolak']) }}" class="stretched-link" aria-label="Permohonan Ditolak"></a>
    </div>
  </div>

  <div class="col-md-4 reveal">
    <div class="gov-card position-relative gov-clickable">
      <div class="kpi-title">Barang Dipinjam</div>
      <h2 class="kpi-value text-warning" data-count="{{ (int)$barangDipinjam }}">{{ $barangDipinjam }}</h2>
      <div class="kpi-note">Sedang digunakan</div>
      <a href="{{ route('super.admin.barang.index', ['status' => 'Dipinjam']) }}" class="stretched-link" aria-label="Barang Dipinjam"></a>
    </div>
  </div>

</div>

<!-- ============ STATISTIK ============ -->
<div class="row g-4 mb-4">
  <div class="col-md-6">
    <div class="gov-card">
      <h6 class="fw-bold mb-2">Statistik Status Barang</h6>
      <div id="barangNoData" class="no-data" style="display:none;">Belum ada data (semua 0)</div>

      <div class="chart-wrap">
        <canvas id="chartBarang"></canvas>
      </div>

      <div class="breakdown">
        <div class="chip"><span class="dot" style="background:#22c55e"></span> Baik: <b>{{ $barangBaik }}</b></div>
        <div class="chip"><span class="dot" style="background:#facc15"></span> Dipinjam: <b>{{ $barangDipinjam }}</b></div>
        <div class="chip"><span class="dot" style="background:#ef4444"></span> Rusak: <b>{{ $barangRusak }}</b></div>
      </div>
    </div>
  </div>

  <div class="col-md-6">
    <div class="gov-card">
      <h6 class="fw-bold mb-2">Statistik Status Permohonan</h6>
      <div id="permNoData" class="no-data" style="display:none;">Belum ada data (semua 0)</div>

      <div class="chart-wrap">
        <canvas id="chartPermohonan"></canvas>
      </div>

      <div class="breakdown">
        <div class="chip"><span class="dot" style="background:#22c55e"></span> Disetujui: <b>{{ $disetujui }}</b></div>
        <div class="chip"><span class="dot" style="background:#facc15"></span> Pending: <b>{{ $pending }}</b></div>
        <div class="chip"><span class="dot" style="background:#ef4444"></span> Ditolak: <b>{{ $ditolak }}</b></div>
      </div>
    </div>
  </div>
</div>

<!-- ============ ACTIVITY TERBARU ============ -->
<div class="gov-card mb-4 reveal">
  <div class="d-flex justify-content-between align-items-center mb-2">
    <h6 class="fw-bold mb-0">Aktivitas Terbaru</h6>
    <a href="{{ route('super.admin.activity.index') }}" class="small text-primary">Lihat Semua</a>
  </div>

  @forelse($latestLogs as $log)
    <div class="activity-item">
      <div class="fw-semibold">{{ $log->description }}</div>
      <div class="small text-muted">{{ $log->created_at->format('d M Y H:i') }}</div>
    </div>
  @empty
    <div class="small text-muted">Belum ada aktivitas.</div>
  @endforelse
</div>

<!-- ============ QUICK ACTION ============ -->
<div class="gov-card reveal">
  <h6 class="fw-bold mb-3">Aksi Cepat</h6>
  <div class="d-flex flex-wrap gap-2">
    <a href="{{ route('super.admin.barang.create') }}" class="btn btn-outline-success btn-sm">
      <i class="bi bi-plus-circle"></i> Tambah Barang
    </a>

    <a href="{{ route('super.admin.personel.index') }}" class="btn btn-outline-primary btn-sm">
      <i class="bi bi-people"></i> Kelola Admin
    </a>

    <a href="{{ route('super.admin.kategori.index') }}" class="btn btn-outline-dark btn-sm">
      <i class="bi bi-tags"></i> Kelola Kategori
    </a>

    <a href="{{ route('super.admin.permohonan.index') }}" class="btn btn-outline-warning btn-sm">
      <i class="bi bi-clipboard-check"></i> Kelola Permohonan
    </a>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function(){

  let chartBarangInstance = null;
  let chartPermInstance   = null;

  function isDark(){
    return document.body.classList.contains('dark');
  }

  function chartTextColor(){
    return isDark() ? '#e2e8f0' : '#334155';
  }

  function renderCharts(){
    const barangEl = document.getElementById('chartBarang');
    const permEl   = document.getElementById('chartPermohonan');

    if(chartBarangInstance){ chartBarangInstance.destroy(); chartBarangInstance = null; }
    if(chartPermInstance){ chartPermInstance.destroy(); chartPermInstance = null; }

    const baik = {{ (int)$barangBaik }};
    const dip  = {{ (int)$barangDipinjam }};
    const rus  = {{ (int)$barangRusak }};
    const sumBarang = baik + dip + rus;

    const setuju = {{ (int)$disetujui }};
    const pend   = {{ (int)$pending }};
    const tolak  = {{ (int)$ditolak }};
    const sumPerm = setuju + pend + tolak;

    // ✅ kalau semua 0, tetap tampil 3 warna (biar gak jadi 1 bulatan abu)
    const barangData = (sumBarang === 0) ? [1,1,1] : [baik, dip, rus];
    const permData   = (sumPerm === 0) ? [1,1,1] : [setuju, pend, tolak];

    // label always 3 kategori
    const barangLabels = ['Baik','Dipinjam','Rusak'];
    const permLabels   = ['Disetujui','Pending','Ditolak'];

    // show hint text
    document.getElementById('barangNoData').style.display = (sumBarang === 0) ? 'block' : 'none';
    document.getElementById('permNoData').style.display   = (sumPerm === 0) ? 'block' : 'none';

    // tooltip: kalau semua 0, tooltip dimatiin biar gak misleading
    const barangTooltip = (sumBarang !== 0);
    const permTooltip   = (sumPerm !== 0);

    if(barangEl){
      chartBarangInstance = new Chart(barangEl, {
        type: 'pie',
        data: {
          labels: barangLabels,
          datasets: [{
            data: barangData,
            backgroundColor: ['#22c55e','#facc15','#ef4444'],
            borderWidth: 0
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              position: 'top',
              labels: { color: chartTextColor(), usePointStyle:true }
            },
            tooltip: { enabled: barangTooltip }
          }
        }
      });
    }

    if(permEl){
      chartPermInstance = new Chart(permEl, {
        type: 'doughnut',
        data: {
          labels: permLabels,
          datasets: [{
            data: permData,
            backgroundColor: ['#22c55e','#facc15','#ef4444'],
            borderWidth: 0
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          cutout: '60%',
          plugins: {
            legend: {
              position: 'top',
              labels: { color: chartTextColor(), usePointStyle:true }
            },
            tooltip: { enabled: permTooltip }
          }
        }
      });
    }
  }

  renderCharts();

  // ✅ kalau toggle dark mode dari dropdown layout, chart ikut update warna text
  const themeBtn = document.getElementById('themeToggleBtn');
  if(themeBtn){
    themeBtn.addEventListener('click', function(){
      setTimeout(renderCharts, 80);
    });
  }
});
</script>

@endsection