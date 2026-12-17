<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Pegawai</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body{
            background:#f4f6f9;
        }

        .sidebar{
            width:250px;
            height:100vh;
            position:fixed;
            background:#212529;
            color:white;
        }

        .sidebar a{
            color:white;
            text-decoration:none;
            display:block;
            padding:15px;
        }

        .sidebar a:hover{
            background:#343a40;
        }

        .content{
            margin-left:250px;
            padding:20px;
        }

        .card{
            border:none;
            border-radius:15px;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h3 class="text-center py-3">Admin Panel</h3>

    <a href="/">Dashboard</a>
    <a href="/pegawai">Data Pegawai</a>
</div>

<div class="content">
    @yield('content')
</div>

<script src="https://code.jquery.com/jquery-3.7.1.js"></script>

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

@stack('scripts')

</body>
</html>