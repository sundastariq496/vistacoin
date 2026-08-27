<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
 @include('system.front.partials.head')
</head>
<body>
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
                        <li class="active nav-item"><a href="{{ url('/') }}" class="nav-link ">Home</a></li>
                        <li class="nav-item"><a href="{{ url('/') }}" class="particlesSolution nav-link">About</a></li>
                        <li class="nav-item"><a href="{{ url('/') }}" class="nav-link">Services</a></li>
                        <li class="nav-item"><a href="{{ url('/') }}" class="nav-link">Team</a></li>
                        <li class="nav-item"><a href="{{ url('/') }}" class="nav-link">Roadmap</a></li>
                        <li class="nav-item"><a href="{{ url('/') }}" class="nav-link">Contact</a></li>
                        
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
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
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
                                </div>
                            </li>
                        @endguest
                        <li class="buy_token"><a href="#" class="nav-link">Buy Token</a></li>
                    </ul>
                </div>
            </div>
        </nav>
  
  </header>
<section id="login" class="signup">
    <div class="container h-100 signup">
		<div class="d-flex justify-content-left h-100">
			<div class="signup_card">
				<div class="d-flex justify-content-center form_container">
                    <form method="POST"  class="signup_form"  action="{{ route('login') }}"> 	
					@csrf
						<div class="input-group mb-3">
							<div class="input-group-append">
								<span class="input-group-text input_form"><i class="fa fa-user"></i></span>
							</div>
							<input type="email" name="email" class="form-control input_user @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="Email" required autocomplete="email" autofocus>
                               @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                        </div>
						<div class="input-group mb-3">
							<div class="input-group-append">
								<span class="input-group-text input_form"><i class="fa fa-key"></i></span>
							</div>
							<input type="password" name="password" class="form-control input_pass @error('password') is-invalid @enderror"  value="{{ old('password') }}" placeholder="password"  required autocomplete="current-password">
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                        </div>
						<div class="form-group">
							<div class="custom-control custom-checkbox">
								<input type="checkbox" class="custom-control-input" id="customControlInline" name="remember" {{ old('remember') ? 'checked' : '' }}>
								<label class="custom-control-label text-white" for="customControlInline">Remember me</label>
							</div>
						</div>
						<div class="d-flex justify-content-center mt-3 signup_container">
				 	         <button type="submit" name="button" class="btn login_btn btn-block" style="z-index: 999999;">{{ __('Login') }}</button>
				        </div>
                    </form>    
                </div>	
                
                
				<div class="mt-4 form_register">
					<div class="d-flex justify-content-center links text-white">
						Don't have an account? <a href="{{ route('register') }}" class="ml-2 login_link text_heading">SignUp</a>
					</div>
					<div class="d-flex justify-content-center links">
                        @if (Route::has('password.request'))
                           <a href="{{ route('password.request') }}" class="login_link text_heading">{{ __('Forgot Your Password?') }}</a>
                        @endif
					</div>
				</div>
			</div>
        </div>
	</div>
</section>
<!-- <section id="login">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">{{ __('Login') }}</div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <div class="form-group row">
                                <label for="email" class="col-md-4 col-form-label text-md-right">{{ __('E-Mail Address') }}</label>

                                <div class="col-md-6">
                                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="password" class="col-md-4 col-form-label text-md-right">{{ __('Password') }}</label>

                                <div class="col-md-6">
                                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="col-md-6 offset-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>

                                        <label class="form-check-label" for="remember">
                                            {{ __('Remember Me') }}
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row mb-0">
                                <div class="col-md-8 offset-md-4">
                                    <button type="submit" class="btn btn-primary">
                                        {{ __('Login') }}
                                    </button>

                                    @if (Route::has('password.request'))
                                        <a class="btn btn-link" href="{{ route('password.request') }}">
                                            {{ __('Forgot Your Password?') }}
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> -->

<!-- <div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Login') }}</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="form-group row">
                            <label for="email" class="col-md-4 col-form-label text-md-right">{{ __('E-Mail Address') }}</label>

                            <div class="col-md-6">
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="password" class="col-md-4 col-form-label text-md-right">{{ __('Password') }}</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-md-6 offset-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>

                                    <label class="form-check-label" for="remember">
                                        {{ __('Remember Me') }}
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-8 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Login') }}
                                </button>

                                @if (Route::has('password.request'))
                                    <a class="btn btn-link" href="{{ route('password.request') }}">
                                        {{ __('Forgot Your Password?') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div> -->

  @include('system.front.partials.footer')
    <!-- Vendor JS Files -->
  <script src="{{asset('assets/vendor/jquery/jquery.min.js')}}"></script>
  <script src="{{asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
  <script src="{{asset('assets/vendor/jquery.easing/jquery.easing.min.js')}}"></script>
  <script src="{{asset('assets/vendor/php-email-form/validate.js')}}"></script>
  <script src="{{asset('assets/vendor/owl.carousel/owl.carousel.min.js')}}"></script>
  <script src="{{asset('assets/vendor/isotope-layout/isotope.pkgd.min.js')}}"></script>
  <script src="{{asset('assets/vendor/venobox/venobox.min.js')}}"></script>
  <script src="{{asset('assets/vendor/aos/aos.js')}}"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.js" integrity="sha512-Rd5Gf5A6chsunOJte+gKWyECMqkG8MgBYD1u80LOOJBfl6ka9CtatRrD4P0P5Q5V/z/ecvOCSYC8tLoWNrCpPg==" crossorigin="anonymous"></script>

  <!-- Template Main JS File -->
  <script src="{{asset('assets/js/main.js')}}"></script>
  <script src="js/wow.min.js"></script>
  <script>
    new WOW().init();
  </script>
  <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
  <script>
      $('.subscriber_button').click(function (){
              email = $('#subscriber_email').val()
              if(email){
                  axios.post('/subscribers', {
                      email: email
                  })
                      .then(function (response) {
                          if (response.status == 201 ){
                              swal({
                                  title: "Good job!",
                                  text: "You have subscribed successfully!",
                                  icon: "success",
                                  button: "cancel",
                              });
                              $('#subscriber_email').val(" ");

                          }
                      })
                      .catch(function (error) {
                          console.log(error)
                          if (error.response.status == 400){
                              swal({
                                  title: "Oops!",
                                  text: "Email Already Exist!",
                                  icon: "error",
                                  button: "cancel",
                              });
                              $('#subscriber_email').val(" ");
                          }else if(error.response.status == 401){
                              swal({
                                  title: "Oops!",
                                  text: "Email Formate is Invalid!",
                                  icon: "error",
                                  button: "cancel",
                              });
                              $('#subscriber_email').val(" ");
                          }
                      });
              }else{
                  $('.errortext').removeClass('d-none')
                  setTimeout(function(){
                      $('.errortext').addClass('d-none')
                  }, 3000);
              }
      })
  </script>
</body>
</html>
  