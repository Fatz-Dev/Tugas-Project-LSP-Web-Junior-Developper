
<!-- HALAMAN KONTAK -->
<?php include 'layout/header.php'; ?>   

<!-- Hero Section -->
<section class="py-5 mt-5 hero-section">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center py-5">
                <h1 class="display-4 fw-bold mb-3 text-light">Hubungi Novatek</h1>
                <p class="lead text-light">Mari wujudkan transformasi digital berkelanjutan bersama kami</p>
            </div>
        </div>
    </div>
</section>

<!-- Contact Info Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center mb-5">
                <h2 class="display-5 fw-bold mb-3" style="color: #7b797e;">Informasi Kontak</h2>
                <p class="lead" style="color: #9990a6;">Tim ahli teknologi semikonduktor kami siap membantu kebutuhan inovasi Anda</p>
            </div>
        </div>
        <div class="row g-4 mb-5">
            <div class="col-md-6 col-lg-3">
                <div class="card text-center p-4 h-100 border-0 shadow-sm">
                    <div class="mb-3">
                        <i class="fas fa-map-marker-alt fa-3x" style="color: #9f7ee7;"></i>
                    </div>
                    <h5 style="color: #7b797e;">Alamat Kantor</h5>
                    <p class="mb-0" style="color: #9990a6;">Novatek Technology Center<br>Jl. Semikonduktor No. 123<br>Jakarta Selatan 12950</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card text-center p-4 h-100 border-0 shadow-sm">
                    <div class="mb-3">
                        <i class="fas fa-phone fa-3x" style="color: #9f7ee7;"></i>
                    </div>
                    <h5 style="color: #7b797e;">Telepon</h5>
                    <p class="mb-0" style="color: #9990a6;">+62 21 7890 1234<br>+62 21 7890 1235<br>(Sales & Support)</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card text-center p-4 h-100 border-0 shadow-sm">
                    <div class="mb-3">
                        <i class="fas fa-envelope fa-3x" style="color: #9f7ee7;"></i>
                    </div>
                    <h5 style="color: #7b797e;">Email</h5>
                    <p class="mb-0" style="color: #9990a6;">info@novatek.com<br>sales@novatek.com<br>support@novatek.com</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card text-center p-4 h-100 border-0 shadow-sm">
                    <div class="mb-3">
                        <i class="fas fa-clock fa-3x" style="color: #9f7ee7;"></i>
                    </div>
                    <h5 style="color: #7b797e;">Jam Operasional</h5>
                    <p class="mb-0" style="color: #9990a6;">Senin - Jumat: 08:00 - 18:00<br>Sabtu: 09:00 - 15:00<br>Support 24/7</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card border-0 shadow-lg">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <h3 style="color: #7b797e;">Kirim Pesan Kepada Kami</h3>
                            <p style="color: #9990a6;">Tim teknologi semikonduktor kami akan merespons dalam 24 jam</p>
                        </div>
                        <form>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nama" class="form-label" style="color: #7b797e;">Nama Lengkap *</label>
                                    <input type="text" class="form-control form-control-lg" id="nama" required style="border-color: #9990a6;">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="perusahaan" class="form-label" style="color: #7b797e;">Perusahaan</label>
                                    <input type="text" class="form-control form-control-lg" id="perusahaan" style="border-color: #9990a6;">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label" style="color: #7b797e;">Email *</label>
                                    <input type="email" class="form-control form-control-lg" id="email" required style="border-color: #9990a6;">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="telepon" class="form-label" style="color: #7b797e;">Nomor Telepon</label>
                                    <input type="tel" class="form-control form-control-lg" id="telepon" style="border-color: #9990a6;">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="kategori" class="form-label" style="color: #7b797e;">Kategori Inquiry</label>
                                <select class="form-select form-select-lg" id="kategori" style="border-color: #9990a6;">
                                    <option selected>Pilih kategori...</option>
                                    <option value="produk">Informasi Produk Semikonduktor</option>
                                    <option value="kerjasama">Kerjasama Bisnis</option>
                                    <option value="support">Technical Support</option>
                                    <option value="karir">Peluang Karir</option>
                                    <option value="media">Media & Press</option>
                                    <option value="lainnya">Lainnya</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="subjek" class="form-label" style="color: #7b797e;">Subjek *</label>
                                <input type="text" class="form-control form-control-lg" id="subjek" required style="border-color: #9990a6;">
                            </div>
                            <div class="mb-4">
                                <label for="pesan" class="form-label" style="color: #7b797e;">Pesan *</label>
                                <textarea class="form-control" id="pesan" rows="6" required style="border-color: #9990a6;" placeholder="Ceritakan kebutuhan teknologi semikonduktor Anda..."></textarea>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-lg text-light" style="background-color: #9f7ee7; border-color: #9f7ee7;">
                                    <i class="fas fa-paper-plane me-2"></i>Kirim Pesan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Departments Section -->
<section class="py-5" style="background-color: #fef6ff;">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center mb-5">
                <h2 class="display-5 fw-bold mb-3" style="color: #7b797e;">Departemen Khusus</h2>
                <p class="lead" style="color: #9990a6;">Hubungi langsung departemen yang sesuai dengan kebutuhan Anda</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="card text-center p-4 h-100 border-0 shadow-sm bg-white">
                    <div class="mb-3">
                        <i class="fas fa-microchip fa-3x" style="color: #9f7ee7;"></i>
                    </div>
                    <h5 style="color: #7b797e;">R&D Center</h5>
                    <p class="small mb-3" style="color: #9990a6;">Riset teknologi semikonduktor terdepan</p>
                    <p class="small mb-0"><strong>research@novatek.com</strong></p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card text-center p-4 h-100 border-0 shadow-sm bg-white">
                    <div class="mb-3">
                        <i class="fas fa-handshake fa-3x" style="color: #9f7ee7;"></i>
                    </div>
                    <h5 style="color: #7b797e;">Partnership</h5>
                    <p class="small mb-3" style="color: #9990a6;">Kemitraan strategis global</p>
                    <p class="small mb-0"><strong>partnership@novatek.com</strong></p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4">
                <div class="card text-center p-4 h-100 border-0 shadow-sm bg-white">
                    <div class="mb-3">
                        <i class="fas fa-users fa-3x" style="color: #9f7ee7;"></i>
                    </div>
                    <h5 style="color: #7b797e;">Human Resources</h5>
                    <p class="small mb-3" style="color: #9990a6;">Bergabung dengan tim inovator</p>
                    <p class="small mb-0"><strong>careers@novatek.com</strong></p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'layout/footer.php'; ?>
