<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Session expired | AATech</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="d-flex align-items-center" style="min-height:100vh;background:#f6f8fb">
<div class="container text-center py-5">
    <i class="bi bi-hourglass-split text-warning" style="font-size:4rem"></i>
    <h1 class="mt-3" style="color:#0a1f44;font-weight:800">419</h1>
    <p class="text-muted">Your session has expired or the form token is invalid. Please go back and try again.</p>
    <a href="<?= e(url('/')) ?>" class="btn btn-primary">Return to homepage</a>
</div>
</body>
</html>
