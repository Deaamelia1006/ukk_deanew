<style>
    .sidebar {
        width: 260px;
        background: linear-gradient(180deg, #2c3e50 0%, #1a252f 100%);
        color: white;
        position: fixed;
        left: 0;
        top: 0;
        bottom: 0;
        overflow-y: auto;
        z-index: 100;
    }
    
    .sidebar .sidebar-header {
        padding: 20px;
        text-align: center;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    
    .sidebar .sidebar-header h3 {
        margin: 0;
        font-size: 20px;
    }
    
    .sidebar .nav {
        padding: 20px 0;
    }
    
    .sidebar .nav-item {
        list-style: none;
    }
    
    .sidebar .nav-link {
        display: block;
        padding: 12px 20px;
        color: rgba(255,255,255,0.8);
        text-decoration: none;
        transition: all 0.3s;
    }
    
    .sidebar .nav-link:hover,
    .sidebar .nav-link.active {
        background: rgba(255,255,255,0.1);
        color: white;
        border-left: 3px solid #007bff;
    }
    
    .sidebar .nav-link i {
        width: 25px;
        margin-right: 10px;
    }
    
    /* Biar scroll halus */
    .sidebar::-webkit-scrollbar {
        width: 5px;
    }
    
    .sidebar::-webkit-scrollbar-track {
        background: #1a252f;
    }
    
    .sidebar::-webkit-scrollbar-thumb {
        background: #007bff;
        border-radius: 5px;
    }
</style>

<nav class="sidebar">
    <div class="sidebar-header">
        <h3><i class="fas fa-book-open"></i> Perpustakaan</h3>
    </div>
    
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link <?= ($this->uri->segment(2) == '' || $this->uri->segment(2) == 'dashboard') ? 'active' : '' ?>" href="<?= site_url('admin') ?>">
                <i class="fas fa-tachometer-alt"></i> Dashboard
                <?php if(isset($peminjaman_terlambat) && $peminjaman_terlambat > 0): ?>
                    <span class="badge bg-danger float-right"><?= $peminjaman_terlambat ?></span>
                <?php endif; ?>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $this->uri->segment(2) == 'buku' ? 'active' : '' ?>" href="<?= site_url('admin/buku') ?>">
                <i class="fas fa-book"></i> Data Buku
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $this->uri->segment(2) == 'peminjaman' ? 'active' : '' ?>" href="<?= site_url('admin/peminjaman') ?>">
                <i class="fas fa-exchange-alt"></i> Peminjaman
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $this->uri->segment(2) == 'messages' ? 'active' : '' ?>" href="<?= site_url('admin/messages') ?>">
                <i class="fas fa-envelope"></i> Pesan Masuk
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $this->uri->segment(2) == 'laporan' ? 'active' : '' ?>" href="<?= site_url('admin/laporan') ?>">
                <i class="fas fa-chart-line"></i> Laporan
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $this->uri->segment(2) == 'users' ? 'active' : '' ?>" href="<?= site_url('admin/users') ?>">
                <i class="fas fa-users"></i> Users
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link <?= $this->uri->segment(2) == 'status' ? 'active' : '' ?>" href="<?= site_url('admin/status') ?>">
                <i class="fas fa-cogs"></i> Status Sistem
            </a>
        </li>
        <li class="nav-item mt-4">
            <hr class="bg-secondary">
            <a class="nav-link" href="<?= site_url('auth/logout') ?>">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </li>
    </ul>
</nav>

<script>
    // Atur tinggi sidebar biar full
    document.querySelector('.sidebar').style.minHeight = window.innerHeight + 'px';
    window.addEventListener('resize', function() {
        document.querySelector('.sidebar').style.minHeight = window.innerHeight + 'px';
    });
</script>
