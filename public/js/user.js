$(document).ready(function () {

    $('#userForm').on('submit', function(e) {
        e.preventDefault();

        $.ajax({
            url: '/store-user',
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                name: $('#name').val(),
                email: $('#email').val(),
                password: $('#password').val(),
            },
            success: function(res) {
                alert(res.message);
                $('#userForm')[0].reset();
            },
            error: function(xhr) {
                console.log(xhr.responseText);
            }
        });
    });

});
