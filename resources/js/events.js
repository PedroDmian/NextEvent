$(document).ready(function() {
    $('#events-table').DataTable();
});

$('body').on('click', '#delete-event', function(e) {
    e.preventDefault();

    Swal.fire({
        title: '¿Estás seguro de que deseas eliminar este evento?',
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
