<?php
session_start();
include('header.php');
include('../../classes/logs.php');
$data = new logs();
$logs = $data->viewLogs2();
?>
<a href="home.php">Back</a>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>ID Number</th>
            <th>Name</th>
            <th>Time-in</th>
            <th>Time-out</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($logs)): ?>
            <?php $count = 1; ?>
            <?php foreach ($logs as $log): ?>
                <tr>
                    <td class="border border-gray-300 px-2 py-1"><?php echo $count++; ?></td>
                    <td class="border border-gray-300 px-2 py-1"><?php echo htmlspecialchars($log['id_number']); ?></td>
                    <td class="border border-gray-300 px-2 py-1"><?php echo htmlspecialchars($log['name']); ?></td>
                    <td class="border border-gray-300 px-2 py-1"><?php echo htmlspecialchars($log['time_in']); ?></td>
                    <td class="border border-gray-300 px-2 py-1"><?php echo htmlspecialchars($log['time_out']); ?></td>
                    <td class="border border-gray-300 px-2 py-1"><?php echo htmlspecialchars($log['date']); ?></td>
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