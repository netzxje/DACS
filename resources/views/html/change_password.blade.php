<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('frontend/css/mobile/change_password_mobile.css') }}" media="(max-width: 600px)" />

    <link rel="stylesheet" href="{{ asset('frontend/css/change_password.css') }}" media="(min-width: 601px)" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
</head>

<body>
    <div class="container" id="container">
        <img src="{{ asset('frontend/img/img_loginemail-removebg-preview.png') }}" alt="" class="img_top">
        <img src="{{ asset('frontend/img/img_loginemail_bot-removebg-preview.png') }}" alt="" class="img_bottom">
        <div class="left">
            <img src="{{ asset('frontend/img/forgotPassword.jpg') }}" alt="">
        </div>
        <div class="right">
            <p>Đổi mật khẩu</p>
            <form id="change_password" method="post">
                <input type="password" name="password" class="password" id="" placeholder="Mật khẩu" required>
                <input type="password" name="confirm_password" class="confirmpassword" id=""
                    placeholder="Xác nhận mật khẩu" required>
                <label for="" id="result"></label>
                <input type="submit" value="Xác nhận">
                <a href="{{ route('forgot_password') }}">Quay lại</a>
            </form>
        </div>
    </div>
    <script>
        const loginUrl = "{{ route('login') }}";
        const csrfToken = "{{ csrf_token() }}";
        const change_passwordUrl="{{ route('change_password') }}";

    </script>
    <script src="{{ asset('frontend/js/change_password.js') }}"></script>
</body>

</html>