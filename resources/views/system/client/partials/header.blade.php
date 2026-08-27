 <!-- Left Panel -->
 <aside id="left-panel" class="left-panel bg_dark">
        <nav class="navbar navbar-expand-sm navbar-default bg_dark">
            <div class="navbar-header">
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#main-menu" aria-controls="main-menu" aria-expanded="false" aria-label="Toggle navigation">
                    <i class="fa fa-bars"></i>
                </button>
                <a class="navbar-brand" href="{{url('/')}}"><img src="https://d2qm0ujl2z05ua.cloudfront.net/logo/vista_logo.png" alt="Logo"></a>
                <a class="navbar-brand hidden" href="{{url('/')}}"><img src="https://d2qm0ujl2z05ua.cloudfront.net/logo/vista_v.png" alt="Logo"></a>
            </div>
            <div id="main-menu" class="main-menu collapse navbar-collapse">
                <ul class="nav navbar-nav">
                    <li class="navbar-item">
                        <a href="{{route('home')}}" class="navbar-link"><i class="menu-icon fa fa-dashboard"></i> Home </a>
                    </li>
                    <li class="menu-item-has-children active dropdown navbar-item">
                        <a href="javascript:void();" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="menu-icon ti-wallet"></i>Wallet</a>
                        <ul class="sub-menu children dropdown-menu">
                            <li class="navbar-item active">
                                <a href="javascript:void();" class="nav-link"><img class="img-fluid" src="https://d2qm0ujl2z05ua.cloudfront.net/logo/vista_v.png" style="margin-top:-9px; max-width:7%;">
                                   VistaCoin
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="navbar-item">
                        <a href="javascript:void();" class="navbar-link"> <i class="menu-icon fa fa-th"></i>Exchange</a>
                    </li>
                </ul>
            </div><!-- /.navbar-collapse -->
        </nav>
    </aside><!-- /#left-panel -->
    <!-- Left Panel -->

    <!-- Right Panel -->
    <div id="right-panel" class="right-panel ">

        <!-- Header-->
        <header id="header" class="header bg_dark">

            <div class="header-menu">

                <div class="col-sm-7">
                    <a id="menuToggle" class="menutoggle pull-left"><i class="fa fa fa-tasks"></i></a>
                    <div class="header-left">
                        <button class="search-trigger"><i class="fa fa-search text-white"></i></button>
                        <div class="form-inline">
                            <form class="search-form">
                                <input class="form-control mr-sm-2" type="text" placeholder="Search ..." aria-label="Search">
                                <button class="search-close" type="submit"><i class="fa fa-close"></i></button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-sm-5">
                    <div class="user-area dropdown float-right">
                        <a href="#" class="dropdown-toggle" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <img class="user-avatar rounded-circle" src="https://d2ip1nt5ksidae.cloudfront.net/icons/default-avatar.png" alt="User Avatar">
                        <p class="text-white text-uppercase client_name" >{{ Auth::user()->name}}</p>   
                    </a>

                        <div class="user-menu dropdown-menu">
                            <a class="nav-link text-center dropdown-item" href="{{route('profile.index')}}"><i class="fa fa-user"></i> My Profile</a>
                            <!-- <a class="nav-link" href="#"><i class="fa fa-user"></i> Notifications <span class="count">13</span></a> -->
                            <a class="dropdown-item" href="{{ route('logout') }}"
                                onclick="event.preventDefault();
                                document.getElementById('logout-form').submit();">
                             <i class="fa fa-power-off"></i> {{ __('Logout') }}
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    </div>

                </div>
            </div>

        </header><!-- /header -->
        <!-- Header-->