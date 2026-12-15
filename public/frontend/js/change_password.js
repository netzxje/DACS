$(document).ready(function () {
    $("#change_password").submit(function (e) {
        e.preventDefault();
        var $password = $(".password").val();
        var $confirmpassword = $(".confirmpassword").val();

        $.ajax({
            url: change_passwordUrl,
            type: "post",
            dataType: "json",
            data: {
                password: $password,
                confirmpassword: $confirmpassword,
                _token: csrfToken,
            },
            success: function (response) {
                if (response.status == "success") {
                    window.location.href = loginUrl;
                } else if (response.status == "error") {
                    $("#result").text(response.message),
                        $(".password").val(""),
                        $(".confirmpassword").val("");
                }
            },
        });
    });
});
