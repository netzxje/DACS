<header>
    <div class="header_top">
        <div>
            <h1>TRAVELS</h1>
        </div>
        <div>
            <input type="search" name="" id="searchInput" placeholder="" /><i
                class="fa-solid fa-magnifying-glass"></i>
        </div>
        <div class="header-menubar">
            <ul>
                <li><a href="{{ route('home') }}">Trang chủ</a></li>
                <li class="dropdown">
                    <a class="dropbtn" href="" onclick="event.preventDefault();">Bạn muốn đi đâu<i class="fa-solid fa-chevron-up"></i></a>
                    <div class="dropdown-content">
                        <a href="{{ route('banahills') }}">Bà Nà Hills</a>
                        <a href="{{ route('bandaosontra') }}">Bán đảo Sơn Trà</a>
                        <a href="{{ route('nguhanhson') }}">Ngũ Hành Sơn</a>
                        <a href="{{ route('nuithantai') }}">Núi thần tài</a>
                        <a href="{{ route('hoian') }}">Hội An </a>
                    </div>
                </li>
                <li><a href="{{ route('gioithieu') }}">Giới thiệu</a></li>
                <li><a href="{{ route('blog') }}">Blog</a></li>
                <li><a href="{{ route('lienhe') }}">Liên hệ</a></li>
                <li><a href="{{ route('history') }}">Lịch sử</a></li>
            </ul>
        </div>
        @if($userId == NULL)
           <a href="{{ route('dangnhap') }}" id="dangnhap">Đăng nhập</a>
        @else
           @if($user->ma_quyen == 1)
               <div class="icon_user"><i class="fa-solid fa-user"></i></div>
               <div class="user">
                  <ul>
                    <li><p>Xin chào {{ $user->username }}</p></li>
                    <li><a href="{{ route('infouser') }}">Tài khoản</a></li>
                    <li> 
                        <form  action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" id="logout">Đăng xuất</button>
                        </form>
                    </li>
                  </ul>
               </div>
            @elseif($user->ma_quyen == 2)
               <div class="icon_user"><i class="fa-solid fa-user"></i></div>
               <div class="user">
                   <ul>
                      <li><p>Xin chào {{ $user->username }}</p></li>
                      <li><a href="{{ route('infouser') }}">Tài khoản</a></li>
                      <li>
                         <form  action="{{ route('logout') }}" method="POST" style="display: inline;">
                           @csrf
                           <button type="submit" id="logout">Đăng xuất</button>
                           </form>
                      </li>
                      <li><a href="{{ route('dashboard') }}">Admin</a></li>
                    </ul>
                </div>
            @endif
        @endif
        </div>
    </div>
</header>
<header class="headermobile">
    <ul>
        <li><i id="openmenu" class="fa-solid fa-bars"></i></li>
        <li><h2>TRAVELS</h2></li>

        @if($userId == NULL)
           <a href="{{ route('dangnhap') }}" id="dangnhap">Đăng nhập</a>
        @else
           @if($user->ma_quyen == 1)
               <div class="icon_user"><i class="fa-solid fa-user"></i></div>
               <div class="user">
                  <ul>
                    <li><p>Xin chào {{ $user->username }}</p></li>
                    <li><a href="{{ route('infouser') }}">Tài khoản</a></li>
                    <li>
                        <form  action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" id="logout">Đăng xuất</button>
                        </form>
                    </li>
                  </ul>
               </div>
            @elseif($user->ma_quyen == 2)
               <div class="icon_user"><i class="fa-solid fa-user"></i></div>
               <div class="user">
                   <ul>
                      <li><p>Xin chào {{ $user->username }}</p></li>
                      <li><a href="{{ route('infouser') }}">Tài khoản</a></li>
                      <li>
                         <form  action="{{ route('logout') }}" method="POST" style="display: inline;">
                           @csrf
                           <button type="submit" id="logout">Đăng xuất</button>
                           </form>
                      </li>
                      <li><a href="{{ route('dashboard') }}">Admin</a></li>
                    </ul>
                </div>
            @endif
        @endif
    </ul>
    
    <div class="menu">
        <div class="menutop">
            <h1>Danh mục</h1>
            <i id="closemenu" class="fa-solid fa-xmark"></i>
        </div>
        <div class="menubot">
            <div><a href="{{ route('home') }}">Trang chủ</a></div>
            <div class="banmuondidau">
                <a href="#!">Bạn muốn đi đâu</a>
                <div><a href="{{ route('banahills') }}">Bà Nà Hills</a></div>
                <div><a href="{{ route('bandaosontra') }}">Bán Đảo Sơn Trà</a></div>
                <div><a href="{{ route('nguhanhson') }}">Ngũ Hành Sơn</a></div>
                <div><a href="{{ route('nuithantai') }}">Núi Thần Tài</a></div>
                <div><a href="{{ route('hoian') }}">Hội An</a></div>
            </div>
            <div><a href="{{ route('gioithieu') }}">Giới thiệu</a></div>
            <div><a href="{{ route('blog') }}">Blog</a></div>
            <div><a href="{{ route('lienhe') }}">Liên hệ</a></div>
            <div><a href="{{ route('history') }}">Lịch sử</a></div>
        </div>
    </div>
    
</header>