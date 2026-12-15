<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('frontend/css/mobile/nuithantai-mobile.css') }}" media="(max-width: 700px)" />

    <link rel="stylesheet" href="{{ asset('frontend/css/tablet/nuithantai-tablet.css') }}" media="(min-width: 701px) and (max-width: 1024px)" />
    
    <link rel="stylesheet" href="{{ asset('frontend/css/nuithantai.css') }}" media="(min-width: 1025px)" />
    
    <link rel="shortcut icon" type="image/png" href="{{ asset('frontend/img/icons8-tourism-20.png') }}" />
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    
</head>

<body>
   @include('header');
    <div class="anh">
        <div class="content">
            <p>Núi thần tài</p>
            <span class="span1"><i class="fa-sharp fa-solid fa-location-dot"></i> Đà Nẵng,
                VIETNAM</span>
            <span class="span2">Núi Thần Tài (hay Công Viên Suối Khoáng Nóng Thần Tài) toạ lạc tại
                thôn Phú Túc, xã Hoà Phú, huyện Hoà Vang, thành phố...</span>

            <a href="" onclick="event.preventDefault();"><u>Xem thêm</u> </a>
            <i id="triangle" class="fa-solid fa-caret-left"></i>
            <span class="span3">Thời gian tuyệt nhất <br />
                để đến</span>
            <span class="span4">Thời lượng lý tưởng</span>
            <span class="span5">THG 2</span>
            <span class="span6">3 ngày</span>
            <span class="span7">Lễ hội pháo hoa quốc tế Đà Nẵng </span>
        </div>
        <div class="list1">
            <div class="item">
                <img src="{{ asset('frontend/img/Núi thần tài/14934312475544.jpg') }}" alt="" />
            </div>
            <div class="item">
                <img src="{{ asset('frontend/img/Núi thần tài/cong-vien-nuoc-nui-than-tai-4.jpg') }}" alt="" />
            </div>
            <div class="item">
                <img src="{{ asset('frontend/img/Núi thần tài/khach-san-ebisu-nui-than-tai-da-nang.jpg') }}" alt="" />
            </div>
            <div class="item">
                <img src="{{ asset('frontend/img/Núi thần tài/IMG_9358(1).jpg') }}" alt="" />
            </div>
            <div class="item">
                <img src="{{ asset('frontend/img/Núi thần tài/png.png') }}" alt="" />
            </div>
            
        </div>
        <div class="slider">
            <div class="list">
                <div class="item">
                    <img src="{{ asset('frontend/img/Núi thần tài/14934312475544.jpg') }}" alt="" />
                </div>
                <div class="item">
                    <img src="{{ asset('frontend/img/Núi thần tài/cong-vien-nuoc-nui-than-tai-4.jpg') }}" alt="" />
                </div>
                <div class="item">
                    <img src="{{ asset('frontend/img/Núi thần tài/khach-san-ebisu-nui-than-tai-da-nang.jpg') }}" alt="" />
                </div>
                <div class="item">
                    <img src="{{ asset('frontend/img/Núi thần tài/IMG_9358(1).jpg') }}" alt="" />
                </div>
                <div class="item">
                    <img src="{{ asset('frontend/img/Núi thần tài/png.png') }}" alt="" />
                </div>                
            </div>
            <div class="buttons">
                <button class="prev"><i class="fa-solid fa-chevron-left"></i></button>
                <button class="next"><i class="fa-solid fa-arrow-right"></i></button>
            </div>
            <ul class="dots">
                <li class="active"></li>
                <li></li>
                <li></li>
                <li></li>
                <li></li>
            </ul>
        </div>
        <div class="infomation">
            <p>
                Núi Thần Tài (hay Công Viên Suối Khoáng Nóng Thần Tài) toạ lạc tại
                thôn Phú Túc, xã Hoà Phú, huyện Hoà Vang, thành phố Đà Nẵng. Đây là
                khu du lịch sinh thái nổi tiếng ở Đà Nẵng, trực thuộc khu bảo tồn
                thiên nhiên Bà Nà Núi Chúa. Với tổng diện tích hơn 60 héc-ta, có thể
                miêu tả Công Viên Suối Khoáng Nóng Thần Tài như một “ốc đảo nghỉ
                dưỡng” giữa không gian rừng nguyên sinh bạt ngàn.
            </p>
        </div>
    </div>
    <h1 class="h1">Các hoạt động ở Núi Thần Tài</h1>
    <div class="dichvu">
        @foreach($tour as $row)
            <div>
                <img src="{{ asset($row->image_url) }}" alt="">
                <p>{{ $row->name }}</p>
                <span>{{ $row->type1 }}</span><span>{{ $row->type2 }}</span>
                <p>
                    <i class="fa-solid fa-star"></i>
                    <span>{{ $row->rate }}</span>
                    ({{ $row->review_count }})
                    {{ number_format($row->booked_count, 0, ',', '.') }}+ Đã được đặt
                </p>
                <p><u>đ</u>{{ number_format($row->price, 0, ',', '.') }}</p>
                <a href="{{ route('getbill', ['tourID' => $row->tourID]) }}" class="btn">Mua ngay</a>
            </div>
        @endforeach
    </div>
    <h1>Top điểm du lịch Núi Thần Tài</h1>
    <div class="diadiemdulich">
        @foreach($tourist as $row)
        <div>
            <img src="{{ asset($row->image_url) }}" alt="">
            <p>{{ $row->touristName }}</p>
            <span>{{ $row->tourist_destination }}</span>
            <a href="">Khám phá <i class="fa-solid fa-chevron-right"></i></a>
        </div>
        @endforeach
    </div>
    <h1>Đánh giá của khách hàng</h1>
    <div class="feedback">
        <div class="list-feedback">
        @foreach($feedbackData as $feedbackPair) 
        <div class="item">
            @foreach($feedbackPair as $feedback)
                <div class="list-item">
                    @for($i=0; $i < $feedback->rate ; $i++)
                        <i class="fa-solid fa-star"></i>
                    @endfor
                    <p class="danhgia">Đánh giá cho: <span>{{ $feedback->tourname }}</span></p>
                    <p class="nguoidung"> Người dùng: {{ $feedback->username }}</p>
                    <p class="content">{{ $feedback->content }}</p>
                </div>
            @endforeach
        </div>
    @endforeach
    </div>
        <div class="buttonss">
            <button class="prev1"><i class="fa-solid fa-chevron-left"></i></button>
            <button class="next1"><i class="fa-solid fa-chevron-right"></i></button>
        </div>
    </div>
    <div class="feedback-mobile">
        <div class="list-feedback">
            @foreach($feedbackDataMobile as $feedback)
                <div class="item">
                    <div class="list-item">
                        @for($i=0; $i < $feedback->rate ; $i++)
                           <i class="fa-solid fa-star"></i>
                        @endfor
                        <p class="danhgia">Đánh giá cho: <span>{{ $feedback->tourname }}</span></p>
                        <p class="nguoidung">Người dùng: {{ $feedback->username }}</p>
                        <p class="content">{{ $feedback->content }}</p>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="buttonss">
            <button class="prev1"><i class="fa-solid fa-chevron-left"></i></button>
            <button class="next1"><i class="fa-solid fa-chevron-right"></i></button>
        </div>
    </div>
    <h1 class="h1xuhuong">Xu hướng</h1>
    <div class="xuhuong">
        <div class="slider-img">
            <div class="list-item">
                <div class="item">
                    <div class="item1">
                        <img src="{{ asset('frontend/img/banahill/ba-na-1hills.jpg') }}" alt="" /><a>Bà Nà Hills</a>
                    </div>
                    <div class="item2">
                        <img src="{{ asset('frontend/img/ban-dao-son-tra-3-1024x550.webp') }}" alt="" /><a>Bán Đảo Sơn Trà</a>
                    </div>
                    <div class="item3">
                        <img src="{{ asset('frontend/img/ngũ hành sơn.jpg') }}" alt="" /><a>Ngũ Hành Sơn</a>
                    </div>
                    <div class="item4">
                        <img src="{{ asset('frontend/img/culaocham.jpg') }}" alt="" /><a>Hội An</a>
                    </div>
                    
                </div>
            </div>
        </div>
        <div class="buttonsss">
            <button class="prev2"><i class="fa-solid fa-chevron-left"></i></button>
            <button class="next2"><i class="fa-solid fa-chevron-right"></i></button>
        </div>
        <div class="content1">
            <p>
                Khu du lịch Núi Thần Tài hay còn gọi Công viên suối khoáng nóng Núi Thần Tài là khu Công viên giải trí
                với nhiều cảnh quan thiên nhiên đẹp, khí hậu mát mẻ, phong cách thiết kế độc đáo, được sử dụng nhiều
                chất liệu khác biệt và gần gũi với tự nhiên. Những bồn tắm được làm hoàn toàn bằng những khối đá tự
                nhiên do những nghệ nhân làng đá Non Nước dày công cắt gọt, tạo thành. Lần đầu tiên tại Việt Nam, có
                những sản phẩm tắm khoáng cùng với trà, rượu, cà phê, sữa, bùn và đặc biệt là tắm khoáng nóng theo văn
                hóa Nhật Bản mà thường được gọi là tắm ONSEN (tắm tiên). <br>

                Đến với Công viên Suối khoáng nóng Núi Thần Tài bạn sẽ được hưởng những dịch vụ từ đội ngũ chuyên
                nghiệp, điều hành bởi những chuyên gia đến từ Nhật Bản, nơi được mệnh danh là quê hương của nước khóang
                nóng. Riêng với du khách Việt Nam, đây sẽ là một trải nghiệm du lịch quốc tế ngay giữa lòng Đà Nẵng,
                mang lại cho bạn những cảm giác khác biệt không đơn thuần chỉ là tắm khoáng nóng.
            </p>
        </div>
        <a href="#!" class="xemthem"><u>Xem thêm</u></a>
        <a href="#!" class="xemithon"><u>Xem ít hơn</u></a>
    </div>
    <h1>Những câu hỏi phổ biến về Núi Thần Tài</h1>

    <div class="thongtin">
        <div>
            <h2>Núi Thần Tài thành phố Đà Nẵng ở đâu ?</h2>
            <i id="up" class="fa-solid fa-chevron-up"></i>
            <i id="down" class="fa-solid fa-chevron-down"></i>
            <p>
                Bán Đảo Sơn Trà là một bán đảo nằm ở phường Thọ Quang, quận Sơn Trà,
                phía bắc thành phố Đà Nẵng, tỉnh Quảng Nam, miền Trung Việt Nam. Bản
                Đảo này nằm giữa biển Đông và thành phố Đà Nẵng, tạo ra một vùng đất
                nằm ngay tại cửa ngõ biển của thành phố.
            </p>
        </div>
        <div>
            <h2>Cách di chuyển đến Núi thần tài từ Đà Nẵng?</h2>
            <i id="up" class="fa-solid fa-chevron-up"></i>
            <i id="down" class="fa-solid fa-chevron-down"></i>
            <p>
                Bán đảo Sơn Trà nằm ở phía đông bắc thành phố Đà Nẵng, cách trung tâm
                thành phố khoảng 10 kilomét. Bạn có thể đến Bán Đảo Sơn Trà bằng xe ô
                tô hoặc xe máy từ trung tâm thành phố Đà Nẵng. Khi chọn các tour du
                lịch bán đảo Sơn Trà trên TRAVLES, bạn sẽ được cung cấp dịch vụ đưa
                đón miễn phí từ khách sạn đến đảo. Tham khảo thêm thông tin ở mục “Chi
                tiết gói dịch vụ” của các tour bên trên.
            </p>
        </div>
        <div>
            <h2>Tham quan Núi thần tài mùa nào đẹp nhất?</h2>
            <i id="up" class="fa-solid fa-chevron-up"></i>
            <i id="down" class="fa-solid fa-chevron-down"></i>
            <p>
                Thời gian lý tưởng để đi du lịch đảo Sơn Trà là vào mùa khô, khoảng từ
                tháng 2 đến tháng 8. Lúc này thời tiết khô ráo, tạo điều kiện thuận
                lợi cho việc di chuyển và tham quan đảo. Tuy nhiên, tránh thời gian từ
                tháng 10 đến tháng 11, khi bão có thể ảnh hưởng đến kỳ nghỉ của bạn.
                Đảm bảo kiểm tra dự báo thời tiết trước khi bạn đến để có một trải
                nghiệm tốt nhất tại Núi Sơn Trà.
            </p>
        </div>
        <div>
            <h2>Ăn gì ở Núi thần tài thành phố Đà Nẵng?</h2>
            <i id="up" class="fa-solid fa-chevron-up"></i>
            <i id="down" class="fa-solid fa-chevron-down"></i>
            <p>
                Bán đảo Sơn Trà ở Đà Nẵng nổi tiếng với ẩm thực phong phú như hải sản
                tươi ngon và đa dạng như tôm hùm, tôm sú, cá mú, bạch tuộc, cá lá,
                cua, ghẹ, cá chình. Ngoài ra, du khách cũng có thể thưởng thức thịt
                thú rừng và các loại rau rừng tự nhiên tại đảo. Một đặc sản khác của
                Núi Sơn Trà là rượu dừa, được làm từ nếp cái và men ủ trong trái dừa
                nhỏ, giữ nguyên được vị thanh ngọt dễ chịu của nước dừa.
            </p>
        </div>
        <div>
            <h2>Cần chuẩn bị những gì cho chuyến du lịch Núi thần tài?</h2>
            <i id="up" class="fa-solid fa-chevron-up"></i>
            <i id="down" class="fa-solid fa-chevron-down"></i>
            <p>
                Bạn nên chuẩn bị quần áo thoải mái và phù hợp thời tiết, mũ, kính râm,
                kem chống nắng, thuốc cá nhân và đồ bơi nếu bạn muốn tham gia chèo
                kayak hoặc tắm biển. Vì nhiều nơi ở đây không chấp nhận thanh toán
                bằng thẻ, bạn nên cầm theo một ít tiền mặt cho các chi phí cá nhân như
                mua sắm hoặc tham gia các trò chơi ngoài. *Đừng quên lưu voucher đặt
                tour hay hoạt động trên điện thoại và mang giấy tờ cá nhân như CCCD để
                tham gia.
            </p>
        </div>
    </div>

   @include('footer')
    <script src="{{ asset('frontend/js/nuithantai.js') }}"></script>
</body>

</html>