<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('frontend/css/Admin/mobile/Insert_tourist-mobile.css') }}" media="(max-width: 700px)" />
    <link rel="stylesheet" href="{{ asset('frontend/css/Admin/tablet/Insert_tourist-tablet.css') }}" media="(min-width: 701px) and (max-width: 1024px)" />
    <link rel="stylesheet" href="{{ asset('frontend/css/Admin/Insert_tourist.css') }}" media="(min-width: 1025px)">
    <title>Document</title>
</head>
<body>
    @include('header_admin')
    @include('menu_admin')
   <div class="container">
     <p>Sửa địa điểm </p>
     <div class="content">
       <div class="add">
        <h2>Sửa địa điểm</h2>
       </div>
       <div class="item">
        <form class="UpdateTourist" action="{{ route('UpdateTourist') }}" method="post" enctype="multipart/form-data">
            @csrf
            <label for="">Tourist name:</label>
            <input type="text" class="name" name="name" placeholder="Touristname" value="{{ $tourist->touristName }}" required>
            <label for="">Image:</label>
            <input type="file" class="image" name="image">
            <label for="">Category:</label>
            <select class="category" name="category">
                @foreach($category as $row)
                <option value="{{ $row->categoryID }}">{{ $row->name }}</option>
                @endforeach
            </select>
            <label for="">Information:</label>
            <input type="text" class="information" name="information" value="{{ $tourist->tourist_destination }}" placeholder="Information">
            <input type="hidden" name="touristID" class="touristID" value="{{ $tourist->touristID }}">
            <label for="" id="result">
                @if (session('error'))
                <span style="color: red;">{{ session('error') }}</span>
            @elseif (session('success'))
                <span style="color: green;">{{ session('success') }}</span>
            @endif
            </label>
            <button type="submit">Sửa địa điểm</button>
        </form>
       </div>
     </div>
   </div>
   @include('footer')
   <script>
       const csrfToken = "{{ csrf_token() }}";
       const touristUrl="{{ route('tourist') }}";
   </script>
   <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
   <script src="{{ asset('frontend/js/admin/Update_tourist.js') }}"> </script>
</body>
</html>