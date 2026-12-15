$(document).ready(function () {
    $("#email").submit(function (e) {
        e.preventDefault();
        var $email = $(".email").val();

        $.ajax({
            url: forgotUrl,
            type: "post",
            dataType: "json",
            data: {
                email: $email,
                _token: csrfToken,
            },
            success: function (response) {
                if (response.status === "success") {
                    window.location.href = otp_email;
                } else if (response.status === "error") {
                    $("#result").text(response.message);
                    $(".email").val("");
                }
            },
        });
    });
});
