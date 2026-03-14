<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>SStitch</title>

    <!-- Favicon -->
    <link rel="shortcut icon"  href="{{ asset('public/assets/images/fav.png') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/css/backend-plugin.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/css/backend.css?v=1.0.0') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/vendor/@fortawesome/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/vendor/line-awesome/dist/line-awesome/css/line-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('public/assets/vendor/remixicon/fonts/remixicon.css') }}">

    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.11.2/css/all.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet"
        href="https://maxst.icons8.com/vue-static/landings/line-awesome/font-awesome-line-awesome/css/all.min.css">
    <link rel="stylesheet"
        href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Poppins:wght@400;500&display=swap"
        rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">

    <style>
    .logo-ttle {
        display: none;
    }

    #loading {
        position: fixed;
        width: 100%;
        height: 100%;
        background: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
        top: 0;
        left: 0;
    }

    .logo-container {
        text-align: center;
    }

    .loading-logo {
        width: 520px;
        /* Adjust as needed */
        animation: blink 1.5s infinite ease-in-out;
    }

    .loading-text {
        margin-top: 10px;
        font-size: 18px;
        color: #007bff;
        font-weight: bold;
        animation: fadeText 1.5s infinite;
    }

    /* Blink Animation for Logo */
    @keyframes blink {

        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: 0.3;
        }
    }

    /* Text Fade Animation */
    @keyframes fadeText {

        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: 0.3;
        }
    }



    .logo-ttle {
        font-weight: 700;
        color: transparent
    }

    /* Labels */
    label {
        font-family: 'Montserrat', sans-serif;
        font-weight: 600;
        /* semi-bold so it's visible */
        font-size: 14px;
        margin-bottom: 4px;
        display: inline-block;
    }


    /* Headings */
    h1,
    h2,
    h3,
    h4,
    h5,
    h6,
    h1.mb-3,
    h2.mb-3,
    h3.mb-3,
    h4.mb-3,
    h5.mb-3 {
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        letter-spacing: 0.5px;
        margin-bottom: 10px;
    }

    /* Heading sizes */
    h3 {
        font-size: 1.5rem;
    }

    h4 {
        font-size: 1.25rem;
        color: black;
    }

    h5 {
        font-size: 1.1rem;
        font-weight: 600;
    }

    /* Table Wrapper */
    .table-responsive {
    border-radius: 8px;
    overflow-x: auto;   /* 👈 allow horizontal scroll */
    -webkit-overflow-scrolling: touch; /* 👈 smooth scroll on iOS */
    margin-bottom: 1rem;

    }

    /* Table */
    .table {
        border-collapse: collapse;
        margin-bottom: 0;
        width: 100%;
    }

    /* Table Header */
    /* Table Header */
    
    /* .table th {
        font-family: 'Montserrat', sans-serif !important;
        font-weight: 700 !important;
        font-size: 14px !important;
        text-transform: uppercase !important;
        letter-spacing: 0.5px !important;
        padding: 12px 14px !important;
        border: 1px solid #dee2e6 !important;
        vertical-align: middle !important;
        background-color: #f1f1f1 !important;
        /* force light grey */
        /* color: #333 !important; */
        /* force dark grey text */
    /* }  */
    /* Bootstrap bordered tables */
.table-bordered thead th,
.table-bordered thead td {
    font-family: 'Montserrat', sans-serif !important;
    font-weight: 700 !important;
    font-size: 14px !important;
    text-transform: uppercase !important;
    letter-spacing: 0.5px !important;
    padding: 12px 14px !important;
    border: 1px solid #dee2e6 !important;
    vertical-align: middle !important;

    background-color: #212529 !important; /* dark background */
    color: #ffffff !important;            /* white text */
}

/* DataTables headers */
table.dataTable thead th {
    background-color: #212529 !important;
    color: #ffffff !important;
}

/* Ensure sortable DataTable headers stay white */
table.dataTable thead th.sorting,
table.dataTable thead th.sorting_asc,
table.dataTable thead th.sorting_desc {
    color: #ffffff !important;
}


    table.dataTable thead th {
    font-family: 'Montserrat', sans-serif !important;
    font-weight: 700 !important;
    font-size: 14px !important;
    text-transform: uppercase !important;
    letter-spacing: 0.5px !important;
    padding: 12px 14px !important;
    border: 1px solid #dee2e6 !important;
    vertical-align: middle !important;

    background-color: #212529 !important; /* dark background */
    color: #ffffff !important;            /* force white font */
}

table.dataTable thead th.sorting,
table.dataTable thead th.sorting_asc,
table.dataTable thead th.sorting_desc {
    color: #ffffff !important;  /* keep white even when sortable */
}


    /* Table Body */
    .table td {
        font-family: 'Montserrat', sans-serif;
        font-weight: 600;
        font-size: 16px;
        padding: 10px 12px;
        border: 1px solid #dee2e6;
        vertical-align: middle;
        color: #212529;
        /* Bootstrap default dark text */
    }
    .table {
    overflow: visible !important;   /* allow dropdown to show */
    position: relative;             /* helps z-index stacking */
}

.table .dropdown-menu {
    z-index: 1050 !important;       /* make sure dropdown comes above table */
}

    /* Total Row */
    .table tfoot td {
        font-family: 'Montserrat', sans-serif;
        font-weight: 700;
        font-size: 15px;
        padding: 12px 14px;
        border: 1px solid #dee2e6;
        vertical-align: middle;
        background-color: #e9ecef;
        /* slightly darker grey */
        color: #000;
        /* strong black for totals */
    }

    /* Table Hover Effect */
    .table tbody tr:hover {
        background-color: #f8f9fa;
        /* subtle light grey hover */
    }


    /* Buttons */
    .btn-danger {
        background-color: #ff0000 !important;
        border-color: #ff0000 !important;
        color: #fff !important;
    }

    .btn-danger:hover,
    .btn-danger:focus {
        background-color: #fff !important;
        border-color: #cc0000 !important;
        color: #ff0000 !important;
    }

    /* Badges */
    .badge.bg-danger {
        background-color: #ff0000 !important;
        border: 1px solid #ff0000 !important;
        color: #fff !important;
        transition: all 0.2s ease-in-out;
        /* Smooth hover */
    }

    /* Badge hover (same as button hover) */
    .badge.bg-danger:hover,
    .badge.bg-danger:focus {
        background-color: #fff !important;
        border-color: #cc0000 !important;
        color: #ff0000 !important;
        cursor: pointer;
        /* optional: make it look clickable */
    }




    /* Primary Buttons */
    .btn-primary {
        background-color: #32bdea !important;
        border-color: #32bdea !important;
        color: #fff !important;
    }

    .btn-primary:hover,
    .btn-primary:focus {
        background-color: #fff !important;
        border-color: #32bdea !important;
        color: #32bdea !important;
    }

    /* Info Badges */
    .badge.badge-info {
        background-color: #32bdea !important;
        border: 1px solid #32bdea !important;
        color: #fff !important;
        transition: all 0.2s ease-in-out;
    }

    /* Badge hover (same as button hover) */
    .badge.badge-info:hover,
    .badge.badge-info:focus {
        background-color: #fff !important;
        border-color: #32bdea !important;
        color: #32bdea !important;
        cursor: pointer;
    }


    /* Info Buttons */
    .btn-info {
        background-color: #32bdea !important;
        /* custom blue */
        border-color: #32bdea !important;
        color: #fff !important;
    }

    /* Hover / Focus */
    .btn-info:hover,
    .btn-info:focus {
        background-color: #fff !important;
        /* white background */
        border-color: #32bdea !important;
        /* blue border */
        color: #32bdea !important;
        /* blue text */
    }

    /* Success Buttons */
    .btn-success {
        background-color: #5eb47c !important;
        /* custom green */
        border-color: #5eb47c !important;
        color: #fff !important;
    }

    /* Hover / Focus */
    .btn-success:hover,
    .btn-success:focus {
        background-color: #fff !important;
        /* white background */
        border-color: #5eb47c !important;
        /* custom green border */
        color: #5eb47c !important;
        /* custom green text */
    }
    /* ✅ Sidebar Links */
.iq-sidebar .iq-menu li a {
    display: flex;
    align-items: center;
    font-family: 'Roboto', sans-serif !important;
    font-size: 12px;
    font-weight: 500;
    color: black; /* default */
    margin: 0 10px 5px 0;   /* top right bottom left */
    padding: 15px 20px;     /* top/bottom left/right */
    transition: color 0.3s ease;
}

/* ✅ Icon */
.iq-sidebar .iq-menu li i {
    font-size: 22px;
    color: black;
    transition: color 0.3s ease;
}

/* ✅ Text */
.iq-sidebar .iq-menu li span {
    margin: 0 0 0 10px; /* space after icon */
}

/* ✅ Hover */
.iq-sidebar .iq-menu li a:hover,
.iq-sidebar .iq-menu li a:hover i,
.iq-sidebar .iq-menu li a:hover span {
    color: #ff0000d6 !important; /* Red on hover */
}

/* ✅ Active */
.iq-sidebar .iq-menu li.active > a,
.iq-sidebar .iq-menu li.active > a i,
.iq-sidebar .iq-menu li.active > a span {
    color: #ff0000f2 !important; /* Red when active */
    font-weight: 700;
}

    </style>
</head>

<body class="  ">
    <!-- loader Start -->
    <!-- Loader Start -->
    <div id="loading">
        <div class="logo-container">
            <img src="{{ asset('public/assets/images/logo/logo black version.jpg') }}" alt="Logo" class="loading-logo">
            <p class="loading-text"></p>
        </div>
    </div>
    <!-- Loader End -->
    <!-- loader END -->
    <!-- Wrapper Start -->
    <div class="wrapper">
    <div class="iq-sidebar sidebar-default">
    <div class="iq-sidebar-logo d-flex align-items-center justify-content-between">
        <a href="{{ route('dashboard.summary') }}" class="header-logo d-flex align-items-center">
            <img src="{{ asset('public/assets/images/logo/sidelogo.jpg') }}"
                 class="img-fluid logo-title light-logo ml-3" alt="logo">
            <h5 class="logo-ttle light-logo ml-3">SStitch</h5>
        </a>
        <div class="iq-menu-bt-sidebar ml-0">
            <i class="las la-bars wrapper-menu"></i>
        </div>
    </div>

    <div class="data-scrollbar" data-scroll="1">
        <nav class="iq-sidebar-menu">
            <ul id="iq-sidebar-toggle" class="iq-menu">

                <!-- Dashboard -->
                <li class="nav-item {{ request()->routeIs('dashboard.summary') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.summary') }}" class="nav-link d-flex align-items-center">
                        <i class="las la-home mr-2" style="font-size:22px;"></i>
                        <span class="font-weight-bold" style="font-size:16px;">Dashboard</span>
                    </a>
                </li>

                <!-- Products -->
                <li class="nav-item {{ request()->routeIs('products.*') ? 'active' : '' }}">
                    <a href="#product" class="nav-link collapsed d-flex align-items-center"
                       data-toggle="collapse"
                       aria-expanded="{{ request()->routeIs('products.*') ? 'true' : 'false' }}">
                        <i class="las la-boxes mr-2" style="font-size:22px;"></i>
                        <span class="font-weight-bold" style="font-size:16px;">Product</span>
                        <i class="las la-angle-right iq-arrow-right arrow-active ml-auto"></i>
                    </a>
                    <ul id="product"
                        class="iq-submenu collapse {{ request()->routeIs('products.*') ? 'show' : '' }}"
                        data-parent="#iq-sidebar-toggle">
                        <li class="{{ request()->routeIs('products.create') ? 'active' : '' }}">
                            <a href="{{ route('products.create') }}">
                                <i class="las la-minus"></i><span>Create</span>
                            </a>
                        </li>
                        <li class="{{ request()->routeIs('products.index') ? 'active' : '' }}">
                            <a href="{{ route('products.index') }}">
                                <i class="las la-minus"></i><span>List</span>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Purchase Inventory -->
                <li class="nav-item {{ request()->routeIs('inventory.*') ? 'active' : '' }}">
                    <a href="#inventory" class="nav-link collapsed d-flex align-items-center"
                       data-toggle="collapse"
                       aria-expanded="{{ request()->routeIs('inventory.*') ? 'true' : 'false' }}">
                        <i class="las la-warehouse mr-2" style="font-size:22px;"></i>
                        <span class="font-weight-bold" style="font-size:16px;">Purchased Inventory</span>
                        <i class="las la-angle-right iq-arrow-right arrow-active ml-auto"></i>
                    </a>
                    <ul id="inventory"
                        class="iq-submenu collapse {{ request()->routeIs('inventory.*') ? 'show' : '' }}"
                        data-parent="#iq-sidebar-toggle">
                        <li class="{{ request()->routeIs('inventory.create') ? 'active' : '' }}">
                            <a href="{{ route('inventory.create') }}"><i class="las la-minus"></i><span>Create</span></a>
                        </li>
                        <li class="{{ request()->routeIs('inventory.index') ? 'active' : '' }}">
                            <a href="{{ route('inventory.index') }}"><i class="las la-minus"></i><span>List</span></a>
                        </li>
                    </ul>
                </li>

                <!-- Sell Inventory -->
                <li class="nav-item {{ request()->routeIs('sale_inventory.*') ? 'active' : '' }}">
                    <a href="#saleInventory" class="nav-link collapsed d-flex align-items-center"
                       data-toggle="collapse"
                       aria-expanded="{{ request()->routeIs('sale_inventory.*') ? 'true' : 'false' }}">
                        <i class="las la-cash-register mr-2" style="font-size:22px;"></i>
                        <span class="font-weight-bold" style="font-size:16px;">Sell Inventory</span>
                        <i class="las la-angle-right iq-arrow-right arrow-active ml-auto"></i>
                    </a>
                    <ul id="saleInventory"
                        class="iq-submenu collapse {{ request()->routeIs('sale_inventory.*') ? 'show' : '' }}"
                        data-parent="#iq-sidebar-toggle">
                        <li class="{{ request()->routeIs('sale_inventory.create') ? 'active' : '' }}">
                            <a href="{{ route('sale_inventory.create') }}"><i class="las la-minus"></i><span>Create</span></a>
                        </li>
                        <li class="{{ request()->routeIs('sale_inventory.index') ? 'active' : '' }}">
                            <a href="{{ route('sale_inventory.index') }}"><i class="las la-minus"></i><span>List</span></a>
                        </li>
                    </ul>
                </li>

                <!-- Stock -->
                <li class="nav-item {{ request()->routeIs('stock.index') ? 'active' : '' }}">
                    <a href="{{ route('stock.index') }}" class="nav-link d-flex align-items-center">
                        <i class="las la-box mr-2" style="font-size:22px;"></i>
                        <span class="font-weight-bold" style="font-size:16px;">Stock</span>
                    </a>
                </li>

                <!-- Orders -->
                               <li class="nav-item {{ request()->routeIs('orders.*') ? 'active' : '' }}">
                    <a href="#orders" class="nav-link collapsed d-flex align-items-center"
                       data-toggle="collapse"
                       aria-expanded="{{ request()->routeIs('orders.*') ? 'true' : 'false' }}">
                        <i class="las la-shopping-bag mr-2" style="font-size:22px;"></i>
                        <span class="font-weight-bold" style="font-size:16px;">Order</span>
                        <i class="las la-angle-right iq-arrow-right arrow-active ml-auto"></i>
                    </a>
<ul id="orders"
    class="iq-submenu collapse {{ request()->routeIs('orders.*') ? 'show' : '' }}"
    data-parent="#iq-sidebar-toggle">
   <li class="{{ request()->routeIs('orders.list') ? 'active' : '' }}">
        <a href="{{ route('orders.list') }}"><i class="las la-minus"></i><span>List</span></a>
    </li> 
    <li class="{{ request()->routeIs('orders.create') ? 'active' : '' }}">
        <a href="{{ route('orders.create') }}"><i class="las la-minus"></i><span>Create</span></a>
    </li>
    <li class="{{ request()->routeIs('orders.index') ? 'active' : '' }}">
        <a href="{{ route('orders.index') }}"><i class="las la-minus"></i><span>On Hold</span></a>
    </li>
    <li class="{{ request()->routeIs('orders.completed') ? 'active' : '' }}">
        <a href="{{ route('orders.completed') }}"><i class="las la-minus"></i><span>Completed</span></a>
    </li>
    <li class="{{ request()->routeIs('orders.delivered') ? 'active' : '' }}">
        <a href="{{ route('orders.delivered') }}"><i class="las la-minus"></i><span>Delivered</span></a>
    </li>
    <li class="{{ request()->routeIs('orders.makhrooz') ? 'active' : '' }}">
        <a href="{{ route('orders.makhrooz') }}"><i class="las la-minus"></i><span>Previous Amount</span></a>
    </li> 
    <li class="{{ request()->routeIs('orders.customers') ? 'active' : '' }}">
        <a href="{{ route('orders.customers') }}"><i class="las la-minus"></i><span>Customers List</span></a>
    </li>
</ul>

                </li>
                <!-- Expenses -->
                <li class="nav-item {{ request()->routeIs('expenses.*') ? 'active' : '' }}">
                    <a href="#expenses" class="nav-link collapsed d-flex align-items-center"
                       data-toggle="collapse"
                       aria-expanded="{{ request()->routeIs('expenses.*') ? 'true' : 'false' }}">
                        <i class="las la-receipt mr-2" style="font-size:22px;"></i>
                        <span class="font-weight-bold" style="font-size:16px;">Expense</span>
                        <i class="las la-angle-right iq-arrow-right arrow-active ml-auto"></i>
                    </a>
                    <ul id="expenses"
                        class="iq-submenu collapse {{ request()->routeIs('expenses.*') ? 'show' : '' }}"
                        data-parent="#iq-sidebar-toggle">
                        <li class="{{ request()->routeIs('expenses.create') ? 'active' : '' }}">
                            <a href="{{ route('expenses.create') }}"><i class="las la-minus"></i><span>Create</span></a>
                        </li>
                        <li class="{{ request()->routeIs('expenses.index') ? 'active' : '' }}">
                            <a href="{{ route('expenses.index') }}"><i class="las la-minus"></i><span>List</span></a>
                        </li>

                    </ul>
                </li>
 <!-- Borrow -->
 <li class="nav-item {{ request()->routeIs('borrow.*') ? 'active' : '' }}">
    <a href="{{ route('borrow.index') }}" class="nav-link d-flex align-items-center">
        <i class="las la-hand-holding-usd mr-2" style="font-size:22px;"></i>
        <span class="font-weight-bold" style="font-size:16px;">Borrow Amount</span>
    </a>
</li>
        


                     <!-- Billing -->
                     <li class="nav-item {{ request()->routeIs('billings.*') ? 'active' : '' }}">
                            <a href="{{ route('billings.index') }}" class="nav-link d-flex align-items-center">
                                <i class="las la-file-invoice-dollar mr-2" style="font-size:22px;"></i>
                                <span class="font-weight-bold" style="font-size:16px;">Billing</span>
                            </a>
                        </li>
                                        
                @auth
                    @if(auth()->user()->role === 'admin')  

                        <!-- Branches -->
                        <li class="nav-item {{ request()->routeIs('branches.*') ? 'active' : '' }}">
                            <a href="{{ route('branches.index') }}" class="nav-link d-flex align-items-center">
                                <i class="las la-network-wired mr-2" style="font-size:22px;"></i>
                                <span class="font-weight-bold" style="font-size:16px;">Branch</span>
                            </a>
                        </li>


    @endif
                @endauth
            </ul>
        </nav>
        <div class="p-3"></div>
    </div>
</div>


        <div class="iq-top-navbar">
            <div class="iq-navbar-custom">
                <nav class="navbar navbar-expand-lg navbar-light p-0">


                <div class="iq-navbar-logo d-flex align-items-center justify-content-between w-100 position-relative">

<!-- Left: Menu Icon -->
<div class="d-flex align-items-center">
    <i class="las la-bars wrapper-menu"></i>
</div>

<!-- Center: Logo -->
<a href="{{ route('dashboard.summary') }}"
   class="header-logo d-flex align-items-center text-center position-absolute"
   style="left: 50%; transform: translateX(-50%);">
    <img src="{{ asset('public/assets/images/logo/sidelogo.jpg') }}" class="img-fluid rounded-normal"
         alt="logo" style="height: 40px;">
    <h5 class="logo-ttle mb-0 ml-2">SStich</h5>
</a>

<!-- Right: Logout -->
<form method="POST" action="{{ route('logout') }}" class="mb-0">
    @csrf
    <button type="submit" class="btn border">
        Logout
    </button>
</form>
</div>



                    <div class="iq-search-bar device-search">
                        <h5 class="logo-ttle ml-3 ">SStich</h5>

                    </div>
                    <div class="d-flex align-items-center">

                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                            <ul class="navbar-nav ml-auto navbar-list align-items-center">





                                <li class="nav-item nav-icon dropdown caption-content">
                                    <a href="#" class="search-toggle dropdown-toggle" id="dropdownMenuButton4"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <img src="../assets/images/user/1.png" class="img-fluid rounded" alt="user">
                                    </a>
                                    <div class="iq-sub-dropdown dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <div class="card shadow-none m-0">
                                            <div class="card-body p-0 text-center">
                                                <div class="media-body profile-detail text-center">
                                                    <img src="{{ asset('public/assets/images/logo/logo black version.jpg') }}"
                                                        alt="profile-bg" class="rounded-top img-fluid mb-4">
                                                    <img src="../assets/images/user/1.png" alt="profile-img"
                                                        class="rounded profile-img img-fluid avatar-70">
                                                </div>
                                                <div class="p-3">
                                                    <h5 class="mb-1"> <span class="">Welcome,
                                                            {{ $managerName ?? 'Manager' }}</span>
                                                    </h5>
                                                    <div class="d-flex align-items-center justify-content-center mt-3">

                                                        <form method="POST" action="{{ route('logout') }}">
                                                            @csrf
                                                            <button type="submit" class="btn border">
                                                                LOGOUT
                                                            </button>
                                                        </form>
                                                    </div>


                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
        <div class="modal fade" id="new-order" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="popup text-left">
                            <h4 class="mb-3">New Order</h4>
                            <div class="content create-workform bg-body">
                                <div class="pb-3">
                                    <label class="mb-2">Email</label>
                                    <input type="text" class="form-control" placeholder="Enter Name or Email">
                                </div>
                                <div class="col-lg-12 mt-4">
                                    <div class="d-flex flex-wrap align-items-ceter justify-content-center">
                                        <div class="btn btn-primary mr-4" data-dismiss="modal">Cancel</div>
                                        <div class="btn btn-outline-primary" data-dismiss="modal">Create</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <script>
        window.addEventListener("load", function() {
            setTimeout(function() {
                document.getElementById("loading").style.display = "none";
            }, 2000); // Delay in milliseconds (2000 = 2 seconds)
        });
        </script>


</body>