<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Website du lịch</title>
    <link rel="shortcut icon" type="image/png" href="{{ asset('frontend/img/icons8-tourism-20.png') }}" />

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

<link rel="stylesheet" href="{{ asset('frontend/css/mobile/banahills-mobile.css') }}" media="(max-width: 700px)" />

<link rel="stylesheet" href="{{ asset('frontend/css/tablet/banahills-tablet.css') }}" media="(min-width: 701px) and (max-width: 1024px)" />

<link rel="stylesheet" href="{{ asset('frontend/css/banahills.css') }}" media="(min-width: 1025px)" />
</head>

<body>
    @include('header');
   
    <div class="anh">
        <div class="content">
            <p>Sun World Bà Nà Hills </p>
            <span class="span1"><i class="fa-sharp fa-solid fa-location-dot"></i> Đà Nẵng,
                VIETNAM</span>
            <span class="span2">Nằm trên đỉnh Núi Chúa,bạn chỉ có thể đến Sun World Bà Nà Hills bằng
                hệ thống cáp treo ấn tượng,bản thân nó đã là một điểm thu hút.Từ
                trong...</span>

            <a href="#!"><u>Xem thêm</u> </a>
            <i id="triangle" class="fa-solid fa-caret-left"></i>
            <span class="span3">Thời gian tuyệt nhất  <br />để đến</span>
            <span class="span4">Thời lượng lý tưởng</span>
            <span class="span5">THG 5</span>
            <span class="span6">3 ngày</span>
            <span class="span7">Lễ hội Khinh khí cầu Quốc tế</span>
        </div>
        <div class="list1">
            <div class="item">
                <img src="{{ asset('frontend/img/banahill/banahill.jpg') }}" alt="" />
            </div>
            <div class="item">
                <img src="{{ asset('frontend/img/banahill/cauvangbanahills.jpg') }}" alt="" />
            </div>
            <div class="item">
                <img src="{{ asset('frontend/img/banahill/banahills3.jpg') }}" alt="" />
            </div>
            <div class="item">
                <img src="{{ asset('frontend/img/banahill/banahills4.png') }}" alt="" />
            </div>
            <div class="item">
                <img src="{{ asset('frontend/img/banahill/Ba-Na-Hills-Luxury-Group-Tour-1-Day-Linh-Ung-pagoda.jpg') }}" alt="" />
            </div>
        </div>
        <div class="slider">
            <div class="list">
                <div class="item">
                    <img src="{{ asset('frontend/img/banahill/banahill.jpg') }}" alt="" />
                </div>
                <div class="item">
                    <img src="{{ asset('frontend/img/banahill/cauvangbanahills.jpg') }}" alt="" />
                </div>
                <div class="item">
                    <img src="{{ asset('frontend/img/banahill/banahills3.jpg') }}" alt="" />
                </div>
                <div class="item">
                    <img src="{{ asset('frontend/img/banahill/banahills4.png') }}" alt="" />
                </div>
                <div class="item">
                    <img src="{{ asset('frontend/img/banahill/Ba-Na-Hills-Luxury-Group-Tour-1-Day-Linh-Ung-pagoda.jpg') }}" alt="" />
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
                Nằm trên đỉnh Núi Chúa, bạn chỉ có thể đến Sun World Bà Nà Hills bằng
                hệ thống cáp treo ấn tượng, bản thân nó đã là một điểm thu hút. Từ
                trong xe, bạn có thể nhìn thấy toàn bộ vùng núi - từ những thác nước
                cao và những đỉnh núi đầy sương mù đến những khu rừng nhiệt đới rậm
                rạp. Xuống ga Sun World Bà Nà Hills và gặp tượng Phật Thích Ca Mâu Ni
                cao 27m ngồi bên vườn hoa.
            </p>
        </div>
    </div>
    <h1 class="h1">Các hoạt động ở Sun World Ba Na Hills </h1>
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
    <h1>Top điểm du lịch Bà nà Hills</h1>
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
            <p>
                Sun World Bà Nà Hills là một trong những điểm thu hút du lịch nổi
                tiếng tại Đà Nẵng, Việt Nam. Nằm tại vùng núi Bà Nà, đây là một khu du
                lịch độc đáo với cảnh quan thiên nhiên tuyệt đẹp và các hoạt động thú
                vị.
            </p>
            <p>
                Khi đến Sun World Bà Nà Hills, du khách sẽ được trải nghiệm những hoạt
                động đa dạng và thú vị. Có thể tham gia các trò chơi giải trí tại công
                viên, như trượt cáp treo, đi xe lửa trên không, hay tham gia các trò
                chơi mạo hiểm như lướt ván trên không. Ngoài ra, du khách cũng có thể
                tham quan các điểm tham quan nổi tiếng như Chùa Linh Ứng, Cầu Vàng hay
                Làng Pháp.
            </p>
            <p>
                Sun World Bà Nà Hills là một điểm đến lý tưởng cho những ai muốn khám
                phá vẻ đẹp thiên nhiên và tham gia vào những hoạt động thú vị. Hãy đến
                và trải nghiệm những trải nghiệm tuyệt vời tại đây!
            </p>
        </div>
        <a href="#!" class="xemthem"><u>Xem thêm</u></a>
        <a href="#!" class="xemithon"><u>Xem ít hơn</u></a>
    </div>
    <h1>Những câu hỏi phổ biến về Bà Nà Hills</h1>
    <div class="thongtin">
        <div>
            <h2>Sun World Bà Nà Hills nổi tiếng vì điều gì?</h2>
            <i id="up" class="fa-solid fa-chevron-up"></i>
            <i id="down" class="fa-solid fa-chevron-down"></i>
            <p>
                Sun World Bà Nà Hills nổi tiếng với khung cảnh thiên nhiên tuyệt đẹp
                và kiến trúc độc đáo. Nằm tại Đà Nẵng, Việt Nam, nơi này được biết đến
                với những cảnh quan tự nhiên tuyệt vời, bao gồm cảnh sông núi hùng vĩ
                và khí hậu mát mẻ quanh năm. Bên cạnh đó, Sun World Bà Nà Hills còn có
                kiến trúc độc đáo với các công trình xây dựng được lấy cảm hứng từ
                kiến trúc Pháp cổ điển. Du khách có thể khám phá các công trình nổi
                tiếng như Cầu Vàng, Chùa Linh Ứng, và Công viên Châu Âu. Sun World Bà
                Nà Hills là điểm đến lý tưởng cho những ai muốn tận hưởng không gian
                thiên nhiên tuyệt đẹp và khám phá kiến trúc độc đáo của Đà Nẵng.
            </p>
        </div>
        <div>
            <h2>Có phù hợp cho trẻ em và gia đình không?</h2>
            <i id="up" class="fa-solid fa-chevron-up"></i>
            <i id="down" class="fa-solid fa-chevron-down"></i>
            <p>
                Sun World Bà Nà Hills là một điểm đến tuyệt vời cho trẻ em và gia
                đình. Công viên có nhiều hoạt động thú vị và phù hợp với mọi lứa tuổi.
                Trẻ em sẽ thích thú với các trò chơi và vui chơi trong công viên, như
                trượt tuyết, trượt ván, và trò chơi nước. Ngoài ra, công viên còn có
                các khu vui chơi giáo dục, nơi trẻ em có thể học hỏi và khám phá về
                thiên nhiên và văn hóa. Đối với gia đình, Sun World Bà Nà Hills cung
                cấp nhiều hoạt động giải trí như tham quan các điểm tham quan, thưởng
                thức ẩm thực đặc sản và tham gia các sự kiện và lễ hội. Với không gian
                xanh mát và khung cảnh đẹp, đây là một điểm đến lý tưởng để cả gia
                đình tận hưởng kỳ nghỉ vui vẻ và ý nghĩa.
            </p>
        </div>
        <div>
            <h2>Cách tốt nhất để trải nghiệm Sun World Bà Nà Hills là gì?</h2>
            <i id="up" class="fa-solid fa-chevron-up"></i>
            <i id="down" class="fa-solid fa-chevron-down"></i>
            <p>
                Để trải nghiệm tốt nhất Sun World Bà Nà Hills, bạn nên bắt đầu bằng
                việc lên đỉnh bằng cáp treo. Từ đó, bạn có thể tận hưởng khung cảnh
                tuyệt đẹp của núi Bà Nà và vùng đất Đà Nẵng từ trên cao. Sau đó, hãy
                khám phá các điểm tham quan và hoạt động tại khu du lịch. Bạn có thể
                tham gia các trò chơi giải trí, thăm các công trình kiến trúc độc đáo
                như Cầu Vàng và Chùa Linh Ứng, hay thưởng thức ẩm thực đặc sản tại các
                nhà hàng và quán cà phê trên đỉnh núi. Đừng quên dành thời gian để
                tham quan các khu vườn hoa và tham gia các hoạt động giải trí như
                trượt tuyết và lướt sóng trên không. Bằng cách tận hưởng mọi điểm đặc
                sắc của Sun World Bà Nà Hills, bạn sẽ có một trải nghiệm đáng nhớ tại
                địa điểm này.
            </p>
        </div>
        <div>
            <h2>Có phù hợp cho du khách có ngân sách hạn chế không?</h2>
            <i id="up" class="fa-solid fa-chevron-up"></i>
            <i id="down" class="fa-solid fa-chevron-down"></i>
            <p>
                Sun World Bà Nà Hills là một điểm đến tuyệt vời cho du khách có ngân
                sách hạn chế. Công viên giải trí này cung cấp nhiều hoạt động thú vị
                và trải nghiệm độc đáo mà không làm tốn quá nhiều tiền. Du khách có
                thể tham gia các hoạt động như đi cáp treo, thăm các khu vườn hoa đẹp
                mắt, tham quan các công trình kiến trúc độc đáo và thưởng thức ẩm thực
                đặc sản. Với mức giá vé hợp lý và nhiều ưu đãi đặc biệt, du khách có
                thể trải nghiệm một ngày vui chơi tuyệt vời tại Sun World Bà Nà Hills
                mà không cần phải lo lắng về ngân sách. Đây là một điểm đến lý tưởng
                cho những ai muốn khám phá và trải nghiệm văn hóa địa phương mà không
                làm tốn quá nhiều tiền.
            </p>
        </div>
        <div>
            <h2>
                Thời điểm thích hợp nhất để tham quan Sun World Bà Nà Hills?
            </h2>
            <i id="up" class="fa-solid fa-chevron-up"></i>
            <i id="down" class="fa-solid fa-chevron-down"></i>
            <p>
                Sun World Bà Nà Hills là một điểm đến hấp dẫn quanh năm, tuy nhiên, có
                một số thời điểm trong năm được coi là thích hợp nhất để tham quan.
                Tháng 3 đến tháng 9 là mùa hè ở Đà Nẵng, và đây là thời gian tốt nhất
                để trải nghiệm Sun World Sun World Bà Nà Hills. Trong khoảng thời gian
                này, thời tiết ấm áp và mát mẻ, không quá nóng hoặc lạnh. Ngoài ra, từ
                tháng 10 đến tháng 12 cũng là một thời điểm tốt để tham quan, vì thời
                tiết mát mẻ và không quá đông. Tuy nhiên, nếu bạn muốn tránh đông đúc
                và muốn tận hưởng không gian yên tĩnh hơn, bạn có thể xem xét tham
                quan vào các tháng khác trong năm. Dù bạn đến vào thời điểm nào, Sun
                World Bà Nà Hills sẽ mang đến cho bạn những trải nghiệm tuyệt vời với
                cảnh quan tuyệt đẹp và các hoạt động thú vị.
            </p>
        </div>
    </div>

    @include("footer")
    <script src="{{ asset('frontend/js/banahills.js') }}"></script>
</body>

</html>