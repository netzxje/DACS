<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('frontend/css/Admin/mobile/tourist-mobile.css') }}" media="(max-width: 700px)" />
    <link rel="stylesheet" href="{{ asset('frontend/css/Admin/tablet/tourist-tablet.css') }}" media="(min-width: 701px) and (max-width: 1024px)" />
    <link rel="stylesheet" href="{{ asset('frontend/css/Admin/tourist.css') }}" media="(min-width: 1025px)">
    <title>Document</title>
</head>
<body>
    @include('header_admin')
    @include('menu_admin')
   <div class="container">
     <p>Danh sách địa điểm</p>
     <div class="content">
       <div class="add">
        <a href="{{ route('Insert_tourist') }}">Thêm mới</a>
       </div>
       <div class="item">
        <form id="search-form" onsubmit="return false;">
          <input type="text" id="search" placeholder="Tìm kiếm">
        </form>
         <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Tourist</th>
              <th>Banner</th>
              <th>Category</th>
              <th>Information</th>
              <th>Function</th>
            </tr>
          </thead>
          <tbody id="tourist-table-body">
            @foreach($tourist as $row)
            <tr>
              <td>{{ $row->touristID }}</td>
              <td>{{ $row->touristName}}</td>
              <td><img src="{{ asset($row->image_url) }}" alt=""></td>
              <td>{{ $row->categoryID }}</td>
              <td>{{ $row->tourist_destination }}</td>
              <td>
                <button class="edit"><a href="{{ route('updatetourist',['touristID'=>$row->touristID]) }}">Sửa</a></button>
                <button type="button" class="delete" onclick="deleteUser({{ $row->touristID }})">Xóa</button>
                <form id="delete-form-{{ $row->touristID }}" action="{{ route('deleteTourist') }}" method="POST" style="display: none;">
                  @csrf
                  <input type="hidden" name="touristID" value="{{ $row->touristID }}">
                </form>              
            </td>
            </tr>
            @endforeach
          </tbody>
        </table>
        <div class="pagination">
          {{ $tourist->links() }}
         </div>
       </div>
     </div>
   </div>
   @include('footer')
   <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
   <script src="{{ asset('frontend/js/admin/tourist.js') }}"> </script>
</body>
</html>