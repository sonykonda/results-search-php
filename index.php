<?php include "db.php"; ?>
<?php include "includes/header.php"; ?>

<h3 class="mb-4">Student Dashboard</h3>

<table class="table table-bordered table-hover shadow">
    <thead>
        <tr>
            <th>Hall Ticket</th>
            <th>Name</th>
            <th>Course</th>
            <th>Year</th>
            <th>Phone</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        <?php
        $result = mysqli_query($conn, "SELECT * FROM students");
        while ($row = mysqli_fetch_assoc($result)) {
        ?>
        <tr>
            <td><?= $row['hall_ticket']; ?></td>
            <td><?= $row['name']; ?></td>
            <td><?= $row['course']; ?></td>
            <td><?= $row['year']; ?></td>
            <td><?= $row['phone']; ?></td>
            <td>
                <a href="edit_student.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="delete_student.php?id=<?= $row['id']; ?>" 
                   class="btn btn-danger btn-sm" 
                   onclick="return confirmDelete()">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>

<?php include "includes/footer.php"; ?>
