<?php
/**
 * includes/footer.php
 * ---------------------------------------------------------------------------
 * Shared semantic <footer> + Bootstrap 5 JS Bundle + Custom JS script.
 * ---------------------------------------------------------------------------
 */
?>
  </main>

  <!-- Semantic Footer (Strict Black & White) -->
  <footer class="bg-black text-white border-top border-2 border-black py-5 mt-5">
    <div class="container">
      <div class="row gy-4 align-items-center">
        <div class="col-md-5">
          <div class="d-flex align-items-center gap-2 mb-2">
            <i class="bi bi-suit-diamond-fill"></i>
            <span class="font-serif fs-5 fw-bold">NOIR TABLE — Pop-Up Supper Club</span>
          </div>
          <p class="text-secondary small mb-0">
            An intimate rotating dinner experience celebrating monochrome plating, seasonal ingredients, and guest chefs.
          </p>
        </div>

        <div class="col-md-4">
          <h6 class="text-uppercase small fw-bold tracking-wider mb-2">Quick Links</h6>
          <div class="d-flex flex-wrap gap-3 small">
            <a href="index.php" class="text-white text-decoration-none">Home</a>
            <a href="menus.php" class="text-white text-decoration-none">Menus</a>
            <a href="chefs.php" class="text-white text-decoration-none">Chefs &amp; Photos</a>
            <a href="reserve.php" class="text-white text-decoration-none">Reserve Seat</a>
            <a href="admin.php" class="text-white text-decoration-none">Admin</a>
            <a href="presentation/slides.html" class="text-white text-decoration-none">Presentation</a>
          </div>
        </div>

        <div class="col-md-3 text-md-end small text-secondary">
          <div><i class="bi bi-code-slash me-1 text-white"></i> CET214 Web Programming</div>
          <div>Bootstrap 5 &bull; Tailwind &bull; PHP &bull; MySQL</div>
        </div>
      </div>
    </div>
  </footer>

  <!-- Bootstrap 5 JS Bundle (for navbar collapse, modals, and form components) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Custom Interactive JavaScript -->
  <script src="assets/js/main.js"></script>
</body>
</html>
