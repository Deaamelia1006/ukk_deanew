<div class="content-wrapper">
    <div class="container-fluid">
        <h2 class="mb-3">📚 Daftar Buku</h2>
        
        <!-- Search -->
        <form class="mb-4" method="get" action="<?= base_url('user/buku') ?>">
            <div class="input-group">
                <input id="search-q" type="text" name="q" value="<?= $this->input->get('q') ?>" class="form-control" placeholder="Cari judul, pengarang, atau penerbit...">
                <div class="input-group-append">
                    <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i> Cari</button>
                </div>
            </div>
        </form>
        
        <!-- Grid Buku -->
        <div class="row" id="booksGrid">
            <?php if (!empty($buku)): ?>
                <?php foreach ($buku as $b): ?>
                    <div class="col-md-4 col-sm-6 mb-4">
                        <div class="card h-100 shadow-sm">
                            <!-- 🔴 TAMBAH GAMBAR DI SINI 🔴 -->
                            <?php if(isset($b->gambar) && $b->gambar != 'default.jpg' && !empty($b->gambar)): ?>
                                <img src="<?= base_url('uploads/gambar/' . $b->gambar) ?>" 
                                     class="card-img-top" 
                                     alt="<?= $b->judul ?>"
                                     style="height: 180px; object-fit: cover; border-radius: 10px 10px 0 0;">
                            <?php else: ?>
                                <div style="height: 180px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 10px 10px 0 0; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-book-open fa-4x" style="color: white;"></i>
                                </div>
                            <?php endif; ?>
                            
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title text-primary"><?= $b->judul ?></h5>
                                <p class="card-text text-muted small">
                                    <i class="fas fa-user"></i> <?= $b->pengarang ?><br>
                                    <i class="fas fa-building"></i> <?= $b->penerbit ?><br>
                                    <i class="fas fa-calendar"></i> <?= $b->tahun_terbit ?>
                                </p>
                                
                                <!-- Stok -->
                                <?php if ($b->stok > 0): ?>
                                    <span class="badge bg-success mb-2" style="width: fit-content;">✅ <?= $b->stok ?> Tersedia</span>
                                <?php else: ?>
                                    <span class="badge bg-danger mb-2" style="width: fit-content;">❌ Stok Habis</span>
                                <?php endif; ?>
                                
                                <!-- Rating -->
                                <div class="mb-2">
                                    <?php
                                    $this->load->model('M_rating');
                                    $avg = $this->M_rating->avg_for_book($b->id_buku);
                                    $rounded = $avg->avg_rating ? round($avg->avg_rating, 1) : null;
                                    ?>
                                    <?php if ($rounded): ?>
                                        <span class="text-warning">
                                            <?php for($i=1; $i<=5; $i++): ?>
                                                <?= $i <= $rounded ? '⭐' : '☆' ?>
                                            <?php endfor; ?>
                                            (<?= $avg->count ?>)
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">⭐ Belum ada rating</span>
                                    <?php endif; ?>
                                </div>
                                
                                <!-- Tombol Aksi -->
                                <div class="mt-auto">
                                    <div class="btn-group w-100 mb-2">
                                        <?php if ($b->stok > 0): ?>
                                            <a href="<?= base_url('user/ajukan_peminjaman?buku=' . $b->id_buku) ?>" class="btn btn-primary btn-sm">
                                                <i class="fas fa-book"></i> Pinjam
                                            </a>
                                        <?php else: ?>
                                            <button class="btn btn-secondary btn-sm" disabled>Stok Habis</button>
                                        <?php endif; ?>
                                        <a href="<?= base_url('user/detail/' . $b->id_buku) ?>" class="btn btn-outline-secondary btn-sm">
                                            <i class="fas fa-info-circle"></i> Detail
                                        </a>
                                    </div>
                                    <div class="btn-group w-100">
                                        <a href="<?= base_url('user/favorit/' . $b->id_buku) ?>" class="btn btn-outline-danger btn-sm">
                                            <i class="fas fa-heart"></i> Favorit
                                        </a>
                                        <button type="button" class="btn btn-outline-warning btn-sm" data-toggle="modal" data-target="#ratingModal<?= $b->id_buku ?>">
                                            <i class="fas fa-star"></i> Rating
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Modal Rating -->
                    <div class="modal fade" id="ratingModal<?= $b->id_buku ?>" tabindex="-1">
                        <div class="modal-dialog modal-sm">
                            <div class="modal-content">
                                <form action="<?= base_url('user/rating/' . $b->id_buku) ?>" method="post">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Rating: <?= $b->judul ?></h5>
                                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                                    </div>
                                    <div class="modal-body">
                                        <select name="rating" class="form-control" required>
                                            <option value="">Pilih Rating</option>
                                            <option>1</option><option>2</option><option>3</option><option>4</option><option>5</option>
                                        </select>
                                        <textarea name="komentar" class="form-control mt-2" placeholder="Komentar (opsional)"></textarea>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="submit" class="btn btn-primary">Kirim</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info">Belum ada buku tersedia.</div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.card {
    transition: transform 0.2s;
    overflow: hidden;
    border-radius: 12px;
}
.card:hover {
    transform: translateY(-5px);
}
.btn-group .btn {
    font-size: 12px;
}
.card-img-top {
    border-radius: 12px 12px 0 0;
}
</style>
