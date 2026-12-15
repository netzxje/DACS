<?php 
  session_start();
  $mess_otp=isset($_SESSION["mess_otp"]) ? $_SESSION["mess_otp"] : "";
  $input_email=isset($_SESSION["input_email_otp"]) ? $_SESSION["input_email_otp"] : "";
  unset($_SESSION["input_email_otp"]);
  unset($_SESSION["mess_otp"]);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('frontend/css/mobile/otp_email_mobile.css') }}" media="(max-width: 600px)" />

<link rel="stylesheet" href="{{ asset('frontend/css/otp_email.css') }}" media="(min-width: 601px)" />

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>

    <script>
    $(document).ready(function() {
        $("#otp_email").submit(function(e) {
            e.preventDefault();
            var $otp_email = $(".otp_email").val();
            var $action_otp = $(".action_otp").val();


            $.ajax({
                url: "./../controller/index_login.php",
                type: "post",
                dataType: "html",
                data: {
                    otp_email: $otp_email,
                    action_otp: $action_otp
                },
            }).done(function(ketqua) {
                if (ketqua == "success") {
                    window.location.href = "./../html/change_password.php";
                } else {
                    $("#result").html(ketqua);
                    $(".otp_email").val("");
                }
            });

        });
    });
    </script>
</head>

<body>
    <div class="container" id="container">
        <img src="{{ asset('frontend/img/img_loginemail-removebg-preview.png') }}" alt="" class="img_top">
        <img src="{{ asset('frontend/img/img_loginemail_bot-removebg-preview.png') }}" alt="" class="img_bottom">
        <div class="left">
            <img src="{{ asset('frontend/img/forgotPassword.jpg') }}" alt="">
        </div>
        
        <div class="right">
            <p>Quên mật khẩu</p>
            <form id="otp_email" method="post">
                <input type="text" name="otp_email" class="otp_email" placeholder="OTP của bạn" required>
                <label for="" id="result"></label>
                <input type="submit" value="Tiếp tục">
                <a href="{{ route('home') }}">Quay lại đăng nhập</a>
            </form>
        </div>
    </div>
    <script>
        const changePasswordUrl="{{ route('change_password') }}";
        const csrfToken = "{{ csrf_token() }}";
        const check_otp="{{ route('check_otp') }}";


    </script>
    <script src="{{ asset('frontend/js/otp_email.js') }}"></script>
</body>

</html>