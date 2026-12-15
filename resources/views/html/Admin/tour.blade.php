<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('frontend/css/Admin/mobile/tour-mobile.css') }}" media="(max-width: 700px)" />
    <link rel="stylesheet" href="{{ asset('frontend/css/Admin/tablet/tour-tablet.css') }}" media="(min-width: 701px) and (max-width: 1024px)" />
    <link rel="stylesheet" href="{{ asset('frontend/css/Admin/tour.css') }}" media="(min-width: 1025px)">

    <title>Tour Management</title>
</head>
<body>
    @include('header_admin')
    @include('menu_admin')

    <div class="container">
        <p>Danh sách Tour</p>
        <div class="content">
            <div class="add">
                <a href="{{ route('Insert_tour') }}">Thêm mới</a>
            </div>
            <div class="item">
                <form id="search-form" onsubmit="return false;">
                    <input type="text" id="search" placeholder="Tìm kiếm">
                </form>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tour name</th>
                            <th>Image</th>
                            <th>CategoryName</th>
                            <th>Rate</th>
                            <th>Review count</th>
                            <th>Booked</th>
                            <th>Price</th>
                            <th>Type</th>
                            <th>Type</th>
                            <th>Function</th>
                        </tr>
                    </thead>
                    <tbody id="tour-table-body">
                        @foreach($tour as $row)
                        <tr>
                            <td>{{ $row->tourID }}</td>
                            <td>{{ $row->name }}</td>
                            <td><img src="{{ asset($row->image_url) }}" alt=""></td>
                            <td>{{ $row->categoryID }}</td>
                            <td>{{ $row->rate }}</td>
                            <td>{{ $row->review_count }}</td>
                            <td>{{ $row->booked_count }}</td>
                            <td>{{ $row->price }}</td>
                            <td>{{ $row->type1 }}</td>
                            <td>{{ $row->type2 }}</td>
                            <td>
                                <button class="edit"><a href="{{ route('updatetour',['tourID'=>$row->tourID]) }}">Sửa</a></button>
                                <button class="delete" onclick="deleteTour({{ $row->tourID }})">Xóa</button>
                                <form id="delete-form-{{ $row->tourID }}" action="{{ route('deleteTour') }}" method="POST" style="display: none;">
                                    @csrf
                                    <input type="hidden" name="tourID" value="{{ $row->tourID }}">
                                </form>                            
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="pagination">
                    {{ $tour->links() }}
                </div>
            </div>
        </div>
    </div>
    @include('footer')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('frontend/js/admin/tour.js') }}"> </script>
</body>
</html>
