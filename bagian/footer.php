<footer class="bg-dark text-white pt-4 pb-3 mt-5">
  <div class="container">
    <div class="row">
      <!-- Kolom 1: Tentang -->
      <div class="col-md-3 mb-3">
        <h5 class="fw-bold text-uppercase mb-2">
          <i class="bi bi-flower1 text-danger"></i> Toko Bunga
        </h5>
        <p class="text-light opacity-75 small mb-2">
          Menyediakan bunga segar, buket custom, dan hadiah spesial
          untuk setiap momen bahagia Anda.  
          Kami percaya setiap bunga membawa pesan cinta dan kebahagiaan 💐
        </p>
      </div>

      <!-- Kolom 2: Kontak -->
      <div class="col-md-3 mb-3">
        <h6 class="fw-bold text-uppercase mb-2">Kontak Kami</h6>
        <p class="mb-1 small"><i class="bi bi-geo-alt-fill text-danger me-2"></i>Jl. Mawar Indah No. 12, Subang</p>
        <p class="mb-1 small"><i class="bi bi-telephone-fill text-danger me-2"></i>+62 853-5118-1824</p>
        <p class="mb-1 small"><i class="bi bi-envelope-fill text-danger me-2"></i>tokobunga@gmail.com</p>
        <p class="mb-0 small"><i class="bi bi-clock-fill text-danger me-2"></i>Buka: 08.00–21.00 WIB</p>
      </div>

      <!-- Kolom 3: Informasi & Layanan -->
      <div class="col-md-3 mb-3">
        <h6 class="fw-bold text-uppercase mb-2">Informasi & Layanan</h6>
        <ul class="list-unstyled opacity-75 small mb-0">
          <li><a href="informasi/tentang.html" class="text-white text-decoration-none">Tentang Kami</a></li>
          <li><a href="katalog.php" class="text-white text-decoration-none">Katalog Bunga</a></li>
          <li><a href="informasi/pemesanan.html" class="text-white text-decoration-none">Cara Pemesanan</a></li>
          <li><a href="informasi/privasi.html" class="text-white text-decoration-none">Kebijakan Privasi</a></li>
          <li><a href="informasi/syarat.html" class="text-white text-decoration-none">Syarat & Ketentuan</a></li>
        </ul>
      </div>

      <!-- Kolom 4: Sosial Media -->
      <div class="col-md-3 mb-3 text-md-start text-center">
        <h6 class="fw-bold text-uppercase mb-2">Ikuti Kami</h6>
        <a href="https://www.facebook.com/fuzi.isnaini.1?mibextid=ZbWKwL" class="text-white fs-6 me-3 social-link"><i class="bi bi-facebook"></i></a>
        <a href="https://www.instagram.com/itsaboutt_meechill?igsh=azFnbDRjdnQ3dDhq" class="text-white fs-6 me-3 social-link"><i class="bi bi-instagram"></i></a>
        <a href="https://x.com" class="text-white fs-6 me-3 social-link"><i class="bi bi-twitter"></i></a>
        <a href="https://whatsapp.com" class="text-white fs-6 social-link"><i class="bi bi-whatsapp"></i></a>
      </div>
    </div>

    <hr class="border-light my-3 opacity-50">

    <!-- Copyright -->
    <div class="text-center small opacity-75">
      <p class="mb-0">
        &copy; <span id="year"></span> <strong>Toko Bunga</strong>. Semua hak dilindungi.  
        Dibuat dengan <i class="bi bi-heart-fill text-danger"></i> di Subang.
      </p>
    </div>
  </div>
</footer>

<!-- Style tambahan -->
<style>
  footer {
    font-family: "Poppins", sans-serif;
    letter-spacing: 0.3px;
    font-size: 0.9rem;
  }

  footer p,
  footer ul li {
    margin-bottom: 0.3rem;
  }

  .social-link {
    transition: color 0.3s ease;
  }

  .social-link:hover {
    color: #ff69b4 !important;
  }

  footer ul li a:hover {
    text-decoration: underline;
    color: #ff69b4 !important;
  }
</style>

<!-- Bootstrap + Icon -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Auto Tahun -->
<script>
  document.getElementById("year").textContent = new Date().getFullYear();
</script>
</body>
</html>
