<?php
session_start();
include('header.php');
include('../../classes/client.php');

// Check if user is logged in
if (!isset($_SESSION['s_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_SESSION['s_id'];

$data = new Users();
$user = $data->getUserInfo($id);
$logs = $data->userLogs($id);

// Handle case if user info not found
if (!$user) {
    echo "<p>User information not found.</p>";
    exit;
}
?>

<div class="min-h-screen bg-gray-50 dark:bg-gray-900 transition-colors duration-300" data-theme="corporate">

    <!-- NAVBAR -->
    <div class="navbar bg-primary text-primary-content shadow-lg">
        <div class="flex-1">
            <a class="btn btn-ghost text-xl normal-case">Library Logbook System</a>
        </div>
        <div class="flex-none">
            <a href="../../handlers/logout.php" class="btn btn-ghost">Logout</a>
        </div>
    </div>

    <div class="container mx-auto p-6 pt-12 space-y-8">

        <!-- PROFILE CARD -->
        <div class="card bg-base-100 shadow-xl p-6 rounded-lg max-w-lg mx-auto">
            <h2 class="text-2xl font-bold mb-4 text-center text-primary">My Profile</h2>
            <div class="space-y-2">
                <p><span class="font-semibold">ID Number:</span> <?php echo htmlspecialchars($user['id_number']); ?></p>
                <p><span class="font-semibold">Name:</span> <?php echo htmlspecialchars($user['name']); ?></p>
                <p><span class="font-semibold">Email:</span> <?php echo htmlspecialchars($user['email']); ?></p>
                <p><span class="font-semibold">Course:</span> <?php echo htmlspecialchars($user['course']); ?></p>
                <p><span class="font-semibold">Account Created:</span>
                    <?php echo htmlspecialchars($user['s_date_created']); ?></p>
            </div>
            <div class="text-center mt-4">
                <label for="update-modal" class="btn btn-primary">Update Profile</label>
            </div>
        </div>

        <!-- UPDATE PROFILE MODAL -->
        <input type="checkbox" id="update-modal" class="modal-toggle" />
        <div class="modal">
            <div class="modal-box">
                <h3 class="font-bold text-lg mb-4">Update Profile</h3>

                <input type="hidden" id="s_id" value="<?php echo $user['s_id']; ?>">

                <div class="form-control my-2">
                    <label class="label"><span class="label-text">ID Number</span></label>
                    <input type="text" class="input input-bordered" value="<?php echo $user['id_number']; ?>"
                        readonly />
                </div>

                <div class="form-control my-2">
                    <label class="label"><span class="label-text">Name</span></label>
                    <input type="text" id="name" class="input input-bordered" value="<?php echo $user['name']; ?>" />
                </div>

                <div class="form-control my-2">
                    <label class="label"><span class="label-text">Email</span></label>
                    <input type="email" class="input input-bordered" value="<?php echo $user['email']; ?>" readonly />
                </div>

                <div class="form-control my-2">
                    <label class="label"><span class="label-text">Course</span></label>
                    <input type="text" id="course" class="input input-bordered"
                        value="<?php echo $user['course']; ?>" />
                </div>

                <div class="form-control my-2">
                    <label class="label"><span class="label-text">New Password (optional)</span></label>
                    <input type="password" id="password" class="input input-bordered"
                        placeholder="Leave empty if unchanged" />
                </div>

                <div class="modal-action">
                    <label for="update-modal" class="btn btn-ghost">Cancel</label>
                    <button type="button" id="saveProfileBtn" class="btn btn-primary">Save Changes</button>
                </div>
            </div>
        </div>

        <!-- LOGS TABLE -->
        <div class="overflow-x-auto mt-10">
            <h2 class="text-2xl font-bold mb-4 text-primary">My Logs</h2>

            <div class="rounded-lg shadow-xl bg-base-100 overflow-hidden">
                <table class="table w-full border-0 border-transparent [*]:border-0">
                    <thead>
                        <tr class="bg-primary text-primary-content text-center">
                            <th class="py-3">#</th>
                            <th class="py-3">Time-in</th>
                            <th class="py-3">Time-out</th>
                            <th class="py-3">Date</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($logs)): ?>
                            <?php $count = 1;
                            foreach ($logs as $log): ?>
                                <tr class="text-center hover:bg-base-200 transition">
                                    <td><?php echo $count++; ?></td>
                                    <td><?php echo htmlspecialchars($log['time_in']); ?></td>

                                    <td
                                        class="<?php echo !empty($log['time_out']) ? 'text-green-600 font-semibold' : 'text-red-500 font-semibold'; ?>">
                                        <?php echo !empty($log['time_out']) ? htmlspecialchars($log['time_out']) : 'Not yet timed out'; ?>
                                    </td>

                                    <td><?php echo htmlspecialchars($log['date']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-4">No logs found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>