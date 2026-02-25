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
.gov-subtitle{
  color:#64748b;
}
body.dark .gov-subtitle{ color:#cbd5e1; }

/* Reveal halus (instansi: subtle) */
.reveal{
  opacity:0;
  transform: translateY(12px);
  transition: opacity var(--dur) var(--ease), transform var(--dur) var(--ease);
}
.reveal.in{ opacity:1; transform: translateY(0); }

/* Card lebih formal */
.gov-card{
  border-radius:18px;
  border:1px solid rgba(0,0,0,.08);
  background: rgba(255,255,255,.92);
  box-shadow: var(--shadow);
  padding:18px;
}
body.dark .gov-card{
  background: rgba(30,41,59,.92);
  border:1px solid rgba(255,255,255,.10);
  box-shadow: var(--shadowDark);
}

/* KPI */
.kpi-title{
  font-size:13px;
  font-weight:700;
  color:#334155;
  margin-bottom:8px;
  letter-spacing:.2px;
}
body.dark .kpi-title{ color:#f1f5f9; }

.kpi-value{
  font-weight:800;
  font-variant-numeric: tabular-nums;
  letter-spacing:.2px;
  margin:0;
}
.kpi-note{
  font-size:12px;
  color:#64748b;
}
body.dark .kpi-note{ color:#cbd5e1; }

/* Progress: rapi + halus */
.progress{
  height:12px;
  border-radius:999px;
  overflow:hidden;
  background: rgba(100,116,139,.18);
}
body.dark .progress{ background: rgba(255,255,255,.08); }

.progress-bar{
  width:0%;
  border-radius:999px;
  transition: width var(--dur2) var(--ease);
}
.progress-wrap.in .progress-bar{
  width: var(--w, 0%);
}

/* Activity list */
.activity-item{
  padding:10px 0;
  border-bottom:1px solid rgba(0,0,0,.08);
}
body.dark .activity-item{ border-color: rgba(255,255,255,.08); }
.activity-item:last-child{ border-bottom:none; }

/* Buttons */
.btn{
  transition: transform .15s var(--ease);
}
.btn:active{ transform: scale(.99); }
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
  <div class="col-md-3 reveal">
    <div class="gov-card">
      <div class="kpi-title">Total Personel</div>
      <h2 class="kpi-value" data-count="{{ (int)$totalPersonel }}">{{ $totalPersonel }}</h2>
      <div class="kpi-note">{{ $totalAdmin }} Admin aktif</div>
    </div>
  </div>

  <div class="col-md-3 reveal">
    <div class="gov-card">
      <div class="kpi-title">Total Barang</div>
      <h2 class="kpi-value" data-count="{{ (int)$totalBarang }}">{{ $totalBarang }}</h2>
      <div class="kpi-note">Inventaris terdaftar</div>
    </div>
  </div>

  <div class="col-md-3 reveal">
    <div class="gov-card">
      <div class="kpi-title">Permohonan Pending</div>
      <h2 class="kpi-value text-warning" data-count="{{ (int)$pending }}">{{ $pending }}</h2>
      <div class="kpi-note">Menunggu persetujuan</div>
    </div>
  </div>

  <div class="col-md-3 reveal">
    <div class="gov-card">
      <div class="kpi-title">Permohonan Ditolak</div>
      <h2 class="kpi-value text-danger" data-count="{{ (int)$ditolak }}">{{ $ditolak }}</h2>
      <div class="kpi-note">Total ditolak</div>
    </div>
  </div>
</div>

<!-- ============ RINGKASAN STATUS ============ -->
<div class="row g-4 mb-4">
  <div class="col-md-6 reveal">
    <div class="gov-card progress-wrap">
      <h6 class="fw-bold mb-3">Status Barang</h6>

      @php
        $wBaik = $totalBarang > 0 ? ($barangBaik/$totalBarang)*100 : 0;
        $wPinjam = $totalBarang > 0 ? ($barangDipinjam/$totalBarang)*100 : 0;
        $wRusak = $totalBarang > 0 ? ($barangRusak/$totalBarang)*100 : 0;
      @endphp

      <div class="mb-3">
        <div class="d-flex justify-content-between small mb-1">
          <span>Barang Baik</span>
          <span class="text-muted">{{ $barangBaik }}</span>
        </div>
        <div class="progress">
          <div class="progress-bar bg-success" style="--w: {{ $wBaik }}%"></div>
        </div>
      </div>

      <div class="mb-3">
        <div class="d-flex justify-content-between small mb-1">
          <span>Barang Dipinjam</span>
          <span class="text-muted">{{ $barangDipinjam }}</span>
        </div>
        <div class="progress">
          <div class="progress-bar bg-warning" style="--w: {{ $wPinjam }}%"></div>
        </div>
      </div>

      <div>
        <div class="d-flex justify-content-between small mb-1">
          <span>Barang Rusak</span>
          <span class="text-muted">{{ $barangRusak }}</span>
        </div>
        <div class="progress">
          <div class="progress-bar bg-danger" style="--w: {{ $wRusak }}%"></div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-6 reveal">
    <div class="gov-card progress-wrap">
      <h6 class="fw-bold mb-3">Status Permohonan</h6>

      @php
        $wSetuju = $totalPermohonan > 0 ? ($disetujui/$totalPermohonan)*100 : 0;
        $wPending = $totalPermohonan > 0 ? ($pending/$totalPermohonan)*100 : 0;
        $wTolak = $totalPermohonan > 0 ? ($ditolak/$totalPermohonan)*100 : 0;
      @endphp

      <div class="mb-3">
        <div class="d-flex justify-content-between small mb-1">
          <span>Disetujui</span>
          <span class="text-muted">{{ $disetujui }}</span>
        </div>
        <div class="progress">
          <div class="progress-bar bg-success" style="--w: {{ $wSetuju }}%"></div>
        </div>
      </div>

      <div class="mb-3">
        <div class="d-flex justify-content-between small mb-1">
          <span>Pending</span>
          <span class="text-muted">{{ $pending }}</span>
        </div>
        <div class="progress">
          <div class="progress-bar bg-warning" style="--w: {{ $wPending }}%"></div>
        </div>
      </div>

      <div>
        <div class="d-flex justify-content-between small mb-1">
          <span>Ditolak</span>
          <span class="text-muted">{{ $ditolak }}</span>
        </div>
        <div class="progress">
          <div class="progress-bar bg-danger" style="--w: {{ $wTolak }}%"></div>
        </div>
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

<script>
/* ============ Animasi Instansi: HALUS & TIDAK BERLEBIHAN ============ */
(function(){
  const reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const fmt = new Intl.NumberFormat('id-ID');

  // reveal + progress
  const revealEls = document.querySelectorAll('.reveal');
  const progressWraps = document.querySelectorAll('.progress-wrap');

  if(reduce){
    revealEls.forEach(el=>el.classList.add('in'));
    progressWraps.forEach(w=>w.classList.add('in'));
    document.querySelectorAll('[data-count]').forEach(el=>{
      const t = parseInt(el.getAttribute('data-count')||'0',10) || 0;
      el.textContent = fmt.format(t);
    });
    return;
  }

  // Reveal observer
  const io = new IntersectionObserver((entries)=>{
    entries.forEach(e=>{
      if(!e.isIntersecting) return;
      e.target.classList.add('in');
      io.unobserve(e.target);
    });
  }, {threshold: 0.15});

  revealEls.forEach((el,i)=>{
    el.style.transitionDelay = (i * 80) + 'ms'; // stagger kecil
    io.observe(el);
  });

  // Progress animate saat terlihat
  const io2 = new IntersectionObserver((entries)=>{
    entries.forEach(e=>{
      if(!e.isIntersecting) return;
      e.target.classList.add('in');
      io2.unobserve(e.target);
    });
  }, {threshold: 0.18});

  progressWraps.forEach(w=>io2.observe(w));

  // Count-up lembut (pelan)
  function easeOut(t){ return 1 - Math.pow(1 - t, 4); }

  const counted = new WeakSet();
  const io3 = new IntersectionObserver((entries)=>{
    entries.forEach(e=>{
      if(!e.isIntersecting) return;

      e.target.querySelectorAll('[data-count]').forEach(el=>{
        if(counted.has(el)) return;
        counted.add(el);

        const target = parseInt(el.getAttribute('data-count')||'0',10) || 0;
        const dur = 1400;
        const start = performance.now();

        el.textContent = '0';

        function tick(now){
          const p = Math.min(1,(now-start)/dur);
          const val = Math.round(target * easeOut(p));
          el.textContent = fmt.format(val);
          if(p < 1) requestAnimationFrame(tick);
        }
        requestAnimationFrame(tick);
      });

      io3.unobserve(e.target);
    });
  }, {threshold: 0.2});

  // hitung di bagian KPI saja (row pertama)
  document.querySelectorAll('.row.g-4.mb-4').forEach(r=>io3.observe(r));
})();
</script>

@endsection