$(document).ready(function() {
    $('#activities-table').DataTable();
});

$('body').on('click', '#delete-activity', function(e) {
    e.preventDefault();

    Swal.fire({
        title: '¿Estás seguro de que deseas eliminar esta actividad?',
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
