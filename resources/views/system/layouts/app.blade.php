<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
 @include('system.front.partials.head')
</head>

<body>

  @include('system.front.partials.header')
  @yield('content')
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




