  <!-- ======= Footer ======= -->
  <footer id="footer">
      <div class="container">
          <h3></h3>
          <p>JamBuka : 10.00 - 20.00</p>
          <p>Alamat : Karangtengah RT 02 RW 05 (Area Pintu Mandala) Baturraden, Banyumas, Jawa Tengah, Indonesia 5315</p>
          <p>No Telepon : 082138666588</p>
          <div class="social-links">
              <a href="https://instagram.com/{{ $profil->instagram ?? '' }}" class="instagram" target="_blank">
                  <i class="bx bxl-instagram"></i>
              </a>

              <a href="https://tiktok.com/@{{ $profil-> tiktok ?? '' }}" class="tiktok" target="_blank">
                  <i class="bx bxl-tiktok"></i>
              </a>

          </div>
          <div class="copyright">

          </div>
      </div>
  </footer><!-- End Footer -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
          class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="{{ asset('assets/home/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assets/home/vendor/glightbox/js/glightbox.min.js') }}"></script>
  <script src="{{ asset('assets/home/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>
  <script src="{{ asset('assets/home/vendor/php-email-form/validate.js') }}"></script>
  <script src="{{ asset('assets/home/vendor/swiper/swiper-bundle.min.js') }}"></script>

  <!-- Template Main JS File -->
  <script src="{{ asset('assets/home/js/main.js') }}"></script>
  <script src="{{ asset('assets/home/select2/js/select2.full.min.js') }}"></script>
  <script>
      $(function() {
          //Initialize Select2 Elements
          $('.select2').select2();
          $('.select2bs4').select2({
              theme: 'bootstrap4'
          });
      });
  </script>
  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  </body>

  </html>
