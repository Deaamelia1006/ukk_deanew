<div class="content-wrapper">
    <div class="container-fluid">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="mb-2">Dashboard Admin</h1>
                <p class="text-muted">Selamat datang, <?= $this->session->userdata('nama') ?>!</p>
            </div>
        </div>
        
        <!-- Alert Peminjaman Terlambat -->
        <?php if(isset($peminjaman_terlambat) && $peminjaman_terlambat > 0): ?>
        <div class="row mb-4">
            <div class="col-12">
                <div class="alert alert-danger alert-dismissible fade show" role="alert" style="border-left: 5px solid #dc3545;">
                    <i class="fas fa-bell fa-lg mr-2"></i>
                    <strong>⚠️ PERINGATAN PENTING!</strong>
                    Ada <strong><?= $peminjaman_terlambat ?></strong> peminjaman yang sudah LEWAT BATAS WAKTU pengembalian!
                    <a href="<?= base_url('admin/peminjaman') ?>" class="alert-link ml-2">👉 Lihat Detail & Tindak Lanjuti</a>
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Statistik Cards -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card bg-primary text-white h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h2 class="mb-0"><?= isset($total_buku) ? (int) $total_buku : 0 ?></h2>
                                <p class="mb-0">Total Buku</p>
                            </div>
                            <i class="fas fa-book fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card bg-success text-white h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h2 class="mb-0"><?= isset($total_peminjaman) ? (int) $total_peminjaman : 0 ?></h2>
                                <p class="mb-0">Total Peminjaman</p>
                            </div>
                            <i class="fas fa-exchange-alt fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card bg-warning text-dark h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h2 class="mb-0"><?= isset($total_user) ? (int) $total_user : 0 ?></h2>
                                <p class="mb-0">User Terdaftar</p>
                            </div>
                            <i class="fas fa-users fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card bg-danger text-white h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h2 class="mb-0"><?= isset($peminjaman_aktif) ? (int) $peminjaman_aktif : 0 ?></h2>
                                <p class="mb-0">Sedang Dipinjam</p>
                            </div>
                            <i class="fas fa-clock fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Row 2 -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card bg-info text-white h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h2 class="mb-0"><?= isset($total_messages) ? (int) $total_messages : 0 ?></h2>
                                <p class="mb-0">Pesan Masuk</p>
                                <?php if(isset($unread_messages) && $unread_messages > 0): ?>
                                    <small class="badge badge-light mt-1"><?= $unread_messages ?> belum dibaca</small>
                                <?php endif; ?>
                            </div>
                            <i class="fas fa-envelope fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-xl-3 col-md-6 mb-3">
                <div class="card bg-dark text-white h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h2 class="mb-0"><?= isset($peminjaman_terlambat) ? (int) $peminjaman_terlambat : 0 ?></h2>
                                <p class="mb-0">Peminjaman Terlambat</p>
                            </div>
                            <i class="fas fa-exclamation-triangle fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Pengingat -->
        <?php if(isset($peminjaman_terlambat) && $peminjaman_terlambat > 0): ?>
        <div class="row">
            <div class="col-12">
                <div class="card border-warning">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0"><i class="fas fa-clock mr-2"></i> Pengingat: Peminjaman yang Perlu Tindak Lanjut</h5>
                    </div>
                    <div class="card-body">
                        <p>Ada <strong class="text-danger"><?= $peminjaman_terlambat ?></strong> peminjaman yang sudah melewati batas waktu pengembalian.</p>
                        <p class="text-muted">Segera hubungi peminjam untuk mengingatkan pengembalian buku agar tidak terjadi kehilangan.</p>
                        <a href="<?= base_url('admin/peminjaman') ?>" class="btn btn-warning">
                            <i class="fas fa-list mr-2"></i> Lihat Daftar Peminjaman Terlambat
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
.opacity-50 {
    opacity: 0.5;
}
.card {
    border: none;
    border-radius: 16px;
    transition: transform 0.2s;
}
.card:hover {
    transform: translateY(-5px);
}
.badge-light {
    background: rgba(255,255,255,0.3);
    color: white;
}
</style>
