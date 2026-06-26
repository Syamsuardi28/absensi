<?php if (isset($_SESSION['user_id'])): ?>
        </main>
    </div>
    <!-- /#page-content-wrapper -->
</div>
<!-- /#wrapper -->
<?php endif; ?>

<!-- jQuery (Required for DataTables) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/dataTables.bootstrap5.min.js"></script>

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.all.min.js"></script>

<!-- Lucide Icons -->
<script src="https://unpkg.com/lucide@latest"></script>

<!-- Custom JS -->
<script src="<?= BASEURL ?>/assets/js/main.js?v=<?= time() ?>"></script>

<!-- Flash Alerts using SweetAlert2 -->
<?php 
$flash = Session::getFlash();
if ($flash):
?>
<script>
    Swal.fire({
        icon: '<?= $flash['type'] ?>', // success, error, warning, info
        title: '<?= htmlspecialchars($flash['title'], ENT_QUOTES, 'UTF-8') ?>',
        text: '<?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>',
        confirmButtonColor: '#6C5CE7'
    });
</script>
<?php endif; ?>

<script>
    // Initialize Lucide Icons
    lucide.createIcons();
</script>

</body>
</html>
