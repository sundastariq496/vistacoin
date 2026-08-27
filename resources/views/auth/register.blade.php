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
  <section id="register">
    <div class="container h-100 signup">
		<div class="d-flex justify-content-left h-100">
			<div class="signup_cards">
				<!-- <div class="d-flex justify-content-center">
					<div class="brand_logo_container">
                        <div class="outer-ring center"></div>
                        <div class="inner-ring center" alt="Logo"></div> 
					</div>
				</div> -->
				<div class="d-flex justify-content-center form_container">
                    <form method="POST" action="{{ route('register') }}" class="signup_form">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="input-group mb-3">
                                    <!-- <div class="input-group-append">
                                        <span class="input-group-text"><i class="fa fa-user"></i></span>
                                    </div> -->
                                    <input id="first_name" type="text" class="form-control input_user @error('first_name') is-invalid @enderror"  placeholder="First Name" name="first_name" value="{{ old('first_name') }}" required autocomplete="first_name" autofocus>
                                        @error('first_name')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input-group mb-3">
                                    <!-- <div class="input-group-append">
                                        <span class="input-group-text"><i class="fa fa-user"></i></span>
                                    </div> -->
                                    <input id="last_name" type="text" class="form-control input_user @error('last_name') is-invalid @enderror"  placeholder="Last Name" name="last_name" value="{{ old('last_name') }}" required autocomplete="last_name" autofocus>
                                        @error('last_name')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                </div>
                            </div>
                        </div>
						<div class="input-group mb-3">
							<!-- <div class="input-group-append">
								<span class="input-group-text"><i class="fa fa-user"></i></span>
							</div> -->
                            <input id="username" type="text" class="form-control input_user @error('username') is-invalid @enderror"  placeholder="User Name" name="username" value="{{ old('username') }}" required autocomplete="username" autofocus>
                                @error('username')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                        </div>
                        <div class="input-group mb-3">
							<!-- <div class="input-group-append">
								<span class="input-group-text"><i class="fa fa-envelope"></i></span>
							</div> -->
                            <input id="email" type="email" class="form-control input_mail @error('email') is-invalid @enderror" placeholder="Email" name="email" value="{{ old('email') }}" required autocomplete="email">
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
						</div>
                        <div class="input-group mb-3">
							<!-- <div class="input-group-append">
								<span class="input-group-text"><i class="fa fa-envelope"></i></span>
							</div> -->
                            <input id="wallet_address" type="text" class="form-control input_mail @error('wallet_address') is-invalid @enderror" placeholder="Vistacoin INVEX Receiving Wallet Address" name="wallet_address" value="{{ old('wallet_address') }}" required autocomplete="wallet_address">
                                @error('wallet_address')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
						</div>
                        <div class="input-group mb-3">
							<!-- <div class="input-group-append">
								<span class="input-group-text"><i class="fa fa-envelope"></i></span>
							</div> -->
                            <input id="tax_id" type="text" class="form-control input_mail @error('tax_id') is-invalid @enderror" placeholder="Social Security Number or Personal Tax ID" name="tax_id" value="{{ old('tax_id') }}" required autocomplete="tax_id">
                                @error('tax_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
						</div>
						<div class="input-group mb-3">
							<!-- <div class="input-group-append">
								<span class="input-group-text"><i class="fa fa-key"></i></span>
							</div> -->
                            <input id="password" type="password" class="form-control input_pass @error('password') is-invalid @enderror" placeholder="password" name="password" required autocomplete="new-password">
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        
                        </div>
                        <div class="input-group mb-3">
							<!-- <div class="input-group-append">
								<span class="input-group-text"><i class="fa fa-key"></i></span>
							</div> -->
                            <input id="password-confirm" type="password" class="form-control input_pass" name="password_confirmation" placeholder="Confirm password" required autocomplete="new-password">
                        </div>
						<div class="form-group">
							<div class="custom-control custom-checkbox">
								<input type="checkbox" class="custom-control-input" id="customControlInline">
								<label class="custom-control-label text-white" for="customControlInline">Remember me</label>
							</div>
						</div>
						<div class="d-flex justify-content-center mt-3 signup_container mb-4">
                            <button type="submit" name="button" class=" btn-block btn btn-primary login_btn" >
                                {{ __('Register') }}
                            </button>
				        </div>
                        <div><p class="text-light text-center mb-3 "> Already have an account?<a href="{{route('login')}}" class="reg_link"> Login</a></p></div>
                    </form>    
                </div>
			</div>
        </div>
	</div>
</section>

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

