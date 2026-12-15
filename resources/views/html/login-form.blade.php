<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Đăng nhập</title>
    <link rel="stylesheet" href="{{ asset('frontend/css/mobile/login-form_mobile.css') }}" media="(max-width: 600px)" />

<link rel="stylesheet" href="{{ asset('frontend/css/login-form.css') }}" media="(min-width: 601px)" />

<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>

</head>


<body>
    <div class="container" id="container">
       
        <div class="form-container sign-in">
            <form id="signInForm" method="post">
                <h1>Đăng Nhập</h1>
                <div class="social-icons">
                    <a href="" class="icon"><i class="fa-brands fa-tiktok"></i></a>
                    <a href="" class="icon"><i class="fa-brands fa-instagram"></i></a>
                    <a href="" class="icon"><i class="fa-brands fa-facebook"></i></a>
                    <a href="" class="icon"><i class="fa-brands fa-github"></i></a>
                </div>
                <input type="hidden" name="action" class="action" value="signin">
                <input type="text" name="username" class="username_login" placeholder="Tên tài khoản" value="" required />
                <input type="password" name="password" class="password_login" placeholder="Mật khẩu" value="" required />
                <label for="" id="result_login"></label>
                <a href="{{ route('forgot_password') }}">Quên mật khẩu?</a>
                <button type="submit" id="loginBtn">Đăng Nhập</button>
                <a href="{{ route('home') }}">Quay lại trang chủ</a>
            </form>
        </div>
        <div class="form-container sign-up">
            <form id="signUpForm" method="post" enctype="multipart/form-data">
                @csrf
                <h1>Tạo tài khoản</h1>
                <div class="social-icons">
                    <a href="" class="icon"><i class="fa-brands fa-tiktok"></i></a>
                    <a href="" class="icon"><i class="fa-brands fa-instagram"></i></a>
                    <a href="" class="icon"><i class="fa-brands fa-facebook"></i></a>
                    <a href="" class="icon"><i class="fa-brands fa-github"></i></a>
                </div>
                <input type="hidden" name="action" class="action" value="signup">
                <input type="text" name="username" class="username_signup" placeholder="Tên tài khoản" value="" required />
                <input type="email" name="email" class="email_signup" placeholder="Email" id="" value="" required>
                <input type="password" name="password" class="password_signup" placeholder="Mật khẩu" value="" required />
                <input type="password" name="confirmPassword" class="confirmpassword_signup" placeholder="Xác nhận mật khẩu" value="" required />
                <label for="" id="result_signup"></label>
                <button type="submit" id="registerBtn">Đăng Ký</button>
                <a href="{{ route('home') }}">Quay lại trang chủ</a>
            </form>
        </div>
        <div class="toggle-container">
            <div class="toggle">
                <div class="toggle-panel toggle-left">
                    <h1>Chào Mừng Trở Lại!</h1>
                    <p>Nhập thông tin cá nhân để sử dụng tất cả các tính năng</p>
                    <button class="hidden" id="login">Đăng Nhập</button>
                </div>
                <div class="toggle-panel toggle-right">
                    <h1>Xin Chào, Bạn!</h1>
                    <p>Đăng ký với thông tin cá nhân để sử dụng tất cả các tính năng</p>
                    <button class="hidden" id="register">Đăng Ký</button>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        const loginUrl = "{{ route('login') }}";
        const csrfToken = "{{ csrf_token() }}";
        const homeUrl = "{{ route('home') }}";
        const dangnhapUrl = "{{ route('dangnhap') }}";

    </script>
    
    
    <script src="{{ asset('frontend/js/login-form.js') }}"></script>
   
     
</body>

</html>