<?php include "db.php"; ?>
<?php include "includes/header.php"; ?>

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM students WHERE id=$id"));

if (isset($_POST['update'])) {
    mysqli_query($conn, "UPDATE students SET
        hall_ticket='$_POST[hall_ticket]',
        name='$_POST[name]',
        email='$_POST[email]',
        course='$_POST[course]',
        year='$_POST[year]',
        phone='$_POST[phone]'
        WHERE id=$id");

    header("Location: index.php");
}
?>

<h3>Edit Student</h3>

<form method="POST" class="card p-4 shadow">
    <input class="form-control mb-2" name="hall_ticket" value="<?= $data['hall_ticket']; ?>">
    <input class="form-control mb-2" name="name" value="<?= $data['name']; ?>">
    <input class="form-control mb-2" name="email" value="<?= $data['email']; ?>">
    <input class="form-control mb-2" name="course" value="<?= $data['course']; ?>">
    <input class="form-control mb-2" name="year" value="<?= $data['year']; ?>">
    <input class="form-control mb-3" name="phone" value="<?= $data['phone']; ?>">
    <button class="btn btn-success" name="update">Update</button>
</form>

<?php include "includes/footer.php"; ?>
