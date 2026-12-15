<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('frontend/css/Admin/mobile/category-mobile.css') }}" media="(max-width: 700px)" />
    <link rel="stylesheet" href="{{ asset('frontend/css/Admin/tablet/category-tablet.css') }}" media="(min-width: 701px) and (max-width: 1024px)" />
    <link rel="stylesheet" href="{{ asset('frontend/css/Admin/category.css') }}" media="(min-width: 1025px)">

    <title>Tour Management</title>
</head>
<body>
    @include('header_admin')
    @include('menu_admin')

    <div class="container">
        <p>Danh sách danh mục</p>
        <div class="content">
            <div class="add">
                <a href="{{ route('Insert_category') }}">Thêm mới</a>
            </div>
            <div class="item">
                <form id="search-form" onsubmit="return false;">
                    <input type="text" id="search" placeholder="Tìm kiếm">
                </form>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Category</th>
                            <th>Function</th>
                        </tr>
                    </thead>
                    <tbody id="category-table-body">
                        @foreach($category as $row)
                        <tr>
                            <td>{{ $row->categoryID }}</td>
                            <td>{{ $row->name }}</td>
                            <td>
                                <button class="edit"><a href="{{ route('updatecategory',['categoryID'=> $row->categoryID]) }}">Sửa</a></button>
                                <button type="button" class="delete" onclick="deleteCategory({{ $row->categoryID }})">Xóa</button>
                                <form id="delete-form-{{ $row->categoryID }}" action="{{ route('deleteCategory') }}" method="POST" style="display: none;">
                                  @csrf
                                  <input type="hidden" name="categoryID" value="{{ $row->categoryID }}">
                              </form>                            
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="pagination">
                    {{ $category->links() }}
                </div>
            </div>
        </div>
    </div>
    @include('footer')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('frontend/js/admin/category.js') }}"> </script>
</body>
</html>
