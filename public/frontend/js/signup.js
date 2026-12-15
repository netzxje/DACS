$(document).ready(function () {
    $("#signUpForm").submit(function (e) {
        e.preventDefault();
        var $username_signup = $(".username_signup").val();
        var $password_signup = $(".password_signup").val();
        var $email_signup = $(".email_signup").val();
        var $confirmPassword = $(".confirmpassword_signup").val();

        $.ajax({
            url: signupUrl,
            type: "post",
            dataType: "json",
            data: {
                username_signup: $username_signup,
                password_signup: $password_signup,
                email_signup: $email_signup,
                confirmpassword_signup: $confirmPassword,
                _token: csrfToken,
            },
            success: function (response) {
                if (response.status === "success") {
                    window.location.href = dangnhapUrl;
                } else if (response.status === "error") {
                    $("#result_signup").text(response.message);
                    $(".username_signup").val("");
                    $(".password_signup").val("");
                    $(".email_signup").val("");
                    $(".confirmpassword_signup").val("");
                }
            },
        });
    });
});
