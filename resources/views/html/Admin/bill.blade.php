<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('frontend/css/Admin/mobile/bill-mobile.css') }}" media="(max-width: 700px)" />
    <link rel="stylesheet" href="{{ asset('frontend/css/Admin/tablet/bill-tablet.css') }}" media="(min-width: 701px) and (max-width: 1024px)" />
    <link rel="stylesheet" href="{{ asset('frontend/css/Admin/bill.css') }}" media="(min-width: 1025px)">

    <title>Tour Management</title>
</head>
<body>
    @include('header_admin')
    @include('menu_admin')

    <div class="container">
        <p>Danh sách Hóa đơn</p>
        <div class="content">
           
            <div class="item">
                <form id="search-form" onsubmit="return false;">
                    <input type="text" id="search" placeholder="Tìm kiếm">
                </form>
                <table>
                    <thead>
                        <tr>
                            <th>ID:</th>
                            <th>Username:</th>
                            <th>Tour:</th>
                            <th>SDT:</th>
                            <th>Email:</th>
                            <th>Date:</th>
                            <th>Price:</th>
                            <th>Function:</th>
                        </tr>
                    </thead>
                    <tbody id="bill-table-body">
                        @foreach($bill as $row)
                        <tr>
                            <td>{{ $row->ID }}</td>
                            <td>{{ $row->userID ?? 'null' }}</td>
                            <td>{{ $row->tourID ?? 'null' }}</td>
                            <td>{{ $row->SDT ?? 'null' }}</td>
                            <td>{{ $row->email }}</td>
                            <td>{{ $row->date }}</td>
                            <td>{{number_format($row->price, 0, ',', '.') }}đ</td>
                            <td>
                                <button type="button" class="delete" onclick="deleteBill({{ $row->ID }})">Xóa</button>
                                <form id="delete-form-{{ $row->ID }}" action="{{ route('deleteBill') }}" method="POST" style="display: none;">
                                  @csrf
                                  <input type="hidden" name="billID" value="{{ $row->ID }}">
                              </form>                           
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="pagination">
                    {{ $bill->links() }}
                </div>
            </div>
        </div>
    </div>
    @include('footer')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('frontend/js/admin/bill.js') }}"> </script>
</body>
</html>
