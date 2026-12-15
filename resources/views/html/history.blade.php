<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>

    <link rel="stylesheet" href="{{ asset('frontend/css/mobile/history-mobile.css') }}" media="(max-width: 700px)" />

    <link rel="stylesheet" href="{{ asset('frontend/css/tablet/history-tablet.css') }}" media="(min-width: 701px) and (max-width: 1024px)" />
    
    <link rel="stylesheet" href="{{ asset('frontend/css/history.css') }}" media="(min-width: 1025px)" />
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    
</head>

<body>
   @include('header');
   <div class="container">
    <div class="content">
        @if(isset($bill) && $bill->isNotEmpty())
        @foreach($bill as $row)
            <div class="order">
                <div class="order-header">
                    <div class="order-status">
                        HOÀN THÀNH
                    </div>
                </div>
                <div class="order-body">
                    <img alt="Product image" height="80" src="{{ asset($row->image_url) }}" width="80"/>
                    <div class="order-info">
                        <div class="product-name">
                            {{ $row->name }}
                        </div>
                        <div class="product-details">
                            Địa điểm: {{ $row->categoryName }}
                            <br/>
                            Ngày đặt: {{ $row->date }}
                        </div>
                        <div class="product-quantity">
                            x1
                        </div>
                    </div>
                </div>
                <div class="order-footer">
                    <div class="order-total">
                        Thành tiền: {{number_format($row->price, 0, ',', '.') }}₫
                    </div>
                    <div class="order-actions">
                        <a href="{{ route('feedback',['billID'=>$row->ID]) }}">Đánh giá</a>
                        <a href="{{ route('getbill',['tourID'=>$row->tourID]) }}">Mua lại</a>
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <div class="message-container">
            <div class="icon">
                <i class="fas fa-info-circle"></i>
            </div>
            <div class="message">Chưa có giao dịch nào được thực hiện</div>
        </div>
    @endif
    
    </div>
</div>
   @include('footer')
    <script src="{{ asset('frontend/js/history.js') }}"></script>
</body>
</html>