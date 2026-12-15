<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link rel="shortcut icon" type="" href="{{ asset('frontend/img/icons8-tourism-20.png') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    
    <link rel="stylesheet" href="{{ asset('frontend/css/mobile/hoian-mobile.css') }}" media="(max-width: 700px)" />
    
    <link rel="stylesheet" href="{{ asset('frontend/css/tablet/hoian-tablet.css') }}" media="(min-width: 701px) and (max-width: 1024px)" />
    
    <link rel="stylesheet" href="{{ asset('frontend/css/hoian.css') }}" media="(min-width: 1025px)" />
    
</head>

<body>
    @include('header');
    <div class="anh">
        <div class="content">
            <p>Hội An</p>
            <span class="span1"><i class="fa-sharp fa-solid fa-location-dot"></i> Đà Nẵng,
                VIETNAM</span>
            <span class="span2">Hội An là thành phố cổ nằm ở miền Trung Việt Nam, cách Đà Nẵng khoảng
                30 km về phía Nam. Nổi tiếng với kiến trúc...</span>

            <a href="" onclick="event.preventDefault();"><u>Xem thêm</u> </a>
            <i id="triangle" class="fa-solid fa-caret-left"></i>
            <span class="span3">Thời gian tuyệt nhất <br />
                để đến</span>
            <span class="span4">Thời lượng lý tưởng</span>
            <span class="span5">THG 2</span>
            <span class="span6">3 ngày</span>
            <span class="span7">Lễ hội Nguyễn Tử Nghiêm</span>
        </div>
        <div class="list1">
            <div class="item">
                <img src="{{ asset('frontend/img/Hội An/chua-cau-hoi-an-2.jpg') }}" alt="" />
            </div>
            <div class="item">
                <img src="{{ asset('frontend/img/Hội An/dia-diem-du-lich-hoi-an-1.webp') }}" alt="" />
            </div>
            <div class="item">
                <img src="{{ asset('frontend/img/Hội An/Phố-Cổ-Hội-An1.jpg') }}" alt="" />
            </div>
            <div class="item">
                <img src="{{ asset('frontend/img/Hội An/shutterstock-492044509_main_1479291993715.jpeg') }}" alt="" />
            </div>
            <div class="item">
                <img src="{{ asset('frontend/img/Hội An/vietnam-hội-an-reflections-asia.jpg') }}" alt="" />
            </div>
            
        </div>
        <div class="slider">
            <div class="list">
                <div class="item">
                    <img src="{{ asset('frontend/img/Hội An/chua-cau-hoi-an-2.jpg') }}" alt="" />
                </div>
                <div class="item">
                    <img src="{{ asset('frontend/img/Hội An/dia-diem-du-lich-hoi-an-1.webp') }}" alt="" />
                </div>
                <div class="item">
                    <img src="{{ asset('frontend/img/Hội An/Phố-Cổ-Hội-An1.jpg') }}" alt="" />
                </div>
                <div class="item">
                    <img src="{{ asset('frontend/img/Hội An/shutterstock-492044509_main_1479291993715.jpeg') }}" alt="" />
                </div>
                <div class="item">
                    <img src="{{ asset('frontend/img/Hội An/vietnam-hội-an-reflections-asia.jpg') }}" alt="" />
                </div>
                
            </div>
            <div class="buttons">
                <button class="prev"><i class="fa-solid fa-chevron-left"></i></button>
                <button class="next">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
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
                Hội An là thành phố cổ nằm ở miền Trung Việt Nam, cách Đà Nẵng khoảng
                30 km về phía Nam. Nổi tiếng với kiến trúc độc đáo, phong cách Nhật
                Bản, Trung Quốc và Châu Âu, Hội An được UNESCO công nhận là Di sản Văn
                hóa Thế giới. Thành phố này là điểm đến lý tưởng để khám phá nét đẹp
                truyền thống, tham quan các di tích lịch sử và thưởng thức ẩm thực đặc
                sản địa phương.
            </p>
        </div>
    </div>
    <h1 class="h1">Các Địa điểm du lịch Hội An</h1>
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
    <h1>Top điểm du lịch Hội An</h1>
    <div class="diadiemdulich">
        @foreach($tourist as $row)
        <div>
            <img src="{{ asset($row->image_url) }}" alt="">
            <p>{{ $row->touristName }}</p>
            <span>{{ $row->tourist_destination }}</span>
            <a href="" onclick="event.preventDefault();" >Khám phá <i class="fa-solid fa-chevron-right"></i></a>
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
                        <img src="{{ asset('frontend/img/Núi thần tài/14934312475544 (1).jpg') }}" alt="" /><a>Núi thần tài</a>
                    </div>
                    <div class="item2">
                        <img src="{{ asset('frontend/img/ban-dao-son-tra-3-1024x550.webp') }}" alt="" /><a>Bán Đảo Sơn Trà</a>
                    </div>
                    <div class="item3">
                        <img src="{{ asset('frontend/img/ngũ hành sơn.jpg') }}" alt="" /><a>Ngũ Hành Sơn</a>
                    </div>
                    <div class="item4">
                        <img src="{{ asset('frontend/img/banahill/ba-na-1hills.jpg') }}" alt="" /><a>Bà Nà Hills</a>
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
                Hội An là một thành phố cổ kính nằm ở miền Trung Việt Nam, cách thành
                phố Đà Nẵng khoảng 30 km về phía Nam. Với lịch sử hàng trăm năm tuổi,
                Hội An nổi tiếng với kiến trúc độc đáo, kết hợp tinh tế giữa các phong
                cách Nhật Bản, Trung Quốc và Châu Âu. Ngôi làng cổ kính này đã được
                UNESCO công nhận là Di sản Văn hóa Thế giới vào năm 1999.Du khách đến
                với Hội An sẽ lạc vào không gian yên bình, được chiêm ngưỡng những
                ngôi nhà cổ, cầu Nhật Bản truyền thống và khám phá các làng nghề thủ
                công mỹ nghệ độc đáo. Ngoài ra, Hội An còn nổi tiếng với ẩm thực đường
                phố độc đáo, từ bánh mì Việt Nam đến các món hải sản tươi ngon.Bên
                cạnh những di tích lịch sử và văn hóa, Hội An cũng thu hút du khách
                bởi phong cảnh thiên nhiên tuyệt đẹp, với bãi biển Cửa Đại, sông Thu
                Bồn yên bình và nhiều danh lam thắng cảnh khác. Đây là một điểm đến lý
                tưởng để khám phá nét đẹp truyền thống của Việt Nam.
            </p>
        </div>
        <a href="" onclick="event.preventDefault();" class="xemthem"><u>Xem thêm</u></a>
        <a href="" onclick="event.preventDefault();" class="xemithon"><u>Xem ít hơn</u></a>
    </div>
    <h1>Những câu hỏi phổ biến về Hội An</h1>
    <div class="thongtin">
        <div>
            <h2>Hội An Đà Nẵng nổi tiếng vì điều gì?</h2>
            <i id="up" class="fa-solid fa-chevron-up"></i>
            <i id="down" class="fa-solid fa-chevron-down"></i>
            <p>
                Hội An nổi tiếng với phố cổ được UNESCO công nhận, mang kiến trúc đa
                dạng của Việt Nam, Nhật Bản, Trung Quốc và Pháp. Thành phố này hấp dẫn
                bởi lễ hội đèn lồng lung linh, ẩm thực phong phú như cao lầu, mì
                Quảng, và các làng nghề truyền thống. Hội An còn có chợ đêm sôi động
                và bãi biển An Bàng tuyệt đẹp, thu hút du khách từ khắp nơi.
            </p>
        </div>
        <div>
            <h2>Có phù hợp cho trẻ em và gia đình không?</h2>
            <i id="up" class="fa-solid fa-chevron-up"></i>
            <i id="down" class="fa-solid fa-chevron-down"></i>
            <p>
                Hội An phù hợp cho trẻ em và gia đình nhờ không gian yên tĩnh, an
                toàn, nhiều hoạt động thủ công và khám phá văn hóa, cùng ẩm thực phong
                phú.
            </p>
        </div>
        <div>
            <h2>Cách tốt nhất để trải nghiệm Hội An là gì?</h2>
            <i id="up" class="fa-solid fa-chevron-up"></i>
            <i id="down" class="fa-solid fa-chevron-down"></i>
            <p>
                Cách tốt nhất để trải nghiệm Hội An là đi bộ khám phá phố cổ với kiến
                trúc đa dạng và đèn lồng lung linh. Tham gia làm đèn lồng và các hoạt
                động thủ công tại làng nghề truyền thống. Thưởng thức ẩm thực địa
                phương như cao lầu, mì Quảng, và bánh mì Hội An. Thăm chợ đêm Hội An
                để mua sắm và thưởng thức ẩm thực đường phố. Thư giãn tại bãi biển An
                Bàng với cảnh đẹp và nước biển trong xanh.
            </p>
        </div>
        <div>
            <h2>Có phù hợp cho du khách có ngân sách hạn chế không?</h2>
            <i id="up" class="fa-solid fa-chevron-up"></i>
            <i id="down" class="fa-solid fa-chevron-down"></i>
            <p>
                Hội An rất phù hợp cho du khách có ngân sách hạn chế nhờ chi phí sinh
                hoạt thấp, nhiều lựa chọn ăn uống giá rẻ, chỗ ở phong phú từ homestay
                đến nhà nghỉ bình dân, và nhiều điểm tham quan miễn phí hoặc có giá vé
                phải chăng như phố cổ, chùa Cầu, và chợ đêm.
            </p>
        </div>
        <div>
            <h2>Thời điểm nào trong năm là thích hợp nhất để tham quan Hội An?</h2>
            <i id="up" class="fa-solid fa-chevron-up"></i>
            <i id="down" class="fa-solid fa-chevron-down"></i>
            <p>
                Thời điểm thích hợp nhất để tham quan Hội An là từ tháng 2 đến tháng
                4, khi thời tiết khô ráo, mát mẻ và dễ chịu. Đây là giai đoạn ít mưa,
                nhiệt độ không quá cao, rất thuận lợi cho việc khám phá phố cổ và tham
                gia các hoạt động ngoài trời.
            </p>
        </div>
    </div>

  @include('footer')
    <script src="{{ asset('frontend/js/hoian.js') }}"></script>
</body>

</html>