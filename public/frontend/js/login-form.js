document.addEventListener("DOMContentLoaded", function () {
    const registerBtn = document.getElementById("register");
    const container = document.getElementById("container");
    const loginBtn = document.getElementById("login");

    registerBtn.addEventListener("click", () => {
        container.classList.add("active");
    });

    loginBtn.addEventListener("click", () => {
        container.classList.remove("active");
    });
});

$(document).ready(function () {
    // Đăng nhập-------------
    $("#signInForm").submit(function (e) {
        e.preventDefault();
        var $username_login = $(".username_login").val();
        var $password_login = $(".password_login").val();
        var $action = $("#signInForm .action").val();
        $.ajax({
            url: loginUrl,
            type: "post",
            dataType: "json",
            data: {
                action: $action,
                username_login: $username_login,
                password_login: $password_login,
                _token: csrfToken,
            },
            success: function (response) {
                if (response.status === "success") {
                    localStorage.setItem("user_id", response.user_id);
                    window.location.href = homeUrl;
                } else if (response.status === "error") {
                    $("#result_login").text(response.message);
                    $(".username_login").val("");
                    $(".password_login").val("");
                }
            },
        });
    });
    //Đăng ký--------------
    $("#signUpForm").submit(function (e) {
        e.preventDefault();
        var $username_signup = $(".username_signup").val();
        var $password_signup = $(".password_signup").val();
        var $email_signup = $(".email_signup").val();
        var $confirmPassword = $(".confirmpassword_signup").val();
        var $action = $("#signUpForm .action").val();

        $.ajax({
            url: loginUrl,
            type: "post",
            dataType: "json",
            data: {
                action: $action,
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
