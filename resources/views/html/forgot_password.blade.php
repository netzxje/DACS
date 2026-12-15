<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('frontend/css/mobile/forgot_pass_mobile.css') }}" media="(max-width: 600px)" />

    <link rel="stylesheet" href="{{ asset('frontend/css/forgot_pass.css') }}" media="(min-width: 601px)" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
    
</head>
<script>

</script>

<body>
    <div class="container" id="container">
        <img src="{{ asset('frontend/img/img_loginemail-removebg-preview.png') }}" alt="" class="img_top">
        <img src="{{ asset('frontend/img/img_loginemail_bot-removebg-preview.png') }}" alt="" class="img_bottom">
        <div class="left">
            <img src="{{ asset('frontend/img/forgotPassword.jpg') }}" alt="">
        </div>
        <div class="right">
            <p>Quên mật khẩu</p>
            <form id="email" method="post">
                <input type="email" name="email" class="email" placeholder="Email" required>
                <label for="" id="result"></label>
                <input type="submit" value="Đổi mật khẩu">
                <a href="{{ route('dangnhap') }}">Quay lại đăng nhập</a>
            </form>
        </div>
    </div>
    <script>
        const forgotUrl="{{ route('forgotPassword') }}";
        const csrfToken = "{{ csrf_token() }}";
        const otp_email="{{ route('otp_email') }}";


    </script>
    <script src="{{ asset('frontend/js/forgotPassword.js') }}"></script>
</body>

</html>