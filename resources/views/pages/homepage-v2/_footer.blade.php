{{-- Footer data matched to layouts/footer.blade.php (/home); Peredion chrome --}}
<div class="footer hv2-footer" id="contact">
    <div class="global-shape style-4">
        <img src="{{ asset('peredion/assets/img/shapes/shape-1.png') }}" alt="" data-aos="fade-left" data-aos-duration="500" data-aos-offset="200" data-aos-easing="ease-in" data-aos-delay="500">
    </div>
    <div class="footer-top">
        <div class="container">
            <div class="row g-4 hv2-footer-grid">
                <div class="col-xl-4 col-lg-5 col-md-12">
                    <div class="part-about hv2-footer-about">
                        @unless($heroScoreboardLogoHidden ?? false)
                            <div class="footer-logo" data-aos="fade-up" data-aos-delay="100" data-aos-duration="500" data-aos-easing="ease-in">
                                <a href="{{ url('homepage_v2') }}">
                                    <img src="{{ $heroScoreboardLogoUrl ?? asset('img/SportsData_NFL.png') }}" alt="SportsData" class="logo">
                                </a>
                            </div>
                        @endunless
                        <h5 class="hv2-footer-tagline" data-aos="fade-up" data-aos-delay="120" data-aos-duration="500" data-aos-easing="ease-in">Discover more from SportsData.com</h5>
                        <form class="hv2-footer-auth" id="hv2FooterAuthForm" action="" method="GET" data-aos="fade-up" data-aos-delay="140" data-aos-duration="500" data-aos-easing="ease-in">
                            <input id="hv2FooterEmail" type="email" name="email" class="form-control" placeholder="Type your email..." required autocomplete="email">
                            <div class="hv2-footer-auth-btns">
                                <button class="hv2-footer-btn hv2-footer-btn--solid" type="submit" formaction="{{ url('register') }}">Register</button>
                                <button class="hv2-footer-btn hv2-footer-btn--ghost" type="submit" formaction="{{ url('login') }}">Sign in</button>
                            </div>
                        </form>
                        {{-- Icons limited to glyphs in Peredion FA build (no blank circles) --}}
                        <ul class="hv2-footer-social" data-aos="fade-up" data-aos-delay="160" data-aos-duration="500" data-aos-easing="ease-in">
                            <li><a href="https://www.facebook.com/Sportsdata4D" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a></li>
                            <li><a href="https://twitter.com/sporstsdataq" target="_blank" rel="noopener" aria-label="Twitter"><i class="fa-brands fa-twitter"></i></a></li>
                            <li><a href="https://www.instagram.com/sportsdata_analyzer/?hl=en" target="_blank" rel="noopener" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a></li>
                            <li><a href="https://www.linkedin.com/in/marc-lawrence-jr-9248557/" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a></li>
                        </ul>
                        <ul class="hv2-footer-contact" data-aos="fade-up" data-aos-delay="180" data-aos-duration="500" data-aos-easing="ease-in">
                            <li>
                                <span class="hv2-footer-contact-icon" aria-hidden="true"><i class="fa-regular fa-envelope"></i></span>
                                <span class="hv2-footer-contact-text">
                                    <span class="hv2-footer-contact-label">Mail Us</span>
                                    <a href="mailto:mjr@sportsdata.com">mjr@sportsdata.com</a>
                                </span>
                            </li>
                            <li>
                                <span class="hv2-footer-contact-icon" aria-hidden="true"><i class="fa-solid fa-phone"></i></span>
                                <span class="hv2-footer-contact-text">
                                    <span class="hv2-footer-contact-label">Get In Touch</span>
                                    <a href="tel:8006434700">800.643.4700</a>
                                </span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6">
                    <div class="hv2-footer-col">
                        <h3 class="hv2-footer-heading">Useful links</h3>
                        <ul class="hv2-footer-links">
                            <li><a href="{{ url('cfbplayoffs2026') }}">CFB Playoffs</a></li>
                            <li><a href="{{ url('nfltouchdown2026') }}">NFL Touchdown</a></li>
                            <li><a href="{{ url('romper-marquee') }}">Magic Marquee</a></li>
                            <li><a href="{{ url('alltime') }}">All Time</a></li>
                            <li><a href="https://www.youtube.com/channel/UC6wiQu6MQA76-fO8I_90ufg" target="_blank" rel="noopener">OURLADS</a></li>
                            <li><a href="{{ url('blog') }}">Blog</a></li>
                            <li><a href="#0">About Us</a></li>
                            <li><a href="#contact">Contact us</a></li>
                        </ul>
                    </div>
                </div>

                <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6">
                    <div class="hv2-footer-col">
                        <h3 class="hv2-footer-heading">All Sports</h3>
                        <ul class="hv2-footer-links">
                            <li><a href="{{ url('odds') }}">Football</a></li>
                            <li><a href="{{ url('odds') }}">Basketball</a></li>
                            <li><a href="{{ url('odds') }}">Baseball</a></li>
                            <li><a href="{{ url('odds') }}">Ice Hockey</a></li>
                            <li><a href="{{ url('odds') }}">FIFA</a></li>
                        </ul>
                    </div>
                </div>

                <div class="col-xl-4 col-lg-6 col-md-8">
                    <div class="hv2-footer-col">
                        <h3 class="hv2-footer-heading">Payment Options</h3>
                        <div class="hv2-footer-pay-panel">
                            <a class="hv2-footer-micamp" href="https://www.micamp.com/sports" target="_blank" rel="noopener">
                                <img src="{{ asset('img/micamp.png') }}" alt="MiCamp">
                            </a>
                            <div class="hv2-footer-brands">
                                <img src="{{ asset('img/brand-8.png') }}" alt="Payment method">
                                <img src="{{ asset('img/brand-7.png') }}" alt="Payment method">
                                <img src="{{ asset('img/brand-5.png') }}" alt="Payment method">
                                <img src="{{ asset('img/brand-6.png') }}" alt="Payment method">
                                <img src="{{ asset('img/american.png') }}" alt="American Express">
                                <img src="{{ asset('img/cashapp.png') }}" alt="Cash App">
                                <img src="{{ asset('img/brand-2.png') }}" alt="Payment method">
                                <img src="{{ asset('img/zelle.png') }}" alt="Zelle">
                            </div>
                            <p class="hv2-footer-powered">Powered by MiCamp.com</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <div class="footer-bottom-content hv2-footer-bottom">
                <p class="copyright-text">
                    <a href="{{ url('homepage_v2') }}">Sportsdata Odds</a> © {{ date('Y') }}. PRIVACY POLICY
                </p>
                <p class="copyright-text">
                    Powered By <a href="{{ url('homepage_v2') }}">Sportsdata</a>
                </p>
            </div>
        </div>
    </div>
</div>
