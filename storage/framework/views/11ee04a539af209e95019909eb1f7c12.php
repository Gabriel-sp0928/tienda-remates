<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo $__env->yieldContent('title','Tienda Remates'); ?></title>

  <!-- Vite CSS & JS -->
  <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    :root{
      --bg:#0f1115;
      --card:#16181d;
      --muted:#9aa0aa;
      --accent:#7c3aed; /* morado */
      --accent-2:#5b21b6;
    }
    body{
      background: linear-gradient(180deg, var(--bg), #0b0c0f 120%);
      color: #e6eef8;
      font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
    }
    .navbar-dark .navbar-nav .nav-link { color: #cfd9ff; }
    .card-dark {
      background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
      border: 1px solid rgba(255,255,255,0.04);
      box-shadow: 0 6px 18px rgba(11,10,15,0.6);
    }
    .btn-accent {
      background: linear-gradient(90deg,var(--accent),var(--accent-2));
      border: none;
      color: #fff;
    }
    .badge-remate {
      background: linear-gradient(90deg,#ff416c,#ff4b2b);
      color: #fff;
      font-weight:600;
    }
    .form-control, .form-select {
      background: rgba(255,255,255,0.02);
      border: 1px solid rgba(255,255,255,0.06);
      color: #e6eef8;
    }
    a { text-decoration: none; }
    .table-dark-custom thead th {
      color: #cbd5ff;
      border-bottom:1px solid rgba(255,255,255,0.04);
    }
    footer { color: var(--muted); padding: 2rem 0; text-align:center; }
    .product-img { height:220px; object-fit:cover; border-bottom-left-radius: .5rem; border-bottom-right-radius: .5rem; }
    
    /* NAVBAR STICKY */
    nav.navbar { 
      position: sticky;
      top: 0;
      z-index: 1030;
    }
  </style>

  <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
  <?php echo $__env->make('partials.navbar-dark', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  
  <main>
    <?php echo $__env->make('partials.alerts', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->yieldContent('content'); ?>
  </main>

  <footer>
    <small>© <?php echo e(date('Y')); ?> Tienda Remates • Diseño oscuro premium</small>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <?php echo $__env->make('partials.admin-delete-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\tienda-remates\resources\views/layouts/app.blade.php ENDPATH**/ ?>