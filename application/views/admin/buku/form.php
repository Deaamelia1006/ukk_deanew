<div class="content-wrapper">
    <div class="container-fluid">
        <h2 class="mb-4"><?= isset($buku) ? 'Edit Buku' : 'Tambah Buku' ?></h2>

        <div class="card">
            <div class="card-body">
                <?php $action = isset($buku) ? site_url('admin/edit_buku/' . $buku->id_buku) : site_url('admin/tambah_buku'); ?>
                <form action="<?= $action ?>" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Judul Buku</label>
                        <input type="text" name="judul" class="form-control" value="<?= isset($buku) ? $buku->judul : '' ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi Buku</label>
                        <textarea name="deskripsi" class="form-control" rows="4" placeholder="Masukkan deskripsi atau sinopsis buku..."><?= isset($buku) ? $buku->deskripsi : '' ?></textarea>
                        <small class="form-text text-muted">Deskripsi buku akan ditampilkan di halaman detail buku</small>
                    </div>
                    <div class="form-group">
                        <label>Pengarang</label>
                        <input type="text" name="pengarang" class="form-control" value="<?= isset($buku) ? $buku->pengarang : '' ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Penerbit</label>
                        <input type="text" name="penerbit" class="form-control" value="<?= isset($buku) ? $buku->penerbit : '' ?>" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tahun Terbit</label>
                                <input type="number" name="tahun_terbit" class="form-control" value="<?= isset($buku) ? $buku->tahun_terbit : '' ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Stok</label>
                                <input type="number" name="stok" class="form-control" value="<?= isset($buku) ? $buku->stok : '' ?>" required>
                            </div>
                        </div>
                    </div>
                    
                    <!-- 🔴 TAMBAH UPLOAD GAMBAR DI SINI 🔴 -->
                    <div class="form-group">
                        <label>🖼️ Upload Gambar Buku (opsional)</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                        <small class="form-text text-muted">Format: JPG, PNG, JPEG. Maksimal 2MB</small>
                        <?php if(isset($buku) && !empty($buku->gambar) && $buku->gambar != 'default.jpg'): ?>
                            <div class="mt-2">
                                <img src="<?= base_url('uploads/gambar/' . $buku->gambar) ?>" 
                                     alt="Gambar Buku" 
                                     style="max-width: 100px; border-radius: 8px;">
                                <br>
                                <small class="text-muted">Gambar saat ini</small>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Upload PDF -->
                    <div class="form-group">
                        <label>📄 Upload File PDF (opsional)</label>
                        <input type="file" name="pdf_file" class="form-control" accept=".pdf">
                        <small class="form-text text-muted">Ukuran maksimal 5MB, format PDF</small>
                        <?php if(isset($meta) && !empty($meta->pdf_url)): ?>
                            <div class="mt-2">
                                <a href="<?= base_url('uploads/pdf/' . $meta->pdf_url) ?>" target="_blank" class="btn btn-sm btn-info">
                                    <i class="fas fa-file-pdf"></i> Lihat PDF Saat Ini
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label>ISBN (opsional)</label>
                        <input type="text" name="isbn" class="form-control" value="<?= isset($meta) ? $meta->isbn : '' ?>" placeholder="978XXXXXXXXXX">
                    </div>
                    <div class="form-group form-check">
                        <input type="checkbox" name="segera_hadir" id="segera_hadir" class="form-check-input" <?= (isset($meta) && $meta->segera_hadir) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="segera_hadir">Tandai sebagai Segera Hadir</label>
                    </div>

                    <button type="submit" class="btn btn-success">Simpan</button>
                    <a href="<?= site_url('admin/buku') ?>" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
