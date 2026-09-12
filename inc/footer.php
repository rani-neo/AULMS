<?php
// inc/footer.php
?>
</main> <!-- end #main -->

<footer class="border-top mt-5 py-3 bg-light">
  <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">

    <!-- Copyright -->
    <p class="mb-1 mb-md-0 small text-muted">
      &copy; <?php echo date('Y'); ?> Australian University Library
    </p>

    <!-- Social icons -->
    <div class="d-flex align-items-center gap-2">

      <!-- Facebook -->
      <a href="https://facebook.com" target="_blank" aria-label="Facebook"
         class="d-inline-flex justify-content-center align-items-center rounded-circle"
         style="width:32px;height:32px;background:#1877f2;">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
             width="18" height="18" fill="white" aria-hidden="true">
          <path d="M22 12.07C22 6.48 17.52 2 11.93 2S2 6.48 2 12.07c0 5 3.66 9.13 8.44 9.93v-7.03H7.9v-2.9h2.54V9.83c0-2.5 1.49-3.89 3.77-3.89 1.09 0 2.24.2 2.24.2v2.47h-1.26c-1.24 0-1.63.77-1.63 1.56v1.87h2.78l-.44 2.9h-2.34V22c4.78-.8 8.44-4.93 8.44-9.93z"/>
        </svg>
      </a>

      <!-- Twitter (X) -->
      <a href="https://twitter.com" target="_blank" aria-label="Twitter"
         class="d-inline-flex justify-content-center align-items-center rounded-circle"
         style="width:32px;height:32px;background:#000000;">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
             width="18" height="18" fill="white" aria-hidden="true">
          <path d="M18.244 2H21.5l-7.42 8.5L22.5 22h-6.265l-5.02-6.455L5.5 22H2.243l7.92-9.07L1.5 2h6.358l4.54 5.885L18.244 2zm-2.19 17h1.79L8.06 4h-1.9l9.894 15z"/>
        </svg>
      </a>

    </div>
  </div>
</footer>

<!-- JS files -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="/AULMS/js/aulms.js"></script>

<?php
// Load user or admin JS based on context
if (isset($context) && $context === 'member'): ?>
  <!-- User-only JavaScript -->
<script src="/AULMS/User_dashboard/js/user.js"></script>

<?php elseif (isset($context) && in_array($context, ['admin', 'admin_books', 'admin_users'], true)): ?>
  <!-- Admin-only JavaScript -->
  <script src="/AULMS/Admin_dashboard/js/admin.js"></script>
<?php endif; ?>

</body>
</html>
