<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('frontend/css/Admin/mobile/feedback-mobile.css') }}" media="(max-width: 700px)" />
    <link rel="stylesheet" href="{{ asset('frontend/css/Admin/tablet/feedback-tablet.css') }}" media="(min-width: 701px) and (max-width: 1024px)" />
    <link rel="stylesheet" href="{{ asset('frontend/css/Admin/feedback.css') }}" media="(min-width: 1025px)">
    <title>Document</title>
</head>
<body>
    @include('header_admin')
    @include('menu_admin')
   <div class="container">
     <p>Feedback</p>
     <div class="content">
       <div class="item">
        <form id="search-form" onsubmit="return false;">
          <input type="text" id="search" placeholder="Tìm kiếm">
        </form>
         <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Tour</th>
              <th>Customer</th>
              <th>Date</th>
              <th>Rate</th>
              <th>Content</th>
              <th>Category</th>
              <th>Function</th>
            </tr>
          </thead>
          <tbody id="feedback-table-body">
            @foreach($feedback as $row)
            <tr>
              <td>{{ $row->id }}</td>
              <td>{{ $row->tourID }}</td>
              <td>{{ $row->userID }}</td>
              <td>{{ $row->date }}</td>
              <td>{{ $row->rate ?? 'null' }}</td>
              <td>{{ $row->content }}</td>
              <td>{{ $row->categoryID }}</td>
              <td>
                <button type="button" class="delete" onclick="deleteUser({{ $row->id }})">Xóa</button>
                <form id="delete-form-{{ $row->id }}" action="{{ route('deleteFeedback') }}" method="POST" style="display: none;">
                  @csrf
                  <input type="hidden" name="id" value="{{ $row->id }}">
                </form>              
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
        <div class="pagination">
          {{ $feedback->links() }}
         </div>
       </div>
     </div>
   </div>
   @include('footer')
   <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
   <script src="{{ asset('frontend/js/admin/feedback.js') }}"> </script>
</body>
</html>