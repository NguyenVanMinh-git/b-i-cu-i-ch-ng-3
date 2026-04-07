<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ thống Quản lý Khóa học - CMS</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome 6 (Icon) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
        }

        /* Sidebar Styling */
        #sidebar {
            min-width: 250px;
            max-width: 250px;
            min-height: 100vh;
            background: #2c3e50;
            color: #fff;
            transition: all 0.3s;
            position: fixed;
            z-index: 999;
        }

        #sidebar .sidebar-header {
            padding: 20px;
            background: #1a252f;
            text-align: center;
        }

        #sidebar ul.components {
            padding: 20px 0;
        }

        #sidebar ul li a {
            padding: 12px 25px;
            display: block;
            color: #bdc3c7;
            text-decoration: none;
            transition: 0.3s;
        }

        #sidebar ul li a:hover {
            color: #fff;
            background: #34495e;
        }

        #sidebar ul li.active > a {
            color: #fff;
            background: #3498db;
            border-left: 5px solid #fff;
        }

        /* Main Content Styling */
        #content {
            width: calc(100% - 250px);
            margin-left: 250px;
            transition: all 0.3s;
            min-height: 100vh;
        }

        /* Topbar Search Styling */
        .navbar {
            padding: 10px 20px;
            background: #fff;
            border: none;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }

        .search-wrapper {
            max-width: 500px;
            width: 100%;
        }

        .search-input {
            background-color: #f1f3f4 !important;
            border-radius: 20px 0 0 20px !important;
            border: none !important;
        }

        .search-btn {
            background-color: #f1f3f4 !important;
            border-radius: 0 20px 20px 0 !important;
            border: none !important;
            color: #5f6368 !important;
        }

        @media (max-width: 768px) {
            #sidebar { margin-left: -250px; }
            #content { width: 100%; margin-left: 0; }
            #sidebar.active { margin-left: 0; }
        }
    </style>
</head>
<body>

    <div class="wrapper d-flex">
        <!-- Sidebar (Giữ nguyên) -->
        <nav id="sidebar">
            <div class="sidebar-header">
                <h4 class="mb-0 fw-bold"><i class="fas fa-graduation-cap me-2"></i>CMS MENU</h4>
            </div>

            <ul class="list-unstyled components">
                <li class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <a href="{{ route('dashboard') }}">
                        <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                    </a>
                </li>
                <li class="{{ request()->is('courses*') ? 'active' : '' }}">
                    <a href="{{ route('courses.index') }}">
                        <i class="fas fa-layer-group me-2"></i> Quản lý khóa học
                    </a>
                </li>
                <li class="{{ request()->is('lessons*') ? 'active' : '' }}">
                    <a href="{{ route('lessons.index') }}">
                        <i class="fas fa-book me-2"></i> Bài học (Lessons)
                    </a>
                </li>
                <li class="{{ request()->is('enrollments*') ? 'active' : '' }}">
                    <a href="{{ route('enrollments.index') }}">
                        <i class="fas fa-user-plus me-2"></i> Đăng ký (Enroll)
                    </a>
                </li>
                <hr class="mx-3 opacity-25">
                <li>
                    <a href="#"><i class="fas fa-cog me-2"></i> Cài đặt hệ thống</a>
                </li>
                <li>
                    <a href="#" class="text-danger"><i class="fas fa-sign-out-alt me-2"></i> Đăng xuất</a>
                </li>
            </ul>
        </nav>

        <!-- Page Content -->
        <div id="content">
            <!-- Top Navbar có ô Tìm kiếm ở giữa -->
            <nav class="navbar navbar-expand-lg navbar-light sticky-top">
                <div class="container-fluid">
                    <!-- Nút Toggle bên trái -->
                    <button type="button" id="sidebarCollapse" class="btn btn-light border-0">
                        <i class="fas fa-align-left text-primary"></i>
                    </button>
                    
                    <!-- Ô TÌM KIẾM Ở GIỮA -->
                    <div class="flex-grow-1 d-flex justify-content-center px-3 px-md-5">
                        <form action="{{ route('dashboard') }}" method="GET" class="search-wrapper">
                            <div class="input-group">
                                <input type="text" name="search" class="form-control search-input shadow-none" 
                                       placeholder="Tìm kiếm khóa học..." value="{{ request('search') }}">
                                <button class="btn search-btn shadow-none" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Thông tin Admin bên phải -->
                    <div class="d-flex align-items-center">
                        <div class="me-3 text-end d-none d-md-block">
                            <small class="text-muted d-block" style="font-size: 0.7rem;">Xin chào,</small>
                            <span class="fw-bold small">Admin Manager</span>
                        </div>
                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold" 
                             style="width: 40px; height: 40px; font-size: 0.85rem;">
                            AD
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Main Content Area -->
            <div class="container-fluid px-4 pt-2">
                @yield('content')
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS & Popper -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>

    <script>
        // Script để toggle sidebar
        document.getElementById('sidebarCollapse').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
            // Cập nhật lề cho content khi ẩn/hiện sidebar trên màn hình lớn
            if (window.innerWidth > 768) {
                const content = document.getElementById('content');
                const sidebar = document.getElementById('sidebar');
                if (sidebar.classList.contains('active')) {
                    sidebar.style.marginLeft = "-250px";
                    content.style.width = "100%";
                    content.style.marginLeft = "0";
                } else {
                    sidebar.style.marginLeft = "0";
                    content.style.width = "calc(100% - 250px)";
                    content.style.marginLeft = "250px";
                }
            }
        });
    </script>
</body>
</html>