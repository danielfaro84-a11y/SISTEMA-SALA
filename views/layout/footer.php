</div>
<footer class="bg-white border-top py-2">
  <div class="container text-center small text-muted">&copy; <?php echo date('Y'); ?> UNINASSAU - Sistema de Salas. Todos os direitos reservados.</div>
</footer>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
window.APP_CONFIG = {
  baseUrl: <?php echo json_encode(BASE_URL, JSON_UNESCAPED_UNICODE); ?>,
  // Token usado por formulários/fetch para validação CSRF no backend.
  csrfToken: <?php echo json_encode(csrf_token(), JSON_UNESCAPED_UNICODE); ?>,
  roomEndNotificationsEnabled: <?php echo isset($_SESSION['id']) ? 'true' : 'false'; ?>,
  currentUserId: <?php echo json_encode((int) ($_SESSION['id'] ?? 0)); ?>
};
</script>
<script src="<?php echo BASE_URL; ?>assets/js/app.js"></script>
</body>
</html>