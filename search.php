<?php
include "db.php";
include "includes/header.php";
?>

<h3 class="mb-4 text-center">Search Student by Hall Ticket</h3>

<form method="POST" class="card p-4 shadow">
    <div class="input-group">
        <input type="text" name="hall_ticket" class="form-control"
               placeholder="Enter Hall Ticket Number" required>
        <button class="btn btn-primary" name="search">Search</button>
    </div>
</form>

<?php
if (isset($_POST['search'])) {

    $hall = mysqli_real_escape_string($conn, $_POST['hall_ticket']);

    $query = "SELECT * FROM students WHERE hall_ticket = '$hall'";
    $result = mysqli_query($conn, $query);

    if (!$result) {
        echo "<div class='alert alert-danger mt-3'>Query Error: " . mysqli_error($conn) . "</div>";
    }
    elseif (mysqli_num_rows($result) > 0) {

        $row = mysqli_fetch_assoc($result);
        ?>
        <table class="table table-bordered table-striped mt-4">
            <tr><th>Hall Ticket</th><td><?= $row['hall_ticket']; ?></td></tr>
            <tr><th>Name</th><td><?= $row['name']; ?></td></tr>
            <tr><th>Email</th><td><?= $row['email']; ?></td></tr>
            <tr><th>Course</th><td><?= $row['course']; ?></td></tr>
            <tr><th>Year</th><td><?= $row['year']; ?></td></tr>
            <tr><th>Phone</th><td><?= $row['phone']; ?></td></tr>
        </table>
        <?php
    } else {
        echo "<div class='alert alert-warning mt-3'>No student found!</div>";
    }
}
?>

<?php include "includes/footer.php"; ?>
