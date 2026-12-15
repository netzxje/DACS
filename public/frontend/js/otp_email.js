$(document).ready(function () {
    $("#otp_email").submit(function (e) {
        e.preventDefault();
        var $otp_email = $(".otp_email").val();
        $.ajax({
            url: check_otp,
            type: "post",
            dataType: "json",
            data: {
                otp_email: $otp_email,
                _token: csrfToken,
            },
            success: function (response) {
                if (response.status == "success") {
                    window.location.href = changePasswordUrl;
                } else if (response.status == "error") {
                    $("#result").text(response.message);
                    $(".otp_email").val("");
                }
            },
        });
    });
});
