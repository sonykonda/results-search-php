<?php include "db.php"; ?>
<?php include "includes/header.php"; ?>

<?php
if (isset($_POST['save'])) {
    $hall = $_POST['hall_ticket'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $year = $_POST['year'];
    $phone = $_POST['phone'];

    mysqli_query($conn, "INSERT INTO students (hall_ticket,name,email,course,year,phone)
    VALUES ('$hall','$name','$email','$course','$year','$phone')");

    echo "<div class='alert alert-success'>Student Added!</div>";
}
?>

<h3>Add Student</h3>

<form method="POST" class="card p-4 shadow">
    <input class="form-control mb-2" name="hall_ticket" placeholder="Hall Ticket" required>
    <input class="form-control mb-2" name="name" placeholder="Name" required>
    <input class="form-control mb-2" name="email" placeholder="Email">
    <input class="form-control mb-2" name="course" placeholder="Course">
    <input class="form-control mb-2" name="year" placeholder="Year">
    <input class="form-control mb-3" name="phone" placeholder="Phone">
    <button class="btn btn-primary" name="save">Save</button>
</form>

<?php include "includes/footer.php"; ?>
