<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="mb-0 fw-bold text-primary">Tulis Berita Baru</h5>
                </div>
                <div class="card-body p-4">
                    <form action="proses_berita.php?aksi=tambah" method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Judul Artikel</label>
                            <input type="text" name="judul" class="form-control" placeholder="Masukkan judul berita yang menarik..." required>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold">Konten Berita</label>
                            <textarea name="isi" class="form-control" rows="10" placeholder="Tuliskan isi berita secara lengkap di sini..." required></textarea>
                            <div class="form-text">Gunakan bahasa yang mudah dimengerti.</div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 border-top pt-4">
                            <a href="index.php?page=berita" class="btn btn-light px-4">Batal</a>
                            <button type="submit" class="btn btn-primary px-4">Terbitkan Sekarang</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>