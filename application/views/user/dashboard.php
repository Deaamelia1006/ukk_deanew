<div class="content-wrapper">
    <div class="container-fluid">
        <h1 class="mb-4">Selamat Datang, <?= $this->session->userdata('nama') ?>!</h1>
        
        <?php if($this->session->flashdata('success')): ?>
            <div class="alert alert-success">
                <?= $this->session->flashdata('success') ?>
            </div>
        <?php endif; ?>

        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <h3><?= $total_buku ?></h3>
                        <p class="mb-0">Total Buku Tersedia</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h3><?= $total_pinjaman ?></h3>
                        <p class="mb-0">Total Peminjaman Saya</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Peminjaman Aktif</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($peminjaman_aktif)): ?>
                    <div class="list-group">
                        <?php foreach (array_slice($peminjaman_aktif, 0, 3) as $p): ?>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1"><?= $p->judul_buku ?></h6>
                                    <small class="text-muted">Pinjam: <?= $p->tanggal_pinjam ?></small>
                                </div>
                                <div>
                                    <?php if ($p->status_pengembalian == 'dikembalikan'): ?>
                                        <span class="badge bg-success">Dikembalikan</span>
                                    <?php elseif ($p->status_pengembalian == 'dipinjam'): ?>
                                        <span class="badge bg-warning">Dipinjam</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary"><?= ucfirst($p->status_pengembalian) ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <a href="<?= base_url('user/peminjaman') ?>" class="btn btn-primary mt-3">Lihat Semua</a>
                <?php else: ?>
                    <p class="text-muted">Belum ada peminjaman. <a href="<?= base_url('user/ajukan_peminjaman') ?>">Ajukan peminjaman sekarang</a></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
