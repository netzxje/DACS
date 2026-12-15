<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('frontend/css/Admin/mobile/Insert_tour-mobile.css') }}" media="(max-width: 700px)" />
    <link rel="stylesheet" href="{{ asset('frontend/css/Admin/tablet/Insert_tour-tablet.css') }}" media="(min-width: 701px) and (max-width: 1024px)" />
    <link rel="stylesheet" href="{{ asset('frontend/css/Admin/Insert_tour.css') }}" media="(min-width: 1025px)">
    <title>Document</title>
</head>
<body>
    @include('header_admin')
    @include('menu_admin')
   <div class="container">
     <p>Tour</p>
     <div class="content">
       <div class="add">
        <h2>Sửa tour</h2>
       </div>
       <div class="item">
        <form action="{{ route('UpdateTour') }}" method="post" enctype="multipart/form-data">
            @csrf
            <label for="">Tour name:</label>
            <input type="text" class="name" name="name" placeholder="Tourname" value="{{ $tour->name }}" required>
            <label for="">Image:</label>
            <input type="file" class="image" name="image" value="{{ $tour->image_url }}">
            <label for="">Category:</label>
            <select name="category" class="category">
                @foreach($category as $row)
                <option value="{{ $row->categoryID }}">{{ $row->name }}</option>
                @endforeach
            </select>
            <label for="">Price</label>
            <input type="number" class="price" name="price" placeholder="Price" value="{{ $tour->price }}">
            <label for="">Type1:</label>
            <input type="text" class="type1" name="type1" placeholder="Type" value="{{ $tour->type1 }}">
            <label for="">Type2</label>
            <input type="text" class="type2" name="type2" placeholder="Type" value="{{ $tour->type2 }}">
            <input type="hidden" name="tourID" name="tourID" class="tourID" value="{{ $tour->tourID }}">
            <label for="" id="result">
                @if (session('error'))
                <span style="color: red;">{{ session('error') }}</span>
            @elseif (session('success'))
                <span style="color: green;">{{ session('success') }}</span>
            @endif
            </label>
            <button type="submit">Sửa tour</button>
        </form>
       </div>
     </div>
   </div>
   @include('footer')
   <script>
       const csrfToken = "{{ csrf_token() }}";
       const tourUrl="{{ route('tour_admin') }}";
   </script>
   <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
   <script src="{{ asset('frontend/js/admin/Update_tour.js') }}"> </script>
</body>
</html>