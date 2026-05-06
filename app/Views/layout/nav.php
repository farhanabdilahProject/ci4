<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
    .navbar-custom {
        background: #003566; /* Warna biru navy senada dengan Hero Section */
        padding: 0.8rem 1rem;
    }
    .navbar-brand img {
        height: 40px;
        margin-right: 12px;
        filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
    }
    .nav-link {
        font-weight: 500;
        color: rgba(255,255,255,0.8) !important;
        margin: 0 5px;
        transition: all 0.3s;
    }
    .nav-link:hover, .nav-link.active {
        color: #ffc300 !important; /* Warna kuning emas UTM saat hover */
    }
    .btn-logout {
        background: rgba(255, 255, 255, 0.1);
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 50px;
        padding: 6px 20px;
        font-size: 0.9rem;
        font-weight: 600;
        transition: all 0.3s;
    }
    .btn-logout:hover {
        background: #dc3545; /* Berubah jadi merah saat ingin logout */
        border-color: #dc3545;
        color: white;
        transform: scale(1.05);
    }
    .user-profile {
        color: white;
        font-size: 0.9rem;
        margin-right: 15px;
        padding-right: 15px;
        border-right: 1px solid rgba(255,255,255,0.2);
    }
</style>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom shadow-sm">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="/">
            <img src="/utm.jpg" alt="Logo UTM">
            <div class="d-none d-sm-block">
                <span class="fw-bold d-block" style="line-height: 1.2;">SIAKAD</span>
                <span class="small fw-normal" style="font-size: 0.7rem; letter-spacing: 1px;">UTM JAKARTA</span>
            </div>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    <a class="nav-link <?= (url_is('/') ? 'active' : '') ?>" href="/">
                        <i class="fas fa-home me-1"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= (url_is('/students*') ? 'active' : '') ?>" href="/students">
                        <i class="fas fa-users me-1"></i> Mahasiswa
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= (url_is('/major*') ? 'active' : '') ?>" href="/major">
                        <i class="fas fa-university me-1"></i> Jurusan
                    </a>
                </li>
            </ul>

            <div class="d-flex align-items-center">
                <div class="user-profile d-none d-lg-block">
                    <i class="fas fa-user-circle me-1 text-warning"></i>
                    <span>Farhan Abdilah</span>
                </div>
                <a href="/logout" class="btn btn-logout" onclick="return confirm('Farhan, yakin ingin keluar sistem?')">
                    <i class="fas fa-sign-out-alt me-1"></i> Logout
                </a>
            </div>
        </div>
    </div>
</nav>