<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('frontend/css/mobile/nguhanhson-mobile.css') }}" media="(max-width: 700px)" />

<link rel="stylesheet" href="{{ asset('frontend/css/tablet/nguhanhson-tablet.css') }}" media="(min-width: 701px) and (max-width: 1024px)" />

<link rel="stylesheet" href="{{ asset('frontend/css/nguhanhson.css') }}" media="(min-width: 1025px)" />

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link rel="shortcut icon" type="image/png" href="{{ asset('frontend/img/icons8-tourism-20.png') }}" />

</head>

<body>
   @include('header');
    <div class="anh">
        <div class="content">
            <p>Ngũ Hành Sơn</p>
            <span class="span1"><i class="fa-sharp fa-solid fa-location-dot"></i> Đà Nẵng, VIETNAM</span>
            <span class="span2">Ngũ Hành Sơn, còn được gọi là Non Nước, là một điểm du lịch nổi tiếng ở Đà Nẵng, Việt
                Nam. Ngũ Hành Sơn...</span>

            <a href="" onclick="event.preventDefault();"><u>Xem thêm</u> </a>
            <i id="triangle" class="fa-solid fa-caret-left"></i>
            <span class="span3">Thời gian tuyệt nhất <br> để đến</span>
            <span class="span4">Thời lượng lý tưởng</span>
            <span class="span5">THG 4</span>
            <span class="span6">1 ngày</span>
            <span class="span7">Lễ hội Phật Đản Ngũ Hành Sơn (Vesak)</span>
        </div>
        <div class="list1">

            <div class="item"><img src="{{ asset('frontend/img/nguhanhson/chua-tam-thai-danh-thang-ngu-hanh-son-da-nang-01.jpg') }}" alt=""></div>
            <div class="item"><img src="{{ asset('frontend/img/nguhanhson/Hinh-anh-nui-Ngu-Hanh-Son-troi-nhieu-may.jpg') }}" alt=""></div>
            <div class="item"><img src="{{ asset('frontend/img/nguhanhson/kinh-nghiem-tham-quan-ngu-hanh-son-cho-du-khach-du-lich-da-nang.jpg') }}" alt=""></div>
            <div class="item"><img src="{{ asset('frontend/img/nguhanhson/tham-quan-chua-linh-ung-non-nuoc-ngu-hanh-son-o-da-nang-h1.jpg') }}" alt=""></div>
            <div class="item"><img src="{{ asset('frontend/img/nguhanhson/14618056925_ec897d954f_b.jpg') }}" alt=""></div>
        </div>
        
        <div class="slider">

            <div class="list">
                <div class="item"><img src="{{ asset('frontend/img/nguhanhson/chua-tam-thai-danh-thang-ngu-hanh-son-da-nang-01.jpg') }}" alt=""></div>
                <div class="item"><img src="{{ asset('frontend/img/nguhanhson/Hinh-anh-nui-Ngu-Hanh-Son-troi-nhieu-may.jpg') }}" alt=""></div>
                <div class="item"><img src="{{ asset('frontend/img/nguhanhson/kinh-nghiem-tham-quan-ngu-hanh-son-cho-du-khach-du-lich-da-nang.jpg') }}" alt=""></div>
                <div class="item"><img src="{{ asset('frontend/img/nguhanhson/tham-quan-chua-linh-ung-non-nuoc-ngu-hanh-son-o-da-nang-h1.jpg') }}" alt=""></div>
                <div class="item"><img src="{{ asset('frontend/img/nguhanhson/14618056925_ec897d954f_b.jpg') }}" alt=""></div>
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
            <p>Ngũ Hành Sơn, còn được gọi là Non Nước, là một điểm du lịch nổi tiếng ở Đà Nẵng, Việt Nam. Ngũ Hành Sơn
                nổi tiếng với những ngọn núi đá vôi đẹp mắt và các hang động huyền bí. Điểm đặc biệt của Ngũ Hành Sơn là
                mỗi ngọn núi đại diện cho một nguyên tố trong ngũ hành: Kim, Mộc, Thủy, Hỏa và Thổ.</p>
        </div>
    </div>

    <h1 class="h1">12 Địa điểm du lịch Ngũ Hành Sơn </h1>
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
    <h1>Top điểm du lịch Ngũ Hành Sơn</h1>
    <div class="diadiemdulich">
        @foreach($tourist as $row)
        <div>
            <img src="{{ asset($row->image_url) }}" alt="">
            <p>{{ $row->touristName }}</p>
            <span>{{ $row->tourist_destination }}</span>
            <a href="" onclick="event.preventDefault();">Khám phá <i class="fa-solid fa-chevron-right"></i></a>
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
                        <img src="{{ asset('frontend/img/Núi thần tài/14934312475544 (1).jpg') }}" alt="" />
                        <a>Núi thần tài</a>
                    </div>
                    <div class="item2">
                        <img src="{{ asset('frontend/img/ban-dao-son-tra-3-1024x550.webp') }}" alt="" />
                        <a>Bán Đảo Sơn Trà</a>
                    </div>
                    <div class="item3">
                        <img src="{{ asset('frontend/img/ngũ hành sơn.jpg') }}" alt="" />
                        <a>Ngũ Hành Sơn</a>
                    </div>
                    <div class="item4">
                        <img src="{{ asset('frontend/img/culaocham.jpg') }}" alt="" />
                        <a>Hội An</a>
                    </div>                    
                </div>
            </div>
        </div>
        <div class="buttonsss">
            <button class="prev2"><i class="fa-solid fa-chevron-left"></i></button>
            <button class="next2"><i class="fa-solid fa-chevron-right"></i></button>
        </div>
        <div class="content1">
            <p>Ngũ Hành Sơn, còn được gọi là Non Nước, là một trong những điểm thu hút du lịch nổi tiếng tại Đà Nẵng,
                Việt Nam. Với vẻ đẹp tự nhiên tuyệt vời và không gian yên bình, Ngũ Hành Sơn thu hút hàng nghìn du khách
                mỗi năm.</p>
            <p>Ngũ Hành Sơn nổi tiếng với những ngọn núi đá vôi độc đáo và hình dáng độc đáo của chúng. Mỗi ngọn núi đại
                diện cho một nguyên tố tự nhiên khác nhau, bao gồm Kim, Mộc, Thủy, Hỏa và Thổ. Du khách có thể khám phá
                các hang động và đỉnh núi đá vôi, ngắm nhìn cảnh quan tuyệt đẹp từ trên cao và tham gia các hoạt động
                thể thao ngoài trời như leo núi và đi bộ đường dài.</p>
            <p>Ngũ Hành Sơn cũng nổi tiếng với các ngôi chùa và đền thờ tại khu vực. Du khách có thể tìm hiểu về văn hóa
                và tín ngưỡng địa phương, tham gia các nghi lễ và cầu nguyện tại các đền thờ.</p>
            <p>Hãy đến Ngũ Hành Sơn để trải nghiệm vẻ đẹp thiên nhiên tuyệt vời và khám phá những hoạt động thú vị tại
                địa điểm này. Đừng bỏ lỡ cơ hội khám phá một trong những điểm đến hấp dẫn nhất ở Đà Nẵng, Việt Nam.</p>
        </div>
        <a href="" onclick="event.preventDefault();" class="xemthem"><u>Xem thêm</u></a>
        <a href="" onclick="event.preventDefault();" class="xemithon"><u>Xem ít hơn</u></a>
    </div>
    <div class="h1">
        <h1>Những câu hỏi phổ biến về Ngũ Hành Sơn</h1>
    </div>
    <div class="thongtin">
        <div>
            <h2>Ngũ Hành Sơn Đà Nẵng nổi tiếng vì điều gì?</h2>
            <i id="up" class="fa-solid fa-chevron-up"></i>
            <i id="down" class="fa-solid fa-chevron-down"></i>
            <p>Ngũ Hành Sơn, còn được gọi là Non Nước, là một nhóm núi đá vôi nằm ở thành phố Đà Nẵng, Việt Nam. Nó nổi
                tiếng với cảnh quan thiên nhiên tuyệt đẹp và giá trị tâm linh sâu sắc. Ngũ Hành Sơn bao gồm năm ngọn núi
                đá với tên gọi theo ngũ hành: Kim Sơn, Mộc Sơn, Thủy Sơn, Hỏa Sơn và Thổ Sơn. Mỗi ngọn núi đều có một vẻ
                đẹp riêng biệt và độc đáo. Du khách đến đây có thể khám phá các hang động, tham quan các đền chùa và tận
                hưởng không gian yên bình của thiên nhiên. Ngũ Hành Sơn cũng là một điểm đến phổ biến cho những người
                tìm kiếm sự tĩnh lặng và tu tập. Với vẻ đẹp tự nhiên tuyệt vời và giá trị tâm linh, Ngũ Hành Sơn là một
                điểm đến không thể bỏ qua khi đến Đà Nẵng.</p>
        </div>
        <div>
            <h2>Có phù hợp cho trẻ em và gia đình không?</h2>
            <i id="up" class="fa-solid fa-chevron-up"></i>
            <i id="down" class="fa-solid fa-chevron-down"></i>
            <p>Ngũ Hành Sơn là một điểm đến tuyệt vời cho trẻ em và gia đình. Với cảnh quan thiên nhiên tuyệt đẹp và
                không gian yên tĩnh, đây là nơi lý tưởng để trẻ em khám phá và tận hưởng thiên nhiên. Các đỉnh núi đá và
                hang động tạo ra một không gian thú vị để trẻ em khám phá và chơi đùa. Ngoài ra, khu vực này cũng có
                nhiều hoạt động giải trí phù hợp cho gia đình như đi bộ, leo núi và tham quan hang động. Bên cạnh đó, có
                nhiều nhà hàng và quán cà phê gần đó để gia đình có thể thưởng thức các món ăn ngon và thư giãn sau khi
                khám phá. Vì vậy, Ngũ Hành Sơn là một điểm đến tuyệt vời cho trẻ em và gia đình tận hưởng kỳ nghỉ thú vị
                và ý nghĩa.</p>
        </div>
        <div>
            <h2>Cách tốt nhất để trải nghiệm Ngũ Hành Sơn là gì?</h2>
            <i id="up" class="fa-solid fa-chevron-up"></i>
            <i id="down" class="fa-solid fa-chevron-down"></i>
            <p>Để trải nghiệm tốt nhất Ngũ Hành Sơn, bạn nên bắt đầu bằng việc khám phá các ngọn núi đá với các hang
                động và động nước tuyệt đẹp. Hãy dạo chơi trong khu vực và chiêm ngưỡng vẻ đẹp tự nhiên của các ngọn núi
                đá. Sau đó, bạn có thể tham gia vào các hoạt động như leo núi, leo đá, hay thậm chí là tham gia vào các
                buổi hướng dẫn tham quan để tìm hiểu thêm về lịch sử và văn hóa của Ngũ Hành Sơn. Nếu bạn muốn thư giãn,
                hãy tận hưởng không gian yên tĩnh và tĩnh lặng của các ngọn núi đá. Đừng quên mang theo máy ảnh để ghi
                lại những khoảnh khắc đáng nhớ trong chuyến tham quan của bạn tại Ngũ Hành Sơn.</p>
        </div>
        <div>
            <h2>Có phù hợp cho du khách có ngân sách hạn chế không?</h2>
            <i id="up" class="fa-solid fa-chevron-up"></i>
            <i id="down" class="fa-solid fa-chevron-down"></i>
            <p>Ngũ Hành Sơn là một điểm đến tuyệt vời cho những du khách có ngân sách hạn chế. Với việc không yêu cầu
                phí vào cửa, du khách có thể khám phá những ngọn núi đá độc đáo và tham quan các hang động tại đây mà
                không tốn nhiều tiền. Ngoài ra, khu vực này cũng có nhiều quán ăn và nhà nghỉ giá rẻ, giúp du khách tiết
                kiệm chi phí lưu trú và ẩm thực. Du khách cũng có thể tận hưởng không gian yên tĩnh và tĩnh lặng của
                ngọn núi để thư giãn mà không cần tốn nhiều tiền. Vì vậy, nếu bạn đang tìm kiếm một trải nghiệm du lịch
                thú vị mà không cần phải chi tiêu quá nhiều, Ngũ Hành Sơn là một lựa chọn tuyệt vời cho bạn.</p>
        </div>
        <div>
            <h2>Thời điểm thích hợp nhất để tham quan Ngũ Hành Sơn?</h2>
            <i id="up" class="fa-solid fa-chevron-up"></i>
            <i id="down" class="fa-solid fa-chevron-down"></i>
            <p>Ngũ Hành Sơn là một điểm du lịch hấp dẫn ở Đà Nẵng, Việt Nam và có thể được tham quan vào bất kỳ thời
                điểm nào trong năm. Tuy nhiên, để có trải nghiệm tốt nhất, nhiều du khách thích đến vào mùa xuân (từ
                tháng 2 đến tháng 4) hoặc mùa thu (từ tháng 9 đến tháng 11). Trong những thời điểm này, thời tiết ở Đà
                Nẵng thường rất dễ chịu và mát mẻ, làm cho việc khám phá Ngũ Hành Sơn trở nên thoải mái hơn. Ngoài ra,
                vào mùa xuân, du khách còn có cơ hội chiêm ngưỡng những cánh đồng hoa anh đào nở rộ tại khu vực này, tạo
                nên một khung cảnh tuyệt đẹp. Tuy nhiên, dù thời điểm nào bạn chọn, hãy kiểm tra thời tiết trước khi đi
                và chuẩn bị phù hợp để có một chuyến tham quan tuyệt vời tại Ngũ Hành Sơn.</p>
        </div>
    </div>

    @include('footer')


    <script src="{{ asset('frontend/js/nguhanhson.js') }}"></script>
</body>

</html>