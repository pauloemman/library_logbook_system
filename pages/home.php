<?php session_start();
include('../includes/header.php'); ?>


<div class="min-h-screen bg-gray-50 dark:bg-gray-900 transition-colors duration-300" data-theme="corporate">

    <div class="navbar bg-primary text-primary-content shadow-lg">
        <div class="flex-1">
            <a class="btn btn-ghost text-xl normal-case">Library Logbook System</a>
        </div>

        <div class="flex-none space-x-2">
            <label for="login_modal" class="btn btn-ghost">Login</label>

            <label for="signup_modal" class="btn btn-ghost">Signup</label>

            <div class="dropdown dropdown-end">
                <div tabindex="0" role="button" class="btn btn-ghost">Admin</div>
                <ul tabindex="0"
                    class="dropdown-content z-[1] menu p-2 shadow bg-base-100 rounded-box w-32 text-base-content">
                    <li><label for="admin_login_modal">Login</label></li>
                    <li><label for="admin_signup_modal">Signup</label></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="container mx-auto p-4 sm:p-8 pt-12">
        <h1 class="text-3xl font-bold mb-6 text-center text-primary dark:text-info"> Time in / Time out
        </h1>

        <div class="card w-full max-w-lg mx-auto bg-base-100 shadow-2xl p-6 md:p-10 border-t-8 border-success">
            <h2 class="text-3xl font-bold mb-6 text-center text-primary flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                    stroke="currentColor" class="w-7 h-7 mr-2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Log Your Attendance
            </h2>
            <div class="form-control space-y-6">
                <label class="input input-bordered flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor"
                        class="w-4 h-4 opacity-70">
                        <path
                            d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM12.735 14c.618 0 1.093-.561.872-1.139a6.002 6.002 0 0 0-11.215 0c-.22.578.254 1.139.872 1.139h9.47Z" />
                    </svg>
                    <input type="text" placeholder="Your Student ID number" id="logs_id" class="grow" />
                </label>
                <label class="input input-bordered flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor"
                        class="w-4 h-4 opacity-70">
                        <path fill-rule="evenodd"
                            d="M14 6a4 4 0 0 1-4.899 3.899l-1.955 1.955a.5.5 0 0 1-.353.146H5v1.5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1-.5-.5v-2.293a.5.5 0 0 1 .146-.353l3.955-3.955A4 4 0 1 1 14 6Zm-4-2a2 2 0 1 1-4 0 2 2 0 0 1 4 0Z"
                            clip-rule="evenodd" />
                    </svg>
                    <input type="password" placeholder="Your Password" id="logs_password" class="grow" />
                </label>
                <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4 pt-4">
                    <button class="btn btn-success btn-lg flex-1 shadow-md --btn-time-in">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Time In
                    </button>
                    <button class="btn btn-error btn-lg flex-1 shadow-md --btn-time-out">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Time Out
                    </button>
                </div>
            </div>
        </div>

    </div>

    <input type="checkbox" id="signup_modal" class="modal-toggle" />
    <div class="modal" role="dialog">
        <div class="modal-box">
            <h3 class="font-bold text-2xl text-center text-primary mb-4">Register for a New Account</h3>
            <p class="text-sm text-center mb-6 text-base-content/80">Please fill in all details to create your account.
            </p>
            <div class="py-4 space-y-4">
                <input type="text" placeholder="Your ID number" id="id_number" class="input input-bordered w-full" />
                <input type="email" placeholder="Your Email" id="email" class="input input-bordered w-full" />
                <input type="text" placeholder="Your Full Name" id="name" class="input input-bordered w-full" />
                <input type="password" placeholder="Your Password" id="password" class="input input-bordered w-full" />
                <input type="text" placeholder="Your Course/Department" id="course"
                    class="input input-bordered w-full" />
            </div>
            <div class="modal-action">
                <label for="signup_modal" class="btn btn-ghost">Cancel</label>
                <button class="btn btn-primary --btn-signup">Signup</button>
            </div>
        </div>
        <label class="modal-backdrop" for="signup_modal">Close</label>
    </div>

    <input type="checkbox" id="login_modal" class="modal-toggle" />
    <div class="modal" role="dialog">
        <div class="modal-box">
            <h3 class="font-bold text-2xl text-center text-secondary mb-4">Account Login</h3>
            <p class="text-sm text-center mb-6 text-base-content/80">Enter your email and password to access your
                profile.</p>
            <div class="py-4 space-y-4">
                <input type="email" placeholder="Your Email" id="login_email" class="input input-bordered w-full" />
                <input type="password" placeholder="Your Password" id="login_password"
                    class="input input-bordered w-full" />
            </div>
            <div class="modal-action">
                <label for="login_modal" class="btn btn-ghost">Cancel</label>
                <button class="btn btn-secondary --btn-login">Login</button>
            </div>
        </div>
        <label class="modal-backdrop" for="login_modal">Close</label>
    </div>

    <input type="checkbox" id="admin_signup_modal" class="modal-toggle" />
    <div class="modal" role="dialog">
        <div class="modal-box">
            <h3 class="font-bold text-2xl text-center text-accent mb-4">Admin Account Registration</h3>
            <p class="text-sm text-center mb-6 text-base-content/80">For library administrators only.</p>
            <div class="py-4 space-y-4">
                <input type="email" placeholder="Email" id="admin_email" class="input input-bordered w-full" />
                <input type="password" placeholder="Password" id="admin_password" class="input input-bordered w-full" />
            </div>
            <div class="modal-action">
                <label for="admin_signup_modal" class="btn btn-ghost">Cancel</label>
                <button class="btn btn-accent --btn-admin-signup" type="button">Signup</button>
            </div>
        </div>
        <label class="modal-backdrop" for="admin_signup_modal">Close</label>
    </div>

    <input type="checkbox" id="admin_login_modal" class="modal-toggle" />
    <div class="modal" role="dialog">
        <div class="modal-box">
            <h3 class="font-bold text-2xl text-center text-warning mb-4">Admin Account Login</h3>
            <p class="text-sm text-center mb-6 text-base-content/80">Access the administrative logbook features.</p>
            <div class="py-4 space-y-4">
                <input type="email" placeholder="Admin Email" id="admin_login_email"
                    class="input input-bordered w-full" />
                <input type="password" placeholder="Admin Password" id="admin_login_password"
                    class="input input-bordered w-full" />
            </div>
            <div class="modal-action">
                <label for="admin_login_modal" class="btn btn-ghost">Cancel</label>
                <button class="btn btn-warning --btn-admin-login">Login</button>
            </div>
        </div>
        <label class="modal-backdrop" for="admin_login_modal">Close</label>
    </div>

    <?php
    include('../classes/logs.php');

    $data = new logs();
    $row = $data->viewLogs();
    ?>

    <div class="container mx-auto p-4 sm:p-8 max-w-7xl">
        <h2 class="text-3xl font-bold mb-6 text-center text-primary dark:text-info"> Recent Library Logbook Entries
        </h2>

        <div class="overflow-x-auto shadow-2xl rounded-xl bg-base-100 border-2 border-base-200">
            <div class="max-h-[500px] overflow-y-auto">
                <table class="table table-lg table-zebra w-full">
                    <thead class="bg-primary text-primary-content sticky top-0 shadow-lg z-10">
                        <tr>
                            <th class="py-4 px-6 text-left">Student ID</th>
                            <th class="py-4 px-6 text-left">Name</th>
                            <th class="py-4 px-6 text-left">Time In</th>
                            <th class="py-4 px-6 text-left">Time Out</th>
                            <th class="py-4 px-6 text-left">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($row)) { ?>
                            <tr>
                                <td colspan="5" class="text-center py-10 text-lg font-medium text-gray-500">
                                    No logs recorded yet. Start logging in!
                                </td>
                            </tr>
                        <?php } else { ?>
                            <?php foreach ($row as $items) { ?>
                                <tr class="hover:bg-base-200 transition-colors duration-150">
                                    <td class="font-semibold text-primary"><?php echo htmlspecialchars($items['id_number']); ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($items['name']); ?></td>
                                    <td><?php echo htmlspecialchars($items['time_in']); ?></td>
                                    <?php if (!empty($items['time_out'])) { ?>
                                        <td class="text-success font-bold"><?php echo htmlspecialchars($items['time_out']); ?></td>
                                    <?php } else { ?>
                                        <td class="font-bold text-error">Active Session</td>
                                    <?php } ?>
                                    <td class="text-sm text-gray-500"><?php echo htmlspecialchars($items['date']); ?></td>
                                </tr>
                            <?php } ?>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <footer class="footer footer-center p-4 bg-primary text-primary-content mt-12">
        <aside>
            <p>Copyright © 2024 - Library Logbook System. All rights reserved.</p>
        </aside>
    </footer>


</div>

<?php include('../includes/footer.php'); ?>