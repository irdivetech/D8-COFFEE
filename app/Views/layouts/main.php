<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <title><?= htmlspecialchars($title ?? 'DNEIGHTT COFFEE — Specialty Coffee & Slow Bar') ?></title>
  
  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  
  <!-- CSS -->
  <link rel="stylesheet" href="<?= \App\Helpers\Url::asset('css/bootstrap.min.css') ?>">
  <link rel="stylesheet" href="<?= \App\Helpers\Url::asset('css/bootstrap-icons.min.css') ?>">
  <link rel="stylesheet" href="<?= \App\Helpers\Url::asset('css/dneightt-style.css') ?>">
</head>
<body class="page-<?= htmlspecialchars($pageClass ?? 'main') ?>">

  <div class="d8-app-shell">
    <?= $content ?? '' ?>
  </div>

  <!-- Scripts -->
  <script src="<?= \App\Helpers\Url::asset('js/bootstrap.bundle.min.js') ?>"></script>
  <script src="<?= \App\Helpers\Url::asset('js/dneightt-app.js') ?>"></script>
</body>
</html>
