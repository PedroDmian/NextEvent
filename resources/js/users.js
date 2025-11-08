$(document).ready(function() {
    $('#users-table').DataTable();
});

$('body').on('click', '#delete-user', function(e) {
    e.preventDefault();

    Swal.fire({
        title: '¿Estás seguro de que deseas eliminar este usuario?',
        text: "No podrás revertir esto!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sí, eliminarlo!'
    }).then((result) => {
        if (result.isConfirmed) {
            $(this).submit();
        }
    })
});
