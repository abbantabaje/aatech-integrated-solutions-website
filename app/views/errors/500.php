<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Something went wrong | AATech</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="d-flex align-items-center" style="min-height:100vh;background:#f6f8fb">
<div class="container text-center py-5">
    <i class="bi bi-exclamation-triangle text-danger" style="font-size:4rem"></i>
    <h1 class="mt-3" style="color:#0a1f44;font-weight:800">500</h1>
    <p class="text-muted">Something went wrong on our side. Please try again shortly.</p>
    <a href="<?= e(url('/')) ?>" class="btn btn-primary">Return to homepage</a>
</div>
</body>
</html>
