<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('frontend/css/mobile/lienhe-mobile.css') }}" media="(max-width: 700px)" />

<link rel="stylesheet" href="{{ asset('frontend/css/tablet/lienhe-tablet.css') }}" media="(min-width: 701px) and (max-width: 1024px)" />

<link rel="stylesheet" href="{{ asset('frontend/css/lienhe.css') }}" media="(min-width: 1025px)" />

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

</head>

<body>
   @include('header');
    <div class="body">
        <div class="left">
            <div class="thongtin">
                <h2>Thông tin liên hệ</h2>
                <i class="fa-solid fa-location-dot"></i>
                <i class="fa-regular fa-calendar-days"></i>
                <i class="fa-solid fa-phone"></i>
                <i class="fa-regular fa-envelope"></i>
                <p>Địa chỉ</p>
                <p>Thời gian làm việc</p>
                <p>Điện thoại</p>
                <p>Email</p>
                <span>
                    Số 450 Đường Trần Đại Nghĩa, <br />Điện Ngọc,Ngũ Hành Sơn,Đà <br />
                    Nẵng 550000,Việt Nam
                </span>
                <span>Thứ 2 đến Chủ nhật</span>
                <span>0879636334</span>
                <span>nguyen@vku.udn.vn</span>
                <h2>Gửi thắc mắc cho chúng tôi</h2>
                <input type="text" name="" id="" placeholder="Tên của bạn" />
                <input type="text" name="" id="" placeholder="Email của bạn" />
                <input type="text" name="" id="" placeholder="Số điện thoại" />
                <textarea name="" id="" placeholder="Nội dung"></textarea>
                <a href="">Gửi cho chúng tôi</a>
            </div>
        </div>
        <div class="right">
            <img src="{{ asset('frontend/img/Screenshot (41).png') }}" alt="" />
        </div>
    </div>
    @include('footer')
    <script src="{{ asset('frontend/js/lienhe.js') }}"></script>
</body>

</html>