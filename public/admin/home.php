<?php
session_start();
include('header.php');
?>

<div class="min-h-screen bg-gray-50 dark:bg-gray-900 transition-colors duration-300" data-theme="corporate">

    <!-- navbar -->
    <div class="navbar bg-primary text-primary-content shadow-lg">
        <div class="flex-1">
            <a class="btn btn-ghost text-xl normal-case">Library Logbook System - Admin</a>
        </div>

        <div class="flex-none space-x-2">
            <a href="../../handlers/logout.php" class="btn btn-ghost">Logout</a>
        </div>
    </div>


    <!-- CONTENT -->
    <div class="container mx-auto p-6 pt-12">

        <h1 class="text-4xl font-bold text-center text-primary dark:text-info mb-10">
            Admin Dashboard
        </h1>

        <!-- CARDS -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-10 max-w-4xl mx-auto">

            <!-- Students Card -->
            <a href="students.php"
                class="card bg-base-100 shadow-xl hover:shadow-2xl transition-all border-t-8 border-primary">
                <div class="card-body items-center text-center">
                    <div class="rounded-full bg-primary/20 p-6 mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-primary" fill="none"
                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0zm4.5 6a7.5 7.5 0 00-15 0h15z" />
                        </svg>
                    </div>
                    <h2 class="card-title text-2xl">Manage Students</h2>
                    <p class="text-base-content/70">View, update, and delete student accounts.</p>
                </div>
            </a>

            <!-- Logs Card -->
            <a href="logs.php"
                class="card bg-base-100 shadow-xl hover:shadow-2xl transition-all border-t-8 border-success">
                <div class="card-body items-center text-center">
                    <div class="rounded-full bg-success/20 p-6 mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-10 h-10 text-success" fill="none"
                            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h2 class="card-title text-2xl">View Logs</h2>
                    <p class="text-base-content/70">View all time-in / time-out history.</p>
                </div>
            </a>

        </div>

    </div>

</div>

<?php include('footer.php'); ?>