<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<!-- Chart.js untuk Grafik & Animate.css untuk efek masuk -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

<style>
    .glass-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }
    .hover-up:hover {
        transform: translateY(-8px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
    }
    .icon-box {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }
    #digital-clock {
        font-family: 'Monaco', 'Consolas', monospace;
        letter-spacing: 1px;
    }
</style>

<div class="container py-4 animate__animated animate__fadeIn">
    <!-- Header: Greeting & Real-time Clock -->
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h2 class="fw-bold mb-0">Dashboard Overview</h2>
            <p class="text-muted mb-0">Selamat datang kembali, <span class="text-primary fw-bold">Farhan Abdilah</span>!</p>
        </div>
        <div class="text-end d-none d-md-block">
            <div id="digital-clock" class="badge bg-light text-primary border px-3 py-2 rounded-pill fs-6 shadow-sm">
                <!-- Waktu akan muncul di sini via JS -->
            </div>
        </div>
    </div>

    <!-- Row 1: Statistik Utama -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="glass-card p-3 shadow-sm hover-up border-start border-4 border-primary">
                <div class="d-flex align-items-center">
                    <div class="icon-box bg-primary bg-opacity-10 text-primary me-3">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0"><?= $total_mhs; ?></h4>
                        <small class="text-muted">Mahasiswa</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="glass-card p-3 shadow-sm hover-up border-start border-4 border-success">
                <div class="d-flex align-items-center">
                    <div class="icon-box bg-success bg-opacity-10 text-success me-3">
                        <i class="fas fa-book"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0">6</h4>
                        <small class="text-muted">Program Studi</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="glass-card p-3 shadow-sm hover-up border-start border-4 border-warning">
                <div class="d-flex align-items-center">
                    <div class="icon-box bg-warning bg-opacity-10 text-warning me-3">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0">12</h4>
                        <small class="text-muted">Kelas Aktif</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="glass-card p-3 shadow-sm hover-up border-start border-4 border-danger">
                <div class="d-flex align-items-center">
                    <div class="icon-box bg-danger bg-opacity-10 text-danger me-3">
                        <i class="fas fa-server"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0">Online</h4>
                        <small class="text-muted">Status Server</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 2: Hero Banner (DENGAN TOMBOL AKTIF) -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="p-5 text-white shadow-lg position-relative overflow-hidden" 
                 style="background: linear-gradient(135deg, #003566 0%, #001d3d 100%); border-radius: 25px;">
                <!-- Watermark Logo -->
                <img src="/utm.jpg" style="position: absolute; right: -30px; top: -30px; width: 250px; opacity: 0.1; filter: grayscale(1);" alt="">
                
                <div class="position-relative" style="z-index: 2;">
                    <span class="badge bg-warning text-dark mb-3 px-3 py-2 rounded-pill fw-bold">Update v2.1</span>
                    <h1 class="display-6 fw-bold">Sistem Informasi Akademik Terpadu</h1>
                    <p class="lead opacity-75 mb-4">Kelola data mahasiswa dan program studi Universitas Teknologi Muhammadiyah Jakarta dengan antarmuka modern.</p>
                    <!-- Tombol Eksplorasi Data Sekarang Aktif ke /students -->
                    <a href="/students" class="btn btn-warning btn-lg rounded-pill px-5 fw-bold shadow-sm">
                        <i class="fas fa-search me-2"></i> Eksplorasi Data
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 3: Log Aktivitas & Progress -->
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="glass-card shadow-sm overflow-hidden">
                <div class="p-4 border-bottom bg-light d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Log Aktivitas Lab R304</h5>
                    <small class="text-muted">Lokasi: Lab Komputer R304</small>
                </div>
                <div class="list-group list-group-flush">
                    <!-- Tombol Input Maba Sekarang Aktif ke /students/create -->
                    <a href="/students/create" class="list-group-item list-group-item-action p-4 border-0 d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <div class="icon-box bg-primary bg-opacity-10 text-primary me-3">
                                <i class="fas fa-plus"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold">Input Mahasiswa Baru</h6>
                                <small class="text-muted">Farhan, klik di sini untuk tambah data mahasiswa baru.</small>
                            </div>
                        </div>
                        <span class="badge bg-light text-dark border rounded-pill">Baru saja</span>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="glass-card p-4 shadow-sm h-100">
                <h6 class="fw-bold mb-3">Persentase Kuota Mahasiswa</h6>
                <div class="progress mb-3" style="height: 12px; border-radius: 50px;">
                    <div class="progress-bar bg-warning progress-bar-striped progress-bar-animated" 
                         role="progressbar" style="width: 75%"></div>
                </div>
                <div class="d-flex justify-content-between small">
                    <span class="text-muted">Terisi: 75 Mahasiswa</span>
                    <span class="fw-bold text-primary">Kapasitas: 100</span>
                </div>
                <hr>
                <div class="bg-light p-3 rounded-3 mt-3">
                    <p class="small text-muted mb-0">
                        <i class="fas fa-info-circle text-info me-1"></i> 
                        Sistem mencatat peningkatan input data sebesar 15% minggu ini.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Fungsi Jam Digital Real-time
    function updateClock() {
        const now = new Date();
        const options = { day: 'numeric', month: 'short', year: 'numeric' };
        const dateStr = now.toLocaleDateString('id-ID', options);
        const timeStr = now.toLocaleTimeString('id-ID', { hour12: false });
        
        document.getElementById('digital-clock').innerHTML = 
            `<i class="far fa-calendar-alt me-2"></i> ${dateStr} | <i class="far fa-clock me-1"></i> ${timeStr}`;
    }
    setInterval(updateClock, 1000);
    updateClock();
</script>

<?= $this->endSection() ?>