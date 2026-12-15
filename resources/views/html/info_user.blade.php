<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('frontend/css/mobile/info_mobile.css') }}" media="(max-width: 700px)" />

    <link rel="stylesheet" href="{{ asset('frontend/css/tablet/info_tablet.css') }}" media="(min-width: 701px) and (max-width: 1024px)" />

    <link rel="stylesheet" href="{{ asset('frontend/css/info.css') }}" media="(min-width: 1025px)" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</head>

<body>
    @include('header');
    <div class="banner">
        <h1>THÔNG TIN TÀI KHOẢN</h1>
    </div>
    <div class="container">
        <div class="info">
            

                <section class="pages my-account-page section-padding">
	
				<div class="row">
    <div class="col-xs-12 col-sm-12">
        <div class="padding60">
            <div class="prament-area main-input" id="doitk">
                <ul class="panel-group" id="accordion">
                    <li class="panel">
                        <div class="account-title" data-target="#collapse1" >
                            <label>
                                <a href="#" onclick="myFunction('Option 1')">Thông tin cá nhân</a>
                            </label>
                        </div>
                        <div id="collapse1" class="panel-collapse collapse in">
                            <div class="single-log-info">
                                <div class="bulling-title">
                                    <b>
                                        <?php if (isset($_COOKIE['doimk'])) {
                                            echo $_COOKIE['doimk'];
                                        } ?>
                                    </b>
                                    <div class="custom-input">
                                        <form action="{{ route('updateuser') }}" method="post">
                                            @csrf
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <input type="text" name="ho" class="ho" value="{{ $user->ho }}" placeholder="Họ" />
                                                </div>
                                                <div class="col-md-6">
                                                    <input type="text" name="ten" class="ten" value="{{ $user->ten }}" placeholder="Tên" />
                                                </div>
                                            </div>
                                            <input type="text" name="username" class="username" value="{{ $user->username }}" placeholder="Tài khoản" />
                                            <input type="email" name="email" class="email" value="{{ $user->email }}" placeholder="Email" />
                                            <input type="tel" name="sdt" class="sdt" value="{{ $user->SDT }}" placeholder="Số điện thoại" />
                                            <label for="" id="result">
                                                @if (session('error'))
                                                    <span style="color: red;">{{ session('error') }}</span>
                                                @elseif (session('success'))
                                                    <span style="color: green;">{{ session('success') }}</span>
                                                @endif
                                            </label>
                                            <button type="submit_tt">Lưu</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li class="panel">
    <div class="account-title" data-target="#collapse4">
        <label>
            <a href="#" onclick="togglePasswordChange()">Đổi mật khẩu</a>
        </label>
    </div>
    <<div id="collapse4" class="panel-collapse collapse">
    <div class="single-log-info">
        <div class="custom-input">
            <form action="{{ route('change_passwordUser') }}" method="POST">
                @csrf
                <input 
                    type="password" 
                    placeholder="Mật khẩu hiện tại .. " 
                    name="MatKhauHienTai" 
                    minlength="6" 
                    required 
                />

                <input 
                    type="password" 
                    placeholder="Mật khẩu mới .. " 
                    name="MatKhauMoi" 
                    minlength="8" 
                    maxlength="16" 
                    required 
                />

                <input 
                    type="password" 
                    placeholder="Xác nhận lại mật khẩu .." 
                    name="MatKhauXN" 
                    minlength="8" 
                    maxlength="16" 
                    required 
                />

                <div class="submit-text text-left">
                    <button type="submit">Lưu</button>
                </div>
            </form>
        </div>
    </div>
</div>

                </ul>
            </div>
        </div>
    </div>
</div>

</section>
            </div>
            
        </div>
    </div>
    @include('footer')
    <script>
        const home="{{ route('home') }}";
        
        const csrfToken = "{{ csrf_token() }}";
       
    </script>                               
    <script src="{{ asset('frontend/js/info.js') }}"></script>
</body>

</html>