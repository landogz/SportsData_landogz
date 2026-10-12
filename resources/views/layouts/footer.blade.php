<!--footer begin -->
<style>
    @import url(https://use.fontawesome.com/releases/v6.5.1/css/all.css);
    @media only screen and (max-width: 600px) {
  .landogz{
    position: relative !important;
  }
  #image_landogz{
    width: 30% !important;
  }
}
.spoutible-icon {
    background-image: url('img/logos/spoutible.png');
    background-size: cover; /* Adjust as needed */
    width: 24px; /* Adjust as needed */
    height: 24px; /* Adjust as needed */
    display: inline-block;
}

.footer .about-widget a.logo {
    margin-bottom: 0px !important;
}
.footer {
        padding: 40px 0 40px !important;
    }
@media only screen and (min-width: 320px) and (max-width: 479px) {
    .logo_lan{        
        display: flex;
        /* flex-direction: column; */
        justify-content: center;
        align-items: center;
    }
    .logo_lan img,.logo img {
        width: auto !important;
        height: auto  !important;
    }

    .footer .useful-links {
        margin-bottom: 20px !important;
    }

    .all-sports{
        padding-left: 0px;
    }
}

.footer .payment-method .all-method .single-method img{
        height: 45px;
    }
    .footer .payment-method .all-method .single-method {
    margin: 0 10px;
}

.all-method-foot {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        
    gap: 7px;
    margin-top: 10px !important;
    margin: 62px;
    }
    .single-method-foot img {
        width: 100%; /* Ensures images are responsive */
        height: auto;
        display: block;
    }
    .all-sports{
        padding-left: 80px;
    }

</style>
<div class="footer" id="contact">
    <div class="container" style="max-width: 1600px !important;">
        <div class="row justify-content-between">
            <div class="col-xl-3 col-lg-5 col-md-12">
                <div class="about-widget">
                    <div class="modal-content" style="    background-color: #2A2A2A;border: unset;">
                        <div class="modal-header"  style="    flex-direction: column;    align-items: center;margin: 5px;   border-bottom: unset;">
                            <img src="{{ asset('img/SportsData_NFL.png') }}" alt="Profile Image" style="width: 200px;height:200px">
                            <h5 class="ms-3" style="text-align: center;color:white">Discover more from SportsData.com</h5>
                        </div>
                         <!-- Form to handle input and buttons -->
                         <form id="modalForm" action="" method="GET">
                            {{-- Same reason as the header links: come back here after signing in. --}}
                            <input type="hidden" name="redirect" value="{{ request()->fullUrl() }}">
                            <div class="modal-body" style="padding: 0px;">
                                <input id="emailInput" type="email" name="email" class="form-control mb-3" placeholder="Type your email..." required>
                            </div>
                            <div class="modal-footer" style="    justify-content:center !important; border-top: unset;">
                                {{-- <button type="button" class="btn btn-secondary btn-close-custom-close" >Continue reading</button> --}}
                                <button id="registerBtn" class="btn btn-warning" type="submit" formaction="{{ url('register') }}" style="background: #ff6000 !important; color: #fff;">Register</button>
                                <button id="signInBtn" class="btn btn-primary" type="submit" formaction="{{ url('login') }}">Sign in</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="about-widget">
                    <div class="social">
                        <ul>
                            <li>
                                <a href="https://www.facebook.com/Sportsdata4D" target="_blank" class="social-icon">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="https://twitter.com/sporstsdataq" target="_blank" class="social-icon">
                                <i class="fa-brands fa-x-twitter" style="color:white"></i>
                                </a>
                                <!-- <a href="#" class="social-icon">
                                    <i class="fab fa-pinterest-p"></i>
                                </a> -->
                                <a href="https://www.instagram.com/sportsdata_analyzer/?hl=en" target="_blank" class="social-icon">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                <a href="https://www.linkedin.com/in/marc-lawrence-jr-9248557/" target="_blank" class="social-icon">
                                    <i class="fab fa-linkedin"></i>
                                </a>
                                <a href="https://www.threads.net/" class="social-icon">
                                    <i class="fa-brands fa-threads"  style="color:white"></i>
                                </a>
                                <a href="https://spoutible.com/SportsData" target="_blank" class="social-icon">
                                    <i class="spoutible-icon" style="color: white;"></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="support">
                        <ul>
                            <li>
                                <span class="icon">
                                    <img src="{{ asset('img/svg/email.svg') }}" alt="">
                                </span>
                                <span class="text">
                                    <span class="title">Mail Us</span>
                                    <a href="mailto:mjr@sportsdata.com"><span class="descr">mjr@sportsdata.com</span></a>
                                </span>
                            </li>
                            <li>
                                <span class="icon">
                                    <img src="{{ asset('img/svg/phone-call.svg') }}" alt="">
                                </span>
                                <span class="text">
                                    <span class="title">Get In Touch</span>
                                  <a href="tel:8006434700">  <span class="descr">800.643.4700</span></a>
                                </span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-xl-2 col-lg-2 col-md-3">
                <div class="useful-links">
                    <h3>Useful links</h3>
                    <ul>
                        <!-- <li>
                            <a href="{{url('odds')}}">ODDS</a>
                        </li>
                        <li>
                            <a href="#">EXPERTS</a>
                        </li>
                        <li>
                            <a href="{{url('results')}}">LATEST RESULTS</a>
                        </li>
                        <li>
                            <a href="#">FINALS</a>
                        </li>
                        <li>
                            <a href="#">STANDINGS</a>
                        </li> -->
                        <li>
                                    <a  href="{{url('cfbplayoffs2026')}}">CFB PLAYOFFS</a>
                                </li>
                                <li>
                                    <a href="{{url('nfltouchdown2026')}}">NFL TOUCHDOWN</a>
                                </li>
                                <li>
                                    <a id="magic_modal_1" href="javascript:void();">MAGIC MARQUEE</a>
                                </li>
                                <li>
                                    <a href="{{url('alltime')}}" >ALL TIME</a>
                                </li>
                                <li>
                                    <a href="https://www.youtube.com/channel/UC6wiQu6MQA76-fO8I_90ufg">OURLADS</a>
                                </li>
                                <li>
                                    <a href="{{url('blog')}}">Blog</a>
                                </li>
                                <li>
                                    <a href="#">About Us</a>
                                </li>
                                <li>
                                    <a href="#">Contact us</a>
                                </li>
                    </ul>
                </div>
                {{-- <a class="logo_lan" href="https://www.ipsports.net/ecps/ecapper_store/product_info.php?PRODUCT_ID=4100417&SITE_ID=0" target="_blank">
                    <img src="{{ asset('img/playbook.png') }}" alt="" style="margin-top: 0px;margin-bottom:20px;border: 13px solid white;">
                </a> --}}
                <!-- <div class="useful-links" style="background:#383838;color: white;text-align: center;padding: 20px 20px;margin-top:10px;">
                    <img id="image_landogz" src="{{ asset('img/landogz.png') }}" alt="Landogz Web Solutions" style="width: 70%;">
                    <p>HTML Designs by <br> 'ROLAN'</p>
                </div>
                <div class="support" style="margin-top:20px;margin-bottom:20px">
                        <ul>
                            <li>
                                <span class="icon">
                                    <img src="{{ asset('img/svg/email.svg') }}" alt="" style="width: 30px;margin-right: 15px;">
                                </span>
                                <span class="text">
                                    <span class="title" style="font-size: 16px;
                                    font-weight: 500;
                                    color: #bbb;
                                    opacity: .9;">Get In Touch</span>
                                  <a href="mailto:rolan.benavidez@gmail.com" style="color: #ddd;
                                  font-size: 14px;
                                  opacity: .3;">  <span class="descr">rolan.benavidez@gmail.com</span></a>
                                </span>
                            </li>
                        </ul>
                    </div> -->
            </div>
            <div class="col-xl-2 col-lg-2 col-md-3">
                <div class="useful-links">
                    <h3>GRAPHICS</h3>
                    <div class="useful-links" style="font-weight: 900;background:#ffffff;color: black;text-align: center;padding: 20px 20px;margin-top:10px;    display: flex;    flex-direction: column;    justify-content: center;    align-items: center;">
                    <img id="image_landogz" src="{{ asset('img/landogz.png') }}" alt="Landogz Web Solutions" style="width: 70%;">
                        <p style="margin-top: 5px">HTML Designs by <br> 'ROLAN'</p>
                    </div>
                    <div class="support" style="margin-top:20px;margin-bottom:20px">
                        <ul>
                            <li>
                                <span class="icon">
                                    <img src="{{ asset('img/svg/email.svg') }}" alt="" style="width: 30px;margin-right: 15px;">
                                </span>
                                <span class="text">
                                    <span class="title" style="font-size: 16px;
                                    font-weight: 500;
                                    color: #bbb;
                                    opacity: .9;">Get In Touch</span>
                                  
                                </span>
                            </li>
                            <a href="mailto:rolan.benavidez@gmail.com" style="color: #ddd;
                                  font-size: 14px;
                                  opacity: .3;">  <span class="descr">rolan.benavidez@gmail.com</span></a>
                        </ul>
                    </div>
                </div>
            </div>
            {{-- <div class="col-xl-2 col-lg-3 col-md-3">
                <div class="useful-links">
                    <h3>Connect With Us</h3>
                    <ul>
                        <li>
                            <a href="#">About Us</a>
                        </li>
                        <li>
                            <a href="#">Blog</a>
                        </li>
                        <li>
                            <a href="#">Blog Details</a>
                        </li>
                        <li>
                            <a href="#">Service</a>
                        </li>
                        <li>
                            <a href="#">Contact us</a>
                        </li>
                        <li>
                            <a href="#">TEAM OVERVIEW</a>
                        </li>
                        <li>
                            <a href="#">SCHEDULE</a>
                        </li>
                    </ul>
                </div>
            </div> --}}
            <div class="col-xl-2 col-lg-2 col-md-3 all-sports">
                <div class="useful-links">
                    <h3>All Sports</h3>
                    <ul>
                        <li>
                            <a href="#">FOOTBALL</a>
                        </li>
                        <li>
                            <a href="#">BASKETBALL</a>
                        </li>
                        <li>
                            <a href="#">BASEBALL</a>
                        </li>
                        <li>
                            <a href="#">ICE HOCKEY</a>
                        </li>
                        <li>
                            <a href="#">FIFA</a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-xl-3 col-lg-5 col-md-12 text-center">
                <div class="useful-links">
                <h3>PAYMENT OPTIONS</h3>
                <a class="logo" href="https://www.micamp.com/sports">
                    <img src="{{ asset('img/micamp.png') }}" alt="">
                </a>
                <br>
                <div class="all-method-foot">
                    <div class="single-method-foot">
                        <img src="{{ asset('img/brand-8.png') }}" alt="">
                    </div>
                    <div class="single-method-foot">
                        <img src="{{ asset('img/brand-7.png') }}" alt="">
                    </div>
                    <div class="single-method-foot">
                        <img src="{{ asset('img/brand-5.png') }}" alt="">
                    </div>
                    <div class="single-method-foot">
                        <img src="{{ asset('img/brand-6.png') }}" alt="">
                    </div>
                    <div class="single-method-foot">
                        <img src="{{ asset('img/american.png') }}" alt="">
                    </div>
                    <div class="single-method-foot">
                        <img src="{{ asset('img/cashapp.png') }}" alt="">
                    </div>
                    <div class="single-method-foot">
                        <img src="{{ asset('img/brand-2.png') }}" alt="">
                    </div>
                    <div class="single-method-foot">
                        <img src="{{ asset('img/zelle.png') }}" alt="">
                    </div>
                </div>

                <br>
                <h3>Powered by MiCamp.com</h3>

            </div>
            </div>
        </div>
        <div class="row" style="display: none;">
            <div class="container">
                <div class="row">
                    <div class="col-xl-12 col-lg-12">
                        <div class="payment-method">
                            <h6 class="payment-method-title">
                                Payment methods are We accept 
                            </h6>
                            <div class="all-method">
                                <div class="single-method">
                                    <img src="{{ asset('img/brand-1.png') }}" alt="">
                                </div>
                                <div class="single-method">
                                    <img src="{{ asset('img/brand-2.png') }}" alt="">
                                </div>
                                <div class="single-method">
                                    <img src="{{ asset('img/brand-3.png') }}" alt="">
                                </div>
                                <div class="single-method">
                                    <img src="{{ asset('img/brand-4.png') }}" alt="">
                                </div>
                                <div class="single-method">
                                    <img src="{{ asset('img/brand-5.png') }}" alt="">
                                </div>
                                
                                <div class="single-method">
                                    <img src="{{ asset('img/brand-6.png') }}" alt="">
                                </div>
                                 <div class="single-method">
                                    <img src="{{ asset('img/brand-7.png') }}" alt="">
                                </div>
                                 <div class="single-method">
                                    <img src="{{ asset('img/brand-8.png') }}" alt="">
                                </div>
                                <div class="single-method">
                                   <img src="{{ asset('img/brand-9.png') }}" alt="">
                               </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- footer end -->

<!-- notes begin -->
<!-- <div class="notes">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-10">
                Sportsdata Odds is a sports prediction html template, published by autworks throgh envato marketplace. You can use this template on any kind of sports prediction in the world. as like football, baseball, soccer, cricket etc. all rights reserved by autworks © 2020.
            </div>
        </div>
    </div>
</div> -->
<!-- notes end -->

<!-- copyright footer begin -->
<div class="copyright-footer">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-xl-5 col-md-6 col-lg-6 d-lg-flex d-lg-flex d-block align-items-center">
                <p class="copyright-text">
                    <a href="#">Sportsdata Odds</a> © {{ date('Y') }}. PRIVACY POLICY
                </p>
            </div>
            <div class="text-right col-md-6 col-xl-4 col-lg-6 d-xl-flex d-lg-flex d-block align-items-center">
                <p class="copyright-text">
                    Powerd By <a href="#">Sportsdata</a>
                </p>
            </div>
        </div>
    </div>
</div>
<!-- copyright footer end