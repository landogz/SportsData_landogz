@extends('layouts.default')
@section('content')
	
        <!-- breadcrumb begin -->
        <!-- <div class="breadcrumb-bettix expert-page">
            <div class="container">
                <div class="row">
                    <div class="col-xl-7 col-lg-7">
                        <div class="breadcrumb-content">
                            <h2>Sportsdata Experts</h2>
                            <ul>
                                <li>
                                    <a href="{{url('home')}}">Home</a>
                                </li>
                                <li>
                                    Experts
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
        <!-- breadcrumb end -->


         <!-- breadcrumb begin -->
         <div class="breadcrumb-bettix expert-page">
            <div class="container">
                <div class="row">
                    <div class="col-xl-7 col-lg-7">
                        <div class="breadcrumb-content">
                            <h2 class="sdexperts-text-air">SD<b class="text-x-red">X</b>perts</h2>
                            <ul>
                                <li>
                                    <a href="{{url('home')}}">Home</a>
                                </li>
                                <li>
                                    Experts
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- breadcrumb end -->



        <div class="blog blog-page">
            <div class="container">
                <div class="row">

                    <!-- <div class="row">
                        <div class="col-xl-3 col-lg-3 col-md-3">
                            <div class="section-title">
                                <a class="logo" href="#"> -->
                                    <!-- <img src="{{ asset('img/1day.jpg') }}" alt=""> -->
                                <!-- </a>
                            </div>
                        </div>
                    <div class="col-xl-6 col-lg-6 col-md-8">
                        <div class="section-title">
                            <p class="marked">
                                    <i class="fas fa-quote-left qout"></i>
                                    Now you can access every INTERNET play today from your favorite Playbook Expert at one low cost with the Playbook Experts One-Day-Pass. Just $49 complete gains you access to every INTERNET play he has posted for today's events. It's simply the best bang for your buck - get yours now.
                                </p>
                        </div>
                    </div>
                    {{-- <div class="col-xl-3 col-lg-3 col-md-3">
                           <div class="section-title">
                              <a class="logo" href="#">
                                 <img src="{{ asset('img/002xMB-GenSports-PromCodePLAYBOOK-280x280.gif') }}" alt="">
                              </a>
                           </div>
                     </div> --}}
                </div> -->

                     <div class="col-xl-12">
                            <div class="section-title">
                            <h2 class="sdexperts-text-air">SPORTSDATA EXPERTS</h2>
                        </div>
                         </div>
                        
                                <div class="col-xl-3 col-lg-3 col-md-3">
                                   <div class="single-blog">
                                         <img src="{{ asset('img/headshots/bitler.png') }}" alt="">
                                      <div class="part-text ">
                                         <a href="https://www.playbooksports.com/Brian-Bitler" class="title">Brian Bitler</a>
                                         <p>I am thrilled to join the team at Playbooksports.com I have been handicapping full-time since 2012 working for big money clients on their sports investing.</p>
                                         <ul>
                                            <li><a href=""><i class="fab fa-linkedin-in"></i></a></li>
                                            <li><a href=""><i class="fab fa-facebook-f"></i></a></li>
                                            <li><a href=""><i class="fab fa-twitter"></i></a></li>
                                            <li><a href=""><i class="fab fa-instagram"></i></a></li>
                                         </ul>
                                         <a class="btn" href="https://www.playbooksports.com/Brian-Bitler">MORE</a>
                                      </div>
                                   </div>
                                </div>
                                <div class="col-xl-3 col-lg-3 col-md-3">
                                   <div class="single-blog">
                                         <img src="{{ asset('img/headshots/dionne-diamico.png') }}" alt="">
                                      <div class="part-text ">
                                         <a href="https://www.playbooksports.com/DD" class="title">Dionne D'Amico</a>
                                         <p>Dubbed,  "The First Lady of Las Vegas," this female sports betting icon began  her successful career at a very early age. Growing up in Cicero,  Illinois...</p>
                                         <ul>
                                            <li><a href=""><i class="fab fa-linkedin-in"></i></a></li>
                                            <li><a href=""><i class="fab fa-facebook-f"></i></a></li>
                                            <li><a href=""><i class="fab fa-twitter"></i></a></li>
                                            <li><a href=""><i class="fab fa-instagram"></i></a></li>
                                         </ul>
                                         <a class="btn" href="https://www.playbooksports.com/DD/">MORE</a>
                                      </div>
                                   </div>
                                </div>
                                <div class="col-xl-3 col-lg-3 col-md-3">
                                   <div class="single-blog">
                                         <img src="{{ asset('img/headshots/doc-sports.png') }}" alt="">
                                      <div class="part-text ">
                                         <a href="https://www.playbooksports.com/Docs-Sports" class="title">Doc Sports</a>
                                         <p>42 years in the handicapping business. Doc's Sports started offering clients sports predictions back in 1971 and now has assembled some of the finest experts... </p>
                                         <ul>
                                            <li><a href=""><i class="fab fa-linkedin-in"></i></a></li>
                                            <li><a href=""><i class="fab fa-facebook-f"></i></a></li>
                                            <li><a href=""><i class="fab fa-twitter"></i></a></li>
                                            <li><a href=""><i class="fab fa-instagram"></i></a></li>
                                         </ul>
                                         <a class="btn" href="https://www.playbooksports.com/Docs-Sports">MORE</a>
                                      </div>
                                   </div>
                                </div>
                                <div class="col-xl-3 col-lg-3 col-md-3">
                                   <div class="single-blog">
                                         <img src="{{ asset('img/headshots/jamesp.png') }}" alt="">
                                      <div class="part-text ">
                                         <a href="https://www.playbooksports.com/James-Patrick" class="title">James Patrick</a>
                                         <p>Big Game James began his professional sports handicapping career as Research Editor for the Playbook Football Yearbook in 1977.</p>
                                         <ul>
                                            <li><a href=""><i class="fab fa-linkedin-in"></i></a></li>
                                            <li><a href=""><i class="fab fa-facebook-f"></i></a></li>
                                            <li><a href=""><i class="fab fa-twitter"></i></a></li>
                                            <li><a href=""><i class="fab fa-instagram"></i></a></li>
                                         </ul>
                                         <a class="btn" href="https://www.playbooksports.com/James-Patrick">MORE</a>
                                      </div>
                                   </div>
                                </div>

                                <div class="col-xl-3 col-lg-3 col-md-3">
                                   <div class="single-blog">
                                         <img src="{{ asset('img/headshots/feist.png') }}" alt="">
                                      <div class="part-text ">
                                         <a href="https://www.playbooksports.com/JH" class="title">JH-Sportsline</a>
                                         <p>Now in year #23, Jeff Hochman of JH-Sportsline has become one of the most successful and well-respected handicappers in the entire Nation. </p>
                                         <ul>
                                            <li><a href=""><i class="fab fa-linkedin-in"></i></a></li>
                                            <li><a href=""><i class="fab fa-facebook-f"></i></a></li>
                                            <li><a href=""><i class="fab fa-twitter"></i></a></li>
                                            <li><a href=""><i class="fab fa-instagram"></i></a></li>
                                         </ul>
                                         <a class="btn" href="https://www.playbooksports.com/JH">MORE</a>
                                      </div>
                                   </div>
                                </div>
                                <div class="col-xl-3 col-lg-3 col-md-3">
                                   <div class="single-blog">
                                         <img src="{{ asset('img/headshots/jf_sm.png') }}" alt="">
                                      <div class="part-text ">
                                         <a href="https://www.playbooksports.com/Jim-Feist" class="title">Jim Feist</a>
                                         <p>Jim Feist is the recognized leader in the sports information and sports gaming industry. For more than 30 years his acclaim has become unparalleled...</p>
                                         <ul>
                                            <li><a href=""><i class="fab fa-linkedin-in"></i></a></li>
                                            <li><a href=""><i class="fab fa-facebook-f"></i></a></li>
                                            <li><a href=""><i class="fab fa-twitter"></i></a></li>
                                            <li><a href=""><i class="fab fa-instagram"></i></a></li>
                                         </ul>
                                         <a class="btn" href="https://www.playbooksports.com/Jim-Feist">MORE</a>
                                      </div>
                                   </div>
                                </div>
                                <div class="col-xl-3 col-lg-3 col-md-3">
                                   <div class="single-blog">
                                         <img src="{{ asset('img/headshots/jdamico.png') }}" alt="">
                                      <div class="part-text ">
                                         <a href="https://www.playbooksports.com/Joe-D'Amico" class="title">Joe D'Amico</a>
                                         <p>Joe D'Amico is a streetwise professional sports bettor that has utilized his many sources and connections in the odds-making, sportsbook, and sports betting circles...</p>
                                         <ul>
                                            <li><a href=""><i class="fab fa-linkedin-in"></i></a></li>
                                            <li><a href=""><i class="fab fa-facebook-f"></i></a></li>
                                            <li><a href=""><i class="fab fa-twitter"></i></a></li>
                                            <li><a href=""><i class="fab fa-instagram"></i></a></li>
                                         </ul>
                                         <a class="btn" href="https://www.playbooksports.com/Joe-D'Amico">MORE</a>
                                      </div>
                                   </div>
                                </div>
                                <div class="col-xl-3 col-lg-3 col-md-3">
                                   <div class="single-blog">
                                         <img src="{{ asset('img/headshots/Nellys_sm.png') }}" alt="">
                                      <div class="part-text ">
                                         <a href="https://www.playbooksports.com/Joe-Nelson" class="title">Joe Nelson</a>
                                         <p>Joe Nelson is the operator of Nelly's Sportsline, a Wisconsin based sports service that has been around since the late '80s. Nelly's Sportsline has built...</p>
                                         <ul>
                                            <li><a href=""><i class="fab fa-linkedin-in"></i></a></li>
                                            <li><a href=""><i class="fab fa-facebook-f"></i></a></li>
                                            <li><a href=""><i class="fab fa-twitter"></i></a></li>
                                            <li><a href=""><i class="fab fa-instagram"></i></a></li>
                                         </ul>
                                         <a class="btn" href="https://www.playbooksports.com/Joe-Nelson">MORE</a>
                                      </div>
                                   </div>
                                </div>

                                <div class="col-xl-3 col-lg-3 col-md-3">
                                   <div class="single-blog">
                                         <img src="{{ asset('img/headshots/kthomas-sm.jpg') }}" alt="">
                                      <div class="part-text ">
                                         <a href="https://www.playbooksports.com/Kevin-Thomas/" class="title">Kevin Thomas</a>
                                         <p>Hi my name is Kevin Thomas, after four years in the military and three years of college, I became a deep muscle massage therapist. I've forged relationships</p>
                                         <ul>
                                            <li><a href=""><i class="fab fa-linkedin-in"></i></a></li>
                                            <li><a href=""><i class="fab fa-facebook-f"></i></a></li>
                                            <li><a href=""><i class="fab fa-twitter"></i></a></li>
                                            <li><a href=""><i class="fab fa-instagram"></i></a></li>
                                         </ul>
                                         <a class="btn" href="https://www.playbooksports.com/Kevin-Thomas/">MORE</a>
                                      </div>
                                   </div>
                                </div>
                                <div class="col-xl-3 col-lg-3 col-md-3">
                                   <div class="single-blog">
                                         <img src="{{ asset('img/headshots/MLC_sm.png') }}" alt="">
                                      <div class="part-text ">
                                         <a href="https://www.playbooksports.com/Marc-Lawrence" class="title">Marc Lawrence</a>
                                         <p>Marc began handicapping professionally in 1975. He developed a love for the profession as a student in high school where he met his wife, Colleen...</p>
                                         <ul>
                                            <li><a href=""><i class="fab fa-linkedin-in"></i></a></li>
                                            <li><a href=""><i class="fab fa-facebook-f"></i></a></li>
                                            <li><a href=""><i class="fab fa-twitter"></i></a></li>
                                            <li><a href=""><i class="fab fa-instagram"></i></a></li>
                                         </ul>
                                         <a class="btn" href="https://www.playbooksports.com/Marc-Lawrence">MORE</a>
                                      </div>
                                   </div>
                                </div>
                                <div class="col-xl-3 col-lg-3 col-md-3">
                                   <div class="single-blog">
                                         <img src="{{ asset('img/headshots/mfsports_sm.png') }}" alt="">
                                      <div class="part-text ">
                                         <a href="https://www.playbooksports.com/Matt-Fargo" class="title">Matt Fargo</a>
                                         <p>Matt Fargo enters his 18th season as a handicapping professional and this marks the 11th year that his winning advice has been available to the public.</p>
                                         <ul>
                                            <li><a href=""><i class="fab fa-linkedin-in"></i></a></li>
                                            <li><a href=""><i class="fab fa-facebook-f"></i></a></li>
                                            <li><a href=""><i class="fab fa-twitter"></i></a></li>
                                            <li><a href=""><i class="fab fa-instagram"></i></a></li>
                                         </ul>
                                         <a class="btn" href="https://www.playbooksports.com/Matt-Fargo">MORE</a>
                                      </div>
                                   </div>
                                </div>
                                <div class="col-xl-3 col-lg-3 col-md-3">
                                   <div class="single-blog">
                                         <img src="{{ asset('img/headshots/rvinci_sm.png') }}" alt="">
                                      <div class="part-text ">
                                         <a href="https://www.playbooksports.com/Rob-Vinciletti" class="title">Rob Vinciletti</a>
                                         <p>Rob Vinciletti is the founder of Golden Contender sports, he is a sports wagering consultant, known and respected nationwide for his no nonsense approach</p>
                                         <ul>
                                            <li><a href=""><i class="fab fa-linkedin-in"></i></a></li>
                                            <li><a href=""><i class="fab fa-facebook-f"></i></a></li>
                                            <li><a href=""><i class="fab fa-twitter"></i></a></li>
                                            <li><a href=""><i class="fab fa-instagram"></i></a></li>
                                         </ul>
                                         <a class="btn" href="https://www.playbooksports.com/Rob-Vinciletti">MORE</a>
                                      </div>
                                   </div>
                                </div>



                                <div class="col-xl-3 col-lg-3 col-md-3">
                                   <div class="single-blog">
                                         <img src="{{ asset('img/headshots/cajun_sm.png') }}" alt="">
                                      <div class="part-text ">
                                         <a href="https://www.playbooksports.com/Robbie-Gainous" class="title">Robbie Gainous</a>
                                         <p>Robbie hit over 70% for the season in the NFL last year and also did the same in the 2016-17 season at the Sports Watch Monitor. He is the only handicapper...</p>
                                         <ul>
                                            <li><a href=""><i class="fab fa-linkedin-in"></i></a></li>
                                            <li><a href=""><i class="fab fa-facebook-f"></i></a></li>
                                            <li><a href=""><i class="fab fa-twitter"></i></a></li>
                                            <li><a href=""><i class="fab fa-instagram"></i></a></li>
                                         </ul>
                                         <a class="btn" href="https://www.playbooksports.com/Robbie-Gainous">MORE</a>
                                      </div>
                                   </div>
                                </div>
                                <div class="col-xl-3 col-lg-3 col-md-3">
                                   <div class="single-blog">
                                         <img src="{{ asset('img/headshots/rocketman_sm.jpg') }}" alt="">
                                      <div class="part-text ">
                                         <a href="https://www.playbooksports.com/Rocky-Atkinson" class="title">Rocky Atkinson</a>
                                         <p>Rocky Atkinson from Rocketman Sports has been handicapping since 1996. During that time we have had several #1 finishes in various sports and...</p>
                                         <ul>
                                            <li><a href=""><i class="fab fa-linkedin-in"></i></a></li>
                                            <li><a href=""><i class="fab fa-facebook-f"></i></a></li>
                                            <li><a href=""><i class="fab fa-twitter"></i></a></li>
                                            <li><a href=""><i class="fab fa-instagram"></i></a></li>
                                         </ul>
                                         <a class="btn" href="https://www.playbooksports.com/Rocky-Atkinson">MORE</a>
                                      </div>
                                   </div>
                                </div>
                                <div class="col-xl-3 col-lg-3 col-md-3">
                                   <div class="single-blog">
                                         <img src="{{ asset('img/headshots/ross_benjamin_sm.jpg') }}" alt="">
                                      <div class="part-text ">
                                         <a href="https://www.playbooksports.com/Ross-Benjamin" class="title">Ross Benjamin</a>
                                         <p>Ross Benjamin has made his reputation in this industry by being one of the sharpest sports handicappers of the recent decade. In professional sports...</p>
                                         <ul>
                                            <li><a href=""><i class="fab fa-linkedin-in"></i></a></li>
                                            <li><a href=""><i class="fab fa-facebook-f"></i></a></li>
                                            <li><a href=""><i class="fab fa-twitter"></i></a></li>
                                            <li><a href=""><i class="fab fa-instagram"></i></a></li>
                                         </ul>
                                         <a class="btn" href="https://www.playbooksports.com/Ross-Benjamin">MORE</a>
                                      </div>
                                   </div>
                                </div>
                                <div class="col-xl-3 col-lg-3 col-md-3">
                                   <div class="single-blog">
                                         <img src="{{ asset('img/headshots/kcreole_sm.png') }}" alt="">
                                      <div class="part-text ">
                                         <a href="https://www.playbooksports.com/Victor-King" class="title">Victor King</a>
                                         <p>Victor King, founder of KING CREOLE SPORTS, has been picking winners in professional and collegiate sports for more than twenty years. </p>
                                         <ul>
                                            <li><a href=""><i class="fab fa-linkedin-in"></i></a></li>
                                            <li><a href=""><i class="fab fa-facebook-f"></i></a></li>
                                            <li><a href=""><i class="fab fa-twitter"></i></a></li>
                                            <li><a href=""><i class="fab fa-instagram"></i></a></li>
                                         </ul>
                                         <a class="btn" href="https://www.playbooksports.com/Victor-King">MORE</a>
                                      </div>
                                   </div>
                                </div>






                </div>
            </div>
        </div>



        <div class="blog blog-page" style="padding-top: 0px !important;">
            <div class="container">
                <div class="row">
                     <div class="col-xl-12">
                            <div class="section-title">
                            <h2>OUR TEAMS</h2>
                        </div>
                         </div>

                         <section class="container-slider">
                           <div class="testimonial mySwiper">
                           <div class="testi-content swiper-wrapper">
                              <div class="slide swiper-slide">
                                 <div class="single-blog">
                                    <img src="{{ asset('img/headshots/bitler.png') }}" alt="">
                                    <div class="part-text ">
                                       <a href="https://www.playbooksports.com/Brian-Bitler" class="title">Brian Bitler</a>
                                       <p>I am thrilled to join the team at Playbooksports.com I have been handicapping full-time since 2012 working for big money clients...</p>
                                       <a class="btn" href="https://www.playbooksports.com/Brian-Bitler">MORE</a>
                                    </div>
                                 </div>
                              </div>

                              <div class="slide swiper-slide">
                                 <div class="single-blog">
                                       <img src="{{ asset('img/headshots/dionne-diamico.png') }}" alt="">
                                    <div class="part-text ">
                                       <a href="https://www.playbooksports.com/DD" class="title">Dionne D'Amico</a>
                                       <p>Dubbed,  "The First Lady of Las Vegas," this female sports betting icon began  her successful career at a very early age. Growing up in Cicero,  Illinois...</p>
                                       <a class="btn" href="https://www.playbooksports.com/DD/">MORE</a>
                                    </div>
                                 </div>
                              </div>

                              <div class="slide swiper-slide">
                                 <div class="single-blog">
                                       <img src="{{ asset('img/headshots/doc-sports.png') }}" alt="">
                                    <div class="part-text ">
                                       <a href="https://www.playbooksports.com/Docs-Sports" class="title">Doc Sports</a>
                                       <p>42 years in the handicapping business. Doc's Sports started offering clients sports predictions back in 1971 and now has assembled some of the finest experts... </p>
                                       <a class="btn" href="https://www.playbooksports.com/Docs-Sports">MORE</a>
                                    </div>
                                 </div>
                              </div>

                              <div class="slide swiper-slide">
                                 <div class="single-blog">
                                       <img src="{{ asset('img/headshots/jamesp.png') }}" alt="">
                                    <div class="part-text ">
                                       <a href="https://www.playbooksports.com/James-Patrick" class="title">James Patrick</a>
                                       <p>Big Game James began his professional sports handicapping career as Research Editor for the Playbook Football Yearbook in 1977.</p>
                                       <a class="btn" href="https://www.playbooksports.com/James-Patrick">MORE</a>
                                    </div>
                                 </div>
                              </div>

                              <div class="slide swiper-slide">
                                 <div class="single-blog">
                                       <img src="{{ asset('img/headshots/feist.png') }}" alt="">
                                    <div class="part-text ">
                                       <a href="https://www.playbooksports.com/JH" class="title">JH-Sportsline</a>
                                       <p>Now in year #23, Jeff Hochman of JH-Sportsline has become one of the most successful and well-respected handicappers in the entire Nation. </p>
                                       <a class="btn" href="https://www.playbooksports.com/JH">MORE</a>
                                    </div>
                                 </div>
                              </div>

                              <div class="slide swiper-slide">
                                 <div class="single-blog">
                                       <img src="{{ asset('img/headshots/jf_sm.png') }}" alt="">
                                    <div class="part-text ">
                                       <a href="https://www.playbooksports.com/Jim-Feist" class="title">Jim Feist</a>
                                       <p>Jim Feist is the recognized leader in the sports information and sports gaming industry. For more than 30 years his acclaim has become unparalleled...</p>
                                       <a class="btn" href="https://www.playbooksports.com/Jim-Feist">MORE</a>
                                    </div>
                                 </div>
                              </div>

                              <div class="slide swiper-slide">
                                 <div class="single-blog">
                                       <img src="{{ asset('img/headshots/jdamico.png') }}" alt="">
                                    <div class="part-text ">
                                       <a href="https://www.playbooksports.com/Joe-D'Amico" class="title">Joe D'Amico</a>
                                       <p>Joe D'Amico is a streetwise professional sports bettor that has utilized his many sources and connections in the odds-making, sportsbook...</p>
                                       <a class="btn" href="https://www.playbooksports.com/Joe-D'Amico">MORE</a>
                                    </div>
                                 </div>
                              </div>

                              <div class="slide swiper-slide">
                                 <div class="single-blog">
                                       <img src="{{ asset('img/headshots/Nellys_sm.png') }}" alt="">
                                    <div class="part-text ">
                                       <a href="https://www.playbooksports.com/Joe-Nelson" class="title">Joe Nelson</a>
                                       <p>Joe Nelson is the operator of Nelly's Sportsline, a Wisconsin based sports service that has been around since the late '80s. Nelly's Sportsline has built...</p>
                                       <a class="btn" href="https://www.playbooksports.com/Joe-Nelson">MORE</a>
                                    </div>
                                 </div>
                              </div>

                              <div class="slide swiper-slide">
                                 <div class="single-blog">
                                       <img src="{{ asset('img/headshots/kthomas-sm.jpg') }}" alt="">
                                    <div class="part-text ">
                                       <a href="https://www.playbooksports.com/Kevin-Thomas/" class="title">Kevin Thomas</a>
                                       <p>Hi my name is Kevin Thomas, after four years in the military and three years of college, I became a deep muscle massage therapist.</p>
                                       <a class="btn" href="https://www.playbooksports.com/Kevin-Thomas/">MORE</a>
                                    </div>
                                 </div>
                              </div>

                              <div class="slide swiper-slide">
                                 <div class="single-blog">
                                       <img src="{{ asset('img/headshots/MLC_sm.png') }}" alt="">
                                    <div class="part-text ">
                                       <a href="https://www.playbooksports.com/Marc-Lawrence" class="title">Marc Lawrence</a>
                                       <p>Marc began handicapping professionally in 1975. He developed a love for the profession as a student in high school where he met his wife, Colleen...</p>
                                       <a class="btn" href="https://www.playbooksports.com/Marc-Lawrence">MORE</a>
                                    </div>
                                 </div>
                              </div>

                              <div class="slide swiper-slide">
                                 <div class="single-blog">
                                       <img src="{{ asset('img/headshots/mfsports_sm.png') }}" alt="">
                                    <div class="part-text ">
                                       <a href="https://www.playbooksports.com/Matt-Fargo" class="title">Matt Fargo</a>
                                       <p>Matt Fargo enters his 18th season as a handicapping professional and this marks the 11th year that his winning advice has been available to the public.</p>
                                       <a class="btn" href="https://www.playbooksports.com/Matt-Fargo">MORE</a>
                                    </div>
                                 </div>
                              </div>
                              
                              <div class="slide swiper-slide">
                                 <div class="single-blog">
                                       <img src="{{ asset('img/headshots/rvinci_sm.png') }}" alt="">
                                    <div class="part-text ">
                                       <a href="https://www.playbooksports.com/Rob-Vinciletti" class="title">Rob Vinciletti</a>
                                       <p>Rob Vinciletti is the founder of Golden Contender sports, he is a sports wagering consultant, known and respected nationwide for his no nonsense approach</p>
                                       <a class="btn" href="https://www.playbooksports.com/Rob-Vinciletti">MORE</a>
                                    </div>
                                 </div>
                              </div>

                              <div class="slide swiper-slide">
                                 <div class="single-blog">
                                       <img src="{{ asset('img/headshots/cajun_sm.png') }}" alt="">
                                    <div class="part-text ">
                                       <a href="https://www.playbooksports.com/Robbie-Gainous" class="title">Robbie Gainous</a>
                                       <p>Robbie hit over 70% for the season in the NFL last year and also did the same in the 2016-17 season at the Sports Watch Monitor. He is the only handicapper...</p>
                                       <a class="btn" href="https://www.playbooksports.com/Robbie-Gainous">MORE</a>
                                    </div>
                                 </div>
                              </div>

                              <div class="slide swiper-slide">
                                 <div class="single-blog">
                                       <img src="{{ asset('img/headshots/rocketman_sm.jpg') }}" alt="">
                                    <div class="part-text ">
                                       <a href="https://www.playbooksports.com/Rocky-Atkinson" class="title">Rocky Atkinson</a>
                                       <p>Rocky Atkinson from Rocketman Sports has been handicapping since 1996. During that time we have had several #1 finishes in various sports and...</p>
                                       <a class="btn" href="https://www.playbooksports.com/Rocky-Atkinson">MORE</a>
                                    </div>
                                 </div>
                              </div>

                              <div class="slide swiper-slide">
                                 <div class="single-blog">
                                       <img src="{{ asset('img/headshots/ross_benjamin_sm.jpg') }}" alt="">
                                    <div class="part-text ">
                                       <a href="https://www.playbooksports.com/Ross-Benjamin" class="title">Ross Benjamin</a>
                                       <p>Ross Benjamin has made his reputation in this industry by being one of the sharpest sports handicappers of the recent decade. In professional sports...</p>
                                       <a class="btn" href="https://www.playbooksports.com/Ross-Benjamin">MORE</a>
                                    </div>
                                 </div>
                              </div>

                              <div class="slide swiper-slide">
                                 <div class="single-blog">
                                       <img src="{{ asset('img/headshots/kcreole_sm.png') }}" alt="">
                                    <div class="part-text ">
                                       <a href="https://www.playbooksports.com/Victor-King" class="title">Victor King</a>
                                       <p>Victor King, founder of KING CREOLE SPORTS, has been picking winners in professional and collegiate sports for more than twenty years. </p>
                                       <a class="btn" href="https://www.playbooksports.com/Victor-King">MORE</a>
                                    </div>
                                 </div>
                              </div>

                           </div>
                           <div class="swiper-button-next nav-btn"></div>
                           <div class="swiper-button-prev nav-btn"></div>
                           <div class="swiper-pagination"></div>
                           </div>
                        </section>


                         <!-- <div class="container">
                          <div class="card-slider">
                            <div class="col-lg-12">
                               <div class="single-blog">
                                    <img src="{{ asset('img/headshots/bitler.png') }}" alt="">
                                 <div class="part-text ">
                                    <a href="https://www.playbooksports.com/Brian-Bitler" class="title">Brian Bitler</a>
                                    <p>I am thrilled to join the team at Playbooksports.com I have been handicapping full-time since 2012 working for big money clients...</p>
                                    <a class="btn" href="https://www.playbooksports.com/Brian-Bitler">MORE</a>
                                 </div>
                              </div>
                            </div>
                            <div class="col-lg-12">
                              <div class="single-blog">
                                    <img src="{{ asset('img/headshots/dionne-diamico.png') }}" alt="">
                                 <div class="part-text ">
                                    <a href="https://www.playbooksports.com/DD" class="title">Dionne D'Amico</a>
                                    <p>Dubbed,  "The First Lady of Las Vegas," this female sports betting icon began  her successful career at a very early age. Growing up in Cicero,  Illinois...</p>
                                    <a class="btn" href="https://www.playbooksports.com/DD/">MORE</a>
                                 </div>
                              </div>
                            </div>
                            <div class="col-lg-12">
                              <div class="single-blog">
                                         <img src="{{ asset('img/headshots/doc-sports.png') }}" alt="">
                                      <div class="part-text ">
                                         <a href="https://www.playbooksports.com/Docs-Sports" class="title">Doc Sports</a>
                                         <p>42 years in the handicapping business. Doc's Sports started offering clients sports predictions back in 1971 and now has assembled some of the finest experts... </p>
                                         <a class="btn" href="https://www.playbooksports.com/Docs-Sports">MORE</a>
                                      </div>
                                   </div>
                            </div>
                            <div class="col-lg-12">
                              <div class="single-blog">
                                         <img src="{{ asset('img/headshots/jamesp.png') }}" alt="">
                                      <div class="part-text ">
                                         <a href="https://www.playbooksports.com/James-Patrick" class="title">James Patrick</a>
                                         <p>Big Game James began his professional sports handicapping career as Research Editor for the Playbook Football Yearbook in 1977.</p>
                                         <a class="btn" href="https://www.playbooksports.com/James-Patrick">MORE</a>
                                      </div>
                                   </div>
                            </div>
                            <div class="col-lg-12">
                              <div class="single-blog">
                                         <img src="{{ asset('img/headshots/feist.png') }}" alt="">
                                      <div class="part-text ">
                                         <a href="https://www.playbooksports.com/JH" class="title">JH-Sportsline</a>
                                         <p>Now in year #23, Jeff Hochman of JH-Sportsline has become one of the most successful and well-respected handicappers in the entire Nation. </p>
                                         <a class="btn" href="https://www.playbooksports.com/JH">MORE</a>
                                      </div>
                                   </div>
                            </div>
                            <div class="col-lg-12">
                              <div class="single-blog">
                                         <img src="{{ asset('img/headshots/jf_sm.png') }}" alt="">
                                      <div class="part-text ">
                                         <a href="https://www.playbooksports.com/Jim-Feist" class="title">Jim Feist</a>
                                         <p>Jim Feist is the recognized leader in the sports information and sports gaming industry. For more than 30 years his acclaim has become unparalleled...</p>
                                         <a class="btn" href="https://www.playbooksports.com/Jim-Feist">MORE</a>
                                      </div>
                                   </div>
                            </div>
                            <div class="col-lg-12">
                              <div class="single-blog">
                                         <img src="{{ asset('img/headshots/jdamico.png') }}" alt="">
                                      <div class="part-text ">
                                         <a href="https://www.playbooksports.com/Joe-D'Amico" class="title">Joe D'Amico</a>
                                         <p>Joe D'Amico is a streetwise professional sports bettor that has utilized his many sources and connections in the odds-making, sportsbook...</p>
                                         <a class="btn" href="https://www.playbooksports.com/Joe-D'Amico">MORE</a>
                                      </div>
                                   </div>
                            </div>
                            <div class="col-lg-12">
                              <div class="single-blog">
                                         <img src="{{ asset('img/headshots/Nellys_sm.png') }}" alt="">
                                      <div class="part-text ">
                                         <a href="https://www.playbooksports.com/Joe-Nelson" class="title">Joe Nelson</a>
                                         <p>Joe Nelson is the operator of Nelly's Sportsline, a Wisconsin based sports service that has been around since the late '80s. Nelly's Sportsline has built...</p>
                                         <a class="btn" href="https://www.playbooksports.com/Joe-Nelson">MORE</a>
                                      </div>
                                   </div>
                            </div>
                            <div class="col-lg-12">
                              <div class="single-blog">
                                         <img src="{{ asset('img/headshots/kthomas-sm.jpg') }}" alt="">
                                      <div class="part-text ">
                                         <a href="https://www.playbooksports.com/Kevin-Thomas/" class="title">Kevin Thomas</a>
                                         <p>Hi my name is Kevin Thomas, after four years in the military and three years of college, I became a deep muscle massage therapist.</p>
                                         <a class="btn" href="https://www.playbooksports.com/Kevin-Thomas/">MORE</a>
                                      </div>
                                   </div>
                            </div>
                            <div class="col-lg-12">
                              <div class="single-blog">
                                         <img src="{{ asset('img/headshots/MLC_sm.png') }}" alt="">
                                      <div class="part-text ">
                                         <a href="https://www.playbooksports.com/Marc-Lawrence" class="title">Marc Lawrence</a>
                                         <p>Marc began handicapping professionally in 1975. He developed a love for the profession as a student in high school where he met his wife, Colleen...</p>
                                         <a class="btn" href="https://www.playbooksports.com/Marc-Lawrence">MORE</a>
                                      </div>
                                   </div>
                            </div>
                            <div class="col-lg-12">
                              <div class="single-blog">
                                         <img src="{{ asset('img/headshots/mfsports_sm.png') }}" alt="">
                                      <div class="part-text ">
                                         <a href="https://www.playbooksports.com/Matt-Fargo" class="title">Matt Fargo</a>
                                         <p>Matt Fargo enters his 18th season as a handicapping professional and this marks the 11th year that his winning advice has been available to the public.</p>
                                         <a class="btn" href="https://www.playbooksports.com/Matt-Fargo">MORE</a>
                                      </div>
                                   </div>
                            </div>
                            <div class="col-lg-12">
                              <div class="single-blog">
                                         <img src="{{ asset('img/headshots/rvinci_sm.png') }}" alt="">
                                      <div class="part-text ">
                                         <a href="https://www.playbooksports.com/Rob-Vinciletti" class="title">Rob Vinciletti</a>
                                         <p>Rob Vinciletti is the founder of Golden Contender sports, he is a sports wagering consultant, known and respected nationwide for his no nonsense approach</p>
                                         <a class="btn" href="https://www.playbooksports.com/Rob-Vinciletti">MORE</a>
                                      </div>
                                   </div>
                            </div>
                            <div class="col-lg-12">
                              <div class="single-blog">
                                         <img src="{{ asset('img/headshots/cajun_sm.png') }}" alt="">
                                      <div class="part-text ">
                                         <a href="https://www.playbooksports.com/Robbie-Gainous" class="title">Robbie Gainous</a>
                                         <p>Robbie hit over 70% for the season in the NFL last year and also did the same in the 2016-17 season at the Sports Watch Monitor. He is the only handicapper...</p>
                                         <a class="btn" href="https://www.playbooksports.com/Robbie-Gainous">MORE</a>
                                      </div>
                                   </div>
                            </div>
                            <div class="col-lg-12">
                              <div class="single-blog">
                                         <img src="{{ asset('img/headshots/rocketman_sm.jpg') }}" alt="">
                                      <div class="part-text ">
                                         <a href="https://www.playbooksports.com/Rocky-Atkinson" class="title">Rocky Atkinson</a>
                                         <p>Rocky Atkinson from Rocketman Sports has been handicapping since 1996. During that time we have had several #1 finishes in various sports and...</p>
                                         <a class="btn" href="https://www.playbooksports.com/Rocky-Atkinson">MORE</a>
                                      </div>
                                   </div>
                            </div>
                            <div class="col-lg-12">
                              <div class="single-blog">
                                         <img src="{{ asset('img/headshots/ross_benjamin_sm.jpg') }}" alt="">
                                      <div class="part-text ">
                                         <a href="https://www.playbooksports.com/Ross-Benjamin" class="title">Ross Benjamin</a>
                                         <p>Ross Benjamin has made his reputation in this industry by being one of the sharpest sports handicappers of the recent decade. In professional sports...</p>
                                         <a class="btn" href="https://www.playbooksports.com/Ross-Benjamin">MORE</a>
                                      </div>
                                   </div>
                            </div>
                            <div class="col-lg-12">
                              <div class="single-blog">
                                         <img src="{{ asset('img/headshots/kcreole_sm.png') }}" alt="">
                                      <div class="part-text ">
                                         <a href="https://www.playbooksports.com/Victor-King" class="title">Victor King</a>
                                         <p>Victor King, founder of KING CREOLE SPORTS, has been picking winners in professional and collegiate sports for more than twenty years. </p>
                                         <a class="btn" href="https://www.playbooksports.com/Victor-King">MORE</a>
                                      </div>
                                   </div>
                            </div>
                          </div>
                        </div> -->



                </div>

                  <div class="row">
                        <div class="col-xl-6 col-lg-6 col-md-6">
                            <div class="section-title">
                                <a class="logo" href="#">
                                    <img src="{{ asset('img/1.jpg') }}" alt="" style="width: 60%;">
                                </a>
                            </div>
                        </div>
                        <div class="col-xl-6 col-lg-6 col-md-6">
                            <div class="section-title">
                                <a class="logo" href="#">
                                    <img src="{{ asset('img/2.jpg') }}" alt="">
                                </a>
                            </div>
                        </div>
                </div>


            </div>
        </div>

@endsection