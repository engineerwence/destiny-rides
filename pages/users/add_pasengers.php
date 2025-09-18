<!-- pages/add_passenger.php -->
<?php include 'header.php'; ?>

<h2 style="margin-top: 30px;">🧍 Add Passenger</h2>
<form action="insert_passenger.php" method="POST" style="max-width: 400px;">
  <label for="name">Name:</label>
  <input type="text" name="name" id="name" class="form-control" required><br>

  <label for="phone">Phone:</label>
  <input type="text" name="phone" id="phone" class="form-control" required><br>

  <button type="submit" class="btn btn-primary">➕ Add Passenger</button>
</form>

<?php include 'footer.php'; ?>
