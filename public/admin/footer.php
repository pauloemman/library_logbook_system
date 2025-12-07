</body>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="../../assets/js/jquery.js"></script>
<script>
    $(document).ready(function () {

        $('.--btn-delete').on('click', function (e) {
            e.preventDefault();

            let s_id = $(this).data('id');
            let row = $(this).closest('tr');

            if (!s_id) {
                alert('Invalid student ID.');
                return;
            }

            if (confirm('Are you sure you want to delete this student?')) {
                $.ajax({
                    url: '../../handlers/delete_student.php',
                    method: 'POST',
                    data: { 's_id': s_id },
                    dataType: 'json',
                    success: function (response) {
                        if (response.success) {
                            row.remove();
                            alert(response.success);
                        } else if (response.error) {
                            alert(response.error);
                        } else {
                            alert('Something went wrong.');
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error('AJAX Error:', xhr.responseText);
                        alert('An error occurred while processing the request.');
                    }
                });
            }
        });


    });
</script>

</html>