$(document).ready(function () {
    $("#datetimepicker").flatpickr({
        enableTime: true,
        dateFormat: "Y-m-d H:i",
    });
});

$('body').on('change', 'input[name=avatar]', function () {
    let reader = new FileReader();
   
    reader.onload = (e) => $('#avatarPreview').attr('src', e.target.result);
    reader.readAsDataURL(this.files[0]);
});