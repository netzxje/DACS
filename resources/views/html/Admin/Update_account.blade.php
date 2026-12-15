<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('frontend/css/Admin/mobile/Insert_account-mobile.css') }}" media="(max-width: 700px)" />
    <link rel="stylesheet" href="{{ asset('frontend/css/Admin/tablet/Insert_account-tablet.css') }}" media="(min-width: 701px) and (max-width: 1024px)" />
    <link rel="stylesheet" href="{{ asset('frontend/css/Admin/Insert_account.css') }}" media="(min-width: 1025px)">
    <title>Document</title>
</head>
<body>
    @include('header_admin')
    @include('menu_admin')
   <div class="container">
     <p>Tài khoản</p>
     <div class="content">
       <div class="add">
        <h2>Thêm mới</h2>
       </div>
       <div class="item">
        <form action="{{ route('UpdateAccount') }}" method="post">
            @csrf
            <label for="">Username:</label>
            <input type="text" class="username" name="username" placeholder="Username" value="{{ $userUpdate->username }}" required>
            <label for="">Email:</label>
            <input type="email" class="email" name="email" placeholder="Email" value="{{ $userUpdate->email }}" required>
            <label for="">Role:</label>
            <select class="role" name="role">
                <option value="1">Khách hàng</option>
                <option value="2">Admin</option>
            </select>
            <input type="hidden" class="userID" name="userID" value="{{ $userUpdate->id }}">
            <label for="" id="result">
                @if (session('error'))
                <span style="color: red;">{{ session('error') }}</span>
            @elseif (session('success'))
                <span style="color: green;">{{ session('success') }}</span>
            @endif
            </label>
            <button type="submit">Sửa thông tin</button>
        </form>
       </div>
     </div>
   </div>
   @include('footer')
   <script>
       const csrfToken = "{{ csrf_token() }}";
       const accountUrl="{{ route('account') }}";
   </script>
   <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
   <script src="{{ asset('frontend/js/admin/Update_account.js') }}"> </script>
</body>
</html>