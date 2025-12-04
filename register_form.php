<?php
// /C:/xampp/htdocs/cns68-1/register_form.php
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Register</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body { background: #f8fafc; font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial; }
    .card { border-radius: 12px; }
    .form-title { letter-spacing: 0.2px; }
  </style>
</head>
<body>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
      <div class="card shadow-sm">
        <div class="card-body p-4 p-md-5">
          <h3 class="card-title mb-3 form-title">Create an account</h3>
          <p class="text-muted mb-4">Enter your details to register. Password must be at least 6 characters.</p>

          <form class="needs-validation" method="POST" action="register_save.php" novalidate autocomplete="off" id="registerForm">
            <div class="mb-3">
              <label for="username" class="form-label">Username</label>
              <input id="username" name="username" type="text" class="form-control" required minlength="3" />
              <div class="invalid-feedback">Please choose a username (min 3 characters).</div>
            </div>

            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input id="email" name="email" type="email" class="form-control" required />
              <div class="invalid-feedback">Please provide a valid email address.</div>
            </div>

            <div class="mb-3">
              <label for="full-name" class="form-label">Full Name</label>
              <input id="full-name" name="full_name" type="text" class="form-control" required />
              <div class="invalid-feedback">Please enter your full name.</div>
            </div>

            <div class="mb-3">
              <label for="password" class="form-label">Password</label>
              <input id="password" name="password" type="password" class="form-control" required minlength="6" />
              <div class="invalid-feedback">Password must be at least 6 characters.</div>
            </div>

            <div class="mb-3">
              <label for="confirm_password" class="form-label">Confirm Password</label>
              <input id="confirm_password" name="confirm_password" type="password" class="form-control" required minlength="6" />
              <div class="invalid-feedback" id="confirmFeedback">Please confirm your password.</div>
            </div>

            <div class="d-grid mt-3">
              <button type="submit" class="btn btn-primary btn-lg">Register</button>
            </div>

            <div class="text-center mt-3 text-muted small">
              By registering you agree to our terms.
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap 5 JS (bundle includes Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
  // Bootstrap custom validation + password match check
  (function () {
    'use strict'

    const form = document.getElementById('registerForm');
    const pwd = document.getElementById('password');
    const confirmPwd = document.getElementById('confirm_password');
    const confirmFeedback = document.getElementById('confirmFeedback');

    function passwordsMatch() {
      return pwd.value === confirmPwd.value && confirmPwd.value.length >= 6;
    }

    form.addEventListener('submit', function (event) {
      // run HTML5 constraints
      if (!form.checkValidity() || !passwordsMatch()) {
        event.preventDefault();
        event.stopPropagation();
      }

      // show specific feedback for password mismatch
      if (!passwordsMatch()) {
        confirmPwd.classList.add('is-invalid');
        confirmFeedback.textContent = 'Passwords do not match.';
      } else {
        confirmPwd.classList.remove('is-invalid');
        confirmPwd.classList.add('is-valid');
      }

      form.classList.add('was-validated');
    }, false);

    // live validation for confirm password
    confirmPwd.addEventListener('input', function () {
      if (!passwordsMatch()) {
        confirmPwd.classList.add('is-invalid');
        confirmPwd.classList.remove('is-valid');
        confirmFeedback.textContent = 'Passwords do not match.';
      } else {
        confirmPwd.classList.remove('is-invalid');
        confirmPwd.classList.add('is-valid');
      }
    });
  })();
</script>

</body>
</html>