</body>
<script src="../assets/js/jquery.js"></script>
<script>
    $(document).ready(function () {

        // Signup
        $('.--btn-signup').on('click', function (e) {
            e.preventDefault();

            let id_number = $('#id_number').val();
            let email = $('#email').val();
            let name = $('#name').val();
            let password = $('#password').val();
            let course = $('#course').val();

            $.ajax({
                url: '../handlers/signup.php',
                method: "post",
                data: {
                    'signup': true,
                    'id_number': id_number,
                    'email': email,
                    'name': name,
                    'password': password,
                    'course': course
                },
                dataType: 'json',
                success: function (response) {
                    if (response.error) {
                        alert(response.error);
                    } else {
                        alert(response.success);
                    }
                },
                error: function (xhr, response) {
                    console.log(xhr + response);
                }
            });
        });

        // Login
        $('.--btn-login').on('click', function (e) {
            e.preventDefault();

            let login_email = $('#login_email').val();
            let login_password = $('#login_password').val();

            $.ajax({
                url: '../handlers/login.php',
                method: "post",
                data: {
                    'login': true,
                    'login_email': login_email,
                    'login_password': login_password
                },
                dataType: 'json',
                success: function (response) {
                    if (response.redirect) {
                        window.location.href = response.redirect;
                    } else {
                        alert(response.error);
                    }
                },
                error: function (xhr, response) {
                    console.log(xhr + response);
                }
            });
        });

        // Time_in
        $('.--btn-time-in').on('click', function (e) {
            e.preventDefault();

            let id_number = $('#logs_id').val();
            let password = $('#logs_password').val();

            $.ajax({
                url: '../handlers/time_in.php',
                method: 'POST',
                data: {
                    'time_in': true,
                    'id_number': id_number,
                    'password': password
                },
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        alert(response.success);
                        location.reload(); // reload page after success
                    } else {
                        alert(response.error);
                    }
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                }
            });
        });

        // Time_out
        $('.--btn-time-out').on('click', function (e) {
            e.preventDefault();

            let id_number = $('#logs_id').val();
            let password = $('#logs_password').val();

            $.ajax({
                url: '../handlers/time_out.php',
                method: 'POST',
                data: {
                    'time_out': true,
                    'id_number': id_number,
                    'password': password
                },
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        alert(response.success);
                        location.reload();
                    } else {
                        alert(response.error);
                    }
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                }
            });
        });


        // Admin signup
        $('.--btn-admin-signup').on('click', function (e) {
            e.preventDefault();

            let admin_email = $('#admin_email').val();
            let admin_password = $('#admin_password').val();

            $.ajax({
                url: '../handlers/admin_signup.php',
                method: "post",
                data: {
                    'admin_signup': true,
                    'admin_email': admin_email,
                    'admin_password': admin_password
                },
                dataType: 'json',
                success: function (response) {
                    if (response.error) {
                        alert(response.error);
                    } else {
                        alert(response.success);
                    }
                },
                error: function (xhr, response) {
                    console.log(xhr + response);
                }
            });
        });

        // Admin login
        $('.--btn-admin-login').on('click', function (e) {
            e.preventDefault();
            let admin_login_email = $('#admin_login_email').val();
            let admin_login_password = $('#admin_login_password').val();

            $.ajax({
                url: '../handlers/admin_login.php',
                method: "post",
                data: {
                    'admin_login': true,
                    'admin_login_email': admin_login_email,
                    'admin_login_password': admin_login_password
                },
                dataType: 'json',
                success: function (response) {
                    if (response.redirect) {
                        window.location.href = response.redirect;
                    } else {
                        alert(response.error)
                    }
                },
                error: function (xhr, response) {
                    console.log(xhr + response)
                }
            })
        });

    });
</script>

</html>