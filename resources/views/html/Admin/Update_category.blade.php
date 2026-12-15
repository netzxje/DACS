<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('frontend/css/Admin/mobile/Insert_category-mobile.css') }}" media="(max-width: 700px)" />
    <link rel="stylesheet" href="{{ asset('frontend/css/Admin/tablet/Insert_category-tablet.css') }}" media="(min-width: 701px) and (max-width: 1024px)" />
    <link rel="stylesheet" href="{{ asset('frontend/css/Admin/Insert_category.css') }}" media="(min-width: 1025px)">
    <title>Document</title>
</head>
<body>
    @include('header_admin')
    @include('menu_admin')
   <div class="container">
     <p>Sửa Danh muc</p>
     <div class="content">
       <div class="add">
        <h2>Sửa danh mục</h2>
       </div>
       <div class="item">
        <form class="UpdateCategory" action="UpdateCategory" method="post">
            @csrf
            <label for="">Category:</label>
            <input type="hidden" name="categoryID" class="categoryID" value="{{ $category->categoryID }}">
            <input type="text" name="category" class="category" value="{{ $category->name }}" id="">
            <label for="" id="result">
              @if (session('error'))
              <span style="color: red;">{{ session('error') }}</span>
          @elseif (session('success'))
              <span style="color: green;">{{ session('success') }}</span>
          @endif
            </label>
            <button type="submit">Sửa danh mục</button>
        </form>
       </div>
     </div>
   </div>
   @include('footer')
   <script>
       const csrfToken = "{{ csrf_token() }}";
       const categoryUrl="{{ route('category') }}";
   </script>
   <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
   <script src="{{ asset('frontend/js/admin/Update_category.js') }}"> </script>
</body>
</html>