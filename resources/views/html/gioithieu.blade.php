<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('frontend/css/mobile/gioithieu-mobile.css') }}" media="(max-width: 700px)" />

<link rel="stylesheet" href="{{ asset('frontend/css/tablet/gioithieu-tablet.css') }}" media="(min-width: 701px) and (max-width: 1024px)" />

<link rel="stylesheet" href="{{ asset('frontend/css/gioithieu.css') }}" media="(min-width: 1025px)" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

</head>

<body>
    @include('header');
    <div class="img">
        <img src="{{ asset('frontend/img/eak9nggb8r9snmlj1get.png') }}" alt="" />
        <h1>Bạn đang tìm kiếm những địa điểm du lịch thú vị</h1>
        <h2>Du lịch thả ga cùng TRAVELS</h2>
    </div>
    <div class="gioithieu">
        <p>TRAVELS là gì ?</p>
        <p>
            TRAVELS đem đến cho bạn sự tiện lợi để khám phá các trải nghiệm mới mẻ
            mọi lúc, mọi nơi
        </p>
        <p>
            Bạn muốn khám phá các hoạt động xung quanh? Ưu đãi cuối tuần giá tốt?
            Hay chỉ cần đi từ A đến B khi bạn đang du lịch? TRAVELS có tất cả những
            điều đó, và hơn thế nữa. Bạn chỉ cần một cú chạm tay để tận hưởng trọn
            vẹn.
        </p>
    </div>
    <div class="sumenh">
        <p>Sứ mệnh</p>
        <p>
            TRAVELS đưa thế giới đến gần nhau hơn bằng những trải nghiệm du lịch.
        </p>
        <p>
            TRAVELS là cầu nối đưa bạn tới một thế giới đầy những trải nghiệm và
            khám phá mới từ trong nước ra tới nước ngoài.
        </p>
    </div>
    <div class="camket">

        <p>Cam kết</p>

        <div>
            <img src="{{ asset('frontend/img/khinhkhicau.png') }}" alt="" />
            <p>Tiện lợi & Nhanh chóng</p>
            <p>Khám phá,đặt mua và lên đường - du lịch thật dễ dàng và nhanh chóng với TRAVELS</p>
        </div>
        <div>
            <img src="{{ asset('frontend/img/laban.png') }}" alt="" />
            <p>Du lịch như Local</p>
            <p>TRAVELS nằm lòng các bí kíp ăn chơi tại hàng nghìn điểm đến du lịch</p>
        </div>
        <div>
            <img src="{{ asset('frontend/img/camera.png') }}" alt="" />
            <p>Khám phá mới,Trải nghiệm mới</p>
            <p>TRAVELS liên tục săn tìm các trải nghiệm mới mẻ và thú vị dành cho bạ
            <nav></nav>
            </p>
        </div>

    </div>
    @include('footer')
    <script src="{{ asset('frontend/js/gioithieu.js') }}"></script>
</body>

</html>