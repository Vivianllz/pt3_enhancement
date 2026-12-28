<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Keycap Store</title>
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100">
            <div class="col-11 col-sm-8 col-md-5 col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-body p-4">

                        <h4 class="text-center mb-1">Keycap Store</h4>
                        <p class="text-center text-muted mb-4">Staff Login</p>

                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
                        <?php endif; ?>

                        <form action="<?= BASE_URL ?>authcontroller/login" method="post">
                            <div class="mb-3">
                                <label for="staff_num" class="form-label">Staff ID</label>
                                <input type="text" class="form-control" id="staff_num" name="staff_num" placeholder="e.g. S011" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>
                            <div class="cf-turnstile mb-3" data-sitekey="<?= TURNSTILE_SITE_KEY ?>"></div>
                            <button type="submit" class="btn btn-primary w-100">Login</button>
                        </form>

                        <p class="text-center mt-3 mb-0">
                            <a href="<?= BASE_URL ?>" class="text-decoration-none small">Back to Home</a>
                        </p>

                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>