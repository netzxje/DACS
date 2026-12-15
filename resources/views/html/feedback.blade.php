<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Website du lịch</title>
    <link rel="shortcut icon" type="image/png" href="{{ asset('frontend/img/icons8-tourism-20.png') }}" />

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />

<link rel="stylesheet" href="{{ asset('frontend/css/mobile/feedback-mobile.css') }}" media="(max-width: 700px)" />

<link rel="stylesheet" href="{{ asset('frontend/css/tablet/feedback-tablet.css') }}" media="(min-width: 701px) and (max-width: 1024px)" />

<link rel="stylesheet" href="{{ asset('frontend/css/feedback.css') }}" media="(min-width: 1025px)" />
</head>

<body>
    @include('header');
   
    <div class="container">
        <div class="review-section">
         <h2>
          Đánh giá
         </h2>
         <div class="review-item">
          <img alt="Placeholder image" height="50" src="{{ asset($tour->image_url) }}" width="50"/>
          <div class="review-content">
           <p class="status">{{ $tour->name }}</p>
           <p class="comment">
            Địa điểm:{{ $tour->categoryID }} <br>
            Ngày đặt:{{ $bill->date }}</p>
          </div>
         </div>
        </div>
        <div class="add-review-section">
         <h2>
          Thêm đánh giá
         </h2>
         <form class="feedbackForm" method="post" action="{{ route('InsertFeedback') }}">
            @csrf
            <input type="hidden" name="tourID" class="tourID" value="{{ $bill->tourID }}">
            <input type="hidden" name="date" class="date" value="{{ $bill->date }}">
            <input type="hidden" name="rating" class="ratingValue" value="0">
            <div class="rating">
                <i class="far fa-star">
                </i>
                <i class="far fa-star">
                </i>
                <i class="far fa-star">
                </i>
                <i class="far fa-star">
                </i>
                <i class="far fa-star">
                </i>
               </div>
               <textarea placeholder="Nhận xét của bạn" name="content" class="content"></textarea>
               <button type="submit">Gửi đi</button>
         </form>
        </div>
       </div>
    @include("footer")
    <script>
        const csrfToken = "{{ csrf_token() }}";
        const historytUrl="{{ route('history') }}";
        const feedbackURL = "{{ route('InsertFeedback') }}"; // Tránh lấy sai route
    </script>
    <script src="{{ asset('frontend/js/feedback.js') }}"></script>
</body>

</html>