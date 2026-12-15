<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('frontend/css/Admin/mobile/account-mobile.css') }}" media="(max-width: 700px)" />
    <link rel="stylesheet" href="{{ asset('frontend/css/Admin/tablet/account-tablet.css') }}" media="(min-width: 701px) and (max-width: 1024px)" />
    <link rel="stylesheet" href="{{ asset('frontend/css/Admin/account.css') }}" media="(min-width: 1025px)">
    <title>Document</title>
</head>
<body>
    @include('header_admin')
    @include('menu_admin')
   <div class="container">
     <p>Tài khoản</p>
     <div class="content">
       <div class="add">
        <a href="{{ route('Insert_account') }}">Thêm mới</a>
       </div>
       <div class="item">
        <form id="search-form" onsubmit="return false;">
          <input type="text" id="search" placeholder="Tìm kiếm">
        </form>
       
         <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Username</th>
              <th>First name</th>
              <th>Last name</th>
              <th>SDT</th>
              <th>Email</th>
              <th>Role</th>
              <th>Function</th>
            </tr>
          </thead>
          <tbody id="account-table-body">
            @foreach($users as $row)
            <tr>
              <td>{{ $row->id }}</td>
              <td>{{ $row->username }}</td>
              <td>{{ $row->ho ?? 'null' }}</td>
              <td>{{ $row->ten ?? 'null' }}</td>
              <td>{{ $row->SDT ?? 'null' }}</td>
              <td>{{ $row->email }}</td>
              
              @if($row->ma_quyen ==1)
                <td>Khách hàng</td>
              @elseif($row->ma_quyen ==2)
                <td>Admin</td>
              @endif
              <td>
                <button class="edit"><a href="{{ route('updateaccount', ['userID'=>$row->id]) }}">Sửa</a></button>
                <button type="button" class="delete" onclick="deleteUser({{ $row->id }})">Xóa</button>
                <form id="delete-form-{{ $row->id }}" action="{{ route('deleteUser') }}" method="POST" style="display: none;">
                  @csrf
                  <input type="hidden" name="id" value="{{ $row->id }}">
              </form>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
        <div class="pagination">
          {{ $users->links() }}
         </div>
       </div>
     </div>
   </div>
   @include('footer')
   <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
   <script src="{{ asset('frontend/js/admin/account.js') }}"> </script>
</body>
</html>