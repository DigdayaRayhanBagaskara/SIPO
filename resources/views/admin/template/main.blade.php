<!DOCTYPE html>
<html lang="en">

<head>
    <base href="http://sipo.test/backend/">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>SIPO - Apotek Klinik Pratama Labuh Baru</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">
    <link href="vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet" </head> <body id="page-top">
            <!-- Add SweetAlert CSS and JS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18/dist/sweetalert2.min.js"></script>

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="/admin">
                <div class="sidebar-brand-icon">
                    <i class="fas fa-hospital"></i>
                </div>
                <div class="sidebar-brand-text mx-3">SIPO - AKPLB</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item active">
                <a class="nav-link" href="/admin">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>


            <!-- Heading -->
            <!-- <div class="sidebar-heading">
                Interface
            </div> -->

            <!-- Nav Item - Data User -->
            <li class="nav-item active">
                <a class="nav-link" href="/admin/data_akun">
                    <i class="fas fa-fw fa-user-nurse"></i>
                    <span>Data Akun</span></a>
            </li>

            <!-- Nav Item - Data Master Menu -->
            <li class="nav-item active">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo"
                    aria-expanded="true" aria-controls="collapseTwo">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>Data Master</span>
                </a>
                <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="/admin/data_k_konsumen">Data Kategori Konsumen</a>
                        <a class="collapse-item" href="/admin/data_k_pemasok">Data Kategori Pemasok</a>
                        <a class="collapse-item" href="/admin/data_k_obat">Data Kategori Obat</a>
                        <a class="collapse-item" href="/admin/data_obat">Data Obat</a>
                    </div>
                </div>
            </li>

            <!-- Nav Item --->
            <li class="nav-item active">
                <a class="nav-link" href="/admin/data_persediaan_obat">
                    <i class="fas fa-fw fa-prescription-bottle-medical"></i>
                    <span>Data Persediaan Obat</span></a>
            </li>

            <!-- Nav Item --->
            <li class="nav-item active">
                <a class="nav-link" href="/admin/data_permintaan_obat">
                    <i class="fas fa-fw fa-medkit"></i>
                    <span>Data Permintaan Obat</span></a>
            </li>

            <!-- Nav Item --->
            <li class="nav-item active">
                <a class="nav-link" href="/admin/data_obat_masuk">
                    <i class="fas fa-fw fa-notes-medical"></i>
                    <span>Data Obat Masuk</span></a>
            </li>

            <!-- Nav Item - Data Master Menu -->
            <li class="nav-item active">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#obatkeluar"
                    aria-expanded="true" aria-controls="obatkeluar">
                    <i class="fas fa-fw fa-truck-medical"></i>
                    <span>Data Obat Keluar</span>
                </a>
                <div id="obatkeluar" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <a class="collapse-item" href="/admin/data_penjualan_obat">Data Penjualan Obat</a>
                        <a class="collapse-item" href="/admin/data_obat_expired">Data Obat Expired</a>
                    </div>
                </div>
            </li>

            <!-- Nav Item --->
            <li class="nav-item active">
                <a class="nav-link" href="/admin/data_notifikasi_apotek">
                    <i class="fas fa-fw fa-comment-medical"></i>
                    <span>Notifikasi Apotek</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>
                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <div class="nav-item">
                            <a class="nav-link" href="/admin/data_notifikasi_apotek">
                                    <i class="fas fa-bell fa-fw"></i>
                                    <!-- Counter - Alerts -->
                                    @php
                                    $dataU = json_decode(Auth::user()->notifikasi, true);
                                    if(count($dataU) == 0 ){
                                        $dataNA = $dataU;
                                    }elseif(count($dataU) > 0 ){
                                        $dataNA = $dataU;
                                    }else{
                                        $dataNA = explode(',', implode(',', $dataU));
                                    }
                                    $jml_notifikasi = count($dataNA);
                                    @endphp
                                    @if($jml_notifikasi >= 9)
                                        <span class="badge badge-danger badge-counter">9+</span>
                                    @else
                                        <span class="badge badge-danger badge-counter">{{$jml_notifikasi}}</span>
                                    @endif
                                </a>
                        </div>
                        <div class="topbar-divider d-none d-sm-block">
                        </div>

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">Selamat Datang,
                                    {{Auth::user()->nama}}!</span>
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="{{ route('logout') }}" href="{{ route('logout') }}"
                                    onclick="event.preventDefault();
                                                    document.getElementById('logout-form').submit();">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                    Logout
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">@yield('breadcrumb')</h1>
                    </div>

                    @yield('content')


                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; SIPO - AKPLB</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->


    <!-- Add jQuery (if not already included) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="vendor/datatables/dataTables.bootstrap4.min.js"></script>
    <!-- Page level plugins -->
    <script src="vendor/chart.js/Chart.min.js"></script>
    @yield('js')
    <script>
        $(document).ready(function () {
            $('#dataTable').DataTable({})
        });

    </script>
    <script>
        $(document).ready(function () {
            $('#dataTable1').DataTable({})
        });
    </script>
    </body>
    <script src="https://kit.fontawesome.com/bd0ad60209.js" crossorigin="anonymous"></script>
</html>
