<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Website du lịch</title>
    <link rel="shortcut icon" type="image/png" href="{{ asset('frontend/img/icons8-tourism-20.png') }}" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

<link rel="stylesheet" href="{{ asset('frontend/css/mobile/bill-mobile.css') }}" media="(max-width: 700px)" />

<link rel="stylesheet" href="{{ asset('frontend/css/tablet/bill-tablet.css') }}" media="(min-width: 701px) and (max-width: 1024px)" />

<link rel="stylesheet" href="{{ asset('frontend/css/bill.css') }}" media="(min-width: 1025px)" />
</head>

<body>
    @include('header');
    <div class="container">
        <div class="section">
            <div class="section-header">Thông tin Tour</div>
            <div class="section-content">
                <p><strong>Tên tour: </strong>{{ $tour->name }}</p>
                <p><strong>Địa điểm: </strong>{{ $tour->categoryID }} </p>
                <p><strong>Đã được đặt: </strong>{{ $tour->booked_count }}</p>
                <p><strong>Giá tour: </strong>{{ number_format($tour->price, 0, ',', '.') }} VNĐ </p>
            </div>
        </div>
        <div class="section">
            <div class="section-header">Thông tin đặt Tour</div>
            <div class="section-content">
                <form method="post" class="InsertBill" action="{{ route('InsertBill') }}">
                    @csrf
                    <div class="form-group">
                        <input type="hidden" name="price" id="price" value="{{ $tour->price }}">
                        <input type="hidden" name="userID" id="userID" value="{{ $user->id }}">
                        <input type="hidden" name="tourID" id="tourID" value="{{ $tour->tourID }}">
                        <label for="username">Tên người dùng</label>
                        <input type="text" id="username" name="username" value="{{ $user->username }}" readonly>
                    </div>
                    <div class="form-group">
                        <label for="tourname">Tên tour</label>
                        <input type="text" id="tourname" value="{{ $tour->name}}" readonly>
                    </div>
                    <div class="form-group">
                        <label for="phone">Điện thoại</label>
                        <input type="text" id="phone" name="phone" value="{{ $user->SDT }}">
                    </div>
                    <div class="form-group">
                        <label for="email">E-mail</label>
                        <input type="email" id="email" name="email" value="{{ $user->email }}" readonly>
                    </div>
                    <div class="form-group">
                        <label for="booking_time">Thời gian đặt</label>
                        <input type="text" id="booking_time" name="booking_time" value="" readonly>
                    </div>
                    <button type="submit" class="button">Thanh toán</button>
                </form>
               
                <p class="total">Tổng tiền thanh toán: {{ number_format($tour->price, 0, ',', '.') }} VNĐ</p>
            </div>
        </div>
        <div class="section">
            <div class="section-header">Thanh toán</div>
            <div class="section-content">
                <p>Quý khách vui lòng thanh toán tại Công ty du lịch Xứ Đà (Dacotours)</p>
            </div>
        </div>
    </div>
    <script>
        const homeURL="{{ route('home') }}";
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const bookingTimeInput = document.getElementById('booking_time');
            const now = new Date();
            
            // Định dạng ngày giờ (dd/mm/yyyy HH:MM)
            const formattedDate = now.toLocaleString('vi-VN', {
                day: '2-digit',
                month: '2-digit',
                year: 'numeric',
             
            });
    
            // Gán giá trị thời gian hiện tại vào input
            bookingTimeInput.value = formattedDate;
        });
    </script>
    @include("footer")
    <script src="{{ asset('frontend/js/bill.js') }}"></script>
</body>

</html>