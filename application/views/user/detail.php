<div class="content-wrapper">
    <div class="container-fluid">
        <h2 class="mb-3"><?= $buku ? $buku->judul : 'Detail Buku' ?></h2>
        <?php if ($buku): ?>
            <div class="row">
                <div class="col-md-8">
                    <div class="card mb-3">
                        <div class="card-body">
                            <p><strong>Pengarang:</strong> <?= $buku->pengarang ?></p>
                            <p><strong>Penerbit:</strong> <?= $buku->penerbit ?></p>
                            <p><strong>Tahun:</strong> <?= $buku->tahun_terbit ?></p>
                            <?php if (!empty($meta->isbn)): ?>
                                <p><strong>ISBN:</strong> <?= $meta->isbn ?></p>
                            <?php endif; ?>
                            <?php if (!empty($buku->deskripsi)): ?>
                                <div class="mt-3">
                                    <p><strong>Deskripsi:</strong></p>
                                    <p class="text-muted"><?= nl2br(htmlspecialchars($buku->deskripsi)) ?></p>
                                </div>
                            <?php endif; ?>
                            
                            <!-- 🔴 TOMBOL BACA BUKU YANG DIPERBAIKI 🔴 -->
                            <div class="mt-3">
                                <?php if (!empty($meta->pdf_url)): ?>
                                    <a class="btn btn-success btn-md" href="<?= base_url('uploads/pdf/' . $meta->pdf_url) ?>" target="_blank">
                                        <i class="fas fa-book-open"></i> 📖 Baca Buku Sekarang
                                    </a>
                                <?php else: ?>
                                    <button class="btn btn-secondary btn-md" disabled>
                                        <i class="fas fa-times"></i> Belum ada versi digital
                                    </button>
                                <?php endif; ?>
                                <a class="btn btn-primary btn-md" href="<?= base_url('user/ajukan_peminjaman?buku='.$buku->id_buku) ?>">
                                    <i class="fas fa-exchange-alt"></i> Pinjam Buku
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="card-header">
                            <i class="fas fa-star"></i> Ulasan
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <?php if (!empty($avg->avg_rating)): ?>
                                    <span class="text-warning">
                                        <?php for($i=1; $i<=5; $i++): ?>
                                            <?= $i <= round($avg->avg_rating) ? '⭐' : '☆' ?>
                                        <?php endfor; ?>
                                        <?= round($avg->avg_rating,1) ?> (<?= $avg->count ?> ulasan)
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted">⭐ Belum ada rating</span>
                                <?php endif; ?>
                            </div>
                            
                            <?php if (!empty($ulasan)): ?>
                                <?php foreach ($ulasan as $u): ?>
                                    <div class="mb-3 pb-2 border-bottom">
                                        <div>
                                            <strong><i class="fas fa-user"></i> <?= $u->nama ?: 'Anonim' ?></strong>
                                            <span class="text-warning ml-2">
                                                <?php for($i=1; $i<=5; $i++): ?>
                                                    <?= $i <= (int)$u->rating ? '⭐' : '☆' ?>
                                                <?php endfor; ?>
                                            </span>
                                        </div>
                                        <?php if (!empty($u->komentar)): ?>
                                            <div class="mt-1"><?= htmlspecialchars($u->komentar, ENT_QUOTES, 'UTF-8') ?></div>
                                        <?php endif; ?>
                                        <small class="text-muted"><i class="fas fa-calendar"></i> <?= date('d/m/Y H:i', strtotime($u->created_at)) ?></small>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="text-muted">Belum ada ulasan. Jadilah yang pertama memberi ulasan!</p>
                            <?php endif; ?>
                            
                            <hr>
                            <form action="<?= base_url('user/rating/'.$buku->id_buku) ?>" method="post">
                                <div class="form-row align-items-center">
                                    <div class="col-auto">
                                        <select name="rating" class="form-control form-control-sm" required>
                                            <option value="">⭐ Rating</option>
                                            <option value="1">⭐ 1</option>
                                            <option value="2">⭐⭐ 2</option>
                                            <option value="3">⭐⭐⭐ 3</option>
                                            <option value="4">⭐⭐⭐⭐ 4</option>
                                            <option value="5">⭐⭐⭐⭐⭐ 5</option>
                                        </select>
                                    </div>
                                    <div class="col">
                                        <input type="text" name="komentar" class="form-control form-control-sm" placeholder="Komentar singkat (opsional)">
                                    </div>
                                    <div class="col-auto">
                                        <button class="btn btn-sm btn-success" type="submit">
                                            <i class="fas fa-paper-plane"></i> Kirim Ulasan
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <i class="fas fa-info-circle"></i> Informasi
                        </div>
                        <div class="card-body">
                            <?php if ($buku->stok > 0): ?>
                                <p><span class="badge badge-success">✅ <?= $buku->stok ?> Tersedia</span></p>
                            <?php else: ?>
                                <p><span class="badge badge-danger">❌ Stok Habis</span></p>
                            <?php endif; ?>
                            
                            <?php if (!empty($meta->segera_hadir)): ?>
                                <p><span class="badge badge-info"><i class="fas fa-clock"></i> Segera Hadir</span></p>
                            <?php endif; ?>
                            
                            <hr>
                            <small class="text-muted">
                                <i class="fas fa-calendar-alt"></i> Ditambahkan: <?= date('d/m/Y', strtotime($buku->created_at ?? date('Y-m-d'))) ?>
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle"></i> Buku tidak ditemukan.
            </div>
        <?php endif; ?>
    </div>
</div>
