@extends('layouts.app')
@section('content')

<!-- ======= Hero Section ======= -->
<section id="hero" class="d-flex align-items-center seperator-wrapper">	
    <div class="container position-relative text-center text-lg-left" data-aos="zoom-in" data-aos-delay="100">
      <div class="row">
        <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center">     
          <h1 class="text-white">Vistacoin, What’s that ?</h1>
          <div class="hero_span">
            <p class="text-white">
                "Vistacoin” is a form of digital currency that can be transacted via the internet in a decentralized way.
            </p>
          </div>
          <div class="btns">
            <a href="https://etherscan.io/token/0xd0c12791b6b945f5854f7a647c404b770c8b4178" class="button animated draw fadeInUp ">Buy Token</a>
            <a href="#contactus" class="button animated draws fadeInUp scrollto">WhitePaper</a>
          </div>
        </div>
      </div>
    </div>
  </section><!-- End Hero -->


<!-- ======= AboutUs Section ======= -->
        <section id="about" class="d-flex align-items-center bg-white seperator-wrapper"> 
         <div class="container" data-aos="fade-up" data-aos-delay="400">
            
            <div class="row">
                <div class="col-lg-6 order-1 order-lg-2" data-aos="zoom-in" data-aos-delay="100">
                    <div class="about-img ">
                        <img src="{{asset('assets/img/abouit-us.png')}}" alt="about-us" class="about_img">
                    </div>
                </div>
                <div class="col-lg-6 pt-4 pt-lg-0 order-2 order-lg-1 content">
                <div class="section-title" data-aos="zoom-out">
              <h2 class="text_primary">AboutUs</h2>
              <p class="text_heading"> How it works ?</p>
            </div>
                    <p class="text-justify about_para">
                        Vistacoin can be considered revolutionary since it is an alternative decentralized system.
                        It has gained significant attention since its introduction in 2020. 
                        Being operated on “ERC20 and SHA256” blockchain systems making
                        it safe and open-source in the capital market to the whole world.
                    </p>
                </div>
            </div>
          </div>	
        </section><!-- End Aboutus -->



<!-- ======= Services Section ======= -->
<!-- <section id="services" class="services">
      <div class="container">
        <div class="section-title" data-aos="zoom-out">
          <h2 class="text_primary">Services</h2>
          <p class="text_heading">What we do offer</p>
        </div>
        <div class="row">
          <div class="col-lg-4 col-md-6">
            <div class="icon-box draw buttonss" data-aos="zoom-in-left">
              <div class="icon"><i class="las la-basketball-ball" style="color:#d9581b;"></i></div>
              <h4 class="title"><a href="" class="text_primary">Crypto Academy</a></h4>
                <p class="description"> 
                    Our professionals guide users and assist them for a better tomorrow.
                    Equipped with updated knowledge to enhance your skills.
                </p>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 mt-5 mt-md-0">
            <div class="icon-box draw buttonss" data-aos="zoom-in-left" data-aos-delay="100">
              <div class="icon"><i class="las la-book" style="color: #102651 ;"></i></div>
              <h4 class="title"><a href="" class="text_heading">Web Development</a></h4>
              <p class="description">
                  We offer marketing services tailored according to your needs. 
                  Our specialized team will sort out all the solutions to your marketing problem. 
                  Maintaining the websites and performing the technical aspects.
              </p>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 mt-5 mt-lg-0 ">
            <div class="icon-box draw buttonss" data-aos="zoom-in-left" data-aos-delay="200">
              <div class="icon"><i class="las la-file-alt" style="color:#d9581b;"></i></div>
              <h4 class="title"><a href="" class="text_primary">Blockchain Development</a></h4>
                <p class="description">
                    We incorporate all necessary pillars of blockchain for cryptocurrency and mining. 
                    Our informative structure covers the deep knowledge about cryptocurrency, to help our users gaining
                    the financial freedom from every part of the world.
                </p>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 mt-5">
            <div class="icon-box draw buttonss" data-aos="zoom-in-left" data-aos-delay="300">
              <div class="icon"><i class="las la-tachometer-alt" style="color:#102651 ;"></i></div>
              <h4 class="title"><a href="" class="text_heading">Cryptocurrency Development:</a></h4>
                  <p class="description">
                      We’re moving forward, considering cryptocurrency as the most reliable medium of exchange.
                      Providing quality operational tools and core functions which makes the software reliable and up to your expectations.
                  </p>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 mt-5">
            <div class="icon-box draw buttonss" data-aos="zoom-in-left" data-aos-delay="400">
              <div class="icon"><i class="las la-globe-americas" style="color:#d9581b;"></i></div>
              <h4 class="title"><a href="" class="text_primary">Ethereum Based</a></h4>
              <p class="description">At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium voluptatum deleniti atque</p>
            </div>
          </div>
          <div class="col-lg-4 col-md-6 mt-5">
            <div class="icon-box draw buttonss" data-aos="zoom-in-left" data-aos-delay="500">
              <div class="icon"><i class="las la-clock" style="color: #102651 ;"></i></div>
              <h4 class="title"><a href="" class="text_heading">Symbolizes PEACE</a></h4>
              <p class="description">Et harum quidem rerum facilis est et expedita distinctio. Nam libero tempore, cum soluta nobis est eligendi</p>
            </div>
          </div>

        </div>
      </div>
  </section>End Services Section -->

  <section id="services" class="services">
      <div class="container">
        <div class="section-title" data-aos="zoom-out">
          <h2 class="text_primary">Services</h2>
          <p class="text_heading">What we do offer</p>
        </div>
        <div class="row">
          <div class="col-lg-6 col-md-6 mt-5">
            <div class="icon-box draw buttonss" data-aos="zoom-in-left">
                <div class="icon">
                  <img src="{{asset('assets/img/icons/cryptoacademy.png')}}">
                  <!-- <i class="las la-basketball-ball" style="color:#d9581b;"></i> -->
                </div>
              <h4 class="title"><a href="" class="text_primary">Crypto Academy</a></h4>
                <p class="description"> 
                    Our professionals guide users and assist them for a better tomorrow.
                    Equipped with updated knowledge to enhance your skills.
                </p>
            </div>
          </div>
          <div class="col-lg-6 col-md-6 mt-5">
            <div class="icon-box draw buttonss" data-aos="zoom-in-left" data-aos-delay="100">
              <div class="icon">
                <img src="{{asset('assets/img/icons/webdevelopment.png')}}">
                <!-- <i class="las la-book" style="color: #102651 ;"></i> -->
              </div>
              <h4 class="title"><a href="" class="text_heading">Web Development</a></h4>
              <p class="description">
                  We offer marketing services tailored according to your needs. 
                  Our specialized team will sort out all the solutions to your marketing problem. 
                  Maintaining the websites and performing the technical aspects.
              </p>
            </div>
          </div>

          <div class="col-lg-6 col-md-6 mt-5 ">
            <div class="icon-box draw buttonss" data-aos="zoom-in-left" data-aos-delay="200">
                <div class="icon">
                   <img src="{{asset('assets/img/icons/blockchain.png')}}">
                   <!-- <i class="las la-file-alt" style="color:#d9581b;"></i> -->
                </div>
              <h4 class="title"><a href="" class="text_primary">Blockchain Development</a></h4>
                <p class="description">
                    We incorporate all necessary pillars of blockchain for cryptocurrency and mining. 
                    Our informative structure covers the deep knowledge about cryptocurrency, to help our users gaining
                    the financial freedom from every part of the world.
                </p>
            </div>
          </div>
          <div class="col-lg-6 col-md-6 mt-5">
            <div class="icon-box draw buttonss" data-aos="zoom-in-left" data-aos-delay="300">
              <div class="icon">
                  <img src="{{asset('assets/img/icons/cryptocurrencydeve.png')}}">
                <!-- <i class="las la-tachometer-alt" style="color:#102651 ;"></i> -->
              </div>
              <h4 class="title"><a href="" class="text_heading">Cryptocurrency Development:</a></h4>
                  <p class="description">
                      We’re moving forward, considering cryptocurrency as the most reliable medium of exchange.
                      Providing quality operational tools and core functions which makes the software reliable and up to your expectations.
                  </p>
            </div>
          </div>
        </div>
      </div>
  </section>
<!-- ======= Team Section ======= -->
<section class="team section" id="team">
    <div class="container">
        <div class="section-title" data-aos="zoom-out">
          <h2 class="text-white" >Team</h2>
          <p class="text_heading">Our Hardworking Team</p>
        </div>
        <div class="row">
            <div class="col-md-1 col-sm-6 col-xs-12"></div>
            <div class="col-md-2 col-sm-6 col-xs-12">
                <div class="team-item">
                    <figure>
                        <img src="{{ asset('assets/img/team/Robert_DiNoto.jpg') }}" alt="Mr.Robert DiNoto">
                        <figcaption>
                            <div class="info">
                                <h3 class="text_heading">Mr.Robert DiNoto</h3>
                                <p class="text-white">EXECUTIVE DIRECTOR, OF VISTA NETWORKS ADVISORY BOARD</p>
                            </div>
                            <div class="social">
                                <a href="#" target="_blank" class="twitter" data-abc="true"><i class="fa fa-twitter"></i></a>
                                <a href="#" target="_blank" class="facebook" data-abc="true"><i class="fa fa-facebook"></i></a>
                                <a href="#" target="_blank" class="google-plus" data-abc="true"><i class="fa fa-linkedin"></i></a>
                                <a href="#" target="_blank" class="instagram-plus" data-abc="true"><i class="fab fa-instagram"></i></a>
                            </div>
                        </figcaption>
                    </figure>   
                </div>
            </div>
            <div class="col-md-2 col-sm-6 col-xs-12">
                <div class="team-item">
                    <figure>
                        <img src="{{ asset('assets/img/team/Gene_Domdom.jpg') }}" alt="Mr.Gene Domdom">
                        <figcaption>
                            <div class="info">
                              <h3 class="text_heading">Mr.Gene Domdom</h3>
                              <p class="text-white">DEPUTY VICE CHAIR, VISTA NETWORKS ADVISORY BOARD</p>
                            </div>
                            <div class="social">
                                <a href="#" target="_blank" class="twitter" data-abc="true"><i class="fa fa-twitter"></i></a>
                                <a href="#" target="_blank" class="facebook" data-abc="true"><i class="fa fa-facebook"></i></a>
                                <a href="#" target="_blank" class="google-plus" data-abc="true"><i class="fa fa-linkedin"></i></a>
                                <a href="#" target="_blank" class="instagram-plus" data-abc="true"><i class="fab fa-instagram"></i></a>
                            </div>
                        </figcaption>
                    </figure>
                </div>
            </div>
            <div class="col-md-2 col-sm-6 col-xs-12">
                <div class="team-item">
                    <figure>
                        <img src="{{ asset('assets/img/team/KEN_WAGGONER.jpg') }}" alt="Mr.KEN WAGGONER">
                        <figcaption>
                            <div class="info">
                                <h3 class="text_heading">Mr.KEN WAGGONER</h3>
                                <p class="text-white">CHAIRMAN, VISTA NETWORKS ADVISORY BOARD & EXECUTIVE COUNCIL</p>
                            </div>
                            <div class="social">
                                <a href="#" target="_blank" class="twitter" data-abc="true"><i class="fa fa-twitter"></i></a>
                                <a href="#" target="_blank" class="facebook" data-abc="true"><i class="fa fa-facebook"></i></a>
                                <a href="#" target="_blank" class="google-plus" data-abc="true"><i class="fa fa-linkedin"></i></a>
                                <a href="#" target="_blank" class="instagram-plus" data-abc="true"><i class="fab fa-instagram"></i></a>
                            </div>
                        </figcaption>
                    </figure>
                </div>
            </div>
            <div class="col-md-2 col-sm-6 col-xs-12">
                <div class="team-item">
                    <figure>
                        <img src="{{ asset('assets/img/team/Armen_A.Temurian.jpg') }}" alt="Armen A. Temurian">
                        <figcaption>
                            <div class="info">
                                <h3 class="text_heading">Armen A. Temurian</h3>
                                <p class="text-white">CEO & Co-Founder</p>
                            </div>
                            <div class="social">
                                <a href="#" target="_blank" class="twitter" data-abc="true"><i class="fa fa-twitter"></i></a>
                                <a href="#" target="_blank" class="facebook" data-abc="true"><i class="fa fa-facebook"></i></a>
                                <a href="#" target="_blank" class="google-plus" data-abc="true"><i class="fa fa-linkedin"></i></a>
                                <a href="#" target="_blank" class="instagram-plus" data-abc="true"><i class="fab fa-instagram"></i></a>
                            </div>
                        </figcaption>
                    </figure>   
                </div>
            </div>
            <div class="col-md-2 col-sm-6 col-xs-12">
                <div class="team-item">
                    <figure>
                        <img src="{{ asset('assets/img/team/Luis_H.Amaya.jpg') }}" alt="Luis H. Amaya">
                        <figcaption>
                            <div class="info">
                                <h3 class="text_heading">Luis H. Amaya</h3>
                                <p class="text-white">Co-Founder</p>
                            </div>
                            <div class="social">
                                <a href="#" target="_blank" class="twitter" data-abc="true"><i class="fa fa-twitter"></i></a>
                                <a href="#" target="_blank" class="facebook" data-abc="true"><i class="fa fa-facebook"></i></a>
                                <a href="#" target="_blank" class="google-plus" data-abc="true"><i class="fa fa-linkedin"></i></a>
                                <a href="#" target="_blank" class="instagram-plus" data-abc="true"><i class="fab fa-instagram"></i></a>
                            </div>
                        </figcaption>
                    </figure>   
                </div>
            </div>
            <!-- <div class="col-md-4 col-sm-6 col-xs-12">
                <div class="team-item">
                    <figure>
                        <img src="{{ asset('assets/img/team/team-4.jpg') }}" alt="">
                        <figcaption>
                            <div class="info">
                                <h3 class="text_heading">Michael Slater</h3>
                                <p class="text-white">Marketing Manager</p>
                            </div>
                            <div class="social">
                                <a href="#" target="_blank" class="twitter" data-abc="true"><i class="fa fa-twitter"></i></a>
                                <a href="#" target="_blank" class="facebook" data-abc="true"><i class="fa fa-facebook"></i></a>
                                <a href="#" target="_blank" class="google-plus" data-abc="true"><i class="fa fa-linkedin"></i></a>
                                <a href="#" target="_blank" class="instagram-plus" data-abc="true"><i class="fab fa-instagram"></i></a>
                            </div>
                        </figcaption>
                    </figure>   
                </div>
            </div> -->
        </div>
    </div>
</section><!-- End Team Section -->


<!-- ======= Testimonials Section ======= -->
    <section id="testimonials" class="testimonials">
      <div class="container">
        <div class="section-title" data-aos="zoom-out">
          <h2 class="text_primary" >Testimonials</h2>
          <p class="text_heading" >What they are saying about us</p>
        </div>
        <div class="owl-carousel testimonials-carousel" data-aos="fade-up">
          <div class="testimonial-item">
            <p class="testimonial-para">
              <i class="bx bxs-quote-alt-left quote-icon-left"></i>
                  Why I like Vista, is because of the quality and faith of the Founder and Co-Founder.
                  If we have a big dream, we have to have God as our partner, then we will get extra powerful help.
                  I appreciate Vista very much inspite their busy schedules, they are always so nice and helpful. 
                  I pray that God will bless Vista. Success is not the result of chance or of destiny; 
                  it is the outworking of God's own providence, the reward of faith and discretion, of virtue and persevering effort.
              <i class="bx bxs-quote-alt-right quote-icon-right"></i>
            </p>
            <img src="assets/img/testimonials/testimonials-2.jpg" class="testimonial-img" alt="">
            <h3>Sara Wilsson</h3>
            <h4>California</h4>
          </div>

          <div class="testimonial-item">
            <p class="testimonial-para">
              <i class="bx bxs-quote-alt-left quote-icon-left"></i>
                  After initially being introduced to Vista as a technology company to become a part of,
                  I have now grown to learn and appreciate the vision of ALL that is Vista.
                  I had the privilege to meet the amazing Core Group of Vista. 
                  Everyone has so much to offer with pure trust and compassion for others.  
                  I have witnessed first hand their generosity in a members time of need. 
                  I truly cannot wait to see where this company goes.
                  I am not only excited about my financial future but what Vista is going to do for the world.
              <i class="bx bxs-quote-alt-right quote-icon-right"></i>
            </p>
            <img src="assets/img/testimonials/testimonials-3.jpg" class="testimonial-img" alt="">
            <h3>Jena Karlis</h3>
            <h4>New York</h4>
          </div>

          <div class="testimonial-item">
            <p class="testimonial-para">
              <i class="bx bxs-quote-alt-left quote-icon-left"></i>
                  This company has shown me the true meaning of trust and transparency. 
                  One of the biggest reason I love and believe in this company so much is the leaders in the company.
                  As a partner, shareholder and a core leader in the company we have had exclusive access to the founders
                  of the company. Our founder has keep us updated with communication on every thing that is going on with 
                  Vista. The vision of the company lets me know that I will not have to work for the rest of my life. 
              <i class="bx bxs-quote-alt-right quote-icon-right"></i>
            </p>
            <img src="assets/img/testimonials/testimonials-4.jpg" class="testimonial-img" alt="">
            <h3>Matt Brandon</h3>
            <h4>Texas</h4>
          </div>

          <!-- <div class="testimonial-item">
            <p>
              <i class="bx bxs-quote-alt-left quote-icon-left"></i>
              Quis quorum aliqua sint quem legam fore sunt eram irure aliqua veniam tempor noster veniam enim culpa labore duis sunt culpa nulla illum cillum fugiat legam esse veniam culpa fore nisi cillum quid.
              <i class="bx bxs-quote-alt-right quote-icon-right"></i>
            </p>
            <img src="assets/img/testimonials/testimonials-5.jpg" class="testimonial-img" alt="">
            <h3>John Larson</h3>
            <h4>Entrepreneur</h4>
          </div> -->

        </div>

      </div>
    </section>
    <!-- End Testimonials Section -->



<!-- ======= Timeline Section ======= -->
    <section id="roadmap" class="bg_dark">
      <div class="container">
      <div class="section-titles" data-aos="zoom-out">
          <p class="text_heading" style="text-align:center;">Timeline</p>
        </div>
        
        <ul class="timeline">
          <li>
            <div class="tldate">Apr 2014</div>
          </li>
          <li>
            <div class="tl-circ"></div>
            <div class="timeline-panel">
              <div class="tl-heading">
                <h4>Surprising Headline Right Here</h4>
                <p><small class="text-muted"><i class="glyphicon glyphicon-time"></i> 3 hours ago</small></p>
              </div>
              <div class="tl-body">
                <p style="color:black !important;">
                Lorem Ipsum and such. Ipsum and such. Ipsum and such. Ipsum and such. Ipsum and such. Ipsum and such. Ipsum and such. 
                Ipsum and such. Ipsum and such. Ipsum and such. Ipsum and such.Ipsum and such. Ipsum and such.</p>
              </div>
            </div>
          </li>
          
          <li class="timeline-inverted">
            <div class="tl-circ"></div>
            <div class="timeline-panel" style="background-color: #fc9842; background-image: linear-gradient(315deg, #fc9842 0%, #fe5f75 74%);">
              <div class="tl-heading">
                <h4 style="color:#102651 !important;">Breaking into Spring!</h4>
                <p><small class="text-muted"><i class="glyphicon glyphicon-time"></i> 4/07/2014</small></p>
              </div>
              <div class="tl-body">
                <p>
                  Hope the weather gets a bit nicer..
                  Lorem Ipsum and such. Ipsum and such. Ipsum and such. Ipsum and such. Ipsum and such. Ipsum and such. Ipsum and such. 
                   Ipsum and such. Ipsum and such. Ipsum and such. Ipsum and such.Ipsum and such. Ipsum and such..</p>
              </div>
            </div>
          </li>
          
          <li><div class="tldate">Mar 2014</div></li>
          
          <li>
            <div class="tl-circ"></div>
            <div class="timeline-panel" >
              <div class="tl-heading">
                <h4>New Apple Device Release Date</h4>
                <p><small class="text-muted"><i class="glyphicon glyphicon-time"></i> 3/22/2014</small></p>
              </div>
              <div class="tl-body">
                <p style="color:black !important;">
                  Lorem Ipsum and such. Ipsum and such. Ipsum and such. Ipsum and such.
                  Ipsum and such. Ipsum and such. Ipsum and such. 
                  Ipsum and such. Ipsum and such. Ipsum and such. Ipsum and such.Ipsum and such. Ipsum and such.</p>
              </div>
            </div>
          </li>
          
          <li><div class="tldate">Feb 2014</div></li>
          
          <li class="timeline-inverted">
            <div class="tl-circ"></div>
            <div class="timeline-panel" style="background-color: #fc9842; background-image: linear-gradient(315deg, #fc9842 0%, #fe5f75 74%);">
              <div class="tl-heading">
                <h4 style="color:#102651 !important;">The Winter Months</h4>
                <p><small class="text-muted"><i class="glyphicon glyphicon-time"></i> 02/23/2014</small></p>
              </div>
              <div class="tl-body">
                <p>
                  Gee time really flies when you're having fun.psum and such. Ipsum and such. Ipsum and such. 
                  Ipsum and such. Ipsum and such. Ipsum and such. Ipsum and such.Ipsum and such. Ipsum and such
                  psum and such. Ipsum and such. Ipsum and such. 
                  Ipsum and such. Ipsum and such. Ipsum and such. Ipsum and such.Ipsum and such. Ipsum and such
                </p>
              </div>
            </div>
          </li>
          <li>
        </ul>
      </div>
    </section><!-- End timeline Section -->
        
<!-- ======= Contact Section ======= -->
<section id="contact" class="contact bg_dark">
      <div class="container">
        <div class="section-titles" data-aos="zoom-out">
          <h2 class="text_white" >Contact</h2>
          <p class="text_heading">Contact Us</p>
        </div>
         <div class="row mt-5">  
            <div class="col-lg-4" data-aos="fade-right">
              <div class="info">
                <div class="address">
                  <i class="fas fa-map-marker-alt text_heading"></i>
                  <h4>Location:</h4>
                  <p>A108 Adam Street, New York, NY 535022</p>
                </div>

                <div class="email">
                  <i class="fas fa-envelope text_heading"></i>
                  <h4>Email:</h4>
                  <p>contact@vistacoin.io</p>
                </div>

                <div class="phone">
                  <i class="fas fa-phone-alt text_heading"></i>
                  <h4>Call:</h4>
                  <p>+1 5589 55488 55s</p>
                </div>
              </div>
            </div>
            <div class="col-lg-8 mt-5 mt-lg-0" data-aos="fade-left">
              <form action="{{route('contact.store')}}" method="post" role="form" class="php-email-form">
              @csrf
                <div class="form-row">
                  <div class="col-md-6 form-group">
                    <input type="text" name="name" class="form-control" id="name" placeholder="Your Name" data-rule="minlen:4" data-msg="Please enter at least 4 chars" />
                    <div class="validate"></div>
                  </div>
                  <div class="col-md-6 form-group">
                    <input type="email" class="form-control" name="email" id="email" placeholder="Your Email" data-rule="email" data-msg="Please enter a valid email" />
                    <div class="validate"></div>
                  </div>
                </div>
                <div class="form-group">
                  <input type="text" class="form-control" name="subject" id="subject" placeholder="Subject" data-rule="minlen:4" data-msg="Please enter at least 8 chars of subject" />
                  <div class="validate"></div>
                </div>
                <div class="form-group">
                  <textarea class="form-control" name="message" rows="5" data-rule="required" data-msg="Please write something for us" placeholder="Message"></textarea>
                  <div class="validate"></div>
                </div>
                <div class="mb-3">
                    <div class="loading">Loading</div>
                    <div class="error-message"></div>
                    <div class="sent-message">Your message has been sent. Thank you!</div>
                </div>
                <div class="text-center"><button type="submit" class="btn">Send Message</button></div>
              </form>
            </div>
          </div>
      </div>
    </section><!-- End Contact Section -->

@endsection