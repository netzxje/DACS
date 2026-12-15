<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('frontend/css/Admin/mobile/dashboard-mobile.css') }}" media="(max-width: 700px)" />
    <link rel="stylesheet" href="{{ asset('frontend/css/Admin/tablet/dashboard-tablet.css') }}" media="(min-width: 701px) and (max-width: 1024px)" />
    <link rel="stylesheet" href="{{ asset('frontend/css/Admin/dashboard.css') }}" media="(min-width: 1025px)">

    <title>Tour Management</title>
</head>
<body>
    @include('header_admin')
    @include('menu_admin')

    
    {{-- <script src="https://cdn.tailwindcss.com"></script> --}}
    <div class="main-content">
        <div class="container mx-auto p-4">
            <div class="bg-white shadow-md rounded-lg p-6">
                <h1 class="text-4xl font-bold mb-6 text-center text-blue-600">Tour Management Dashboard</h1>
                <h2 class="text-3xl font-semibold mb-4 text-gray-700">Statistics</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    <div class="card bg-white shadow-md rounded-lg p-6 border-t-4 border-green-500">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-xl text-gray-500 uppercase">Revenue Month</p>
                                <p class="text-3xl font-bold text-gray-700">{{ number_format($revenueMonth, 0, ',', '.') }} VNĐ</p>
                            </div>
                            <i class="fas fa-dollar-sign text-green-500 text-4xl"></i>
                        </div>
                    </div>
                    <div class="card bg-white shadow-md rounded-lg p-6 border-t-4 border-green-500">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-xl text-gray-500 uppercase">Revenue Year</p>
                                <p class="text-3xl font-bold text-gray-700">{{ number_format($revenue, 0, ',', '.') }} VNĐ</p>
                            </div>
                            <i class="fas fa-dollar-sign text-green-500 text-4xl"></i>
                        </div>
                    </div>
                    <div class="card bg-white shadow-md rounded-lg p-6 border-t-4 border-blue-500">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-xl text-gray-500">CUSTOMERS</p>
                                <p class="text-3xl font-bold text-gray-700">{{ $userCount }}</p>
                            </div>
                            <i class="fas fa-users text-blue-500 text-4xl"></i>
                        </div>
                    </div>
                    <div class="card bg-white shadow-md rounded-lg p-6 border-t-4 border-blue-500">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-xl text-gray-500">EMPLOYEES</p>
                                <p class="text-3xl font-bold text-gray-700">{{ $employeeCount }}</p>
                            </div>
                            <i class="fas fa-user-tie text-blue-500 text-4xl"></i>
                        </div>
                    </div>
                    <div class="card bg-white shadow-md rounded-lg p-6 border-t-4 border-blue-500">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-xl text-gray-500">TOUR PACKAGES</p>
                                <p class="text-3xl font-bold text-gray-700">{{ $tourCount }}</p>
                            </div>
                            <i class="fas fa-suitcase-rolling text-blue-500 text-4xl"></i>
                        </div>
                    </div>
                    <div class="card bg-white shadow-md rounded-lg p-6 border-t-4 border-blue-500">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-xl text-gray-500">CATEGORY</p>
                                <p class="text-3xl font-bold text-gray-700">{{ $categoryCount }}</p>
                            </div>
                            <i class="fas fa-book text-blue-500 text-4xl"></i>
                        </div>
                    </div>
                    <div class="card bg-white shadow-md rounded-lg p-6 border-t-4 border-yellow-500">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-xl text-gray-500">TOURIST</p>
                                <p class="text-3xl font-bold text-gray-700">{{ $touristCount }}</p>
                            </div>
                            <i class="fas fa-clock text-yellow-500 text-4xl"></i>
                        </div>
                    </div>
                    <div class="card bg-white shadow-md rounded-lg p-6 border-t-4 border-yellow-500">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-xl text-gray-500">FEEDBACK</p>
                                <p class="text-3xl font-bold text-gray-700">{{ $feedbackCount }}</p>
                            </div>
                            <i class="fas fa-clock text-yellow-500 text-4xl"></i>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>

    {{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> --}}
    @include('footer')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{ asset('frontend/js/admin/bill.js') }}"> </script>
</body>
</html>
