<?php
session_start();
include '../includes/header.php';
?>

<div class="container" style="max-width: 500px; margin-top: 50px;">
  <div class="card">
    <div class="card-body">
      <h4 class="card-title text-center mb-4">Create Your Destiny Rides Account</h4>

      <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
      <?php elseif (isset($_GET['success'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_GET['success']) ?></div>
      <?php endif; ?>

      <form method="POST" action="process_registration.php">
        <div class="mb-3">
          <label for="fullname" class="form-label">Full Name</label>
          <input type="text" name="fullname" id="fullname" class="form-control" required>
        </div>

        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" name="email" id="email" class="form-control" required>
        </div>

        <div class="mb-3">
          <label for="phone" class="form-label">Phone Number</label>
          <input type="text" name="phone" id="phone" class="form-control" required>
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input type="password" name="password" id="password" class="form-control" required>
        </div>

        <div class="mb-3">
          <label for="role" class="form-label">Select Role</label>
          <select name="role" id="role" class="form-select" required>
            <option value="">-- Choose Role --</option>
            <option value="admin">Admin</option>
            <option value="dispatcher">Dispatcher</option>
            <option value="rider">Rider</option>
          </select>
        </div>

        <button type="submit" class="btn btn-success w-100">Register</button>
      </form>

      <div class="text-center mt-3">
        <p>Already registered? <a href="login.php">Login here</a></p>
      </div>
    </div>
  </div>
</div>

<?php
include '../includes/footer.php';
?>
