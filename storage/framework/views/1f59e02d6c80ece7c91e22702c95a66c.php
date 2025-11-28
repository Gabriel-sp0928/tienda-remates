<div class="modal fade" id="adminDeleteModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content bg-dark text-white">
      <div class="modal-header">
        <h5 class="modal-title">Confirmar eliminación</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p>¿Estás seguro de que deseas eliminar este producto? Esta acción no se puede deshacer.</p>
      </div>
      <div class="modal-footer">
        <form id="adminDeleteForm" method="POST" action="">
          <?php echo csrf_field(); ?>
          <?php echo method_field('DELETE'); ?>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-danger">Eliminar</button>
        </form>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      document.querySelectorAll('.admin-delete-trigger').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
          e.preventDefault();
          var url = this.getAttribute('data-delete-url');
          var form = document.getElementById('adminDeleteForm');
          if (form) {
            form.action = url;
            var modalEl = document.getElementById('adminDeleteModal');
            var modal = new bootstrap.Modal(modalEl);
            modal.show();
          }
        });
      });
    });
  </script>
</div>
<?php /**PATH C:\xampp\htdocs\tienda-remates\resources\views/partials/admin-delete-modal.blade.php ENDPATH**/ ?>