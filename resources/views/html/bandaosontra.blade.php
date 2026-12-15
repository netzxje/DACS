
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>

    <link rel="stylesheet" href="{{ asset('frontend/css/mobile/bandaosontra-mobile.css') }}" media="(max-width: 700px)" />

    <link rel="stylesheet" href="{{ asset('frontend/css/tablet/bandaosontra-tablet.css') }}"
        media="(min-width: 701px) and (max-width: 1024px)" />
    
    <link rel="stylesheet" href="{{ asset('frontend/css/bandaosontra.css') }}" media="(min-width: 1025px)" />
    
    <link rel="shortcut icon" type="" href="{{ asset('frontend/img/icons8-tourism-20.png') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    

<body>
   @include('header');
    <div class="anh">
        <div class="content">
            <p>Bán Đảo Sơn Trà</p>
            <span class="span1"><i class="fa-sharp fa-solid fa-location-dot"></i> Đà Nẵng,
                VIETNAM</span>
            <span class="span2">Với sự hoà quyện của phong cảnh thiên nhiên tuyệt đẹp, không khí
                thanh bình, và hệ sinh thái động thực vật đa dạng, bán đảo Sơn Trà
                thực sự là...</span>

            <a href="" onclick="event.preventDefault();"><u>Xem thêm</u> </a>
            <i id="triangle" class="fa-solid fa-caret-left"></i>
            <span class="span3">Thời gian tuyệt nhất <br />để đến</span>
            <span class="span4">Thời lượng lý tưởng</span>
            <span class="span5">THG 2</span>
            <span class="span6">3 ngày</span>
            <span class="span7">Lễ hội Cầu Ngư </span>
        </div>
        <div class="list1">
            <div class="item">
                <img src="{{ asset('frontend/img/bandaosontra/mattronmoc.jpg') }}" alt="" />
            </div>
            <div class="item">
                <img src="{{ asset('frontend/img/bandaosontra/ma2flmh7fal5visbuiy3.webp') }}" alt="" />
            </div>
            <div class="item">
                <img src="{{ asset('frontend/img/bandaosontra/nmhfgljirsuyikkmhodl.webp') }}" alt="" />
            </div>
            <div class="item">
                <img src="{{ asset('frontend/img/bandaosontra/nukmbza93ykzeecoxd21.webp') }}" alt="" />
            </div>
            <div class="item">
                <img src="{{ asset('frontend/img/bandaosontra/po4mg5mmint3rhqt9qc8.webp') }}" alt="" />
            </div>
        </div>
        <div class="slider">
            <div class="list">
                <div class="item">
                    <img src="{{ asset('frontend/img/bandaosontra/mattronmoc.jpg') }}" alt="" />
                </div>
                <div class="item">
                    <img src="{{ asset('frontend/img/bandaosontra/ma2flmh7fal5visbuiy3.webp') }}" alt="" />
                </div>
                <div class="item">
                    <img src="{{ asset('frontend/img/bandaosontra/nmhfgljirsuyikkmhodl.webp') }}" alt="" />
                </div>
                <div class="item">
                    <img src="{{ asset('frontend/img/bandaosontra/nukmbza93ykzeecoxd21.webp') }}" alt="" />
                </div>
                <div class="item">
                    <img src="{{ asset('frontend/img/bandaosontra/po4mg5mmint3rhqt9qc8.webp') }}" alt="" />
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
                Với sự hoà quyện của phong cảnh thiên nhiên tuyệt đẹp, không khí thanh
                bình, và hệ sinh thái động thực vật đa dạng, bán đảo Sơn Trà thực sự
                là điểm đến mà bạn không thể bỏ lỡ khi đặt chân đến thành phố Đà Nẵng.
                Hãy chuẩn bị tinh thần cho một chuyến du ngoạn bán đảo Sơn Trà đầy màu
                sắc, nơi bạn có thể hòa mình vào thiên nhiên hoang sơ, đắm chìm trong
                dòng nước mát lạnh của biển cả
            </p>
        </div>
    </div>
    <h1 class="h1">Các hoạt động ở Bán đảo Sơn Trà</h1>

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
    <h1>Top điểm du lịch Bán đảo Sơn Trà Đà Nẵng</h1>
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
                        <img src="{{ asset('frontend/img/banahill/ba-na-1hills.jpg') }}" alt="" /><a>Bà Nà Hills</a>
                    </div>
                    <div class="item2">
                        <img src="{{ asset('frontend/img/Núi thần tài/14934312475544 (1).jpg') }}" alt="" /><a>Núi thần tài</a>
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
            <h2>1. Địa điểm du lịch bán đảo Sơn Trà hấp dẫn</h2>
            <strong>1.1. Chùa Linh Ứng - Biểu tượng thiêng liêng và thanh khiết</strong>
            <p>
                Chùa Linh Ứng tại bán đảo Sơn Trà, là biểu tượng văn hóa và tâm linh
                nổi tiếng của thành phố Đà Nẵng. Đến với đảo, du khách có cơ hội đắm
                mình trong không gian tĩnh lặng và tâm linh tại chùa, nơi độ cao 693m
                so với mực nước biển tạo nên một khung cảnh tráng lệ. Đây cũng là nơi
                đặt bức tượng Phật Quan Thế m cao nhất Việt Nam, vươn cao tới 67m,
                hướng về phía đất liền nô nức.
            </p>
            <strong>1.2. Đỉnh Bàn Cờ</strong>
            <p>
                Được mệnh danh là “mắt thần Đông Dương” hay “viên ngọc quý của Đà
                Nẵng”, bán Đảo Sơn Trà nổi bật với ba mặt tiếp xúc với biển cả và mặt
                còn lại giáp với trung tâm thành phố. Từ đỉnh Bàn Cờ, du khách có thể
                chiêm ngưỡng toàn bộ khung cảnh hùng vĩ nơi đây, từ những toà nhà trọc
                trời trong khu phố sầm uất đến những rừng cây xanh mát và bãi biển cát
                trắng mịn màng dọc thành phố.
            </p>
            <strong>1.3. Hải Đăng Tiên Sa - Một trong những hải đăng cổ và đẹp nhất Việt
                Nam</strong>
            <p>
                Nằm ở độ cao 223 mét so với mực nước biển, ngọn hải đăng Sơn Trà là
                biểu tượng thể hiện sự hòa quyện giữa thiên nhiên và kiến trúc, tạo
                nên bức tranh hòa quyện tuyệt vời bên bờ đảo. Tại đây, du khách có thể
                tận hưởng tầm nhìn toàn cảnh của biển cả và cảm giác yên bình giữa
                những thảm cỏ xanh tươi.
            </p>
            <strong>1.4. Cây Đa Ngàn Năm Tuổi - Linh hồn bất tử trong rừng Sơn
                Trà</strong>
            <p>
                Nằm trong khu rừng nguyên sinh Sơn Trà, cây đa trở thành điểm dừng
                chân thú vị cho những chuyến du lịch sinh thái. Với khoảng 800 năm
                tuổi, cây đa trên bán đảo Sơn Trà là một chứng nhân sống về sự mãnh
                liệt và bền bỉ của thiên nhiên. Cùng thân cây to lớn, rễ phụ phát
                triển mạnh mẽ và tán lá rộng lớn, cây đa ngàn năm tuổi này là biểu
                tượng của sự kết nối giữa con người và thiên nhiên, mang trong mình
                hàng thế kỷ lịch sử.
            </p>
            <strong>1.5. Những bãi biển đẹp trên bán đảo Sơn Trà</strong>
            <p>
                Bán Đảo Sơn Trà không chỉ nổi tiếng với phong cảnh hữu tình mà còn có
                những bãi biển đẹp như tranh vẽ như Bãi Tiên Sa, Bãi Bụt và Bãi Đá
                Đen. Bạn có thể thả mình vào làn nước biển trong xanh, hay tắm nắng
                trên bãi cát trắng mịn màng và nhâm nhi một ly cocktail để tận hưởng
                những khoảnh khắc thư giãn và bình yên.
            </p>
            <h2>2. Hoạt động vui chơi HOT nhất trên bán đảo Sơn Trà</h2>
            <strong>Lặn ngắm san hô</strong>
            <p>
                Bán Đảo Sơn Trà không chỉ là vẻ đẹp trên cạn, mà còn hứa hẹn những
                trải nghiệm tuyệt vời dưới biển. Dưới sự hướng dẫn của những chuyên
                gia lặn biển, bạn sẽ được đắm chìm vào dòng nước biển trong vắt và
                những rạn san hô đầy màu sắc, tận hưởng cảm giác đặt chân vào thế giới
                tự do dưới đáy biển.
            </p>
            <strong>Du ngoạn trên du thuyền bán đảo Sơn Trà</strong>
            <p>
                Trải nghiệm du thuyền sang trọng xuyên qua làn nước biển xanh ngút
                ngàn và ngắm nhìn Bán Đảo Sơn Trà từ một góc nhìn hoàn toàn khác! Cảm
                nhận sự hùng vĩ của những đỉnh núi, thảm rừng xanh bát ngát, và bãi
                biển tuyệt đẹp trải dài, tạo nên một hành trình trên biển thú vị.
                Chuyến thưởng ngoạn trên du thuyền sẽ đưa bạn đến những địa điểm nổi
                tiếng như hải đăng Tiên Sa và các bãi biển tuyệt đẹp như Bãi Tiên Sa,
                Bãi Bụt, nơi bạn có thể thả mình vào làn nước biển trong xanh và tận
                hưởng sự thư thái của không gian biển xanh bao la.
            </p>
            <strong>Trải nghiệm dù lượn</strong>
            <p>
                Nếu bạn là người thích mạo hiểm, hãy thử trải nghiệm dù lượn trên bán
                đảo Sơn Trà. Bạn sẽ được bay trên đỉnh cao, tận hưởng cảm giác tự do
                và bay lượn giữa không trung. Từ độ cao này, bạn có thể ngắm nhìn toàn
                cảnh thành phố Đà Nẵng, bán đảo Sơn Trà, và biển xanh bao la dưới
                chân**
            </p>
            <strong>Thưởng thức hải sản tươi ngon</strong>
            <p>
                Không thể thiếu trong danh sách trải nghiệm tại bán đảo Sơn Trà là
                việc thưởng thức hải sản đậm đà bị miền Trung. Với bãi biển xung
                quanh, bạn sẽ được thoả mãn vị giác với những món hải sản thơm lừng và
                những bữa tiệc ẩm thực đáng nhớ bên bờ biển.
            </p>
        </div>
        <a href="" onclick="event.preventDefault();" class="xemthem"><u>Xem thêm</u></a>
        <a href="" onclick="event.preventDefault();" class="xemithon"><u>Xem ít hơn</u></a>
    </div>
    <h1>Những câu hỏi phổ biến về Bán Đảo Sơn Trà Đà Nẵng</h1>

    <div class="thongtin">
        <div>
            <h2>Bán Đảo Sơn Trà Thành Phố Đà Nẵng ở đâu?</h2>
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
            <h2>Cách di chuyển đến Bán Đảo Sơn Trà từ Đà Nẵng?</h2>
            <i id="up" class="fa-solid fa-chevron-up"></i>
            <i id="down" class="fa-solid fa-chevron-down"></i>
            <p>
                Bán đảo Sơn Trà nằm ở phía đông bắc thành phố Đà Nẵng, cách trung tâm
                thành phố khoảng 10 kilomét. Bạn có thể đến Bán Đảo Sơn Trà bằng xe ô
                tô hoặc xe máy từ trung tâm thành phố Đà Nẵng. Khi chọn các tour du
                lịch bán đảo Sơn Trà trên TRAVELS, bạn sẽ được cung cấp dịch vụ đưa
                đón miễn phí từ khách sạn đến đảo. Tham khảo thêm thông tin ở mục “Chi
                tiết gói dịch vụ” của các tour bên trên.
            </p>
        </div>
        <div>
            <h2>Tham quan Núi Sơn Trà mùa nào đẹp nhất?</h2>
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
            <h2>Ăn gì ở bán đảo Sơn Trà thành phố Đà Nẵng?</h2>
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
            <h2>Cần chuẩn bị những gì cho chuyến du lịch bán đảo Sơn Trà?</h2>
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

    <script src="{{ asset('frontend/js/bandaosontra.js') }}"></script>
</body>

</html>