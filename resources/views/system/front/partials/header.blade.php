
  <header id="header" class="fixed-top">
         <nav class="navbar navbar-expand-md navbar-light shadow-sm">
            <div class="container">
                <div class="brand-logo">
                    <a class="navbar-brand" href="{{ url('/') }}">
                        <img src="https://d3h50kjprzsnxu.cloudfront.net/logo/vista_logo.png" alt="logo" class="img-fluid" style="max-width: 50%;">      
                    </a>
                </div>
                    
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav mr-auto">
                       
                      
                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ml-auto">
                        <li class="active nav-item"><a href="#hero" class="nav-link ">Home</a></li>
                        <li class="nav-item"><a href="#about" class="particlesSolution nav-link">About</a></li>
                        <li class="nav-item"><a href="#services" class="nav-link">Services</a></li>
                        <li class="nav-item"><a href="#team" class="nav-link">Team</a></li>
                        <li class="nav-item"><a href="#roadmap" class="nav-link">Roadmap</a></li>
                        <li class="nav-item"><a href="#contact" class="nav-link">Contact</a></li>
                        
                        <!-- Authentication Links -->
                        @guest
                            @if (Route::has('login'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                                </li>
                            @endif
                            
                            @if (Route::has('register'))
                                <li class="nav-item">
                                    <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                                </li>
                            @endif
                        @else
                            <li class="nav-item">
                            <a href="{{url('/home')}}" class="dashboard nav-link" style="color:red;"> Dashboard </a>
                                <!-- <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>

                                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div> -->
                            </li>
                        @endguest
                        <li class="buy_token"><a href="#" class="nav-link">Buy Token</a></li>
                    </ul>
                </div>
            </div>
        </nav>
  
  </header>