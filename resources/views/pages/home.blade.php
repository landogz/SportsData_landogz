
@extends('layouts.default')
@section('content')
@include('layouts.slider')
<link rel="stylesheet" href="{{ asset('css/home.css') }}">
<style type="text/css">
	/* @font-face {
  font-family: myFirstFont;
  src: url(Cursed.ttf);
} */
@import url("https://fonts.googleapis.com/css2?family=Silkscreen&display=swap");
.mobile{
	display:none;
}
.desktop{
	display:block;
}
.col-heading h2{
	font-family: "Times New Roman", Times, serif;
}
.container_score { 
    display: flex !important;
    justify-content: center !important;
    align-items: center !important;
    max-width: 100%;
    max-height: 100%;
    background: #001E5F;
    border-radius: 12px;
    border: 3px solid #FF4500;
    display: flex;
    align-self: center;
    justify-content: space-around;
    align-items: center;
    color: white;
    padding: 18px 50px;
    gap: 30px;
    box-shadow: 0px 0px 3px black;
    height: 100%;
}

.container_score1 { 
    display: flex !important;
    justify-content: center !important;
    align-items: center !important;
    max-width: 100%;
    max-height: 100%;
    background: #001E5F;
    border-radius: 12px;
    border: 3px solid #FF4500;
    display: flex;
    align-self: center;
    justify-content: space-around;
    align-items: center;
    color: white;
    padding: 25px 50px;
    /* gap: 30px; */
    box-shadow: 0px 0px 3px black;
    /* height: 100%; */
    flex-direction: column;
}
.row_score {
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    height: 100%;
}
.col-heading h1 {
  font-family: "Verdana";
  font-style: normal;
  font-weight: 700;
  font-size: 35px;
  line-height: 46px;
  text-align: center;

  color: white;
}
.col-display {
    height: 100%;
    background: white;
    border-radius: 5px;
    font-family: "Poppins", cursive;
    font-style: normal;
    font-weight: bold;
    font-size: 46px;
    line-height: 38px;
    text-align: center;
    color: black;
    border: 3px solid #FF6600;
}


.upcoming-match .single-match .part-team .match-details .match-time {
    margin-bottom: 2px;
}

.upcoming-match .single-match .part-team .match-details .match-time span.date {
    font-size: 28px;
}

.upcoming-match .single-match .part-team .match-details .match-time span.time {
    font-size: 30px;
}


.upcoming-match .single-match .part-head {
    padding: 49px 25px;
}

.upcoming-match .single-match .part-head .match-title {
    font-size: 25px;
}

.upcoming-match .single-match .part-timer .single-time {
    padding: 33px 0;
}

.upcoming-match .single-match .part-team {
    padding: 0px 60px 65px !important;
}

.upcoming-match .single-match .part-team .single-team .logo {
    width: 85px;
}
#maincapper-image{
	width: 120px !important;
}

.upcoming-match .single-match .part-team .match-details .buttons a {
    display: inline-block;
    width: 210px;
    height: 60px;
    line-height: 60px;
    font-size: 17px;
    padding: 0;
}

#mainCapperUrl{
		margin-bottom: 80px ;
		margin-top: 50px ;
    font-size: 23px;
}
@media only screen and (max-width: 600px) {
	.mobile{
	display:block;
}
.desktop{
	display:none;
}
	.section-title h2 {
        font-size: 28px;
        margin-top: -7px;
        margin-top: 0px !important;
        padding: 0px !important;
    }

	.win_loss{
    	height: 477px !important;
	}
	
.upcoming-match .single-match .part-team .match-details .buttons a {
    display: inline-block;
    width: 110px;
    height: 40px;
    line-height: 40px;
    font-size: 12px;
    padding: 0;
}

	#mainCapperUrl{
		margin-top: 34px !important;
		margin-bottom: 34px !important;
	}
	#maincapper-image{
	width: 90px !important;
}

.col-heading h1 {
    font-size: 20px;
    line-height: 31px;
}
.container_score{
    padding: 20px 20px;
    height: 116px;
        gap: 13px;
}
.col-display{
    font-size: 32px;
    line-height: 40px;

}
#scoreHome_x,#scoreGuest_x,#scoreHome,#scoreGuest{
	/* width: 50px !important; */
    padding: 7px 0px !important;
    margin-top: 0px !important;
    line-height: 40px !important;
}
.row_score{
	    height: 100px !important;padding-bottom: 6px;
}

.upcoming-match .single-match .part-team .match-details .match-time span.date {
    font-size: 19px;
}

.upcoming-match .single-match .part-team .match-details .match-time span.time {
    font-size: 26px;
}

.upcoming-match .single-match .part-team {
    padding: 0px 8px 8px !important;
}

.upcoming-match .single-match .part-team .single-team .logo {
    width: 80px;
}


.upcoming-match .single-match .part-head {
    padding: 11px 10px;
}

.upcoming-match .single-match .part-team .match-details .buttons a, .upcoming-match .single-match .to-begin-time {
        display: block !important;
        margin-bottom: 20px;
    }

	.section-title{
	padding:20px 40px !important;
}
.container_score1{	
    padding: 10px 10px;
}
.container_score1 h2{
	margin-top:0px  !important;
    margin-bottom: 0px !important;
	padding:5px !important;
	font-size: 17px;
}
.performance_height{
	height: 50px !important;
}
.profit_text{
	font-size:20px !important;
}
.col-md-2 {
        width: 25%;
    }
	.col-md-10 {
        width: 70%;
        padding: 5px;
    }
	#timeevent{
		font-size: 23px;
	}
	.title_top{
		padding-bottom: 0px !important;
	}
    .mobile {
        height: 429px !important;
    }
}
.section-title{
	padding:50px 50px;
}

.bettor-ranking .ranking-control {
    margin-bottom: 10px !important;
    margin-top: -46px;
}
.upcoming-match {
    padding: 0px 0 0px !important;
}

.authority {
  padding: 50px 0;
  position: relative;
  z-index: 2;
  overflow: hidden;
}
@media (max-width: 1399.98px) {
  .authority {
    padding: 100px 0;
  }
}
@media (max-width: 991.98px) {
  .authority {
    padding: 80px 0 40px;
  }
}
@media (max-width: 767.98px) {
  .authority {
    padding: 60px 0 30px;
  }
}
.authority:after {
  position: absolute;
  content: "";
  left: 50%;
  transform: translateX(-50%);
  top: 0;
  width: 1920px;
  height: 100%;
  background: url("../img/authority/shape-3.png") center center no-repeat;
  background-size: cover;
  z-index: -1;
}
@media (max-width: 1199.98px) {
  .authority:after {
    width: 1199px;
  }
}
@media (max-width: 991.98px) {
  .authority:after {
    display: none;
  }
}
.authority .all-members {
  margin: 0 -40px;
}
@media (max-width: 1199.98px) {
  .authority .all-members {
    margin: 0 -30px;
  }
}
@media (max-width: 991.98px) {
  .authority .all-members {
    margin: 0;
  }
}
@media (max-width: 479.98px) {
  .authority .all-members [class*=col-6] {
    width: 100%;
    flex: 100%;
  }
}
.authority .all-members .single-authority-member {
  display: inline-flex;
  flex-direction: column;
  align-items: center;
}
@media (max-width: 991.98px) {
  .authority .all-members .single-authority-member {
    margin-bottom: 40px;
  }
}
@media (max-width: 767.98px) {
  .authority .all-members .single-authority-member {
    margin-bottom: 30px;
  }
}
.authority .all-members .single-authority-member .part-pic img {
  width: 190px;
}
@media (max-width: 1399.98px) {
  .authority .all-members .single-authority-member .part-pic img {
    width: 180px;
  }
}
@media (max-width: 1199.98px) {
  .authority .all-members .single-authority-member .part-pic img {
    width: 170px;
  }
}
@media (min-width: 768px) and (max-width: 991.98px) {
  .authority .all-members .single-authority-member .part-pic img {
    width: 190px;
  }
}
@media (max-width: 767.98px) {
  .authority .all-members .single-authority-member .part-pic img {
    width: 160px;
  }
}
@media (max-width: 479.98px) {
  .authority .all-members .single-authority-member .part-pic img {
    width: 170px;
  }
}
.authority .all-members .single-authority-member .part-info {
  background: url("../img/authority/shape-1.png") center center no-repeat;
  background-size: contain;
  padding: 42px 0 25px;
  display: inline-block;
  width: 225px;
  text-align: center;
  margin-top: 30px;
}
@media (max-width: 1199.98px) {
  .authority .all-members .single-authority-member .part-info {
    width: 190px;
    padding: 34px 0 20px;
  }
}
@media (min-width: 768px) and (max-width: 991.98px) {
  .authority .all-members .single-authority-member .part-info {
    width: 225px;
    padding: 39px 0 25px;
  }
}
@media (max-width: 767.98px) {
  .authority .all-members .single-authority-member .part-info {
    padding: 32px 0 19px;
    margin-top: 20px;
  }
}
.authority .all-members .single-authority-member .part-info span {
  display: block;
}
.authority .all-members .single-authority-member .part-info span.member-name {
  font-weight: 600;
  font-size: 23px;
  line-height: 33px;
  letter-spacing: 0.01em;
  -webkit-text-fill-color: transparent;
  -webkit-background-clip: text;
  background-image: linear-gradient(144.14deg, #4D233F -11.44%, #305B9F 123.42%);
  text-transform: capitalize;
  margin-bottom: 5px;
}
@media (max-width: 1399.98px) {
  .authority .all-members .single-authority-member .part-info span.member-name {
    font-size: 21px;
    line-height: 31px;
    margin-bottom: 6px;
  }
}
@media (max-width: 1199.98px) {
  .authority .all-members .single-authority-member .part-info span.member-name {
    font-size: 20px;
    line-height: 30px;
    margin-bottom: 1px;
  }
}
@media (max-width: 767.98px) {
  .authority .all-members .single-authority-member .part-info span.member-name {
    font-size: 18px;
    line-height: 28px;
    margin-bottom: 0;
  }
}
.authority .all-members .single-authority-member .part-info span.member-designation {
  font-weight: 400;
  font-size: 17px;
  line-height: 27px;
  color: rgba(92, 97, 114, 0.8);
}
@media (max-width: 1199.98px) {
  .authority .all-members .single-authority-member .part-info span.member-designation {
    font-size: 16px;
    line-height: 26px;
  }
}
@media (max-width: 767.98px) {
  .authority .all-members .single-authority-member .part-info span.member-designation {
    font-size: 15px;
    line-height: 25px;
  }
}
.authority .all-members .row .col-xl-3 {
  display: flex;
  justify-content: center;
}
.authority .all-members .row .col-xl-3:nth-child(2) .single-authority-member .part-info, .authority .all-members .row .col-xl-3:last-child .single-authority-member .part-info {
  background: url("../img/authority/shape-2.png") center center no-repeat;
  background-size: contain;
  padding: 25px 0 41px;
  margin-top: 0;
  margin-bottom: 30px;
}
@media (max-width: 1199.98px) {
  .authority .all-members .row .col-xl-3:nth-child(2) .single-authority-member .part-info, .authority .all-members .row .col-xl-3:last-child .single-authority-member .part-info {
    padding: 19px 0 34px;
  }
}
@media (min-width: 768px) and (max-width: 991.98px) {
  .authority .all-members .row .col-xl-3:nth-child(2) .single-authority-member .part-info, .authority .all-members .row .col-xl-3:last-child .single-authority-member .part-info {
    padding: 24px 0 40px;
  }
}
@media (max-width: 767.98px) {
  .authority .all-members .row .col-xl-3:nth-child(2) .single-authority-member .part-info, .authority .all-members .row .col-xl-3:last-child .single-authority-member .part-info {
    padding: 19px 0 33px;
    margin-bottom: 20px;
  }
}
@media (max-width: 575.98px) {
  .authority .all-members .row .col-xl-3:nth-child(2) .single-authority-member, .authority .all-members .row .col-xl-3:last-child .single-authority-member {
    flex-direction: column;
  }
  .authority .all-members .row .col-xl-3:nth-child(2) .single-authority-member .part-info, .authority .all-members .row .col-xl-3:last-child .single-authority-member .part-info {
    background: url("../img/authority/shape-1.png") center center no-repeat;
    background-size: contain;
    padding: 29px 0 20px;
    margin-top: 20px;
    margin-bottom: 0;
  }
}


.bettor-ranking {
  position: relative;
  overflow: hidden;
}
@media (max-width: 991.98px) {
  .bettor-ranking {
    padding: 80px 0;
  }
}
@media (max-width: 767.98px) {
  .bettor-ranking {
    padding: 60px 0;
  }
}
.bettor-ranking:after {
  display: none;
}
.bettor-ranking .ranking-control {
  margin-bottom: 60px;
}
@media (max-width: 767.98px) {
  .bettor-ranking .ranking-control {
    margin-bottom: 50px;
  }
}
@media (max-width: 575.98px) {
  .bettor-ranking .ranking-control {
    margin-bottom: 40px;
  }
}
@media (max-width: 479.98px) {
  .bettor-ranking .ranking-control {
    margin-bottom: 30px;
  }
}
.bettor-ranking .ranking-control .nav-pills {
  justify-content: center;
  gap: 5px;
}
.bettor-ranking .ranking-control .nav-pills .nav-item .nav-link {
  font-weight: 600;
  font-size: 16px;
  line-height: 50px;
  letter-spacing: 0.01em;
  color: rgba(22, 29, 53, 0.7);
  text-transform: capitalize;
  background: transparent;
  position: relative;
  z-index: 2;
  transition: all 0.3s ease-in;
  height: 50px;
  padding: 0 30px;
}
.bettor-ranking .ranking-control .nav-pills .nav-item .nav-link:after {
  position: absolute;
  content: "";
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  z-index: -1;
  background: linear-gradient(144.14deg, #4D233F -11.44%, #305B9F 123.42%);
  opacity: 0.1;
  transition: all 0.3s ease-in;
}
.bettor-ranking .ranking-control .nav-pills .nav-item .nav-link:before {
  position: absolute;
  content: "";
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  z-index: -1;
  background: linear-gradient(135.89deg, #D03355 -5.11%, #FB7A6B 97.89%);
  opacity: 0;
  transition: all 0.3s ease-in;
}
@media (max-width: 991.98px) {
  .bettor-ranking .ranking-control .nav-pills .nav-item .nav-link {
    line-height: 45px;
    height: 45px;
    padding: 0 25px;
  }
}
@media (max-width: 767.98px) {
  .bettor-ranking .ranking-control .nav-pills .nav-item .nav-link {
    line-height: 40px;
    height: 40px;
    padding: 0 25px;
    font-size: 15px;
  }
}
.bettor-ranking .ranking-control .nav-pills .nav-item .nav-link.active {
  color: #fff;
  box-shadow: 0px 9px 37px rgba(0, 0, 0, 0.2);
}
.bettor-ranking .ranking-control .nav-pills .nav-item .nav-link.active:after {
  opacity: 0;
}
.bettor-ranking .ranking-control .nav-pills .nav-item .nav-link.active:before {
  opacity: 1;
}
.bettor-ranking .ranking-control .nav-pills .nav-item:first-child .nav-link, .bettor-ranking .ranking-control .nav-pills .nav-item:first-child .nav-link:after, .bettor-ranking .ranking-control .nav-pills .nav-item:first-child .nav-link:before {
  border-radius: 50px 0 0 50px;
}
.bettor-ranking .ranking-control .nav-pills .nav-item:last-child .nav-link, .bettor-ranking .ranking-control .nav-pills .nav-item:last-child .nav-link:after, .bettor-ranking .ranking-control .nav-pills .nav-item:last-child .nav-link:before {
  border-radius: 0 50px 50px 0;
}
.bettor-ranking .ran-cont {
  position: relative;
}
.bettor-ranking .ran-cont:after {
  position: absolute;
  content: "";
  top: 0;
  border-bottom: 1px solid rgba(22, 29, 53, 0.2);
  width: 99999px;
  left: 50%;
  transform: translateX(-50%);
  height: 1px;
}
@media (max-width: 991.98px) {
  .bettor-ranking .ran-cont:after {
    display: none;
  }
}
.bettor-ranking .ran-cont:before {
  position: absolute;
  content: "";
  bottom: 0;
  border-bottom: 1px solid rgba(22, 29, 53, 0.2);
  width: 99999px;
  left: 50%;
  transform: translateX(-50%);
  height: 1px;
}
@media (max-width: 991.98px) {
  .bettor-ranking .ran-cont:before {
    display: none;
  }
}
.bettor-ranking .all-members {
  position: relative;
}
.bettor-ranking .all-members:after {
  position: absolute;
  content: "";
  top: 50%;
  border-bottom: 1px solid rgba(22, 29, 53, 0.2);
  width: 99999px;
  left: 50%;
  transform: translateX(-50%);
  height: 1px;
}
@media (max-width: 991.98px) {
  .bettor-ranking .all-members:after {
    display: none;
  }
}
@media (max-width: 767.98px) {
  .bettor-ranking .all-members .single-authority-member .part-info {
    padding: 33px 0 19px;
  }
}
.bettor-ranking .all-members .row .col-xl-3:nth-child(4n+2) {
  border-right: 1px solid rgba(22, 29, 53, 0.2);
  border-left: 1px solid rgba(22, 29, 53, 0.2);
}
@media (max-width: 991.98px) {
  .bettor-ranking .all-members .row .col-xl-3:nth-child(4n+2) {
    border: none;
  }
}
.bettor-ranking .all-members .row .col-xl-3:nth-child(4n+3) {
  border-right: 1px solid rgba(22, 29, 53, 0.2);
}
@media (max-width: 991.98px) {
  .bettor-ranking .all-members .row .col-xl-3:nth-child(4n+3) {
    border: none;
  }
}
.bettor-ranking .all-members .row .col-xl-3:nth-child(2n+2) .single-authority-member .part-info {
  background: url("../img/authority/shape-2.png") center center no-repeat;
  background-size: contain;
  padding: 25px 0 41px;
  margin-top: 0;
  margin-bottom: 30px;
}
@media (max-width: 1199.98px) {
  .bettor-ranking .all-members .row .col-xl-3:nth-child(2n+2) .single-authority-member .part-info {
    padding: 19px 0 34px;
    margin-bottom: 30px;
  }
}
@media (min-width: 768px) and (max-width: 991.98px) {
  .bettor-ranking .all-members .row .col-xl-3:nth-child(2n+2) .single-authority-member .part-info {
    padding: 24px 0 40px;
  }
}
@media (max-width: 767.98px) {
  .bettor-ranking .all-members .row .col-xl-3:nth-child(2n+2) .single-authority-member .part-info {
    padding: 19px 0 33px;
    margin-bottom: 20px;
  }
}
@media (max-width: 575.98px) {
  .bettor-ranking .all-members .row .col-xl-3:nth-child(2n+2) .single-authority-member {
    flex-direction: column-reverse;
  }
  .bettor-ranking .all-members .row .col-xl-3:nth-child(2n+2) .single-authority-member .part-info {
    background: url("../img/authority/shape-1.png") center center no-repeat;
    background-size: contain;
    padding: 33px 0 19px;
    margin-top: 20px;
    margin-bottom: 0;
  }
}
.bettor-ranking .all-members .row .col-xl-3 .single-authority-member {
  margin: 50px 0;
}
@media (max-width: 1199.98px) {
  .bettor-ranking .all-members .row .col-xl-3 .single-authority-member {
    margin: 40px 0;
  }
}
@media (max-width: 991.98px) {
  .bettor-ranking .all-members .row .col-xl-3 .single-authority-member {
    margin: 0;
  }
}
@media (max-width: 479.98px) {
  .bettor-ranking .all-members .row .col-xl-3 .single-authority-member {
    margin-bottom: -18px;
  }
}
.bettor-ranking .all-members .row .col-xl-3 .single-authority-member .part-info span.member-designation {
  font-weight: 500;
  font-size: 18px;
  line-height: 28px;
  letter-spacing: 0.5px;
}
@media (max-width: 1199.98px) {
  .bettor-ranking .all-members .row .col-xl-3 .single-authority-member .part-info span.member-designation {
    font-size: 16px;
    line-height: 26px;
  }
}
.bettor-ranking .all-members .row .col-xl-3 .single-authority-member .part-info span.member-designation span.winning-number {
  display: inline-block;
  color: #4D8E53;
}
.bettor-ranking .all-members .row .col-xl-3 .single-authority-member .part-info span.member-designation span.losing-number {
  display: inline-block;
  -webkit-text-fill-color: transparent;
  -webkit-background-clip: text;
  background-image: linear-gradient(135.89deg, #D03355 -5.11%, #FB7A6B 97.89%);
  font-weight: 600;
}
.bettor-ranking .all-members .row .col-xl-3 .single-authority-member .part-info span.member-designation span.prc {
  display: inline-block;
  opacity: 0.7;
}
.bettor-ranking .all-members .row .col-xl-3 .row .col-xl-3 {
  display: flex;
  justify-content: center;
}
.bettor-ranking .all-members .row .col-xl-3 .row .col-xl-3:nth-child(2n+2) .single-authority-member .part-info {
  background: url("../img/authority/shape-2.png") center center no-repeat;
  background-size: contain;
  padding: 25px 0 41px;
  margin-top: 0;
  margin-bottom: 30px;
}
@media (max-width: 1199.98px) {
  .bettor-ranking .all-members .row .col-xl-3 .row .col-xl-3:nth-child(2n+2) .single-authority-member .part-info {
    padding: 19px 0 34px;
  }
}
@media (min-width: 768px) and (max-width: 991.98px) {
  .bettor-ranking .all-members .row .col-xl-3 .row .col-xl-3:nth-child(2n+2) .single-authority-member .part-info {
    padding: 24px 0 40px;
  }
}
@media (max-width: 767.98px) {
  .bettor-ranking .all-members .row .col-xl-3 .row .col-xl-3:nth-child(2n+2) .single-authority-member .part-info {
    padding: 19px 0 33px;
    margin-bottom: 20px;
  }
}
@media (max-width: 575.98px) {
  .bettor-ranking .all-members .row .col-xl-3 .row .col-xl-3:nth-child(2n+2) .single-authority-member {
    flex-direction: column-reverse;
  }
  .bettor-ranking .all-members .row .col-xl-3 .row .col-xl-3:nth-child(2n+2) .single-authority-member .part-info {
    background: url("../img/authority/shape-1.png") center center no-repeat;
    background-size: contain;
    padding: 29px 0 20px;
    margin-top: 20px;
    margin-bottom: 0;
  }
}
.bettor-ranking .sports-body {
  margin-top: 80px;
  padding: 40px;
  padding-top: 0;
  box-shadow: 0px 4px 25px rgba(0, 0, 0, 0.1);
  border-radius: 15px;
}
@media (max-width: 1399.98px) {
  .bettor-ranking .sports-body {
    padding: 30px;
    padding-top: 0;
  }
}
@media (max-width: 1199.98px) {
  .bettor-ranking .sports-body {
    border-radius: 0;
    overflow: scroll;
  }
  .bettor-ranking .sports-body::-webkit-scrollbar {
    width: 0px !important;
    height: 6px;
  }
}
@media (max-width: 991.98px) {
  .bettor-ranking .sports-body {
    margin-top: 60px;
  }
}
@media (max-width: 767.98px) {
  .bettor-ranking .sports-body {
    margin-top: 50px;
  }
}
@media (max-width: 575.98px) {
  .bettor-ranking .sports-body {
    margin-top: 40px;
  }
}
@media (max-width: 479.98px) {
  .bettor-ranking .sports-body {
    padding: 20px;
    padding-top: 0;
    margin-top: 49px;
  }
}
@media (max-width: 1199.98px) {
  .bettor-ranking .sports-body .playing-sports-all {
    width: 1056px;
  }
}
@media (max-width: 991.98px) {
  .bettor-ranking .sports-body .playing-sports-all {
    width: 984px;
  }
}
.bettor-ranking .sports-body .playing-sports-all .single-tournament .tournament-title {
  padding: 40px 0;
  position: relative;
  z-index: 2;
}
@media (max-width: 1199.98px) {
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .tournament-title {
    font-size: 18px;
    line-height: 28px;
  }
}
@media (max-width: 991.98px) {
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .tournament-title {
    padding: 30px 0;
  }
}
@media (max-width: 479.98px) {
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .tournament-title {
    font-size: 16px;
    line-height: 26px;
    margin-bottom: 0;
  }
}
.bettor-ranking .sports-body .playing-sports-all .single-tournament .tournament-title:after {
  position: absolute;
  content: "";
  left: 0;
  top: 50%;
  transform: translateY(-50%);
  width: 100%;
  height: 2px;
  background: url("../img/playing-bet/shape/line-shape-1.png") left top repeat-x;
  background-position: 1px;
  z-index: -1;
}
@media (max-width: 479.98px) {
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .tournament-title:after {
    display: none;
  }
}
.bettor-ranking .sports-body .playing-sports-all .single-tournament .tournament-title span.title-text {
  background: #fff;
  padding-right: 30px;
}
@media (max-width: 479.98px) {
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .tournament-title span.title-text {
    padding-right: 0;
  }
}
.bettor-ranking .sports-body .playing-sports-all .single-tournament .tournament-title span.match-quantity {
  float: right;
  background: #fff;
  padding-left: 30px;
}
@media (max-width: 479.98px) {
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .tournament-title span.match-quantity {
    padding-left: 0;
  }
}
.bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match {
  display: flex;
  justify-content: space-between;
  border: 1px solid rgba(22, 29, 53, 0.2);
  border-radius: 10px;
  padding: 10px 45px 10px 30px;
  align-items: center;
  margin-bottom: 20px;
}
@media (max-width: 1399.98px) {
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match {
    padding: 10px 30px 10px 30px;
  }
}
@media (max-width: 1199.98px) {
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match {
    padding: 10px 25px 10px 25px;
  }
}
@media (max-width: 991.98px) {
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match {
    flex-wrap: wrap;
    padding: 15px;
    justify-content: flex-start;
    margin-bottom: 15px;
    -moz-column-gap: 35px;
         column-gap: 35px;
  }
}
@media (max-width: 479.98px) {
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match {
    padding: 15px;
    justify-content: space-between;
    padding-top: 10px;
  }
}
.bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:last-child {
  margin-bottom: 0;
}
.bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .flag-img, .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .event, .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .b-slip, .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .bet-type, .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .bet-amount, .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .b-odd,
.bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .date-n-time, .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .status {
  position: relative;
}
.bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .flag-img:after, .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .event:after, .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .b-slip:after, .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .bet-type:after, .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .bet-amount:after, .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .b-odd:after,
.bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .date-n-time:after, .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .status:after {
  content: "Country";
  font-weight: 600;
  font-size: 17px;
  line-height: 19px;
  color: #5C6172;
  letter-spacing: 0.02em;
  position: absolute;
  top: -60px;
  background: #fff;
  z-index: 2;
  padding: 0 10px;
  left: -10px;
}
@media (max-width: 991.98px) {
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .flag-img:after, .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .event:after, .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .b-slip:after, .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .bet-type:after, .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .bet-amount:after, .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .b-odd:after,
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .date-n-time:after, .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .status:after {
    top: -56px;
  }
}
@media (max-width: 767.98px) {
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .flag-img:after, .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .event:after, .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .b-slip:after, .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .bet-type:after, .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .bet-amount:after, .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .b-odd:after,
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .date-n-time:after, .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .status:after {
    font-size: 16px;
    line-height: 18px;
  }
}
@media (max-width: 479.98px) {
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .flag-img:after, .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .event:after, .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .b-slip:after, .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .bet-type:after, .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .bet-amount:after, .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .b-odd:after,
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .date-n-time:after, .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .status:after {
    top: -50px;
  }
}
.bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .event:after {
  content: "Event";
  top: -66px;
}
@media (max-width: 1399.98px) {
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .event:after {
    top: -61px;
  }
}
@media (max-width: 991.98px) {
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .event:after {
    top: -57px;
  }
}
@media (max-width: 479.98px) {
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .event:after {
    top: -50px;
  }
}
.bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .b-slip:after {
  content: "Bet Slip";
  top: -77px;
}
@media (max-width: 1399.98px) {
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .b-slip:after {
    top: -72px;
  }
}
@media (max-width: 991.98px) {
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .b-slip:after {
    top: -66px;
  }
}
@media (max-width: 479.98px) {
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .b-slip:after {
    top: -60px;
  }
}
.bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .bet-type:after {
  content: "Type";
  top: -77px;
}
@media (max-width: 1399.98px) {
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .bet-type:after {
    top: -72px;
  }
}
@media (max-width: 991.98px) {
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .bet-type:after {
    top: -66px;
  }
}
@media (max-width: 479.98px) {
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .bet-type:after {
    top: -60px;
  }
}
.bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .bet-amount:after {
  content: "Bet";
  top: -77px;
}
@media (max-width: 1399.98px) {
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .bet-amount:after {
    top: -72px;
  }
}
@media (max-width: 991.98px) {
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .bet-amount:after {
    top: -66px;
  }
}
@media (max-width: 479.98px) {
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .bet-amount:after {
    top: -60px;
  }
}
.bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .b-odd:after {
  content: "Odd";
  top: -77px;
}
@media (max-width: 1399.98px) {
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .b-odd:after {
    top: -72px;
  }
}
@media (max-width: 991.98px) {
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .b-odd:after {
    top: -66px;
  }
}
@media (max-width: 479.98px) {
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .b-odd:after {
    top: -60px;
  }
}
.bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .date-n-time:after {
  content: "Date";
  top: -69px;
}
@media (max-width: 1399.98px) {
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .date-n-time:after {
    top: -64px;
  }
}
@media (max-width: 991.98px) {
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .date-n-time:after {
    top: -57px;
  }
}
@media (max-width: 479.98px) {
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .date-n-time:after {
    top: -51px;
  }
}
.bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .status:after {
  content: "Status";
  top: -77px;
}
@media (max-width: 1399.98px) {
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .status:after {
    top: -72px;
  }
}
@media (max-width: 991.98px) {
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .status:after {
    top: -66px;
  }
}
@media (max-width: 479.98px) {
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match:first-child .status:after {
    top: -60px;
  }
}
.bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match .flag-img {
  height: 60px;
}
@media (max-width: 1399.98px) {
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match .flag-img {
    height: 50px;
  }
}
@media (max-width: 991.98px) {
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match .flag-img {
    height: 45px;
  }
}
.bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match .flag-img img {
  height: 100%;
  width: auto;
  border-radius: 50%;
}
.bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match .event .part-team {
  display: flex;
  gap: 30px;
}
.bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match .event .part-team .s-team {
  display: flex;
  flex-direction: row;
  align-items: center;
  gap: 10px;
}
.bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match .event .part-team .s-team:first-child {
  position: relative;
}
.bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match .event .part-team .s-team:first-child:after {
  position: absolute;
  content: "";
  right: -20px;
  height: 1px;
  width: 10px;
  background: linear-gradient(144.14deg, #4D233F -11.44%, #305B9F 123.42%);
  opacity: 0.5;
}
.bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match .event .part-team .s-team img.team-icon {
  height: 22px;
  width: auto;
}
.bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match .event .part-team .s-team span.team-name {
  font-weight: 600;
  font-size: 14px;
  line-height: 24px;
  letter-spacing: 0.01em;
  -webkit-text-fill-color: transparent;
  -webkit-background-clip: text;
  background-image: linear-gradient(144.14deg, #4D233F -11.44%, #305B9F 123.42%);
  opacity: 0.8;
}
.bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match .event .event-name {
  font-weight: 500;
  font-size: 14px;
  line-height: 24px;
  color: rgba(92, 97, 114, 0.5);
  display: block;
  margin-bottom: -6px;
  margin-top: 7px;
}
@media (max-width: 991.98px) {
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match .event .event-name {
    margin-top: 2px;
  }
}
.bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match .b-slip span.slip-number, .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match .bet-type span.text,
.bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match .bet-amount span.text, .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match .b-odd span.text {
  font-weight: 600;
  font-size: 16px;
  line-height: 26px;
  letter-spacing: 0.05em;
  -webkit-text-fill-color: transparent;
  -webkit-background-clip: text;
  background-image: linear-gradient(144.14deg, #4D233F -11.44%, #305B9F 123.42%);
}
@media (max-width: 991.98px) {
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match .b-slip span.slip-number, .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match .bet-type span.text,
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match .bet-amount span.text, .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match .b-odd span.text {
    font-size: 15px;
    line-height: 25px;
  }
}
.bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match .date-n-time {
  margin: -6px 0 -7px;
}
.bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match .date-n-time span {
  display: block;
  font-weight: 600;
  font-size: 14px;
  line-height: 24px;
  text-align: center;
  letter-spacing: 0.02em;
  text-transform: uppercase;
}
.bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match .date-n-time span.date {
  color: rgba(92, 97, 114, 0.5);
  margin-bottom: -4px;
}
.bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match .date-n-time span.time {
  color: #4D8E53;
}
.bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match .status span {
  display: inline-block;
  font-weight: 600;
  font-size: 16px;
  line-height: 26px;
  letter-spacing: 0.05em;
}
.bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match .status span.lost {
  -webkit-text-fill-color: transparent;
  -webkit-background-clip: text;
  background-image: linear-gradient(135.89deg, #D03355 -5.11%, #FB7A6B 97.89%);
}
.bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match .status span.win {
  color: #4D8E53;
}
.bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match .profit span.text {
  font-weight: 600;
  font-size: 16px;
  line-height: 26px;
  letter-spacing: 0.05em;
  -webkit-text-fill-color: transparent;
  -webkit-background-clip: text;
  background-image: linear-gradient(144.14deg, #4D233F -11.44%, #305B9F 123.42%);
}
@media (max-width: 991.98px) {
  .bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match .profit span.text {
    font-size: 15px;
    line-height: 25px;
  }
}
.bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match .profit span.text.lost {
  position: relative;
}
.bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match .profit span.text.lost:after {
  position: absolute;
  content: "";
  left: 0;
  top: 50%;
  width: 100%;
  height: 1px;
  background: linear-gradient(144.14deg, #4D233F -11.44%, #305B9F 123.42%);
}
.bettor-ranking .sports-body .playing-sports-all .single-tournament .all-tournament-match .single-t-match .profit span.text.win {
  background: unset;
  -webkit-text-fill-color: unset;
  -webkit-background-clip: unset;
  color: #4D8E53;
}
.bettor-ranking .sports-body .playing-sports-all.no-tabs-here .single-tournament {
  margin-bottom: 30px;
}
.bettor-ranking .sports-body .playing-sports-all.no-tabs-here .single-tournament:last-child {
  margin-bottom: 0;
}/*# sourceMappingURL=style.css.map */


.bettor-ranking .all-members .row .col-xl-3:nth-child(4n+2) {
     border-right: 0px solid rgba(22, 29, 53, 0.2) !important; 
     border-left: 0px solid rgba(22, 29, 53, 0.2) !important; 
}

.bettor-ranking .all-members .row .col-xl-3:nth-child(4n+3) {
     border-right: 0px solid rgba(22, 29, 53, 0.2) !important; 
}


.bettor-ranking .all-members:after {
    border-bottom: 0px solid rgba(22, 29, 53, 0.2) !important; 
}
.bettor-ranking .all-members .row .col-xl-3:nth-child(2n+2) .single-authority-member .part-info, .authority .all-members .row .col-xl-3:last-child .single-authority-member .part-info ,.authority .all-members .single-authority-member .part-info{
    background: url(https://www.playbooksports.com/sdexperts/assets/img/authority/shape-1.png) center center no-repeat !important;
    
    background-size: contain !important;
    padding: 42px 0 25px !important;
    display: inline-block !important;
    width: 270px !important;
    text-align: center !important;
    margin-top: 0px !important;
}
.bettor-ranking .all-members .row .col-xl-3 .single-authority-member {
    margin: 0px 0 !important;
}
.part-pic {
    width: 125px;
    height: 125px;
    border-radius: 50%;
    overflow: hidden;
    margin-right: 20px;
}
@media (max-width: 575.98px) {
    .bettor-ranking .all-members .row .col-xl-3:nth-child(2n+2) .single-authority-member {
         flex-direction: column;
    }

}

.prd-breadcrumb {
  /* background-image: url("../img/breadcrumb/breadcrumb-bg.png");
  background-color: #161D35;
  background-position: center center;
  background-repeat: no-repeat;
  background-size: cover;
  position: relative; */
}
.prd-breadcrumb .brd-content {
  padding: 0px 0px 20px;
    margin-top: 50px;
    margin-bottom: 50px;
  text-align: center;
  position: relative;
  z-index: 2;
}
@media (max-width: 1399.98px) {
  .prd-breadcrumb .brd-content {
    padding: 90px 0px 80px;
    margin-top: 100px;
  }
}
@media (max-width: 1199.98px) {
  .prd-breadcrumb .brd-content {
    padding: 80px 0px 70px;
    margin-top: 98px;
  }
}
@media (max-width: 991.98px) {
  .prd-breadcrumb .brd-content {
    padding: 60px 0px 60px;
    margin-top: 0;
  }
}
@media (max-width: 767.98px) {
  .prd-breadcrumb .brd-content {
    padding: 0px 0px 20px;
  }
}
@media (max-width: 479.98px) {
  .prd-breadcrumb .brd-content {
    padding-top: 0px;
  }
}
.prd-breadcrumb .brd-content:after {
  position: absolute;
  content: "";
  left: 50%;
  top: 50%;
  transform: translateX(-50%) translateY(-50%);
  background: url("../img/breadcrumb/bg-shadow.png") center center no-repeat;
  background-size: contain;
  height: 100%;
  width: 100%;
  z-index: -1;
}
.prd-breadcrumb .brd-content span.sub-title {
  color: #fff;
  font-weight: 600;
  font-size: 20px;
  line-height: 30px;
  letter-spacing: 0.06em;
  text-transform: uppercase;
  margin-bottom: 13px;
  display: table;
  left: 50%;
  transform: translateX(-50%);
  position: relative;
  margin-top: -8px;
}
@media (max-width: 1399.98px) {
  .prd-breadcrumb .brd-content span.sub-title {
    font-size: 18px;
    line-height: 28px;
    margin-top: -7px;
  }
}
@media (max-width: 767.98px) {
  .prd-breadcrumb .brd-content span.sub-title {
    font-size: 16px;
    line-height: 26px;
    margin-bottom: 8px;
  }
}
.prd-breadcrumb .brd-content h2.title {
  font-weight: 700;
  font-size: 46px;
  line-height: 56px;
  letter-spacing: 0.03em;
  color: #FFFFFF;
  position: relative;
  padding-bottom: 44px;
  margin-bottom: 0;
}
@media (max-width: 1399.98px) {
  .prd-breadcrumb .brd-content h2.title {
    font-size: 42px;
    line-height: 52px;
  }
}
@media (max-width: 1199.98px) {
  .prd-breadcrumb .brd-content h2.title {
    font-size: 38px;
    line-height: 48px;
  }
}
@media (max-width: 991.98px) {
  .prd-breadcrumb .brd-content h2.title {
    font-size: 34px;
    line-height: 44px;
  }
}
@media (max-width: 767.98px) {
  .prd-breadcrumb .brd-content h2.title {
    font-size: 30px;
    line-height: 40px;
    padding-bottom: 34px;
  }
}
@media (max-width: 575.98px) {
  .prd-breadcrumb .brd-content h2.title {
    font-size: 26px;
    line-height: 36px;
  }
}
@media (max-width: 479.98px) {
  .prd-breadcrumb .brd-content h2.title {
    font-size: 22px;
    line-height: 32px;
    padding-bottom: 3px;
  }
}
.prd-breadcrumb .brd-content h2.title:after {
  content: "";
  height: 26px;
  width: 153px;
  background: url("../img/breadcrumb/line.png") left center no-repeat;
  background-size: contain;
  position: absolute;
  bottom: 0;
  left: 50%;
  transform: translateX(-50%);
}
@media (max-width: 1399.98px) {
  .prd-breadcrumb .brd-content h2.title:after {
    height: 24px;
    width: 133px;
  }
}
@media (max-width: 991.98px) {
  .prd-breadcrumb .brd-content h2.title:after {
    height: 21px;
    width: 120px;
  }
}
@media (max-width: 479.98px) {
  .prd-breadcrumb .brd-content h2.title:after {
    display: none;
  }
}
.prd-breadcrumb .brd-content .page-direction {
  background: linear-gradient(144.14deg, #4D233F -11.44%, #305B9F 123.42%);
  display: inline-block;
  padding: 12px 25px 11px;
  border-radius: 50px;
  position: absolute;
  border: 8px solid #fff;
  bottom: 0;
  left: 50%;
  transform: translateX(-50%) translateY(50%);
}
@media (max-width: 991.98px) {
  .prd-breadcrumb .brd-content .page-direction {
    padding: 10px 25px 9px;
  }
}
@media (max-width: 575.98px) {
  .prd-breadcrumb .brd-content .page-direction {
    padding: 8px 25px 7px;
    border-width: 4px;
  }
}
.prd-breadcrumb .brd-content .page-direction:after {
  position: absolute;
  content: "";
  left: -4px;
  top: -4px;
  right: -4px;
  bottom: -4px;
  border-radius: 50px;
  border: 1px solid rgba(34, 42, 75, 0.4);
}
.prd-breadcrumb .brd-content .page-direction ul {
  display: flex;
  justify-content: center;
  gap: 10px;
  white-space: nowrap;
}
.prd-breadcrumb .brd-content .page-direction ul li {
  text-transform: uppercase;
  font-size: 14px;
  display: flex;
  align-items: center;
  gap: 8px;
}
@media (max-width: 991.98px) {
  .prd-breadcrumb .brd-content .page-direction ul li {
    font-size: 13px;
  }
}
.prd-breadcrumb .brd-content .page-direction ul li:first-child span.icon {
  font-size: 12.5px;
  -webkit-text-fill-color: transparent;
  -webkit-background-clip: text;
  background-image: linear-gradient(108.99deg, #FF5176 -21.01%, #FB7A6B 45.45%);
}
.prd-breadcrumb .brd-content .page-direction ul li span {
  color: #fff;
}
.prd-breadcrumb .brd-content .page-direction ul li span.icon {
  font-size: 13px;
}
.prd-breadcrumb .brd-content .page-direction ul li span.text {
  font-weight: 500;
  letter-spacing: 0.03em;
}
.prd-breadcrumb .brd-shape {
  position: absolute;
  overflow: hidden;
  left: 0;
  width: 100%;
  height: 100%;
  bottom: 0;
}
@media (max-width: 575.98px) {
  .prd-breadcrumb .brd-shape {
    display: none;
  }
}
.prd-breadcrumb .brd-shape .brd-img {
  position: absolute;
  bottom: 0;
  z-index: 2;
}
.prd-breadcrumb .brd-shape .brd-img.brd-img-1 {
  left: 0;
}
.prd-breadcrumb .brd-shape .brd-img.brd-img-1:after {
  position: absolute;
  content: "";
  width: 455px;
  height: 455px;
  left: -145px;
  bottom: -211px;
  background: #29589A;
  opacity: 0.6;
  filter: blur(100px);
  z-index: -1;
}
.prd-breadcrumb .brd-shape .brd-img.brd-img-1 img {
  width: 359px;
}
@media (max-width: 1199.98px) {
  .prd-breadcrumb .brd-shape .brd-img.brd-img-1 img {
    width: 259px;
  }
}
@media (max-width: 991.98px) {
  .prd-breadcrumb .brd-shape .brd-img.brd-img-1 img {
    width: 189px;
  }
}
@media (max-width: 767.98px) {
  .prd-breadcrumb .brd-shape .brd-img.brd-img-1 img {
    width: 149px;
  }
}
.prd-breadcrumb .brd-shape .brd-img.brd-img-2 {
  right: 0;
}
.prd-breadcrumb .brd-shape .brd-img.brd-img-2:after {
  position: absolute;
  content: "";
  width: 392px;
  height: 411px;
  right: -75px;
  top: -244px;
  background: #FB355E;
  opacity: 0.3;
  filter: blur(100px);
  z-index: -1;
}
.prd-breadcrumb .brd-shape .brd-img.brd-img-2 img {
  width: 451px;
}
@media (max-width: 1199.98px) {
  .prd-breadcrumb .brd-shape .brd-img.brd-img-2 img {
    width: 351px;
  }
}
@media (max-width: 991.98px) {
  .prd-breadcrumb .brd-shape .brd-img.brd-img-2 img {
    width: 251px;
  }
}
@media (max-width: 767.98px) {
  .prd-breadcrumb .brd-shape .brd-img.brd-img-2 img {
    width: 211px;
  }
}
</style>

{{-- <link rel="stylesheet" href="https://www.playbooksports.com/sdexperts/assets/css/style.css"> --}}

<link rel="stylesheet" href="https://www.playbooksports.com/sdexperts/assets/css/animate.css">
<link rel="stylesheet" href="https://www.playbooksports.com/sdexperts/assets/css/animate.min.css">
<div id="winloss" style="margin-top:50px;">
	<div class="row justify-content-center">
	            <div class="container" style="padding-left: 0px;    padding-right: 0px;">
					<div class="section-title" style="background: #001E5F; border: 3px solid #FF4500; border-radius: 30px;    margin-bottom: 30px;">
						<div class="container" style="background-color: white;">
							<div class="row" style="align-items: center;justify-content: center;">
								<div class="col-md-5">
									<div>
										<h2 style="background-color: white; margin-top: 20px; padding: 20px; text-align: center;">
											RESULTS
										</h2>
									</div>
								</div>
								<div class="col-md-2">
									<div>
										<img src="{{ asset('img/SportsData_NFL.png') }}" alt="Performance Image" style="display: inline-block; vertical-align: middle;">
									</div>
								</div>
								<div class="col-md-5">
									<div style="">
										<h2 style="background-color: white; margin-top: 20px; padding: 20px; text-align: center;">
											CENTER
										</h2>
									</div>
								</div>
							</div>
					</div>
				</div>
	</div>
</div>

   <div class="container win_loss desktop" style="height: 300px;padding: 20px 0px;">
      <div class="row justify-content-center">
         <div class="col-sm-6 col-xl-6 col-lg-6 col-md-6" style="margin-bottom: 44px ;">
            <div class="container_score1">
				<div class="title_top" style="      display: flex;      flex-direction: row;      width: 100%;      justify-content: space-around;   padding-bottom: 25px;   ">
					<div class="row_score performance_height" style="height: 50px;">
						<div class="col col-heading">
							<h2 id="" style="text-align: center;font-weight: bold;">SDXperts {{ $sdxrecordDate }}</h2>
						</div>
					</div>
					<div class="row_score performance_height" style="height: 50px;">
						<div class="col col-heading">
							<h2 id="" style="text-align: center;font-weight: bold;"><a href="/alltime"  style="color:white !important;" >View All</a></h2>
						</div>
					</div>
				</div>
				<div style="      display: flex;      flex-direction: row;      width: 100%;      gap: 15px;      ">
					<div class="row_score" style="height: 139px;width: 30%;">
						<div class="col col-heading">
							<h1> Wins </h1>
						</div>
						<div class="col col-display" id="scoreHome_x" style="width: 58%;padding: 25px  0px;margin-top: 9px;    font-family: Poppins !important;    font-size: 40px !important;">{{ $sdxwinCounts }}</div>
					</div>
					<div class="row_score" style="height: 139px;width: 30%;">
						<div class="col col-heading">
							<h1> Loss </h1>
						</div>
						<div class="col col-display" id="scoreGuest_x" style="width: 58%;padding: 25px  0px;margin-top: 9px; font-family: Poppins !important;    font-size: 40px !important;">{{ $sdxlossCounts }}</div>
					</div>
					<div class="row_score" style="height: 139px;width: 40%;">
						<div class="col col-display profit_text" id="scoreGuest_x" style="width: 100%;padding: 22px 0px;margin-top: 9px;font-size: 28px;border-color: gray;    font-family: Times New Roman;">Y'Day Profit<br>{{ $sdxprofit }}</div>
					</div>
				</div>
			</div>
         </div>
		 <div class="col-sm-6 col-xl-6 col-lg-6 col-md-6" style="margin-bottom: 44px ;">
		 	<div class="container_score1">
				<div  class="title_top" style="      display: flex;      flex-direction: row;      width: 100%;      justify-content: space-around;   padding-bottom: 25px;   ">
					<div class="row_score performance_height" style="height: 50px;">
						<div class="col col-heading">
							<h2 id="" style="text-align: center;font-weight: bold;">2 Mins Reports {{ $twominrecordDate }}</h2>
						</div>
					</div>
					<div class="row_score performance_height" style="height: 50px;">
						<div class="col col-heading">
							<h2 id="" style="text-align: center;font-weight: bold;"><a href="/alltime"  style="color:white !important;" >View All</a></h2>
						</div>
					</div>
				</div>
				<div style="      display: flex;      flex-direction: row;      width: 100%;      gap: 15px;      ">
					<div class="row_score" style="height: 139px;width: 30%;">
						<div class="col col-heading">
							<h1> Wins </h1>
						</div>
						<div class="col col-display" id="scoreHome_x" style="width: 58%;padding: 25px  0px;margin-top: 9px; font-family: Poppins !important;    font-size: 40px !important;">{{ $twominwinCount }}</div>
					</div>
					<div class="row_score" style="height: 139px;width: 30%;">
						<div class="col col-heading">
							<h1> Loss </h1>
						</div>
						<div class="col col-display" id="scoreGuest_x" style="width: 58%;padding: 25px  0px;margin-top: 9px; font-family: Poppins !important;    font-size: 40px !important;">{{ $twominlossCount }}</div>
					</div>
					<div class="row_score" style="height: 139px;width: 40%;">
						<div class="col col-display profit_text" id="scoreGuest_x" style="width: 100%;padding: 22px 0px;margin-top: 9px;font-size: 28px;border-color: gray;    font-family: Times New Roman;">Y'Day Profit<br>{{ $twominprofit }}</div>
					</div>
				</div>
			</div>
         </div>
      </div>
   </div>

   <div class="container win_loss desktop" style=" height: 300px; padding: 20px 0px; ">
      <div class="row justify-content-center">
         
	  	<div class="col-sm-6 col-xl-6 col-lg-6 col-md-6" style="margin-bottom: 44px ;" >
	  		<div class="container_score1">
				<div  class="title_top" style="      display: flex;      flex-direction: row;      width: 100%;      justify-content: space-around; padding-bottom: 25px;     ">
					<div class="row_score performance_height" style="height: 50px;">
						<div class="col col-heading">
							<h2 id="" style="text-align: center;font-weight: bold;">Marquee {{ $formattedRecordDate_per }}</h2>
						</div>
					</div>
					<div class="row_score performance_height" style="height: 50px;">
						<div class="col col-heading">
							<h2 id="" style="text-align: center;font-weight: bold;"><a href="/alltime"  style="color:white !important;" >View All</a></h2>
						</div>
					</div>
				</div>
				<div style="      display: flex;      flex-direction: row;      width: 100%;      gap: 15px;      ">
					<div class="row_score" style="height: 139px;width: 30%;">
						<div class="col col-heading">
							<h1> Wins </h1>
						</div>
						<div class="col col-display" id="scoreHome_x" style="width: 58%;padding: 25px  0px;margin-top: 9px; font-family: Poppins !important;    font-size: 40px !important;">{{ $winCount_per }}</div>
					</div>
					<div class="row_score" style="height: 139px;width: 30%;">
						<div class="col col-heading">
							<h1> Loss </h1>
						</div>
						<div class="col col-display" id="scoreGuest_x" style="width: 58%;padding: 25px  0px;margin-top: 9px; font-family: Poppins !important;    font-size: 40px !important;">{{ $lossCount_per }}</div>
					</div>
					<div class="row_score" style="height: 139px;width: 40%;">
						<div class="col col-display profit_text" id="scoreGuest_x" style="width: 100%;padding: 22px 0px;margin-top: 9px;font-size: 28px;border-color: gray;    font-family: Times New Roman;">Y'Day Profit<br>{{ $profit_per }}</div>
					</div>
				</div>
			</div>
			
         	</div>
         <div class="col-sm-6 col-xl-6 col-lg-6 col-md-6" style="margin-bottom: 44px ;">
		 	<div class="container_score1">
				<div  class="title_top" style="      display: flex;      flex-direction: row;      width: 100%;      justify-content: space-around;  padding-bottom: 25px;    ">
					<div class="row_score performance_height" style="height: 50px;">
						<div class="col col-heading">
							<h2 id="" style="text-align: center;font-weight: bold;">4 Square FB {{ $fourcorerecordDate }}</h2>
						</div>
					</div>
					<div class="row_score performance_height" style="height: 50px;">
						<div class="col col-heading">
							<h2 id="" style="text-align: center;font-weight: bold;"><a href="/alltime"  style="color:white !important;" >View All</a></h2>
						</div>
					</div>
				</div>
				<div style="      display: flex;      flex-direction: row;      width: 100%;      gap: 15px;      ">
					<div class="row_score" style="height: 139px;width: 30%;">
						<div class="col col-heading">
							<h1> Wins </h1>
						</div>
						<div class="col col-display" id="scoreHome_x" style="width: 58%;padding: 25px  0px;margin-top: 9px; font-family: Poppins !important;    font-size: 40px !important;">{{ $fourcorewinCount }}</div>
					</div>
					<div class="row_score" style="height: 139px;width: 30%;">
						<div class="col col-heading">
							<h1> Loss </h1>
						</div>
						<div class="col col-display" id="scoreGuest_x" style="width: 58%;padding: 25px  0px;margin-top: 9px; font-family: Poppins !important;    font-size: 40px !important;">{{ $fourcorelossCount }}</div>
					</div>
					<div class="row_score" style="height: 139px;width: 40%;">
						<div class="col col-display profit_text" id="scoreGuest_x" style="width: 100%;padding: 22px 0px;margin-top: 9px;font-size: 28px;border-color: gray;     font-family: Times New Roman;">Y'Day Profit<br>{{ $fourcoreprofit }}</div>
					</div>
				</div>
			</div>
			
         </div>
      </div>
   </div>


   <div class="container win_loss mobile" style="height: 300px;padding: 0px 0px;">
      <div class="row justify-content-center">
         <div class="col-sm-6 col-xl-6 col-lg-6 col-md-6" style="margin-bottom: 44px ;">
            <div class="container_score1">
				<div class="title_top" style="      display: flex;      flex-direction: row;      width: 100%;      justify-content: space-around;   padding-bottom: 25px;   ">
					<div class="row_score performance_height" style="height: 50px;">
						<div class="col col-heading">
							<h2 id="" style="text-align: center;font-weight: bold;">SDXperts {{ $sdxrecordDate }}</h2>
						</div>
					</div>
					<div class="row_score performance_height" style="height: 50px;">
						<div class="col col-heading">
							<h2 id="" style="text-align: center;font-weight: bold;"><a href="/alltime"  style="color:white !important;" >View All</a></h2>
						</div>
					</div>
				</div>
				<div style="      display: flex;      flex-direction: row;      width: 100%;      gap: 15px;      ">
					<div class="row_score" style="height: 139px;width: 30%;">
						<div class="col col-heading">
							<h1> Wins </h1>
						</div>
						<div class="col col-display" id="scoreHome_x" style="width: 58%;padding: 25px  0px;margin-top: 9px;    font-family: Poppins !important;    font-size: 40px !important;">{{ $sdxwinCounts }}</div>
					</div>
					<div class="row_score" style="height: 139px;width: 30%;">
						<div class="col col-heading">
							<h1> Loss </h1>
						</div>
						<div class="col col-display" id="scoreGuest_x" style="width: 58%;padding: 25px  0px;margin-top: 9px; font-family: Poppins !important;    font-size: 40px !important;">{{ $sdxlossCounts }}</div>
					</div>
					<div class="row_score" style="height: 139px;width: 40%;">
						<div class="col col-display profit_text" id="scoreGuest_x" style="width: 100%;padding: 22px 0px;margin-top: 9px;font-size: 28px;border-color: gray;    font-family: Times New Roman;">Y'Day Profit<br>{{ $sdxprofit }}</div>
					</div>
				</div>
			</div>
         </div>
		 
		 <div class="col-sm-6 col-xl-6 col-lg-6 col-md-6" style="margin-bottom: 44px ;" >
	  		<div class="container_score1">
				<div  class="title_top" style="      display: flex;      flex-direction: row;      width: 100%;      justify-content: space-around; padding-bottom: 25px;     ">
					<div class="row_score performance_height" style="height: 50px;">
						<div class="col col-heading">
							<h2 id="" style="text-align: center;font-weight: bold;">Marquee {{ $formattedRecordDate_per }}</h2>
						</div>
					</div>
					<div class="row_score performance_height" style="height: 50px;">
						<div class="col col-heading">
							<h2 id="" style="text-align: center;font-weight: bold;"><a href="/alltime"  style="color:white !important;" >View All</a></h2>
						</div>
					</div>
				</div>
				<div style="      display: flex;      flex-direction: row;      width: 100%;      gap: 15px;      ">
					<div class="row_score" style="height: 139px;width: 30%;">
						<div class="col col-heading">
							<h1> Wins </h1>
						</div>
						<div class="col col-display" id="scoreHome_x" style="width: 58%;padding: 25px  0px;margin-top: 9px; font-family: Poppins !important;    font-size: 40px !important;">{{ $winCount_per }}</div>
					</div>
					<div class="row_score" style="height: 139px;width: 30%;">
						<div class="col col-heading">
							<h1> Loss </h1>
						</div>
						<div class="col col-display" id="scoreGuest_x" style="width: 58%;padding: 25px  0px;margin-top: 9px; font-family: Poppins !important;    font-size: 40px !important;">{{ $lossCount_per }}</div>
					</div>
					<div class="row_score" style="height: 139px;width: 40%;">
						<div class="col col-display profit_text" id="scoreGuest_x" style="width: 100%;padding: 22px 0px;margin-top: 9px;font-size: 28px;border-color: gray;    font-family: Times New Roman;">Y'Day Profit<br>{{ $profit_per }}</div>
					</div>
				</div>
			</div>
			
        </div>
      </div>
   </div>

   <div class="container win_loss mobile" style=" height: 300px; padding: 20px 0px; ">
      <div class="row justify-content-center">
         
		 <div class="col-sm-6 col-xl-6 col-lg-6 col-md-6" style="margin-bottom: 44px ;">
		 	<div class="container_score1">
				<div  class="title_top" style="      display: flex;      flex-direction: row;      width: 100%;      justify-content: space-around;   padding-bottom: 25px;   ">
					<div class="row_score performance_height" style="height: 50px;">
						<div class="col col-heading">
							<h2 id="" style="text-align: center;font-weight: bold;">2 Mins Reports {{ $twominrecordDate }}</h2>
						</div>
					</div>
					<div class="row_score performance_height" style="height: 50px;">
						<div class="col col-heading">
							<h2 id="" style="text-align: center;font-weight: bold;"><a href="/alltime"  style="color:white !important;" >View All</a></h2>
						</div>
					</div>
				</div>
				<div style="      display: flex;      flex-direction: row;      width: 100%;      gap: 15px;      ">
					<div class="row_score" style="height: 139px;width: 30%;">
						<div class="col col-heading">
							<h1> Wins </h1>
						</div>
						<div class="col col-display" id="scoreHome_x" style="width: 58%;padding: 25px  0px;margin-top: 9px; font-family: Poppins !important;    font-size: 40px !important;">{{ $twominwinCount }}</div>
					</div>
					<div class="row_score" style="height: 139px;width: 30%;">
						<div class="col col-heading">
							<h1> Loss </h1>
						</div>
						<div class="col col-display" id="scoreGuest_x" style="width: 58%;padding: 25px  0px;margin-top: 9px; font-family: Poppins !important;    font-size: 40px !important;">{{ $twominlossCount }}</div>
					</div>
					<div class="row_score" style="height: 139px;width: 40%;">
						<div class="col col-display profit_text" id="scoreGuest_x" style="width: 100%;padding: 22px 0px;margin-top: 9px;font-size: 28px;border-color: gray;    font-family: Times New Roman;">Y'Day Profit<br>{{ $twominprofit }}</div>
					</div>
				</div>
			</div>
         </div>
         <div class="col-sm-6 col-xl-6 col-lg-6 col-md-6" style="margin-bottom: 44px ;">
		 	<div class="container_score1">
				<div  class="title_top" style="      display: flex;      flex-direction: row;      width: 100%;      justify-content: space-around;  padding-bottom: 25px;    ">
					<div class="row_score performance_height" style="height: 50px;">
						<div class="col col-heading">
							<h2 id="" style="text-align: center;font-weight: bold;">4 Square FB {{ $fourcorerecordDate }}</h2>
						</div>
					</div>
					<div class="row_score performance_height" style="height: 50px;">
						<div class="col col-heading">
							<h2 id="" style="text-align: center;font-weight: bold;"><a href="/alltime"  style="color:white !important;" >View All</a></h2>
						</div>
					</div>
				</div>
				<div style="      display: flex;      flex-direction: row;      width: 100%;      gap: 15px;      ">
					<div class="row_score" style="height: 139px;width: 30%;">
						<div class="col col-heading">
							<h1> Wins </h1>
						</div>
						<div class="col col-display" id="scoreHome_x" style="width: 58%;padding: 25px  0px;margin-top: 9px; font-family: Poppins !important;    font-size: 40px !important;">{{ $fourcorewinCount }}</div>
					</div>
					<div class="row_score" style="height: 139px;width: 30%;">
						<div class="col col-heading">
							<h1> Loss </h1>
						</div>
						<div class="col col-display" id="scoreGuest_x" style="width: 58%;padding: 25px  0px;margin-top: 9px; font-family: Poppins !important;    font-size: 40px !important;">{{ $fourcorelossCount }}</div>
					</div>
					<div class="row_score" style="height: 139px;width: 40%;">
						<div class="col col-display profit_text" id="scoreGuest_x" style="width: 100%;padding: 22px 0px;margin-top: 9px;font-size: 28px;border-color: gray;     font-family: Times New Roman;">Y'Day Profit<br>{{ $fourcoreprofit }}</div>
					</div>
				</div>
			</div>
			
         </div>
      </div>
   </div>





	<!-- upcoming match begin -->
	<div class="upcoming-match" id="spotlight"  style="margin-top:50px;">
	    <div class="container">
	        <div class="row justify-content-center">
	            <div class="col-sm-6col-xl-6 col-lg-6 col-md-6">
	                <!-- <div class="section-title">
	                    <h2>SPORTSDATA</h2>
	                    <p>SDXperts Feature Team</p>
	                </div> -->
	                <div class="single-match box-shadow-none" id="main_display"  style="cursor: pointer;">
		                <div class="part-head part-head-custom">
							<div class="row align-items-center">
								<div class="col-md-2 pr-0">
									<div style="overflow: hidden;">
										<img width="100" height="auto" class="" style="" src="{{ asset('img/logos/nba.png') }}" alt="" id="league_img">
									</div>
								</div>
								<div class="col-md-10">
										<h5 class="match-title mt-3 mt-md-0" id="short-desc"></h5>
									</div>
								</div>
							
						</div>
					</div>
	            </div>

	            <div class="col-sm-6 col-xl-6 col-lg-6 col-md-6" style="margin-bottom: 44px ;">
	                  <div class="container_score">
	                  	<div class="col-heading row_score">					      
					      <h1><span id="day"></span><br><span id="dateyes"></span></h1>
					    </div>
					    <div class="row_score" style="height: 139px;">
					      <div class="col col-heading">
					        <h1> Wins </h1>
					      </div>
					      <div class="col col-display" id="scoreHome" style="width: 70px; padding: 22px 0px; margin-top: 9px;font-family: Poppins !important;">{{ $winCount }}</div>
					    </div>
					    <div class="row_score" style="height: 139px;">
					      <div class="col col-heading">
					        <h1> Loss </h1>
					      </div>
					      <div class="col col-display" id="scoreGuest"  style="width: 70px; padding: 22px 0px; margin-top: 9px;font-family: Poppins !important;">{{ $lossCount }}</div>
					    </div>
					    <div class="col-heading row_score">					      
					      <h1 ><a href="/alltime"  style="color:white !important;" >ALL<br>TIME</a></h1>
					    </div>
					  </div>
	            </div>
	        </div>
			<div style="text-align:center;" id="featured_loading"></div>
			<div class="row"  id="featured">
	            <div class="col-12 col-sm-12 col-xl-6 col-lg-6">
	                <div class="single-match box-shadow-none" id="main_display"  style="cursor: pointer;">
					<!-- 	<div class="part-head part-head-custom">
						<div class="row align-items-center">
							<div class="col-md-2 pr-0">
								<div style="overflow: hidden;">
									<img width="100" height="auto" class="" style="" src="{{ asset('img/logos/nba.png') }}" alt="" id="league_img">
								</div>
							</div>
							<div class="col-md-10">
									<h5 class="match-title mt-3 mt-md-0" id="short-desc"></h5>
								</div>
							</div>
							
						</div> -->
						<div class="part-team" id="left-side">
	                        <div class="single-team">
	                            <span class="team-name"  id="awaylocation"></span>
	                            <div class="logo">
	                                <img src="{{ asset('/img/nbalogo/noimage.png') }}" alt=""  id="teamaway">
	                            </div>
	                            <span class="team-name"  id="awaynickname"></span>
	                        </div>
	                        <div class="match-details">
	                            <div class="match-time">
	                                <span class="date" id="dateevent"></span>
	                                <span class="time" id="timeevent"></span>
	                            </div>
	                           <div class="d-flex flex-column">
									<img class="img-fluid rounded-circle d-block mx-auto" src="{{ asset('/img/nbalogo/noimage.png') }}" alt="" id="maincapper-image" width="50" style="width: 90px !important;    margin-top: 80px;">
									<a href="#" class="title" id="mainCapperUrl" style="margin-top: 45px;"></a>
							   </div>
	                            <div class="buttons">
	                                <a href="#" class="buy-ticket bet-btn bet-btn-dark-light" style="background-color:rgb(255, 68, 0) !important" id="buyticket">buy ticket</a>
	                            </div>
	                        </div>
	                        <div class="single-team"> 
	                            <span class="team-name" id="homelocation"></span>
	                            <div class="logo">
	                                <img src="{{ asset('img/nbalogo/noimage.png') }}" alt="" id="teamhome">
	                            </div>
	                            <span class="team-name" id="homenickname"></span>
	                        </div>
	                    </div>
	                    {{-- <span class="to-begin-time">
	                        Starting on
	                    </span> --}}
	                    <div class="part-timer timer" data-date="22 February 2023 9:56:00 GMT+01:00">
	                        <div class="single-time white-background">
	                            <span class="title"><b>PAW</b></span>
	                            <span class="number" id="paw"><b></b></span>
	                        </div>
	                        <div class="single-time white-background">
	                            <span class="title"><b>Pre-Paid</b></span>
	                            <span class="number" id="prepaid"><b></b></span>
	                        </div>
	                        <div class="single-time white-background">
	                        	<img class="logo-team-img-fluid" width="60" height="60" src="" alt="" id="result" style="margin: auto auto !important;">
	                            <span class="title ydays"><b>Y Day</b></span>
	                            <span class="number ydays" id="yday"><b></b></span>
	                        </div>
	                        <div class="single-time white-background">
	                            <span class="title"><b>Streak</b></span>
	                            <span class="number" id="streak"><b></b></span>
	                        </div>
	                    </div>
	                </div>
	            </div>
	            <div class="col-12 col-sm-12 col-xl-6 col-lg-6 scroll-custom-mobile">
	                <div class="upcoming-match-list">
						
						<!-- new layout 1stads -->
						
						
						
						
						<!-- new layout 1stbox -->
						<div class="single-upcoming-match" id="display1" style="cursor: pointer;">
							<div class="col">
								<div class="row align-items-center align-items-center">
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="away1location"></span>
									</div>
									<div class="col-md-12 py-0">
										<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/noimage.png" alt="" id="teamaway2">
									</div>
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="away1nickname"></span>
									</div>
								</div>
							</div>
							<div  class="center-box">
								<div class="align-items-center custom-reverse-mobile">
									<span class="team-name" id="sdx1_position" style="font-size: 18px;font-weight: bold;"></span>
								</div>
								<div class="row align-items-center custom-reverse-mobile">
									<div class="col-md-3">
										<img class="img-fluid d-block mx-auto rounded-circle mb-2" src="/img/nbalogo/noimage.png" alt="" style="width: 70px !important;" id="maincapper-image2">
									</div>
									<div class="col-md-3">
										<a href="#" id="CapperUrl1"><span class="team-name"><b  id="sdx1FirstName"></b><br><b  id="sdx1LastName"></b></span></a>
									</div>
									<div class="col-md-3">
										<img class="logo-team-img-fluid" width="80" height="60" src="" alt="" id="result1">
										<span class="team-name" id="result1_text"><b>PAW<br><p id="sdx1paw"></p></b></span>
									</div>
									<div class="col-md-3">
										<span class="team-name"><b>STREAK<br><p id="sdx1streak"></p></b></span>
									</div>
								</div>
							</div>
							<div class="col">
								<div class="row align-items-center align-items-center">
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="home1location"></span>
									</div>
									<div class="col-md-12 py-0">
										<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/noimage.png" alt="" id="teamhome2">
									</div>
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="home1nickname"></span>
									</div>
								</div>
							</div>
	                    </div>
	                    <div class="single-upcoming-match" id="ads1"  style="cursor: pointer;" >
						<img class="logo-team-img-fluid" src="{{ asset('img/ads/Add1.png') }}" alt="" id="ads1_image" >
	                    </div>
						<!-- new layout 2ndbox -->
						<div class="single-upcoming-match"  id="display2" style="cursor: pointer;">
							<div class="col">
								<div class="row align-items-center align-items-center">
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="away2location"></span>
									</div>
									<div class="col-md-12 py-0">
										<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/noimage.png" alt="" id="teamaway3">
									</div>
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="away2nickname"></span>
									</div>
								</div>
							</div>
							<div  class="center-box">
								<div class="align-items-center custom-reverse-mobile">
									<span class="team-name" id="sdx2_position" style="font-size: 18px;font-weight: bold;"></span>
								</div>
								<div class="row align-items-center custom-reverse-mobile">
									<div class="col-md-3">
										<img class="img-fluid d-block mx-auto rounded-circle mb-2" src="/img/nbalogo/noimage.png" alt="" style="width: 90px !important;" id="maincapper-image3">
									</div>
									<div class="col-md-3">
									<a href="#" id="CapperUrl2"><span class="team-name"><b  id="sdx2FirstName"></b><br><b  id="sdx2LastName"></b></span></a>
									</div>
									<div class="col-md-3">
										<img class="logo-team-img-fluid" width="80" height="60" src="" alt="" id="result2">
										<span class="team-name" id="result2_text"><b>PAW<br><p id="sdx2paw"></p></b></span>
									</div>
									<div class="col-md-3">
										<span class="team-name"><b>STREAK<br><p id="sdx2streak"></p></b></span>
									</div>
								</div>
							</div>
							<div class="col">
								<div class="row align-items-center align-items-center">
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="home2location"></span>
									</div>
									<div class="col-md-12 py-0">
										<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/noimage.png" alt="" id="teamhome3">
									</div>
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="home2nickname"></span>
									</div>
								</div>
							</div>
	                    </div>
	                    <div class="single-upcoming-match" id="ads2"  style="cursor: pointer;">
						<img class="logo-team-img-fluid" src="{{ asset('img/ads/Add2.png') }}" alt="" id="ads2_image"  >
	                    </div>
						<!-- new layout 3rdbox -->
						<div class="single-upcoming-match"  id="display3" style="cursor: pointer;">
							<div class="col">
								<div class="row align-items-center align-items-center">
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="away3location"></span>
									</div>
									<div class="col-md-12 py-0">
										<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/noimage.png" alt="" id="teamaway4">
									</div>
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="away3nickname"></span>
									</div>
								</div>
							</div>
							<div  class="center-box">
								<div class="align-items-center custom-reverse-mobile">
								<span class="team-name" id="sdx3_position" style="font-size: 18px;font-weight: bold;"></span>
								</div>
								<div class="row align-items-center custom-reverse-mobile">
									<div class="col-md-3">
										<img class="img-fluid d-block mx-auto rounded-circle mb-2" src="http://18.235.249.51/sportsdata-experts/assets/images/user-avatar/kthomas-sm.jpg" alt="" style="width: 90px !important;" id="maincapper-image4">
									</div>
									<div class="col-md-3">
										<a href="#" id="CapperUrl3"><span class="team-name"><b  id="sdx3FirstName"></b><br><b  id="sdx3LastName"></b></span></a>
									</div>
									<div class="col-md-3">
										<img class="logo-team-img-fluid" width="80" height="60" src="" alt="" id="result3">
										<span class="team-name" id="result3_text"><b>PAW<br><p id="sdx3paw"></p></b></span>
									</div>
									<div class="col-md-3">
										<span class="team-name"><b>STREAK<br><p id="sdx3streak"></p></b></span>
									</div>
								</div>
							</div>
							<div class="col">
								<div class="row align-items-center align-items-center">
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="home3location"></span>
									</div>
									<div class="col-md-12 py-0">
										<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/noimage.png" alt="" id="teamhome4">
									</div>
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="home3nickname"></span>
									</div>
								</div>
							</div>
	                    </div>
	                    <div class="single-upcoming-match" id="ads3"  style="cursor: pointer;">
						<img class="logo-team-img-fluid" src="{{ asset('img/ads/Add3.png') }}" alt="" id="ads3_image"  >
	                    </div>
						
						<!-- new layout 4thbox -->
						<div class="single-upcoming-match"  id="display4" style="cursor: pointer;">
							<div class="col">
								<div class="row align-items-center align-items-center">
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="away4location"></span>
									</div>
									<div class="col-md-12 py-0">
										<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/noimage.png" alt="" id="teamaway5">
									</div>
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="away4nickname"></span>
									</div>
								</div>
							</div>
							<div  class="center-box">
								<div class="align-items-center custom-reverse-mobile">
									<span class="team-name" id="sdx4_position" style="font-size: 18px;font-weight: bold;"></span>
								</div>
								<div class="row align-items-center custom-reverse-mobile">
									<div class="col-md-3">
										<img class="img-fluid d-block mx-auto rounded-circle mb-2" src="/img/nbalogo/noimage.png" alt="" style="width: 90px !important;" id="maincapper-image5">
									</div>
									<div class="col-md-3">
									<a href="#" id="CapperUrl4"><span class="team-name"><b  id="sdx4FirstName"></b><br><b  id="sdx4LastName"></b></span></a>
									</div>
									<div class="col-md-3">
										<img class="logo-team-img-fluid" width="80" height="60" src="" alt="" id="result4">
										<span class="team-name" id="result4_text"><b>PAW<br><p id="sdx4paw"></p></b></span>
									</div>
									<div class="col-md-3">
										<span class="team-name"><b>STREAK<br><p id="sdx4streak"></p></b></span>
									</div>
								</div>
							</div>
							<div class="col">
								<div class="row align-items-center align-items-center">
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="home4location"></span>
									</div>
									<div class="col-md-12 py-0">
										<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/noimage.png" alt="" id="teamhome5">
									</div>
									<div class="col-md-12 py-0">
										<span class="team-name team-name-custom-font-size" id="home4nickname"></span>
									</div>
								</div>
							</div>
	                    </div>
						<div class="single-upcoming-match" id="ads4"  style="cursor: pointer;">
						<img class="logo-team-img-fluid" src="{{ asset('img/ads/Add4.png') }}" alt="" id="ads4_image"  >
	                    </div>

					</div>

					<!-- 1st mobile  -->
					<div  id="display1_mobile" style="cursor: pointer;">  
						<div class="home-container">
					        <div class="home-container1">
					          <div class="home-container2">
					            <h1 class="home-text"  id="sdx1_position_mobile"></h1>
					          </div>
					          <div class="home-container3">
					            <div class="home-container4">
					              <img src="/img/nbalogo/ATL.png" alt="" id="teamaway2_mobile" loading="lazy" class="home-image" />
					              <img  src="/img/nbalogo/CHA.png" alt="" id="teamhome2_mobile" loading="lazy" class="home-image1" />
					            </div>
					            <div class="home-container5">
					              <img src="/img/headshots/louLacerna.jpg" alt="image" class="home-image2"  id="maincapper-image2_mobile"/>
					              <span class="home-text1"><b  id="sdx1FirstName_mobile"></b><br><b  id="sdx1LastName_mobile"></b></span>
					            </div>
					            <div class="home-container6">
					              <div class="home-container7">
									<img class="" width="80" src="" alt="" id="result1_mobile">
					                <h1 class="home-text2" id="sdx1paw_mobile">$30</h1>
					                <h1 class="home-text3"><p>STREAK</p><p   id="sdx1streak_mobile">24-6 NBA</p></h1>
					              </div>
					            </div>
					          </div>
					        </div>
					      </div>
						<!-- <div class="page-container">
								<div class="page-container4"><h1 class="page-text"  id="sdx1_position_mobile"></h1></div>
								<div class="page-container1">
									<div class="page-container2">
										<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/ATL.png" alt="" id="teamaway2_mobile">
										<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/CHA.png" alt="" id="teamhome2_mobile">
									</div>
									<div class="page-container3">
										<div class="page-container5">
										<div class="page-container6">
											<img class="img-fluid d-block mx-auto rounded-circle mb-2" src="/img/headshots/louLacerna.jpg" alt="" style="width: 63px !important;" id="maincapper-image2_mobile">
											<span class="page-text1"><b  id="sdx1FirstName_mobile"></b><br><b  id="sdx1LastName_mobile"></b></span>
										</div>
										<div class="page-container7">
											<img class="logo-team-img-fluid" width="40" height="40" src="" alt="" id="result1_mobile">
											<h2 class="page-text3" id="sdx1paw_mobile">$30</h2>
											<h1 class="page-text2"><p>STREAK</p><p   id="sdx1streak_mobile">24-6 NBA</p></h1>
										</div>
										</div>
									</div>
								</div>
						</div> -->
					</div>
					
					<!-- 2nd mobile -->
					<div  id="display2_mobile" style="cursor: pointer;">  
						<div class="home-container">
					        <div class="home-container1">
					          <div class="home-container2">
					            <h1 class="home-text"  id="sdx2_position_mobile"></h1>
					          </div>
					          <div class="home-container3">
					            <div class="home-container4">
					              <img src="/img/nbalogo/ATL.png" alt="" id="teamaway3_mobile" loading="lazy" class="home-image" />
					              <img  src="/img/nbalogo/CHA.png" alt="" id="teamhome3_mobile" loading="lazy" class="home-image1" />
					            </div>
					            <div class="home-container5">
					              <img src="/img/headshots/louLacerna.jpg" alt="image" class="home-image2"  id="maincapper-image3_mobile"/>
					              <span class="home-text1"><b  id="sdx2FirstName_mobile"></b><br><b  id="sdx2LastName_mobile"></b></span>
					            </div>
					            <div class="home-container6">
					              <div class="home-container7">
									<img  class="" width="80" src="" alt="" id="result2_mobile">
					                <h1 class="home-text2" id="sdx2paw_mobile">$30</h1>
					                <h1 class="home-text3"><p>STREAK</p><p   id="sdx2streak_mobile">24-6 NBA</p></h1>
					              </div>
					            </div>
					          </div>
					        </div>
					      </div>

					<!-- 	<div class="page-container">
							<div class="page-container4"><h1 class="page-text"  id="sdx2_position_mobile"></h1></div>
							<div class="page-container1">
							<div class="page-container2">
								<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/ATL.png" alt="" id="teamaway3_mobile">
								<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/CHA.png" alt="" id="teamhome3_mobile">
							</div>
							<div class="page-container3">
								<div class="page-container5">
								<div class="page-container6">
									<img class="img-fluid d-block mx-auto rounded-circle mb-2" src="/img/headshots/louLacerna.jpg" alt="" style="width: 63px !important;" id="maincapper-image3_mobile">
									<span class="page-text1"><b  id="sdx2FirstName_mobile"></b><br><b  id="sdx2LastName_mobile"></b></span>
								</div>
								<div class="page-container7">
									<img class="logo-team-img-fluid" width="40" height="40" src="" alt="" id="result2_mobile">
									<h2 class="page-text3" id="sdx2paw_mobile">$30</h2>
									<h1 class="page-text2"><p>STREAK</p><p   id="sdx2streak_mobile">24-6 NBA</p></h1>
								</div>
								</div>
							</div>
							</div>
						</div> -->
					</div>
					<!-- 3rd mobile -->
					<div  id="display3_mobile" style="cursor: pointer;">  
						<div class="home-container">
					        <div class="home-container1">
					          <div class="home-container2">
					            <h1 class="home-text"  id="sdx3_position_mobile"></h1>
					          </div>
					          <div class="home-container3">
					            <div class="home-container4">
					              <img src="/img/nbalogo/ATL.png" alt="" id="teamaway4_mobile" loading="lazy" class="home-image" />
					              <img  src="/img/nbalogo/CHA.png" alt="" id="teamhome4_mobile" loading="lazy" class="home-image1" />
					            </div>
					            <div class="home-container5">
					              <img src="/img/headshots/louLacerna.jpg" alt="image" class="home-image2"  id="maincapper-image4_mobile"/>
					              <span class="home-text1"><b  id="sdx3FirstName_mobile"></b><br><b  id="sdx3LastName_mobile"></b></span>
					            </div>
					            <div class="home-container6">
					              <div class="home-container7">
									<img  class="" width="80"  src="" alt="" id="result3_mobile">
					                <h1 class="home-text2" id="sdx3paw_mobile">$30</h1>
					                <h1 class="home-text3"><p>STREAK</p><p   id="sdx3streak_mobile">24-6 NBA</p></h1>
					              </div>
					            </div>
					          </div>
					        </div>
					      </div>

						<!-- <div class="page-container">
								<div class="page-container4"><h1 class="page-text"  id="sdx3_position_mobile"></h1></div>
							<div class="page-container1">
							<div class="page-container2">
								<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/ATL.png" alt="" id="teamaway4_mobile">
								<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/CHA.png" alt="" id="teamhome4_mobile">
							</div>
							<div class="page-container3">
								<div class="page-container5">
								<div class="page-container6">
									<img class="img-fluid d-block mx-auto rounded-circle mb-2" src="/img/headshots/louLacerna.jpg" alt="" style="width: 63px !important;" id="maincapper-image4_mobile">
									<span class="page-text1"><b  id="sdx3FirstName_mobile"></b><br><b  id="sdx3LastName_mobile"></b></span>
								</div>
								<div class="page-container7">
									<img class="logo-team-img-fluid" width="40" height="40" src="" alt="" id="result3_mobile">
									<h2 class="page-text3" id="sdx3paw_mobile">$30</h2>
									<h1 class="page-text2"><p>STREAK</p><p   id="sdx3streak_mobile">24-6 NBA</p></h1>
								</div>
								</div>
							</div>
							</div>
						</div> -->
					</div>
					<!-- 4th mobile -->
					<div  id="display4_mobile" style="cursor: pointer;">  
						<div class="home-container">
					        <div class="home-container1">
					          <div class="home-container2">
					            <h1 class="home-text"  id="sdx4_position_mobile"></h1>
					          </div>
					          <div class="home-container3">
					            <div class="home-container4">
					              <img src="/img/nbalogo/ATL.png" alt="" id="teamaway5_mobile" loading="lazy" class="home-image" />
					              <img  src="/img/nbalogo/CHA.png" alt="" id="teamhome5_mobile" loading="lazy" class="home-image1" />
					            </div>
					            <div class="home-container5">
					              <img src="/img/headshots/louLacerna.jpg" alt="image" class="home-image2"  id="maincapper-image5_mobile"/>
					              <span class="home-text1"><b  id="sdx4FirstName_mobile"></b><br><b  id="sdx4LastName_mobile"></b></span>
					            </div>
					            <div class="home-container6">
					              <div class="home-container7">
									<img  class="" width="80"  src="" alt="" id="result4_mobile">
					                <h1 class="home-text2" id="sdx4paw_mobile">$30</h1>
					                <h1 class="home-text3"><p>STREAK</p><p   id="sdx4streak_mobile">24-6 NBA</p></h1>
					              </div>
					            </div>
					          </div>
					        </div>
					      </div>
					      
						<!-- <div class="page-container">
								<div class="page-container4"><h1 class="page-text"  id="sdx4_position_mobile"></h1></div>
							<div class="page-container1">
							<div class="page-container2">
								<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/ATL.png" alt="" id="teamaway5_mobile">
								<img class="logo-team-img-fluid" width="60" height="60" src="/img/nbalogo/CHA.png" alt="" id="teamhome5_mobile">
							</div>
							<div class="page-container3">
								<div class="page-container5">
								<div class="page-container6">
									<img class="img-fluid d-block mx-auto rounded-circle mb-2" src="/img/headshots/louLacerna.jpg" alt="" style="width: 63px !important;" id="maincapper-image5_mobile">
									<span class="page-text1"><b  id="sdx4FirstName_mobile"></b><br><b  id="sdx4LastName_mobile"></b></span>
								</div>
								<div class="page-container7">
									<img class="logo-team-img-fluid" width="40" height="40" src="" alt="" id="result4_mobile">
									<h2 class="page-text3" id="sdx4paw_mobile">$30</h2>
									<h1 class="page-text2"><p>STREAK</p><p   id="sdx4streak_mobile">24-6 NBA</p></h1>
								</div>
								</div>
							</div>
							</div>
						</div> -->
					</div>
	            </div>
				
	        </div>

	        <div class="text-center">
	            <a href="https://www.picksite.com/picks" class="vew-more-news bet-btn bet-btn-dark-light">
	                <i class="fas fa-redo"></i>  SEE MORE EVENTS
	            </a>
	        </div>

	    </div>
	</div>
	<!-- upcoming match end -->
	

	  <!-- bettor ranking begin -->
	  <div class="authority bettor-ranking" style="display: block;">
		<div class="global-shape style-3">
			<img src="assets/img/shapes/shape-1.png" alt="" data-aos="fade-left" data-aos-duration="500" data-aos-offset="200" data-aos-easing="ease-in" data-aos-delay="400">
		</div>
		<div class="container">
			<div class="section-title" style="padding: unset;margin-bottom: 0px !important;">
				<!-- <h3 class="sub-title">Experts</h3> -->
				<h2 class="title">SDXperts</h2>
			</div>
		</div>
		<div class="ranking-control" style="display:none;">
			<ul class="nav nav-pills" id="rank-tab" role="tablist">
				<li class="nav-item" role="presentation">
					<button class="nav-link active" id="rank-all-tab" data-bs-toggle="pill" data-bs-target="#rank-all" type="button" role="tab" aria-controls="rank-all" aria-selected="true">Yesterday Tickets</button>
				</li>
				<li class="nav-item" role="presentation">
					<button class="nav-link" id="rank-win-tab" data-bs-toggle="pill" data-bs-target="#rank-win" type="button" role="tab" aria-controls="rank-win" aria-selected="false">Quick Look</button>
				</li>
				<li class="nav-item" role="presentation">
					<button class="nav-link" id="rank-lose-tab" data-bs-toggle="pill" data-bs-target="#rank-lose" type="button" role="tab" aria-controls="rank-lose" aria-selected="false">Last 30 Days</button>
				</li>
				<li class="nav-item" role="presentation">
					<button class="nav-link" id="rank-90-tab" data-bs-toggle="pill" data-bs-target="#rank-90" type="button" role="tab" aria-controls="rank-90" aria-selected="false">Overall</button>
				</li>
				<!-- <li class="nav-item" role="presentation">
					<button class="nav-link" id="rank-lose-tab" data-bs-toggle="pill" data-bs-target="#rank-lose" type="button" role="tab" aria-controls="rank-lose" aria-selected="false">NFL Leaders</button>
				</li> -->
			</ul>
		</div>
		<div class="prd-breadcrumb">
			<div class="container">
				<div class="brd-content">
					<div class="page-direction">
						<ul>
							<li>
								<span class="icon"><i class="fa-solid fa-house"></i></span>
								<span class="text">Home</span>
							</li>
							<li>
								<span class="icon" style="color:white;">></span> 
								<span class="text">Experts</span>
							</li>
						</ul>
					</div>
				</div>
			</div>
		</div>
		<div class="container ran-cont">
			<div class="tab-content" id="rank-tabContent">
				<div class="tab-pane fade show active" id="rank-all" role="tabpanel" aria-labelledby="rank-all-tab">
					<div class="all-members">
						<div class="row g-lg-0 g-5">
							<div id="capper-container" class="row">
								<!-- Dynamically populated capper data will go here -->
							</div>
						</div>
					</div>
				</div>
				<div class="tab-pane fade" id="rank-win" role="tabpanel" aria-labelledby="rank-win-tab">
					<div class="all-members">
						<div class="row g-lg-0 g-5">
							<div id="capper-container_1" class="row">
								<!-- Dynamically populated capper data will go here -->
							</div>


						</div>
					</div>
				</div>
				<div class="tab-pane fade" id="rank-lose" role="tabpanel" aria-labelledby="rank-lose-tab">
					<div class="all-members">
						<div class="row g-lg-0 g-5">
							<div id="capper-container_2" class="row">
								<!-- Dynamically populated capper data will go here -->
							</div>
						</div>
					</div>
				</div>
				<div class="tab-pane fade" id="rank-90" role="tabpanel" aria-labelledby="rank-90-tab">
					<div class="all-members">
						<div class="row g-lg-0 g-5">
							<div id="capper-container_3" class="row">
								<!-- Dynamically populated capper data will go here -->
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- bettor ranking end -->

</div>

		<!-- about begin -->
	<div class="about">
	    <div class="container">
	        <div class="row no-gutters">
	            <div class="col-xl-8 col-lg-8">
	                <div class="part-img">
	                    <img src="{{ asset('img/about2.jpg') }}" alt="">
	                </div>
					<!-- <div class="text-right">
						<a href="{{url('odds')}}" class="about-btn">Predict Now</a>
					</div> -->
	            </div>
	            <div class="col-xl-4 col-lg-4 d-xl-flex d-lg-flex d-block align-items-center">
	                <div>
	                    <div class="part-text">
	                       <h2 id="ball-heading">May The Ball Bounce Our Way</h2>
	                        <p>
								Your Winning Experience Starts Here With Real-Time Game Day Odds Covering The Major Sports Events Daily.  Lets Make Winning A Habit!!
							</p>
	                    </div>
	                    <!-- <a href="{{url('odds')}}" class="about-btn">Predict Now</a> -->
	                </div>
	            </div>
	        </div>
	    </div>
	</div>
	
	<!-- download app begin -->
	<div class="download-app">
	    <div class="container">
	        <img class="shape" src="{{ asset('img/app-feature-bg.png') }}" alt="">
	        <div class="row justify-content-xl-between justify-content-lg-between justify-content-md-center">
	            <div class="col-xl-5 col-lg-5">
	                <div class="part-img">
	                   <a href="https://www.ipsports.net/ecps/ecapper_store/product_info.php?PRODUCT_ID=1190&SITE_ID=0" target="_blank" > <img class="app" src="{{ asset('img/app1.png') }}" alt=""></a>
	                    <img class="app" src="{{ asset('img/app.png') }}" alt="">
	                </div>
	            </div>
	            <div class="col-xl-6 col-lg-7 col-md-10 d-xl-flex d-lg-flex d-block align-items-xl-baseline align-items-lg-center">
	                <div>
	                    <div class="part-text">
	                        <h4>Marc Lawrence's Playbook Sports Handicapping</h4>
	                        <h3>PLAYBOOKSPORTS PUBLICATIONS</h3>
	                        <p>PlaybookSports Is Your Source For Fresh Winning Information Get Into The Game ... Get Into The Know ... Every Edge Imaginable</p>
	                        <a href="https://www.playbooksports.com/index_store.php" target="_blank" class="vew-more-news bet-btn bet-btn-dark-light">
				                Get Yours Today
				            </a>
	                    </div>	                   
	                </div>
	            </div>
	        </div>
	    </div>
	</div>
	
	<div class="promotions">
            <div class="container">
            	<div class="row justify-content-center">
	            <div class="col-xl-6 col-lg-8 col-md-8">
	                <div class="section-title">
	                    <h2 style="color: white;">PLAYBOOKSPORTS STORE</h2>
	                    <p style="color: white;">Marc Lawrence's Playbook, the nation's most respected sports handicapping service. Providing free and guaranteed picks and award winning newsletters.</p>
	                </div>
	            </div>
	        </div>

                <div class="row">
                    <div class="col-xl-3 col-lg-6">
                        <div class="single-promotion">
                            <div class="single-promotion-img">
                                <img src="{{ asset('img/last1.jpg') }}" alt="">
                            </div>
                            <div class="part-text">
                                <span class="sub-title">Online Publications</span>
                                <h4 class="title">As Low as $12.00</h4>
                                <p>Newsletters, Digital Magazines and More, Instant Download</p>
                                <a href="https://www.ipsports.net/ecps/ecapper_store/index.php?SITE_ID=0&CATEGORY_ID=1" target="_blank">See All</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6">
                        <div class="single-promotion">
                            <div class="single-promotion-img">
                                <img src="{{ asset('img/last2.jpg') }}" alt="">
                            </div>
                            <div class="part-text">
                                <span class="sub-title">Print Publications</span>
                                <h4 class="title">As Low as $25.00</h4>
                                <p>Magazines, Black Book Stat & Log Book Printed and Shipped</p>
                                <a href="https://www.ipsports.net/ecps/ecapper_store/index.php?SITE_ID=0&CATEGORY_ID=2" target="_blank">See All</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6">
                        <div class="single-promotion">
                            <div class="single-promotion-img">
                                <img src="{{ asset('img/last3.jpg') }}" alt="">
                            </div>
                            <div class="part-text">
                                <span class="sub-title">Pick Services</span>
                                <h4 class="title">As Low as $79.00</h4>
                                <p>Marc Lawrence's Late Phone Service All Sports</p>
                                <a href="https://www.ipsports.net/ecps/ecapper_store/index.php?SITE_ID=0&CATEGORY_ID=3" target="_blank">See All</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6">
                        <div class="single-promotion">
                            <div class="single-promotion-img">
                                <img src="{{ asset('img/last4.jpg') }}" alt="">
                            </div>
                            <div class="part-text">
                                <span class="sub-title">Playbucks Tokens</span>
                                <h4 class="title">As Low as $1.00</h4>
                                <p>20% Free Bonus, VIP Members Save 20%</p>
                                <a href="https://www.ipsports.net/ecps/ecapper_store/index.php?SITE_ID=0&CATEGORY_ID=ALL" target="_blank">See All</a>
                            </div>
                        </div>
                    </div>
                    
                    </div>
                </div>
            </div>
        </div>
	<!-- news letter end -->

	<!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"> -->
		   <!-- jQuery js -->
		   <script src="https://www.playbooksports.com/sdexperts/assets/js/jquery-3.6.0.min.js"></script>
		   <!-- bootstrap js -->
		   <script src="https://www.playbooksports.com/sdexperts/assets/js/bootstrap.bundle.min.js"></script>
		   <!-- owl carousel js -->
		   <script src="https://www.playbooksports.com/sdexperts/assets/js/owl.carousel.min.js"></script>
		   <!-- live clock js -->
		   <script src="https://www.playbooksports.com/sdexperts/assets/js/clock.min.js"></script>
		   <!-- appear js -->
		   <script src="https://www.playbooksports.com/sdexperts/assets/js/jquery.appear.min.js"></script>
		   <!-- odometer js -->
		   <script src="https://www.playbooksports.com/sdexperts/assets/js/odometer.min.js"></script>
		   <!-- overlayScrollbars js -->
		   <script src="https://www.playbooksports.com/sdexperts/assets/js/jquery.overlayScrollbars.min.js"></script>
		   <!-- main script js -->
		   <script src="https://www.playbooksports.com/sdexperts/assets/js/main.js"></script>
		   <!-- aos js -->
		   <script src="https://www.playbooksports.com/sdexperts/assets/js/aos.js"></script>
		   <!-- placing bet js -->
		   <script src="https://www.playbooksports.com/sdexperts/assets/js/placing-bet.js"></script>

<script>
	$(document).ready(function() {
		// Make the AJAX request to the API
		$.ajax({
			url: 'fetchData_yesterday',
			type: 'GET',
			dataType: 'json',
			success: function(response) {
				// Process the response as usual
				$.each(response, function(index, item) {
					var htmlContent = `
						<div class="col-xl-3 col-lg-3 col-md-6 col-12 aos-init aos-animate" data-aos="fade-up" data-aos-delay="100" data-aos-duration="500" data-aos-easing="ease-in">
							<div class="single-authority-member">
								<div class="part-pic">
									<img src="https://www.playbooksports.com${item.photo_lrg}" alt="">
								</div>
								<div class="part-info">
									<span class="member-name">${item.ecapper_name}</span>
									<span class="member-designation">
										<span class="winning-number">${item.total_record}<br>${item.total_record_10}</span>
									</span>
								</div>
							</div>
						</div>
					`;
					$('#capper-container').append(htmlContent);
				});
			},
			error: function(xhr, status, error) {
				console.error('AJAX request failed:', error);
			}
		});


		$.ajax({
			url: 'fetchData_7',
			type: 'GET',
			dataType: 'json',
			success: function(response) {
				// Process the response as usual
				$.each(response, function(index, item) {
					var htmlContent = `
						<div class="col-xl-3 col-lg-3 col-md-6 col-12 aos-init aos-animate" data-aos="fade-up" data-aos-delay="100" data-aos-duration="500" data-aos-easing="ease-in">
							<div class="single-authority-member">
								<div class="part-pic">
									<img src="https://www.playbooksports.com${item.photo_lrg}" alt="">
								</div>
								<div class="part-info">
									<span class="member-name">${item.ecapper_name}</span>
									<span class="member-designation">
										<span class="sub-title">7 Day Graded Results</span>
										<span class="member-designation"><span class="winning-number" style="font-size: 14px;">${item.W}&nbsp;W's&nbsp;&nbsp;${item.L}&nbsp;L's&nbsp;&nbsp;${item.T}&nbsp;T's&nbsp;-&nbsp;${item.P}%</span></span>
									</span>
								</div>
							</div>
						</div>
					`;
					$('#capper-container_1').append(htmlContent);
				});
			},
			error: function(xhr, status, error) {
				console.error('AJAX request failed:', error);
			}
		});

		
		$.ajax({
			url: 'fetchData_30',
			type: 'GET',
			dataType: 'json',
			success: function(response) {
				// Process the response as usual
				$.each(response, function(index, item) {
					var htmlContent = `
						<div class="col-xl-3 col-lg-3 col-md-6 col-12 aos-init aos-animate" data-aos="fade-up" data-aos-delay="100" data-aos-duration="500" data-aos-easing="ease-in">
							<div class="single-authority-member">
								<div class="part-pic">
									<img src="https://www.playbooksports.com${item.photo_lrg}" alt="">
								</div>
								<div class="part-info">
									<span class="member-name">${item.ecapper_name}</span>
									<span class="member-designation">
										<span class="sub-title" style="font-size: 14px;">30 Day Pick Packages Graded Results</span>
										<span class="member-designation"><span class="winning-number" style="font-size: 14px;">${item.W}&nbsp;W's&nbsp;&nbsp;${item.L}&nbsp;L's&nbsp;&nbsp;${item.T}&nbsp;T's&nbsp;-&nbsp;${item.P}%</span></span>
									</span>
								</div>
							</div>
						</div>
					`;
					$('#capper-container_2').append(htmlContent);
				});
			},
			error: function(xhr, status, error) {
				console.error('AJAX request failed:', error);
			}
		});

		
		$.ajax({
			url: 'fetchData_all',
			type: 'GET',
			dataType: 'json',
			success: function(response) {
				// Process the response as usual
				$.each(response, function(index, item) {
					var htmlContent = `
						<div class="col-xl-3 col-lg-3 col-md-6 col-12 aos-init aos-animate" data-aos="fade-up" data-aos-delay="100" data-aos-duration="500" data-aos-easing="ease-in">
							<div class="single-authority-member">
								<div class="part-pic">
									<img src="https://www.playbooksports.com${item.photo_lrg}" alt="">
								</div>
								<div class="part-info">
									<span class="member-name">${item.ecapper_name}</span>
									<span class="member-designation">
										<span class="sub-title" style="font-size: 14px;">90 Day Pick Packages Graded Results</span>
										<span class="member-designation"><span class="winning-number" style="font-size: 14px;">${item.W}&nbsp;W's&nbsp;&nbsp;${item.L}&nbsp;L's&nbsp;&nbsp;${item.T}&nbsp;T's&nbsp;-&nbsp;${item.P}%</span></span>
									</span>
								</div>
							</div>
						</div>
					`;
					$('#capper-container_3').append(htmlContent);
				});
			},
			error: function(xhr, status, error) {
				console.error('AJAX request failed:', error);
			}
		});
	});
	</script>
<script>

document.addEventListener("DOMContentLoaded", function() {
            const dateString = @json($dateString);
            const winCount = @json($winCount);
            const lossCount = @json($lossCount);
            const formattedRecordDate = @json($formattedRecordDate);

            document.getElementById('day').textContent = dateString;
            document.getElementById('scoreHome').textContent = winCount;
            document.getElementById('scoreGuest').textContent = lossCount;
            document.getElementById('dateyes').textContent = formattedRecordDate;
        });



    if (window.innerWidth <= 767) {
        var ballHeading = document.getElementById("ball-heading");
        ballHeading.innerHTML = ballHeading.innerHTML.replace("Ball", "Ball<br>");
    }
	function isMobileDevice() {
    return /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
}

// Function to format a date to mm/dd
function formatDateToMMDD(dateString) {
    var date = new Date(dateString);
    var month = (date.getMonth() + 1).toString().padStart(2, '0'); // Months are 0-based
    var day = date.getDate().toString().padStart(2, '0');
    return month + '/' + day;
}
	$(document).ready(function(){
		
		setTimeout(function() {

		$("#featured").hide();
        $('#featured_loading').html('<span class="loader"></span>');
		$.ajax({
		    url: '/fetch-data',
		    type: 'GET',
    		dataType: 'json', // expected data type of the response
		    success: function(response) {
				// Assuming response is an array with one item
				var data = response[0];

				var id = data.id;
				var win = 0;
				var loss = 0;
		    	$('#short-desc').html(data.short_desc || '');
				$('#homelocation').text(data.homelocation || '');
				$('#homenickname').text(data.homenickname || '');
				$('#awaylocation').text(data.awaylocation || '');
				$('#awaynickname').text(data.awaynickname || '');
				$('#home1location').text(data.home1location || '');
				$('#home1nickname').text(data.home1nickname || '');
				$('#away1location').text(data.away1location || '');
				$('#away1nickname').text(data.away1nickname || '');
				$('#home2location').text(data.home2location || '');
				$('#home2nickname').text(data.home2nickname || '');
				$('#away2location').text(data.away2location || '');
				$('#away2nickname').text(data.away2nickname || '');
				$('#home3location').text(data.home3location || '');
				$('#home3nickname').text(data.home3nickname || '');
				$('#away3location').text(data.away3location || '');
				$('#away3nickname').text(data.away3nickname || '');
				$('#home4location').text(data.home4location || '');
				$('#home4nickname').text(data.home4nickname || '');
				$('#away4location').text(data.away4location || '');
				$('#away4nickname').text(data.away4nickname || '');
				$('#sdx1_position').text(data.sdx1_position || '');
				$('#sdx2_position').text(data.sdx2_position || '');
				$('#sdx3_position').text(data.sdx3_position || '');
				$('#sdx4_position').text(data.sdx4_position || '');
				$('#sdx1streak').text(data.sdx1streak || '');
				$('#sdx2streak').text(data.sdx2streak || '');
				$('#sdx3streak').text(data.sdx3streak || '');
				$('#sdx4streak').text(data.sdx4streak || '');
				$('#paw').text('$' + (data.paw || ''));
				$('#prepaid').text('$' + (data.prepaid || ''));
				$('#yday').text(data.yday || '');
				$('#streak').text(data.streak || '');
				$('#mainCapperUrl').text(data.EcapersName || '');
				$('#sdx1FirstName').text(data.sdx1FirstName || '');
				$('#sdx1LastName').text(data.sdx1LastName || '');
				$('#sdx2FirstName').text(data.sdx2FirstName || '');
				$('#sdx2LastName').text(data.sdx2LastName || '');
				$('#sdx3FirstName').text(data.sdx3FirstName || '');
				$('#sdx3LastName').text(data.sdx3LastName || '');
				$('#sdx4FirstName').text(data.sdx4FirstName || '');
				$('#sdx4LastName').text(data.sdx4LastName || '');
				$('#sdx1paw').text('$' + (data.sdx1paw || ''));
				$('#sdx2paw').text('$' + (data.sdx2paw || ''));
				$('#sdx3paw').text('$' + (data.sdx3paw || ''));
				$('#sdx4paw').text('$' + (data.sdx4paw || ''));
				$('#mainCapperUrl').attr('href', data.mainCapperUrl);
				$('#buyticket').attr('href', data.mainCapperUrl);
				$('#CapperUrl1').attr('href', data.CapperUrl1);
				$('#CapperUrl2').attr('href', data.CapperUrl2);
				$('#CapperUrl3').attr('href', data.CapperUrl3);
				$('#CapperUrl4').attr('href', data.CapperUrl4);
        		$('#dateevent').text(data.NYTime1);
        		$('#timeevent').text(data.NYTime2);

				$("#display1,#ads1").click(function() {
					// Handle the click event, for example, redirect to a specific URL
					window.location.href = data.CapperUrl1;
				});
				$("#display2,#ads2").click(function() {
					// Handle the click event, for example, redirect to a specific URL
					window.location.href = data.CapperUrl2;
				});

				$("#display3,#ads3").click(function() {
					// Handle the click event, for example, redirect to a specific URL
					window.location.href = data.CapperUrl3;
				});

				$("#display4,#ads4").click(function() {
					// Handle the click event, for example, redirect to a specific URL
					window.location.href = data.CapperUrl4;
				});

				$("#display1_mobile").click(function() {
					// Handle the click event, for example, redirect to a specific URL
					window.location.href = data.CapperUrl1;
				});
				$("#display2_mobile").click(function() {
					// Handle the click event, for example, redirect to a specific URL
					window.location.href = data.CapperUrl2;
				});

				$("#display3_mobile").click(function() {
					// Handle the click event, for example, redirect to a specific URL
					window.location.href = data.CapperUrl3;
				});

				$("#display4_mobile").click(function() {
					// Handle the click event, for example, redirect to a specific URL
					window.location.href = data.CapperUrl4;
				});
				
				$("#main_display").click(function() {
					// Handle the click event, for example, redirect to a specific URL
					window.location.href = data.mainCapperUrl;
				}); 


				if (data.result !== '') {
			    $(".ydays").css("display", "none");
			    $("#result").css("display", "block");
			    
			    var resultImage = '';
			    if (data.result === 'win') {
				    resultImage = 'money.png';
				    win += 1;
				} else if (data.result === 'loss') {
				    resultImage = 'trash.png';
				     loss += 1;
				}else if (data.result === 'rain') {
				    resultImage = 'rain.png';
				}else if (data.result === 'rain1') {
				    resultImage = 'rain1.png';
				}else if (data.result === 'push') {
				    resultImage = 'push.png';
				}

			    $('#result').attr('src', '/img/adds/' + resultImage).on('error', function() {
			        console.error('Error loading maincapper image:', '/img/adds/' + resultImage);
			    });
			} else {
			    $(".ydays").css("display", "block");
			    $("#result").css("display", "none");
			}


			if (data.result1 !== '') {
			    $("#result1_text").css("display", "none");
			    $("#sdx1paw_mobile").css("display", "none");
			    $("#result1").css("display", "block");
			    $("#result1_mobile").css("display", "block");
			    
			     var resultImage = '';
			    if (data.result1 === 'win') {
				    resultImage = 'money.png';
				    win += 1;
				} else if (data.result1 === 'loss') {
				    resultImage = 'trash.png';
				    loss += 1;
				}else if (data.result1 === 'rain') {
				    resultImage = 'rain.png';
				}else if (data.result1 === 'rain1') {
				    resultImage = 'rain1.png';
				}else if (data.result1 === 'push') {
				    resultImage = 'push.png';
				}

			    $('#result1, #result1_mobile').attr('src', '/img/adds/' + resultImage).on('error', function() {
			        console.error('Error loading maincapper image:', '/img/adds/' + resultImage);
			    });
			} else {
			    $("#result1_text").css("display", "block");
			    $("#sdx1paw_mobile").css("display", "block");
			    $("#result1").css("display", "none");
			    $("#result1_mobile").css("display", "none");
			}

			// Repeat the same pattern for other blocks

			if (data.result2 !== '') {
			    $("#result2_text").css("display", "none");
			    $("#sdx2paw_mobile").css("display", "none");
			    $("#result2").css("display", "block");
			    $("#result2_mobile").css("display", "block");
			    
			      var resultImage = '';
			    if (data.result2 === 'win') {
				    resultImage = 'money.png';
				    win += 1;
				} else if (data.result2 === 'loss') {
				    resultImage = 'trash.png';
				    loss += 1;
				}else if (data.result2 === 'rain') {
				    resultImage = 'rain.png';
				}else if (data.result2 === 'rain1') {
				    resultImage = 'rain1.png';
				}else if (data.result2 === 'push') {
				    resultImage = 'push.png';
				}

			    $('#result2, #result2_mobile').attr('src', '/img/adds/' + resultImage).on('error', function() {
			        console.error('Error loading maincapper image:', '/img/adds/' + resultImage);
			    });
			} else {
			    $("#result2_text").css("display", "block");
			    $("#sdx2paw_mobile").css("display", "block");
			    $("#result2").css("display", "none");
			    $("#result2_mobile").css("display", "none");
			}

			// Repeat the same pattern for other blocks

			if (data.result3 !== '') {
			    $("#result3_text").css("display", "none");
			    $("#sdx3paw_mobile").css("display", "none");
			    $("#result3").css("display", "block");
			    $("#result3_mobile").css("display", "block");

			      var resultImage = '';
			    if (data.result3 === 'win') {
				    resultImage = 'money.png';
				    win += 1;
				} else if (data.result3 === 'loss') {
				    resultImage = 'trash.png';
				    loss += 1;
				}else if (data.result3 === 'rain') {
				    resultImage = 'rain.png';
				}else if (data.result3 === 'rain1') {
				    resultImage = 'rain1.png';
				}else if (data.result3 === 'push') {
				    resultImage = 'push.png';
				}


			    $('#result3, #result3_mobile').attr('src', '/img/adds/' + resultImage).on('error', function() {
			        console.error('Error loading maincapper image:', '/img/adds/' + resultImage);
			    });
			} else {
			    $("#result3_text").css("display", "block");
			    $("#sdx3paw_mobile").css("display", "block");
			    $("#result3").css("display", "none");
			    $("#result3_mobile").css("display", "none");
			}

			// Repeat the same pattern for other blocks

			if (data.result4 !== '') {
			    $("#result4_text").css("display", "none");
			    $("#sdx4paw_mobile").css("display", "none");
			    $("#result4").css("display", "block");
			    $("#result4_mobile").css("display", "block");
			    
			      var resultImage = '';
			    if (data.result4 === 'win') {
				    resultImage = 'money.png';
				    win += 1;
				} else if (data.result4 === 'loss') {
				    resultImage = 'trash.png';
				    loss += 1;
				}else if (data.result4 === 'rain') {
				    resultImage = 'rain.png';
				}else if (data.result4 === 'rain1') {
				    resultImage = 'rain1.png';
				}else if (data.result4 === 'push') {
				    resultImage = 'push.png';
				}

			    $('#result4, #result4_mobile').attr('src', '/img/adds/' + resultImage).on('error', function() {
			        console.error('Error loading maincapper image:', '/img/adds/' + resultImage);
			    });
			} else {
			    $("#result4_text").css("display", "block");
			    $("#sdx4paw_mobile").css("display", "block");
			    $("#result4").css("display", "none");
			    $("#result4_mobile").css("display", "none");
			}

				// Get today's and yesterday's dates
				var today = new Date();
				var yesterday = new Date();
				yesterday.setDate(today.getDate() - 1);

				// Format today's and yesterday's dates to mm/dd
				var formattedToday = formatDateToMMDD(today);
				var formattedYesterday = formatDateToMMDD(yesterday);





				if(data.sdx1FirstName === 'ADS1' || data.sdx1FirstName === 'ADS2' || data.sdx1FirstName === 'ADS3'  || data.sdx1FirstName === 'ADS4' || data.sdx1FirstName === 'ADS5')
				{
					if (isMobileDevice()) {
						$('#ads1_image').attr('src', '/img/'+ 'adds/' +   'mobile_' + data.sdx1FirstName + '.png').on('error', function() {
							console.error('Error loading maincapper image:',  '/img/'+ data.loc1 +  data.sdx1FirstName + '.png');
						});
					} else {
						$('#ads1_image').attr('src', '/img/'+ 'adds/' + data.sdx1FirstName + '.png').on('error', function() {
							console.error('Error loading maincapper image:',  '/img/'+ data.loc1 +  data.sdx1FirstName + '.png');
						});
					}
					
					$("#ads1").show();
						$("#display1").hide();
						$("#display1_mobile").hide();
				}
				else{
					$("#ads1").hide();
					$("#display1").show();
				}
				if(data.sdx2FirstName === 'ADS1' || data.sdx2FirstName === 'ADS2' || data.sdx2FirstName === 'ADS3'  || data.sdx2FirstName === 'ADS4' || data.sdx2FirstName === 'ADS5')
				{
					if (isMobileDevice()) {
						$('#ads2_image').attr('src', '/img/'+ 'adds/' + 'mobile_' + data.sdx2FirstName + '.png').on('error', function() {
						console.error('Error loading maincapper image:',  '/img/'+ data.loc2 +  data.sdx2FirstName + '.png');
					});
					} else {
						$('#ads2_image').attr('src', '/img/'+ 'adds/' + '' + data.sdx2FirstName + '.png').on('error', function() {
						console.error('Error loading maincapper image:',  '/img/'+ data.loc2 +  data.sdx2FirstName + '.png');
					});
					}
						$("#ads2").show();
						$("#display2").hide();
						$("#display2_mobile").hide();
					
				}
				else{					
					$("#ads2").hide();
					$("#display2").show();
				}
				if(data.sdx3FirstName === 'ADS1' || data.sdx3FirstName === 'ADS2' || data.sdx3FirstName === 'ADS3'  || data.sdx3FirstName === 'ADS4' || data.sdx3FirstName === 'ADS5')
				{
					if (isMobileDevice()) {
					$('#ads3_image').attr('src', '/img/'+ 'adds/' + 'mobile_' + data.sdx3FirstName + '.png').on('error', function() {
						console.error('Error loading maincapper image:',  '/img/'+ data.loc3 +  data.sdx3FirstName + '.png');
					});
					} else {
					$('#ads3_image').attr('src', '/img/'+ 'adds/' + '' + data.sdx3FirstName + '.png').on('error', function() {
						console.error('Error loading maincapper image:',  '/img/'+ data.loc3 +  data.sdx3FirstName + '.png');
					});
					}
					$("#ads3").show();
					$("#display3").hide();
					$("#display3_mobile").hide();
					
				}
				else{					
					$("#ads3").hide();
					$("#display3").show();
				}
				if(data.sdx4FirstName === 'ADS1' || data.sdx4FirstName === 'ADS2' || data.sdx4FirstName === 'ADS3'  || data.sdx4FirstName === 'ADS4' || data.sdx4FirstName === 'ADS5')
				{
					if (isMobileDevice()) {
					$('#ads4_image').attr('src', '/img/'+ 'adds/' + 'mobile_' + data.sdx4FirstName + '.png').on('error', function() {
						console.error('Error loading maincapper image:',  '/img/'+ data.loc4 +  data.sdx4FirstName + '.png');
					});
					} else {
					$('#ads4_image').attr('src', '/img/'+ 'adds/' + '' + data.sdx4FirstName + '.png').on('error', function() {
						console.error('Error loading maincapper image:',  '/img/'+ data.loc4 +  data.sdx4FirstName + '.png');
					});
					}
					$("#ads4").show();
					$("#display4").hide();
					$("#display4_mobile").hide();
				}
				else{
					$("#ads4").hide();
					$("#display4").show();
				}

				   if (!data.homelocation) {
                    // Get the image element with id=teamhome2
                    var image = document.getElementById('teamhome');
                    // Set the width and height attributes to 100
                    image.width = 100;
                    image.height = 80;
                }
                if (!data.awaylocation) {
                    // Get the image element with id=teamhome2
                    var image = document.getElementById('teamaway');
                    // Set the width and height attributes to 100
                    image.width = 100;
                    image.height = 80;
                }

				if (!data.home1location) {
					// Get the image element with id=teamhome2
					var image = document.getElementById('teamhome2');
					// Set the width and height attributes to 100
					image.width = 100;
					image.height = 100;
				}
				if (!data.away1location) {
					// Get the image element with id=teamhome2
					var image = document.getElementById('teamaway2');
					// Set the width and height attributes to 100
					image.width = 100;
					image.height = 100;
				}

                if (!data.home2location) {
                    // Get the image element with id=teamhome2
                    var image = document.getElementById('teamhome3');
                    // Set the width and height attributes to 100
                    image.width = 100;
                    image.height = 100;
                }
                if (!data.away2location) {
                    // Get the image element with id=teamhome2
                    var image = document.getElementById('teamaway3');
                    // Set the width and height attributes to 100
                    image.width = 100;
                    image.height = 100;
                }

                if (!data.home3location) {
                    // Get the image element with id=teamhome2
                    var image = document.getElementById('teamhome4');
                    // Set the width and height attributes to 100
                    image.width = 100;
                    image.height = 100;
                }
                if (!data.away3location) {
                    // Get the image element with id=teamhome2
                    var image = document.getElementById('teamaway4');
                    // Set the width and height attributes to 100
                    image.width = 100;
                    image.height = 100;
                }

				$('#maincapper-image').attr('src', '/img/headshots/' + data.mainecapperAvatar).on('error', function() {
            		console.error('Error loading maincapper image:', '/img/headshots/' + data.mainecapperAvatar);
				});
				$('#maincapper-image2').attr('src', '/img/headshots/' + data.EcapersName1Avatar).on('error', function() {
					console.error('Error loading maincapper image:', '/img/headshots/' + data.EcapersName1Avatar);
				});
				$('#maincapper-image3').attr('src', '/img/headshots/' + data.EcapersName2Avatar).on('error', function() {
					console.error('Error loading maincapper image:', '/img/headshots/' + data.EcapersName2Avatar);
				});
				$('#maincapper-image4').attr('src', '/img/headshots/' + data.EcapersName3Avatar).on('error', function() {
					console.error('Error loading maincapper image:', '/img/headshots/' + data.EcapersName3Avatar);
				});
				$('#maincapper-image5').attr('src', '/img/headshots/' + data.EcapersName4Avatar).on('error', function() {
					console.error('Error loading maincapper image:', '/img/headshots/' + data.EcapersName4Avatar);
				});
				$('#league_img').attr('src', '/img/logos/' +  data.sport_image).on('error', function() {
					console.error('Error loading maincapper image:', '/img/logos/' +  data.sport_image);
				});
				$('#teamhome').attr('src', '/img/'+ data.location +'' +data.homeImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.location +'/' +data.homeImage);
				});
				$('#teamhome2').attr('src', '/img/'+ data.loc1 +'' + data.team1homeImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc1 +'/' + data.team1homeImage);
				});
				$('#teamhome3').attr('src', '/img/'+ data.loc2 +'' + data.team2homeImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc2 +'/' + data.team2homeImage);
				});
				$('#teamhome4').attr('src', '/img/'+ data.loc3 +'' + data.team3homeImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc3 +'/' + data.team3homeImage);
				});
				$('#teamhome5').attr('src', '/img/'+ data.loc4 +'' + data.team4homeImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc4 +'/' + data.team4homeImage);
				});
				$('#teamaway').attr('src', '/img/'+ data.location +'' + data.awayImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.location +'/' + data.awayImage);
				});
				$('#teamaway2').attr('src', '/img/'+ data.loc1 +'' + data.team1awayImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc1 +'/' + data.team1awayImage);
				});
				$('#teamaway3').attr('src', '/img/'+ data.loc2 +'' + data.team2awayImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc2 +'/' + data.team2awayImage);
				});
				$('#teamaway4').attr('src', '/img/'+ data.loc3 +'' + data.team3awayImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc3 +'/' + data.team3awayImage);
				});
				$('#teamaway5').attr('src', '/img/'+ data.loc4 +'' + data.team4awayImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc4 +'/' + data.team4awayImage);
				});


				//mobile view
				$('#teamhome2_mobile').attr('src', '/img/'+ data.loc1 +'/' + data.team1homeImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc1 +'/' + data.team1homeImage);
				});
				$('#teamaway2_mobile').attr('src', '/img/'+ data.loc1 +'/' + data.team1awayImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc1 +'/' + data.team1awayImage);
				});
				$('#teamhome3_mobile').attr('src', '/img/'+ data.loc2 +'/' + data.team2homeImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc2 +'/' + data.team2homeImage);
				});
				$('#teamaway3_mobile').attr('src', '/img/'+ data.loc2 +'/' + data.team2awayImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc2 +'/' + data.team2awayImage);
				});
				$('#teamhome4_mobile').attr('src', '/img/'+ data.loc3 +'/' + data.team3homeImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc3 +'/' + data.team3homeImage);
				});
				$('#teamaway4_mobile').attr('src', '/img/'+ data.loc3 +'/' + data.team3awayImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc3 +'/' + data.team3awayImage);
				});
				$('#teamhome5_mobile').attr('src', '/img/'+ data.loc4 +'/' + data.team4homeImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc4 +'/' + data.team4homeImage);
				});
				$('#teamaway5_mobile').attr('src', '/img/'+ data.loc4 +'/' + data.team4awayImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc4 +'/' + data.team4awayImage);
				});
				$('#maincapper-image2_mobile').attr('src', '/img/headshots/' + data.EcapersName1Avatar).on('error', function() {
					console.error('Error loading maincapper image:', '/img/headshots/' + data.EcapersName1Avatar);
				});
				$('#maincapper-image3_mobile').attr('src', '/img/headshots/' + data.EcapersName2Avatar).on('error', function() {
					console.error('Error loading maincapper image:', '/img/headshots/' + data.EcapersName2Avatar);
				});
				$('#maincapper-image4_mobile').attr('src', '/img/headshots/' + data.EcapersName3Avatar).on('error', function() {
					console.error('Error loading maincapper image:', '/img/headshots/' + data.EcapersName3Avatar);
				});
				$('#maincapper-image5_mobile').attr('src', '/img/headshots/' + data.EcapersName4Avatar).on('error', function() {
					console.error('Error loading maincapper image:', '/img/headshots/' + data.EcapersName4Avatar);
				});

        		$('#sdx1streak_mobile').text(data.sdx1streak);
        		$('#sdx1FirstName_mobile').text(data.sdx1FirstName);
        		$('#sdx1LastName_mobile').text(data.sdx1LastName);
        		$('#sdx1paw_mobile').text('$' + data.sdx1paw);
        		$('#sdx1_position_mobile').text(data.sdx1_position);


        		$('#sdx2streak_mobile').text(data.sdx2streak);
        		$('#sdx2FirstName_mobile').text(data.sdx2FirstName);
        		$('#sdx2LastName_mobile').text(data.sdx2LastName);
        		$('#sdx2paw_mobile').text('$' + data.sdx2paw);
        		$('#sdx2_position_mobile').text(data.sdx2_position);


        		$('#sdx3streak_mobile').text(data.sdx3streak);
        		$('#sdx3FirstName_mobile').text(data.sdx3FirstName);
        		$('#sdx3LastName_mobile').text(data.sdx3LastName);
        		$('#sdx3paw_mobile').text('$' + data.sdx3paw);
        		$('#sdx3_position_mobile').text(data.sdx3_position);


        		$('#sdx4streak_mobile').text(data.sdx4streak);
        		$('#sdx4FirstName_mobile').text(data.sdx4FirstName);
        		$('#sdx4LastName_mobile').text(data.sdx4LastName);
        		$('#sdx4paw_mobile').text('$' + data.sdx4paw);
        		$('#sdx4_position_mobile').text(data.sdx4_position);
				

				
		$("#featured_loading").hide();
		$("#featured").show();
		    },
		    error: function(xhr, status, error) {
        // Handle error response
        console.error(xhr.responseText); // Log the error response to the console
        // You can display an error message or take other actions as needed
    }
		});

		


	});
 }, 2000);
	// Wait for the page to finish loading
window.addEventListener('load', function() {
    // Get the current URL
    var currentURL = window.location.href;

    // Check if the URL contains the fragment identifier "#spotlight"
    if (currentURL.includes("#spotlight")) {
        // Get a reference to the element with id "spotlight"
        var spotlightSection = document.getElementById('spotlight');

        // Check if the section exists
        if (spotlightSection) {
            // Use a setTimeout to ensure that the scroll to the new section happens after the initial scroll to the "spotlight" section
            setTimeout(function() {
                // Get a reference to the element you want to navigate to
                var newSection = document.getElementById('spotlight');

                // Use the scrollIntoView method to scroll to that element
                newSection.scrollIntoView({ behavior: 'smooth' });
            }, 500); // You may adjust the delay (in milliseconds) based on your needs
        }
    }
	else if (currentURL.includes("#performancecenter")) {
        // Get a reference to the element with id "spotlight"
        var spotlightSection = document.getElementById('winloss');

        // Check if the section exists
        if (spotlightSection) {
            // Use a setTimeout to ensure that the scroll to the new section happens after the initial scroll to the "spotlight" section
            setTimeout(function() {
                // Get a reference to the element you want to navigate to
                var newSection = document.getElementById('winloss');

                // Use the scrollIntoView method to scroll to that element
                newSection.scrollIntoView({ behavior: 'smooth' });
            }, 500); // You may adjust the delay (in milliseconds) based on your needs
        }
    }
});

</script>

@endsection