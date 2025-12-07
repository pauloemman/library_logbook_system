</body>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="../../assets/js/jquery.js"></script>
<script>
    $(document).ready(function () {

        $('#saveProfileBtn').on('click', function (e) {
            e.preventDefault();

            // Grab the values
            const s_id = $('#s_id').val().trim();
            const name = $('#name').val().trim();
            const course = $('#course').val().trim();
            const password = $('#password').val().trim(); // optional

            // Simple validation: name and course should not be empty
            if (!name || !course) {
                alert("Please fill in all required fields.");
                return;
            }

            // Prepare form data
            let formData = new FormData();
            formData.append('update_profile', true); // flag for PHP
            formData.append('s_id', s_id);
            formData.append('name', name);
            formData.append('course', course);
            formData.append('password', password);

            // AJAX request
            $.ajax({
                url: '../../handlers/update_profile.php',
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function (response) {
                    if (response.success) {
                        Swal.fire({
                            title: "Profile updated successfully!",
                            icon: "success",
                            confirmButtonText: "OK"
                        }).then((result) => {
                            if (result.isConfirmed) {
                                // Close the modal
                                $('#update-modal').prop('checked', false);

                                // Optionally, refresh profile info on page
                                location.reload(); // or update the fields dynamically
                            }
                        });
                    } else {
                        Swal.fire({
                            title: response.error || "Failed to update profile.",
                            icon: "error",
                            confirmButtonText: "OK"
                        });
                    }
                },
                error: function (xhr, status, error) {
                    Swal.fire({
                        title: "AJAX error: " + error,
                        icon: "error",
                        confirmButtonText: "OK"
                    });
                }
            });
        });


    });
</script>

</html>