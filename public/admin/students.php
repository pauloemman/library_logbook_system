<?php
session_start();
include('header.php');
include('../../classes/admin.php');
$data = new Admins();
$students = $data->viewStudents();
?>
<a href="home.php">Back</a>

<table>
    <thead>
        <tr>
            <th>ID Number</th>
            <th>Email</th>
            <th>Name</th>
            <th>Course</th>
            <th>Date Created</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($students)): ?>
            <?php foreach ($students as $student): ?>
                <tr>
                    <td class="border border-gray-300 px-2 py-1"><?php echo htmlspecialchars($student['id_number']); ?></td>
                    <td class="border border-gray-300 px-2 py-1"><?php echo htmlspecialchars($student['email']); ?></td>
                    <td class="border border-gray-300 px-2 py-1"><?php echo htmlspecialchars($student['name']); ?></td>
                    <td class="border border-gray-300 px-2 py-1"><?php echo htmlspecialchars($student['course']); ?></td>
                    <td class="border border-gray-300 px-2 py-1"><?php echo htmlspecialchars($student['s_date_created']); ?>
                    </td>
                    <td class="border border-gray-300 px-2 py-1 flex gap-2">
                        <button class="btn btn-error btn-sm --btn-delete"
                            data-id="<?php echo $student['s_id']; ?>">Delete</button>
                        <a href="edit_student.php?s_id=<?php echo $student['s_id']; ?>" class="btn btn-primary btn-sm">Edit</a>
                    </td>

                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="6" class="border border-gray-300 px-2 py-1 text-center">No logs found.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<?php include('footer.php'); ?>