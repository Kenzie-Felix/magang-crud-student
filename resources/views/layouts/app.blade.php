<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Magang</title>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            background: #f5f6fa;
        }

        .wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 80px;
            background: #ffffff;
            border-right: 1px solid #ddd;
            padding: 20px 10px;
            display: flex;
            flex-direction: column;
            align-items: center;
            transition: 0.3s;
        }

        .sidebar.expanded {
            width: 240px;
            align-items: flex-start;
            padding: 20px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: bold;
            color: #000000;
            margin-bottom: 25px;
            width: 100%;
            justify-content: center;
        }

        .sidebar.expanded .logo {
            justify-content: flex-start;
        }

        .logo span {
            display: none;
        }

        .sidebar.expanded .logo span {
            display: inline;
        }

        .logo-img {
            width: 75px;
            height: 75px;
            object-fit: contain;
        }

        .toggle-btn {
            background: linear-gradient(90deg, #b1001a, #ff4d6d);
            color: white;
            border: none;
            padding: 10px;
            border-radius: 10px;
            cursor: pointer;
            width: 100%;
            margin-bottom: 20px;
            font-size: 14px;
            transition: 0.3s;
        }

        .toggle-btn:hover {
            opacity: 0.85;
        }

        .menu {
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .menu a {
            text-decoration: none;
            color: #444;
            padding: 12px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: 0.3s;
            justify-content: center;
        }

        .sidebar.expanded .menu a {
            justify-content: flex-start;
        }

        .menu a:hover {
            background: #ffe6ea;
            color: #b1001a;
        }

        .menu a.active {
            background: linear-gradient(90deg, #b1001a, #ff4d6d);
            color: white;
        }

        .icon {
            font-size: 18px;
            width: 25px;
            text-align: center;
        }

        .text {
            display: none;
            font-size: 14px;
            font-weight: 500;
        }

        .sidebar.expanded .text {
            display: inline;
        }

        /* Spacer pengganti user profile */
        .spacer {
            margin-top: auto;
        }

        /* CONTENT */
        .content {
            flex: 1;
            padding: 30px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 14px;
            box-shadow: 0px 6px 18px rgba(0,0,0,0.08);
        }
    </style>
</head>

<body>

<div class="wrapper">

    {{-- Sidebar dipanggil dari file components --}}
    @include('components.sidebar')

    <div class="content">
        <div class="card">
            @yield('content')
        </div>
    </div>

</div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById("sidebar");
        sidebar.classList.toggle("expanded");
    }
</script>

</body>
</html>