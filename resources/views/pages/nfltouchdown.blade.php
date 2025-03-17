@extends('layouts.default')
@section('content')


	<style>
        * {
    margin: 0;
    padding: 0;
    scroll-behavior: smooth;
}
ul {
    margin: 0;
}
h6 {
    margin: 0;
}
body {
    box-sizing: border-box;
}
tbody {
    font-size: xx-small;
}
.table>:not(caption)>*>* {
    padding: 0;
}
.col-md-6.cowboys-table.col-sm-12.pt-4 {
    padding: 5px;
}
img.img-fluid.d-block.mx-auto {
    max-width: 100px;
}

/*Table of Contents*/
.sports_bg_logo {
  background-image: url({{ asset('img/helmets/backgroundWithLogo.png') }});
  background-position: center;
  background-size: cover;
  padding: 2.5rem 0;
}
h2.sports_heading_top {
  color: white;
  text-align: center;
  padding-top: 20px;
}

.sports_bg {
  background-image: url({{ asset('img/helmets/sportsdata_bg.png') }});
  /* background-position: center; */
  background-size: cover;
  padding: 2.5rem 0;
  width: 100%;
  margin-top: 1rem;
}
h2.sports_heading_bottom {
  color: white;
  text-align: center;
  /* padding-top: 20px; */
}

.custom-checkbox .custom-control-input:checked~.custom-control-label::before {
    /* background-color: #000000; */
    background-color: #ff6000;
    /* border: unset; */
    border-radius: 50%;
    /* padding: 0.7rem; */
}

.custom-control-label::before {
    top: 0.4rem !important;
    left: -1.6rem !important;
    width: 2.3rem !important;
    height: 2rem !important;
    border: 4px solid #554186;
}
.custom-control-label::after {
    top: 0.3rem !important;
    left: -1.2rem !important;
    width: 1.5rem !important;
    height: 2rem !important;
}

.custom-control {
    margin-right: 0.5rem;
    padding-left: 2.7rem;
    padding-bottom: 3rem;
}

.custom-checkbox .custom-control-label::before {
    border-radius: 50% !important;
}


/* img.img-fluid.sports_interactive {
    width: 100%;
    margin-top: 1rem;
}
img.img-fluid.sports_interactive_tallies {
    width: 650px;
    margin-top: 1rem;
}
img.img-fluid.sports_interactive_overtime {
    width: 650px;
    margin-top: 1rem;
} */
/* img.img-fluid.sports_tableOfcontents {
    width: 636px;
    margin-top: 1rem;
}
img.img-fluid.sports_abbrev {
    width: 660px;
    margin-top: 1rem;
} */
.box-lightblue-top {
    border: 1px solid #A3B1C4;
    border-radius: 15px;
    padding: 2px;
    margin: 1rem 0rem 1rem 0rem;
}
.box-lightblue-top h6 {
    font-size: 10px;
    text-align: center;
    color: #717171;
    font-weight: 800;
}
.box-violet-top {
    border: 1px solid #574387;
    border-radius: 15px;
    padding: 1rem 0rem 0.5rem 0rem;
}
.box-violet-top h4.sportsdata {
    color: #A72BBC;
    text-transform: uppercase;
}
.box-violet-top p.sportsdata-subtitle {
    color: #CC9B76;
    font-size: 10px;
    text-transform: uppercase;
}
.box-lightblue-col-top {
    border: 1px solid #A3B1C4;
    border-radius: 15px;
    padding: 4rem 0rem 4rem 0rem;
}
.box-lightblue-col-top h4.interactive {
    text-align: center;
    color: #717171;
    font-weight: 700;
}
.box-lightblue-col-bottom {
    border: 1px solid #A3B1C4;
    border-radius: 15px;
    padding: 1rem 0rem 1rem 0rem;
}
.box-lightblue-col-bottom h4.interactive {
    text-align: center;
    color: #717171;
    font-weight: 700;
    padding: 0.9rem;
}
.box-lightblue-small {
    border: 1px solid #A3B1C4;
    border-radius: 15px;
    padding: 2.2rem 0rem 2.2rem 0rem;
}
.box-lightblue-small h6 {
    font-size: 12px;
    color: #717171;
    font-weight: 700;
    text-align: center;
    padding: 1rem;
}
.hr-line {
    border-top: 3px solid #577293;
    border-bottom: 3px solid #577293;
}
.box-hr-line {
    border-top: 3px solid #577293;
}
.circle-img {
    padding: 2rem 0rem 2rem 0rem;
}
.border-line {
    border-top: 3px solid #577293;
    border-bottom: 3px solid #577293;
    padding: 0.5rem;
    margin: 2rem 0rem 1rem 0rem;
}
b.text-red {
    font-size: 24px;
    vertical-align: middle;
    color: #D2232A;
}
.welcome-container {
    display: flex;
    align-items: start;
  }
ul.list-unstyled.context {
    font-weight: 700;
    font-size: 13px;
}
ul.list-unstyled.context li p {
  margin-bottom: 0.7rem;
}
.box-lightyellow {
    background-color: #F8F5DD;
}
.box-lightyellow h6.heading-text {
    font-size: 15px;
    font-weight: 800;
    padding-left: 2.5rem;
}
.box-lightyellow h6 {
    font-size: 11px;
    font-weight: 700;
    text-align: start;
    padding: 0.6rem;
} 
ul.list-unstyled.legend h6 {
    font-size: 10px;
    text-align: left;
    color: #000000;
    line-height: 1.5em;
}
b.text-red-text {
    color: #D2232A;
    text-align: center;
    font-size: 10px;
}
.legends {
    display: flex;
    flex-wrap: nowrap;
}
.legends-contents {
    display: flex;
    justify-content: center;
}
.legends-border {
    border-bottom: 3px solid #577293;
    border-left: 3px solid #577293;
    border-right: 3px solid #577293;
    margin: 0;
    padding: 1.3rem;
    width: 800px;
}

/*Table of Contents*/

/*Table 1 Cowboys Blue CSS start*/
thead.custom-head-txt {
    font-size: x-small;
    background-color: #1B3A6A;
    color: white;
}
th.text-blue-highlight {
    font-size: 10px;
    color: #1B3A6A;
    font-weight: 800;
    background-color: #D3DAE4;
}
th.text-blue-highlight-up {
    font-size: 10px;
    color: #1B3A6A;
    font-weight: 800;
    text-transform: uppercase;
    background-color: #D3DAE4;
}
td.text-black-sm {
    font-size: 10px;
    font-weight: 800;
    border-left: 1px solid #000000;
    border-right: 1px solid #000000;
}
td.text-black-sm-borderl {
    font-size: 10px;
    font-weight: 800;
    border-left: 1px solid #000000;
}
td.text-black-sm.score {
    text-align: center;
}
td.text-black-sm-noborder {
    font-size: 10px;
    font-weight: 800;
    text-align: center;
}
tr.divider-bottom {
    border-bottom: 1px solid #AFBFCE;
}
.box-white-top {
    border: 1px solid #1B3A6A;
    border-radius: 15px;
    padding: 2px;
}
.box-white-top h6 {
    font-size: 10px;
    text-align: center;
    color: #1B3A6A;
    font-weight: 800;
}
table.table.first-table-border {
    border: 2px solid #000000;
}
th.head-blue-text {
    background-color: #D3DAE4;
    color: #000;
}
.box-blue-top {
    background-color: #1B3A6A;
    border-radius: 10px;
    padding: 6px;
    color: white;
    margin-inline: auto;
}
.box-blue-top h6 {
    text-align: center;
    margin: 0;
    font-size: 12px;
    font-weight: 700;
}
.box-blue-bottom {
    background-color: #1B3A6A;
    border-radius: 10px;
    padding: 7px 13px;
    color: white;
    margin-inline: auto;
    width: 100%;
}
.box-blue-bottom h6 {
    text-align: left;
    margin: 0;
    font-size: 12px;
    line-height: 1.5;
    font-weight: 700;
    padding-left: 10px;
}
.box-blue-bottom h6.heading-text-white {
    font-size: 12px;
    text-transform: uppercase;
    margin: 0px 0px 10px 0px;
    font-weight: 700;
}
.box-blue-cowboys-top {
    background-color: #D3DAE4;
    border: 1px solid #1B3A6A;
    border-radius: 15px;
    padding: 0.1rem 0.5rem;
    width: 100%;
}
.box-blue-cowboys-top h6.text-center.cowboy-heading-text {
    font-size: 12px;
    text-transform: uppercase;
    color: #1B3A6A;
    font-weight: 800;
}
.box-blue-cowboys-top h6.cowboy-score {
    font-size: 10px;
    color: #000000;
    font-weight: 800;
}
.box-blue-cowboys-bottom {
    background-color: #D3DAE4;
    border: 1px solid #1B3A6A;
    border-radius: 15px;
    padding: 0.1rem 0.5rem;
    width: 100%;
}
.box-blue-cowboys-bottom h6.text-center.cowboy-heading-text {
    font-size: 12px;
    text-transform: uppercase;
    color: #1B3A6A;
    font-weight: 800;
}
.box-blue-cowboys-bottom h6.cowboy-score {
    font-size: 10px;
    color: #000000;
    font-weight: 800;
}
h6.cowboy-score {
    font-size: 10px;
    font-weight: 800;
    line-height: 1.4;
}
/*Table 1 Cowboys Blue CSS end*/


/*Table 1 Eagles Green CSS start*/
thead.custom-head-txt {
    font-size: x-small;
    background-color: #1B3A6A;
    color: white;
}
th.text-green-highlight {
    font-size: 10px;
    color: #ffffff;
    font-weight: 700;
    background-color: #2B6B6B;
}
th.text-green-highlight-up {
    font-size: 10px;
    color: #ffffff;
    font-weight: 700;
    /*text-transform: uppercase;*/
    background-color: #2B6B6B;
}
td.text-black-sm {
    font-size: 10px;
    font-weight: 800;
    border-left: 1px solid #000000;
    border-right: 1px solid #000000;
}
td.text-black-sm-borderl {
    font-size: 10px;
    font-weight: 800;
    border-left: 1px solid #000000;
}
td.text-black-sm.score {
    text-align: center;
}
td.text-black-sm-noborder {
    font-size: 10px;
    font-weight: 800;
    text-align: center;
}
tr.divider-bottom {
    border-bottom: 1px solid #AFBFCE;
}
.box-white-top-green {
    border: 1px solid #1B3A6A;
    border-radius: 15px;
    padding: 2px;
}
.box-white-top-green h6 {
    font-size: 9px;
    text-align: center;
    color: #B21E3D ;
    font-weight: 800;
}
table.table.first-table-border {
    border: 2px solid #000000;
}
th.head-green-text {
    background-color: #8AA1B8;
    color: white;
}
.box-green-top {
    background-color: #2B6B6B ;
    border-radius: 10px;
    padding: 6px;
    color: white;
    margin-inline: auto;
}
.box-green-top h6 {
    text-align: center;
    margin: 0;
    font-size: 12px;
    font-weight: 700;
}
.box-green-bottom {
    background-color: #2B6B6B;
    border-radius: 10px;
    padding: 6px 13px;
    color: white;
    width: 100%;
    margin-inline: auto;
}
.box-green-bottom h6 {
    text-align: left;
    margin: 0;
    font-size: 12px;
    line-height: 1.5;
    font-weight: 700;
    padding-left: 10px;
}
.box-green-bottom h6.heading-text-white {
    font-size: 12px;
    text-transform: uppercase;
    margin: 0px 0px 10px 0px;
    font-weight: 700;
}
.box-green-eagles-top {
    background-color: #D3DAE4;
    border: 1px solid #2B6B6B;
    border-radius: 15px;
    padding: 0.1rem 0.5rem;
    width: 100%;
}
.box-green-eagles-top h6.text-center.eagle-heading-text {
    font-size: 12px;
    text-transform: uppercase;
    color: #2B6B6B;
    font-weight: 800;
}
.box-green-eagles-top h6.eagle-score {
    font-size: 10px;
    color: #000000;
    font-weight: 800;
}
.box-green-eagles-bottom {
    background-color: #D3DAE4;
    border: 1px solid #2B6B6B;
    border-radius: 15px;
    padding: 0.1rem 0.5rem;
    margin: 0px 13px 0px 13px;
    width: 100%;
}
.box-green-eagles-bottom h6.text-center.eagle-heading-text {
    font-size: 12px;
    text-transform: uppercase;
    color: #2B6B6B;
    font-weight: 800;
}
.box-green-eagles-bottom h6.eagle-score {
    font-size: 10px;
    color: #000000;
    font-weight: 800;
}
h6.eagle-score {
    font-size: 10px;
    font-weight: 800;
    line-height: 1.4;
}
/*Table 1 Eagles Green CSS end*/


/*Table 2 Giants Green CSS start*/
thead.custom-head-txt {
    font-size: x-small;
    background-color: #1B3A6A;
    color: white;
}
th.text-red-highlight {
    font-size: 10px;
    color: #ffffff;
    font-weight: 700;
    background-color: #B21E3D;
}
th.text-red-highlight-up {
    font-size: 10px;
    color: #ffffff;
    font-weight: 700;
    text-transform: uppercase;
    background-color: #B21E3D;
}
td.text-black-sm {
    font-size: 10px;
    font-weight: 800;
    border-left: 1px solid #000000;
    border-right: 1px solid #000000;
}
td.text-black-sm-borderl {
    font-size: 10px;
    font-weight: 800;
    border-left: 1px solid #000000;
}
td.text-black-sm.score {
    text-align: center;
}
td.text-black-sm-noborder {
    font-size: 10px;
    font-weight: 800;
    text-align: center;
}
tr.divider-bottom {
    border-bottom: 1px solid #AFBFCE;
}
.box-white-top-red {
    border: 1px solid #2E6B6B;
    border-radius: 15px;
    padding: 2px;
}
.box-white-top-red h6 {
    font-size: 10px;
    text-align: center;
    color: #2E6B6B;
    font-weight: 800;
}
table.table.first-table-border {
    border: 2px solid #000000;
}
th.head-green-text {
    background-color: #8AA1B8;
    color: white;
}
.box-red-top {
    background-color: #B21E3D;
    border-radius: 10px;
    padding: 6px;
    color: white;
    width: 100%;
}
.box-red-top h6 {
    text-align: center;
    margin: 0;
    font-size: 12px;
    font-weight: 700;
}
.box-red-bottom {
    background-color: #1B3A6A;
    border-radius: 10px;
    padding: 7px 13px;
    color: white;
    width: 100%;
    margin-inline: auto;
}
.box-red-bottom h6 {
    text-align: left;
    margin: 0;
    font-size: 12px;
    line-height: 1.5;
    font-weight: 700;
}
.box-red-bottom h6.heading-text-white {
    font-size: 12px;
    text-transform: uppercase;
    margin: 0px 0px 10px 0px;
    font-weight: 700;
}
.box-red-giants-top {
    background-color: #D3DAE4;
    border: 1px solid #2B6B6B;
    border-radius: 15px;
    padding: 0.1rem 0.5rem;
    width: 100%;
}
.box-red-giants-top h6.text-center.giant-heading-text {
    font-size: 12px;
    text-transform: uppercase;
    color: #B21E3D;
    font-weight: 800;
}
.box-red-giants-top h6.giant-score {
    font-size: 10px;
    color: #000000;
    font-weight: 800;
}
.box-red-giants-bottom {
    background-color: #D3DAE4;
    border: 1px solid #2B6B6B;
    border-radius: 15px;
    padding: 0.1rem 0.5rem;
    margin: 0px 13px 0px 13px;
    width: 100%;
}
.box-red-giants-bottom h6.text-center.giant-heading-text {
    font-size: 12px;
    text-transform: uppercase;
    color: #2B6B6B;
    font-weight: 800;
}
.box-red-giants-bottom h6.giant-score {
    font-size: 10px;
    color: #000000;
    font-weight: 800;
}
h6.giant-score {
    font-size: 10px;
    font-weight: 800;
    line-height: 1.4;
}
/*Table 2 Giants Green CSS end*/


/*Table 2 Commanders Green CSS start*/
thead.custom-head-txt {
    font-size: x-small;
    background-color: #1B3A6A;
    color: white;
}
th.text-maroon-highlight {
    font-size: 10px;
    color: #ffffff;
    font-weight: 700;
    background-color: #913A3E;
}
th.text-maroon-highlight-up {
    font-size: 10px;
    color: #ffffff;
    font-weight: 700;
    text-transform: uppercase;
    background-color: #913A3E;
}
td.text-black-sm {
    font-size: 10px;
    font-weight: 800;
    border-left: 1px solid #000000;
    border-right: 1px solid #000000;
}
td.text-black-sm-borderl {
    font-size: 10px;
    font-weight: 800;
    border-left: 1px solid #000000;
}
td.text-black-sm.score {
    text-align: center;
}
td.text-black-sm-noborder {
    font-size: 10px;
    font-weight: 800;
    text-align: center;
}
tr.divider-bottom {
    border-bottom: 1px solid #AFBFCE;
}
.box-white-top-maroon {
    border: 1px solid #913A3E;
    border-radius: 15px;
    padding: 2px;
}
.box-white-top-maroon h6 {
    font-size: 9px;
    text-align: center;
    color: #913A3E;
    font-weight: 800;
}
table.table.first-table-border {
    border: 2px solid #000000;
}
th.head-yellow-text {
    background-color: #913A3E;
    color: white;
}
.box-maroon-top {
    background-color: #913A3E;
    border-radius: 10px;
    padding: 6px;
    color: white;
    width: 100%;
}
.box-maroon-top h6 {
    text-align: center;
    margin: 0;
    font-size: 12px;
    font-weight: 700;
}
.box-maroon-bottom {
    background-color: #913A3E;
    border-radius: 10px;
    padding: 7px 13px;
    color: white;
    width: 100%;
    margin-inline: auto;
}
.box-maroon-bottom h6 {
    text-align: left;
    margin: 0;
    font-size: 12px;
    line-height: 1.5;
    font-weight: 700;
    padding-left: 10px;
}
.box-maroon-bottom h6.heading-text-white {
    font-size: 12px;
    text-transform: uppercase;
    margin: 0px 0px 10px 0px;
    font-weight: 700;
}
.box-maroon-commanders-top {
    background-color: #ffffff;
    border: 1px solid #F5BC36;
    border-radius: 15px;
    padding: 0.1rem 0.5rem;
    width: 100%;
}
.box-maroon-commanders-top h6.text-center.commander-heading-text {
    font-size: 11px;
    text-transform: uppercase;
    color: #B21E3D;
    font-weight: 800;
}
.box-maroon-commanders-top h6.commander-score {
    font-size: 10px;
    color: #000000;
    font-weight: 800;
}
.box-maroon-commanders-bottom {
    background-color: #ffffff;
    border: 1px solid #F5BC36;
    border-radius: 15px;
    padding: 0.1rem 0.5rem;
    margin: 0px 13px 0px 13px;
    width: 100%;
}
.box-maroon-commanders-bottom h6.text-center.commander-heading-text {
    font-size: 11px;
    text-transform: uppercase;
    color: #B21E3D;
    font-weight: 800;
}
.box-maroon-commanders-bottom h6.commander-score {
    font-size: 10px;
    color: #000000;
    font-weight: 800;
}
h6.commander-score {
    font-size: 10px;
    font-weight: 800;
    line-height: 1.4;
}
/*Table 2 Commanders Green CSS end*/


/*Table 3 Cardinals Red CSS start*/
thead.custom-head-txt {
    font-size: x-small;
    background-color: #1B3A6A;
    color: white;
}
th.text-grey-highlight {
    font-size: 10px;
    color: #B21E3D;
    font-weight: 700;
    background-color: #D3DAE4;
}
th.text-grey-highlight-up {
    font-size: 10px;
    color: #B21E3D;
    font-weight: 700;
    text-transform: uppercase;
    background-color: #D3DAE4;
}
td.text-black-sm {
    font-size: 10px;
    font-weight: 800;
    border-left: 1px solid #000000;
    border-right: 1px solid #000000;
}
td.text-black-sm-borderl {
    font-size: 10px;
    font-weight: 800;
    border-left: 1px solid #000000;
}
td.text-black-sm.score {
    text-align: center;
}
td.text-black-sm-noborder {
    font-size: 10px;
    font-weight: 800;
    text-align: center;
}
tr.divider-bottom {
    border-bottom: 1px solid #AFBFCE;
}
.box-grey-top {
    border: 1px solid #F5BC36;
    border-radius: 15px;
    padding: 2px;
}
.box-grey-top h6 {
    font-size: 10px;
    text-align: center;
    color: #B21E3D;
    font-weight: 800;
}
table.table.first-table-border {
    border: 2px solid #000000;
}
th.head-red-text {
    background-color: #B21E3D;
    color: white;
}
.box-red-top {
    background-color: #B21E3D;
    border-radius: 10px;
    padding: 6px;
    color: white;
    width: 100%;
}
.box-red-top h6 {
    text-align: center;
    margin: 0;
    font-size: 12px;
    font-weight: 700;
}
.box-red-bottom {
    background-color: #B21E3D;
    border-radius: 10px;
    padding: 7px 13px;
    color: white;
    width: 100%;
    margin-inline: auto;
}
.box-red-bottom h6 {
    text-align: left;
    margin: 0;
    font-size: 12px;
    line-height: 1.5;
    font-weight: 700;
    padding-left: 10px;
}
.box-red-bottom h6.heading-text-white {
    font-size: 12px;
    text-transform: uppercase;
    margin: 0px 0px 10px 0px;
    font-weight: 700;
}
.box-red-cardinals-top {
    background-color: #D3DAE4;
    border: 1px solid #B21E3D;
    border-radius: 15px;
    padding: 0.1rem 0.5rem;
    width: 100%;
}
.box-red-cardinals-top h6.text-center.cardinal-heading-text {
    font-size: 12px;
    text-transform: uppercase;
    color: #B21E3D;
    font-weight: 800;
}
.box-red-cardinals-top h6.cardinal-score {
    font-size: 10px;
    color: #000000;
    font-weight: 800;
}
.box-red-cardinals-bottom {
    background-color: #D3DAE4;
    border: 1px solid #B21E3D;
    border-radius: 15px;
    padding: 0.1rem 0.5rem;
    margin: 0px 13px 0px 13px;
    width: 100%;
}
.box-red-cardinals-bottom h6.text-center.cardinal-heading-text {
    font-size: 12px;
    text-transform: uppercase;
    color: #B21E3D;
    font-weight: 800;
}
.box-red-cardinals-bottom h6.cardinal-score {
    font-size: 10px;
    color: #000000;
    font-weight: 800;
}
h6.cardinal-score {
    font-size: 10px;
    font-weight: 800;
    line-height: 1.4;
}

.team-game-home-away { 
  padding: 0;
}

.team-game-results { 
  padding-inline: 0 !important;
}
/*Table 3 Cardinals Red CSS end*/


/*Media Queries*/
@media only screen and (max-width: 767px) {

      
  .breadcrumb-content li,.breadcrumb-content a {            
           font-size: 12px !important;
        }


    .team-scoring {
        width: 23% !important;
    }
    .team-versus {
        width: 54% !important;
    }
    .helmet-img-helmet {
        width: 35% !important;
    }
    .team-game-tendencies {
        width: 65% !important
    }
    .team-game-loss {
        width: 80% !important;
    }
    .team-game-score {
        width: 20% !important;
    }
    .team-game-scoring {
        display: flex !important;
        flex-wrap: nowrap !important; 
    }
    .team-game-results {
        display: flex !important;
        flex-wrap: nowrap !important;
        padding: 10px 10px 10px 20px!important;
    }
    .team-game-3 {
        width: 33.333% !important;
    }
    .team-game-home {
        width: 50% !important;
    }
    .team-game-tallies {
        width: 50% !important;
    }
    .team-game-home-away {
        width: 75% !important;
    }
    .team-game-away-tallies {
        width: 25% !important;
    }
    .team-game-hfavs {
        width: 33.333% !important;
    }
}


@media only screen and (width: 1024px) {
    /******Cowboys*******/
    .container {
        margin: 0 auto !important;
        max-width: 100% !important;
    }

    .box-white-top h6 {
        font-size: 7px !important;
    }
    thead.custom-head-txt {
        font-size: 7px !important;
    }
    td.text-black-sm-borderl {
        font-size: 8px !important;
    }
    td.text-black-sm {
        font-size: 8px !important;
    }
    td.text-black-sm-noborder {
        font-size: 8px !important;
    }
    th.text-blue-highlight-up {
        font-size: 8px !important;
    }
    th.text-blue-highlight {
        font-size: 8px !important;
    }


    img.img-fluid.d-block.mx-auto {
        max-width: 80px !important;
    }
    .box-blue-top h6 {
        font-size: 8px !important;
    }
    .box-blue-top {
        width: 255px !important;
    }
    .box-blue-cowboys-top {
        width: 163px !important;
    }
    .box-blue-cowboys-top h6.text-center.cowboy-heading-text {
        font-size: 10px;
    }
    h6.cowboy-score {
        font-size: 7px !important;
    }
    .box-blue-cowboys-bottom h6.text-center.cowboy-heading-text {
        font-size: 9px !important;
    }
    .box-blue-cowboys-bottom {
        width: 255px !important;
    }
    .box-blue-bottom {
        padding: 5px 13px !important;
        width: 255px !important;
    }
    .box-blue-bottom h6 {
        font-size: 9px !important;
    }
     /******Cowboys*******/


    /******Eagles*******/
    .box-white-top-green h6 {
        font-size: 8px !important;
    }
    thead.custom-head-txt {
        font-size: 8px !important;
    }
    td.text-black-sm-borderl {
        font-size: 8px !important;
    }
    td.text-black-sm {
        font-size: 8px !important;
    }
    td.text-black-sm-noborder {
        font-size: 8px !important;
    }
    th.text-green-highlight-up {
        font-size: 8px !important;
    }
    th.text-green-highlight {
        font-size: 9px !important;
    }


    .box-green-top h6 {
        font-size: 9px !important;
    }
    .box-green-top {
        width: 285px !important;
    }
    .box-green-eagles-top {
        width: 181px !important;
    }
    .box-green-eagles-top h6.text-center.eagle-heading-text {
        font-size: 11px;
    }
    h6.eagle-score {
        font-size: 8px !important;
    }
    .box-green-eagles-bottom h6.text-center.eagle-heading-text {
        font-size: 11px !important;
    }
    .box-green-eagles-bottom {
        width: 285px !important;
    }
    .box-green-bottom {
        padding: 5px 13px !important;
        width: 285px !important;
    }
    .box-green-bottom h6 {
        font-size: 9px !important;
    }
    /******Eagles*******/


    /******Giants*******/
    .box-white-top-red h6 {
        font-size: 8px !important;
    }
    thead.custom-head-txt {
        font-size: 8px !important;
    }
    td.text-black-sm-borderl {
        font-size: 8px !important;
    }
    td.text-black-sm {
        font-size: 8px !important;
    }
    td.text-black-sm-noborder {
        font-size: 8px !important;
    }
    th.text-red-highlight-up {
        font-size: 8px !important;
    }
    th.text-red-highlight {
        font-size: 9px !important;
    }


    .box-red-top h6 {
        font-size: 9px !important;
    }
    .box-red-top {
        width: 285px !important;
    }
    .box-red-giants-top {
        width: 181px !important;
    }
    .box-red-giants-top h6.text-center.giant-heading-text {
        font-size: 10px !important;
    }
    h6.giant-score {
        font-size: 8px !important;
    }
    .box-red-giants-bottom h6.text-center.giant-heading-text {
        font-size: 10px !important;
    }
    .box-red-giants-bottom {
        width: 285px !important;
    }
    .box-green-bottom {
        padding: 5px 13px !important;
        width: 285px !important;
    }
    .box-green-bottom h6 {
        font-size: 9px !important;
    }
    /******Giants*******/


    /******Commanders*******/
    .box-white-top-maroon h6 {
        font-size: 7px !important;
    }
    thead.custom-head-txt {
        font-size: 8px !important;
    }
    td.text-black-sm-borderl {
        font-size: 8px !important;
    }
    td.text-black-sm {
        font-size: 8px !important;
    }
    td.text-black-sm-noborder {
        font-size: 8px !important;
    }
    th.text-maroon-highlight-up {
        font-size: 8px !important;
    }
    th.text-maroon-highlight {
        font-size: 9px !important;
    }


    .box-maroon-top h6 {
        font-size: 9px !important;
    }
    .box-maroon-top {
        width: 285px !important;
    }
    .box-maroon-commanders-top {
        width: 181px !important;
    }
    .box-maroon-commanders-top h6.text-center.commander-heading-text {
        font-size: 10px !important;
    }
    h6.commander-score {
        font-size: 8px !important;
    }
    .box-maroon-commanders-bottom h6.text-center.commander-heading-text {
        font-size: 10px !important;
    }
    .box-maroon-commanders-bottom {
        width: 285px !important;
    }
    .box-maroon-bottom {
        padding: 5px 13px !important;
        width: 285px !important;
    }
    .box-maroon-bottom h6 {
        font-size: 9px !important;
    }
    /******Commanders*******/


    /******Cardinals*******/
    .box-grey-top h6 {
        font-size: 7px !important;
    }
    thead.custom-head-txt {
        font-size: 8px !important;
    }
    td.text-black-sm-borderl {
        font-size: 8px !important;
    }
    td.text-black-sm {
        font-size: 8px !important;
    }
    td.text-black-sm-noborder {
        font-size: 8px !important;
    }
    th.text-grey-highlight-up {
        font-size: 8px !important;
    }
    th.text-grey-highlight {
        font-size: 9px !important;
    }


    .box-red-top h6 {
        font-size: 9px !important;
    }
    .box-red-top {
        width: 285px !important;
    }
    .box-red-cardinals-top {
        width: 181px !important;
    }
    .box-red-cardinals-top h6.text-center.cardinal-heading-text {
        font-size: 10px !important;
    }
    h6.cardinal-score {
        font-size: 8px !important;
    }
    .box-red-cardinals-bottom h6.text-center.cardinal-heading-text {
        font-size: 10px !important;
    }
    .box-red-cardinals-bottom {
        width: 285px !important;
    }
    .box-red-bottom {
        padding: 5px 13px !important;
        width: 285px !important;
    }
    .box-red-bottom h6 {
        font-size: 9px !important;
    }
    /******Cardinals*******/
}


@media only screen and (width: 1200px) {
    /******Cowboys*******/
    .box-white-top h6 {
        font-size: 8px !important;
    }
    thead.custom-head-txt {
        font-size: 8px !important;
    }
    td.text-black-sm-borderl {
        font-size: 8px !important;
    }
    td.text-black-sm {
        font-size: 8px !important;
    }
    td.text-black-sm-noborder {
        font-size: 8px !important;
    }
    th.text-blue-highlight-up {
        font-size: 8px !important;
    }
    th.text-blue-highlight {
        font-size: 9px !important;
    }


    .box-blue-top h6 {
        font-size: 9px !important;
    }
    .box-blue-top {
        width: 285px !important;
    }
    .box-blue-cowboys-top {
        width: 181px !important;
    }
    .box-blue-cowboys-top h6.text-center.cowboy-heading-text {
        font-size: 11px;
    }
    h6.cowboy-score {
        font-size: 8px !important;
    }
    .box-blue-cowboys-bottom h6.text-center.cowboy-heading-text {
        font-size: 11px !important;
    }
    .box-blue-cowboys-bottom {
        width: 285px !important;
    }
    .box-blue-bottom {
        padding: 5px 13px !important;
        width: 285px !important;
    }
    .box-blue-bottom h6 {
        font-size: 9px !important;
    }
     /******Cowboys*******/


    /******Eagles*******/
    .box-white-top-green h6 {
        font-size: 8px !important;
    }
    thead.custom-head-txt {
        font-size: 8px !important;
    }
    td.text-black-sm-borderl {
        font-size: 8px !important;
    }
    td.text-black-sm {
        font-size: 8px !important;
    }
    td.text-black-sm-noborder {
        font-size: 8px !important;
    }
    th.text-green-highlight-up {
        font-size: 8px !important;
    }
    th.text-green-highlight {
        font-size: 9px !important;
    }


    .box-green-top h6 {
        font-size: 9px !important;
    }
    .box-green-top {
        width: 285px !important;
    }
    .box-green-eagles-top {
        width: 181px !important;
    }
    .box-green-eagles-top h6.text-center.eagle-heading-text {
        font-size: 11px;
    }
    h6.eagle-score {
        font-size: 8px !important;
    }
    .box-green-eagles-bottom h6.text-center.eagle-heading-text {
        font-size: 11px !important;
    }
    .box-green-eagles-bottom {
        width: 285px !important;
    }
    .box-green-bottom {
        padding: 5px 13px !important;
        width: 285px !important;
    }
    .box-green-bottom h6 {
        font-size: 9px !important;
    }
    /******Eagles*******/


    /******Giants*******/
    .box-white-top-red h6 {
        font-size: 8px !important;
    }
    thead.custom-head-txt {
        font-size: 8px !important;
    }
    td.text-black-sm-borderl {
        font-size: 8px !important;
    }
    td.text-black-sm {
        font-size: 8px !important;
    }
    td.text-black-sm-noborder {
        font-size: 8px !important;
    }
    th.text-red-highlight-up {
        font-size: 8px !important;
    }
    th.text-red-highlight {
        font-size: 9px !important;
    }


    .box-red-top h6 {
        font-size: 9px !important;
    }
    .box-red-top {
        width: 285px !important;
    }
    .box-red-giants-top {
        width: 181px !important;
    }
    .box-red-giants-top h6.text-center.giant-heading-text {
        font-size: 10px !important;
    }
    h6.giant-score {
        font-size: 8px !important;
    }
    .box-red-giants-bottom h6.text-center.giant-heading-text {
        font-size: 10px !important;
    }
    .box-red-giants-bottom {
        width: 285px !important;
    }
    .box-green-bottom {
        padding: 5px 13px !important;
        width: 285px !important;
    }
    .box-green-bottom h6 {
        font-size: 9px !important;
    }
    /******Giants*******/


    /******Commanders*******/
    .box-white-top-maroon h6 {
        font-size: 7px !important;
    }
    thead.custom-head-txt {
        font-size: 8px !important;
    }
    td.text-black-sm-borderl {
        font-size: 8px !important;
    }
    td.text-black-sm {
        font-size: 8px !important;
    }
    td.text-black-sm-noborder {
        font-size: 8px !important;
    }
    th.text-maroon-highlight-up {
        font-size: 8px !important;
    }
    th.text-maroon-highlight {
        font-size: 9px !important;
    }


    .box-maroon-top h6 {
        font-size: 9px !important;
    }
    .box-maroon-top {
        width: 285px !important;
    }
    .box-maroon-commanders-top {
        width: 181px !important;
    }
    .box-maroon-commanders-top h6.text-center.commander-heading-text {
        font-size: 10px !important;
    }
    h6.commander-score {
        font-size: 8px !important;
    }
    .box-maroon-commanders-bottom h6.text-center.commander-heading-text {
        font-size: 10px !important;
    }
    .box-maroon-commanders-bottom {
        width: 285px !important;
    }
    .box-maroon-bottom {
        padding: 5px 13px !important;
        width: 285px !important;
    }
    .box-maroon-bottom h6 {
        font-size: 9px !important;
    }
    /******Commanders*******/


    /******Cardinals*******/
    .box-grey-top h6 {
        font-size: 7px !important;
    }
    thead.custom-head-txt {
        font-size: 8px !important;
    }
    td.text-black-sm-borderl {
        font-size: 8px !important;
    }
    td.text-black-sm {
        font-size: 8px !important;
    }
    td.text-black-sm-noborder {
        font-size: 8px !important;
    }
    th.text-grey-highlight-up {
        font-size: 8px !important;
    }
    th.text-grey-highlight {
        font-size: 9px !important;
    }


    .box-red-top h6 {
        font-size: 9px !important;
    }
    .box-red-top {
        width: 285px !important;
    }
    .box-red-cardinals-top {
        width: 181px !important;
    }
    .box-red-cardinals-top h6.text-center.cardinal-heading-text {
        font-size: 10px !important;
    }
    h6.cardinal-score {
        font-size: 8px !important;
    }
    .box-red-cardinals-bottom h6.text-center.cardinal-heading-text {
        font-size: 10px !important;
    }
    .box-red-cardinals-bottom {
        width: 285px !important;
    }
    .box-red-bottom {
        padding: 5px 13px !important;
        width: 285px !important;
    }
    .box-red-bottom h6 {
        font-size: 9px !important;
    }
    /******Cardinals*******/
}


/**************************Page 10*****************************************/
.box-lightblue-tallies {
    border: 2px solid #A3B1C4;
    border-radius: 15px;
    padding: 0rem 3rem 0rem 3rem;
    margin: 1rem 0rem 1rem 0rem;
}
p.heading-text-tallies {
    font-size: 12px;
    text-align: center;
    color: #717171;
    font-weight: 700;
}
ul.sched-text h6 {
    font-size: 12px;
    text-align: left;
    color: #717171;
    font-weight: 700;
}
p.text-bottom-tallies {
    font-size: 12px;
    text-align: center;
    color: #717171;
    font-weight: 700;
}
.no-border thead, th, td {
    border: none !important;
}
thead.heading-text-title th {
    font-size: 12px;
    color: #717171;
    font-weight: 700;
    text-align: left;
}
tr.team-name-text th {
    font-size: 12px;
    color: #717171;
    font-weight: 700;
    text-align: left;
}
tr.team-name-text td {
    font-size: 12px;
    color: #717171;
    font-weight: 700;
}
/**************************Page 10*****************************************/


/**************************Page 11*****************************************/
.border-line-narrow {
    border-top: 5px solid #577293;
    border-bottom: 5px solid #577293;
    padding: 0.2rem;
    margin: 2rem 0rem 1rem 0rem;
}
.border-line2-narrow {
    border-top: 5px solid #577293;
    border-bottom: 5px solid #577293;
    padding: 0.2rem;
    margin: 0.5rem 0rem 1.5rem 0rem;
}
.border-line2-wide {
    border-top: 5px solid #577293;
    border-bottom: 5px solid #577293;
    padding: 0.4rem;
    margin: 1rem 0rem 1rem 0rem;
}
.border-line2-wide-bottom {
    border-top: 5px solid #577293;
    border-bottom: 5px solid #577293;
    padding: 0.4rem;
    margin: 0rem 0rem 1rem 0rem;
}
.border-line1 {
    border-top: 5px solid #577293;
    margin: 1rem 0rem 1rem 0rem;
}
.border-line1-bottom {
    border-top: 5px solid #577293;
}
.border-line-bottom {
    border-top: 5px solid #577293;
    margin: 0.5rem 0rem 0.5rem 0rem;
}
.checkbox-borderr {
  border-right: 5px solid #577293;
  height: 102px;
}
thead.aft-tallies th {
    font-size: x-small;
    color: #ffffff;
    font-weight: 500;
    background: #000000;
}
tr.team-aft-text th {
    font-size: x-small;
    color: #000000;
    font-weight: 700;
}
tr.team-aft-text td {
    font-size: x-small;
    color: #000000;
    font-weight: 700;
    text-align: center;
    border: 1px solid #000000 !important;
}
tr.team-aft-text {
    border: 1px solid #000000;
}
th.aft-border {
    border: 1px solid #000000 !important;
}
th.aft-border td {
    border: 1px solid #000000 !important;
}
tr.team-aft-text.bg-light-yellow th {
    background-color: #FBECD2;
}
tr.team-aft-text.bg-light-yellow td {
    background-color: #FBECD2;
}
tr.team-aft-text.bg-yellow th {
    background-color: #F7D699;
}
tr.team-aft-text.bg-yellow td {
    background-color: #F7D699;
}

.box-lightblue-top.aft {
    margin: 2rem 0rem 1rem 0rem;
}
.box-lightblue-top.aft h6 {
    font-weight: 500;
}
.box-lightblue-col-top.aft {
    padding: 1rem 0rem 1rem 0rem;
}
.box-lightblue-small.home h6 {
    padding: 0rem;
}
.box-lightblue-small.home {
    padding: 2rem 0rem 2rem 0rem;
}
/* img.img-fluid.sportsdata_img {
    width: 100%;
} */
.box-lightblue-col-bottom h4.interactive_spot {
    text-align: center;
    color: #717171;
    font-weight: 500;
    padding: 0rem;
    margin: 0;
}

.container{
   max-width: 1600px !important;
   margin-inline: auto;
}
/**************************Page 11*****************************************/

h6.cowboy-score, h6.eagle-score, h6.giant-score, h6.commander-score, h6.cardinal-score {
    white-space: nowrap;
  }

  .cowboys-col .row, .eagles-col .row, .giants-col .row, .commanders-col .row, .cardinals-col .row {
    margin-inline: unset !important;
  }

.divider-bottom th, .divider-bottom td { 
  white-space: nowrap;
}

.custom-head-txt th { 
  white-space: nowrap;
}

.team-aft-text th {
    white-space: nowrap;
}

.aft-tallies-wrap th {
  white-space: nowrap;
}

ul.list-unstyled span {
    padding-left: 15px;
}
@media (max-width: 768px) {
 
  .sports_bg_logo{
   
  }
  .sports_bg_logo.header{
    margin-right: 18rem;
  }
  h2.sports_heading_top {
    padding-top: 20px;
   margin-right: 9rem;
    font-size: 20px;
  }
  .box-lightblue-small.home {
    margin-right: 9.5rem;
    
}
.box-lightblue-col-top {
    margin-right: 27.8rem;
}
.box-lightblue-col-top.aft {
    
    margin-right: 9.5rem;
}
.box-lightblue-small {

    margin-right: 27.5rem;
}
    .container {
        width: 100%; /* Adjust layout for mobile */
        padding: 10px; /* Add padding for better spacing on mobile */
    }
    .box-lightblue-top{
      margin-right: 27.5rem;
    }
    .box-violet-top{
      margin-right: 27.5rem;
    }
    .box-lightblue-col-bottom.bottom{
      margin-right: 27.8rem;
    }
    .box-lightblue-tallies {
    margin-right: 9.5rem;
}

.box-lightblue-col-bottom {
   
    margin-right: 9.5rem;
}
.box-lightblue-top.aft {
  
    margin-right: 9.5rem;
}
.box-red-bottom {

    margin-right: 10rem;
}
}
.tablewrapper th, .tablewrapper td{
  font-size: 12px;
    text-align: center;
    color: #717171;
    font-weight: 700;
    border:1px solid black !important;
    padding: 5px 10px 5px 10px !important;
}

.tablewrapper td:first-child {
    width: 150px; /* Set the desired width */
    white-space: nowrap; /* Prevent text from wrapping */
    overflow: hidden; /* Hide overflow text */
    text-overflow: ellipsis; /* Display ellipsis (...) for overflow text */
}

.tablewrapper td:last-child {
    width: 180px; /* Set the desired width */
    white-space: nowrap; /* Prevent text from wrapping */
    overflow: hidden; /* Hide overflow text */
    text-overflow: ellipsis; /* Display ellipsis (...) for overflow text */
}
.blog{
  background-color: #FFFFFF !important;
}
    </style>
         <!-- breadcrumb begin -->
         <div class="breadcrumb-bettix expert-page">
            <div class="container">
                <div class="row">
                    <div class="col-xl-7 col-lg-7">
                        <div class="breadcrumb-content">
                            <h2 class="sdexperts-text-air">NFLTouchDown</h2>
                             <ul>
                        <li>
                            <a style="font-size: 20px;" href="{{url('home')}}">Home</a>
                        </li>
                        <li style="font-size: 20px;">
                            {{-- <a class="nav-link" style="color: rgb(255, 68, 0) !important;font-size:16px;" href="{{url('nfltouchdown2023')}}">2023</a>  •  --}}
                            NFLTOUCHDOWN &nbsp&nbsp&nbsp&nbsp&nbsp<a class="nav-link" style="color: rgb(255, 68, 0) !important;font-size:22px;" href="{{url('nfltouchdown2024')}}">2024</a> • <a class="nav-link" style="color: rgb(255, 68, 0) !important;font-size:22px;" href="{{url('nfltouchdown2023')}}">2023</a>
                        </li>
                    </ul>
                    <ul>
                        <li>
                            <a style="font-size: 20px;" href="#">&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp</a>
                        </li>
                        <li style="font-size: 20px;">
                            {{-- <a class="nav-link" style="color: rgb(255, 68, 0) !important;font-size:16px;" href="{{url('nfltouchdown2023')}}">2023</a>  •  --}}
                            PLAYOFFS &nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp<a class="nav-link" style="color: rgb(255, 68, 0) !important;font-size:22px;" href="{{url('nfltouchdown')}}">2024</a>
                        </li>
                    </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- breadcrumb end -->

        <div class="blog blog-page">
          <div class="container" style="max-width: 1600px !important;">
              <div class="row">

    <!----------------------------Table of Contents------------------------------------>
    <div class="table-contents">
        <div class="container">
          <div class="row">
            <div class="col-md-6  px-4">
              <div class="sports_bg_logo header">
                  <h2 class="sports_heading_top">SportsData NFL Divisions</h2>
              </div>
              <div class="box-lightblue-top">
                <div class="row">
                  <div class="col-md-6">
                    <h6 class="text-start ms-2">VOLUME 3 • SPORTSDATA INTERACTIVE</h6>
                  </div>
                  <div class="col-md-6">
                    <h6 class="text-end me-2">SEPTEMBER 2023</h6>
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-5">
                    <div class="box-violet-top">
                        <div class="row">
                          <div class="col-md-3">
                            <img src="{{ asset('img/helmets/sportsdata.png') }}" alt="Image">
                          </div> 
                          <div class="col-md-9">
                              <h4 class="sportsdata"><i>Sportsdata</i></h4>
                              <p class="sportsdata-subtitle">Sports Investing Thru Science</p>
                          </div>
                        </div>
                    </div>

                    <div class="row">
                      <div class="col-md-8">
                          <div class="box-hr-line mt-2">
                            <div class="box-lightblue-small mt-2">
                              <ul class="list-unstyled">
                                <li><h6>REVENGE DATA</h6></li>
                                <li><h6>DIVISION DATA</h6></li>
                              </ul>
                            </div>
                          </div>
                      </div>
                      <div class="col-md-4">
                          <div class="border-line2-narrow"></div>
                          <div class="mt-2 mb-2">
                            <div class="mt-2 mb-2">
                                <div class="row">
                                  <div class="col-md-8">
                                      <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="checkCircle1">
                                        <label class="custom-control-label" for="checkCircle1"></label>
                                      </div>
                                  </div>
                                  <div class="col-md-4 checkbox-borderr"></div>
                                </div>
                            </div>
                          </div>
                          <div class="border-line2-wide"></div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-md-8">
                          <div class="box-lightblue-small mt-3">
                              <ul class="list-unstyled">
                                <li><h6>SEASON SCHEDULES</h6></li>
                                <li><h6>ATS WEEKLY RESULTS</h6></li>
                              </ul>
                          </div>
                      </div>
                      <div class="col-md-4">
                          <div class="border-line1"></div>
                          <div class="mt-2 mb-2">
                              <div class="row">
                                <div class="col-md-8">
                                    <div class="custom-control custom-checkbox">
                                      <input type="checkbox" class="custom-control-input" id="checkCircle2" checked="">
                                      <label class="custom-control-label" for="checkCircle2"></label>
                                    </div>
                                </div>
                                <div class="col-md-4 checkbox-borderr"></div>
                              </div>
                          </div>
                          <div class="border-line2-wide"></div>
                          <div class="border-line1"></div>
                      </div>
                    </div>

                    <div class="row">
                      <div class="col-md-8">
                          <div class="box-lightblue-small mt-4">
                            <ul class="list-unstyled">
                              <li><h6>EMERGING TRENDS</h6></li>
                              <li><h6>YTD ATS SPOTLIGHT</h6></li>
                            </ul>
                          </div>
                      </div>
                      <div class="col-md-4">
                          <div class="border-line2-wide"></div>
                          <div class="border-line1-bottom"></div>

                          <div class="mt-2 mb-2">
                              <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="checkCircle3">
                                <label class="custom-control-label" for="checkCircle3"></label>
                              </div>
                          </div>

                          <div class="border-line2-wide-bottom"></div>
                          <div class="border-line1-bottom"></div>
                      </div>
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="box-lightblue-col-top">
                      <ul class="list-unstyled mb-4">
                        <li><h4 class="interactive">2023 SPORTSDATA</h4></li>
                        <!-- <li><h4 class="interactive">NFL INTERACTIVE</h4></li> -->
                      </ul>
                      <ul class="list-unstyled">
                        <li><h4 class="interactive">NFL</h4></li>
                        <li><h4 class="interactive">DIVISION</h4></li>
                        <li><h4 class="interactive">DATA</h4></li>
                      </ul>
                    </div>

                    <div class="border-line"></div>
                    <div class="border-line"></div>

                    <div class="box-lightblue-col-bottom bottom">
                      <ul class="list-unstyled">
                        <li><h4 class="interactive">QUARTERLY TENDENCIES</h4></li>
                        <li><h4 class="interactive">SERIES HEAD TO HEAD</h4></li>
                        <li><h4 class="interactive">TRENDING THIS WEEK</h4></li>
                        <li><h4 class="interactive">8 DIVISION VIEWS</h4></li>
                      </ul>
                    </div>
                </div>
              </div>

              <div class="border-line"></div>
            </div>
            
            <div class="col-md-6 pr-0">
                <div class="sports_bg_logo ">
                    <h2 class="sports_heading_top">Table of Contents</h2>
                </div>
                <div class="row pt-3">
                  <div class="col-md-5">
                      <ul class="list-unstyled context">
                        <li>
                          <p>
                            </p><div class="welcome-container">
                              <b class="text-red">W</b><span style="margin: 5px 5px 0px 0px;">elcome to the all-new SportsData NFL Interactive for the 2023 football season.</span>
                            </div>
                          <p></p>
                        </li>
                        <li>
                          <p>Between the pages you’ll find unique NFL
                            information carefully designed to help you
                            reach the winner’s circle each week</p>
                        </li>
                        <li>
                          <p>Inside come discover team tendencies for
                            overall and division foes spanning back to
                            the 2019 seasons for each respectively</p>
                        </li>
                        <li>
                          <p>Discover the Quarterly Trends report
                            isolating each teams strengths and pitfalls
                            during the stretch run of the season!</p>
                        </li>
                        <li>
                          <p>The Coaches Corner reveals the prowess
                            of the coaching influence with their clubs
                            during their tenure roaming the sidelines.</p>
                        </li>
                        <li>
                          <p>Best of all .... Thanks for joining SportsData
                            adding the 2023 NFL Interactive this season
                            ... May The Ball Bounce Our Way!</p>
                        </li>
                      </ul>
                  </div>
                  <div class="col-md-7">
                      <div class="box-lightyellow">
                          <h6 class="heading-text">IN THIS ISSUE...</h6>
                          <div class="row">
                            <div class="col-md-9">
                              <ul class="list-unstyled">
                                <li><h6>Table of Contents / Abbreviations Legend</h6></li>
                                <li><h6>NFC East: Dallas | NY Giants | Philadelphia | Washington</h6></li>
                                <li><h6>NFC North: Chicago | Detroit | Green Bay | Minnesota</h6></li>
                                <li><h6>NFC South: Atlanta | Carolina | New Orleans | Tampa Bay</h6></li>
                                <li><h6>NFL West: Arizona | La Rams | San Francisco | Seattle</h6></li>
                                <li><h6>AFC East: Buffalo | Miami | New England | NY Jets</h6></li>
                                <li><h6>AFC North: Baltimore | Cincinnati | Cleveland | Pittsburgh</h6></li>
                                <li><h6>AFC South: Houston | Indianapolis | Jacksonville | Tennessee</h6></li>
                                <li><h6>AFC West: Denver | Kansas City | La Chargers | Las Vegas</h6></li>
                                <li><h6>NFL Weekly Schedule • Last Meeting Data • Revenge</h6></li>
                                <li><h6>NFL Overtime Chart <span>12</span></h6></li>
                              </ul>
                            </div>
                            <div class="col-md-3">
                              <ul class="list-unstyled">
                                <li><h6>2</h6></li>
                                <li><h6>3</h6></li>
                                <li><h6>4</h6></li>
                                <li><h6>5</h6></li>
                                <li><h6>6</h6></li>
                                <li><h6>7</h6></li>
                                <li><h6>8</h6></li>
                                <li><h6>9</h6></li>
                                <li><h6>10</h6></li>
                                <li><h6>11</h6></li>
                                <li><h6>12</h6></li>
                              </ul>
                            </div>
                          </div>
                      </div>
                  </div>


                  <div class="sports_bg">
                    <h2 class="sports_heading_bottom">Abbreviations Legend</h2>
                  </div>

                  <div class="row legends-border">
                    <div class="col-md-4 legends-contents">
                      <div class="row legends">
                        <div class="col-md-2">
                          <ul class="list-unstyled legend">
                            <li><h6><b class="text-red-text">A:</b></h6></li>
                            <li><h6><b class="text-red-text">ATS: </b></h6></li>
                            <li><h6><b class="text-red-text">BB: </b></h6></li>
                            <li><h6><b class="text-red-text">CON: </b></h6></li>
                            <li><h6><b class="text-red-text">DOG: </b></h6></li>
                            <li><h6><b class="text-red-text">DD: </b></h6></li>
                            <li><h6><b class="text-red-text">DIV: </b></h6></li>
                            <li><h6><b class="text-red-text">FAV: </b></h6></li>
                            <li><h6><b class="text-red-text">FOE: </b></h6></li>
                            <li><h6><b class="text-red-text">H: </b></h6></li>
                          </ul>
                        </div>
                        <div class="col-md-10">
                          <ul class="list-unstyled legend">
                            <li><h6>Away</h6></li>
                            <li><h6>Against The Spread</h6></li>
                            <li><h6>Back to Back</h6></li>
                            <li><h6>Conference</h6></li>
                            <li><h6>Underdog</h6></li>
                            <li><h6>Double Digit</h6></li>
                            <li><h6>Division</h6></li>
                            <li><h6>Favorite</h6></li>
                            <li><h6>Opponent</h6></li>
                            <li><h6>Home</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4 legends-contents">
                      <div class="row legends">
                        <div class="col-md-2">
                          <ul class="list-unstyled legend">
                            <li><h6><b class="text-red-text">HD:</b></h6></li>
                            <li><h6><b class="text-red-text">HF: </b></h6></li>
                            <li><h6><b class="text-red-text">L: </b></h6></li>
                            <li><h6><b class="text-red-text">LD: </b></h6></li>
                            <li><h6><b class="text-red-text">LHG: </b></h6></li>
                            <li><h6><b class="text-red-text">LRG: </b></h6></li>
                            <li><h6><b class="text-red-text">LY: </b></h6></li>
                            <li><h6><b class="text-red-text">MRT: </b></h6></li>
                            <li><h6><b class="text-red-text">N: </b></h6></li>
                            <li><h6><b class="text-red-text">PF: </b></h6></li>
                          </ul>
                        </div>
                        <div class="col-md-10">
                          <ul class="list-unstyled legend">
                            <li><h6>Home Dog</h6></li>
                            <li><h6>Home Favorite</h6></li>
                            <li><h6>Last</h6></li>
                            <li><h6>Line Differential</h6></li>
                            <li><h6>Last Home Game</h6></li>
                            <li><h6>Last Road Game</h6></li>
                            <li><h6>Last Year</h6></li>
                            <li><h6>Most Recent Trend</h6></li>
                            <li><h6>Neutral</h6></li>
                            <li><h6>Points For</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4 legends-contents">
                      <div class="row legends">
                        <div class="col-md-2">
                          <ul class="list-unstyled legend">
                            <li><h6><b class="text-red-text">OU:</b></h6></li>
                            <li><h6><b class="text-red-text">OWL: </b></h6></li>
                            <li><h6><b class="text-red-text">PA: </b></h6></li>
                            <li><h6><b class="text-red-text">RD: </b></h6></li>
                            <li><h6><b class="text-red-text">REG: </b></h6></li>
                            <li><h6><b class="text-red-text">REV: </b></h6></li>
                            <li><h6><b class="text-red-text">RF: </b></h6></li>
                            <li><h6><b class="text-red-text">SU: </b></h6></li>
                            <li><h6><b class="text-red-text">VS: </b></h6></li>
                            <li><h6><b class="text-red-text">Y: </b></h6></li>
                          </ul>
                        </div>
                        <div class="col-md-10">
                          <ul class="list-unstyled legend">
                            <li><h6>Over / Under</h6></li>
                            <li><h6>Foe W-L Record</h6></li>
                            <li><h6>Points Against</h6></li>
                            <li><h6>Road Dog</h6></li>
                            <li><h6>Regular</h6></li>
                            <li><h6>Revenge</h6></li>
                            <li><h6>Road Favorite</h6></li>
                            <li><h6>Straight Up</h6></li>
                            <li><h6>Versus</h6></li>
                            <li><h6>Year</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
            </div>
          </div>
        </div>
      </div>



    <!----------------------------Table of Contents------------------------------------>

    <!-----------------------------First Table Row Start------------------------------->
    <div class="first_table px-0">
      <div class="container">
        <div class="row">
          <div class="col-md-6">
            <div class="row">
              <div class="col-md-6 cowboys-table pt-4 px-1">
                <div class="box-white-top">
                  <div class="row">
                    <div class="col-md-3 ps-1 pe-0 team-scoring">
                      <ul class="list-unstyled">
                        <li><h6>RUSH: 131</h6></li>
                        <li><h6>OYPR: 4.3</h6></li>
                        <li><h6>PASS: 223</h6></li>
                      </ul>
                    </div>
                    <div class="col-md-6 px-0 py-1 team-versus">
                      <h6><strong>DALLAS COWBOYS • NFC EAST</strong></h6>
                      <h6>
                        <small>2022 • 12-5 | 2nd • 2023 Win Total: 9.5</small>
                      </h6>
                    </div>
                    <div class="col-md-3 pe-1 ps-0 team-scoring">
                      <ul class="list-unstyled">
                        <li><h6>RUSH: 124</h6></li>
                        <li><h6>DYPR: 4.4</h6></li>
                        <li><h6>PASS: 207</h6></li>
                      </ul>
                    </div>
                  </div>
                </div>
                <div class="py-1">
                  <table class="table first-table-border">
                    <thead class="custom-head-txt">
                      <tr style="
                          border-top: 1px solid #000000;
                          border-bottom: 1px solid #000000;
                        ">
                      <style>
                       
                      </style>

                        <th class="head-blue-text ps-2" style="border-right: 1px solid #000000" scope="col">
                          SITE/FOE
                        </th>
                        <th class="head-blue-text text-center" style="border-right: 1px solid #000000" scope="col">
                          DATE
                        </th>
                        <th class="head-blue-text text-center" style="border-right: 1px solid #000000" scope="col">
                          SU
                        </th>
                        <th class="head-blue-text text-center" scope="col" colspan="2">
                          PF-PA
                        </th>
                        <th class="head-blue-text text-center" scope="col">
                          LINE
                        </th>
                        <th class="head-blue-text text-center" scope="col">
                          ROLE
                        </th>
                        <th class="head-blue-text text-center" style="border-left: 1px solid #000000" scope="col">
                          OU RESULTS
                        </th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr class="divider-bottom">
                        <th class="text-blue-highlight ps-2" scope="row">
                          at NY Giants •
                        </th>
                        <td class="text-black-sm score">9/10</td>
                        <td></td>
                        <td colspan="3"></td>
                        <td class="text-black-sm-borderl" colspan="2"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-blue-highlight-up ps-3" scope="row">
                          SITE/ FOE
                        </th>
                        <td class="text-black-sm">DATE</td>
                        <td class="text-black-sm-noborder" colspan="4">
                          ATS SERIES
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          GAME NO. MRT
                        </td>
                        <!-- <td></td> -->
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-blue-highlight ps-2" scope="row">
                          at NY Giants •
                        </th>
                        <td class="text-black-sm score">9/10</td>
                        <td class="text-black-sm ps-1" colspan="4">3-1 L4</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-blue-highlight-up ps-3" scope="row">
                          NY JETS
                        </th>
                        <td class="text-black-sm score">9/17</td>
                        <td colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          4-1 ATS Game 2
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-blue-highlight ps-2" scope="row">
                          atArizona
                        </th>
                        <td class="text-black-sm score">9/24</td>
                        <td class="text-black-sm ps-1" colspan="4">1-3 L4</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-blue-highlight-up ps-3" scope="row">
                          NEW ENGLAND
                        </th>
                        <td class="text-black-sm score">10/1</td>
                        <td style="border-right: 1px solid #000000" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-blue-highlight ps-2" scope="row">
                          atSan Francisco
                        </th>
                        <td class="text-black-sm score">10/8</td>
                        <td colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-blue-highlight ps-2" scope="row">
                          atLA Chargers <span class="ms-1">M</span>
                        </th>
                        <td class="text-black-sm score">10/16</td>
                        <td colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          5-1 Ou Game 6
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-blue-highlight-up ps-3" scope="row">
                          OPEN DATE
                        </th>
                        <td class="text-black-sm score">10/22</td>
                        <td colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                         
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-blue-highlight-up ps-3" scope="row">
                          LA RAMS
                        </th>
                        <td class="text-black-sm score">10/29</td>
                        <td style="border-right: 1px solid #000000" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">0-5 oU Game 7</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-blue-highlight ps-2" scope="row">
                          atPhiladelphia •
                        </th>
                        <td class="text-black-sm score">11/5</td>
                        <td class="text-black-sm ps-1" colspan="4">4-1 L5</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-blue-highlight-up ps-3" scope="row">
                          NY GIANTS •
                        </th>
                        <td class="text-black-sm score">11/12</td>
                        <td class="text-black-sm ps-1" colspan="4">^3-1 L4</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-blue-highlight ps-2" scope="row">
                          atCarolina
                        </th>
                        <td class="text-black-sm score">11/19</td>
                        <td colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        4-1 ATS Game 10
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-blue-highlight-up ps-3" scope="row">
                          WASHINGTON•T
                        </th>
                        <td class="text-black-sm score">11/23</td>
                        <td class="text-black-sm ps-1" colspan="4">3-1 L4</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        4-1 Ou Game 11
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-blue-highlight-up ps-3" scope="row">
                          SEATTLE T
                        </th>
                        <td class="text-black-sm score">11/30</td>
                        <td class="text-black-sm ps-1" colspan="4">0-4 L4</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        6-2 SU Game 12
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-blue-highlight-up ps-3" scope="row">
                          PHILADELPHIA •
                        </th>
                        <td class="text-black-sm score">12/10</td>
                        <td class="text-black-sm ps-1" colspan="4">
                          ^4-1 L5 / 7-3 H
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">5-1 SU Game 13</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-blue-highlight ps-2" scope="row">
                          atBuffalo
                        </th>
                        <td class="text-black-sm score">12/17</td>
                        <td colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                         
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-blue-highlight ps-2" scope="row">
                          atMiami
                        </th>
                        <td class="text-black-sm score">12/24</td>
                        <td colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                         
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-blue-highlight-up ps-3" scope="row">
                          DETROIT S
                        </th>
                        <td class="text-black-sm score">12/30</td>
                        <td class="text-black-sm ps-1" colspan="4">3-1 L4</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                         
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-blue-highlight ps-2" scope="row">
                          at Washington •
                        </th>
                        <td class="text-black-sm score">1/7</td>
                        <td class="text-black-sm ps-1" colspan="4">^3-1 L4</td>
                        <td colspan="3"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="2"></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="col-md-6 cowboys-col pt-4 px-0">
                <div class="box-blue-top">
                  <h6>COWBOYS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                  <h6>HOME: 6-2 • AWAY: 4-3 • FAVS: 6-4 • DOGS: 4-2</h6>
                </div>

                <div class="row pt-4">
                  <div class="col-md-4 helmet-img-helmet">
                    <img src="{{ asset('img/helmets/helmet-grey.png') }}" class="img-fluid d-block mx-auto" alt="Image">
                  </div>
                  <div class="col-md-8 pb-4 team-game-tendencies">
                    <div class="box-blue-cowboys-top">
                      <h6 class="text-center cowboy-heading-text">
                        COWBOYS Q1 TENDENCIES
                      </h6>
                    </div>
                    <div class="row py-2 team-game-scoring">
                      <div class="col-md-9 pe-0 team-game-loss">
                        <ul class="list-unstyled">
                          <li>
                            <h6 class="cowboy-score">
                              6-1 Ou vs foe Won &lt; 8 Games
                            </h6>
                          </li>
                          <li><h6 class="cowboy-score">8-1 vs division</h6></li>
                          <li>
                            <h6 class="cowboy-score">9-2 vs foe off Su loss</h6>
                          </li>
                          <li>
                            <h6 class="cowboy-score">1-8 oU off DD ATS loss</h6>
                          </li>
                        </ul>
                      </div>
                      <div class="col-md-3 px-0">
                        <ul class="list-unstyled team-game-score">
                          <li><h6 class="cowboy-score">( 0-0 )</h6></li>
                          <li><h6 class="cowboy-score">( 0-0 )</h6></li>
                          <li><h6 class="cowboy-score">( 0-0 )</h6></li>
                          <li><h6 class="cowboy-score">( 0-0 )</h6></li>
                        </ul>
                      </div>
                    </div>
                  </div>
                  <div class="box-blue-cowboys-bottom">
                    <h6 class="text-center cowboy-heading-text">
                      COWBOYS ATS RESULTS VS ALL FOES SINCE 2019
                    </h6>
                  </div>
                  <div class="row pt-2 pb-4 team-game-results">
                    <div class="col-md-4 team-game-3">
                      <div class="row">
                        <div class="col-md-6 pe-0 team-game-home">
                          <ul class="list-unstyled">
                            <li><h6 class="cowboy-score">Home</h6></li>
                            <li><h6 class="cowboy-score">H Fav</h6></li>
                            <li><h6 class="cowboy-score">H Dog</h6></li>
                            <li><h6 class="cowboy-score">H Conf</h6></li>
                          </ul>
                        </div>
                        <div class="col-md-6 pe-0 team-game-tallies" style="border-right: 1px solid #000000">
                          <ul class="list-unstyled">
                            <li><h6 class="cowboy-score">19-14</h6></li>
                            <li><h6 class="cowboy-score">14-13</h6></li>
                            <li><h6 class="cowboy-score">5-1</h6></li>
                            <li><h6 class="cowboy-score">15-10</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4 team-game-3">
                      <div class="row">
                        <div class="col-md-6 pe-0 team-game-home">
                          <ul class="list-unstyled">
                            <li><h6 class="cowboy-score">Away</h6></li>
                            <li><h6 class="cowboy-score">A Fav</h6></li>
                            <li><h6 class="cowboy-score">A Dog</h6></li>
                            <li><h6 class="cowboy-score">A Conf</h6></li>
                          </ul>
                        </div>
                        <div class="col-md-6 pe-0 team-game-tallies">
                          <ul class="list-unstyled">
                            <li><h6 class="cowboy-score">19-16</h6></li>
                            <li><h6 class="cowboy-score">12-9</h6></li>
                            <li><h6 class="cowboy-score">7-6</h6></li>
                            <li><h6 class="cowboy-score">14-12</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4 team-game-3" style="border-left: 1px solid #000000">
                      <div class="row">
                        <div class="col-md-9 ps-1 pe-0 team-game-home-away">
                          <ul class="list-unstyled">
                            <li><h6 class="cowboy-score">Hm off Away</h6></li>
                            <li><h6 class="cowboy-score">2nd BB Home</h6></li>
                            <li><h6 class="cowboy-score">Aw off Home</h6></li>
                            <li><h6 class="cowboy-score">2nd BB Away</h6></li>
                          </ul>
                        </div>
                        <div class="col-md-3 p-0 team-game-away-tallies">
                          <ul class="list-unstyled">
                            <li><h6 class="cowboy-score">11-9</h6></li>
                            <li><h6 class="cowboy-score">7-3</h6></li>
                            <li><h6 class="cowboy-score">10-11</h6></li>
                            <li><h6 class="cowboy-score">8-4</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="box-blue-bottom">
                    <h6 class="heading-text-white text-center">
                      COWBOYS DIVISION DATA SINCE 2019
                    </h6>
                    <div class="row">
                      <div class="col-md-4 p-0 team-game-hfavs">
                        <ul class="list-unstyled" style="border-right: 1px solid #ffffff">
                          <li>
                            <h6 class="ps-2">
                              H Favs <span class="ms-3">8-3</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              H Dogs<span class="ms-3">1-0</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              H vRvg<span class="ms-3">3-1</span>
                            </h6>
                          </li>
                        </ul>
                      </div>
                      <div class="col-md-4 p-0 team-game-hfavs">
                        <ul class="list-unstyled">
                          <li>
                            <h6 class="ps-2">
                              A Favs <span class="ms-3">5-3</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              A Dogs<span class="ms-3">1-2</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              A wRvg<span class="ms-3">1-1</span>
                            </h6>
                          </li>
                        </ul>
                      </div>
                      <div class="col-md-4 p-0 team-game-hfavs">
                        <ul class="list-unstyled" style="border-left: 1px solid #ffffff">
                          <li>
                            <h6 class="ps-2">
                              Before Div<span class="ms-2">16-7</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              2nd BB Div<span class="ms-2">6-2</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              After Div<span class="ms-3">15-7</span>
                            </h6>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-6 px-4">
            <div class="row">
              <div class="col-md-6 eagles-table col-sm-12 pt-4 px-1">
                <div class="box-white-top-green">
                  <div class="row">
                    <div class="col-md-3 ps-1 pe-0 team-scoring">
                      <ul class="list-unstyled">
                        <li><h6>RUSH: 146</h6></li>
                        <li><h6>OYPR: 4.9</h6></li>
                        <li><h6>PASS: 187</h6></li>
                      </ul>
                    </div>
                    <div class="col-md-6 px-0 py-1 team-versus">
                      <h6><strong>NY GIANTS • NFC EAST</strong></h6>
                      <h6>
                        <small>2022 • 9-7 | 3rd • 2023 Win Total: 8.5</small>
                      </h6>
                    </div>
                    <div class="col-md-3 pe-1 ps-0 team-scoring">
                      <ul class="list-unstyled">
                        <li><h6>RUSH: 146</h6></li>
                        <li><h6>DYPR: 5.3</h6></li>
                        <li><h6>PASS: 213</h6></li>
                      </ul>
                    </div>
                  </div>
                </div>
                <div class="py-1">
                  <table class="table first-table-border">
                    <thead class="custom-head-txt">
                      <tr style="
                          border-top: 1px solid #000000;
                          border-bottom: 1px solid #000000;
                        ">
                        <th class="head-green-text ps-2" style="border-right: 1px solid #000000" scope="col">
                          SITE/FOE
                        </th>
                        <th class="head-green-text text-center" style="border-right: 1px solid #000000" scope="col">
                          DATE
                        </th>
                        <th class="head-green-text text-center" style="border-right: 1px solid #000000" scope="col">
                          SU
                        </th>
                        <th class="head-green-text text-center" scope="col" colspan="2">
                          PF-PA
                        </th>
                        <th class="head-green-text text-center" scope="col">
                          LINE
                        </th>
                        <th class="head-green-text text-center" scope="col">
                          ROLE
                        </th>
                        <th class="head-green-text text-center" style="border-left: 1px solid #000000" scope="col">
                          OU RESULTS
                        </th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr class="divider-bottom">
                        <th style="background-color:#B21E3D;" class="text-green-highlight ps-2" scope="row">
                        DALLAS •
                        </th>
                        <td class="text-black-sm score">9/10</td>
                        <td></td>
                        <td colspan="3"></td>
                        <td></td>
                        <td class="text-black-sm-borderl" colspan="2"></td>
                        
                      </tr>
                      <tr class="divider-bottom">
                        <th style="background-color:#B21E3D;" class="text-green-highlight-up ps-3" scope="row">
                          SITE/ FOE
                        </th>
                        <td class="text-black-sm">DATE</td>
                        <td class="text-black-sm-noborder" colspan="4">
                          ATS SERIES
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          GAME NO. MRT
                        </td>
                        
                      </tr>
                      <tr class="divider-bottom">
                        <th style="background-color:#B21E3D;" class="text-green-highlight ps-2" scope="row">
                        DALLAS
                        </th>
                        <td class="text-black-sm score">9/10</td>
                        <td class="text-black-sm ps-1" colspan="4">1-3 L4</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">1-5 ATS Game 1</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th style="background-color:#B21E3D;" class="text-green-highlight-up ps-3" scope="row">
                        atArizona
                        </th>
                        <td class="text-black-sm score">9/17</td>
                        <td class="text-black-sm ps-1" colspan="4">0-4 L4</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        1-8 oU Game 2
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th style="background-color:#B21E3D;" class="text-green-highlight ps-2" scope="row">
                        atSan Francisco T
                        </th>
                        <td class="text-black-sm score">9/21</td>
                        <td class="text-black-sm ps-1" colspan="4">1-4 L5</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                       
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th style="background-color:#B21E3D;" class="text-green-highlight-up ps-3" scope="row">
                        SEATTLE M
                        </th>
                        <td class="text-black-sm score">10/2</td>
                        <td class="text-black-sm-borderl ps-1" style="border-right: 1px solid #000000" colspan="4">
                        1-4 L5
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        4-0 ATS Game 4
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th style="background-color:#B21E3D;" class="text-green-highlight ps-2" scope="row">
                        atMiami
                        </th>
                        <td class="text-black-sm score">10/8</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">
                          
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th style="background-color:#B21E3D;" class="text-green-highlight ps-2" scope="row">
                        atBuffalo <span class="ms-1"></span>
                        </th>
                        <td class="text-black-sm score">10/15</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">
                         
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        1-4 ATS Game 6
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th style="background-color:#B21E3D;" class="text-green-highlight-up ps-3" scope="row">
                        WASHINGTON •
                        </th>
                        <td class="text-black-sm score">10/22</td>
                        <td class="text-black-sm-borderl ps-1" style="border-right: 1px solid #000000" colspan="4">4-1 L5</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        0-7 oU Game 7
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th style="background-color:#B21E3D;" class="text-green-highlight ps-2" scope="row">
                        NY JETS
                        </th>
                        <td class="text-black-sm score">10/29</td>
                        <td class="text-black-sm ps-1" colspan="4">
                        
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th style="background-color:#B21E3D;" class="text-green-highlight-up ps-3" scope="row">
                        atLas Vegas
                        </th>
                        <td class="text-black-sm score">11/5</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        4-1 ATS Game 9
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th style="background-color:#B21E3D;" class="text-green-highlight-up ps-3" scope="row">
                        atDallas •
                        </th>
                        <td class="text-black-sm score">11/12</td>
                        <td class="text-black-sm ps-1" colspan="4">^1-3 L4</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th style="background-color:#B21E3D;" class="text-green-highlight ps-2" scope="row">
                        atWashington •
                        </th>
                        <td class="text-black-sm score">11/19</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">
                        ^4-1 L5 /8-2 A
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        1-7 oU Game 11
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th style="background-color:#B21E3D;" class="text-green-highlight-up ps-3" scope="row">
                        NEW ENGLAND
                        </th>
                        <td class="text-black-sm score">11/26</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th style="background-color:#B21E3D;" class="text-green-highlight-up ps-3" scope="row">
                        OPEN DATE
                        </th>
                        <td class="text-black-sm score">12/3</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th style="background-color:#B21E3D;" class="text-green-highlight ps-2" scope="row">
                        GREEN BAY M
                        </th>
                        <td class="text-black-sm score">12/11</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">
                        
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                      
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th style="background-color:#B21E3D;" class="text-green-highlight ps-2" scope="row">
                        atNew Orleans
                        </th>
                        <td class="text-black-sm score">12/17</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">
                          
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        1-4 oU Game 14
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th style="background-color:#B21E3D;" class="text-green-highlight-up ps-3" scope="row">
                        atPhiladelphia • M
                        </th>
                        <td class="text-black-sm score">12/25</td>
                        <td class="text-black-sm ps-1" colspan="4">1-3 L4</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        4-1 Ou Game 15
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th style="background-color:#B21E3D;" class="text-green-highlight-up ps-3" scope="row">
                        LA RAMS
                        </th>
                        <td class="text-black-sm score">12/31</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderY GIANTS l ps-1" colspan="3">
                       
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th style="background-color:#B21E3D;" class="text-green-highlight ps-2" scope="row">
                        PHILADELPHIA •
                        </th>
                        <td class="text-black-sm score">1/7</td>
                        <td class="text-black-sm-borderl ps-1">^1-3 L4</td>
                        <td colspan="3"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="2">
                        0-2 oU Game 17
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="col-md-6 eagles-col col-sm-12 pt-4 px-0">
                <div style="background-color:#24487F;" class="box-green-top ">
                  <h6>NY GIANTS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                  <h6>HOME: 3-6 • AWAY: 6-1 • FAVS: 2-2 • DOGS: 7-5</h6>
                </div>

                <div class="row pt-4">
                  <div class="col-md-4 helmet-img-helmet">
                    <img src="{{ asset('img/helmets/NY GIANTS.png') }}" class="img-fluid d-block mx-auto" alt="Image">
                  </div>
                  <div class="col-md-8 pb-4 team-game-tendencies">
                    <div class="box-green-eagles-top">
                      <h6 style="color:#B21E3D;" class="text-center eagle-heading-text">
                      NY GIANTS Q1 TENDENCIES
                      </h6>
                    </div>
                    <div class="row py-2 team-game-scoring">
                      <div class="col-md-9 pe-0 team-game-loss">
                        <ul class="list-unstyled">
                          <li>
                            <h6 class="eagle-score">9-2 dogs vs foe off ATS loss</h6>
                          </li>
                          <li>
                            <h6 class="eagle-score">14-5 A vs foe off dog role</h6>
                          </li>
                          <li>
                            <h6 class="eagle-score">1-8 oU home games</h6>
                          </li>
                          <li>
                            <h6 class="eagle-score">
                            1-7 oU .500 &gt; W-L
                            </h6>
                          </li>
                        </ul>
                      </div>
                      <div class="col-md-3 px-0 team-game-score">
                        <ul class="list-unstyled">
                          <li><h6 class="eagle-score">( 0-0 )</h6></li>
                          <li><h6 class="eagle-score">( 0-0 )</h6></li>
                          <li><h6 class="eagle-score">( 0-0 )</h6></li>
                          <li><h6 class="eagle-score">( 0-0 )</h6></li>
                        </ul>
                      </div>
                    </div>
                  </div>
                  <div class="box-green-eagles-bottom">
                    <h6 class="text-center eagle-heading-text" style="color:#B21E3D;">
                    NY GIANTS ATS RESULTS VS ALL FOES SINCE 2019
                    </h6>
                  </div>
                  <div class="row pt-2 pb-4 px-3 team-game-results">
                    <div class="col-md-4 team-game-3">
                      <div class="row">
                        <div class="col-md-6 pe-0 team-game-home">
                          <ul class="list-unstyled">
                            <li><h6 class="eagle-score">Home</h6></li>
                            <li><h6 class="eagle-score">H Fav</h6></li>
                            <li><h6 class="eagle-score">H Dog</h6></li>
                            <li><h6 class="eagle-score">H Conf</h6></li>
                          </ul>
                        </div>
                        <div class="col-md-6 pe-0 team-game-tallies" style="border-right: 1px solid #000000">
                          <ul class="list-unstyled">
                            <li><h6 class="eagle-score">14-19</h6></li>
                            <li><h6 class="eagle-score">5-5</h6></li>
                            <li><h6 class="eagle-score">9-14</h6></li>
                            <li><h6 class="eagle-score">9-15</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4 team-game-3">
                      <div class="row">
                        <div class="col-md-6 pe-0 team-game-home">
                          <ul class="list-unstyled">
                            <li><h6 class="eagle-score">Away</h6></li>
                            <li><h6 class="eagle-score">A Fav</h6></li>
                            <li><h6 class="eagle-score">A Dog</h6></li>
                            <li><h6 class="eagle-score">A Conf</h6></li>
                          </ul>
                        </div>
                        <div class="col-md-6 pe-0 team-game-tallies">
                          <ul class="list-unstyled">
                            <li><h6 class="eagle-score">21-13</h6></li>
                            <li><h6 class="eagle-score">1-2</h6></li>
                            <li><h6 class="eagle-score">20-11</h6></li>
                            <li><h6 class="eagle-score">18-7</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4 team-game-3" style="border-left: 1px solid #000000">
                      <div class="row">
                        <div class="col-md-9 ps-1 pe-0 team-game-home-away">
                          <ul class="list-unstyled">
                            <li><h6 class="eagle-score">Hm off Away</h6></li>
                            <li><h6 class="eagle-score">2nd BB Home</h6></li>
                            <li><h6 class="eagle-score">Aw off Home</h6></li>
                            <li><h6 class="eagle-score">2nd BB Away</h6></li>
                          </ul>
                        </div>
                        <div class="col-md-3 p-0 team-game-away-tallies">
                          <ul class="list-unstyled">
                            <li><h6 class="eagle-score">11-12</h6></li>
                            <li><h6 class="eagle-score">2-5</h6></li>
                            <li><h6 class="eagle-score">15-7</h6></li>
                            <li><h6 class="eagle-score">5-5</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="box-green-bottom" style="background-color:#1B3A6A;">
                    <h6 class="heading-text-white text-center">
                    NY GIANTS DIVISION DATA SINCE 2019
                    </h6>
                    <div class="row">
                      <div class="col-md-4 p-0 team-game-hfavs">
                        <ul class="list-unstyled" style="border-right: 1px solid #ffffff">
                          <li>
                            <h6 class="ps-2">
                              H Favs <span class="ms-3">1-2</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              H Dogs<span class="ms-3">4-5</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              H vRvg<span class="ms-3">3-6</span>
                            </h6>
                          </li>
                        </ul>
                      </div>
                      <div class="col-md-4 p-0 team-game-hfavs">
                        <ul class="list-unstyled">
                          <li>
                            <h6 class="ps-2">
                              A Favs <span class="ms-3">1-0</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              A Dogs<span class="ms-3">8-4</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              A wRvg<span class="ms-3">5-2</span>
                            </h6>
                          </li>
                        </ul>
                      </div>
                      <div class="col-md-4 p-0 team-game-hfavs">
                        <ul class="list-unstyled" style="border-left: 1px solid #ffffff">
                          <li>
                            <h6 class="ps-2">
                              Before Div<span class="ms-2">14-10</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              2nd BB Div<span class="ms-2">4-4</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              After Div<span class="ms-2">9-12</span>
                            </h6>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-----------------------------First Table Row End------------------------------->

    <!-----------------------------Second Table Row Start------------------------------->
    <div class="second_table px-0">
      <div class="container">
        <div class="row">
          <div class="col-md-6">
            <div class="row">
              <div class="col-md-6 giants-table pt-4 px-1">
                <div class="box-white-top-red">
                  <div class="row">
                    <div class="col-md-3 ps-1 pe-0 team-scoring">
                      <ul class="list-unstyled">
                        <li><h6>RUSH: 152</h6></li>
                        <li><h6>OYPR: 4.6</h6></li>
                        <li><h6>PASS: 233</h6></li>
                      </ul>
                    </div>
                    <div class="col-md-6 px-0 py-1 team-versus">
                      <h6><strong>PHILADELPHIA EAGLES • NFC EAST</strong></h6>
                      <h6>
                        <small>2022 • 1st | 14-3 • 2023 Win Total: 10.5</small>
                      </h6>
                    </div>
                    <div class="col-md-3 pe-1 ps-0 team-scoring">
                      <ul class="list-unstyled">
                        <li><h6>RUSH: 121</h6></li>
                        <li><h6>DYPR: 4.7</h6></li>
                        <li><h6>PASS: 171</h6></li>
                      </ul>
                    </div>
                  </div>
                </div>
                <div class="py-1">
                  <table class="table first-table-border">
                    <thead class="custom-head-txt">
                      <tr style="
                          border-top: 1px solid #000000;
                          border-bottom: 1px solid #000000;
                        ">
                        <th class="head-blue-text ps-2" style="border-right: 1px solid #000000" scope="col">
                          SITE/FOE
                        </th>
                        <th class="head-blue-text text-center" style="border-right: 1px solid #000000" scope="col">
                          DATE
                        </th>
                        <th class="head-blue-text text-center" style="border-right: 1px solid #000000" scope="col">
                          SU
                        </th>
                        <th class="head-blue-text text-center" scope="col" colspan="2">
                          PF-PA
                        </th>
                        <th class="head-blue-text text-center" scope="col">
                          LINE
                        </th>
                        <th class="head-blue-text text-center" scope="col">
                          ROLE
                        </th>
                        <th class="head-blue-text text-center" style="border-left: 1px solid #000000" scope="col">
                          OU RESULTS
                        </th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr class="divider-bottom">
                        <th class="text-red-highlight-up ps-3" scope="row" style="background-color:#2B6B6B;">
                        atNew England
                        </th>
                        <td class="text-black-sm score">9/10</td>
                        <td colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-red-highlight-up ps-3" scope="row" style="background-color:#2B6B6B;">
                          SITE/ FOE
                        </th>
                        <td class="text-black-sm">DATE</td>
                        <td class="text-black-sm-noborder" colspan="4">
                          atNew England
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          GAME NO. MRT
                        </td>
                        
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-red-highlight-up ps-3" scope="row" style="background-color:#2B6B6B;">
                        atNew England
                        </th>
                        <td class="text-black-sm score">9/10</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">
                        
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                         
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-red-highlight ps-2" scope="row" style="background-color:#2B6B6B;">
                        MINNESOTA T
                        </th>
                        <td class="text-black-sm score">9/14</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                         
                        </td>
                        <td></td>
                        <td class="text-black-sm-borderl" colspan="2">
                        1-5 ATS Game 2
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-red-highlight ps-2" scope="row" style="background-color:#2B6B6B;">
                        atTampa Bay M
                        </th>
                        <td class="text-black-sm score">9/25</td>
                        <td class="text-black-sm ps-1" colspan="4">1-3 L4</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        1-5 ATS Game 3
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-red-highlight-up ps-3" scope="row" style="background-color:#2B6B6B;">
                        WASHINGTON •
                        </th>
                        <td class="text-black-sm score">10/1</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">
                        1-3-2 L6
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        6-1 Ou Game 4
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-red-highlight ps-2" scope="row" style="background-color:#2B6B6B;">
                        atLA Rams
                        </th>
                        <td class="text-black-sm score">10/8</td>
                        <td class="text-black-sm ps-1" colspan="4">3-1 L4</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        1-5 oU Game 5
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-red-highlight ps-2" scope="row" style="background-color:#2B6B6B;">
                        atNY Jets
                        </th>
                        <td class="text-black-sm score">10/15</td>
                        <td class="text-black-sm ps-1" colspan="4">3-0 L3</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        9-1 ATS Game 6
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-red-highlight-up ps-3" scope="row" style="background-color:#2B6B6B;">
                        MIAMI
                        </th>
                        <td class="text-black-sm score">10/22</td>
                        <td class="text-black-sm-borderl ps-1" style="border-right: 1px solid #000000" colspan="4">
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        1-4 ATS Game 7
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-red-highlight-up ps-3" scope="row" style="background-color:#2B6B6B;">
                        at Washington •
                        </th>
                        <td class="text-black-sm score">10/29</td>
                        <td class="text-black-sm-borderl ps-1" style="border-right: 1px solid #000000" colspan="4">^1-3-2 L6</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        5-1 ATS Game 8
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-red-highlight ps-2" scope="row" style="background-color:#2B6B6B;">
                        DALLAS •
                        </th>
                        <td class="text-black-sm score">11/5</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">1-4 L5</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        1-4 ATS Game 9
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-red-highlight ps-2" scope="row" style="background-color:#2B6B6B;">
                        OPEN DATE
                        </th>
                        <td class="text-black-sm score">11/12</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">
                         
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                         
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-red-highlight ps-2" scope="row" style="background-color:#2B6B6B;">
                        atKansas City M
                        </th>
                        <td class="text-black-sm score">11/20</td>
                        <td class="text-black-sm ps-1" colspan="4">
                        0-4 L4
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        2-14 oU Game 10
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-red-highlight-up ps-3" scope="row" style="background-color:#2B6B6B;">
                        BUFFALO
                        </th>
                        <td class="text-black-sm score">11/26</td>
                        <td colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-red-highlight-up ps-3" scope="row" style="background-color:#2B6B6B;">
                        SAN FRANCISCO
                        </th>
                        <td class="text-black-sm score">12/3</td>
                        <td class="text-black-sm-borderl ps-1" style="border-right: 1px solid #000000" colspan="4">3-1 L4</td>
                        <td colspan="3"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-red-highlight-up ps-3" scope="row" style="background-color:#2B6B6B;">
                        atDallas •
                        </th>
                        <td class="text-black-sm score">12/10</td>
                        <td class="text-black-sm-borderl ps-1" style="border-right: 1px solid #000000" colspan="4">^1-4 L5 /3-7 A</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        6-1 Ou Game 13
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-red-highlight ps-2" scope="row" style="background-color:#2B6B6B;">
                        atSeattle
                        </th>
                        <td class="text-black-sm score">12/17</td>
                        <td class="text-black-sm ps-1" colspan="4">1-5 L6</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        12-1Ou Game 14
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-red-highlight ps-2" scope="row" style="background-color:#2B6B6B;">
                        NY GIANTS • M
                        </th>
                        <td class="text-black-sm score">12/25</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">
                        3-1 L4
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        8-2 Ou Game 15
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-red-highlight-up ps-3" scope="row" style="background-color:#2B6B6B;">
                        ARIZONA
                        </th>
                        <td class="text-black-sm score">12/31</td>
                        <td class="text-black-sm ps-1" colspan="4">1-5 L6</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">1-6 oU Game 16</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-red-highlight-up ps-2" scope="row" style="background-color:#2B6B6B;">
                        atNY Giants •
                        </th>
                        <td class="text-black-sm score">1/7</td>
                        <td class="text-black-sm ps-1" colspan="4">^3-1 L4</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="col-md-6 giants-col pt-4 px-0">
                <div class="box-red-top" style="background-color:#2B6B6B;">
                  <h6>EAGLES Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                  <h6>HOME: 2-6 • AWAY: 4-4 • FAVS: 3-7 • DOGS: 3-3</h6>
                </div>

                <div class="row pt-4">
                  <div class="col-md-4 helmet-img-helmet">
                    <img src="{{ asset('img/helmets/PHILADELPHIA EAGLES.png') }}" class="img-fluid d-block mx-auto" alt="Image">
                  </div>
                  <div class="col-md-8 pb-4 team-game-tendencies">
                    <div class="box-red-giants-top">
                      <h6 class="text-center giant-heading-text" style="color:#2B6B6B;">
                      EAGLES Q1 TENDENCIES
                      </h6>
                    </div>
                    <div class="row py-2 team-game-scoring">
                      <div class="col-md-9 pe-0 team-game-loss">
                        <ul class="list-unstyled">
                          <li>
                            <h6 class="giant-score">
                            0-6 off away vs &lt; .500
                            </h6>
                          </li>
                          <li>
                            <h6 class="giant-score">
                            1-8 off Su non-div loss
                            </h6>
                          </li>
                          <li>
                            <h6 class="giant-score">6-21 favs ( 2-10 away )</h6>
                          </li>
                          <li>
                            <h6 class="giant-score">11-3 Ou vs non-div off home</h6>
                          </li>
                        </ul>
                      </div>
                      <div class="col-md-3 px-0 team-game-score">
                        <ul class="list-unstyled">
                          <li><h6 class="giant-score">( 0-0 )</h6></li>
                          <li><h6 class="giant-score">( 0-0 )</h6></li>
                          <li><h6 class="giant-score">( 0-0 )</h6></li>
                          <li><h6 class="giant-score">( 0-0 )</h6></li>
                        </ul>
                      </div>
                    </div>
                  </div>
                  <div class="box-red-giants-bottom">
                    <h6 class="text-center giant-heading-text">
                    EAGLES ATS RESULTS VS ALL FOES SINCE 2019

                    </h6>
                  </div>
                  <div class="row pt-2 pb-4 px-4 team-game-results">
                    <div class="col-md-4 team-game-3">
                      <div class="row">
                        <div class="col-md-6 pe-0 team-game-home">
                          <ul class="list-unstyled">
                            <li><h6 class="giant-score">Home</h6></li>
                            <li><h6 class="giant-score">H Fav</h6></li>
                            <li><h6 class="giant-score">H Dog</h6></li>
                            <li><h6 class="giant-score">H Conf</h6></li>
                          </ul>
                        </div>
                        <div class="col-md-6 pe-0 team-game-tallies" style="border-right: 1px solid #000000">
                          <ul class="list-unstyled">
                            <li><h6 class="giant-score">19-16</h6></li>
                            <li><h6 class="giant-score">13-6</h6></li>
                            <li><h6 class="giant-score">5-6</h6></li>
                            <li><h6 class="giant-score">13-13</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4 team-game-3">
                      <div class="row">
                        <div class="col-md-6 pe-0 team-game-home">
                          <ul class="list-unstyled">
                            <li><h6 class="giant-score">Away</h6></li>
                            <li><h6 class="giant-score">A Fav</h6></li>
                            <li><h6 class="giant-score">A Dog</h6></li>
                            <li><h6 class="giant-score">A Conf</h6></li>
                          </ul>
                        </div>
                        <div class="col-md-6 pe-0 team-game-tallies">
                          <ul class="list-unstyled">
                            <li><h6 class="giant-score">12-22</h6></li>
                            <li><h6 class="giant-score">6-12</h6></li>
                            <li><h6 class="giant-score">6-10</h6></li>
                            <li><h6 class="giant-score">9-16</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4 team-game-3" style="border-left: 1px solid #000000">
                      <div class="row">
                        <div class="col-md-9 ps-1 pe-0 team-game-home-away">
                          <ul class="list-unstyled">
                            <li><h6 class="giant-score">Hm off Away</h6></li>
                            <li><h6 class="giant-score">2nd BB Home</h6></li>
                            <li><h6 class="giant-score">Aw off Home</h6></li>
                            <li><h6 class="giant-score">2nd BB Away</h6></li>
                          </ul>
                        </div>
                        <div class="col-md-3 p-0 team-game-away-tallies">
                          <ul class="list-unstyled">
                            <li><h6 class="giant-score">12-10</h6></li>
                            <li><h6 class="giant-score">6-5</h6></li>
                            <li><h6 class="giant-score">8-14</h6></li>
                            <li><h6 class="giant-score">3-6</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="box-blue-bottom" style="background-color:#2B6B6B;">
                    <h6 class="heading-text-white text-center">
                    EAGLES DIVISION DATA SINCE 2019
                    </h6>
                    <div class="row">
                      <div class="col-md-4 p-0 team-game-hfavs">
                        <ul class="list-unstyled" style="border-right: 1px solid #ffffff">
                          <li>
                            <h6 class="ps-2">
                              H Favs<span class="ms-3">4-5</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              H Dogs<span class="ms-3">1-1</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              H vRvg<span class="ms-3">3-1</span>
                            </h6>
                          </li>
                        </ul>
                      </div>
                      <div class="col-md-4 p-0 team-game-hfavs">
                        <ul class="list-unstyled">
                          <li>
                            <h6 class="ps-2">
                              A Favs <span class="ms-3">4-5</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              A Dogs<span class="ms-3">0-3</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              A wRvg<span class="ms-3">0-3</span>
                            </h6>
                          </li>
                        </ul>
                      </div>
                      <div class="col-md-4 p-0 team-game-hfavs">
                        <ul class="list-unstyled" style="border-left: 1px solid #ffffff">
                          <li>
                            <h6 class="ps-2">
                              Before Div<span class="ms-1">9-13</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              2nd BB Div<span class="ms-2">6-3</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              After Div<span class="ms-3">11-12</span>
                            </h6>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="row">
              <div class="col-md-6 commanders-table col-sm-12 pt-4 px-1">
                <div class="box-white-top-maroon">
                  <div class="row">
                    <div class="col-md-3 ps-1 pe-0 team-scoring">
                      <ul class="list-unstyled">
                        <li><h6>RUSH: 126</h6></li>
                        <li><h6>OYPR: 4.0</h6></li>
                        <li><h6>PASS: 204</h6></li>
                      </ul>
                    </div>
                    <div class="col-md-6 px-0 py-1 team-versus">
                      <h6><strong>WASHINGTON COMMANDERS • NFC EAST</strong></h6>
                      <h6>
                        <small>2022 • 8-8 | 4th • 2023 Win Total: 7.5</small>
                      </h6>
                    </div>
                    <div class="col-md-3 pe-1 ps-0 team-scoring">
                      <ul class="list-unstyled">
                        <li><h6>RUSH: 113</h6></li>
                        <li><h6>DYPR: 4.4</h6></li>
                        <li><h6>PASS: 191</h6></li>
                      </ul>
                    </div>
                  </div>
                </div>
                <div class="py-1">
                  <table class="table first-table-border">
                    <thead class="custom-head-txt">
                      <tr style="
                          border-top: 1px solid #000000;
                          border-bottom: 1px solid #000000;
                        ">
                        <th class="head-yellow-text ps-2" style="border-right: 1px solid #000000" scope="col">
                          SITE/FOE
                        </th>
                        <th class="head-yellow-text text-center" style="border-right: 1px solid #000000" scope="col">
                          DATE
                        </th>
                        <th class="head-yellow-text text-center" style="border-right: 1px solid #000000" scope="col">
                          SU
                        </th>
                        <th class="head-yellow-text text-center" scope="col" colspan="2">
                          PF-PA
                        </th>
                        <th class="head-yellow-text text-center" scope="col">
                          LINE
                        </th>
                        <th class="head-yellow-text text-center" scope="col">
                          ROLE
                        </th>
                        <th class="head-yellow-text text-center" style="border-left: 1px solid #000000" scope="col">
                          OU RESULTS
                        </th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr class="divider-bottom">
                        <th class="text-maroon-highlight-up ps-3" scope="row" style="background-color:#F5BC36;">
                          ARIZONA
                        </th>
                        <td class="text-black-sm score">9/10</td>
                        <td colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-maroon-highlight-up ps-3" scope="row" style="background-color:#F5BC36;">
                          SITE/ FOE
                        </th>
                        <td class="text-black-sm">DATE</td>
                        <td class="text-black-sm-noborder" colspan="4">
                          ATS SERIES
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          GAME NO. MRT
                        </td>
                        
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-maroon-highlight-up ps-3" scope="row" style="background-color:#F5BC36;">
                          ARIZONA
                        </th>
                        <td class="text-black-sm score">9/10</td>
                        <td colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          4-1 ATS Game 1
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-maroon-highlight ps-2" scope="row" style="background-color:#F5BC36;">
                          atDenver
                        </th>
                        <td class="text-black-sm score">9/17</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          0-5 ATS Game 2
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-maroon-highlight-up ps-3" scope="row" style="background-color:#F5BC36;">
                          BUFFALO
                        </th>
                        <td class="text-black-sm score">9/24</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">
                        
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          0-4 Game 3
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-maroon-highlight ps-2" scope="row" style="background-color:#F5BC36;">
                          atPhiladelphia •
                        </th>
                        <td class="text-black-sm score">10/1</td>
                        <td class="text-black-sm ps-1" colspan="4">3-1-2 L6</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          1-4 ATS Game 4
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-maroon-highlight-up ps-3" scope="row" style="background-color:#F5BC36;">
                          CHICAGO T
                        </th>
                        <td class="text-black-sm score">10/8</td>
                        <td class="text-black-sm-borderl ps-1" style="border-right: 1px solid #000000" colspan="4">
                        4-1 L5
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          0-4 ATS Game 5
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-maroon-highlight ps-2" scope="row" style="background-color:#F5BC36;">
                          atAtlanta
                        </th>
                        <td class="text-black-sm score">10/16</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">
                        4-1 L5 / 3-0 A
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          0-5 oU Game 6
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-maroon-highlight ps-2" scope="row" style="background-color:#F5BC36;">
                          atNY Giants •
                        </th>
                        <td class="text-black-sm score">10/22</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">
                        1-4 L5
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        1-4 oU Game 7
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-maroon-highlight-up ps-3" scope="row" style="background-color:#F5BC36;">
                          PHILADELPHIA •
                        </th>
                        <td class="text-black-sm score">10/29</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">
                          ^3-1-2 L6
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          1-4 oU Game 8
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-maroon-highlight ps-2" scope="row" style="background-color:#F5BC36;">
                          atNew England
                        </th>
                        <td class="text-black-sm score">11/5</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          1-4 oU Game 9
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-maroon-highlight ps-2" scope="row" style="background-color:#F5BC36;">
                          atSeattle
                        </th>
                        <td class="text-black-sm score">11/12</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">
                          3-0 L3
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          7-1 Ou Game 10
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-maroon-highlight-up ps-3" scope="row" style="background-color:#F5BC36;">
                          NY GIANTS •
                        </th>
                        <td class="text-black-sm score">11/19</td>
                        <td class="text-black-sm ps-1" colspan="4">
                          ^1-4 L5 / 2-8 H
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          8-1 Ou Game 11
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-maroon-highlight ps-2" scope="row" style="background-color:#F5BC36;">
                          atDallas • T
                        </th>
                        <td class="text-black-sm score">11/23</td>
                        <td class="text-black-sm ps-1" colspan="4">1-3 L4</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          4-0 ATS Game 12
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-maroon-highlight-up ps-3" scope="row" style="background-color:#F5BC36;">
                          MIAMI
                        </th>
                        <td class="text-black-sm score">11/30</td>
                        <td style="border-right: 1px solid #000000" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          1-4 oU Game 13
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-maroon-highlight-up ps-3" scope="row" style="background-color:#F5BC36;">
                          OPEN DATE
                        </th>
                        <td class="text-black-sm score">12/10</td>
                        <td style="border-right: 1px solid #000000" colspan="4"></td>
                        <td colspan="3"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-maroon-highlight ps-2" scope="row" style="background-color:#F5BC36;">
                          atLA Rams
                        </th>
                        <td class="text-black-sm score">12/17</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                         
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-maroon-highlight-up ps-3" scope="row" style="background-color:#F5BC36;">
                          atNY Jets
                        </th>
                        <td class="text-black-sm score">12/24</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          0-4 ATS Game 15
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-maroon-highlight-up ps-3" scope="row" style="background-color:#F5BC36">
                          SAN FRANCISCO
                        </th>
                        <td class="text-black-sm score">12/30</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">1-5 ATS Game 16</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-maroon-highlight-up ps-3" scope="row" style="background-color:#F5BC36;">
                          DALLAS •
                        </th>
                        <td class="text-black-sm score">1/7</td>
                        <td class="text-black-sm ps-1" colspan="4">^1-3L4</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          0-2 ATS Game 17
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="col-md-6 commanders-col col-sm-12 pt-4 px-0">
                <div class="box-maroon-top">
                  <h6>COMMANDERSS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                  <h6>HOME: 2-5 • AWAY: 2-6 • FAVS: 2-3 • DOGS: 2-8</h6>
                </div>

                <div class="row pt-4">
                  <div class="col-md-4 helmet-img-helmet">
                    <img src="{{ asset('img/helmets/helmet_red.png') }}" class="img-fluid d-block mx-auto" alt="Image">
                  </div>
                  <div class="col-md-8 pb-4 team-game-tendencies">
                    <div class="box-maroon-commanders-top">
                      <h6 class="text-center commander-heading-text">
                      COMMANDERS Q1 TENDENCIES
                      </h6>
                    </div>
                    <div class="row py-2 team-game-scoring">
                      <div class="col-md-9 pe-0 team-game-loss">
                        <ul class="list-unstyled">
                          <li>
                            <h6 class="commander-score">0-7 vs .500 &gt; foe</h6>
                          </li>
                          <li>
                            <h6 class="commander-score">
                              1-8 vs foe off Su win
                            </h6>
                          </li>
                          <li>
                            <h6 class="commander-score">
                              1-7 vs foe off Su fav loss
                            </h6>
                          </li>
                          <li>
                            <h6 class="commander-score">1-6 dogs vs AFC</h6>
                          </li>
                        </ul>
                      </div>
                      <div class="col-md-3 px-0 team-game-score">
                        <ul class="list-unstyled">
                          <li><h6 class="commander-score">( 0-0 )</h6></li>
                          <li><h6 class="commander-score">( 0-0 )</h6></li>
                          <li><h6 class="commander-score">( 0-0 )</h6></li>
                          <li><h6 class="commander-score">( 0-0 )</h6></li>
                        </ul>
                      </div>
                    </div>
                  </div>
                  <div class="box-maroon-commanders-bottom">
                    <h6 class="text-center commander-heading-text">
                      COMMANDERS ATS RESULTS VS ALL FOES SINCE 2019
                    </h6>
                  </div>
                  <div class="row pt-2 pb-4 px-3 team-game-results">
                    <div class="col-md-4 team-game-3">
                      <div class="row">
                        <div class="col-md-6 pe-0 team-game-home">
                          <ul class="list-unstyled">
                            <li><h6 class="commander-score">Home</h6></li>
                            <li><h6 class="commander-score">H Fav</h6></li>
                            <li><h6 class="commander-score">H Dog</h6></li>
                            <li><h6 class="commander-score">H Conf</h6></li>
                          </ul>
                        </div>
                        <div class="col-md-6 pe-0 team-game-tallies" style="border-right: 1px solid #000000">
                          <ul class="list-unstyled">
                            <li><h6 class="commander-score">14-18</h6></li>
                            <li><h6 class="commander-score">3-6</h6></li>
                            <li><h6 class="commander-score">10-12</h6></li>
                            <li><h6 class="commander-score">12-12</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4 team-game-3">
                      <div class="row">
                        <div class="col-md-6 pe-0 team-game-home">
                          <ul class="list-unstyled">
                            <li><h6 class="commander-score">Away</h6></li>
                            <li><h6 class="commander-score">A Fav</h6></li>
                            <li><h6 class="commander-score">A Dog</h6></li>
                            <li><h6 class="commander-score">A Conf</h6></li>
                          </ul>
                        </div>
                        <div class="col-md-6 pe-0 team-game-tallies">
                          <ul class="list-unstyled">
                            <li><h6 class="commander-score">15-15</h6></li>
                            <li><h6 class="commander-score">4-3</h6></li>
                            <li><h6 class="commander-score">11-12</h6></li>
                            <li><h6 class="commander-score">11-10</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4 team-game-3" style="border-left: 1px solid #000000">
                      <div class="row">
                        <div class="col-md-9 ps-1 pe-0 team-game-home-away">
                          <ul class="list-unstyled">
                            <li>
                              <h6 class="commander-score">Hm off Away</h6>
                            </li>
                            <li>
                              <h6 class="commander-score">2nd BB Home</h6>
                            </li>
                            <li>
                              <h6 class="commander-score">Aw off Home</h6>
                            </li>
                            <li>
                              <h6 class="commander-score">2nd BB Away</h6>
                            </li>
                          </ul>
                        </div>
                        <div class="col-md-3 p-0 team-game-away-tallies">
                          <ul class="list-unstyled">
                            <li><h6 class="commander-score">11-12</h6></li>
                            <li><h6 class="commander-score">4-9</h6></li>
                            <li><h6 class="commander-score">13-13</h6></li>
                            <li><h6 class="commander-score">4-6</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="box-maroon-bottom">
                    <h6 class="heading-text-white text-center">
                      COMMANDERS DIVISION DATA SINCE 2019
                    </h6>
                    <div class="row">
                      <div class="col-md-4 p-0 team-game-hfavs">
                        <ul class="list-unstyled" style="border-right: 1px solid #ffffff">
                          <li>
                            <h6 class="ps-2">
                              H Favs <span class="ms-3">0-3</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              H Dogs<span class="ms-3">3-5</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              H vRvg<span class="ms-3">4-6</span>
                            </h6>
                          </li>
                        </ul>
                      </div>
                      <div class="col-md-4 p-0 team-game-hfavs">
                        <ul class="list-unstyled">
                          <li>
                            <h6 class="ps-2">
                              A Favs <span class="ms-3">1-1</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              A Dogs<span class="ms-3">4-4</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              A wRvg<span class="ms-3">3-4</span>
                            </h6>
                          </li>
                        </ul>
                      </div>
                      <div class="col-md-4 p-0 team-game-hfavs">
                        <ul class="list-unstyled" style="border-left: 1px solid #ffffff">
                          <li>
                            <h6 class="ps-2">
                              Before Div<span class="ms-2">8-12</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              2nd BB Div<span class="ms-2">3-7</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              After Div<span class="ms-3">6-14</span>
                            </h6>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-----------------------------Second Table Row End------------------------------->

    <!-----------------------------Third Table Row Start------------------------------->
    <div class="third_table px-0">
      <div class="container">
        <div class="row">
          <div class="col-md-6">
            <div class="row">
              <div class="col-md-6 cardinals-table pt-4 px-1">
                <div class="box-grey-top">
                  <div class="row">
                    <div class="col-md-3 ps-1 pe-0 team-scoring" style="
                      ">
                                            <ul class="list-unstyled">
                                              <li><h6 style="
                        color: #E56823;
                      ">RUSH: 177</h6></li>
                                              <li><h6 style="
                        color: #E56823;
                      ">OYPR: 5.4</h6></li>
                                              <li><h6 style="
                        color: #E56823;
                      ">PASS: 131</h6></li>
                      </ul>
                    </div>
                    <div class="col-md-6 px-0 py-1 team-versus">
                      <h6 style="
                        color: #E56823;
                        "><strong>CHICAGO BEARS • NFC NORTH</strong></h6>
                                              <h6 style="
                          color: #E56823;
                        ">
                                                <small>2022 • 3-14 | 4th • 2023 Win Total: 7.5</small>
                                              </h6>
                                            </div>
                                            <div class="col-md-3 pe-1 ps-0 team-scoring">
                                              <ul class="list-unstyled">
                                                <li><h6 style="
                          color: #E56823;
                        ">RUSH: 157</h6></li>
                                                <li><h6 style="
                          color: #E56823;
                        ">DYPR: 4.9</h6></li>
                                                <li><h6 style="
                          color: #E56823;
                        ">PASS: 219</h6></li>
                                              </ul>
                                            </div>
                                          </div>
                                        </div>
                                        <div class="py-1">
                                          <table class="table first-table-border">
                                            <thead class="custom-head-txt">
                                              <tr style="
                                                  border-top: 1px solid #000000;
                                                  border-bottom: 1px solid #000000;
                                                ">
                                                <th class="head-red-text ps-2" style="background-color: #26445F;border-right: 1px solid #000000" scope="col">
                                                  SITE/FOE
                                                </th>
                                                <th class="head-red-text text-center" style="background-color: #26445F;border-right: 1px solid #000000" scope="col">
                                                  DATE
                                                </th>
                                                <th class="head-red-text text-center" style="background-color: #26445F;border-right: 1px solid #000000" scope="col">
                                                  SU
                                                </th>
                                                <th class="head-red-text text-center" scope="col" colspan="2" style="
                          background-color: #26445F;
                        ">
                                                  PF-PA
                                                </th>
                                                <th class="head-red-text text-center" scope="col" style="
                          background-color: #26445F;
                        ">
                                                  LINE
                                                </th>
                                                <th class="head-red-text text-center" scope="col" style="
                          background-color: #26445F;
                        ">
                                                  ROLE
                                                </th>
                                                <th class="head-red-text text-center" style="background-color: #26445F;border-left: 1px solid #000000" scope="col">
                                                  OU RESULTS
                                                </th>
                                              </tr>
                                            </thead>
                                            <tbody>
                                              <tr class="divider-bottom">
                                                <th class="text-grey-highlight ps-2" scope="row" style="
                          color: white;
                          background-color: #E56823;
                        ">
                                                GREEN BAY •
                                                </th>
                                                <td class="text-black-sm score">9/10</td>
                                                <td class="text-black-sm ps-1" colspan="4"></td>
                                                <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                                              </tr>
                                              <tr class="divider-bottom">
                                                <th class="text-grey-highlight-up ps-3" scope="row" style="
                          color: white;
                          background-color: #E56823;
                        ">
                                                  SITE/ FOE
                                                </th>
                                                <td class="text-black-sm">DATE</td>
                                                <td class="text-black-sm-noborder" colspan="4">
                                                  ATS SERIES
                                                </td>
                                                <td class="text-black-sm-borderl ps-1" colspan="3">
                                                  GAME NO. MRT
                                                </td>
                                                
                                              </tr>
                                              <tr class="divider-bottom">
                                                <th class="text-grey-highlight ps-2" scope="row" style="
                          color: white;
                          background-color: #E56823;
                        ">
                                                GREEN BAY •
                                                </th>
                                                <td class="text-black-sm score">9/10</td>
                                                <td class="text-black-sm-borderl ps-1">0-8 L8/ 2-8 H</td>
                                                <td colspan="3"></td>
                                                <td class="text-black-sm-borderl" colspan="2"></td>
                                              </tr>
                                              <tr class="divider-bottom">
                                                <th class="text-grey-highlight-up ps-3" scope="row" style="
                          color: white;
                          background-color: #E56823;
                        ">
                                                atTampa Bay
                                                </th>
                                                <td class="text-black-sm score">9/17</td>
                                                <td class="text-black-sm-borderl ps-1" colspan="4">
                                                1-3 L4A
                                                </td>
                                                <td class="text-black-sm-borderl ps-1" colspan="3">2-7 SU Game 1</td>
                                              </tr>
                                              <tr class="divider-bottom">
                                                <th class="text-grey-highlight-up ps-3" scope="row" style="
                          color: white;
                          background-color: #E56823;
                        ">
                                                atKansas City
                                                </th>
                                                <td class="text-black-sm score">9/24</td>
                                                <td colspan="4"></td>
                                                <td class="text-black-sm-borderl ps-1" colspan="3">0-6 oU Game 2</td>
                                              </tr>
                                              <tr class="divider-bottom">
                                                <th class="text-grey-highlight ps-2" scope="row" style="
                          color: white;
                          background-color: #E56823;
                        ">
                                                DENVER
                                                </th>
                                                <td class="text-black-sm score">10/1</td>
                                                <td></td>
                                                <td colspan="3"></td>
                                                <td class="text-black-sm-borderl" colspan="2"></td>
                                              </tr>
                                              <tr class="divider-bottom">
                                                <th class="text-grey-highlight-up ps-3" scope="row" style="
                          color: white;
                          background-color: #E56823;
                        ">
                                                atWashington T
                                                </th>
                                                <td class="text-black-sm score">10/5</td>
                                                <td class="text-black-sm ps-1" colspan="4">1-4 L5</td>
                                                <td class="text-black-sm-borderl ps-1" colspan="3">0-4 oU Game 4</td>
                                              </tr>
                                              <tr class="divider-bottom">
                                                <th class="text-grey-highlight ps-2" scope="row" style="
                          color: white;
                          background-color: #E56823;
                        ">
                                                MINNESOTA •
                                                </th>
                                                <td class="text-black-sm score">10/15</td>
                                                <td class="text-black-sm ps-1" colspan="4">
                                                1-3 L4
                                                </td>
                                                <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                                              </tr>
                                              <tr class="divider-bottom">
                                                <th class="text-grey-highlight ps-2" scope="row" style="
                          color: white;
                          background-color: #E56823;
                        ">
                                                LAS VEGAS
                                                </th>
                                                <td class="text-black-sm score">10/22</td>
                                                <td class="text-black-sm ps-1" colspan="4"></td>
                                                <td class="text-black-sm-borderl ps-1" colspan="3">1-4 ATS Game 6</td>
                                              </tr>
                                              <tr class="divider-bottom">
                                                <th class="text-grey-highlight-up ps-3" scope="row" style="
                          color: white;
                          background-color: #E56823;
                        ">
                                                atLA Chargers
                                                </th>
                                                <td class="text-black-sm score">10/29</td>
                                                <td style="border-right: 1px solid #000000" colspan="4"></td>
                                                <td class="text-black-sm-borderl ps-1" colspan="3">
                                                1-8 oU Game 7
                                                </td>
                                              </tr>
                                              <tr class="divider-bottom">
                                                <th class="text-grey-highlight ps-2" scope="row" style="
                          color: white;
                          background-color: #E56823;
                        ">
                                                atNew Orleans
                                                </th>
                                                <td class="text-black-sm score">11/5</td>
                                                <td class="text-black-sm-borderl ps-1" colspan="4">
                                                1-5 L6
                                                </td>
                                                <td class="text-black-sm-borderl ps-1" colspan="3">
                                                4-1 Ou Game 8
                                                </td>
                                              </tr>
                                              <tr class="divider-bottom">
                                                <th class="text-grey-highlight-up ps-3" scope="row" style="
                          color: white;
                          background-color: #E56823;
                        ">
                                                CAROLINA T
                                                </th>
                                                <td class="text-black-sm score">11/9</td>
                                                <td colspan="4"></td>
                                                <td class="text-black-sm-borderl ps-1" colspan="3">
                                                4-1 ATS Game 9
                                                </td>
                                              </tr>
                                              <tr class="divider-bottom">
                                                <th class="text-grey-highlight ps-2" scope="row" style="
                          color: white;
                          background-color: #E56823;
                        ">
                                                atDetroit •
                                                </th>
                                                <td class="text-black-sm score">11/19</td>
                                                <td class="text-black-sm ps-1" colspan="4">0-3 L3</td>
                                                <td class="text-black-sm-borderl ps-1" colspan="3">0-4 ATS Game 10</td>
                                              </tr>
                                              <tr class="divider-bottom">
                                                <th class="text-grey-highlight-up ps-3" scope="row" style="
                          color: white;
                          background-color: #E56823;
                        ">
                                                atMinnesota • M
                                                </th>
                                                <td class="text-black-sm score">11/27</td>
                                                <td class="text-black-sm ps-1" colspan="4">^1-3 L4</td>
                                                <td class="text-black-sm-borderl ps-1" colspan="3">
                                                0-4 ATS Game 11
                                                </td>
                                              </tr>
                                              <tr class="divider-bottom">
                                                <th class="text-grey-highlight ps-2" scope="row" style="
                          color: white;
                          background-color: #E56823;
                        ">
                                                OPEN DATE
                                                </th>
                                                <td class="text-black-sm score">12/3</td>
                                                <td class="text-black-sm ps-1" colspan="4"></td>
                                                <td class="text-black-sm-borderl ps-1" colspan="3">
                                                1-15 ATS Game 12
                                                </td>
                                              </tr>
                                              <tr class="divider-bottom">
                                                <th class="text-grey-highlight-up ps-3" scope="row" style="
                          color: white;
                          background-color: #E56823;
                        ">
                                                DETROIT •
                                                </th>
                                                <td class="text-black-sm score">12/10</td>
                                                <td class="text-black-sm ps-1" colspan="4">^0-3 L3</td>
                                                <td class="text-black-sm-borderl ps-1" colspan="3">
                                                  
                                                </td>
                                              </tr>
                                              <tr class="divider-bottom">
                                                <th class="text-grey-highlight-up ps-3" scope="row" style="
                          color: white;
                          background-color: #E56823;
                        ">
                                                at Cleveland S
                                                </th>
                                                <td class="text-black-sm score">12/16</td>
                                                <td class="text-black-sm ps-1" colspan="4"></td>
                                                <td class="text-black-sm-borderl ps-1" colspan="3">
                                                1-5 oU Game 14
                                                </td>
                                              </tr>
                                              <tr class="divider-bottom">
                                                <th class="text-grey-highlight ps-2" scope="row" style="
                          color: white;
                          background-color: #E56823;
                        ">
                                                ARIZONA
                                                </th>
                                                <td class="text-black-sm score">12/24</td>
                                                <td class="text-black-sm ps-1" colspan="4">0-3 L3</td>
                                                <td class="text-black-sm-borderl ps-1" colspan="3">
                                                
                                                </td>
                                              </tr>
                                              <tr class="divider-bottom">
                                                <th class="text-grey-highlight ps-2" scope="row" style="
                          color: white;
                          background-color: #E56823;
                        ">
                        ATLANTA
                        </th>
                        <td class="text-black-sm score">12/31</td>
                        <td class="text-black-sm ps-1" colspan="4">3-1 L4</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
                          color: white;
                          background-color: #E56823;
                        ">
                        atGreen Bay •
                        </th>
                        <td class="text-black-sm score">1/7</td>
                        <td class="text-black-sm ps-1" colspan="4">^0-8L8 / 3-7 A</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">2-0 ATS Game 17</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="col-md-6 cardinals-col pt-4 px-0">
                <div class="box-red-top" style="
                    background-color: #26445F;
                  ">
                  <h6>BEARS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                  <h6>HOME: 4-3 • AWAY: 3-5 • FAVS: 3-3 • DOGS: 3-5</h6>
                </div>

                <div class="row pt-4">
                  <div class="col-md-4 helmet-img-helmet">
                    <img src="{{ asset('img/helmets/CHICAGO BEARS.png') }}" class="img-fluid d-block mx-auto" alt="Image">
                  </div>
                  <div class="col-md-8 pb-4 team-game-tendencies">
                    <div class="box-red-cardinals-top" style="
                        background-color: #26445F;
                      ">
                      <h6 class="text-center cardinal-heading-text" style="
                        background-color: #26445F;
                        color: white;
                      ">
                      BEARS Q1 TENDENCIES
                      </h6>
                    </div>
                    <div class="row py-2 team-game-scoring">
                      <div class="col-md-9 pe-0 team-game-loss">
                        <ul class="list-unstyled">
                          <li>
                            <h6 class="cardinal-score">
                            6-0 home off DD loss
                            </h6>
                          </li>
                          <li>
                            <h6 class="cardinal-score">
                            7-2 home vs NFC foes
                            </h6>
                          </li>
                          <li>
                            <h6 class="cardinal-score">
                            1-7 A vs foe off $ATS loss
                            </h6>
                          </li>
                          <li>
                            <h6 class="cardinal-score">
                            2-11 oU home games
                            </h6>
                          </li>
                        </ul>
                      </div>
                      <div class="col-md-3 px-0 team-game-score">
                        <ul class="list-unstyled">
                          <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                          <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                          <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                          <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                        </ul>
                      </div>
                    </div>
                  </div>
                  <div class="box-red-cardinals-bottom" style="
                      background-color: #26445F;
                    ">
                                        <h6 class="text-center cardinal-heading-text" style="
                      background-color: #26445F;
                      color: white;
                    ">
                    BEARS ATS RESULTS VS ALL FOES SINCE 2019
                    </h6>
                  </div>
                  <div class="row pt-2 pb-4 px-3 team-game-results">
                    <div class="col-md-4 team-game-3">
                      <div class="row">
                        <div class="col-md-6 pe-0 team-game-home">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">Home</h6></li>
                            <li><h6 class="cardinal-score">H Fav</h6></li>
                            <li><h6 class="cardinal-score">H Dog</h6></li>
                            <li><h6 class="cardinal-score">H Conf</h6></li>
                          </ul>
                        </div>
                        <div class="col-md-6 pe-0 team-game-tallies" style="border-right: 1px solid #000000">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">12-20</h6></li>
                            <li><h6 class="cardinal-score">4-8</h6></li>
                            <li><h6 class="cardinal-score">7-12</h6></li>
                            <li><h6 class="cardinal-score">9-15</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4 team-game-3">
                      <div class="row">
                        <div class="col-md-6 pe-0 team-game-home">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">Away</h6></li>
                            <li><h6 class="cardinal-score">A Fav</h6></li>
                            <li><h6 class="cardinal-score">A Dog</h6></li>
                            <li><h6 class="cardinal-score">A Conf</h6></li>
                          </ul>
                        </div>
                        <div class="col-md-6 pe-0 team-game-tallies">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">11-22</h6></li>
                            <li><h6 class="cardinal-score">2-4</h6></li>
                            <li><h6 class="cardinal-score">9-18</h6></li>
                            <li><h6 class="cardinal-score">7-18</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4 team-game-3" style="border-left: 1px solid #000000">
                      <div class="row">
                        <div class="col-md-9 ps-1 pe-0 team-game-home-away">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">Hm off Away</h6></li>
                            <li><h6 class="cardinal-score">2nd BB Home</h6></li>
                            <li><h6 class="cardinal-score">Aw off Home</h6></li>
                            <li><h6 class="cardinal-score">2nd BB Away</h6></li>
                          </ul>
                        </div>
                        <div class="col-md-3 p-0 team-game-away-tallies">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">8-15</h6></li>
                            <li><h6 class="cardinal-score">3-3</h6></li>
                            <li><h6 class="cardinal-score">7-18</h6></li>
                            <li><h6 class="cardinal-score">3-3</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="box-red-bottom" style="
                      background-color: #26445F;
                    ">
                    <h6 class="heading-text-white text-center">
                    BEARS DIVISION DATA SINCE 2019
                    </h6>
                    <div class="row">
                      <div class="col-md-4 p-0 team-game-hfavs">
                        <ul class="list-unstyled" style="border-right: 1px solid #ffffff">
                          <li>
                            <h6 class="ps-2">
                              H Favs<span class="ms-3">2-4</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              H Dogs<span class="ms-3">0-5</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              H vRvg<span class="ms-3">1-4</span>
                            </h6>
                          </li>
                        </ul>
                      </div>
                      <div class="col-md-4 p-0 team-game-hfavs">
                        <ul class="list-unstyled">
                          <li>
                            <h6 class="ps-2">
                              A Favs <span class="ms-3">0-3</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              A Dogs<span class="ms-3">3-6</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              A wRvg<span class="ms-3">2-6</span>
                            </h6>
                          </li>
                        </ul>
                      </div>
                      <div class="col-md-4 p-0 team-game-hfavs">
                        <ul class="list-unstyled" style="border-left: 1px solid #ffffff">
                          <li>
                            <h6 class="ps-2">
                              Before Div<span class="ms-1">8-14</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              2nd BB Div<span class="ms-2">0-4</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              After Div<span class="ms-2">6-14</span>
                            </h6>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="row">
              <div class="col-md-6 cardinals-table col-sm-12 pt-4 px-1">
                <div class="box-grey-top" style="
                    border: 1px solid;
                  ">
                  <div class="row">
                    <div class="col-md-3 ps-1 pe-0 team-scoring">
                      <ul class="list-unstyled">
                        <li><h6 style="
                        color: #075C90;
                      ">RUSH: 128</h6></li>
                        <li><h6 style="
                        color: #075C90;
                      ">OYPR: 4.5</h6></li>
                        <li><h6 style="
                        color: #075C90;
                      ">PASS: 252</h6></li>
                      </ul>
                    </div>
                    <div class="col-md-6 px-0 py-1 team-versus">
                      <h6 style="
                        color: #075C90;
                      "><strong>DETROIT LIONS • NFC NORTH</strong></h6>
                      <h6 style="
                        color: #075C90;
                      ">
                        <small>2022 • 9-8 | 2nd • 2023 Win Total: 9</small>
                      </h6>
                    </div>
                    <div class="col-md-3 pe-1 ps-0 team-scoring">
                      <ul class="list-unstyled">
                        <li><h6 style="
                          color: #075C90;
                        ">RUSH: 147</h6></li>
                        <li><h6 style="
                          color: #075C90;
                        ">DYPR: 5.2</h6></li>
                        <li><h6 style="
                          color: #075C90;
                        ">PASS: 246</h6></li>
                      </ul>
                    </div>
                  </div>
                </div>
                <div class="py-1">
                  <table class="table first-table-border">
                    <thead class="custom-head-txt">
                      <tr style="
                          border-top: 1px solid #000000;
                          border-bottom: 1px solid #000000;
                        ">
                        <th class="head-red-text ps-2" style="background-color: #D3DAE4;color: #075C90;border-right: 1px solid #000000" scope="col">
                          SITE/FOE
                        </th>
                        <th class="head-red-text text-center" style="background-color: #D3DAE4;color: #075C90;border-right: 1px solid #000000" scope="col">
                          DATE
                        </th>
                        <th class="head-red-text text-center" style="background-color: #D3DAE4;color: #075C90;border-right: 1px solid #000000" scope="col">
                          SU
                        </th>
                        <th class="head-red-text text-center" scope="col" colspan="2" style="
                          background-color: #D3DAE4;
                          color: #075C90;
                        ">
                          PF-PA
                        </th>
                        <th class="head-red-text text-center" scope="col" style="
                          background-color: #D3DAE4;
                          color: #075C90;
                        ">
                          LINE
                        </th>
                        <th class="head-red-text text-center" scope="col" style="
                          background-color: #D3DAE4;
                          color: #075C90;
                        ">
                          ROLE
                        </th>
                        <th class="head-red-text text-center" style="background-color: #D3DAE4;color: #075C90;border-left: 1px solid #000000" scope="col">
                          OU RESULTS
                        </th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
                          background-color: #075C90;
                          color: white;
                        ">
                        atKansas City T
                        </th>
                        <td class="text-black-sm score">9/7</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
                          background-color: #075C90;
                          color: white;
                        ">
                          SITE/ FOE
                        </th>
                        <td class="text-black-sm">DATE</td>
                        <td class="text-black-sm-noborder" colspan="4">
                          ATS SERIES
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          GAME NO. MRT
                        </td>
                        
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
                          background-color: #075C90;
                          color: white;
                        ">
                        atKansas City T
                        </th>
                        <td class="text-black-sm score">9/7</td>
                        <td class="text-black-sm-borderl ps-1"></td>
                        <td colspan="3"></td>
                        <td class="text-black-sm-borderl" colspan="2">12-0 Ou Game 1</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
                          background-color: #075C90;
                          color: white;
                        ">
                        SEATTLE
                        </th>
                        <td class="text-black-sm score">9/17</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">
                        0-4 L4
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
                          background-color: #075C90;
                          color: white;
                        ">
                        ATLANTA
                        </th>
                        <td class="text-black-sm score">9/24</td>
                        <td colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">5-0 ATS Game 3</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
                          background-color: #075C90;
                          color: white;
                        ">
                        atGreen Bay • T
                        </th>
                        <td class="text-black-sm score">9/28</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">3-0 L3</td>
                        <td colspan="3"></td>
                        <td class="text-black-sm-borderl" colspan="2"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
                          background-color: #075C90;
                          color: white;
                        ">
                        CAROLINA
                        </th>
                        <td class="text-black-sm score">10/8</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">1-4 L5</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">0-4 oU Game 5</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
                          background-color: #075C90;
                          color: white;
                        ">
                        atTampa Bay
                        </th>
                        <td class="text-black-sm score">10/15</td>
                        <td class="text-black-sm ps-1" colspan="4">
                         
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
                          background-color: #075C90;
                          color: white;
                        ">
                        atBaltimore
                        </th>
                        <td class="text-black-sm score">10/22</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">1-5 ATS Game 7</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
                          background-color: #075C90;
                          color: white;
                        ">
                        LAS VEGAS M
                        </th>
                        <td class="text-black-sm score">10/30</td>
                        <td style="border-right: 1px solid #000000" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        1-4 ATS Game 8
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
                          background-color: #075C90;
                          color: white;
                        ">
                        OPEN DATE
                        </th>
                        <td class="text-black-sm score">11/5</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">
                        
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                         
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
                          background-color: #075C90;
                          color: white;
                        ">
                        atLA Chargers
                        </th>
                        <td class="text-black-sm score">11/12</td>
                        <td colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
                          background-color: #075C90;
                          color: white;
                        ">
                        CHICAGO •
                        </th>
                        <td class="text-black-sm score">11/19</td>
                        <td class="text-black-sm ps-1" colspan="4">3-0 L3</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
                          background-color: #075C90;
                          color: white;
                        ">
                        GREEN BAY • T
                        </th>
                        <td class="text-black-sm score">11/23</td>
                        <td class="text-black-sm ps-1" colspan="4">^3-0 L3 / 8-2 H</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        1-4 ATS Game 11
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
                          background-color: #075C90;
                          color: white;
                        ">
                        atNew Orleans
                        </th>
                        <td class="text-black-sm score">12/3</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        9-2 oU Game 12
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
                          background-color: #075C90;
                          color: white;
                        ">
                        atChicago •
                        </th>
                        <td class="text-black-sm score">12/10</td>
                        <td class="text-black-sm ps-1" colspan="4">^3-0 L3</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
                          background-color: #075C90;
                          color: white;
                        ">
                        DENVER S
                        </th>
                        <td class="text-black-sm score">12/16</td>
                        <td class="text-black-sm ps-1" colspan="4">0-3 L3</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                         
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
                          background-color: #075C90;
                          color: white;
                        ">
                        atMinnesota •
                        </th>
                        <td class="text-black-sm score">12/24</td>
                        <td class="text-black-sm ps-1" colspan="4">5-0 L5</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        1-6 ATS Game 15
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
                          background-color: #075C90;
                          color: white;
                        ">
                        atDallas S
                        </th>
                        <td class="text-black-sm score">12/30</td>
                        <td class="text-black-sm ps-1" colspan="4">1-3 L4</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        5-1 ATS Game 16
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
                          background-color: #075C90;
                          color: white;
                        ">
                        MINNESOTA •
                        </th>
                        <td class="text-black-sm score">1/7</td>
                        <td class="text-black-sm ps-1" colspan="4">^5-0 L5</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">2-0 ATS Game 17</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="col-md-6 cardinals-col col-sm-12 pt-4 px-0">
                <div class="box-red-top" style="
                          background-color: #075C90;
                        ">
                  <h6>LIONS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                  <h6>HOME: 6-3 • AWAY: 3-4 • FAVS: 0-3 • DOGS: 8-4</h6>
                </div>

                <div class="row pt-4">
                  <div class="col-md-4 helmet-img-helmet">
                    <img src="{{ asset('img/helmets/DETROIT LIONS.png') }}" class="img-fluid d-block mx-auto" alt="Image">
                  </div>
                  <div class="col-md-8 pb-4 team-game-tendencies">
                    <div class="box-red-cardinals-top" style="
                          background-color: #D3DAE4;
                          border: 1px solid  #075C90;
                        ">
                      <h6 class="text-center cardinal-heading-text" style="
                          color: #075C90;
                        ">
                      LIONS Q1 TENDENCIES
                      </h6>
                    </div>
                    <div class="row py-2 team-game-results">
                      <div class="col-md-9 pe-0 team-game-loss">
                        <ul class="list-unstyled">
                          <li>
                            <h6 class="cardinal-score">
                            7-1 vs -500 ( 0-4 vs 500+ )
                            </h6>
                          </li>
                          <li>
                            <h6 class="cardinal-score">
                            5-1 vs foe off Win
                            </h6>
                          </li>
                          <li>
                            <h6 class="cardinal-score">
                            5-0 Ou Game 1 vs AFC
                            </h6>
                          </li>
                          <li><h6 class="cardinal-score">10-2 Ou off non-div</h6></li>
                        </ul>
                      </div>
                      <div class="col-md-3 px-0 team-game-score">
                        <ul class="list-unstyled">
                          <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                          <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                          <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                          <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                        </ul>
                      </div>
                    </div>
                  </div>
                  <div class="box-red-cardinals-bottom" style="
                          background-color: #D3DAE4;
                          border: 1px solid #075C90;
                        ">
                    <h6 class="text-center cardinal-heading-text" style="
                          color: #075C90;
                        ">
                    LIONS ATS RESULTS VS ALL FOES SINCE 2019
                    </h6>
                  </div>
                  <div class="row pt-2 pb-4 px-3">
                    <div class="col-md-4 team-game-3">
                      <div class="row">
                        <div class="col-md-6 pe-0 team-game-home">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">Home</h6></li>
                            <li><h6 class="cardinal-score">H Fav</h6></li>
                            <li><h6 class="cardinal-score">H Dog</h6></li>
                            <li><h6 class="cardinal-score">H Conf</h6></li>
                          </ul>
                        </div>
                        <div class="col-md-6 pe-0 team-game-tallies" style="border-right: 1px solid #000000">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">20-13</h6></li>
                            <li><h6 class="cardinal-score">4-3</h6></li>
                            <li><h6 class="cardinal-score">15-10</h6></li>
                            <li><h6 class="cardinal-score">15-9</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4 team-game-3">
                      <div class="row">
                        <div class="col-md-6 pe-0 team-game-home">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">Away</h6></li>
                            <li><h6 class="cardinal-score">A Fav</h6></li>
                            <li><h6 class="cardinal-score">A Dog</h6></li>
                            <li><h6 class="cardinal-score">A Conf</h6></li>
                          </ul>
                        </div>
                        <div class="col-md-6 pe-0 team-game-tallies">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">16-17</h6></li>
                            <li><h6 class="cardinal-score">1-3</h6></li>
                            <li><h6 class="cardinal-score">15-13</h6></li>
                            <li><h6 class="cardinal-score">12-12</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4 team-game-3" style="border-left: 1px solid #000000">
                      <div class="row">
                        <div class="col-md-9 ps-1 pe-0 team-game-home-away">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">Hm off Away</h6></li>
                            <li><h6 class="cardinal-score">2nd BB Home</h6></li>
                            <li><h6 class="cardinal-score">Aw off Home</h6></li>
                            <li><h6 class="cardinal-score">2nd BB Away</h6></li>
                          </ul>
                        </div>
                        <div class="col-md-3 p-0 team-game-away-tallies">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">12-11</h6></li>
                            <li><h6 class="cardinal-score">6-1</h6></li>
                            <li><h6 class="cardinal-score">11-12</h6></li>
                            <li><h6 class="cardinal-score">5-4</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="box-red-bottom" style="
                          background-color: #075C90;
                        ">
                    <h6 class="heading-text-white text-center">
                    LIONS DIVISION DATA SINCE 2019
                    </h6>
                    <div class="row">
                      <div class="col-md-4 p-0 team-game-hfavs">
                        <ul class="list-unstyled" style="border-right: 1px solid #ffffff">
                          <li>
                            <h6 class="ps-2">
                              H Favs <span class="ms-3">2-1</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              H Dogs<span class="ms-3">8-1</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              H vRvg<span class="ms-3">8-2</span>
                            </h6>
                          </li>
                        </ul>
                      </div>
                      <div class="col-md-4 p-0 team-game-hfavs">
                        <ul class="list-unstyled">
                          <li>
                            <h6 class="ps-2">
                              A Favs <span class="ms-3">0-0</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              A Dogs<span class="ms-3">6-6</span>
                            </h6>
                          </li> 
                          <li>
                            <h6 class="ps-2">
                              A wRvg<span class="ms-3">3-5</span>
                            </h6>
                          </li>
                        </ul>
                      </div>
                      <div class="col-md-4 p-0 team-game-hfavs">
                        <ul class="list-unstyled" style="border-left: 1px solid #ffffff">
                          <li>
                            <h6 class="ps-2">
                              Before Div<span class="ms-1">12-11</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              2nd BB Div<span class="ms-2">5-3</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              After Div<span class="ms-2">10-10</span>
                            </h6>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-----------------------------Third Table Row End------------------------------->

    <!-----------------------------Fourth Table Row Start------------------------------->
    <div classname="fourth_table px-0">
      <div class="container">
        <div class="row">
          <div class="col-md-6">
            <div class="row">
              <div class="col-md-6 cardinals-table pt-4 px-1">
                <div class="box-grey-top" style="
                            border: 1px solid #FFECBC;
                        ">
                  <div class="row">
                    <div class="col-md-3 ps-1 pe-0 team-scoring">
                      <ul class="list-unstyled">
                        <li><h6 style="
                            color: #005F40;
                        ">RUSH: 124</h6></li>
                        <li><h6 style="
    color: #005F40;
">OYPR: 4.6</h6></li>
                        <li><h6 style="
    color: #005F40;
">PASS: 214</h6></li>
                      </ul>
                    </div>
                    <div class="col-md-6 px-0 py-1 team-versus">
                      <h6 style="
                            color: #005F40;
                        "><strong>GREEN BAY PACKERS • NFC NORTH</strong></h6>
                      <h6 style="
                            color: #005F40;
                        ">
                        <small>2022 • 8-9 | 3rd • 2023 Win Total: 7.5</small>
                      </h6>
                    </div>
                    <div class="col-md-3 pe-1 ps-0 team-scoring">
                      <ul class="list-unstyled">
                        <li><h6 style="
                            color: #005F40;
                        ">RUSH: 140</h6></li>
                        <li><h6 style="
                            color: #005F40;
                        ">DYPR: 5.0</h6></li>
                        <li><h6 style="
                            color: #005F40;
                        ">PASS: 197</h6></li>
                      </ul>
                    </div>
                  </div>
                </div>
                <div class="py-1">
                  <table class="table first-table-border">
                    <thead class="custom-head-txt">
                      <tr style="
                          border-top: 1px solid #000000;
                          border-bottom: 1px solid #000000;
                        ">
                        <th class="head-red-text ps-2" style="background-color: #FFECBC;color: #005F40;border-right: 1px solid #000000" scope="col">
                          SITE/FOE
                        </th>
                        <th class="head-red-text text-center" style="background-color: #FFECBC;color: #005F40;border-right: 1px solid #000000" scope="col">
                          DATE
                        </th>
                        <th class="head-red-text text-center" style="background-color: #FFECBC;color: #005F40;border-right: 1px solid #000000" scope="col">
                          SU
                        </th>
                        <th class="head-red-text text-center" scope="col" colspan="2" style="
                            background-color: #FFECBC;
                            color: #005F40;
                        ">
                          PF-PA
                        </th>
                        <th class="head-red-text text-center" scope="col" style="
                            background-color: #FFECBC;
                            color: #005F40;
                        ">
                          LINE
                        </th>
                        <th class="head-red-text text-center" scope="col" style="
                            background-color: #FFECBC;
                            color: #005F40;
                        ">
                          ROLE
                        </th>
                        <th class="head-red-text text-center" style="background-color: #FFECBC;color: #005F40;border-left: 1px solid #000000" scope="col">
                          OU RESULTS
                        </th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
                            background-color: #005F40;
                            color: white;
                        ">
                        atChicago •
                        </th>
                        <td class="text-black-sm score">9/10</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
                            background-color: #005F40;
                            color: white;
                        ">
                          SITE/ FOE
                        </th>
                        <td class="text-black-sm">DATE</td>
                        <td class="text-black-sm-noborder" colspan="4">
                          ATS SERIES
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          GAME NO. MRT
                        </td>
                        
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
                            background-color: #005F40;
                            color: white;
                        ">
                        atChicago •
                        </th>
                        <td class="text-black-sm score">9/10</td>
                        <td class="text-black-sm-borderl ps-1">8-0 L8 / 8-2 A</td>
                        <td colspan="3"></td>
                        <td class="text-black-sm-borderl" colspan="2"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
                            background-color: #005F40;
                            color: white;
                        ">
                        atAtlanta
                        </th>
                        <td class="text-black-sm score">9/17</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">
                         
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">5-0 ATS Game 2</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
                            background-color: #005F40;
                            color: white;
                        ">
                        NEW ORLEANS
                        </th>
                        <td class="text-black-sm score">9/24</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">1-3 L4</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">4-0 ATS Game 3</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
                            background-color: #005F40;
                            color: white;
                        ">
                        DETROIT • T
                        </th>
                        <td class="text-black-sm score">9/28</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">0-3 L3</td>
                        <td colspan="3"></td>
                        <td class="text-black-sm-borderl" colspan="2"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
                            background-color: #005F40;
                            color: white;
                        ">
                        atLas Vegas M
                        </th>
                        <td class="text-black-sm score">10/9</td>
                        <td colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
                            background-color: #005F40;
                            color: white;
                        ">
                          OPEN DATE
                        </th>
                        <td class="text-black-sm score">10/15</td>
                        <td class="text-black-sm ps-1" colspan="4">
                          
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
                            background-color: #005F40;
                            color: white;
                        ">
                          atDenver
                        </th>
                        <td class="text-black-sm score">10/22</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">0-4 oU Game 6</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
                            background-color: #005F40;
                            color: white;
                        ">
                          MINNESOTA •
                        </th>
                        <td class="text-black-sm score">10/29</td>
                        <td style="border-right: 1px solid #000000" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
                            background-color: #005F40;
                            color: white;
                        ">
                          LA RAMS
                        </th>
                        <td class="text-black-sm score">11/5</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">
                          5-0 L5 / 4-0 H
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                         4-0 ATS Game 8
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
                            background-color: #005F40;
                            color: white;
                        ">
                          at Pittsburgh
                        </th>
                        <td class="text-black-sm score">11/12</td>
                        <td colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                         0-5 oU Game 9
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
                            background-color: #005F40;
                            color: white;
                        ">
                          LA CHARGERS
                        </th>
                        <td class="text-black-sm score">11/19</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
                            background-color: #005F40;
                            color: white;
                        ">
                          atDetroit • T
                        </th>
                        <td class="text-black-sm score">11/23</td>
                        <td class="text-black-sm ps-1" colspan="4">^0-3 L3</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                         1-4 ATS Game 11
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
                            background-color: #005F40;
                            color: white;
                        ">
                          KANSAS CITY
                        </th>
                        <td class="text-black-sm score">12/3</td>
                        <td class="text-black-sm ps-1" colspan="4">3-0 L3</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                         
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
                            background-color: #005F40;
                            color: white;
                        ">
                         atNY Giants M
                        </th>
                        <td class="text-black-sm score">12/11</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                         
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
                            background-color: #005F40;
                            color: white;
                        ">
                          TAMPA BAY
                        </th>
                        <td class="text-black-sm score">12/17</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          1-4 oU Game 14
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
                            background-color: #005F40;
                            color: white;
                        ">
                          atCarolina
                        </th>
                        <td class="text-black-sm score">12/24</td>
                        <td class="text-black-sm ps-1" colspan="4">1-3 L4</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          4-1 ATS Game 15
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
                          background-color: #005F40;
                          color: white;
                      ">
                        atMinnesota •
                        </th>
                        <td class="text-black-sm score">12/31</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                       
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
                          background-color: #005F40;
                          color: white;
                      ">
                        CHICAGO •
                        </th>
                        <td class="text-black-sm score">1/7</td>
                        <td class="text-black-sm ps-1" colspan="4">^8-0 L8 / 7-3 H</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">0-2 ATS Game 17</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="col-md-6 cardinals-col pt-4 px-0">
                <div class="box-red-top" style="
                          background-color: #005F40;
                          color: white;
                      ">
                  <h6>PACKERS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                  <h6>HOME: 7-2 • AWAY: 5-1 • FAVS: 7-3 • DOGS: 5-1</h6>
                </div>

                <div class="row pt-4">
                  <div class="col-md-4 helmet-img-helmet">
                    <img src="{{ asset('img/helmets/GREEN BAY PACKERS.png') }}" class="img-fluid d-block mx-auto" alt="Image">
                  </div>
                  <div class="col-md-8 pb-4 team-game-tendencies">
                    <div class="box-red-cardinals-top" style="
                          background-color: white;
                          border: 1px solid #FFECBC;
                      ">
                      <h6 class="text-center cardinal-heading-text" style="
                          color: #005F40;
                      ">
                      PACKERS Q1 TENDENCIES
                      </h6>
                    </div>
                    <div class="row py-2 team-game-results">
                      <div class="col-md-9 pe-0 team-game-loss">
                        <ul class="list-unstyled">
                          <li>
                            <h6 class="cardinal-score">
                            7-0 off division
                            </h6>
                          </li>
                          <li>
                            <h6 class="cardinal-score">
                            6-1 w/ revenge
                            </h6>
                          </li>
                          <li>
                            <h6 class="cardinal-score">
                            11-3 favs off away
                            </h6>
                          </li>
                          <li><h6 class="cardinal-score">6-1 Ou vs &lt; 8-Win LY foe</h6></li>
                        </ul>
                      </div>
                      <div class="col-md-3 px-0 team-game-score">
                        <ul class="list-unstyled">
                          <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                          <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                          <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                          <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                        </ul>
                      </div>
                    </div>
                  </div>
                  <div class="box-red-cardinals-bottom" style="
                          background-color: white;
                          border: 1px solid #FFECBC;
                      ">
                    <h6 class="text-center cardinal-heading-text" style="
                          color: #005F40;
                      ">
                    PACKERS ATS RESULTS VS ALL FOES SINCE 2019
                    </h6>
                  </div>
                  <div class="row pt-2 pb-4 px-3">
                    <div class="col-md-4 team-game-3">
                      <div class="row">
                        <div class="col-md-6 pe-0 team-game-home">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">Home</h6></li>
                            <li><h6 class="cardinal-score">H Fav</h6></li>
                            <li><h6 class="cardinal-score">H Dog</h6></li>
                            <li><h6 class="cardinal-score">H Conf</h6></li>
                          </ul>
                        </div>
                        <div class="col-md-6 pe-0 team-game-tallies" style="border-right: 1px solid #000000">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">23-13</h6></li>
                            <li><h6 class="cardinal-score">21-13</h6></li>
                            <li><h6 class="cardinal-score">2-0</h6></li>
                            <li><h6 class="cardinal-score">19-8</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4 team-game-3">
                      <div class="row">
                        <div class="col-md-6 pe-0 team-game-home">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">Away</h6></li>
                            <li><h6 class="cardinal-score">A Fav</h6></li>
                            <li><h6 class="cardinal-score">A Dog</h6></li>
                            <li><h6 class="cardinal-score">A Conf</h6></li>
                          </ul>
                        </div>
                        <div class="col-md-6 pe-0 team-game-tallies">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">19-14</h6></li>
                            <li><h6 class="cardinal-score">8-9</h6></li>
                            <li><h6 class="cardinal-score">11-5</h6></li>
                            <li><h6 class="cardinal-score">13-11</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4 team-game-3" style="border-left: 1px solid #000000">
                      <div class="row">
                        <div class="col-md-9 ps-1 pe-0 team-game-home-away">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">Hm off Away</h6></li>
                            <li><h6 class="cardinal-score">2nd BB Home</h6></li>
                            <li><h6 class="cardinal-score">Aw off Home</h6></li>
                            <li><h6 class="cardinal-score">2nd BB Away</h6></li>
                          </ul>
                        </div>
                        <div class="col-md-3 p-0 team-game-away-tallies">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">15-8</h6></li>
                            <li><h6 class="cardinal-score">7-4</h6></li>
                            <li><h6 class="cardinal-score">11-10</h6></li>
                            <li><h6 class="cardinal-score">6-3</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="box-red-bottom" style="
                          background-color: #005F40;
                          color: white;
                      ">
                    <h6 class="heading-text-white text-center">
                    PACKERS DIVISION DATA SINCE 2019
                    </h6>
                    <div class="row">
                      <div class="col-md-4 p-0 team-game-hfavs">
                        <ul class="list-unstyled" style="border-right: 1px solid #ffffff">
                          <li>
                            <h6 class="ps-2">
                              H Favs<span class="ms-3">9-3</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              H Dogs<span class="ms-3">0-0</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              H vRvg<span class="ms-3">3-2</span>
                            </h6>
                          </li>
                        </ul>
                      </div>
                      <div class="col-md-4 p-0 team-game-hfavs">
                        <ul class="list-unstyled">
                          <li>
                            <h6 class="ps-2">
                              A Favs <span class="ms-3">3-5</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              A Dogs<span class="ms-3">3-1</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              A wRvg<span class="ms-3">1-2</span>
                            </h6>
                          </li>
                        </ul>
                      </div>
                      <div class="col-md-4 p-0 team-game-hfavs">
                        <ul class="list-unstyled" style="border-left: 1px solid #ffffff">
                          <li>
                            <h6 class="ps-2">
                              Before Div<span class="ms-1">15-6</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              2nd BB Div<span class="ms-2">4-3</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              After Div<span class="ms-2">17-6</span>
                            </h6>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="row">
              <div class="col-md-6 cardinals-table col-sm-12 pt-4 px-1">
                <div class="box-grey-top">
                  <div class="row">
                    <div class="col-md-3 ps-1 pe-0 team-scoring">
                      <ul class="list-unstyled">
                        <li><h6 style="
                          color: #3F2876;
                      ">RUSH: 96</h6></li>
                        <li><h6 style="
                          color: #3F2876;
                      ">OYPR: 4.1</h6></li>
                        <li><h6 style="
                          color: #3F2876;
                      ">PASS: 264</h6></li>
                      </ul>
                    </div>
                    <div class="col-md-6 px-0 py-1 team-versus">
                      <h6><strong style="
                          color: #3F2876;
                      ">MINNESOTA VIKINGS • NFC NORTH</strong></h6>
                      <h6>
                        <small style="
                          color: #3F2876;
                      ">2022 • 13-4 | 1st • 2023 Win Total: 8.5</small>
                      </h6>
                    </div>
                    <div class="col-md-3 pe-1 ps-0 team-scoring">
                      <ul class="list-unstyled">
                        <li><h6 style="
                          color: #3F2876;
                      ">RUSH: 124</h6></li>
                        <li><h6 style="
                          color: #3F2876;
                      ">DYPR: 4.5</h6></li>
                        <li><h6 style="
                          color: #3F2876;
                      ">PASS: 267</h6></li>
                      </ul>
                    </div>
                  </div>
                </div>
                <div class="py-1">
                  <table class="table first-table-border">
                    <thead class="custom-head-txt">
                      <tr style="
                          border-top: 1px solid #000000;
                          border-bottom: 1px solid #000000;
                        ">
                        <th class="head-red-text ps-2" style="background-color: #F6AF25;border-right: 1px solid #000000" scope="col">
                          SITE/FOE
                        </th>
                        <th class="head-red-text text-center" style="border-right: 1px solid #000000;background-color: #F6AF25;" scope="col">
                          DATE
                        </th>
                        <th class="head-red-text text-center" style="background-color: #F6AF25;border-right: 1px solid #000000" scope="col">
                          SU
                        </th>
                        <th class="head-red-text text-center" scope="col" colspan="2" style="
                          background-color: #F6AF25;
                      ">
                          PF-PA
                        </th>
                        <th class="head-red-text text-center" scope="col" style="
                          background-color: #F6AF25;
                      ">
                          LINE
                        </th>
                        <th class="head-red-text text-center" scope="col" style="
                          background-color: #F6AF25;
                      ">
                          ROLE
                        </th>
                        <th class="head-red-text text-center" style="background-color: #F6AF25;border-left: 1px solid #000000" scope="col">
                          OU RESULTS
                        </th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
                          background-color: #3F2876;
                          color: white;
                      ">
                        TAMPA BAY
                        </th>
                        <td class="text-black-sm score">9/10</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
                          background-color: #3F2876;
                          color: white;
                      ">
                          SITE/ FOE
                        </th>
                        <td class="text-black-sm">DATE</td>
                        <td class="text-black-sm-noborder" colspan="4">
                          ATS SERIES
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          GAME NO. MRT
                        </td>
                        
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
                          background-color: #3F2876;
                          color: white;
                      ">
                        TAMPA BAY
                        </th>
                        <td class="text-black-sm score">9/10</td>
                        <td class="text-black-sm-borderl ps-1"></td>
                        <td colspan="3"></td>
                        <td class="text-black-sm-borderl" colspan="2"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
                          background-color: #3F2876;
                          color: white;
                      ">
                        atPhiladelphia T
                        </th>
                        <td class="text-black-sm score">9/14</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">
                        1-3 L4A
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">1-5 ATS Game 2</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
                          background-color: #3F2876;
                          color: white;
                      ">
                        LA CHARGERS
                        </th>
                        <td class="text-black-sm score">9/24</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">3-0 L3</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
                          background-color: #3F2876;
                          color: white;
                      ">
                        atCarolina
                        </th>
                        <td class="text-black-sm score">10/1</td>
                        <td></td>
                        <td colspan="3"></td>
                        <td class="text-black-sm-borderl" colspan="2">1-4 ATS Game 4</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
                          background-color: #3F2876;
                          color: white;
                      ">
                        KANSAS CITY
                        </th>
                        <td class="text-black-sm score">10/8</td>
                        <td colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">1-5 oU Game 5</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
                          background-color: #3F2876;
                          color: white;
                      ">
                        atChicago •
                        </th>
                        <td class="text-black-sm score">10/15</td>
                        <td class="text-black-sm ps-1" colspan="4">
                        3-1 L4
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">5-1 ATS Game 6</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
                          background-color: #3F2876;
                          color: white;
                      ">
                        SAN FRANCICOM
                        </th>
                        <td class="text-black-sm score">10/23</td>
                        <td class="text-black-sm ps-1" colspan="4">1-3 L4</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">5-1 ATS Game 7</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
                          background-color: #3F2876;
                          color: white;
                      ">
                        atGreen Bay •
                        </th>
                        <td class="text-black-sm score">10/29</td>
                        <td style="border-right: 1px solid #000000" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                         
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
                          background-color: #3F2876;
                          color: white;
                      ">
                        atAtlanta
                        </th>
                        <td class="text-black-sm score">11/5</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">
                        4-1 L5
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        5-1 ATS Game 9
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
                          background-color: #3F2876;
                          color: white;
                      ">
                        NEW ORLEANS
                        </th>
                        <td class="text-black-sm score">11/12</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">1-3 L4</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        4-1 Ou Game 10
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
                          background-color: #3F2876;
                          color: white;
                      ">
                        atDenver
                        </th>
                        <td class="text-black-sm score">11/19</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">5-1 Ou Game 11</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
                          background-color: #3F2876;
                          color: white;
                      ">
                        CHICAGO • M
                        </th>
                        <td class="text-black-sm score">11/27</td>
                        <td class="text-black-sm ps-1" colspan="4">^3-1 L4</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        1-4 ATS Game 12
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
                          background-color: #3F2876;
                          color: white;
                      ">
                        OPEN DATE
                        </th>
                        <td class="text-black-sm score">12/3</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
                          background-color: #3F2876;
                          color: white;
                      ">
                        atLas Vegas
                        </th>
                        <td class="text-black-sm score">12/10</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
                          background-color: #3F2876;
                          color: white;
                      ">
                        atCincinnati S
                        </th>
                        <td class="text-black-sm score">12/16</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        4-1 Ou Game 14
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
                          background-color: #3F2876;
                          color: white;
                      ">
                        DETROIT •
                        </th>
                        <td class="text-black-sm score">12/24</td>
                        <td class="text-black-sm ps-1" colspan="4">0-5 L5</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          0-4 OU Game 15
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
                          background-color: #3F2876;
                          color: white;
                      ">
                        GREEN BAY •
                        </th>
                        <td class="text-black-sm score">12/31</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        1-4 ATS Game 16
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
                          background-color: #3F2876;
                          color: white;
                      ">
                        atDetroit •
                        </th>
                        <td class="text-black-sm score">1/7</td>
                        <td class="text-black-sm ps-1" colspan="4">^0-5 L5</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">2-0 ATS Game 17</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="col-md-6 cardinals-col col-sm-12 pt-4 px-0">
                <div class="box-red-top" style="
                          background-color: #3F2876;
                          color: white;
                      ">
                  <h6>VIKINGS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                  <h6>HOME: 5-3 • AWAY: 2-5 • FAVS: 3-4 • DOGS: 4-4</h6>
                </div>

                <div class="row pt-4">
                  <div class="col-md-4 helmet-img-helmet">
                    <img src="{{ asset('img/helmets/MINNESOTA VIKINGS.png') }}" class="img-fluid d-block mx-auto" alt="Image">
                  </div>
                  <div class="col-md-8 pb-4 team-game-tendencies">
                    <div class="box-red-cardinals-top" style="
                          border: 1px solid #3F2876;
                          background-color: white;
                      ">
                      <h6 class="text-center cardinal-heading-text" style="
                          color: #3F2876;
                      ">
                      VIKINGS Q1 TENDENCIES
                      </h6>
                    </div>
                    <div class="row py-2 team-game-scoring">
                      <div class="col-md-9 pe-0 team-game-loss">
                        <ul class="list-unstyled">
                          <li>
                            <h6 class="cardinal-score">
                            8-2 home vs non-div
                            </h6>
                          </li>
                          <li>
                            <h6 class="cardinal-score">
                            8-2 vss foe off HF role
                            </h6>
                          </li>
                          <li>
                            <h6 class="cardinal-score">
                            0-8 off SU win
                            </h6>
                          </li>
                          <li><h6 class="cardinal-score">1-13 oU off SUATS Win</h6></li>
                        </ul>
                      </div>
                      <div class="col-md-3 px-0 team-game-score">
                        <ul class="list-unstyled">
                          <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                          <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                          <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                          <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                        </ul>
                      </div>
                    </div>
                  </div>
                  <div class="box-red-cardinals-bottom" style="
                              border: 1px solid #3F2876;
                              background-color: white;
                          ">
                    <h6 class="text-center cardinal-heading-text" style="
                              color: #3F2876;
                          ">
                    VIKINGS ATS RESULTS VS ALL FOES SINCE 2019
                    </h6>
                  </div>
                  <div class="row pt-2 pb-4 px-3 team-game-results">
                    <div class="col-md-4 team-game-3">
                      <div class="row">
                        <div class="col-md-6 pe-0 team-game-home">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">Home</h6></li>
                            <li><h6 class="cardinal-score">H Fav</h6></li>
                            <li><h6 class="cardinal-score">H Dog</h6></li>
                            <li><h6 class="cardinal-score">H Conf</h6></li>
                          </ul>
                        </div>
                        <div class="col-md-6 pe-0 team-game-tallies" style="border-right: 1px solid #000000">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">15-19</h6></li>
                            <li><h6 class="cardinal-score">11-16</h6></li>
                            <li><h6 class="cardinal-score">4-3</h6></li>
                            <li><h6 class="cardinal-score">10-15</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4 team-game-3">
                      <div class="row">
                        <div class="col-md-6 pe-0 team-game-home">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">Away</h6></li>
                            <li><h6 class="cardinal-score">A Fav</h6></li>
                            <li><h6 class="cardinal-score">A Dog</h6></li>
                            <li><h6 class="cardinal-score">A Conf</h6></li>
                          </ul>
                        </div>
                        <div class="col-md-6 pe-0 team-game-tallies">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">17-16</h6></li>
                            <li><h6 class="cardinal-score">7-4</h6></li>
                            <li><h6 class="cardinal-score">10-11</h6></li>
                            <li><h6 class="cardinal-score">11-13</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4 team-game-3" style="border-left: 1px solid #000000">
                      <div class="row">
                        <div class="col-md-9 ps-1 pe-0 team-game-home-away">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">H off Away</h6></li>
                            <li><h6 class="cardinal-score">2nd BB Home</h6></li>
                            <li><h6 class="cardinal-score">Aw off Home</h6></li>
                            <li><h6 class="cardinal-score">2nd BB Away</h6></li>
                          </ul>
                        </div>
                        <div class="col-md-3 p-0 team-game-away-tallies">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">7-3</h6></li>
                            <li><h6 class="cardinal-score">3-5</h6></li>
                            <li><h6 class="cardinal-score">10-12</h6></li>
                            <li><h6 class="cardinal-score">7-3</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="box-red-bottom" style="
                              background-color: #3F2876;
                              color: white;
                          ">
                    <h6 class="heading-text-white text-center">
                    VIKINGS DIVISION DATA SINCE 2019
                    </h6>
                    <div class="row">
                      <div class="col-md-4 p-0 team-game-hfavs">
                        <ul class="list-unstyled" style="border-right: 1px solid #ffffff">
                          <li>
                            <h6 class="ps-2">
                              H Favs <span class="ms-3">4-6</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              H Dogs<span class="ms-3">2-0</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              H vRvg<span class="ms-3">2-3</span>
                            </h6>
                          </li>
                        </ul>
                      </div>
                      <div class="col-md-4 p-0 team-game-hfavs">
                        <ul class="list-unstyled">
                          <li>
                            <h6 class="ps-2">
                              A Favs <span class="ms-3">3-2</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              A Dogs<span class="ms-3">2-4</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              A wRvg<span class="ms-3">3-1</span>
                            </h6>
                          </li>
                        </ul>
                      </div>
                      <div class="col-md-4 p-0 team-game-hfavs">
                        <ul class="list-unstyled" style="border-left: 1px solid #ffffff">
                          <li>
                            <h6 class="ps-2">
                              Before Div<span class="ms-1">9-13</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              2nd BB Div<span class="ms-2">5-0</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              After Div<span class="ms-2">12-10</span>
                            </h6>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-----------------------------Fourth Table Row End------------------------------->

    <!-----------------------------Fifth Table Row Start------------------------------->
    <div class="fifth_table px-0">
      <div class="container">
        <div class="row">
          <div class="col-md-6">
            <div class="row">
              <div class="col-md-6 cardinals-table pt-4 px-1">
                <div class="box-grey-top" style="
                              border: 1px solid #000000;
                          ">
                  <div class="row">
                    <div class="col-md-3 ps-1 pe-0 team-scoring">
                      <ul class="list-unstyled">
                        <li><h6>RUSH: 160</h6></li>
                        <li><h6>OYPR: 4.9</h6></li>
                        <li><h6>PASS: 159</h6></li>
                      </ul>
                    </div>
                    <div class="col-md-6 px-0 py-1 team-versus">
                      <h6><strong>ATLANTA FALCONS • NFC SOUTH</strong></h6>
                      <h6>
                        <small>2022 • 7-10 | 2nd • 2023 Win Total: 7.5</small>
                      </h6>
                    </div>
                    <div class="col-md-3 pe-1 ps-0 team-scoring">
                      <ul class="list-unstyled">
                        <li><h6>RUSH: 130</h6></li>
                        <li><h6>DYPR: 4.4</h6></li>
                        <li><h6>PASS: 232</h6></li>
                      </ul>
                    </div>
                  </div>
                </div>
                <div class="py-1">
                  <table class="table first-table-border">
                    <thead class="custom-head-txt">
                      <tr style="
                          border-top: 1px solid #000000;
                          border-bottom: 1px solid #000000;
                        ">
                        <th class="head-red-text ps-2" style="background-color: black;border-right: 1px solid #000000" scope="col">
                          SITE/FOE
                        </th>
                        <th class="head-red-text text-center" style="background-color: black;border-right: 1px solid #000000" scope="col">
                          DATE
                        </th>
                        <th class="head-red-text text-center" style="background-color: black;border-right: 1px solid #000000" scope="col">
                          SU
                        </th>
                        <th class="head-red-text text-center" scope="col" colspan="2" style="
                              background-color: black;
                          ">
                          PF-PA
                        </th>
                        <th class="head-red-text text-center" scope="col" style="
                              background-color: black;
                          ">
                          LINE
                        </th>
                        <th class="head-red-text text-center" scope="col" style="
                              background-color: black;
                          ">
                          ROLE
                        </th>
                        <th class="head-red-text text-center" style="background-color: black;border-left: 1px solid #000000" scope="col">
                          OU RESULTS
                        </th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    color: white;
    background-color: #CF1F25;
">
                        CAROLINA •
                        </th>
                        <td class="text-black-sm score">9/10</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: white;
    background-color: #CF1F25;
">
                          SITE/ FOE
                        </th>
                        <td class="text-black-sm">DATE</td>
                        <td class="text-black-sm-noborder" colspan="4">
                          ATS SERIES
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          GAME NO. MRT
                        </td>
                        
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    color: white;
    background-color: #CF1F25;
">
                        CAROLINA •
                        </th>
                        <td class="text-black-sm score">9/10</td>
                        <td class="text-black-sm-borderl ps-1">1-3 L4</td>
                        <td colspan="3"></td>
                        <td class="text-black-sm-borderl" colspan="2">1-6 ATS Game 1</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: white;
    background-color: #CF1F25;
">
                        GREEN BAY
                        </th>
                        <td class="text-black-sm score">9/17</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">
                         
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">7-1 ATS Game 2</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: white;
    background-color: #CF1F25;
">
                        atDetroit
                        </th>
                        <td class="text-black-sm score">9/24</td>
                        <td colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">9-1 Ou Game 3</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    color: white;
    background-color: #CF1F25;
">
                        n Jacksonville *
                        </th>
                        <td class="text-black-sm score">10/1</td>
                        <td class="text-black-sm-borderl" colspan="3">3-0 L3</td>
                        <td></td>
                        <td class="text-black-sm-borderl" colspan="2">1-5 ATS Game 4</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: white;
    background-color: #CF1F25;
">
                        HOUSTON
                        </th>
                        <td class="text-black-sm score">10/8</td>
                        <td colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">1-5 SU Game 5</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    color: white;
    background-color: #CF1F25;
">
                        WASHINGTON
                        </th>
                        <td class="text-black-sm score">10/15</td>
                        <td class="text-black-sm ps-1" colspan="4">
                        1-4 L5
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">4-1 Ou Game 6</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    color: white;
    background-color: #CF1F25;
">
                        atTampa Bay •
                        </th>
                        <td class="text-black-sm score">10/22</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">0-10 ATS Game 7</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: white;
    background-color: #CF1F25;
">
                        atTennessee
                        </th>
                        <td class="text-black-sm score">10/29</td>
                        <td style="border-right: 1px solid #000000" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                         
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    color: white;
    background-color: #CF1F25;
">
                        MINNESOTA
                        </th>
                        <td class="text-black-sm score">11/5</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">
                        1-4 L5
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        1-5 oU Game 9
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: white;
    background-color: #CF1F25;
">
                        atArizona
                        </th>
                        <td class="text-black-sm score">11/12</td>
                        <td colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        1-8 oU Game 10
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    color: white;
    background-color: #CF1F25;
">
                        OPEN DATE
                        </th>
                        <td class="text-black-sm score">11/19</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: white;
    background-color: #CF1F25;
">
                        NEW ORLEANS •
                        </th>
                        <td class="text-black-sm score">11/26</td>
                        <td class="text-black-sm ps-1" colspan="4">3-1 L4</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        0-8 ATS Game 12
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    color: white;
    background-color: #CF1F25;
">
                        atNY Jets
                        </th>
                        <td class="text-black-sm score">12/3</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                         
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: white;
    background-color: #CF1F25;
">
                        TAMPA BAY •
                        </th>
                        <td class="text-black-sm score">12/10</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        4-1 ATS Game 14
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: white;
    background-color: #CF1F25;
">
                        atCarolina • S
                        </th>
                        <td class="text-black-sm score">12/16</td>
                        <td class="text-black-sm ps-1" colspan="4">^1-3 L4</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        0-8 oU Game 15
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    color: white;
    background-color: #CF1F25;
">
                        INDIANAPOLIS
                        </th>
                        <td class="text-black-sm score">12/24</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    color: white;
    background-color: #CF1F25;
">
                        atChicago
                        </th>
                        <td class="text-black-sm score">12/31</td>
                        <td class="text-black-sm ps-1" colspan="4">1-3 L4</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        2-0 Ou Game 17
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: white;
    background-color: #CF1F25;
">
                        atNew Orleans •
                        </th>
                        <td class="text-black-sm score">1/7</td>
                        <td class="text-black-sm ps-1" colspan="4">^1-3 L4</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="col-md-6 cardinals-col pt-4 px-0">
                <div class="box-red-top" style="
    background-color: black;
">
                  <h6>FALCONS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                  <h6>HOME: 3-5 • AWAY: 4-4 • FAVS: 0-4 • DOGS: 7-5</h6>
                </div>

                <div class="row pt-4">
                  <div class="col-md-4 helmet-img-helmet">
                    <img src="{{ asset('img/helmets/ATLANTA FALCONS.png') }}" class="img-fluid d-block mx-auto" alt="Image">
                  </div>
                  <div class="col-md-8 pb-4 team-game-tendencies">
                    <div class="box-red-cardinals-top">
                      <h6 class="text-center cardinal-heading-text" style="
    color: black;
">
                      FALCONS Q1 TENDENCIES
                      </h6>
                    </div>
                    <div class="row py-2 team-game-scoring">
                      <div class="col-md-9 pe-0 team-game-loss">
                        <ul class="list-unstyled">
                          <li><h6 class="cardinal-score">5-1 last 6 games</h6></li>
                          <li>
                            <h6 class="cardinal-score">
                            0-5 favs bef non-div home
                            </h6>
                          </li>
                          <li>
                            <h6 class="cardinal-score">
                            10-1 Ou vs non-div
                            </h6>
                          </li>
                          <li>
                            <h6 class="cardinal-score">
                            8-2 Ou favs w/ revenge
                            </h6>
                          </li>
                        </ul>
                      </div>
                      <div class="col-md-3 px-0 team-game-score">
                        <ul class="list-unstyled">
                          <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                          <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                          <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                          <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                        </ul>
                      </div>
                    </div>
                  </div>
                  <div class="box-red-cardinals-bottom">
                    <h6 class="text-center cardinal-heading-text" style="
    color: black;
">
                    FALCONS ATS RESULTS VS ALL FOES SINCE 2019
                    </h6>
                  </div>
                  <div class="row pt-2 pb-4 px-3 team-game-results">
                    <div class="col-md-4 team-game-3">
                      <div class="row">
                        <div class="col-md-6 pe-0 team-game-home">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">Home</h6></li>
                            <li><h6 class="cardinal-score">H Fav</h6></li>
                            <li><h6 class="cardinal-score">H Dog</h6></li>
                            <li><h6 class="cardinal-score">H Conf</h6></li>
                          </ul>
                        </div>
                        <div class="col-md-6 pe-0 team-game-tallies" style="border-right: 1px solid #000000">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">11-20</h6></li>
                            <li><h6 class="cardinal-score">5-11</h6></li>
                            <li><h6 class="cardinal-score">6-9</h6></li>
                            <li><h6 class="cardinal-score">7-16</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4 team-game-3">
                      <div class="row">
                        <div class="col-md-6 pe-0 team-game-home">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">Away</h6></li>
                            <li><h6 class="cardinal-score">A Fav</h6></li>
                            <li><h6 class="cardinal-score">A Dog</h6></li>
                            <li><h6 class="cardinal-score">A Conf</h6></li>
                          </ul>
                        </div>
                        <div class="col-md-6 pe-0 team-game-tallies">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">17-15</h6></li>
                            <li><h6 class="cardinal-score">2-2</h6></li>
                            <li><h6 class="cardinal-score">15-13</h6></li>
                            <li><h6 class="cardinal-score">14-10</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4 team-game-3" style="border-left: 1px solid #000000">
                      <div class="row">
                        <div class="col-md-9 ps-1 pe-0 team-game-home-away">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">H off Away</h6></li>
                            <li><h6 class="cardinal-score">2nd BB Home</h6></li>
                            <li><h6 class="cardinal-score">Aw off Home</h6></li>
                            <li><h6 class="cardinal-score">2nd BB Away</h6></li>
                          </ul>
                        </div>
                        <div class="col-md-3 p-0 team-game-away-tallies">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">8-15</h6></li>
                            <li><h6 class="cardinal-score">2-3</h6></li>
                            <li><h6 class="cardinal-score">13-9</h6></li>
                            <li><h6 class="cardinal-score">3-5</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="box-red-bottom" style="
    background-color: black;
">
                    <h6 class="heading-text-white text-center">
                    FALCONS DIVISION DATA SINCE 2019
                    </h6>
                    <div class="row">
                      <div class="col-md-4 p-0 team-game-hfavs">
                        <ul class="list-unstyled" style="border-right: 1px solid #ffffff">
                          <li>
                            <h6 class="ps-2">
                              H Favs<span class="ms-3">2-4</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              H Dogs<span class="ms-3">2-4</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              H vRvg<span class="ms-3">2-2</span>
                            </h6>
                          </li>
                        </ul>
                      </div>
                      <div class="col-md-4 p-0 team-game-hfavs">
                        <ul class="list-unstyled">
                          <li>
                            <h6 class="ps-2">
                              A Favs <span class="ms-3">0-1</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              A Dogs<span class="ms-3">8-3</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              A wRvg<span class="ms-3">7-3</span>
                            </h6>
                          </li>
                        </ul>
                      </div>
                      <div class="col-md-4 p-0 team-game-hfavs">
                        <ul class="list-unstyled" style="border-left: 1px solid #ffffff">
                          <li>
                            <h6 class="ps-2">
                              Before Div<span class="ms-1">9-12</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              2nd BB Div<span class="ms-2">4-2</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              After Div<span class="ms-2">13-7</span>
                            </h6>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="row">
              <div class="col-md-6 cardinals-table col-sm-12 pt-4 px-1">
                <div class="box-grey-top">
                  <div class="row">
                    <div class="col-md-3 ps-1 pe-0 team-scoring">
                      <ul class="list-unstyled">
                        <li><h6 style="
    color: #0081BE;
">RUSH: 130</h6></li>
                        <li><h6 style="
    color: #0081BE;
">OYPR: 4.6</h6></li>
                        <li><h6 style="
    color: #0081BE;
">PASS: 176</h6></li>
                      </ul>
                    </div>
                    <div class="col-md-6 px-0 py-1 team-versus">
                      <h6><strong style="
    color: #0081BE;
">CAROLINA PANTHERS • NFC SOUTH</strong></h6>
                      <h6>
                        <small style="
    color: #0081BE;
">2022 • 7-10 | 2nd • 2023 Win Total: 7.5</small>
                      </h6>
                    </div>
                    <div class="col-md-3 pe-1 ps-0 team-scoring">
                      <ul class="list-unstyled">
                        <li><h6 style="
    color: #0081BE;
">RUSH: 123</h6></li>
                        <li><h6 style="
    color: #0081BE;
">DYPR: 4.3</h6></li>
                        <li><h6 style="
    color: #0081BE;
">PASS: 228</h6></li>
                      </ul>
                    </div>
                  </div>
                </div>
                <div class="py-1">
                  <table class="table first-table-border">
                    <thead class="custom-head-txt">
                      <tr style="
                          border-top: 1px solid #000000;
                          border-bottom: 1px solid #000000;
                        ">
                        <th class="head-red-text ps-2" style="background-color: #D3DAE4;color: black;border-right: 1px solid #000000" scope="col">
                          SITE/FOE
                        </th>
                        <th class="head-red-text text-center" style="background-color: #D3DAE4;color: black;border-right: 1px solid #000000" scope="col">
                          DATE
                        </th>
                        <th class="head-red-text text-center" style="background-color: #D3DAE4;color: black;border-right: 1px solid #000000" scope="col">
                          SU
                        </th>
                        <th class="head-red-text text-center" scope="col" colspan="2" style="
    background-color: #D3DAE4;
    color: black;
">
                          PF-PA
                        </th>
                        <th class="head-red-text text-center" scope="col" style="
    background-color: #D3DAE4;
    color: black;
">
                          LINE
                        </th>
                        <th class="head-red-text text-center" scope="col" style="
    background-color: #D3DAE4;
    color: black;
">
                          ROLE
                        </th>
                        <th class="head-red-text text-center" style="background-color: #D3DAE4;color: black;border-left: 1px solid #000000" scope="col">
                          OU RESULTS
                        </th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #0081BE;
    color: white;
">
                        atAtlanta •
                        </th>
                        <td class="text-black-sm score">9/10</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #0081BE;
    color: white;
">
                          SITE/ FOE
                        </th>
                        <td class="text-black-sm">DATE</td>
                        <td class="text-black-sm-noborder" colspan="4">
                          ATS SERIES
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          GAME NO. MRT
                        </td>
                        
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #0081BE;
    color: white;
">
                        atAtlanta •
                        </th>
                        <td class="text-black-sm score">9/10</td>
                        <td class="text-black-sm-borderl ps-1">3-1 L4</td>
                        <td colspan="3"></td>
                        <td class="text-black-sm-borderl" colspan="2"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #0081BE;
    color: white;
">
                        NEW ORLEANS• M
                        </th>
                        <td class="text-black-sm score">9/18</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">
                          3-1 L4
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">1-5 ATS Game 2</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #0081BE;
    color: white;
">
                        atSeattle
                        </th>
                        <td class="text-black-sm score">9/24</td>
                        <td colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">5-0 ATS Game 3</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #0081BE;
    color: white;
">
                        MINNESOTA
                        </th>
                        <td class="text-black-sm score">10/1</td>
                        <td></td>
                        <td colspan="3"></td>
                        <td class="text-black-sm-borderl" colspan="2"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #0081BE;
    color: white;
">
                        atDetroit
                        </th>
                        <td class="text-black-sm score">10/8</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">4-1 L5</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #0081BE;
    color: white;
">
                        atMiami
                        </th>
                        <td class="text-black-sm score">10/15</td>
                        <td class="text-black-sm ps-1" colspan="4">
                         
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #0081BE;
    color: white;
">
                        OPEN DATE
                        </th>
                        <td class="text-black-sm score">10/22</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #0081BE;
    color: white;
">
                        HOUSTON 
                        </th>
                        <td class="text-black-sm score">10/29</td>
                        <td class="text-black-sm-borderl ps-1" style="border-right: 1px solid #000000" colspan="4">3-0 L3</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                         
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #0081BE;
    color: white;
">
                        INDIANAPOLIS
                        </th>
                        <td class="text-black-sm score">11/5</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">
                          
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        9-1 ATS Game 8
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #0081BE;
    color: white;
">
                        atChicago T
                        </th>
                        <td class="text-black-sm score">11/9</td>
                        <td colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        1-4 ATS Game 9
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #0081BE;
    color: white;
">
                        DALLAS
                        </th>
                        <td class="text-black-sm score">11/19</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #0081BE;
    color: white;
">
                        atTennessee
                        </th>
                        <td class="text-black-sm score">11/26</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #0081BE;
    color: white;
">
                        atTampa Bay •
                        </th>
                        <td class="text-black-sm score">12/3</td>
                        <td class="text-black-sm ps-1" colspan="4">1-5 L6</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        4-0 Ou Game 12
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #0081BE;
    color: white;
">
                        atNew Orleans •
                        </th>
                        <td class="text-black-sm score">12/10</td>
                        <td class="text-black-sm ps-1" colspan="4">^3-1 L4</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        1-4 ATS Game 13
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #0081BE;
    color: white;
">
                        ATLANTA • S
                        </th>
                        <td class="text-black-sm score">12/16</td>
                        <td class="text-black-sm ps-1" colspan="4">^3-1 L4</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #0081BE;
    color: white;
">
                        GREEN BAY
                        </th>
                        <td class="text-black-sm score">12/24</td>
                        <td class="text-black-sm ps-1" colspan="4">3-1 L4</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        1-9 oU Game 15
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #0081BE;
    color: white;
">
                        atJacksonville
                        </th>
                        <td class="text-black-sm score">12/31</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          0-4 ATS Game 16
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #0081BE;
    color: white;
">
                        TAMPA BAY •
                        </th>
                        <td class="text-black-sm score">1/7</td>
                        <td class="text-black-sm ps-1" colspan="4">^1-5 L6</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="col-md-6 cardinals-col col-sm-12 pt-4 px-0">
                <div class="box-red-top" style="
    background-color: #0081BE;
    color: white;
">
                  <h6>PANTHERS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                  <h6>HOME: 4-5 • AWAY: 4-3 • FAVS: 2-4 • DOGS: 6-4</h6>
                </div>

                <div class="row pt-4">
                  <div class="col-md-4 helmet-img-helmet">
                    <img src="{{ asset('img/helmets/CAROLINA PANTHERS.png') }}" class="img-fluid d-block mx-auto" alt="Image">
                  </div>
                  <div class="col-md-8 pb-4 team-game-tendencies">
                    <div class="box-red-cardinals-top" style="
    border: 1px solid #0081BE;
">
                      <h6 class="text-center cardinal-heading-text" style="
    color: black;
">
                      PANTHERS Q1 TENDENCIES
                      </h6>
                    </div>
                    <div class="row py-2 team-game-scoring">
                      <div class="col-md-9 pe-0 team-game-loss">
                        <ul class="list-unstyled">
                          <li>
                            <h6 class="cardinal-score">
                            9-2 A vs foe w/ revenge
                            </h6>
                          </li>
                          <li>
                            <h6 class="cardinal-score">
                            7-1 off division
                            </h6>
                          </li>
                          <li>
                            <h6 class="cardinal-score">
                            1-7 home off DD win
                            </h6>
                          </li>
                          <li><h6 class="cardinal-score">6-20 favs w/ revenge</h6></li>
                        </ul>
                      </div>
                      <div class="col-md-3 px-0 team-game-score">
                        <ul class="list-unstyled">
                          <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                          <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                          <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                          <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                        </ul>
                      </div>
                    </div>
                  </div>
                  <div class="box-red-cardinals-bottom" style="
    border: 1px solid #0081BE;
">
                    <h6 class="text-center cardinal-heading-text" style="
    color: black;
">
                    PANTHERS ATS RESULTS VS ALL FOES SINCE 2019
                    </h6>
                  </div>
                  <div class="row pt-2 pb-4 px-3 team-game-results">
                    <div class="col-md-4 team-game-3">
                      <div class="row">
                        <div class="col-md-6 pe-0 team-game-home">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">Home</h6></li>
                            <li><h6 class="cardinal-score">H Fav</h6></li>
                            <li><h6 class="cardinal-score">H Dog</h6></li>
                            <li><h6 class="cardinal-score">H Conf</h6></li>
                          </ul>
                        </div>
                        <div class="col-md-6 pe-0 team-game-tallies" style="border-right: 1px solid #000000">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">11-21</h6></li>
                            <li><h6 class="cardinal-score">4-12</h6></li>
                            <li><h6 class="cardinal-score">6-9</h6></li>
                            <li><h6 class="cardinal-score">7-16</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4 team-game-3">
                      <div class="row">
                        <div class="col-md-6 pe-0 team-game-home">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">Away</h6></li>
                            <li><h6 class="cardinal-score">A Fav</h6></li>
                            <li><h6 class="cardinal-score">A Dog</h6></li>
                            <li><h6 class="cardinal-score">A Conf</h6></li>
                          </ul>
                        </div>
                        <div class="col-md-6 pe-0 team-game-tallies">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">17-15</h6></li>
                            <li><h6 class="cardinal-score">2-3</h6></li>
                            <li><h6 class="cardinal-score">15-12</h6></li>
                            <li><h6 class="cardinal-score">12-11</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4 team-game-3" style="border-left: 1px solid #000000">
                      <div class="row">
                        <div class="col-md-9 ps-1 pe-0 team-game-home-away">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">H off Away</h6></li>
                            <li><h6 class="cardinal-score">2nd BB Home</h6></li>
                            <li><h6 class="cardinal-score">Aw off Home</h6></li>
                            <li><h6 class="cardinal-score">2nd BB Away</h6></li>
                          </ul>
                        </div>
                        <div class="col-md-3 p-0 team-game-away-tallies">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">7-14</h6></li>
                            <li><h6 class="cardinal-score">3-4</h6></li>
                            <li><h6 class="cardinal-score">12-11</h6></li>
                            <li><h6 class="cardinal-score">5-3</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="box-red-bottom" style="
    background-color: #0081BE;
    color: white;
">
                    <h6 class="heading-text-white text-center">
                    PANTHERS DIVISION DATA SINCE 2019
                    </h6>
                    <div class="row">
                      <div class="col-md-4 p-0 team-game-hfavs">
                        <ul class="list-unstyled" style="border-right: 1px solid #ffffff">
                          <li>
                            <h6 class="ps-2">
                              H Favs<span class="ms-3">0-4</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              H Dogs<span class="ms-3">4-4</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              H vRvg<span class="ms-3">4-6</span>
                            </h6>
                          </li>
                        </ul>
                      </div>
                      <div class="col-md-4 p-0 team-game-hfavs">
                        <ul class="list-unstyled">
                          <li>
                            <h6 class="ps-2">
                              A Favs <span class="ms-3">0-0</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              A Dogs<span class="ms-3">6-5</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              A wRvg<span class="ms-3">4-2</span>
                            </h6>
                          </li>
                        </ul>
                      </div>
                      <div class="col-md-4 p-0 team-game-hfavs">
                        <ul class="list-unstyled" style="border-left: 1px solid #ffffff">
                          <li>
                            <h6 class="ps-2">
                              Before Div<span class="ms-1">8-16</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              2nd BB Div<span class="ms-2">3-3</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              After Div<span class="ms-2">9-10</span>
                            </h6>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-----------------------------Fifth Table Row End------------------------------->

    <!-----------------------------Sixth Table Row Start------------------------------->
    <div class="sixth_table px-0">
      <div class="container">
        <div class="row">
          <div class="col-md-6">
            <div class="row">
              <div class="col-md-6 cardinals-table pt-4 px-1">
                <div class="box-grey-top">
                  <div class="row">
                    <div class="col-md-3 ps-1 pe-0 team-scoring">
                      <ul class="list-unstyled">
                        <li><h6 style="
    color: #827136;
">RUSH: 117</h6></li>
                        <li><h6 style="
    color: #827136;
">OYPR: 4.3</h6></li>
                        <li><h6 style="
    color: #827136;
">PASS: 217</h6></li>
                      </ul>
                    </div>
                    <div class="col-md-6 px-0 py-1 team-versus">
                      <h6><strong style="
    color: #827136;
">NEW ORLEANS SAINTS • NFC SOUTH</strong></h6>
                      <h6>
                        <small style="
    color: #827136;
">2022 • 7-10 | 2nd • 2023 Win Total: 9.5</small>
                      </h6>
                    </div>
                    <div class="col-md-3 pe-1 ps-0 team-scoring">
                      <ul class="list-unstyled">
                        <li><h6 style="
    color: #827136;
">RUSH: 131</h6></li>
                        <li><h6 style="
    color: #827136;
">DYPR: 4.5</h6></li>
                        <li><h6 style="
    color: #827136;
">PASS: 184</h6></li>
                      </ul>
                    </div>
                  </div>
                </div>
                <div class="py-1">
                  <table class="table first-table-border">
                    <thead class="custom-head-txt">
                      <tr style="
                          border-top: 1px solid #000000;
                          border-bottom: 1px solid #000000;
                        ">
                        <th class="head-red-text ps-2" style="background-color: black;border-right: 1px solid #000000" scope="col">
                          SITE/FOE
                        </th>
                        <th class="head-red-text text-center" style="background-color: black;border-right: 1px solid #000000" scope="col">
                          DATE
                        </th>
                        <th class="head-red-text text-center" style="background-color: black;border-right: 1px solid #000000" scope="col">
                          SU
                        </th>
                        <th class="head-red-text text-center" scope="col" colspan="2" style="
    background-color: black;
">
                          PF-PA
                        </th>
                        <th class="head-red-text text-center" scope="col" style="
    background-color: black;
">
                          LINE
                        </th>
                        <th class="head-red-text text-center" scope="col" style="
    background-color: black;
">
                          ROLE
                        </th>
                        <th class="head-red-text text-center" style="background-color: black;border-left: 1px solid #000000" scope="col">
                          OU RESULTS
                        </th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="background-color: #827136;color: white;">
                        TENNESSEE
                        </th>
                        <td class="text-black-sm score">9/10</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #827136;
    color: white;
">
                          SITE/ FOE
                        </th>
                        <td class="text-black-sm">DATE</td>
                        <td class="text-black-sm-noborder" colspan="4">
                          ATS SERIES
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          GAME NO. MRT
                        </td>
                        
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #827136;
    color: white;
">
                        TENNESSEE
                        </th>
                        <td class="text-black-sm score">9/10</td>
                        <td class="text-black-sm-borderl ps-1"></td>
                        <td colspan="3"></td>
                        <td class="text-black-sm-borderl" colspan="2">8-1 Ou Game 1</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #827136;
    color: white;
">
                        atCarolina • M
                        </th>
                        <td class="text-black-sm score">9/18</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">
                        1-3 L4
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">0-6 ATS Game 2</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #827136;
    color: white;
">
                        atGreen Bay
                        </th>
                        <td class="text-black-sm score">9/24</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">3-1 L4</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #827136;
    color: white;
">
                        TAMPA BAY •
                        </th>
                        <td class="text-black-sm score">10/1</td>
                        <td class="text-black-sm-borderl" colspan="3">3-1 L4</td>
                        <td>  </td>
                        <td class="text-black-sm-borderl" colspan="2">7-1 ATS Game 4</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #827136;
    color: white;
">
                        atNew England
                        </th>
                        <td class="text-black-sm score">10/8</td>
                        <td colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">6-1 ATS Game 5</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #827136;
    color: white;
">
                        atHouston
                        </th>
                        <td class="text-black-sm score">10/15</td>
                        <td class="text-black-sm ps-1" colspan="4">
                         
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #827136;
    color: white;
">
                        JACKSONVILLE T
                        </th>
                        <td class="text-black-sm score">10/19</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">8-2 ATS Game 7</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #827136;
    color: white;
">
                        atIndianapolis
                        </th>
                        <td class="text-black-sm score">10/29</td>
                        <td style="border-right: 1px solid #000000" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        7-1 ATS Game 8
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #827136;
    color: white;
">
                        CHICAGO
                        </th>
                        <td class="text-black-sm score">11/5</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">
                        5-1 L6
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                    
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #827136;
    color: white;
">
                        atMinnesota
                        </th>
                        <td class="text-black-sm score">11/12</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">3-1 L4</td>
                        <td colspan="3">
                        
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #827136;
    color: white;
">
                        OPEN DATE
                        </th>
                        <td class="text-black-sm score">11/19</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #827136;
    color: white;
">
                        atAtlanta •
                        </th>
                        <td class="text-black-sm score">11/26</td>
                        <td class="text-black-sm ps-1" colspan="4">1-3 L4</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        4-1 SU Game 11
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #827136;
    color: white;
">
                        DETROIT
                        </th>
                        <td class="text-black-sm score">12/3</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        0-5 oU Game 12
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #827136;
    color: white;
">
                        CAROLINA •
                        </th>
                        <td class="text-black-sm score">12/10</td>
                        <td class="text-black-sm ps-1" colspan="4">^1-3 L4</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #827136;
    color: white;
">
                        NY GIANTS
                        </th>
                        <td class="text-black-sm score">12/17</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        1-4 oU Game 14
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #827136;
    color: white;
">
                        atLA Rams T
                        </th>
                        <td class="text-black-sm score">12/21</td>
                        <td class="text-black-sm ps-1" colspan="4">0-3 L3A</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #827136;
    color: white;
">
                        atTampa Bay •
                        </th>
                        <td class="text-black-sm score">12/31</td>
                        <td class="text-black-sm ps-1" colspan="4">^3-1 L4</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        4-0 ATS Game 16
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #827136;
    color: white;
">
                        ATLANTA •
                        </th>
                        <td class="text-black-sm score">1/7</td>
                        <td class="text-black-sm ps-1" colspan="4">^1-3 L4</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="col-md-6 cardinals-col pt-4 px-0">
                <div class="box-red-top" style="
    background-color: #827136;
    color: white;
">
                  <h6>SAINTS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                  <h6>HOME: 2-4 • AWAY: 3-5 • FAVS: 2-7 • DOGS: 5-2</h6>
                </div>

                <div class="row pt-4">
                  <div class="col-md-4 helmet-img-helmet">
                    <img src="{{ asset('img/helmets/NEW ORLEANS SAINTS.png') }}" class="img-fluid d-block mx-auto" alt="Image">
                  </div>
                  <div class="col-md-8 pb-4 team-game-tendencies">
                    <div class="box-red-cardinals-top" style="
    border: 1px solid black;
">
                      <h6 class="text-center cardinal-heading-text" style="
    color: #827136;
">
                      SAINTS Q1 TENDENCIES
                      </h6>
                    </div>
                    <div class="row py-2 team-game-scoring">
                      <div class="col-md-9 pe-0 team-game-loss">
                        <ul class="list-unstyled">
                          <li>
                            <h6 class="cardinal-score">
                            31-9 Won &lt; 8-LY vs 500+
                            </h6>
                          </li>
                          <li>
                            <h6 class="cardinal-score">
                            1-7 home favs
                            </h6>
                          </li>
                          <li>
                            <h6 class="cardinal-score">
                            7-2 Ou home game 1
                            </h6>
                          </li>
                          <li><h6 class="cardinal-score">15-5 Ou home vs AFC</h6></li>
                        </ul>
                      </div>
                      <div class="col-md-3 px-0 team-game-score">
                        <ul class="list-unstyled">
                          <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                          <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                          <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                          <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                        </ul>
                      </div>
                    </div>
                  </div>
                  <div class="box-red-cardinals-bottom" style="
    border: 1px solid black;
">
                    <h6 class="text-center cardinal-heading-text" style="color: #827136;">
                    SAINTS ATS RESULTS VS ALL FOES SINCE 2019
                    </h6>
                  </div>
                  <div class="row pt-2 pb-4 px-3 team-game-results">
                    <div class="col-md-4 team-game-3">
                      <div class="row">
                        <div class="col-md-6 pe-0 team-game-home">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">Home</h6></li>
                            <li><h6 class="cardinal-score">H Fav</h6></li>
                            <li><h6 class="cardinal-score">H Dog</h6></li>
                            <li><h6 class="cardinal-score">H Conf</h6></li>
                          </ul>
                        </div>
                        <div class="col-md-6 pe-0 team-game-tallies" style="border-right: 1px solid #000000">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">14-19</h6></li>
                            <li><h6 class="cardinal-score">11-13</h6></li>
                            <li><h6 class="cardinal-score">3-6</h6></li>
                            <li><h6 class="cardinal-score">12-13</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4 team-game-3">
                      <div class="row">
                        <div class="col-md-6 pe-0 team-game-home">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">Away</h6></li>
                            <li><h6 class="cardinal-score">A Fav</h6></li>
                            <li><h6 class="cardinal-score">A Dog</h6></li>
                            <li><h6 class="cardinal-score">A Conf</h6></li>
                          </ul>
                        </div>
                        <div class="col-md-6 pe-0 team-game-tallies">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">21-12</h6></li>
                            <li><h6 class="cardinal-score">11-7</h6></li>
                            <li><h6 class="cardinal-score">10-5</h6></li>
                            <li><h6 class="cardinal-score">14-10</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4 team-game-3" style="border-left: 1px solid #000000">
                      <div class="row">
                        <div class="col-md-9 ps-1 pe-0 team-game-home-away">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">H off Away</h6></li>
                            <li><h6 class="cardinal-score">2nd BB Home</h6></li>
                            <li><h6 class="cardinal-score">Aw off Home</h6></li>
                            <li><h6 class="cardinal-score">2nd BB Away</h6></li>
                          </ul>
                        </div>
                        <div class="col-md-3 p-0 team-game-away-tallies">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">7-11</h6></li>
                            <li><h6 class="cardinal-score">5-7</h6></li>
                            <li><h6 class="cardinal-score">12-7</h6></li>
                            <li><h6 class="cardinal-score">9-3</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="box-red-bottom" style="
    background-color: #827136;
    color: white;
">
                    <h6 class="heading-text-white text-center">
                    SAINTS DIVISION DATA SINCE 2019
                    </h6>
                    <div class="row">
                      <div class="col-md-4 p-0 team-game-hfavs">
                        <ul class="list-unstyled" style="border-right: 1px solid #ffffff">
                          <li>
                            <h6 class="ps-2">
                              H Favs<span class="ms-3">4-7</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              H Dogs<span class="ms-3">1-1</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              H vRvg<span class="ms-3">2-2</span>
                            </h6>
                          </li>
                        </ul>
                      </div>
                      <div class="col-md-4 p-0 team-game-hfavs">
                        <ul class="list-unstyled">
                          <li>
                            <h6 class="ps-2">
                              A Favs <span class="ms-3">6-3</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              A Dogs<span class="ms-3">3-0</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              A wRvg<span class="ms-3">3-0</span>
                            </h6>
                          </li>
                        </ul>
                      </div>
                      <div class="col-md-4 p-0 team-game-hfavs">
                        <ul class="list-unstyled" style="border-left: 1px solid #ffffff">
                          <li>
                            <h6 class="ps-2">
                              Before Div<span class="ms-1">14-9</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              2nd BB Div<span class="ms-2">3-5</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              After Div<span class="ms-2">11-11</span>
                            </h6>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="row">
              <div class="col-md-6 cardinals-table col-sm-12 pt-4 px-1">
                <div class="box-grey-top">
                  <div class="row">
                    <div class="col-md-3 ps-1 pe-0 team-scoring">
                      <ul class="list-unstyled">
                        <li><h6>RUSH: 76</h6></li>
                        <li><h6>OYPR: 3.4</h6></li>
                        <li><h6>PASS: 273</h6></li>
                      </ul>
                    </div>
                    <div class="col-md-6 px-0 py-1 team-versus">
                      <h6><strong>TAMPA BAY BUCANEERS • NFC SOUTH</strong></h6>
                      <h6>
                        <small>2022 • 8-9 | 1st • 2023 Win Total: 6.5</small>
                      </h6>
                    </div>
                    <div class="col-md-3 pe-1 ps-0 team-scoring">
                      <ul class="list-unstyled">
                        <li><h6>RUSH: 121</h6></li>
                        <li><h6>DYPR: 4.4</h6></li>
                        <li><h6>PASS: 209</h6></li>
                      </ul>
                    </div>
                  </div>
                </div>
                <div class="py-1">
                  <table class="table first-table-border">
                    <thead class="custom-head-txt">
                      <tr style="
                          border-top: 1px solid #000000;
                          border-bottom: 1px solid #000000;
                        ">
                        <th class="head-red-text ps-2" style="border-right: 1px solid #000000" scope="col">
                          SITE/FOE
                        </th>
                        <th class="head-red-text text-center" style="border-right: 1px solid #000000" scope="col">
                          DATE
                        </th>
                        <th class="head-red-text text-center" style="border-right: 1px solid #000000" scope="col">
                          SU
                        </th>
                        <th class="head-red-text text-center" scope="col" colspan="2">
                          PF-PA
                        </th>
                        <th class="head-red-text text-center" scope="col">
                          LINE
                        </th>
                        <th class="head-red-text text-center" scope="col">
                          ROLE
                        </th>
                        <th class="head-red-text text-center" style="border-left: 1px solid #000000" scope="col">
                          OU RESULTS
                        </th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #685C48;
    color: white;
">
                        atMinnesota
                        </th>
                        <td class="text-black-sm score">9/10</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #685C48;
    color: white;
">
                          SITE/ FOE
                        </th>
                        <td class="text-black-sm">DATE</td>
                        <td class="text-black-sm-noborder" colspan="4">
                          ATS SERIES
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          GAME NO. MRT
                        </td>
                        
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #685C48;
    color: white;
">
                        atMinnesota
                        </th>
                        <td class="text-black-sm score">9/10</td>
                        <td class="text-black-sm-borderl ps-1"></td>
                        <td colspan="3"></td>
                        <td class="text-black-sm-borderl" colspan="2"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #685C48;
    color: white;
">
                        CHICAGO
                        </th>
                        <td class="text-black-sm score">9/17</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">
                        3-1 L4H
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">5-0 ATS Game 2</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #685C48;
    color: white;
">
                        PHILADELPHIA M
                        </th>
                        <td class="text-black-sm score">9/25</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">3-1 L4</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">1-9 ATS Game 3</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #685C48;
    color: white;
">
                        atNew Orleans •
                        </th>
                        <td class="text-black-sm score">10/1</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">1-3 L4</td>
                      
                        <td class="text-black-sm-borderl" colspan="2">4-1 Ou Game 4</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #685C48;
    color: white;
">
                        OPEN DATE
                        </th>
                        <td class="text-black-sm score">10/8</td>
                        <td colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #685C48;
    color: white;
">
                        DETROIT
                        </th>
                        <td class="text-black-sm score">10/15</td>
                        <td class="text-black-sm ps-1" colspan="4">
                          
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">1-5 ATS Game 5</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #685C48;
    color: white;
">
                        ATLANTA •
                        </th>
                        <td class="text-black-sm score">10/22</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">1-4 ATS Game 6</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #685C48;
    color: white;
">
                        atBuffalo T
                        </th>
                        <td class="text-black-sm score">10/26</td>
                        <td style="border-right: 1px solid #000000" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #685C48;
    color: white;
">
                        atHouston
                        </th>
                        <td class="text-black-sm score">11/5</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">
                          
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        0-8 ATS Game 8
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #685C48;
    color: white;
">
                        TENNESSEE
                        </th>
                        <td class="text-black-sm score">11/12</td>
                        <td colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        0-4 ATS Game 9
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #685C48;
    color: white;
">
                        atSan Francisco
                        </th>
                        <td class="text-black-sm score">11/19</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">0-5 oU Game 10</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #685C48;
    color: white;
">
                        atIndianapolis
                        </th>
                        <td class="text-black-sm score">11/26</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #685C48;
    color: white;
">
                        CAROLINA •
                        </th>
                        <td class="text-black-sm score">12/3</td>
                        <td class="text-black-sm ps-1" colspan="4">5-1 L6</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        1-9 oU Game 11
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #685C48;
    color: white;
">
                        atAtlanta •
                        </th>
                        <td class="text-black-sm score">12/10</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                    
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #685C48;
    color: white;
">
                        atGreen Bay
                        </th>
                        <td class="text-black-sm score">12/17</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #685C48;
    color: white;
">
                        JACKSONVILLE
                        </th>
                        <td class="text-black-sm score">12/24</td>
                        <td class="text-black-sm ps-1" colspan="4">3-0 L3</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        0-6 oU Game 15
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #685C48;
    color: white;
">
                        NEW ORLEANS •
                        </th>
                        <td class="text-black-sm score">12/31</td>
                        <td class="text-black-sm ps-1" colspan="4">^1-3 L4</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        6-0 Ou Game 16
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #685C48;
    color: white;
">
                        atCarolina •
                        </th>
                        <td class="text-black-sm score">1/7</td>
                        <td class="text-black-sm ps-1" colspan="4">^5-1 L6</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">2-0 Ou Game 17 
</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="col-md-6 cardinals-col col-sm-12 pt-4 px-0">
                <div class="box-red-top" style="
    background-color: #685C48;
    color: white;
">
                  <h6>TB BUCS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                  <h6>HOME: 2-6 • AWAY: 5-3 • FAVS: 5-8 • DOGS: 2-1</h6>
                </div>

                <div class="row pt-4">
                  <div class="col-md-4 helmet-img-helmet">
                    <img src="{{ asset('img/helmets/TAMPA BAY BUCANEERS.png') }}" class="img-fluid d-block mx-auto" alt="Image">
                  </div>
                  <div class="col-md-8 pb-4 team-game-tendencies">
                    <div class="box-red-cardinals-top">
                      <h6 class="text-center cardinal-heading-text">
                      TB BUCS Q1 TENDENCIES
                      </h6>
                    </div>
                    <div class="row py-2 team-game-scoring">
                      <div class="col-md-9 pe-0 team-game-loss">
                        <ul class="list-unstyled">
                          <li>
                            <h6 class="cardinal-score">
                            11-3 RD’S 6 &gt;
                            </h6>
                          </li>
                          <li>
                            <h6 class="cardinal-score">
                            1-13 HF’s vs non-div
                            </h6>
                          </li>
                          <li>
                            <h6 class="cardinal-score">
                            1-6 away bef Chicago
                            </h6>
                          </li>
                          <li><h6 class="cardinal-score">5-16 vs non-div ( 6-1 div )</h6></li>
                        </ul>
                      </div>
                      <div class="col-md-3 px-0 team-game-score">
                        <ul class="list-unstyled">
                          <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                          <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                          <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                          <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                        </ul>
                      </div>
                    </div>
                  </div>
                  <div class="box-red-cardinals-bottom">
                    <h6 class="text-center cardinal-heading-text">
                    TB BUCS ATS RESULTS VS ALL FOES SINCE 2019
                    </h6>
                  </div>
                  <div class="row pt-2 pb-4 px-3 team-game-results">
                    <div class="col-md-4 team-game-3">
                      <div class="row">
                        <div class="col-md-6 pe-0 team-game-home">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">Home</h6></li>
                            <li><h6 class="cardinal-score">H Fav</h6></li>
                            <li><h6 class="cardinal-score">H Dog</h6></li>
                            <li><h6 class="cardinal-score">H Conf</h6></li>
                          </ul>
                        </div>
                        <div class="col-md-6 pe-0 team-game-tallies" style="border-right: 1px solid #000000">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">14-17</h6></li>
                            <li><h6 class="cardinal-score">11-15</h6></li>
                            <li><h6 class="cardinal-score">3-2</h6></li>
                            <li><h6 class="cardinal-score">10-14</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4 team-game-3">
                      <div class="row">
                        <div class="col-md-6 pe-0 team-game-home">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">Away</h6></li>
                            <li><h6 class="cardinal-score">A Fav</h6></li>
                            <li><h6 class="cardinal-score">A Dog</h6></li>
                            <li><h6 class="cardinal-score">A Conf</h6></li>
                          </ul>
                        </div>
                        <div class="col-md-6 pe-0 team-game-tallies">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">16-20</h6></li>
                            <li><h6 class="cardinal-score">11-14</h6></li>
                            <li><h6 class="cardinal-score">5-6</h6></li>
                            <li><h6 class="cardinal-score">12-15</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4 team-game-3" style="border-left: 1px solid #000000">
                      <div class="row">
                        <div class="col-md-9 ps-1 pe-0 team-game-home-away">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">H off Away</h6></li>
                            <li><h6 class="cardinal-score">2nd BB Home</h6></li>
                            <li><h6 class="cardinal-score">Aw off Home</h6></li>
                            <li><h6 class="cardinal-score">2nd BB Away</h6></li>
                          </ul>
                        </div>
                        <div class="col-md-3 p-0 team-game-away-tallies">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">10-9</h6></li>
                            <li><h6 class="cardinal-score">4-6</h6></li>
                            <li><h6 class="cardinal-score">9-9</h6></li>
                            <li><h6 class="cardinal-score">6-7</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="box-red-bottom" style="
    background-color: #685C48;
    color: white;
">
                    <h6 class="heading-text-white text-center">
                    TB BUCS DIVISION DATA SINCE 2019
                    </h6>
                    <div class="row">
                      <div class="col-md-4 p-0 team-game-hfavs">
                        <ul class="list-unstyled" style="border-right: 1px solid #ffffff">
                          <li>
                            <h6 class="ps-2">
                              H Favs <span class="ms-3">5-5</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              H Dogs<span class="ms-3">0-1</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              H vRvg<span class="ms-3">2-3</span>
                            </h6>
                          </li>
                        </ul>
                      </div>
                      <div class="col-md-4 p-0 team-game-hfavs">
                        <ul class="list-unstyled">
                          <li>
                            <h6 class="ps-2">
                              A Favs <span class="ms-3">4-3</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              A Dogs<span class="ms-3">3-3</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              A wRvg<span class="ms-3">3-3</span>
                            </h6>
                          </li>
                        </ul>
                      </div>
                      <div class="col-md-4 p-0 team-game-hfavs">
                        <ul class="list-unstyled" style="border-left: 1px solid #ffffff">
                          <li>
                            <h6 class="ps-2">
                              Before Div<span class="ms-1">8-15</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              2nd BB Div<span class="ms-2">4-2</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              After Div<span class="ms-2">10-14</span>
                            </h6>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-----------------------------Sixth Table Row End------------------------------->

    <!-----------------------------Seventh Table Row Start------------------------------->
    <div class="seventh_table px-0">
      <div class="container">
        <div class="row">
          <div class="col-md-6">
            <div class="row">
              <div class="col-md-6 cardinals-table pt-4 px-1">
                <div class="box-grey-top">
                  <div class="row">
                    <div class="col-md-3 ps-1 pe-0 team-scoring">
                      <ul class="list-unstyled">
                        <li><h6>RUSH: 110</h6></li>
                        <li><h6>OYPR: 4.3</h6></li>
                        <li><h6>PASS: 213</h6></li>
                      </ul>
                    </div>
                    <div class="col-md-6 px-0 py-1 team-versus">
                      <h6><strong>ARIZONA CARDINALS • NFC WEST</strong></h6>
                      <h6>
                        <small>2022 • 4-13 | 4th • 2023 Win Total: 5.5</small>
                      </h6>
                    </div>
                    <div class="col-md-3 pe-1 ps-0 team-scoring">
                      <ul class="list-unstyled">
                        <li><h6>RUSH: 119</h6></li>
                        <li><h6>DYPR: 4.5</h6></li>
                        <li><h6>PASS: 230</h6></li>
                      </ul>
                    </div>
                  </div>
                </div>
                <div class="py-1">
                  <table class="table first-table-border">
                    <thead class="custom-head-txt">
                      <tr style="
                          border-top: 1px solid #000000;
                          border-bottom: 1px solid #000000;
                        ">
                        <th class="head-red-text ps-2" style="border-right: 1px solid #000000" scope="col">
                          SITE/FOE
                        </th>
                        <th class="head-red-text text-center" style="border-right: 1px solid #000000" scope="col">
                          DATE
                        </th>
                        <th class="head-red-text text-center" style="border-right: 1px solid #000000" scope="col">
                          SU
                        </th>
                        <th class="head-red-text text-center" scope="col" colspan="2">
                          PF-PA
                        </th>
                        <th class="head-red-text text-center" scope="col">
                          LINE
                        </th>
                        <th class="head-red-text text-center" scope="col">
                          ROLE
                        </th>
                        <th class="head-red-text text-center" style="border-left: 1px solid #000000" scope="col">
                          OU RESULTS
                        </th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row">
                          atWashington
                        </th>
                        <td class="text-black-sm score">9/10</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row">
                          SITE/ FOE
                        </th>
                        <td class="text-black-sm">DATE</td>
                        <td class="text-black-sm-noborder" colspan="4">
                          ATS SERIES
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          GAME NO. MRT
                        </td>
                        
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row">
                          atWashington
                        </th>
                        <td class="text-black-sm score">9/10</td>
                        <td class="text-black-sm-borderl ps-1"></td>
                        <td colspan="3"></td>
                        <td class="text-black-sm-borderl" colspan="2"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row">
                          NY GIANTS
                        </th>
                        <td class="text-black-sm score">9/17</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">
                        4-0 L4
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row">
                          DALLAS
                        </th>
                        <td class="text-black-sm score">9/24</td>
                        <td colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">3-1 L4</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row">
                          atSan Francisco •
                        </th>
                        <td class="text-black-sm score">10/1</td>
                        <td></td>
                        <td colspan="3"></td>
                        <td class="text-black-sm-borderl" colspan="2"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row">
                          CINCINNATI
                        </th>
                        <td class="text-black-sm score">10/8</td>
                        <td colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">5-0 ATS Game 5</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row">
                          atLA Rams •
                        </th>
                        <td class="text-black-sm score">10/15</td>
                        <td class="text-black-sm ps-1" colspan="4">
                          
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row">
                          atSeattle •
                        </th>
                        <td class="text-black-sm score">10/22</td>
                        <td class="text-black-sm ps-1" colspan="4">0-3 L3 / 7-3 A</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">4-0 ATS Game 7</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row">
                          BALTIMORE
                        </th>
                        <td class="text-black-sm score">10/29</td>
                        <td style="border-right: 1px solid #000000" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        0-4 ATS Game 8
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row">
                          atCleveland
                        </th>
                        <td class="text-black-sm score">11/5</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">
                          3-0 L3
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        4-0 Ou Game 9
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row">
                          ATLANTA
                        </th>
                        <td class="text-black-sm score">11/12</td>
                        <td colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        7-1 Ou Game 10
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row">
                          atHouston
                        </th>
                        <td class="text-black-sm score">11/19</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row">
                          LA RAMS
                        </th>
                        <td class="text-black-sm score">11/26</td>
                        <td class="text-black-sm ps-1" colspan="4">1-3 L4</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row">
                          atPittsburgh
                        </th>
                        <td class="text-black-sm score">12/3</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        1-4 ATS Game 13
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row">
                          OPEN DATE
                        </th>
                        <td class="text-black-sm score">12/10</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        4-1 Ou Game 14
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row">
                          SAN FRANCISCO•
                        </th>
                        <td class="text-black-sm score">12/17</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                     
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row">
                          atChicago
                        </th>
                        <td class="text-black-sm score">12/24</td>
                        <td class="text-black-sm ps-1" colspan="4">3-0 L3</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        0-6 oU Game 15
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row">
                          atPhiladelphia
                        </th>
                        <td class="text-black-sm score">12/31</td>
                        <td class="text-black-sm ps-1" colspan="4">5-1 L6</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row">
                          SEATTLE •
                        </th>
                        <td class="text-black-sm score">1/7</td>
                        <td class="text-black-sm ps-1" colspan="4">^0-3 L3 / 1-7 H</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">0-2 ATS Game 17</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="col-md-6 cardinals-col pt-4 px-0">
                <div class="box-red-top">
                  <h6>CARDINALS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                  <h6>HOME: 2-6 • AWAY: 7-1 • FAVS: 2-4 • DOGS: 7-3</h6>
                </div>

                <div class="row pt-4">
                  <div class="col-md-4 helmet-img-helmet">
                    <img src="{{ asset('img/helmets/helmet_white.png') }}" class="img-fluid d-block mx-auto" alt="Image">
                  </div>
                  <div class="col-md-8 pb-4 team-game-tendencies">
                    <div class="box-red-cardinals-top">
                      <h6 class="text-center cardinal-heading-text">
                        CARDINALS Q1 10DENCIES
                      </h6>
                    </div>
                    <div class="row py-2 team-game-scoring">
                      <div class="col-md-9 pe-0 team-game-loss">
                        <ul class="list-unstyled">
                          <li><h6 class="cardinal-score">12-1 dogs vs &lt; 8-Win foe</h6></li>
                          <li>
                            <h6 class="cardinal-score">
                            2-12 home off non-div
                            </h6>
                          </li>
                          <li>
                            <h6 class="cardinal-score">
                            1-7 favs vs -500 foe
                            </h6>
                          </li>
                          <li>
                            <h6 class="cardinal-score">
                            0-7 oU vs NFC East
                            </h6>
                          </li>
                        </ul>
                      </div>
                      <div class="col-md-3 px-0 team-game-score">
                        <ul class="list-unstyled">
                          <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                          <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                          <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                          <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                        </ul>
                      </div>
                    </div>
                  </div>
                  <div class="box-red-cardinals-bottom">
                    <h6 class="text-center cardinal-heading-text">
                    CARDINALS ATS RESULTS VS ALL FOES SINCE 2019
                    </h6>
                  </div>
                  <div class="row pt-2 pb-4 px-3 team-game-results">
                    <div class="col-md-4 team-game-3">
                      <div class="row">
                        <div class="col-md-6 pe-0 team-game-home">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">Home</h6></li>
                            <li><h6 class="cardinal-score">H Fav</h6></li>
                            <li><h6 class="cardinal-score">H Dog</h6></li>
                            <li><h6 class="cardinal-score">H Conf</h6></li>
                          </ul>
                        </div>
                        <div class="col-md-6 pe-0 team-game-tallies" style="border-right: 1px solid #000000">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">13-19</h6></li>
                            <li><h6 class="cardinal-score">5-12</h6></li>
                            <li><h6 class="cardinal-score">8-7</h6></li>
                            <li><h6 class="cardinal-score">10-13</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4 team-game-3">
                      <div class="row">
                        <div class="col-md-6 pe-0 team-game-home">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">Away</h6></li>
                            <li><h6 class="cardinal-score">A Fav</h6></li>
                            <li><h6 class="cardinal-score">A Dog</h6></li>
                            <li><h6 class="cardinal-score">A Conf</h6></li>
                          </ul>
                        </div>
                        <div class="col-md-6 pe-0 team-game-tallies">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">21-12</h6></li>
                            <li><h6 class="cardinal-score">4-4</h6></li>
                            <li><h6 class="cardinal-score">17-8</h6></li>
                            <li><h6 class="cardinal-score">14-10</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4 team-game-3" style="border-left: 1px solid #000000">
                      <div class="row">
                        <div class="col-md-9 ps-1 pe-0 team-game-home-away">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">Hm off Away</h6></li>
                            <li><h6 class="cardinal-score">2nd BB Home</h6></li>
                            <li><h6 class="cardinal-score">Aw off Home</h6></li>
                            <li><h6 class="cardinal-score">2nd BB Away</h6></li>
                          </ul>
                        </div>
                        <div class="col-md-3 p-0 team-game-away-tallies">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">10-10</h6></li>
                            <li><h6 class="cardinal-score">1-8</h6></li>
                            <li><h6 class="cardinal-score">15-8</h6></li>
                            <li><h6 class="cardinal-score">4-4</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="box-red-bottom">
                    <h6 class="heading-text-white text-center">
                      CARDINALS DIVISION DATA SINCE 2019
                    </h6>
                    <div class="row">
                      <div class="col-md-4 p-0 team-game-hfavs">
                        <ul class="list-unstyled" style="border-right: 1px solid #ffffff">
                          <li>
                            <h6 class="ps-2">
                              H Favs<span class="ms-3">1-4</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              H Dogs<span class="ms-3">2-4</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              H vRvg<span class="ms-3">1-5</span>
                            </h6>
                          </li>
                        </ul>
                      </div>
                      <div class="col-md-4 p-0 team-game-hfavs">
                        <ul class="list-unstyled">
                          <li>
                            <h6 class="ps-2">
                              A Favs <span class="ms-3">0-1</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              A Dogs<span class="ms-3">6-5</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              A wRvg<span class="ms-3">5-5</span>
                            </h6>
                          </li>
                        </ul>
                      </div>
                      <div class="col-md-4 p-0 team-game-hfavs">
                        <ul class="list-unstyled" style="border-left: 1px solid #ffffff">
                          <li>
                            <h6 class="ps-2">
                              Before Div<span class="ms-1">16-7</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              2nd BB Div<span class="ms-2">6-2</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              After Div<span class="ms-2">15-7</span>
                            </h6>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="row">
              <div class="col-md-6 cardinals-table col-sm-12 pt-4 px-1">
                <div class="box-grey-top">
                  <div class="row">
                    <div class="col-md-3 ps-1 pe-0 team-scoring">
                      <ul class="list-unstyled">
                        <li><h6 style="
    color: #2E3988;
">RUSH: 98</h6></li>
                        <li><h6 style="
    color: #2E3988;
">OYPR: 4.0</h6></li>
                        <li><h6 style="
    color: #2E3988;
">PASS: 183</h6></li>
                      </ul>
                    </div>
                    <div class="col-md-6 px-0 py-1 team-versus">
                      <h6><strong style="
    color: #2E3988;
">LA RAMS • NFC WEST</strong></h6>
                      <h6>
                        <small style="
    color: #2E3988;
">2022 • 5-12 | 3rd • Win Total: 7.5</small>
                      </h6>
                    </div>
                    <div class="col-md-3 pe-1 ps-0 team-scoring">
                      <ul class="list-unstyled">
                        <li><h6 style="
    color: #2E3988;
">RUSH: 115</h6></li>
                        <li><h6 style="
    color: #2E3988;
">DYPR: 4.3</h6></li>
                        <li><h6 style="
    color: #2E3988;
">PASS: 226</h6></li>
                      </ul>
                    </div>
                  </div>
                </div>
                <div class="py-1">
                  <table class="table first-table-border">
                    <thead class="custom-head-txt">
                      <tr style="
                          border-top: 1px solid #000000;
                          border-bottom: 1px solid #000000;
                        ">
                        <th class="head-red-text ps-2" style="background-color: #2E3988;border-right: 1px solid #000000" scope="col">
                          SITE/FOE
                        </th>
                        <th class="head-red-text text-center" style="background-color: #2E3988;border-right: 1px solid #000000" scope="col">
                          DATE
                        </th>
                        <th class="head-red-text text-center" style="background-color: #2E3988;border-right: 1px solid #000000" scope="col">
                          SU
                        </th>
                        <th class="head-red-text text-center" scope="col" colspan="2" style="
    background-color: #2E3988;
">
                          PF-PA
                        </th>
                        <th class="head-red-text text-center" scope="col" style="
    background-color: #2E3988;
">
                          LINE
                        </th>
                        <th class="head-red-text text-center" scope="col" style="
    background-color: #2E3988;
">
                          ROLE
                        </th>
                        <th class="head-red-text text-center" style="background-color: #2E3988;border-left: 1px solid #000000" scope="col">
                          OU RESULTS
                        </th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    color: #2E3988;
    background-color: #EFDB54;
">
                        atSeattle •
                        </th>
                        <td class="text-black-sm score">9/10</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="color: #2E3988;background-color: #EFDB54;">
                          SITE/ FOE
                        </th>
                        <td class="text-black-sm">DATE</td>
                        <td class="text-black-sm-noborder" colspan="4">
                          ATS SERIES
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                          GAME NO. MRT
                        </td>
                        
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    color: #2E3988;
    background-color: #EFDB54;
">
                        atSeattle •
                        </th>
                        <td class="text-black-sm score">9/10</td>
                        <td class="text-black-sm-borderl ps-1">5-0 L5</td>
                        <td colspan="3"></td>
                        <td class="text-black-sm-borderl" colspan="2">5-1 ATS Game 1</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: #2E3988;
    background-color: #EFDB54;
">
                        SAN FRANCISCO•
                        </th>
                        <td class="text-black-sm score">9/17</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">
                        0-7 L7 / 2-9 H
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: #2E3988;
    background-color: #EFDB54;
">
                        atCincinnati M
                        </th>
                        <td class="text-black-sm score">9/25</td>
                        <td colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">4-1 ATS Game 3</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    color: #2E3988;
    background-color: #EFDB54;
">
                        atIndianapolis
                        </th>
                        <td class="text-black-sm score">10/1</td>
                        <td></td>
                        <td colspan="3"></td>
                        <td class="text-black-sm-borderl" colspan="2">0-4 ATS Game 4</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: #2E3988;
    background-color: #EFDB54;
">
                        PHILADELPHIA
                        </th>
                        <td class="text-black-sm score">10/8</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">1-3 L4</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    color: #2E3988;
    background-color: #EFDB54;
">
                        ARIZONA •
                        </th>
                        <td class="text-black-sm score">10/15</td>
                        <td class="text-black-sm ps-1" colspan="4">
                        3-1 L4
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">0-5 oU Game 6</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    color: #2E3988;
    background-color: #EFDB54;
">
                        PITTSBURGH
                        </th>
                        <td class="text-black-sm score">10/22</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">-8 Ou Game 7</td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: #2E3988;
    background-color: #EFDB54;
">
                        atDallas
                        </th>
                        <td class="text-black-sm score">10/29</td>
                        <td style="border-right: 1px solid #000000" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        1-4 oU Game 8
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    color: #2E3988;
    background-color: #EFDB54;
">
                        atGreen Bay
                        </th>
                        <td class="text-black-sm score">11/5</td>
                        <td class="text-black-sm-borderl ps-1" colspan="4">
                        0-5 L5
                        </td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        1-4 ATS Game 9
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: #2E3988;
    background-color: #EFDB54;
">
                        OPEN DATE
                        </th>
                        <td class="text-black-sm score">11/12</td>
                        <td colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                    
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    color: #2E3988;
    background-color: #EFDB54;
">
                        SEATTLE •
                        </th>
                        <td class="text-black-sm score">11/19</td>
                        <td class="text-black-sm ps-1" colspan="4">^5-0 L5 / 8-2 H</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: #2E3988;
    background-color: #EFDB54;
">
                        atArizona •
                        </th>
                        <td class="text-black-sm score">11/26</td>
                        <td class="text-black-sm ps-1" colspan="4">^3-1 L4 / 8-2 LA</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        0-5 ATS Game 11
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    color: #2E3988;
    background-color: #EFDB54;
">
                        CLEVELAND
                        </th>
                        <td class="text-black-sm score">12/3</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        6-0 ATS Game 12
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: #2E3988;
    background-color: #EFDB54;
">
                        atBaltimore
                        </th>
                        <td class="text-black-sm score">12/10</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        4-0 ATS Game 13
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: #2E3988;
    background-color: #EFDB54;
">
                        WASHINGTON
                        </th>
                        <td class="text-black-sm score">12/17</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        1-4 ATS Game 14
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    color: #2E3988;
    background-color: #EFDB54;
">
                        NEW ORLEANS T
                        </th>
                        <td class="text-black-sm score">12/21</td>
                        <td class="text-black-sm ps-1" colspan="4">3-0 L3</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        4-1 ATS Game 15
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight ps-2" scope="row" style="
    color: #2E3988;
    background-color: #EFDB54;
">
                        atNY Giants
                        </th>
                        <td class="text-black-sm score">12/31</td>
                        <td class="text-black-sm ps-1" colspan="4"></td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">
                        4-1 SU Game 16
                        </td>
                      </tr>
                      <tr class="divider-bottom">
                        <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: #2E3988;
    background-color: #EFDB54;
">
                        atSan Francisco •
                        </th>
                        <td class="text-black-sm score">1/7</td>
                        <td class="text-black-sm ps-1" colspan="4">^0-7 L7 / 3-7 A</td>
                        <td class="text-black-sm-borderl ps-1" colspan="3">0-2 SU Game 17</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="col-md-6 cardinals-col col-sm-12 pt-4 px-0">
                <div class="box-red-top" style="
    background-color: #2E3988;
">
                  <h6>LA RAMS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                  <h6>HOME: 4-5 • AWAY: 4-3 • FAVS: 5-5 • DOGS: 3-3</h6>
                </div>

                <div class="row pt-4">
                  <div class="col-md-4 helmet-img-helmet">
                    <img src="{{ asset('img/helmets/LA RAMS.png') }}" class="img-fluid d-block mx-auto" alt="Image">
                  </div>
                  <div class="col-md-8 pb-4 team-game-tendencies">
                    <div class="box-red-cardinals-top" style="
    border: 1px solid #EFDB54;
">
                      <h6 class="text-center cardinal-heading-text" style="
    color: #2E3988;
">
                      LA RAMS Q1 TENDENCIE
                      </h6>
                    </div>
                    <div class="row py-2 team-game-scoring">
                      <div class="col-md-9 pe-0 team-game-loss">
                        <ul class="list-unstyled">
                          <li>
                            <h6 class="cardinal-score">
                            5-0 vs &lt; 10-Win AFC foe
                            </h6>
                          </li>
                          <li>
                            <h6 class="cardinal-score">
                            5-1 vs 500+ foe off home
                            </h6>
                          </li>
                          <li>
                            <h6 class="cardinal-score">
                            0-7 HF’s off ATS loss
                            </h6>
                          </li>
                          <li><h6 class="cardinal-score">10-22 off any dog role</h6></li>
                        </ul>
                      </div>
                      <div class="col-md-3 px-0 team-game-score">
                        <ul class="list-unstyled">
                          <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                          <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                          <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                          <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                        </ul>
                      </div>
                    </div>
                  </div>
                  <div class="box-red-cardinals-bottom" style="
    border: 1px solid #EFDB54;
">
                    <h6 class="text-center cardinal-heading-text" style="
    color: #2E3988;
">
                    LA RAMS ATS RESULTS VS ALL FOES SINCE 2019
                    </h6>
                  </div>
                  <div class="row pt-2 pb-4 px-3 team-game-results">
                    <div class="col-md-4 team-game-3">
                      <div class="row">
                        <div class="col-md-6 pe-0 team-game-home">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">Home</h6></li>
                            <li><h6 class="cardinal-score">H Fav</h6></li>
                            <li><h6 class="cardinal-score">H Dog</h6></li>
                            <li><h6 class="cardinal-score">H Conf</h6></li>
                          </ul>
                        </div>
                        <div class="col-md-6 pe-0 team-game-tallies" style="border-right: 1px solid #000000">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">18-17</h6></li>
                            <li><h6 class="cardinal-score">13-15</h6></li>
                            <li><h6 class="cardinal-score">5-2</h6></li>
                            <li><h6 class="cardinal-score">14-12</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4 team-game-3">
                      <div class="row">
                        <div class="col-md-6 pe-0 team-game-home">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">Away</h6></li>
                            <li><h6 class="cardinal-score">A Fav</h6></li>
                            <li><h6 class="cardinal-score">A Dog</h6></li>
                            <li><h6 class="cardinal-score">A Conf</h6></li>
                          </ul>
                        </div>
                        <div class="col-md-6 pe-0 team-game-tallies">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">18-17</h6></li>
                            <li><h6 class="cardinal-score">10-9</h6></li>
                            <li><h6 class="cardinal-score">8-8</h6></li>
                            <li><h6 class="cardinal-score">17-9</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4 team-game-3" style="border-left: 1px solid #000000">
                      <div class="row">
                        <div class="col-md-9 ps-1 pe-0 team-game-home-away">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">H off Away</h6></li>
                            <li><h6 class="cardinal-score">2nd BB Home</h6></li>
                            <li><h6 class="cardinal-score">Aw off Home</h6></li>
                            <li><h6 class="cardinal-score">2nd BB Away</h6></li>
                          </ul>
                        </div>
                        <div class="col-md-3 p-0 team-game-away-tallies">
                          <ul class="list-unstyled">
                            <li><h6 class="cardinal-score">13-10</h6></li>
                            <li><h6 class="cardinal-score">3-6</h6></li>
                            <li><h6 class="cardinal-score">14-9</h6></li>
                            <li><h6 class="cardinal-score">3-7</h6></li>
                          </ul>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="box-red-bottom" style="
    background-color: #2E3988;
">
                    <h6 class="heading-text-white text-center">
                    LA RAMS DIVISION DATA SINCE 2019
                    </h6>
                    <div class="row">
                      <div class="col-md-4 p-0 team-game-hfavs">
                        <ul class="list-unstyled" style="border-right: 1px solid #ffffff">
                          <li>
                            <h6 class="ps-2">
                              H Favs<span class="ms-3">6-7</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              H Dogs<span class="ms-3">1-0</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              H vRvg<span class="ms-3">1-4</span>
                            </h6>
                          </li>
                        </ul>
                      </div>
                      <div class="col-md-4 p-0 team-game-hfavs">
                        <ul class="list-unstyled">
                          <li>
                            <h6 class="ps-2">
                              A Favs <span class="ms-3">1-0</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              A Dogs<span class="ms-3">8-4</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              A wRvg<span class="ms-3">5-2</span>
                            </h6>
                          </li>
                        </ul>
                      </div>
                      <div class="col-md-4 p-0 team-game-hfavs">
                        <ul class="list-unstyled" style="border-left: 1px solid #ffffff">
                          <li>
                            <h6 class="ps-2">
                              Before Div<span class="ms-1">12-14</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              2nd BB Div<span class="ms-2">8-2</span>
                            </h6>
                          </li>
                          <li>
                            <h6 class="ps-2">
                              After Div<span class="ms-2">16-8</span>
                            </h6>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-----------------------------Seventh Table Row End------------------------------->

          <!-----------------------------Eight Table Row Start------------------------------->
          <div class="eight_table px-0">
            <div class="container">
              <div class="row">
                <div class="col-md-6">
                  <div class="row">
                    <div class="col-md-6 cardinals-table pt-4 px-1">
                      <div class="box-grey-top">
                        <div class="row">
                          <div class="col-md-3 ps-1 pe-0 team-scoring">
                            <ul class="list-unstyled">
                              <li><h6 style="
    color: #891829;
">RUSH: 137</h6></li>
                              <li><h6 style="
    color: #891829;
">OYPR: 4.6</h6></li>
                              <li><h6 style="
    color: #891829;
">PASS: 223</h6></li>
                            </ul>
                          </div>
                          <div class="col-md-6 px-0 py-1 team-versus">
                            <h6>
                              <strong style="
    color: #891829;
">SAN FRANCISCO 49ERS • NFC WEST</strong>
                            </h6>
                            <h6>
                              <small style="
    color: #891829;
">2022 • 13-4 | 1st • Win Total: 11.5</small>
                            </h6>
                          </div>
                          <div class="col-md-3 pe-1 ps-0 team-scoring">
                            <ul class="list-unstyled">
                              <li><h6 style="
    color: #891829;
">RUSH: 83</h6></li>
                              <li><h6 style="
    color: #891829;
">DYPR: 3.4</h6></li>
                              <li><h6 style="
    color: #891829;
">PASS: 217</h6></li>
                            </ul>
                          </div>
                        </div>
                      </div>
                      <div class="py-1">
                        <table class="table first-table-border">
                          <thead class="custom-head-txt">
                            <tr style="
                                border-top: 1px solid #000000;
                                border-bottom: 1px solid #000000;
                              ">
                              <th class="head-red-text ps-2" style="background-color: #891829;border-right: 1px solid #000000" scope="col">
                                SITE/FOE
                              </th>
                              <th class="head-red-text text-center" style="background-color: #891829;border-right: 1px solid #000000" scope="col">
                                DATE
                              </th>
                              <th class="head-red-text text-center" style="background-color: #891829;border-right: 1px solid #000000" scope="col">
                                SU
                              </th>
                              <th class="head-red-text text-center" scope="col" colspan="2" style="
    background-color: #891829;
">
                                PF-PA
                              </th>
                              <th class="head-red-text text-center" scope="col" style="
    background-color: #891829;
">
                                LINE
                              </th>
                              <th class="head-red-text text-center" scope="col" style="
    background-color: #891829;
">
                                ROLE
                              </th>
                              <th class="head-red-text text-center" style="background-color: #891829;border-left: 1px solid #000000" scope="col">
                                OU RESULTS
                              </th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #C09C6B;
    color: white;
">
                              atPittsburgh
                              </th>
                              <td class="text-black-sm score">9/10</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #C09C6B;
    color: white;
">
                                SITE/ FOE
                              </th>
                              <td class="text-black-sm">DATE</td>
                              <td class="text-black-sm-noborder" colspan="4">
                                ATS SERIES
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                                GAME NO. MRT
                              </td>
                              
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #C09C6B;
    color: white;
">
                              atPittsburgh
                              </th>
                              <td class="text-black-sm score">9/10</td>
                              <td class="text-black-sm-borderl ps-1"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">1-8 oU Game 1</td>
                              <td class="text-black-sm-borderl" colspan="2"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #C09C6B;
    color: white;
">
                              atLA Rams •
                              </th>
                              <td class="text-black-sm score">9/17</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">
                              7-0 L7 / 9-2 A
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">4-0 ATS Game 2</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #C09C6B;
    color: white;
">
                              NY GIANTS T
                              </th>
                              <td class="text-black-sm score">9/21</td>
                              <td colspan="4">4-1 L5</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">-4 ATS Game 3</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #C09C6B;
    color: white;
">
                              ARIZONA •
                              </th>
                              <td class="text-black-sm score">10/1</td>
                              <td></td>
                              <td colspan="3"></td>
                              <td class="text-black-sm-borderl" colspan="2">0-4 oU Game 4</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #C09C6B;
    color: white;
">
                              DALLAS
                              </th>
                              <td class="text-black-sm score">10/8</td>
                              <td colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #C09C6B;
    color: white;
">
                              atCleveland
                              </th>
                              <td class="text-black-sm score">10/15</td>
                              <td class="text-black-sm ps-1" colspan="4">
                            
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #C09C6B;
    color: white;
">
                              atMinnesota M
                              </th>
                              <td class="text-black-sm score">10/23</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              3-1 L4
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #C09C6B;
    color: white;
">
                              CINCINNATI
                              </th>
                              <td class="text-black-sm score">10/29</td>
                              <td style="border-right: 1px solid #000000" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              1-8 Game 8
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #C09C6B;
    color: white;
">
                              OPEN DATE
                              </th>
                              <td class="text-black-sm score">11/5</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                            
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #C09C6B;
    color: white;
">
                              atJacksonville
                              </th>
                              <td class="text-black-sm score">11/12</td>
                              <td colspan="4">3-0 L3</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                       
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #C09C6B;
    color: white;
">
                              TAMPA BAY
                              </th>
                              <td class="text-black-sm score">11/19</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #C09C6B;
    color: white;
">
                              atSeattle • T
                              </th>
                              <td class="text-black-sm score">11/23</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              3-0 L3 / 3-7 A
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              4-0 ATS Game 11
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #C09C6B;
    color: white;
">
                              atPhiladelphia
                              </th>
                              <td class="text-black-sm score">12/3</td>
                              <td class="text-black-sm ps-1" colspan="4">1-3 L4</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              4-1 Ou Game 12
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #C09C6B;
    color: white;
">
                              SEATTLE •
                              </th>
                              <td class="text-black-sm score">12/10</td>
                              <td class="text-black-sm ps-1" colspan="4">^3-0 L3</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              5-1 ATS Game 13
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #C09C6B;
    color: white;
">
                              atArizona •
                              </th>
                              <td class="text-black-sm score">12/17</td>
                              <td class="text-black-sm ps-1" colspan="4">
                             
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                          
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #C09C6B;
    color: white;
">
                              BALTIMORE M
                              </th>
                              <td class="text-black-sm score">12/25</td>
                              <td class="text-black-sm ps-1" colspan="4">
                               
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                               
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #C09C6B;
    color: white;
">
                              atWashington
                              </th>
                              <td class="text-black-sm score">12/31</td>
                              <td class="text-black-sm ps-1" colspan="4">
                               
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              5-1 Ou Game 16
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #C09C6B;
    color: white;
">
                              LA RAMS •
                              </th>
                              <td class="text-black-sm score">1/7</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              ^7-0 L7 / 7-3 H
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">2-0 ATS Game 17</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                    <div class="col-md-6 cardinals-col pt-4 px-0">
                      <div class="box-red-top">
                        <h6>49ERS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                        <h6>HOME: 3-5 • AWAY: 5-3 • FAVS: 7-8 • DOGS: 1-0</h6>
                      </div>

                      <div class="row pt-4">
                        <div class="col-md-4 helmet-img-helmet">
                          <img src="{{ asset('img/helmets/SAN FRANCISCO 49ERS.png') }}" class="img-fluid d-block mx-auto" alt="Image">
                        </div>
                        <div class="col-md-8 pb-4 team-game-tendencies">
                          <div class="box-red-cardinals-top" style="
    border: 1px solid #C09C6B;
">
                            <h6 class="text-center cardinal-heading-text" style="
    color: #C09C6B;
">
                            49ERS Q1 TENDENCIES
                            </h6>
                          </div>
                          <div class="row py-2 team-game-scoring">
                            <div class="col-md-9 pe-0 team-game-loss">
                              <ul class="list-unstyled">
                                <li>
                                  <h6 class="cardinal-score">
                                  9-1 vs foe off dog role
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">
                                  7-1 -500 away
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">
                                  2-9 vs non-div bef div
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">2-11 oU favs vs 500+</h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-3 px-0 team-game-score">
                              <ul class="list-unstyled">
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                              </ul>
                            </div>
                          </div>
                        </div>
                        <div class="box-red-cardinals-bottom" style="
    border: 1px solid #C09C6B;
">
                          <h6 class="text-center cardinal-heading-text" style="
    color: #C09C6B;
">
                          49ERS ATS RESULTS VS ALL FOES SINCE 2019
                          </h6>
                        </div>
                        <div class="row pt-2 pb-4 px-3 team-game-results">
                          <div class="col-md-4 team-game-3">
                            <div class="row">
                              <div class="col-md-6 pe-0 team-game-home">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">Home</h6></li>
                                  <li><h6 class="cardinal-score">H Fav</h6></li>
                                  <li><h6 class="cardinal-score">H Dog</h6></li>
                                  <li>
                                    <h6 class="cardinal-score">H Conf</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-6 pe-0 team-game-tallies" style="border-right: 1px solid #000000">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">20-14</h6></li>
                                  <li><h6 class="cardinal-score">17-12</h6></li>
                                  <li><h6 class="cardinal-score">3-2</h6></li>
                                  <li><h6 class="cardinal-score">17-9</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-4 team-game-3">
                            <div class="row">
                              <div class="col-md-6 pe-0 team-game-home">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">Away</h6></li>
                                  <li><h6 class="cardinal-score">A Fav</h6></li>
                                  <li><h6 class="cardinal-score">A Dog</h6></li>
                                  <li>
                                    <h6 class="cardinal-score">A Conf</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-6 pe-0 team-game-tallies">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">22-14</h6></li>
                                  <li><h6 class="cardinal-score">10-10</h6></li>
                                  <li><h6 class="cardinal-score">12-4</h6></li>
                                  <li><h6 class="cardinal-score">16-11</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-4 team-game-3" style="border-left: 1px solid #000000">
                            <div class="row">
                              <div class="col-md-9 ps-1 pe-0 team-game-home-away">
                                <ul class="list-unstyled">
                                  <li>
                                    <h6 class="cardinal-score">H off Away</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">2nd BB Home</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">Aw off Home</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">2nd BB Away</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-3 p-0 team-game-away-tallies">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">10-10</h6></li>
                                  <li><h6 class="cardinal-score">9-3</h6></li>
                                  <li><h6 class="cardinal-score">11-8</h6></li>
                                  <li><h6 class="cardinal-score">10-3</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="box-red-bottom">
                          <h6 class="heading-text-white text-center">
                          49ERS DIVISION DATA SINCE 2019
                          </h6>
                          <div class="row">
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled" style="border-right: 1px solid #ffffff">
                                <li>
                                  <h6 class="ps-2">
                                    H Favs<span class="ms-3">4-5</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    H Dogs<span class="ms-3">3-0</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    H vRvg<span class="ms-3">3-2</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled">
                                <li>
                                  <h6 class="ps-2">
                                    A Favs <span class="ms-3">2-2</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    A Dogs<span class="ms-3">6-2</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    A wRvg<span class="ms-3">3-2</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled" style="border-left: 1px solid #ffffff">
                                <li>
                                  <h6 class="ps-2">
                                    Before Div<span class="ms-1">10-15</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    2nd BB Div<span class="ms-2">4-2</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    After Div<span class="ms-2">15-8</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="row">
                    <div class="col-md-6 cardinals-table col-sm-12 pt-4 px-1">
                      <div class="box-grey-top">
                        <div class="row">
                          <div class="col-md-3 ps-1 pe-0 team-scoring">
                            <ul class="list-unstyled">
                              <li><h6 style="
    color: #083050;
">RUSH: 119</h6></li>
                              <li><h6 style="
    color: #083050;
">OYPR: 4.8</h6></li>
                              <li><h6 style="
    color: #083050;
">PASS: 231</h6></li>
                            </ul>
                          </div>
                          <div class="col-md-6 px-0 py-1 team-versus">
                            <h6>
                              <strong style="
    color: #083050;
">SEATTLE SEAHAWKS • NFC WEST</strong>
                            </h6>
                            <h6>
                              <small style="
    color: #083050;
">2022 • 9-8 | 2nd • Win Total: 8.5</small>
                            </h6>
                          </div>
                          <div class="col-md-3 pe-1 ps-0 team-scoring">
                            <ul class="list-unstyled">
                              <li><h6 style="
    color: #083050;
">RUSH: 113</h6></li>
                              <li><h6 style="
    color: #083050;
">DYPR: 4.4</h6></li>
                              <li><h6 style="
    color: #083050;
">PASS: 191</h6></li>
                            </ul>
                          </div>
                        </div>
                      </div>
                      <div class="py-1">
                        <table class="table first-table-border">
                          <thead class="custom-head-txt">
                            <tr style="
                                border-top: 1px solid #000000;
                                border-bottom: 1px solid #000000;
                              ">
                              <th class="head-red-text ps-2" style="background-color: #083050;border-right: 1px solid #000000" scope="col">
                                SITE/FOE
                              </th>
                              <th class="head-red-text text-center" style="border-right: 1px solid #000000;background-color: #083050;" scope="col">
                                DATE
                              </th>
                              <th class="head-red-text text-center" style="background-color: #083050;border-right: 1px solid #000000" scope="col">
                                SU
                              </th>
                              <th class="head-red-text text-center" scope="col" colspan="2" style="
    background-color: #083050;
">
                                PF-PA
                              </th>
                              <th class="head-red-text text-center" scope="col" style="
    background-color: #083050;
">
                                LINE
                              </th>
                              <th class="head-red-text text-center" scope="col" style="
    background-color: #083050;
">
                                ROLE
                              </th>
                              <th class="head-red-text text-center" style="background-color: #083050;border-left: 1px solid #000000" scope="col">
                                OU RESULTS
                              </th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #77C25F;
    color: white;
">
                              LA RAMS •
                              </th>
                              <td class="text-black-sm score">9/10</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #77C25F;
    color: white;
">
                                SITE/ FOE
                              </th>
                              <td class="text-black-sm">DATE</td>
                              <td class="text-black-sm-noborder" colspan="4">
                                ATS SERIES
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                                GAME NO. MRT
                              </td>
                              
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #77C25F;
    color: white;
">
                              LA RAMS •
                              </th>
                              <td class="text-black-sm score">9/10</td>
                              <td class="text-black-sm-borderl ps-1">0-5 L5</td>
                              <td colspan="3"></td>
                              <td class="text-black-sm-borderl" colspan="2"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #77C25F;
    color: white;
">
                              atDetroit
                              </th>
                              <td class="text-black-sm score">9/17</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">
                              4-0 L4
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">2-7 ATS Game 2</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #77C25F;
    color: white;
">
                              CAROLINA
                              </th>
                              <td class="text-black-sm score">9/24</td>
                              <td colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #77C25F;
    color: white;
">
                              atNY Giants M
                              </th>
                              <td class="text-black-sm score">10/2</td>
                              <td class="text-black-sm-borderl" colspan="3">4-1 L5</td>
                             
                              <td class="text-black-sm-borderl" colspan="2">6-0 ATS Game 4</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #77C25F;
    color: white;
">
                              OPEN DATE
                              </th>
                              <td class="text-black-sm score">10/8</td>
                              <td colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #77C25F;
    color: white;
">
                              atCincinnati
                              </th>
                              <td class="text-black-sm score">10/15</td>
                              <td class="text-black-sm ps-1" colspan="4">
                         
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">0-4 ATS Game 5</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #77C25F;
    color: white;
">
                              ARIZONA •
                              </th>
                              <td class="text-black-sm score">10/22</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              3-0 L3 / 3-7 H
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">6-1 ATS Game 6</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #77C25F;
    color: white;
">
                              CLEVELAND
                              </th>
                              <td class="text-black-sm score">10/29</td>
                              <td style="border-right: 1px solid #000000" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #77C25F;
    color: white;
">
                              atBaltimore
                              </th>
                              <td class="text-black-sm score">11/5</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">
                                
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              1-5 oU Game 8
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #77C25F;
    color: white;
">
                              WASHINGTON
                              </th>
                              <td class="text-black-sm score">11/12</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">0-3 L3</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                               
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #77C25F;
    color: white;
">
                              atLA Rams •
                              </th>
                              <td class="text-black-sm score">11/19</td>
                              <td class="text-black-sm ps-1" colspan="4">^0-5 L5 / 2-8 A</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #77C25F;
    color: white;
">
                              SAN FRAN • T
                              </th>
                              <td class="text-black-sm score">11/23</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              0-3 L3 / 7-3 H
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                          
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #77C25F;
    color: white;
">
                              atDallas T
                              </th>
                              <td class="text-black-sm score">11/30</td>
                              <td class="text-black-sm ps-1" colspan="4">4-0 L4</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              12-2 ATS Game 12
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #77C25F;
    color: white;
">
                              atSan Francisco •
                              </th>
                              <td class="text-black-sm score">12/10</td>
                              <td class="text-black-sm ps-1" colspan="4">^0-3 L3</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                           
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #77C25F;
    color: white;
">
                              PHILADELPHIA
                              </th>
                              <td class="text-black-sm score">12/17</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              5-1 L6
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              0-5 ATS Game 14
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #77C25F;
    color: white;
">
                              atTennessee
                              </th>
                              <td class="text-black-sm score">12/24</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              0-3 L3
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                   
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #77C25F;
    color: white;
">
                              PITTSBURGH
                              </th>
                              <td class="text-black-sm score">12/31</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              3-0 L3
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              5-1 Ou Game 16
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #77C25F;
    color: white;
">
                              atArizona •
                              </th>
                              <td class="text-black-sm score">1/7</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              ^3-0 L3 / 7-1 A
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">2-0 SU Game 17</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                    <div class="col-md-6 cardinals-col col-sm-12 pt-4 px-0">
                      <div class="box-red-top" style="
    background-color: #083050;
">
                        <h6>SEAHWAKS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                        <h6>HOME: 3-4 • AWAY: 7-2 • FAVS: 5-5 • DOGS: 5-1</h6>
                      </div>

                      <div class="row pt-4">
                        <div class="col-md-4 helmet-img-helmet">
                          <img src="{{ asset('img/helmets/SEATTLE SEAHAWKS.png') }}" class="img-fluid d-block mx-auto" alt="Image">
                        </div>
                        <div class="col-md-8 pb-4 team-game-tendencies">
                          <div class="box-red-cardinals-top">
                            <h6 class="text-center cardinal-heading-text">
                            SEAHAWKS Q1 TENDENCIES
                            </h6>
                          </div>
                          <div class="row py-2 team-game-scoring">
                            <div class="col-md-9 pe-0 team-game-loss">
                              <ul class="list-unstyled">
                                <li>
                                  <h6 class="cardinal-score">
                                  7-1 vs foe w/ DBL rvng
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">
                                  18-5 HF’s vs foe w/ rvng
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">
                                  6-2 home bef away
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">1-6 oU home game 1</h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-3 px-0 team-game-score">
                              <ul class="list-unstyled">
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                              </ul>
                            </div>
                          </div>
                        </div>
                        <div class="box-red-cardinals-bottom">
                          <h6 class="text-center cardinal-heading-text">
                          SEAHAWKS ATS RESULTS VS ALL FOES SINCE 2019
                          </h6>
                        </div>
                        <div class="row pt-2 pb-4 px-3 team-game-results">
                          <div class="col-md-4 team-game-3">
                            <div class="row">
                              <div class="col-md-6 pe-0 team-game-home">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">Home</h6></li>
                                  <li><h6 class="cardinal-score">H Fav</h6></li>
                                  <li><h6 class="cardinal-score">H Dog</h6></li>
                                  <li>
                                    <h6 class="cardinal-score">H Conf</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-6 pe-0 team-game-tallies" style="border-right: 1px solid #000000">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">16-18</h6></li>
                                  <li><h6 class="cardinal-score">11-15</h6></li>
                                  <li><h6 class="cardinal-score">5-3</h6></li>
                                  <li><h6 class="cardinal-score">11-14</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-4 team-game-3">
                            <div class="row">
                              <div class="col-md-6 pe-0 team-game-home">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">Away</h6></li>
                                  <li><h6 class="cardinal-score">A Fav</h6></li>
                                  <li><h6 class="cardinal-score">A Dog</h6></li>
                                  <li>
                                    <h6 class="cardinal-score">A Conf</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-6 pe-0 team-game-tallies">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">16-17</h6></li>
                                  <li><h6 class="cardinal-score">5-8</h6></li>
                                  <li><h6 class="cardinal-score">10-9</h6></li>
                                  <li><h6 class="cardinal-score">9-15</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-4 team-game-3" style="border-left: 1px solid #000000">
                            <div class="row">
                              <div class="col-md-9 ps-1 pe-0 team-game-home-away">
                                <ul class="list-unstyled">
                                  <li>
                                    <h6 class="cardinal-score">Hm off Away</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">2nd BB Home</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">Aw off Home</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">2nd BB Away</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-3 p-0 team-game-away-tallies">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">11-13</h6></li>
                                  <li><h6 class="cardinal-score">4-3</h6></li>
                                  <li><h6 class="cardinal-score">12-13</h6></li>
                                  <li><h6 class="cardinal-score">2-4</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="box-red-bottom" style="
    background-color: #083050;
">
                          <h6 class="heading-text-white text-center">
                          SEAHAWKS DIVISION DATA SINCE 2019
                          </h6>
                          <div class="row">
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled" style="border-right: 1px solid #ffffff">
                                <li>
                                  <h6 class="ps-2">
                                    H Favs <span class="ms-3">3-5</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    H Dogs<span class="ms-3">2-3</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    H vRvg<span class="ms-3">3-3</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled">
                                <li>
                                  <h6 class="ps-2">
                                    A Favs <span class="ms-3">1-3</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    A Dogs<span class="ms-3">4-5</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    A wRvg<span class="ms-3">2-5</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled" style="border-left: 1px solid #ffffff">
                                <li>
                                  <h6 class="ps-2">
                                    Before Div<span class="ms-1">10-15</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    2nd BB Div<span class="ms-2">2-6</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    After Div<span class="ms-2">8-14</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-----------------------------Eight Table Row End------------------------------->

          <!-----------------------------Ninth Table Row Start------------------------------->
          <div class="ninth_table px-0">
            <div class="container">
              <div class="row">
                <div class="col-md-6">
                  <div class="row">
                    <div class="col-md-6 cardinals-table pt-4 px-1">
                      <div class="box-grey-top">
                        <div class="row">
                          <div class="col-md-3 ps-1 pe-0 team-scoring">
                            <ul class="list-unstyled">
                              <li><h6 style="
    color: #005496;
">RUSH: 134</h6></li>
                              <li><h6 style="
    color: #005496;
">OYPR: 5.1</h6></li>
                              <li><h6 style="
    color: #005496;
">PASS: 261</h6></li>
                            </ul>
                          </div>
                          <div class="col-md-6 px-0 py-1 team-versus">
                            <h6>
                              <strong style="
    color: #005496;
">BUFFALO BILLS • AFC EAST</strong>
                            </h6>
                            <h6>
                              <small style="
    color: #005496;
">2022 • 13-3 | 1st • 2023 Win Total: 10.5</small>
                            </h6>
                          </div>
                          <div class="col-md-3 pe-1 ps-0 team-scoring">
                            <ul class="list-unstyled">
                              <li><h6 style="
    color: #005496;
">RUSH: 105</h6></li>
                              <li><h6 style="
    color: #005496;
">DYPR: 4.3</h6></li>
                              <li><h6 style="
    color: #005496;
">PASS: 215</h6></li>
                            </ul>
                          </div>
                        </div>
                      </div>
                      <div class="py-1">
                        <table class="table first-table-border">
                          <thead class="custom-head-txt">
                            <tr style="
                                border-top: 1px solid #000000;
                                border-bottom: 1px solid #000000;
                              ">
                              <th class="head-red-text ps-2" style="border-right: 1px solid #000000" scope="col">
                                SITE/FOE
                              </th>
                              <th class="head-red-text text-center" style="border-right: 1px solid #000000" scope="col">
                                DATE
                              </th>
                              <th class="head-red-text text-center" style="border-right: 1px solid #000000" scope="col">
                                SU
                              </th>
                              <th class="head-red-text text-center" scope="col" colspan="2">
                                PF-PA
                              </th>
                              <th class="head-red-text text-center" scope="col">
                                LINE
                              </th>
                              <th class="head-red-text text-center" scope="col">
                                ROLE
                              </th>
                              <th class="head-red-text text-center" style="border-left: 1px solid #000000" scope="col">
                                OU RESULTS
                              </th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #005496;
    color: white;
">
                              atNY Jets • M
                              </th>
                              <td class="text-black-sm score">9/10</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #005496;
    color: white;
">
                                SITE/ FOE
                              </th>
                              <td class="text-black-sm">DATE</td>
                              <td class="text-black-sm-noborder" colspan="4">
                                ATS SERIES
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                                GAME NO. MRT
                              </td>
                              
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #005496;
    color: white;
">
                              atNY Jets • M
                              </th>
                              <td class="text-black-sm score">9/11</td>
                              <td class="text-black-sm-borderl ps-1"></td>
                          
                              <td class="text-black-sm-borderl" colspan="2"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #005496;
    color: white;
">
                              LAS VEGAS
                              </th>
                              <td class="text-black-sm score">9/17</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">
                              
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #005496;
    color: white;
">
                              atWashington
                              </th>
                              <td class="text-black-sm score">9/24</td>
                              <td colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">6-2 ATS Game 3</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #005496;
    color: white;
">
                              MIAMI •
                              </th>
                              <td class="text-black-sm score">10/1</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">0-3 L3</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">1-9 oU Game 4</td>
                              <td class="text-black-sm-borderl" colspan="2"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #005496;
    color: white;
">
                              n JACKSONVILLE *
                              </th>
                              <td class="text-black-sm score">10/8</td>
                              <td colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">4-1 ATS Game 5</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #005496;
    color: white;
">
                              NY GIANTS
                              </th>
                              <td class="text-black-sm score">10/15</td>
                              <td class="text-black-sm ps-1" colspan="4">
                            
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #005496;
    color: white;
">
                              atNew England •
                              </th>
                              <td class="text-black-sm score">10/22</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              4-0 L4
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">0-4 ATS Game 7</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #005496;
    color: white;
">
                              TAMPA BAY T
                              </th>
                              <td class="text-black-sm score">10/26</td>
                              <td style="border-right: 1px solid #000000" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              1-6 ATS Game 8
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #005496;
    color: white;
">
                              atCincinnati
                              </th>
                              <td class="text-black-sm score">11/5</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">
                              0-3 L3
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              6-1 Ou Game 9
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #005496;
    color: white;
">
                              DENVER M
                              </th>
                              <td class="text-black-sm score">11/13</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">4-0 L4</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              6-0 Ou Game 10
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #005496;
    color: white;
">
                              NY JETS •
                              </th>
                              <td class="text-black-sm score">11/19</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">5-1 ATS Game 11</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #005496;
    color: white;
">
                              atPhiladelphia
                              </th>
                              <td class="text-black-sm score">11/26</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              1-5 oU Game 12
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #005496;
    color: white;
">
                              OPEN DATE
                              </th>
                              <td class="text-black-sm score">12/3</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #005496;
    color: white;
">
                              atKansas City
                              </th>
                              <td class="text-black-sm score">12/10</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              1-4 ATS Game 13
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #005496;
    color: white;
">
                              DALLAS
                              </th>
                              <td class="text-black-sm score">12/17</td>
                              <td class="text-black-sm ps-1" colspan="4">
                               
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                               
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #005496;
    color: white;
">
                              atLA Chargers S
                              </th>
                              <td class="text-black-sm score">12/23</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              1-3 L4
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              4-1 ATS Game 15
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #005496;
    color: white;
">
                              NEW ENGLAND •
                              </th>
                              <td class="text-black-sm score">12/31</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              ^4-0 L4
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              4-1 ATS Game 16
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #005496;
    color: white;
">
                              atMiami •
                              </th>
                              <td class="text-black-sm score">1/7</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              ^0-3 L3
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                    <div class="col-md-6 cardinals-col pt-4 px-0">
                      <div class="box-red-top">
                        <h6>BILLS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                        <h6>HOME: 6-2 • AWAY: 5-3 • FAVS: 9-5 • DOGS: 2-0</h6>
                      </div>

                      <div class="row pt-4">
                        <div class="col-md-4 helmet-img-helmet">
                          <img src="{{ asset('img/helmets/BUFFALO BILLS.png') }}" class="img-fluid d-block mx-auto" alt="Image">
                        </div>
                        <div class="col-md-8 pb-4 team-game-tendencies">
                          <div class="box-red-cardinals-top" style="
    background-color: #005496;
    color: white;
">
                            <h6 class="text-center cardinal-heading-text" style="
    color: white;
">
                              BILLS Q1 TENDENCIES
                            </h6>
                          </div>
                          <div class="row py-2 team-game-scoring">
                            <div class="col-md-9 pe-0 team-game-loss">
                              <ul class="list-unstyled">
                                <li>
                                  <h6 class="cardinal-score">11-3 vs 500+</h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">
                                    9-3 home games
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">
                                    9-2 vs foe off win
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">
                                   3-11 oU away
                                  </h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-3 px-0 team-game-score">
                              <ul class="list-unstyled">
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                              </ul>
                            </div>
                          </div>
                        </div>
                        <div class="box-red-cardinals-bottom" style="
    background-color: #005496;
">
                          <h6 class="text-center cardinal-heading-text" style="
    color: white;
">
                            BILLS ATS RESULTS VS ALL FOES SINCE 2019
                          </h6>
                        </div>
                        <div class="row pt-2 pb-4 px-3 team-game-results">
                          <div class="col-md-4 team-game-3">
                            <div class="row">
                              <div class="col-md-6 pe-0 team-game-home">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">Home</h6></li>
                                  <li><h6 class="cardinal-score">H Fav</h6></li>
                                  <li><h6 class="cardinal-score">H Dog</h6></li>
                                  <li>
                                    <h6 class="cardinal-score">H Conf</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-6 pe-0 team-game-tallies" style="border-right: 1px solid #000000">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">19-17</h6></li>
                                  <li><h6 class="cardinal-score">16-14</h6></li>
                                  <li><h6 class="cardinal-score">3-3</h6></li>
                                  <li><h6 class="cardinal-score">14-13</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-4 team-game-3">
                            <div class="row">
                              <div class="col-md-6 pe-0 team-game-home">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">Away</h6></li>
                                  <li><h6 class="cardinal-score">A Fav</h6></li>
                                  <li><h6 class="cardinal-score">A Dog</h6></li>
                                  <li>
                                    <h6 class="cardinal-score">A Conf</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-6 pe-0 team-game-tallies">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">19-14</h6></li>
                                  <li><h6 class="cardinal-score">12-9</h6></li>
                                  <li><h6 class="cardinal-score">7-5</h6></li>
                                  <li><h6 class="cardinal-score">13-12</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-4 team-game-3" style="border-left: 1px solid #000000">
                            <div class="row">
                              <div class="col-md-9 ps-1 pe-0 team-game-home-away">
                                <ul class="list-unstyled">
                                  <li>
                                    <h6 class="cardinal-score">H off Away</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">2nd BB Home</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">Aw off Home</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">2nd BB Away</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-3 p-0 team-game-away-tallies">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">9-11</h6></li>
                                  <li><h6 class="cardinal-score">8-5</h6></li>
                                  <li><h6 class="cardinal-score">12-10</h6></li>
                                  <li><h6 class="cardinal-score">5-4</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="box-red-bottom">
                          <h6 class="heading-text-white text-center">
                          BILLS DIVISION DATA SINCE 2019
                          </h6>
                          <div class="row">
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled" style="border-right: 1px solid #ffffff">
                                <li>
                                  <h6 class="ps-2">
                                    H Favs<span class="ms-3">4-6</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    H Dogs<span class="ms-3">2-1</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    H vRvg<span class="ms-3">2-3</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled">
                                <li>
                                  <h6 class="ps-2">
                                    A Favs <span class="ms-3">5-4</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    A Dogs<span class="ms-3">2-1</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    A wRvg<span class="ms-3">2-1</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled" style="border-left: 1px solid #ffffff">
                                <li>
                                  <h6 class="ps-2">
                                    Before Div<span class="ms-1">12-10</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    2nd BB Div<span class="ms-2">2-6</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    After Div<span class="ms-2">9-16</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="row">
                    <div class="col-md-6 cardinals-table col-sm-12 pt-4 px-1">
                      <div class="box-grey-top" style="
    border: 1px solid #005778;
">
                        <div class="row">
                          <div class="col-md-3 ps-1 pe-0 team-scoring">
                            <ul class="list-unstyled">
                              <li><h6 style="
    color: #005778;
">RUSH: 96</h6></li>
                              <li><h6 style="
    color: #005778;
">OYPR: 4.2</h6></li>
                              <li><h6 style="
    color: #005778;
">PASS: 261</h6></li>
                            </ul>
                          </div>
                          <div class="col-md-6 px-0 py-1 team-versus">
                            <h6>
                              <strong style="
    color: #005778;
">MIAMI DOLPHINS • AFC EAST</strong>
                            </h6>
                            <h6>
                              <small style="
    color: #005778;
">2022 • 9-8 | 2nd • 2023 Win Total: 9.5</small>
                            </h6>
                          </div>
                          <div class="col-md-3 pe-1 ps-0 team-scoring">
                            <ul class="list-unstyled">
                              <li><h6 style="
    color: #005778;
">RUSH: 103</h6></li>
                              <li><h6 style="
    color: #005778;
">DYPR: 4.1</h6></li>
                              <li><h6 style="
    color: #005778;
">PASS: 239</h6></li>
                            </ul>
                          </div>
                        </div>
                      </div>
                      <div class="py-1">
                        <table class="table first-table-border">
                          <thead class="custom-head-txt">
                            <tr style="
                                border-top: 1px solid #000000;
                                border-bottom: 1px solid #000000;
                              ">
                              <th class="head-red-text ps-2" style="background-color: #005778;border-right: 1px solid #000000" scope="col">
                                SITE/FOE
                              </th>
                              <th class="head-red-text text-center" style="background-color: #005778;border-right: 1px solid #000000" scope="col">
                                DATE
                              </th>
                              <th class="head-red-text text-center" style="background-color: #005778;border-right: 1px solid #000000" scope="col">
                                SU
                              </th>
                              <th class="head-red-text text-center" scope="col" colspan="2" style="
    background-color: #005778;
">
                                PF-PA
                              </th>
                              <th class="head-red-text text-center" scope="col" style="
    background-color: #005778;
">
                                LINE
                              </th>
                              <th class="head-red-text text-center" scope="col" style="
    background-color: #005778;
">
                                ROLE
                              </th>
                              <th class="head-red-text text-center" style="background-color: #005778;border-left: 1px solid #000000" scope="col">
                                OU RESULTS
                              </th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #F58220;
    color: white;
">
                              atLA Chargers
                              </th>
                              <td class="text-black-sm score">9/10</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #F58220;
    color: white;
">
                                SITE/ FOE
                              </th>
                              <td class="text-black-sm">DATE</td>
                              <td class="text-black-sm-noborder" colspan="4">
                                ATS SERIES
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                                GAME NO. MRT
                              </td>
                              
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #F58220;
    color: white;
">
                              atLA Chargers
                              </th>
                              <td class="text-black-sm score">9/10</td>
                              <td class="text-black-sm-borderl ps-1"></td>
                              <td colspan="3"></td>
                              <td class="text-black-sm-borderl" colspan="2">8-2 ATS Game 1</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #F58220;
    color: white;
">
                              atNew England •
                              </th>
                              <td class="text-black-sm score">9/17</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">
                              5-0 L5 / 3-7 A
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">2-7 SU Game 2</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #F58220;
    color: white;
">
                              DENVER
                              </th>
                              <td class="text-black-sm score">9/24</td>
                              <td colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #F58220;
    color: white;
">
                              atBuffalo •
                              </th>
                              <td class="text-black-sm score">10/1</td>
                              <td class="text-black-sm-borderl" colspan="3">3-0 L3</td>
                              <td>  </td>
                              <td class="text-black-sm-borderl" colspan="2">0-5 ATS Game 4</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #F58220;
    color: white;
">
                              NY GIANTS
                              </th>
                              <td class="text-black-sm score">10/8</td>
                              <td colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #F58220;
    color: white;
">
                              CAROLINA
                              </th>
                              <td class="text-black-sm score">10/15</td>
                              <td class="text-black-sm ps-1" colspan="4">
                                
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">5-1 ATS Game 6</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #F58220;
    color: white;
">
                              atPhiladelphia
                              </th>
                              <td class="text-black-sm score">10/22</td>
                              <td class="text-black-sm ps-1" colspan="4">
                                
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #F58220;
    color: white;
">
                              NEW ENGLAND •
                              </th>
                              <td class="text-black-sm score">10/29</td>
                              <td style="border-right: 1px solid #000000" colspan="4" class="text-black-sm-borderl ps-1">^5-0 L5 / 8-2 H</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              7-1 Ou Game 8
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #F58220;
    color: white;
">
                              n Kansas City *
                              </th>
                              <td class="text-black-sm score">11/5</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">
                               
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              4-1 ATS Game 9
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #F58220;
    color: white;
">
                              OPEN DATE
                              </th>
                              <td class="text-black-sm score">11/12</td>
                              <td colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                                
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #F58220;
    color: white;
    background-color: #F58220;
    color: white;
">
                              LAS VEGAS
                              </th>
                              <td class="text-black-sm score">11/19</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #F58220;
    color: white;
">
                              atNY Jets • F
                              </th>
                              <td class="text-black-sm score">11/24</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              8-2 L10
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              4-1 ATS Game 11
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #F58220;
    color: white;
">
                              atWashington
                              </th>
                              <td class="text-black-sm score">12/3</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              5-1 ATS Game 12
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #F58220;
    color: white;
">
                              TENNESSEE M
                              </th>
                              <td class="text-black-sm score">12/11</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              6-1 ATS Game 13
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #F58220;
    color: white;
">
                              NY JETS •
                              </th>
                              <td class="text-black-sm score">12/17</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              ^8-2 L10
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              5-1 Ou Game 14
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #F58220;
    color: white;
">
                              DALLAS
                              </th>
                              <td class="text-black-sm score">12/24</td>
                              <td class="text-black-sm ps-1" colspan="4">
                          
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                            
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #F58220;
    color: white;
">
                              atBaltimore
                              </th>
                              <td class="text-black-sm score">12/31</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              2-6 L8
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              4-1 Ou Game 16
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #F58220;
    color: white;
">
                              BUFFALO •
                              </th>
                              <td class="text-black-sm score">1/7</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              ^3-0 L3
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">2-0 ATS Game 17</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                    <div class="col-md-6 cardinals-col col-sm-12 pt-4 px-0">
                      <div class="box-red-top" style="
    background-color: #008E97;
    color: white;
">
                        <h6>DOLPHINS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                        <h6>HOME: 3-6 • AWAY: 4-3 • FAVS: 1-1 • DOGS: 6-8</h6>
                      </div>

                      <div class="row pt-4">
                        <div class="col-md-4 helmet-img-helmet">
                          <img src="{{ asset('img/helmets/MIAMI DOLPHINS.png') }}" class="img-fluid d-block mx-auto" alt="Image">
                        </div>
                        <div class="col-md-8 pb-4 team-game-tendencies">
                          <div class="box-red-cardinals-top" style="
    background-color: #F58220;
">
                            <h6 class="text-center cardinal-heading-text" style="
    color: white;
">
                            DOLPHINS Q1 TENDENCIES
                            </h6>
                          </div>
                          <div class="row py-2 team-game-scoring">
                            <div class="col-md-9 pe-0 team-game-loss">
                              <ul class="list-unstyled">
                                <li>
                                  <h6 class="cardinal-score">
                                  1-8 off non-div fav role
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">
                                  2-10 vs foe off home
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">
                                  2-11 oU vs foe off fav role
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">7-23 oU away off non-div</h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-3 px-0 team-game-score">
                              <ul class="list-unstyled">
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                              </ul>
                            </div>
                          </div>
                        </div>
                        <div class="box-red-cardinals-bottom" style="
    background-color: #F58220;
">
                          <h6 class="text-center cardinal-heading-text" style="
    color: white;
">
                          DOLPHINS ATS RESULTS VS ALL FOES SINCE 2019
                          </h6>
                        </div>
                        <div class="row pt-2 pb-4 px-3 team-game-results">
                          <div class="col-md-4 team-game-3">
                            <div class="row">
                              <div class="col-md-6 pe-0 team-game-home">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">Home</h6></li>
                                  <li><h6 class="cardinal-score">H Fav</h6></li>
                                  <li><h6 class="cardinal-score">H Dog</h6></li>
                                  <li>
                                    <h6 class="cardinal-score">H Conf</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-6 pe-0 team-game-tallies" style="border-right: 1px solid #000000">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">20-12</h6></li>
                                  <li><h6 class="cardinal-score">8-4</h6></li>
                                  <li><h6 class="cardinal-score">12-8</h6></li>
                                  <li><h6 class="cardinal-score">15-9</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-4 team-game-3">
                            <div class="row">
                              <div class="col-md-6 pe-0 team-game-home">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">Away</h6></li>
                                  <li><h6 class="cardinal-score">A Fav</h6></li>
                                  <li><h6 class="cardinal-score">A Dog</h6></li>
                                  <li>
                                    <h6 class="cardinal-score">A Conf</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-6 pe-0 team-game-tallies">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">18-14</h6></li>
                                  <li><h6 class="cardinal-score">4-6</h6></li>
                                  <li><h6 class="cardinal-score">14-8</h6></li>
                                  <li><h6 class="cardinal-score">14-9</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-4 team-game-3" style="border-left: 1px solid #000000">
                            <div class="row">
                              <div class="col-md-9 ps-1 pe-0 team-game-home-away">
                                <ul class="list-unstyled">
                                  <li>
                                    <h6 class="cardinal-score">H off Away</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">2nd BB Home</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">Aw off Home</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">2nd BB Away</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-3 p-0 team-game-away-tallies">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">13-7</h6></li>
                                  <li><h6 class="cardinal-score">6-3</h6></li>
                                  <li><h6 class="cardinal-score">14-6</h6></li>
                                  <li><h6 class="cardinal-score">3-6</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="box-red-bottom" style="
    background-color: #008E97;
">
                          <h6 class="heading-text-white text-center">
                          DOLPHINS DIVISION DATA SINCE 2019
                          </h6>
                          <div class="row">
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled" style="border-right: 1px solid #ffffff">
                                <li>
                                  <h6 class="ps-2">
                                    H Favs<span class="ms-3">3-1</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    H Dogs<span class="ms-3">5-3</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    H vRvg<span class="ms-3">5-2</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled">
                                <li>
                                  <h6 class="ps-2">
                                    A Favs <span class="ms-3">2-2</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    A Dogs<span class="ms-3">7-1</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    A wRvg<span class="ms-3">3-1</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled" style="border-left: 1px solid #ffffff">
                                <li>
                                  <h6 class="ps-2">
                                    Before Div<span class="ms-1">13-9</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    2nd BB Div<span class="ms-2">3-1</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    After Div<span class="ms-2">13-8</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-----------------------------Ninth Table Row End------------------------------->

          <!-----------------------------Tenth Table Row Start------------------------------->
          <div class="tenth_table px-0">
            <div class="container">
              <div class="row">
                <div class="col-md-6">
                  <div class="row">
                    <div class="col-md-6 cardinals-table pt-4 px-1">
                      <div class="box-grey-top" style="
    border: 1px solid #002A5C;
">
                        <div class="row">
                          <div class="col-md-3 ps-1 pe-0 team-scoring">
                            <ul class="list-unstyled">
                              <li><h6 style="color: #002A5C;">RUSH: 107</h6></li>
                              <li><h6 style="
    color: #002A5C;
">OYPR: 4.3</h6></li>
                              <li><h6 style="
    color: #002A5C;
">PASS: 208</h6></li>
                            </ul>
                          </div>
                          <div class="col-md-6 px-0 py-1 team-versus">
                            <h6>
                              <strong style="
    color: #002A5C;
">NEW ENGLAND PATRIOTS • AFC EAST</strong>
                            </h6>
                            <h6>
                              <small style="
    color: #002A5C;
">2022 • 8-9 | 3rd • 2023 Win Total: 7.5</small>
                            </h6>
                          </div>
                          <div class="col-md-3 pe-1 ps-0 team-scoring">
                            <ul class="list-unstyled">
                              <li><h6 style="
    color: #002A5C;
">RUSH: 106</h6></li>
                              <li><h6 style="
    color: #002A5C;
">DYPR: 4.1</h6></li>
                              <li><h6 style="
    color: #002A5C;
">PASS: 217</h6></li>
                            </ul>
                          </div>
                        </div>
                      </div>
                      <div class="py-1">
                        <table class="table first-table-border">
                          <thead class="custom-head-txt">
                            <tr style="
                                border-top: 1px solid #000000;
                                border-bottom: 1px solid #000000;
                              ">
                              <th class="head-red-text ps-2" style="background-color: #B0B7BB;border-right: 1px solid #000000" scope="col">
                                SITE/FOE
                              </th>
                              <th class="head-red-text text-center" style="background-color: #B0B7BB;border-right: 1px solid #000000" scope="col">
                                DATE
                              </th>
                              <th class="head-red-text text-center" style="background-color: #B0B7BB;border-right: 1px solid #000000" scope="col">
                                SU
                              </th>
                              <th class="head-red-text text-center" scope="col" colspan="2" style="
    background-color: #B0B7BB;
">
                                PF-PA
                              </th>
                              <th class="head-red-text text-center" scope="col" style="
    background-color: #B0B7BB;
">
                                LINE
                              </th>
                              <th class="head-red-text text-center" scope="col" style="
    background-color: #B0B7BB;
">
                                ROLE
                              </th>
                              <th class="head-red-text text-center" style="background-color: #B0B7BB;border-left: 1px solid #000000" scope="col">
                                OU RESULTS
                              </th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #DA2128;
    color: white;
">
                              PHILADELPHIA
                              </th>
                              <td class="text-black-sm score">9/10</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #DA2128;
    color: white;
">
                                SITE/ FOE
                              </th>
                              <td class="text-black-sm">DATE</td>
                              <td class="text-black-sm-noborder" colspan="4">
                                ATS SERIES
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                                GAME NO. MRT
                              </td>
                              
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #DA2128;
    color: white;
">
                              PHILADELPHIA
                              </th>
                              <td class="text-black-sm score">9/10</td>
                              <td class="text-black-sm-borderl ps-1">4-0 L4</td>
                              <td colspan="3"></td>
                              <td class="text-black-sm-borderl" colspan="2">0-5 oU Game 1</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #DA2128;
    color: white;
">
                              MIAMI •
                              </th>
                              <td class="text-black-sm score">9/17</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">
                              0-5 L5 / 7-3 H
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">6-2 ATS Game 2</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #DA2128;
    color: white;
">
                              atNY Jets •
                              </th>
                              <td class="text-black-sm score">9/24</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">5-0 L5</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">1-5 ATS Game 3</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #DA2128;
    color: white;
">
                              atDallas
                              </th>
                              <td class="text-black-sm score">10/1</td>
                              <td></td>
                              <td colspan="3"></td>
                              <td class="text-black-sm-borderl" colspan="2">1-4 oU Game 4</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #DA2128;
    color: white;
">
                              NEW ORLEANS
                              </th>
                              <td class="text-black-sm score">10/8</td>
                              <td colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #DA2128;
    color: white;
">
                              atLas Vegas
                              </th>
                              <td class="text-black-sm score">10/15</td>
                              <td class="text-black-sm ps-1" colspan="4">
                                
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">9-2 Ou Game 6</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #DA2128;
    color: white;
">
                              BUFFALO •
                              </th>
                              <td class="text-black-sm score">10/22</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              0-4 L4
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">7-1 ATS Game 7</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #DA2128;
    color: white;
">
                              atMiami •
                              </th>
                              <td class="text-black-sm score">10/29</td>
                              <td class="text-black-sm-borderl ps-1" style="border-right: 1px solid #000000" colspan="4">^0-5 L5 / 2-8 A</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              10-1 ATS Game 8
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #DA2128;
    color: white;
">
                              WASHINGTON
                              </th>
                              <td class="text-black-sm score">11/5</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">
                          
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              5-1 ATS Game 9
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #DA2128;
    color: white;
">
                              n INDIANAPOLIS *
                              </th>
                              <td class="text-black-sm score">11/12</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">4-0 L4H</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              1-7 oU Game 10
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #DA2128;
    color: white;
">
                              OPEN DATE
                              </th>
                              <td class="text-black-sm score">11/19</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #DA2128;
    color: white;
">
                              atNY Giants
                              </th>
                              <td class="text-black-sm score">11/26</td>
                              <td class="text-black-sm ps-1" colspan="4">
                                1-3 L4
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              1-4 oU Game 11
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #DA2128;
    color: white;
">
                              LA CHARGERS
                              </th>
                              <td class="text-black-sm score">12/3</td>
                              <td class="text-black-sm ps-1" colspan="4">5-0 L5</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                           
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #DA2128;
    color: white;
">
                              atPittsburgh T
                              </th>
                              <td class="text-black-sm score">12/7</td>
                              <td class="text-black-sm ps-1" colspan="4">4-1-3 L8</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                               
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #DA2128;
    color: white;
">
                              KANSAS CITY M
                              </th>
                              <td class="text-black-sm score">12/18</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              1-4 L5
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              1-4 ATS Game 14
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #DA2128;
    color: white;
">
                              atDenver
                              </th>
                              <td class="text-black-sm score">12/24</td>
                              <td class="text-black-sm ps-1" colspan="4">
                               
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              1-4 ATS Game 15
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #DA2128;
    color: white;
">
                              atBuffalo •
                              </th>
                              <td class="text-black-sm score">12/31</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              ^0-4 L4
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              4-0 Ou Game 16
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #DA2128;
    color: white;
">
                              NY JETS •
                              </th>
                              <td class="text-black-sm score">1/7</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              ^5-0 L5
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">0-2 ATS Game 17</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                    <div class="col-md-6 cardinals-col pt-4 px-0">
                      <div class="box-red-top" style="background-color: #002A5C;">
                        <h6>PATRIOTS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                        <h6>HOME: 4-4 • AWAY: 3-4 • FAVS: 5-4 • DOGS: 2-4</h6>
                      </div>

                      <div class="row pt-4">
                        <div class="col-md-4 helmet-img-helmet">
                          <img src="{{ asset('img/helmets/NEW ENGLAND PATRIOTS.png') }}" class="img-fluid d-block mx-auto" alt="Image">
                        </div>
                        <div class="col-md-8 pb-4 team-game-tendencies">
                          <div class="box-red-cardinals-top">
                            <h6 class="text-center cardinal-heading-text" style="
    color: #002A5C;
">
                            PATRIOTS Q1 TENDENCIES
                            </h6>
                          </div>
                          <div class="row py-2 team-game-scoring">
                            <div class="col-md-9 pe-0 team-game-loss">
                              <ul class="list-unstyled">
                                <li>
                                  <h6 class="cardinal-score">
                                  5-0 -500 W-L
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">
                                  6-1 off Su loss
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">
                                  1-7 off DD Su win
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">1-6 oU w/ rvng ( &amp; vs div )</h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-3 px-0 team-game-score">
                              <ul class="list-unstyled">
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                              </ul>
                            </div>
                          </div>
                        </div>
                        <div class="box-red-cardinals-bottom">
                          <h6 class="text-center cardinal-heading-text" style="
    color: #002A5C;
">
                          PATRIOTS ATS RESULTS VS ALL FOES SINCE 2019
                          </h6>
                        </div>
                        <div class="row pt-2 pb-4 px-3 team-game-results">
                          <div class="col-md-4 team-game-3">
                            <div class="row">
                              <div class="col-md-6 pe-0 team-game-home">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">Home</h6></li>
                                  <li><h6 class="cardinal-score">H Fav</h6></li>
                                  <li><h6 class="cardinal-score">H Dog</h6></li>
                                  <li>
                                    <h6 class="cardinal-score">H Conf</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-6 pe-0 team-game-tallies" style="border-right: 1px solid #000000">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">14-19</h6></li>
                                  <li><h6 class="cardinal-score">11-13</h6></li>
                                  <li><h6 class="cardinal-score">3-6</h6></li>
                                  <li><h6 class="cardinal-score">12-13</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-4 team-game-3">
                            <div class="row">
                              <div class="col-md-6 pe-0 team-game-home">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">Away</h6></li>
                                  <li><h6 class="cardinal-score">A Fav</h6></li>
                                  <li><h6 class="cardinal-score">A Dog</h6></li>
                                  <li>
                                    <h6 class="cardinal-score">A Conf</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-6 pe-0 team-game-tallies">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">21-12</h6></li>
                                  <li><h6 class="cardinal-score">11-7</h6></li>
                                  <li><h6 class="cardinal-score">10-5</h6></li>
                                  <li><h6 class="cardinal-score">14-10</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-4 team-game-3" style="border-left: 1px solid #000000">
                            <div class="row">
                              <div class="col-md-9 ps-1 pe-0 team-game-home-away">
                                <ul class="list-unstyled">
                                  <li>
                                    <h6 class="cardinal-score">H off Away</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">2nd BB Home</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">Aw off Home</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">2nd BB Away</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-3 p-0 team-game-away-tallies">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">7-11</h6></li>
                                  <li><h6 class="cardinal-score">5-7</h6></li>
                                  <li><h6 class="cardinal-score">12-7</h6></li>
                                  <li><h6 class="cardinal-score">9-3</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="box-red-bottom" style="
    background-color: #002A5C;
">
                          <h6 class="heading-text-white text-center">
                          PATRIOTS DIVISION DATA SINCE 2019
                          </h6>
                          <div class="row">
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled" style="border-right: 1px solid #ffffff">
                                <li>
                                  <h6 class="ps-2">
                                    H Favs<span class="ms-3">4-7</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    H Dogs<span class="ms-3">1-1</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    H vRvg<span class="ms-3">2-2</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled">
                                <li>
                                  <h6 class="ps-2">
                                    A Favs <span class="ms-3">6-3</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    A Dogs<span class="ms-3">3-0</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    A wRvg<span class="ms-3">3-0</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled" style="border-left: 1px solid #ffffff">
                                <li>
                                  <h6 class="ps-2">
                                    Before Div<span class="ms-1">14-9</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    2nd BB Div<span class="ms-2">3-5</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    After Div<span class="ms-2">11-11</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="row">
                    <div class="col-md-6 cardinals-table col-sm-12 pt-4 px-1">
                      <div class="box-grey-top" style="
    border: 1px solid #0D6953;
">
                        <div class="row">
                          <div class="col-md-3 ps-1 pe-0 team-scoring">
                            <ul class="list-unstyled">
                              <li><h6 style="
    color: #0D6953;
">RUSH: 99</h6></li>
                              <li><h6 style="
    color: #0D6953;
">OYPR: 4.2</h6></li>
                              <li><h6 style="
    color: #0D6953;
">PASS:  219</h6></li>
                            </ul>
                          </div>
                          <div class="col-md-6 px-0 py-1 team-versus">
                            <h6>
                              <strong style="
    color: #0D6953;
">NEW YORK JETS • AFC EAST</strong>
                            </h6>
                            <h6>
                              <small style="
    color: #0D6953;
">2022 • 7-10 | 4th • 2023 Win Total: 9.5</small>
                            </h6>
                          </div>
                          <div class="col-md-3 pe-1 ps-0 team-scoring">
                            <ul class="list-unstyled">
                              <li><h6 style="
    color: #0D6953;
">RUSH: 122</h6></li>
                              <li><h6 style="
    color: #0D6953;
">DYPR: 4.2</h6></li>
                              <li><h6 style="
    color: #0D6953;
">PASS: 189</h6></li>
                            </ul>
                          </div>
                        </div>
                      </div>
                      <div class="py-1">
                        <table class="table first-table-border">
                          <thead class="custom-head-txt">
                            <tr style="
                                border-top: 1px solid #000000;
                                border-bottom: 1px solid #000000;
                              ">
                              <th class="head-red-text ps-2" style="color: #0D6953;background-color: white;border-right: 1px solid #000000" scope="col">
                                SITE/FOE
                              </th>
                              <th class="head-red-text text-center" style="color: #0D6953;background-color: white;border-right: 1px solid #000000" scope="col">
                                DATE
                              </th>
                              <th class="head-red-text text-center" style="color: #0D6953;background-color: white;border-right: 1px solid #000000" scope="col">
                                SU
                              </th>
                              <th class="head-red-text text-center" scope="col" colspan="2" style="
    color: #0D6953;
    background-color: white;
">
                                PF-PA
                              </th>
                              <th class="head-red-text text-center" scope="col" style="
    color: #0D6953;
    background-color: white;
">
                                LINE
                              </th>
                              <th class="head-red-text text-center" scope="col" style="
    color: #0D6953;
    background-color: white;
">
                                ROLE
                              </th>
                              <th class="head-red-text text-center" style="color: #0D6953;background-color: white;border-left: 1px solid #000000" scope="col">
                                OU RESULTS
                              </th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    color: white;
    background-color: #0D6953;
">
                              BUFFALO • M
                              </th>
                              <td class="text-black-sm score">9/10</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: white;
    background-color: #0D6953;
">
                                SITE/ FOE
                              </th>
                              <td class="text-black-sm">DATE</td>
                              <td class="text-black-sm-noborder" colspan="4">
                                ATS SERIES
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                                GAME NO. MRT
                              </td>
                              
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    color: white;
    background-color: #0D6953;
">
                              BUFFALO • M
                              </th>
                              <td class="text-black-sm score">9/11</td>
                              <td class="text-black-sm-borderl ps-1"></td>
                              <td colspan="3"></td>
                              <td class="text-black-sm-borderl" colspan="2">0-4 ATS Game 1</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: white;
    background-color: #0D6953;
">
                              atDallas
                              </th>
                              <td class="text-black-sm score">9/17</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">
                              
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">1-5 ATS Game 2</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: white;
    background-color: #0D6953;
">
                              NEW ENGLAND •
                              </th>
                              <td class="text-black-sm score">9/24</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">0-5 L5</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    color: white;
    background-color: #0D6953;
">
                              KANSAS CITY
                              </th>
                              <td class="text-black-sm score">10/1</td>
                              <td class="text-black-sm-borderl" colspan="3">1-3 L4</td>
                            
                              <td class="text-black-sm-borderl" colspan="2"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: white;
    background-color: #0D6953;
">
                              atDenver
                              </th>
                              <td class="text-black-sm score">10/8</td>
                              <td colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">4-1 Ou Game 5</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    color: white;
    background-color: #0D6953;
">
                              PHILADELPHIA
                              </th>
                              <td class="text-black-sm score">10/15</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              0-3 L3
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    color: white;
    background-color: #0D6953;
">
                              OPEN DATE
                              </th>
                              <td class="text-black-sm score">10/22</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: white;
    background-color: #0D6953;
">
                              atNY Giants
                              </th>
                              <td class="text-black-sm score">10/29</td>
                              <td style="border-right: 1px solid #000000" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              0-5 ATS Game 8
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    color: white;
    background-color: #0D6953;
">
                              LA CHARGERS M
                              </th>
                              <td class="text-black-sm score">11/6</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">
                              
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                               
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: white;
    background-color: #0D6953;
">
                              atLas Vegas
                              </th>
                              <td class="text-black-sm score">11/12</td>
                              <td colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                                
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    color: white;
    background-color: #0D6953;
">
                              atBuffalo •
                              </th>
                              <td class="text-black-sm score">11/19</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">1-4 oU Game 11</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: white;
    background-color: #0D6953;
">
                              MIAMI • F
                              </th>
                              <td class="text-black-sm score">11/24</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              2-8 L10
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              6-1 Ou Game 12
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    color: white;
    background-color: #0D6953;
">
                              ATLANTA
                              </th>
                              <td class="text-black-sm score">12/3</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              0-4 oU Game 13
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: white;
    background-color: #0D6953;
">
                              HOUSTON
                              </th>
                              <td class="text-black-sm score">12/10</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                            
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: white;
    background-color: #0D6953;
">
                              atMiami •
                              </th>
                              <td class="text-black-sm score">12/17</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              ^2-8 L10
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    color: white;
    background-color: #0D6953;
">
                              WASHINGTON 
                              </th>
                              <td class="text-black-sm score">12/24</td>
                              <td class="text-black-sm ps-1" colspan="4">
                                
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                                
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    color: white;
    background-color: #0D6953;
">
                              atCleveland T
                              </th>
                              <td class="text-black-sm score">12/28</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              6-2 L8 / 3-1 L4A
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                                
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: white;
    background-color: #0D6953;
">
                              atNew England •
                              </th>
                              <td class="text-black-sm score">1/7</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              ^0-5 L5
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">0-2 ATS Game 17</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                    <div class="col-md-6 cardinals-col col-sm-12 pt-4 px-0">
                      <div class="box-red-top" style="
    color: white;
    background-color: #0D6953;
">
                        <h6>NY JETS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                        <h6>HOME: 1-7 • AWAY: 3-5 • FAVS: 0-2 • DOGS: 4-10</h6>
                      </div>

                      <div class="row pt-4">
                        <div class="col-md-4 helmet-img-helmet">
                          <img src="{{ asset('img/helmets/NEW YORK JETS.png') }}" class="img-fluid d-block mx-auto" alt="Image">
                        </div>
                        <div class="col-md-8 pb-4 team-game-tendencies">
                          <div class="box-red-cardinals-top" style="
    background-color: white;
    border: 1px solid #0D6953;
">
                            <h6 class="text-center cardinal-heading-text" style="
    color: #0D6953;
">
                            NY JETS Q1 TENDENCIES
                            </h6>
                          </div>
                          <div class="row py-2 team-game-scoring">
                            <div class="col-md-9 pe-0 team-game-loss">
                              <ul class="list-unstyled">
                                <li>
                                  <h6 class="cardinal-score">
                                  8-2 500+ vs foe off div
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">
                                  1-12 vs foe off non-div
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">
                                  2-12 vs foe off fav role
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">4-14 off div vs non-div</h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-3 px-0 team-game-score">
                              <ul class="list-unstyled">
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                              </ul>
                            </div>
                          </div>
                        </div>
                        <div class="box-red-cardinals-bottom" style="
    background-color: white;
    border: 1px solid #0D6953;
">
                          <h6 class="text-center cardinal-heading-text" style="
    color: #0D6953;
">
                          NY JETS ATS RESULTS VS ALL FOES SINCE 2019
                          </h6>
                        </div>
                        <div class="row pt-2 pb-4 px-3 team-game-results">
                          <div class="col-md-4 team-game-3">
                            <div class="row">
                              <div class="col-md-6 pe-0 team-game-home">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">Home</h6></li>
                                  <li><h6 class="cardinal-score">H Fav</h6></li>
                                  <li><h6 class="cardinal-score">H Dog</h6></li>
                                  <li>
                                    <h6 class="cardinal-score">H Conf</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-6 pe-0 team-game-tallies" style="border-right: 1px solid #000000">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">15-18</h6></li>
                                  <li><h6 class="cardinal-score">2-5</h6></li>
                                  <li><h6 class="cardinal-score">13-13</h6></li>
                                  <li><h6 class="cardinal-score">11-13</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-4 team-game-3">
                            <div class="row">
                              <div class="col-md-6 pe-0 team-game-home">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">Away</h6></li>
                                  <li><h6 class="cardinal-score">A Fav</h6></li>
                                  <li><h6 class="cardinal-score">A Dog</h6></li>
                                  <li>
                                    <h6 class="cardinal-score">A Conf</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-6 pe-0 team-game-tallies">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">12-20</h6></li>
                                  <li><h6 class="cardinal-score">2-3</h6></li>
                                  <li><h6 class="cardinal-score">10-17</h6></li>
                                  <li><h6 class="cardinal-score">9-15</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-4 team-game-3" style="border-left: 1px solid #000000">
                            <div class="row">
                              <div class="col-md-9 ps-1 pe-0 team-game-home-away">
                                <ul class="list-unstyled">
                                  <li>
                                    <h6 class="cardinal-score">H off Away</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">2nd BB Home</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">Aw off Home</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">2nd BB Away</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-3 p-0 team-game-away-tallies">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">12-10</h6></li>
                                  <li><h6 class="cardinal-score">3-6</h6></li>
                                  <li><h6 class="cardinal-score">9-14</h6></li>
                                  <li><h6 class="cardinal-score">3-3</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="box-red-bottom" style="
    color: white;
    background-color: #0D6953;
">
                          <h6 class="heading-text-white text-center">
                          NY JETS DIVISION DATA SINCE 2019
                          </h6>
                          <div class="row">
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled" style="border-right: 1px solid #ffffff">
                                <li>
                                  <h6 class="ps-2">
                                    H Favs <span class="ms-3">0-2</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    H Dogs<span class="ms-3">4-6</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    H vRvg<span class="ms-3">4-7</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled">
                                <li>
                                  <h6 class="ps-2">
                                    A Favs <span class="ms-3">1-1</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    A Dogs<span class="ms-3">3-7</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    A wRvg<span class="ms-3">3-5</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled" style="border-left: 1px solid #ffffff">
                                <li>
                                  <h6 class="ps-2">
                                    Before Div<span class="ms-1">8-14</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    2nd BB Div<span class="ms-2">2-2</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    After Div<span class="ms-2">10-10</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-----------------------------Tenth Table Row End------------------------------->

          <!-----------------------------Eleventh Table Row Start------------------------------->
          <div class="eleventh_table px-0">
            <div class="container">
              <div class="row">
                <div class="col-md-6">
                  <div class="row">
                    <div class="col-md-6 cardinals-table pt-4 px-1">
                      <div class="box-grey-top" style="
    border: 1px solid #2C2D8B;
">
                        <div class="row">
                          <div class="col-md-3 ps-1 pe-0 team-scoring">
                            <ul class="list-unstyled">
                              <li><h6 style="
    color: #2C2D8B;
">RUSH: 160</h6></li>
                              <li><h6 style="
    color: #2C2D8B;
">OYPR: 5.1</h6></li>
                              <li><h6 style="
    color: #2C2D8B;
">PASS: 181</h6></li>
                            </ul>
                          </div>
                          <div class="col-md-6 px-0 py-1 team-versus">
                            <h6>
                              <strong style="
    color: #2C2D8B;
">BALTIMORE RAVENS • AFC NORTH</strong>
                            </h6>
                            <h6>
                              <small style="
    color: #2C2D8B;
">2022 • 10-7 | 2nd • Win Total: 8.5</small>
                            </h6>
                          </div>
                          <div class="col-md-3 pe-1 ps-0 team-scoring">
                            <ul class="list-unstyled">
                              <li><h6 style="
    color: #2C2D8B;
">RUSH: 90</h6></li>
                              <li><h6 style="
    color: #2C2D8B;
">DYPR: 3.8</h6></li>
                              <li><h6 style="
    color: #2C2D8B;
">PASS: 229</h6></li>
                            </ul>
                          </div>
                        </div>
                      </div>
                      <div class="py-1">
                        <table class="table first-table-border">
                          <thead class="custom-head-txt">
                            <tr style="
                                border-top: 1px solid #000000;
                                border-bottom: 1px solid #000000;
                              ">
                              <th class="head-red-text ps-2" style="border-right: 1px solid #000000;background-color: #9F792C;" scope="col">
                                SITE/FOE
                              </th>
                              <th class="head-red-text text-center" style="background-color: #9F792C;border-right: 1px solid #000000" scope="col">
                                DATE
                              </th>
                              <th class="head-red-text text-center" style="background-color: #9F792C;border-right: 1px solid #000000" scope="col">
                                SU
                              </th>
                              <th class="head-red-text text-center" scope="col" colspan="2" style="
    background-color: #9F792C;
">
                                PF-PA
                              </th>
                              <th class="head-red-text text-center" scope="col" style="
    background-color: #9F792C;
">
                                LINE
                              </th>
                              <th class="head-red-text text-center" scope="col" style="
    background-color: #9F792C;
">
                                ROLE
                              </th>
                              <th class="head-red-text text-center" style="background-color: #9F792C;border-left: 1px solid #000000" scope="col">
                                OU RESULTS
                              </th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #2C2D8B;
    color: white;
">
                              HOUSTON
                              </th>
                              <td class="text-black-sm score">9/10</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #2C2D8B;
    color: white;
">
                                SITE/ FOE
                              </th>
                              <td class="text-black-sm">DATE</td>
                              <td class="text-black-sm-noborder" colspan="4">
                                ATS SERIES
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                                GAME NO. MRT
                              </td>
                              
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #2C2D8B;
    color: white;
">
                              HOUSTON
                              </th>
                              <td class="text-black-sm score">9/10</td>
                              <td class="text-black-sm-borderl ps-1"></td>
                              <td colspan="3"></td>
                              <td class="text-black-sm-borderl" colspan="2"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #2C2D8B;
    color: white;
">
                              atCincinnati •
                              </th>
                              <td class="text-black-sm score">9/17</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">
                               
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #2C2D8B;
    color: white;
">
                              INDIANAPOLIS
                              </th>
                              <td class="text-black-sm score">9/24</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">1-3-1 L5</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #2C2D8B;
    color: white;
">
                              atCleveland •
                              </th>
                              <td class="text-black-sm score">10/1</td>
                              <td class="text-black-sm-borderl" colspan="4">1-3 L4</td>
                             
                              <td class="text-black-sm-borderl" colspan="2"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #2C2D8B;
    color: white;
">
                              atPittsburgh •
                              </th>
                              <td class="text-black-sm score">10/8</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">5-2 L7</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">5-0 ATS Game 5</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #2C2D8B;
    color: white;
">
                              n Tennessee *
                              </th>
                              <td class="text-black-sm score">10/15</td>
                              <td class="text-black-sm ps-1" colspan="4">
                    
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #2C2D8B;
    color: white;
">
                                DETROIT
                              </th>
                              <td class="text-black-sm score">10/22</td>
                              <td class="text-black-sm ps-1" colspan="4">
                                
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">4-0 ATS Game 7</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #2C2D8B;
    color: white;
">
                              atArizona
                              </th>
                              <td class="text-black-sm score">10/29</td>
                              <td style="border-right: 1px solid #000000" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              0-4 ATS Game 8
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #2C2D8B;
    color: white;
">
                              SEATTLE
                              </th>
                              <td class="text-black-sm score">11/5</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">
                                3-0 L3
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              4-0 Ou Game 9
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #2C2D8B;
    color: white;
">
                              CLEVELAND •
                              </th>
                              <td class="text-black-sm score">11/12</td>
                              <td class="text-black-sm-borderl" colspan="4">^5-2 L7</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              7-1 Ou Game 10
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #2C2D8B;
    color: white;
">
                              CINCINNATI • T
                              </th>
                              <td class="text-black-sm score">11/16</td>
                              <td class="text-black-sm ps-1" colspan="4">^1-3-1 L5</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #2C2D8B;
    color: white;
">
                              atLA Chargers
                              </th>
                              <td class="text-black-sm score">11/26</td>
                              <td class="text-black-sm ps-1" colspan="4">
                               
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                               
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #2C2D8B;
    color: white;
">
                              OPEN DATE
                              </th>
                              <td class="text-black-sm score">12/3</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              1-4 ATS Game 13
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #2C2D8B;
    color: white;
">
                              LA RAMS
                              </th>
                              <td class="text-black-sm score">12/10</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              4-1 Ou Game 14
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #2C2D8B;
    color: white;
">
                              atJacksonville
                              </th>
                              <td class="text-black-sm score">12/17</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              1-4-1 L6
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                          
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #2C2D8B;
    color: white;
">
                              atSan Francisco M
                              </th>
                              <td class="text-black-sm score">12/25</td>
                              <td class="text-black-sm ps-1" colspan="4">
                                
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              0-6 oU Game 15
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #2C2D8B;
    color: white;
">
                              MIAMI
                              </th>
                              <td class="text-black-sm score">12/31</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              6-2 L8
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                           
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #2C2D8B;
    color: white;
">
                              PITTSBURGH •
                              </th>
                              <td class="text-black-sm score">1/7</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">0-2 ATS Game 17</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                    <div class="col-md-6 cardinals-col pt-4 px-0">
                      <div class="box-red-top" style="
    background-color: #2C2D8B;
    color: white;
">
                        <h6>RAVENS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                        <h6>HOME: 3-4 • AWAY: 5-3 • FAVS: 5-6 • DOGS: 3-1</h6>
                      </div>

                      <div class="row pt-4">
                        <div class="col-md-4 helmet-img-helmet">
                          <img src="{{ asset('img/helmets/BALTIMORE RAVENS.png') }}" class="img-fluid d-block mx-auto" alt="Image">
                        </div>
                        <div class="col-md-8 pb-4 team-game-tendencies">
                          <div class="box-red-cardinals-top" style="
    border: 1px solid #2C2D8B;
    background-color: #9F792C;
    color: white;
">
                            <h6 class="text-center cardinal-heading-text" style="
    color: white;
">
                            RAVENS Q1 TENDENCIES
                            </h6>
                          </div>
                          <div class="row py-2 team-game-scoring">
                            <div class="col-md-9 pe-0 team-game-loss">
                              <ul class="list-unstyled">
                                <li>
                                  <h6 class="cardinal-score">3-0 home bef Bengals</h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">
                                  9-1 HF’s &lt; 10 vs AFC w/ rev
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">
                                  15-5 HF’s &lt; 12 bef away
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">
                                  10-3 Ou vs ndiv bef div
                                  </h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-3 px-0 team-game-score">
                              <ul class="list-unstyled">
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                              </ul>
                            </div>
                          </div>
                        </div>
                        <div class="box-red-cardinals-bottom" style="
    border: 1px solid #2C2D8B;
    background-color: #9F792C;
    color: white;
">
                          <h6 class="text-center cardinal-heading-text" style="
    color: white;
">
                          RAVENS ATS RESULTS VS ALL FOES SINCE 2019
                          </h6>
                        </div>
                        <div class="row pt-2 pb-4 px-3 team-game-results">
                          <div class="col-md-4 team-game-3">
                            <div class="row">
                              <div class="col-md-6 pe-0 team-game-home">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">Home</h6></li>
                                  <li><h6 class="cardinal-score">H Fav</h6></li>
                                  <li><h6 class="cardinal-score">H Dog</h6></li>
                                  <li>
                                    <h6 class="cardinal-score">H Conf</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-6 pe-0 team-game-tallies" style="border-right: 1px solid #000000">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">16-18</h6></li>
                                  <li><h6 class="cardinal-score">10-18</h6></li>
                                  <li><h6 class="cardinal-score">6-0</h6></li>
                                  <li><h6 class="cardinal-score">11-14</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-4 team-game-3">
                            <div class="row">
                              <div class="col-md-6 pe-0 team-game-home">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">Away</h6></li>
                                  <li><h6 class="cardinal-score">A Fav</h6></li>
                                  <li><h6 class="cardinal-score">A Dog</h6></li>
                                  <li>
                                    <h6 class="cardinal-score">A Conf</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-6 pe-0 team-game-tallies">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">21-12</h6></li>
                                  <li><h6 class="cardinal-score">13-8</h6></li>
                                  <li><h6 class="cardinal-score">8-4</h6></li>
                                  <li><h6 class="cardinal-score">16-9</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-4 team-game-3" style="border-left: 1px solid #000000">
                            <div class="row">
                              <div class="col-md-9 ps-1 pe-0 team-game-home-away">
                                <ul class="list-unstyled">
                                  <li>
                                    <h6 class="cardinal-score">H off Away</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">2nd BB Home</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">Aw off Home</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">2nd BB Away</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-3 p-0 team-game-away-tallies">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">13-12</h6></li>
                                  <li><h6 class="cardinal-score">2-6</h6></li>
                                  <li><h6 class="cardinal-score">13-8</h6></li>
                                  <li><h6 class="cardinal-score">6-3</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="box-red-bottom" style="
    background-color: #2C2D8B;
    color: white;
">
                          <h6 class="heading-text-white text-center">
                          RAVENS DIVISION DATA SINCE 2019
                          </h6>
                          <div class="row">
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled" style="border-right: 1px solid #ffffff">
                                <li>
                                  <h6 class="ps-2">
                                    H Favs<span class="ms-3">3-8</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    H Dogs<span class="ms-3">1-0</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    H vRvg<span class="ms-3">0-3</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled">
                                <li>
                                  <h6 class="ps-2">
                                    A Favs <span class="ms-3">4-1</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    A Dogs<span class="ms-3">4-2</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    A wRvg<span class="ms-3">4-2</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled" style="border-left: 1px solid #ffffff">
                                <li>
                                  <h6 class="ps-2">
                                    Before Div<span class="ms-1">13-8</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    2nd BB Div<span class="ms-2">3-3</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    After Div<span class="ms-2">14-7</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="row">
                    <div class="col-md-6 cardinals-table col-sm-12 pt-4 px-1">
                      <div class="box-grey-top" style="
    border: 1px solid black;
">
                        <div class="row">
                          <div class="col-md-3 ps-1 pe-0 team-scoring">
                            <ul class="list-unstyled">
                              <li><h6 style="
    color: black;
">RUSH: 96</h6></li>
                              <li><h6 style="
    color: black;
">OYPR: 3.9</h6></li>
                              <li><h6 style="
    color: black;
">PASS: 258</h6></li>
                            </ul>
                          </div>
                          <div class="col-md-6 px-0 py-1 team-versus">
                            <h6>
                              <strong style="
    color: black;
">CINCINNATI BENGALS • AFC NORTH</strong>
                            </h6>
                            <h6>
                              <small style="
    color: black;
">2022 • 12-4 | 1st • Win Total: 11.5</small>
                            </h6>
                          </div>
                          <div class="col-md-3 pe-1 ps-0 team-scoring">
                            <ul class="list-unstyled">
                              <li><h6 style="
    color: black;
">RUSH: 104</h6></li>
                              <li><h6 style="
    color: black;
">DYPR: 4.1</h6></li>
                              <li><h6 style="
    color: black;
">PASS: 234</h6></li>
                            </ul>
                          </div>
                        </div>
                      </div>
                      <div class="py-1">
                        <table class="table first-table-border">
                          <thead class="custom-head-txt">
                            <tr style="
                                border-top: 1px solid #000000;
                                border-bottom: 1px solid #000000;
                              ">
                              <th class="head-red-text ps-2" style="background-color: black;border-right: 1px solid #000000" scope="col">
                                SITE/FOE
                              </th>
                              <th class="head-red-text text-center" style="background-color: black;border-right: 1px solid #000000" scope="col">
                                DATE
                              </th>
                              <th class="head-red-text text-center" style="background-color: black;border-right: 1px solid #000000" scope="col">
                                SU
                              </th>
                              <th class="head-red-text text-center" scope="col" colspan="2" style="
    background-color: black;
">
                                PF-PA
                              </th>
                              <th class="head-red-text text-center" scope="col" style="
    background-color: black;
">
                                LINE
                              </th>
                              <th class="head-red-text text-center" scope="col" style="
    background-color: black;
">
                                ROLE
                              </th>
                              <th class="head-red-text text-center" style="background-color: black;border-left: 1px solid #000000" scope="col">
                                OU RESULTS
                              </th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #F04E23;
    color: white;
">
                              atCleveland •
                              </th>
                              <td class="text-black-sm score">9/10</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #F04E23;
    color: white;
">
                                SITE/ FOE
                              </th>
                              <td class="text-black-sm">DATE</td>
                              <td class="text-black-sm-noborder" colspan="4">
                                ATS SERIES
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                                GAME NO. MRT
                              </td>
                              
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #F04E23;
    color: white;
">
                              atCleveland •
                              </th>
                              <td class="text-black-sm score">9/10</td>
                              <td class="text-black-sm-borderl ps-1">5-2 L7</td>
                              <td colspan="3"></td>
                              <td class="text-black-sm-borderl" colspan="2"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #F04E23;
    color: white;
">
                              BALTIMORE •
                              </th>
                              <td class="text-black-sm score">9/17</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">
                              3-1-1 L5
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #F04E23;
    color: white;
">
                              LA RAMS M
                              </th>
                              <td class="text-black-sm score">9/25</td>
                              <td colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">4-0 ATS Game 3</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #F04E23;
    color: white;
">
                              atTennessee
                              </th>
                              <td class="text-black-sm score">10/1</td>
                              <td class="text-black-sm-borderl" colspan="4">5-0 L5 / 3-0 A</td>
                              <td class="text-black-sm-borderl" colspan="3">6-2 ATS Game 4</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #F04E23;
    color: white;
">
                              atArizona
                              </th>
                              <td class="text-black-sm score">10/8</td>
                              <td colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #F04E23;
    color: white;
">
                              SEATTLE
                              </th>
                              <td class="text-black-sm score">10/15</td>
                              <td class="text-black-sm ps-1" colspan="4">
                            
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">4-0 ATS Game 6</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #F04E23;
    color: white;
">
                              OPEN DATE
                              </th>
                              <td class="text-black-sm score">10/22</td>
                              <td class="text-black-sm ps-1" colspan="4">
                             
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">5-1 Ou Game 7</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #F04E23;
    color: white;
">
                              atSan Francisco
                              </th>
                              <td class="text-black-sm score">10/29</td>
                              <td style="border-right: 1px solid #000000" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              1-6 ATS Game 8
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #F04E23;
    color: white;
">
                              BUFFALO
                              </th>
                              <td class="text-black-sm score">11/5</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">
                              3-0 L3
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              6-1 Ou Game 9
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #F04E23;
    color: white;
">
                              HOUSTON
                              </th>
                              <td class="text-black-sm score">11/12</td>
                              <td colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              5-1 ATS Game 10
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #F04E23;
    color: white;
">
                              atBaltimore • T
                              </th>
                              <td class="text-black-sm score">11/16</td>
                              <td class="text-black-sm ps-1" colspan="4">^3-1-1 L5</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">4-1 ATS Game 11</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #F04E23;
    color: white;
">
                              PITTSBURGH •
                              </th>
                              <td class="text-black-sm score">11/26</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              4-1 L5
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              1-4 oU Game 12
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #F04E23;
    color: white;
">
                              atJacksonville M
                              </th>
                              <td class="text-black-sm score">12/4</td>
                              <td class="text-black-sm ps-1" colspan="4">1-3 L4</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              1-5 oU Game 13
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #F04E23;
    color: white;
">
                              INDIANAPOLIS
                              </th>
                              <td class="text-black-sm score">12/10</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              4-1 ATS Game 14
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #F04E23;
    color: white;
">
                              MINNESOTA S
                              </th>
                              <td class="text-black-sm score">12/16</td>
                              <td class="text-black-sm ps-1" colspan="4">
                          
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              12-1 ATS Game 15
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #F04E23;
    color: white;
">
                              atPittsburgh • S
                              </th>
                              <td class="text-black-sm score">12/23</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              ^4-1 L5
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              5-1 ATS Game 16
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #F04E23;
    color: white;
">
                              atKansas City
                              </th>
                              <td class="text-black-sm score">12/31</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              3-1 L4
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              0-2 ATS Game 17
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #F04E23;
    color: white;
">
                              CLEVELAND •
                              </th>
                              <td class="text-black-sm score">1/7</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              ^5-2 L7
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                    <div class="col-md-6 cardinals-col col-sm-12 pt-4 px-0">
                      <div class="box-red-top" style="
    background-color: #F04E23;
    color: white;
">
                        <h6>BENGALS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                        <h6>HOME: 3-3 • AWAY: 6-3 • FAVS: 6-3 • DOGS: 3-3</h6>
                      </div>

                      <div class="row pt-4">
                        <div class="col-md-4 helmet-img-helmet">
                          <img src="{{ asset('img/helmets/CINCINNATI BENGALS.png') }}" class="img-fluid d-block mx-auto" alt="Image">
                        </div>
                        <div class="col-md-8 pb-4 team-game-tendencies">
                          <div class="box-red-cardinals-top" style="
    border: 1px solid #F04E23;
">
                            <h6 class="text-center cardinal-heading-text" style="
    color: black;
">
                            BENGALS Q1 TENDENCIES
                            </h6>
                          </div>
                          <div class="row py-2 team-game-scoring">
                            <div class="col-md-9 pe-0 team-game-loss">
                              <ul class="list-unstyled">
                                <li>
                                  <h6 class="cardinal-score">
                                  6-1 Game One A vs rvng
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">
                                  16-4 vs LY &lt; 8-Win foe
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">
                                  1-5 RF’s vs div
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">10-4 Ou favs 1st BB div</h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-3 px-0 team-game-score">
                              <ul class="list-unstyled">
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                              </ul>
                            </div>
                          </div>
                        </div>
                        <div class="box-red-cardinals-bottom" style="
    border: 1px solid #F04E23s;
    color: white;
">
                          <h6 class="text-center cardinal-heading-text" style="
    color: black;
">
                          BENGALS ATS RESULTS VS ALL FOES SINCE 2019
                          </h6>
                        </div>
                        <div class="row pt-2 pb-4 px-3 team-game-results">
                          <div class="col-md-4 team-game-3">
                            <div class="row">
                              <div class="col-md-6 pe-0 team-game-home">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">Home</h6></li>
                                  <li><h6 class="cardinal-score">H Fav</h6></li>
                                  <li><h6 class="cardinal-score">H Dog</h6></li>
                                  <li>
                                    <h6 class="cardinal-score">H Conf</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-6 pe-0 team-game-tallies" style="border-right: 1px solid #000000">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">17-13</h6></li>
                                  <li><h6 class="cardinal-score">8-5</h6></li>
                                  <li><h6 class="cardinal-score">9-8</h6></li>
                                  <li><h6 class="cardinal-score">13-8</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-4 team-game-3">
                            <div class="row">
                              <div class="col-md-6 pe-0 team-game-home">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">Away</h6></li>
                                  <li><h6 class="cardinal-score">A Fav</h6></li>
                                  <li><h6 class="cardinal-score">A Dog</h6></li>
                                  <li>
                                    <h6 class="cardinal-score">A Conf</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-6 pe-0 team-game-tallies">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">24-12</h6></li>
                                  <li><h6 class="cardinal-score">7-4</h6></li>
                                  <li><h6 class="cardinal-score">17-8</h6></li>
                                  <li><h6 class="cardinal-score">19-9</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-4 team-game-3" style="border-left: 1px solid #000000">
                            <div class="row">
                              <div class="col-md-9 ps-1 pe-0 team-game-home-away">
                                <ul class="list-unstyled">
                                  <li>
                                    <h6 class="cardinal-score">H off Away</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">2nd BB Home</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">Aw off Home</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">2nd BB Away</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-3 p-0 team-game-away-tallies">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">11-8</h6></li>
                                  <li><h6 class="cardinal-score">5-2</h6></li>
                                  <li><h6 class="cardinal-score">13-8</h6></li>
                                  <li><h6 class="cardinal-score">9-4</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="box-red-bottom" style="
    background-color: #F04E23;
    color: white;
">
                          <h6 class="heading-text-white text-center">
                          BENGALS DIVISION DATA SINCE 2019
                          </h6>
                          <div class="row">
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled" style="border-right: 1px solid #ffffff">
                                <li>
                                  <h6 class="ps-2">
                                    H Favs<span class="ms-3">3-3</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    H Dogs<span class="ms-3">3-2</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    H vRvg<span class="ms-3">4-3</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled">
                                <li>
                                  <h6 class="ps-2">
                                    A Favs <span class="ms-3">1-1</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    A Dogs<span class="ms-3">6-4</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    A wRvg<span class="ms-3">4-5</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled" style="border-left: 1px solid #ffffff">
                                <li>
                                  <h6 class="ps-2">
                                    Before Div<span class="ms-1">16-6</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    2nd BB Div<span class="ms-2">0-1</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    After Div<span class="ms-2">14-9</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-----------------------------Eleventh Table Row End------------------------------->

          <!-----------------------------Twelveth Table Row Start------------------------------->
          <div class="twelveth_table px-0">
            <div class="container">
              <div class="row">
                <div class="col-md-6">
                  <div class="row">
                    <div class="col-md-6 cardinals-table pt-4 px-1">
                      <div class="box-grey-top">
                        <div class="row">
                          <div class="col-md-3 ps-1 pe-0 team-scoring">
                            <ul class="list-unstyled">
                              <li><h6 style="
    color: black;
">RUSH: 147</h6></li>
                              <li><h6 style="
    color: black;
">OYPR: 4.7</h6></li>
                              <li><h6 style="
    color: black;
">PASS: 202</h6></li>
                            </ul>
                          </div>
                          <div class="col-md-6 px-0 py-1 team-versus">
                            <h6>
                              <strong style="
    color: black;
">CLEVELAND BROWNS • AFC NORTH</strong>
                            </h6>
                            <h6>
                              <small style="
    color: black;
">2022 • 7-10 | 4th • Win Total: 8.5</small>
                            </h6>
                          </div>
                          <div class="col-md-3 pe-1 ps-0 team-scoring">
                            <ul class="list-unstyled">
                              <li><h6 style="
    color: black;
">RUSH: 135</h6></li>
                              <li><h6 style="
    color: black;
">DYPR: 4.7</h6></li>
                              <li><h6 style="
    color: black;
">PASS: 196</h6></li>
                            </ul>
                          </div>
                        </div>
                      </div>
                      <div class="py-1">
                        <table class="table first-table-border">
                          <thead class="custom-head-txt">
                            <tr style="
                                border-top: 1px solid #000000;
                                border-bottom: 1px solid #000000;
                              ">
                              <th class="head-red-text ps-2" style="color: white;background-color: black;border-right: 1px solid #000000" scope="col">
                                SITE/FOE
                              </th>
                              <th class="head-red-text text-center" style="color: white;background-color: black;border-right: 1px solid #000000" scope="col">
                                DATE
                              </th>
                              <th class="head-red-text text-center" style="color: white;background-color: black;border-right: 1px solid #000000" scope="col">
                                SU
                              </th>
                              <th class="head-red-text text-center" scope="col" colspan="2" style="
    color: white;
    background-color: black;
">
                                PF-PA
                              </th>
                              <th class="head-red-text text-center" scope="col" style="
    color: white;
    background-color: black;
">
                                LINE
                              </th>
                              <th class="head-red-text text-center" scope="col" style="
    color: white;
    background-color: black;
">
                                ROLE
                              </th>
                              <th class="head-red-text text-center" style="color: white;background-color: black;border-left: 1px solid #000000" scope="col">
                                OU RESULTS
                              </th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    color: white;
    background-color: #F04E23;
">
                              CINCINNATI •
                              </th>
                              <td class="text-black-sm score">9/10</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: white;
    background-color: #F04E23;
">
                                SITE/ FOE
                              </th>
                              <td class="text-black-sm">DATE</td>
                              <td class="text-black-sm-noborder" colspan="4">
                                ATS SERIES
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                                GAME NO. MRT
                              </td>
                              
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    color: white;
    background-color: #F04E23;
">
                              CINCINNATI •
                              </th>
                              <td class="text-black-sm score">9/10</td>
                              <td class="text-black-sm-borderl ps-1">2-5 L7</td>
                              <td colspan="3"></td>
                              <td class="text-black-sm-borderl" colspan="2">4-1 Ou Game 1</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: white;
    background-color: #F04E23;
">
                              atPittsburgh • M
                              </th>
                              <td class="text-black-sm score">9/18</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">
                              2-5 L7
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: white;
    background-color: #F04E23;
">
                              TENNESSEE
                              </th>
                              <td class="text-black-sm score">9/24</td>
                              <td class="text-black-sm-borderl" colspan="4">4-1 L5</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">4-1 ATS Game 3</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    color: white;
    background-color: #F04E23;
">
                              BALTIMORE •
                              </th>
                              <td class="text-black-sm score">10/1</td>
                              <td class="text-black-sm-borderl" colspan="4">2-5 L7 / 3-7 H</td>
                              
                              <td class="text-black-sm-borderl" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: white;
    background-color: #F04E23;
">
                              OPEN DATE
                              </th>
                              <td class="text-black-sm score">10/8</td>
                              <td colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    color: white;
    background-color: #F04E23;
">
                              SAN FRANCISCO
                              </th>
                              <td class="text-black-sm score">10/15</td>
                              <td class="text-black-sm ps-1" colspan="4">
                            
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    color: white;
    background-color: #F04E23;
">
                              atIndianapolis
                              </th>
                              <td class="text-black-sm score">10/22</td>
                              <td class="text-black-sm ps-1" colspan="4">
                           
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">0-6 ATS Game 6</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: white;
    background-color: #F04E23;
">
                              atSeattle
                              </th>
                              <td class="text-black-sm score">10/29</td>
                              <td style="border-right: 1px solid #000000" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              1-5 oU Game 7
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    color: white;
    background-color: #F04E23;
">
                              ARIZONA
                              </th>
                              <td class="text-black-sm score">11/5</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">
                              0-3 L3
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              1-8 ATS Game 8
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: white;
    background-color: #F04E23;
">
                              atBaltimore •
                              </th>
                              <td class="text-black-sm score">11/12</td>
                              <td class="text-black-sm-borderl " colspan="4">^2-5 L7</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              1-6 ATS Game 9
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    color: white;
    background-color: #F04E23;
">
                              PITTSBURGH •
                              </th>
                              <td class="text-black-sm score">11/19</td>
                              <td class="text-black-sm ps-1" colspan="4">^2-5 L7</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">2-7 oU Game 10</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: white;
    background-color: #F04E23;
">
                              atDenver
                              </th>
                              <td class="text-black-sm score">11/26</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              5-0 SU Game 11
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    color: white;
    background-color: #F04E23;
">
                              atLA Rams
                              </th>
                              <td class="text-black-sm score">12/3</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              1-8 oU Game 12
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: white;
    background-color: #F04E23;
">
                              JACKSONVILLE
                              </th>
                              <td class="text-black-sm score">12/10</td>
                              <td class="text-black-sm ps-1" colspan="4">0-4 L4</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                            
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: white;
    background-color: #F04E23;
">
                              CHICAGO S
                              </th>
                              <td class="text-black-sm score">12/16</td>
                              <td class="text-black-sm ps-1" colspan="4">
                             
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              4-1 ATS Game 14
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    color: white;
    background-color: #F04E23;
">
                              atHouston
                              </th>
                              <td class="text-black-sm score">12/24</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              1-5 L6
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              2-18 oU Game 15
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    color: white;
    background-color: #F04E23;
">
                              NY JETS T
                              </th>
                              <td class="text-black-sm score">12/28</td>
                              <td class="text-black-sm ps-1" colspan="4">
                               
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                               
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: white;
    background-color: #F04E23;
">
                              atCincinnati •
                              </th>
                              <td class="text-black-sm score">1/7</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              ^2-5 L7 / 3-7
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">0-2 ATS Game e 17</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                    <div class="col-md-6 cardinals-col pt-4 px-0">
                      <div class="box-red-top" style="
    color: white;
    background-color: #F04E23;
">
                        <h6>BROWNS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                        <h6>HOME: 3-5 • AWAY: 5-2 • FAVS: 5-5 • DOGS: 4-2</h6>
                      </div>

                      <div class="row pt-4">
                        <div class="col-md-4 helmet-img-helmet">
                          <img src="{{ asset('img/helmets/CLEVELAND BROWNS.png') }}" class="img-fluid d-block mx-auto" alt="Image">
                        </div>
                        <div class="col-md-8 pb-4 team-game-tendencies">
                          <div class="box-red-cardinals-top" style="
    border: 1px solid black;
">
                            <h6 class="text-center cardinal-heading-text" style="
    color: #F04E23;
">
                            BROWNS Q1 TENDENCIES
                            </h6>
                          </div>
                          <div class="row py-2 team-game-scoring">
                            <div class="col-md-9 pe-0 team-game-loss">
                              <ul class="list-unstyled">
                                <li>
                                  <h6 class="cardinal-score">
                                  3-0 HD’s bef away
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">
                                  10-5 HD’s vs div
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">
                                  2-9 home w single revenge
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">1-12 SU home game one</h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-3 px-0 team-game-score">
                              <ul class="list-unstyled">
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                              </ul>
                            </div>
                          </div>
                        </div>
                        <div class="box-red-cardinals-bottom" style="
    border: 1px solid black;
">
                          <h6 class="text-center cardinal-heading-text" style="
    color: #F04E23;
">
                          BROWNS ATS RESULTS VS ALL FOES SINCE 2019
                          </h6>
                        </div>
                        <div class="row pt-2 pb-4 px-3 team-game-results">
                          <div class="col-md-4 team-game-3">
                            <div class="row">
                              <div class="col-md-6 pe-0 team-game-home">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">Home</h6></li>
                                  <li><h6 class="cardinal-score">H Fav</h6></li>
                                  <li><h6 class="cardinal-score">H Dog</h6></li>
                                  <li>
                                    <h6 class="cardinal-score">H Conf</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-6 pe-0 team-game-tallies" style="border-right: 1px solid #000000">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">13-18</h6></li>
                                  <li><h6 class="cardinal-score">9-15</h6></li>
                                  <li><h6 class="cardinal-score">3-3</h6></li>
                                  <li><h6 class="cardinal-score">9-13</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-4 team-game-3">
                            <div class="row">
                              <div class="col-md-6 pe-0 team-game-home">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">Away</h6></li>
                                  <li><h6 class="cardinal-score">A Fav</h6></li>
                                  <li><h6 class="cardinal-score">A Dog</h6></li>
                                  <li>
                                    <h6 class="cardinal-score">A Conf</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-6 pe-0 team-game-tallies">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">14-20</h6></li>
                                  <li><h6 class="cardinal-score">4-8</h6></li>
                                  <li><h6 class="cardinal-score">10-11</h6></li>
                                  <li><h6 class="cardinal-score">9-17</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-4 team-game-3" style="border-left: 1px solid #000000">
                            <div class="row">
                              <div class="col-md-9 ps-1 pe-0 team-game-home-away">
                                <ul class="list-unstyled">
                                  <li>
                                    <h6 class="cardinal-score">H off Away</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">2nd BB Home</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">Aw off Home</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">2nd BB Away</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-3 p-0 team-game-away-tallies">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">4-13</h6></li>
                                  <li><h6 class="cardinal-score">8-4</h6></li>
                                  <li><h6 class="cardinal-score">10-9</h6></li>
                                  <li><h6 class="cardinal-score">2-10</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="box-red-bottom" style="
    color: white;
    background-color: #F04E23;
">
                          <h6 class="heading-text-white text-center">
                          BROWNS DIVISION DATA SINCE 2019
                          </h6>
                          <div class="row">
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled" style="border-right: 1px solid #ffffff">
                                <li>
                                  <h6 class="ps-2">
                                    H Favs<span class="ms-3">4-2</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    H Dogs<span class="ms-3">1-2</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    H vRvg<span class="ms-3">3-4</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled">
                                <li>
                                  <h6 class="ps-2">
                                    A Favs <span class="ms-3">0-3</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    A Dogs<span class="ms-3">4-5</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    A wRvg<span class="ms-3">1-4</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled" style="border-left: 1px solid #ffffff">
                                <li>
                                  <h6 class="ps-2">
                                    Before Div<span class="ms-1">8-15</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    2nd BB Div<span class="ms-2">5-5</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    After Div<span class="ms-2">10-12</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="row">
                    <div class="col-md-6 cardinals-table col-sm-12 pt-4 px-1">
                      <div class="box-grey-top">
                        <div class="row">
                          <div class="col-md-3 ps-1 pe-0 team-scoring">
                            <ul class="list-unstyled">
                              <li><h6 style="
    color: black;
">RUSH: 122</h6></li>
                              <li><h6 style="
    color: black;
">OYPR: 4.1</h6></li>
                              <li><h6 style="
    color: black;
">PASS: 201</h6></li>
                            </ul>
                          </div>
                          <div class="col-md-6 px-0 py-1 team-versus">
                            <h6>
                              <strong style="
    color: black;
">PITTSBURGH STEELERS • AFC NORTH</strong>
                            </h6>
                            <h6>
                              <small style="
    color: black;
">2022 • 9-8 | 3rd • Win Total: 8.5</small>
                            </h6>
                          </div>
                          <div class="col-md-3 pe-1 ps-0 team-scoring">
                            <ul class="list-unstyled">
                              <li><h6 style="
    color: black;
">RUSH: 108</h6></li>
                              <li><h6 style="
    color: black;
">DYPR: 4.2</h6></li>
                              <li><h6 style="
    color: black;
">PASS: 222</h6></li>
                            </ul>
                          </div>
                        </div>
                      </div>
                      <div class="py-1">
                        <table class="table first-table-border">
                          <thead class="custom-head-txt">
                            <tr style="
                                border-top: 1px solid #000000;
                                border-bottom: 1px solid #000000;
                              ">
                              <th class="head-red-text ps-2" style="color: white;background-color: #FFC20E;" scope="col">
                                SITE/FOE
                              </th>
                              <th class="head-red-text text-center" style="color: white;background-color: #FFC20E;border-right: 1px solid #000000" scope="col">
                                DATE
                              </th>
                              <th class="head-red-text text-center" style="color: white;background-color: #FFC20E;border-right: 1px solid #000000" scope="col">
                                SU
                              </th>
                              <th class="head-red-text text-center" scope="col" colspan="2" style="
    color: white;
    background-color: #FFC20E;
">
                                PF-PA
                              </th>
                              <th class="head-red-text text-center" scope="col" style="
    color: white;
    background-color: #FFC20E;
">
                                LINE
                              </th>
                              <th class="head-red-text text-center" scope="col" style="
    color: white;
    background-color: #FFC20E;
">
                                ROLE
                              </th>
                              <th class="head-red-text text-center" style="color: white;background-color: #FFC20E;border-left: 1px solid #000000" scope="col">
                                OU RESULTS
                              </th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    color: white;
    background-color: black;
">
                              SAN FRANCISCO
                              </th>
                              <td class="text-black-sm score">9/10</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: white;
    background-color: black;
">
                                SITE/ FOE
                              </th>
                              <td class="text-black-sm">DATE</td>
                              <td class="text-black-sm-noborder" colspan="4">
                                ATS SERIES
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                                GAME NO. MRT
                              </td>
                              
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    color: white;
    background-color: black;
">
                              SAN FRANCISCO
                              </th>
                              <td class="text-black-sm score">9/10</td>
                              <td class="text-black-sm-borderl ps-1">5-2 L7</td>
                              <td colspan="3"></td>
                              <td class="text-black-sm-borderl" colspan="2"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: white;
    background-color: black;
">
                              CLEVELAND • M
                              </th>
                              <td class="text-black-sm score">9/18</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">
                              1-4 L5
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">0-4 ATS Game 2</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: white;
    background-color: black;
">
                              atLas Vegas
                              </th>
                              <td class="text-black-sm score">9/24</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">3-0 L3</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    color: white;
    background-color: black;
">
                              atHouston
                              </th>
                              <td class="text-black-sm score">10/1</td>
                              <td></td>
                              <td colspan="3"></td>
                              <td class="text-black-sm-borderl" colspan="2"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: white;
    background-color: black;
">
                              BALTIMORE •
                              </th>
                              <td class="text-black-sm score">10/8</td>
                              <td colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    color: white;
    background-color: black;
">
                              OPEN DATE
                              </th>
                              <td class="text-black-sm score">10/15</td>
                              <td class="text-black-sm ps-1" colspan="4">
                                
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">0-10 oU Game 6</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    color: white;
    background-color: black;
">
                              atLA Rams
                              </th>
                              <td class="text-black-sm score">10/22</td>
                              <td class="text-black-sm ps-1" colspan="4">
                             
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: white;
    background-color: black;
">
                              JACKSONVILLE
                              </th>
                              <td class="text-black-sm score">10/29</td>
                              <td style="border-right: 1px solid #000000" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                            
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    color: white;
    background-color: black;
">
                              TENNESSEE T
                              </th>
                              <td class="text-black-sm score">11/2</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">
                              3-0 L3
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              4-1 ATS Game 9
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: white;
    background-color: black;
">
                              GREEN BAY
                              </th>
                              <td class="text-black-sm score">11/12</td>
                              <td colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                       
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    color: white;
    background-color: black;
">
                              atCleveland •
                              </th>
                              <td class="text-black-sm score">11/19</td>
                              <td class="text-black-sm ps-1" colspan="4">^5-2 L7</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">1-4 ATS Game 11</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: white;
    background-color: black;
">
                              atCincinnati •
                              </th>
                              <td class="text-black-sm score">11/26</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              1-4 L5
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              0-4 oU Game 12
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    color: white;
    background-color: black;
">
                              ARIZONA
                              </th>
                              <td class="text-black-sm score">12/3</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              1-5 ATS Game 13
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: white;
    background-color: black;
">
                              NEW ENGLAND T
                              </th>
                              <td class="text-black-sm score">12/7</td>
                              <td class="text-black-sm ps-1" colspan="4">1-4-3 L8</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                               
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: white;
    background-color: black;
">
                              atIndianapolis S
                              </th>
                              <td class="text-black-sm score">12/16</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              3-0 L3
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    color: white;
    background-color: black;
">
                              CINCINNATI • S
                              </th>
                              <td class="text-black-sm score">12/23</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              ^1-4 L5
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                          
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    color: white;
    background-color: black;
">
                              atSeattle
                              </th>
                              <td class="text-black-sm score">12/31</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              0-3 L3
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              2-0 ATS Game 17
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    color: white;
    background-color: black;
">
                              atBaltimore •
                              </th>
                              <td class="text-black-sm score">1/7</td>
                              <td class="text-black-sm ps-1" colspan="4">
                               
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                    <div class="col-md-6 cardinals-col col-sm-12 pt-4 px-0">
                      <div class="box-red-top" style="
    color: white;
    background-color: black;
">
                        <h6>STEELERS Q1 • ATS RESULTS GAMES 1-4 2019/h6&gt;
                        </h6><h6>HOME: 3-5 • AWAY: 4-3 • FAVS: 4-5 • DOGS: 3-3</h6>
                      </div>

                      <div class="row pt-4">
                        <div class="col-md-4 helmet-img-helmet">
                          <img src="{{ asset('img/helmets/PITTSBURGH STEELERS.png') }}" class="img-fluid d-block mx-auto" alt="Image">
                        </div>
                        <div class="col-md-8 pb-4 team-game-tendencies">
                          <div class="box-red-cardinals-top" style="
    background-color: #FFC20E;
">
                            <h6 class="text-center cardinal-heading-text" style="
    color: black;
">
                            STEELERS Q1 TENDENCIES
                            </h6>
                          </div>
                          <div class="row py-2 team-game-scoring">
                            <div class="col-md-9 pe-0 team-game-loss">
                              <ul class="list-unstyled">
                                <li>
                                  <h6 class="cardinal-score">
                                  08-1 Su Game One home
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">
                                  11-22 home w/ revenge
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">
                                  3-11 home bef div game
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">1-7 oU vs LY 10-win foe</h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-3 px-0 team-game-score">
                              <ul class="list-unstyled">
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                              </ul>
                            </div>
                          </div>
                        </div>
                        <div class="box-red-cardinals-bottom" style="
    background-color: #FFC20E;
">
                          <h6 class="text-center cardinal-heading-text" style="
    color: black;
">
                          STEELERS ATS RESULTS VS ALL FOES SINCE 2019
                          </h6>
                        </div>
                        <div class="row pt-2 pb-4 px-3 team-game-results">
                          <div class="col-md-4 team-game-3">
                            <div class="row">
                              <div class="col-md-6 pe-0 team-game-home">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">Home</h6></li>
                                  <li><h6 class="cardinal-score">H Fav</h6></li>
                                  <li><h6 class="cardinal-score">H Dog</h6></li>
                                  <li>
                                    <h6 class="cardinal-score">H Conf</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-6 pe-0 team-game-tallies" style="border-right: 1px solid #000000">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">17-15</h6></li>
                                  <li><h6 class="cardinal-score">10-14</h6></li>
                                  <li><h6 class="cardinal-score">5-1</h6></li>
                                  <li><h6 class="cardinal-score">13-10</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-4 team-game-3">
                            <div class="row">
                              <div class="col-md-6 pe-0 team-game-home">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">Away</h6></li>
                                  <li><h6 class="cardinal-score">A Fav</h6></li>
                                  <li><h6 class="cardinal-score">A Dog</h6></li>
                                  <li>
                                    <h6 class="cardinal-score">A Conf</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-6 pe-0 team-game-tallies">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">18-15</h6></li>
                                  <li><h6 class="cardinal-score">4-4</h6></li>
                                  <li><h6 class="cardinal-score">14-11</h6></li>
                                  <li><h6 class="cardinal-score">13-11</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-4 team-game-3" style="border-left: 1px solid #000000">
                            <div class="row">
                              <div class="col-md-9 ps-1 pe-0 team-game-home-away">
                                <ul class="list-unstyled">
                                  <li>
                                    <h6 class="cardinal-score">H off Away</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">2nd BB Home</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">Aw off Home</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">2nd BB Away</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-3 p-0 team-game-away-tallies">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">12-10</h6></li>
                                  <li><h6 class="cardinal-score">5-5</h6></li>
                                  <li><h6 class="cardinal-score">13-8</h6></li>
                                  <li><h6 class="cardinal-score">2-6</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="box-red-bottom" style="
    color: white;
    background-color: black;
">
                          <h6 class="heading-text-white text-center">
                          STEELERS DIVISION DATA SINCE 2019
                          </h6>
                          <div class="row">
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled" style="border-right: 1px solid #ffffff">
                                <li>
                                  <h6 class="ps-2">
                                    H Favs <span class="ms-3">4-4</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    H Dogs<span class="ms-3">2-1</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    H vRvg<span class="ms-3">2-2</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled">
                                <li>
                                  <h6 class="ps-2">
                                    A Favs <span class="ms-3">0-2</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    A Dogs<span class="ms-3">6-3</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    A wRvg<span class="ms-3">4-2</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled" style="border-left: 1px solid #ffffff">
                                <li>
                                  <h6 class="ps-2">
                                    Before Div<span class="ms-1">14-8</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    2nd BB Div<span class="ms-2">4-1</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    After Div<span class="ms-2">11-8</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-----------------------------Twelveth Table Row End------------------------------->
          <!-----------------------------Thirtheenth Table Row Start------------------------------->
          <div class="thirteenth_table px-0">
            <div class="container">
              <div class="row">
                <div class="col-md-6">
                  <div class="row">
                    <div class="col-md-6 cardinals-table pt-4 px-1">
                      <div class="box-grey-top" style="
    border: 1px solid #00143F;
">
                        <div class="row">
                          <div class="col-md-3 ps-1 pe-0 team-scoring">
                            <ul class="list-unstyled">
                              <li><h6 style="
    color: #00143F;
">RUSH: 87</h6></li>
                              <li><h6 style="
    color: #00143F;
">OYPR:  3.7</h6></li>
                              <li><h6 style="
    color: #00143F;
">PASS: 198</h6></li>
                            </ul>
                          </div>
                          <div class="col-md-6 px-0 py-1 team-versus">
                            <h6>
                              <strong style="
    color: #00143F;
">HOUSTON TEXANS • AFC SOUTH</strong>
                            </h6>
                            <h6>
                              <small style="
    color: #00143F;
">2022 • 4th Place Finish • Win Total: 8.5</small>
                            </h6>
                          </div>
                          <div class="col-md-3 pe-1 ps-0 team-scoring">
                            <ul class="list-unstyled">
                              <li><h6 style="
    color: #00143F;
">RUSH: 170</h6></li>
                              <li><h6 style="
    color: #00143F;
">DYPR: 5.1</h6></li>
                              <li><h6 style="
    color: #00143F;
">PASS:  209</h6></li>
                            </ul>
                          </div>
                        </div>
                      </div>
                      <div class="py-1">
                        <table class="table first-table-border">
                          <thead class="custom-head-txt">
                            <tr style="
                                border-top: 1px solid #000000;
                                border-bottom: 1px solid #000000;
                              ">
                              <th class="head-red-text ps-2" style="border-right: 1px solid #000000" scope="col">
                                SITE/FOE
                              </th>
                              <th class="head-red-text text-center" style="border-right: 1px solid #000000" scope="col">
                                DATE
                              </th>
                              <th class="head-red-text text-center" style="border-right: 1px solid #000000" scope="col">
                                SU
                              </th>
                              <th class="head-red-text text-center" scope="col" colspan="2">
                                PF-PA
                              </th>
                              <th class="head-red-text text-center" scope="col">
                                LINE
                              </th>
                              <th class="head-red-text text-center" scope="col">
                                ROLE
                              </th>
                              <th class="head-red-text text-center" style="border-left: 1px solid #000000" scope="col">
                                OU RESULTS
                              </th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #00143F;
    color: white;
">
                              atBaltimore
                              </th>
                              <td class="text-black-sm score">9/10</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #00143F;
    color: white;
">
                                SITE/ FOE
                              </th>
                              <td class="text-black-sm">DATE</td>
                              <td class="text-black-sm-noborder" colspan="4">
                                ATS SERIES
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                                GAME NO. MRT
                              </td>
                              
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #00143F;
    color: white;
">
                              atBaltimore
                              </th>
                              <td class="text-black-sm score">9/10</td>
                              <td class="text-black-sm-borderl ps-1"></td>
                              <td colspan="3"></td>
                              <td class="text-black-sm-borderl" colspan="2"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #00143F;
    color: white;
">
                              INDIANAPOLIS •
                              </th>
                              <td class="text-black-sm score">9/17</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">
                              3-7 L10 / 1-9 H
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">1-6 oU Game 2</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #00143F;
    color: white;
">
                              atJacksonville •
                              </th>
                              <td class="text-black-sm score">9/24</td>
                              <td colspan="4" class="text-black-sm-borderl">3-1 L4</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #00143F;
    color: white;
">
                              PITTSBURGH
                              </th>
                              <td class="text-black-sm score">10/1</td>
                              <td class="text-black-sm-borderl">0-3 L3</td>
                              <td colspan="3"></td>
                              <td class="text-black-sm-borderl" colspan="2"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #00143F;
    color: white;
">
                              atAtlanta
                              </th>
                              <td class="text-black-sm score">10/8</td>
                              <td colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">4-0 ATS Game 5</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #00143F;
    color: white;
">
                              NEW ORLEANS
                              </th>
                              <td class="text-black-sm score">10/15</td>
                              <td class="text-black-sm ps-1" colspan="4">
                             
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">1-4 ATS Game 6</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #00143F;
    color: white;
">
                              OPEN DATE
                              </th>
                              <td class="text-black-sm score"></td>
                              <td class="text-black-sm ps-1" colspan="4">
                           
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #00143F;
    color: white;
">
                              atCarolina
                              </th>
                              <td class="text-black-sm score">10/29</td>
                              <td style="border-right: 1px solid #000000" colspan="4" class="text-black-sm-borderl ps-1">0-3 L3</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              0-4 ATS Game 7
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #00143F;
    color: white;
">
                              TAMPA BAY
                              </th>
                              <td class="text-black-sm score">11/5</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">
                               
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              4-1 Ou Game 8
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #00143F;
    color: white;
">
                              atCincinnati
                              </th>
                              <td class="text-black-sm score">11/12</td>
                              <td colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              0-6 oU Game 9
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #00143F;
    color: white;
">
                              ARIZONA
                              </th>
                              <td class="text-black-sm score">11/19</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">0-4 oU Game 10</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #00143F;
    color: white;
">
                              JACKSONVILLE •
                              </th>
                              <td class="text-black-sm score">11/26</td>
                              <td class="text-black-sm ps-1" colspan="4">
                                1-3 L4
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              2-8 oU Game 11
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #00143F;
    color: white;
">
                              DENVER
                              </th>
                              <td class="text-black-sm score">12/3</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              1-6 oU Game 12 
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #00143F;
    color: white;
">
                              atNY Jets
                              </th>
                              <td class="text-black-sm score">12/10</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              1-5 ATS Game 13
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #00143F;
    color: white;
">
                              atTennessee •
                              </th>
                              <td class="text-black-sm score">12/17</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              4-1 L5
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              4-1 ATS Game 14
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #00143F;
    color: white;
">
                              CLEVELAND
                              </th>
                              <td class="text-black-sm score">12/24</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              5-1 L6
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                               
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #00143F;
    color: white;
">
                              TENNESSEE •
                              </th>
                              <td class="text-black-sm score">12/31</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              4-1 L5 / 7-3 H
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              2-6 oU Game 16
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #00143F;
    color: white;
">
                              atIndianapolis •
                              </th>
                              <td class="text-black-sm score">1/7</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              3-7 L10
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">2-0 ATS Game 17</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                    <div class="col-md-6 cardinals-col pt-4 px-0">
                      <div class="box-red-top">
                        <h6>TEXANS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                        <h6>HOME: 2-6 • AWAY: 4-3 • FAVS: 0-3 • DOGS: 6-6</h6>
                      </div>

                      <div class="row pt-4">
                        <div class="col-md-4 helmet-img-helmet">
                          <img src="{{ asset('img/helmets/HOUSTON TEXANS.png') }}" class="img-fluid d-block mx-auto" alt="Image">
                        </div>
                        <div class="col-md-8 pb-4 team-game-tendencies">
                          <div class="box-red-cardinals-top" style="
    background-color: #00143F;
">
                            <h6 class="text-center cardinal-heading-text" style="
    color: white;
">
                            TEXANS Q1 TENDENCIES
                            </h6>
                          </div>
                          <div class="row py-2 team-game-scoring">
                            <div class="col-md-9 pe-0 team-game-loss">
                              <ul class="list-unstyled">
                                <li>
                                  <h6 class="cardinal-score">7-0 favs vs Ndiv w/ rvng</h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">
                                  2-10 vs foe off SUATS win
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">
                                  0-7 off SU loss
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">
                                  1-6 home w/ revenge
                                  </h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-3 px-0 team-game-score">
                              <ul class="list-unstyled">
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                              </ul>
                            </div>
                          </div>
                        </div>
                        <div class="box-red-cardinals-bottom" style="
    background-color: #00143F;
    color: white;
">
                          <h6 class="text-center cardinal-heading-text" style="
    background-color: #00143F;
    color: white;
">
                          TEXANS ATS RESULTS VS ALL FOES SINCE 2019
                          </h6>
                        </div>
                        <div class="row pt-2 pb-4 px-3 team-game-results">
                          <div class="col-md-4 team-game-3">
                            <div class="row">
                              <div class="col-md-6 pe-0 team-game-home">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">Home</h6></li>
                                  <li><h6 class="cardinal-score">H Fav</h6></li>
                                  <li><h6 class="cardinal-score">H Dog</h6></li>
                                  <li>
                                    <h6 class="cardinal-score">H Conf</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-6 pe-0 team-game-tallies" style="border-right: 1px solid #000000">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">14-20</h6></li>
                                  <li><h6 class="cardinal-score">3-8</h6></li>
                                  <li><h6 class="cardinal-score">11-12</h6></li>
                                  <li><h6 class="cardinal-score">11-14</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-4 team-game-3">
                            <div class="row">
                              <div class="col-md-6 pe-0 team-game-home">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">Away</h6></li>
                                  <li><h6 class="cardinal-score">A Fav</h6></li>
                                  <li><h6 class="cardinal-score">A Dog</h6></li>
                                  <li>
                                    <h6 class="cardinal-score">A Conf</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-6 pe-0 team-game-tallies">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">15-15</h6></li>
                                  <li><h6 class="cardinal-score">1-2</h6></li>
                                  <li><h6 class="cardinal-score">14-13</h6></li>
                                  <li><h6 class="cardinal-score">12-11</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-4 team-game-3" style="border-left: 1px solid #000000">
                            <div class="row">
                              <div class="col-md-9 ps-1 pe-0 team-game-home-away">
                                <ul class="list-unstyled">
                                  <li>
                                    <h6 class="cardinal-score">Hm off Away</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">2nd BB Home</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">Aw off Home</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">2nd BB Away</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-3 p-0 team-game-away-tallies">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">6-16</h6></li>
                                  <li><h6 class="cardinal-score">6-3</h6></li>
                                  <li><h6 class="cardinal-score">11-10</h6></li>
                                  <li><h6 class="cardinal-score">3-3</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="box-red-bottom">
                          <h6 class="heading-text-white text-center">
                          TEXANS DIVISION DATA SINCE 2019
                          </h6>
                          <div class="row">
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled" style="border-right: 1px solid #ffffff">
                                <li>
                                  <h6 class="ps-2">
                                    H Favs<span class="ms-3">1-2</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    H Dogs<span class="ms-3">4-5</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    H vRvg<span class="ms-3">2-3</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled">
                                <li>
                                  <h6 class="ps-2">
                                    A Favs <span class="ms-3">0-1</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    A Dogs<span class="ms-3">7-3</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    A wRvg<span class="ms-3">3-1</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled" style="border-left: 1px solid #ffffff">
                                <li>
                                  <h6 class="ps-2">
                                    Before Div<span class="ms-1">7-14</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    2nd BB Div<span class="ms-2">1-2</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    After Div<span class="ms-2">9-11</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="row">
                    <div class="col-md-6 cardinals-table col-sm-12 pt-4 px-1">
                      <div class="box-grey-top" style="
    border: 1px solid #D3DAE4;
">
                        <div class="row">
                          <div class="col-md-3 ps-1 pe-0 team-scoring">
                            <ul class="list-unstyled">
                              <li><h6 style="
    color: #00427E;
">RUSH:  110</h6></li>
                              <li><h6 style="
    color: #00427E;
">OYPR:  4.3</h6></li>
                              <li><h6 style="
    color: #00427E;
">PASS:  202</h6></li>
                            </ul>
                          </div>
                          <div class="col-md-6 px-0 py-1 team-versus">
                            <h6>
                              <strong style="
    color: #00427E;
">INDIANAPOLIS COLTS • AFC SOUTH</strong>
                            </h6>
                            <h6>
                              <small style="
    color: #00427E;
">2022 • 4-12 | 3rd • 2023 Win Total: 9.5</small>
                            </h6>
                          </div>
                          <div class="col-md-3 pe-1 ps-0 team-scoring">
                            <ul class="list-unstyled">
                              <li><h6 style="
    color: #00427E;
">RUSH: 124</h6></li>
                              <li><h6 style="
    color: #00427E;
">DYPR:  4.1</h6></li>
                              <li><h6 style="
    color: #00427E;
">PASS: 210</h6></li>
                            </ul>
                          </div>
                        </div>
                      </div>
                      <div class="py-1">
                        <table class="table first-table-border">
                          <thead class="custom-head-txt">
                            <tr style="
                                border-top: 1px solid #000000;
                                border-bottom: 1px solid #000000;
                              ">
                              <th class="head-red-text ps-2" style="background-color: #B1BAC0;border-right: 1px solid #000000" scope="col">
                                SITE/FOE
                              </th>
                              <th class="head-red-text text-center" style="background-color: #B1BAC0;border-right: 1px solid #000000" scope="col">
                                DATE
                              </th>
                              <th class="head-red-text text-center" style="background-color: #B1BAC0;border-right: 1px solid #000000" scope="col">
                                SU
                              </th>
                              <th class="head-red-text text-center" scope="col" colspan="2" style="
    background-color: #B1BAC0;
">
                                PF-PA
                              </th>
                              <th class="head-red-text text-center" scope="col" style="
    background-color: #B1BAC0;
">
                                LINE
                              </th>
                              <th class="head-red-text text-center" scope="col" style="
    background-color: #B1BAC0;
">
                                ROLE
                              </th>
                              <th class="head-red-text text-center" style="background-color: #B1BAC0;border-left: 1px solid #000000" scope="col">
                                OU RESULTS
                              </th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #EDEEF0;
    color: #00427E;
">
                              JACKSONVILLE •
                              </th>
                              <td class="text-black-sm score">9/10</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #EDEEF0;
    color: #00427E;
">
                                SITE/ FOE
                              </th>
                              <td class="text-black-sm">DATE</td>
                              <td class="text-black-sm-noborder" colspan="4">
                                ATS SERIES
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                                GAME NO. MRT
                              </td>
                              
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #EDEEF0;
    color: #00427E;
">
                              JACKSONVILLE •
                              </th>
                              <td class="text-black-sm score">9/10</td>
                              <td class="text-black-sm-borderl ps-1">1-6 L7</td>
                              <td colspan="3"></td>
                              <td class="text-black-sm-borderl" colspan="2">0-8 ATS Game 1</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #EDEEF0;
    color: #00427E;
">
                              atHouston •
                              </th>
                              <td class="text-black-sm score">9/17</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">
                              7-3 L10 / 9-1 A
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">5-1 ATS Game 2</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #EDEEF0;
    color: #00427E;
">
                              atBaltimore
                              </th>
                              <td class="text-black-sm score">9/24</td>
                              <td colspan="4" class="text-black-sm-borderl ps-1">3-1 L4</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">6-1 ATS Game 3</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #EDEEF0;
    color: #00427E;
">
                              LA RAMS
                              </th>
                              <td class="text-black-sm score">10/1</td>
                              <td></td>
                              <td colspan="3"></td>
                              <td class="text-black-sm-borderl" colspan="2">2-6 ATS Game 4</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #EDEEF0;
    color: #00427E;
">
                              TENNESSEE •
                              </th>
                              <td class="text-black-sm score">10/8</td>
                              <td colspan="4" class="text-black-sm-borderl ps-1">0-5 L5</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #EDEEF0;
    color: #00427E;
">
                              atJacksonville •
                              </th>
                              <td class="text-black-sm score">10/15</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              1-6 L7 / 2-7 A
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">8-1 Ou Game 6</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #EDEEF0;
    color: #00427E;
">
                              CLEVELAND
                              </th>
                              <td class="text-black-sm score">10/22</td>
                              <td class="text-black-sm ps-1" colspan="4">
                            
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">4-1 SU Game 7</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #EDEEF0;
    color: #00427E;
">
                              NEW ORLEANS
                              </th>
                              <td class="text-black-sm score">10/29</td>
                              <td style="border-right: 1px solid #000000" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              0-4 ATS Game 8
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #EDEEF0;
    color: #00427E;
">
                              atCarolina
                              </th>
                              <td class="text-black-sm score">11/5</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">
                            
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              6-2 ATS Game 9
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #EDEEF0;
    color: #00427E;
">
                              n New England *
                              </th>
                              <td class="text-black-sm score">11/12</td>
                              <td colspan="4" class="text-black-sm-borderl ps-1">0-4 L4A</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              7-1 ATS Game 10
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #EDEEF0;
    color: #00427E;
">
                              7-1 ATS Game 10
                              </th>
                              <td class="text-black-sm score">11/19</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #EDEEF0;
    color: #00427E;
">
                              TAMPA BAY
                              </th>
                              <td class="text-black-sm score">11/26</td>
                              <td class="text-black-sm ps-1" colspan="4">
                           
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">2-7 oU Game 11
                              
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #EDEEF0;
    color: #00427E;
">
                              atTennessee •
                              </th>
                              <td class="text-black-sm score">12/3</td>
                              <td class="text-black-sm ps-1" colspan="4">0-5 L5</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              1-5 ATS Game 12
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #EDEEF0;
    color: #00427E;
">
                              atCincinnati
                              </th>
                              <td class="text-black-sm score">12/10</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #EDEEF0;
    color: #00427E;
">
                              PITTSBURGH S
                              </th>
                              <td class="text-black-sm score">12/16</td>
                              <td class="text-black-sm ps-1" colspan="4">0-3 L3
                              
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              1-11 oU Game 14
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #EDEEF0;
    color: #00427E;
">
                              atAtlanta
                              </th>
                              <td class="text-black-sm score">12/24</td>
                              <td class="text-black-sm ps-1" colspan="4">
                            
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              1-3 oU Game 15
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #EDEEF0;
    color: #00427E;
">
                              LAS VEGAS
                              </th>
                              <td class="text-black-sm score">12/31</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              0-3 L3H
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              0-4 ATS Game 16
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #EDEEF0;
    color: #00427E;
">
                              HOUSTON •
                              </th>
                              <td class="text-black-sm score">1/7</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              7-3 L10
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">0-2 ATS Game 17</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                    <div class="col-md-6 cardinals-col col-sm-12 pt-4 px-0">
                      <div class="box-red-top" style="
    background-color: #00427E;
">
                        <h6>COLTS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                        <h6>HOME: 5-3 • AWAY: 3-5 • FAVS: 4-5 • DOGS: 4-3</h6>
                      </div>

                      <div class="row pt-4">
                        <div class="col-md-4 helmet-img-helmet">
                          <img src="{{ asset('img/helmets/INDIANAPOLIS COLTS.png') }}" class="img-fluid d-block mx-auto" alt="Image">
                        </div>
                        <div class="col-md-8 pb-4 team-game-tendencies">
                          <div class="box-red-cardinals-top" style="
    background-color: #D3DAE4;
    border: 1px solid #00427E;
">
                            <h6 class="text-center cardinal-heading-text" style="
    color: white;
">
                            COLTS Q1 TENDENCIES
                            </h6>
                          </div>
                          <div class="row py-2 team-game-scoring">
                            <div class="col-md-9 pe-0 team-game-loss">
                              <ul class="list-unstyled">
                                <li>
                                  <h6 class="cardinal-score">
                                  7-1 HD’s off loss
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">
                                  13-3 vs Ndiv off SuATS loss
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">
                                  10-3 off div game
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">9-2 home off SuATS loss</h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-3 px-0 team-game-score">
                              <ul class="list-unstyled">
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                              </ul>
                            </div>
                          </div>
                        </div>
                        <div class="box-red-cardinals-bottom" style="
    background-color: #D3DAE4;
    border: 1px solid #00427E;
">
                          <h6 class="text-center cardinal-heading-text" style="
    color: white;
">
                          COLTS ATS RESULTS VS ALL FOES SINCE 2019
                          </h6>
                        </div>
                        <div class="row pt-2 pb-4 px-3 team-game-results">
                          <div class="col-md-4 team-game-3">
                            <div class="row">
                              <div class="col-md-6 pe-0 team-game-home">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">Home</h6></li>
                                  <li><h6 class="cardinal-score">H Fav</h6></li>
                                  <li><h6 class="cardinal-score">H Dog</h6></li>
                                  <li>
                                    <h6 class="cardinal-score">H Conf</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-6 pe-0 team-game-tallies" style="border-right: 1px solid #000000">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">14-19</h6></li>
                                  <li><h6 class="cardinal-score">11-15</h6></li>
                                  <li><h6 class="cardinal-score">13-4</h6></li>
                                  <li><h6 class="cardinal-score">8-16</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-4 team-game-3">
                            <div class="row">
                              <div class="col-md-6 pe-0 team-game-home">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">Away</h6></li>
                                  <li><h6 class="cardinal-score">A Fav</h6></li>
                                  <li><h6 class="cardinal-score">A Dog</h6></li>
                                  <li>
                                    <h6 class="cardinal-score">A Conf</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-6 pe-0 team-game-tallies">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">18-15</h6></li>
                                  <li><h6 class="cardinal-score">5-5</h6></li>
                                  <li><h6 class="cardinal-score">12-8</h6></li>
                                  <li><h6 class="cardinal-score">13-12</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-4 team-game-3" style="border-left: 1px solid #000000">
                            <div class="row">
                              <div class="col-md-9 ps-1 pe-0 team-game-home-away">
                                <ul class="list-unstyled">
                                  <li>
                                    <h6 class="cardinal-score">Hm off Away</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">2nd BB Home</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">Aw off Home</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">2nd BB Away</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-3 p-0 team-game-away-tallies">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">10-12</h6></li>
                                  <li><h6 class="cardinal-score">4-6</h6></li>
                                  <li><h6 class="cardinal-score">12-9</h6></li>
                                  <li><h6 class="cardinal-score">6-3</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="box-red-bottom" style="
    background-color: #00427E;
">
                          <h6 class="heading-text-white text-center">
                          COLTS DIVISION DATA SINCE 2019
                          </h6>
                          <div class="row">
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled" style="border-right: 1px solid #ffffff">
                                <li>
                                  <h6 class="ps-2">
                                    H Favs<span class="ms-3">4-7</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    H Dogs<span class="ms-3">0-</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    H vRvg<span class="ms-3">2-3</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled">
                                <li>
                                  <h6 class="ps-2">
                                    A Favs <span class="ms-3">2-5</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    A Dogs<span class="ms-3">2-2</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    A wRvg<span class="ms-3">2-4</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled" style="border-left: 1px solid #ffffff">
                                <li>
                                  <h6 class="ps-2">
                                    Before Div<span class="ms-1">13-9</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    2nd BB Div<span class="ms-2">2-3</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    After Div<span class="ms-2">14-6</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-----------------------------Thirtheenth Table Row End------------------------------->

          <!-----------------------------Fourtheenth Table Row Start------------------------------->
          <div class="fourtheenth_table px-0">
            <div class="container">
              <div class="row">
                <div class="col-md-6">
                  <div class="row">
                    <div class="col-md-6 cardinals-table pt-4 px-1">
                      <div class="box-grey-top">
                        <div class="row">
                          <div class="col-md-3 ps-1 pe-0 team-scoring">
                            <ul class="list-unstyled">
                              <li><h6 style="
    color: black;
">RUSH:125</h6></li>
                              <li><h6 style="
    color: black;
">OYPR:: 4.9</h6></li>
                              <li><h6 style="
    color: black;
">PASS:234</h6></li>
                            </ul>
                          </div>
                          <div class="col-md-6 px-0 py-1 team-versus">
                            <h6>
                              <strong style="
    color: black;
">JACKSONVILLE JAGUARS • AFC EAS</strong>
                            </h6>
                            <h6>
                              <small style="
    color: black;
">2022 • 9-8 | 1st • 2023 Win Total: 9.5</small>
                            </h6>
                          </div>
                          <div class="col-md-3 pe-1 ps-0 team-scoring">
                            <ul class="list-unstyled">
                              <li><h6 style="
    color: black;
">RUSH: 114</h6></li>
                              <li><h6 style="
    color: black;
">DYPR:4.1</h6></li>
                              <li><h6 style="
    color: black;
">PASS:238</h6></li>
                            </ul>
                          </div>
                        </div>
                      </div>
                      <div class="py-1">
                        <table class="table first-table-border">
                          <thead class="custom-head-txt">
                            <tr style="
                                border-top: 1px solid #000000;
                                border-bottom: 1px solid #000000;
                              ">
                              <th class="head-red-text ps-2" style="background-color: #00839C;border-right: 1px solid #000000" scope="col">
                                SITE/FOE
                              </th>
                              <th class="head-red-text text-center" style="background-color: #00839C;border-right: 1px solid #000000" scope="col">
                                DATE
                              </th>
                              <th class="head-red-text text-center" style="background-color: #00839C;border-right: 1px solid #000000" scope="col">
                                SU
                              </th>
                              <th class="head-red-text text-center" scope="col" colspan="2" style="
    background-color: #00839C;
">
                                PF-PA
                              </th>
                              <th class="head-red-text text-center" scope="col" style="
    background-color: #00839C;
">
                                LINE
                              </th>
                              <th class="head-red-text text-center" scope="col" style="
    background-color: #00839C;
">
                                ROLE
                              </th>
                              <th class="head-red-text text-center" style="background-color: #00839C;border-left: 1px solid #000000" scope="col">
                                OU RESULTS
                              </th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #9F792C;
    color: white;
">
                              at Indianapolis •
                              </th>
                              <td class="text-black-sm score">9/10</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #9F792C;
    color: white;
">
                                SITE/ FOE
                              </th>
                              <td class="text-black-sm">DATE</td>
                              <td class="text-black-sm-noborder" colspan="4">
                                ATS SERIES
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                                GAME NO. MRT
                              </td>
                              
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #9F792C;
    color: white;
">
                              at Indianapolis •
                              </th>
                              <td class="text-black-sm score">9/10</td>
                              <td class="text-black-sm-borderl ps-1">6-1 L7</td>
                              <td colspan="3"></td>
                              <td class="text-black-sm-borderl" colspan="2">4-0 Ou Game 1</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #9F792C;
    color: white;
">
                              KANSAS CITY
                              </th>
                              <td class="text-black-sm score">9/17</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">
                              1-3 L4
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">4-1 ATS Game 2</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #9F792C;
    color: white;
">
                              HOUSTON •
                              </th>
                              <td class="text-black-sm score">9/24</td>
                              <td colspan="4" class="text-black-sm-borderl ps-1">1-3 L4</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">1-4 oU Game 3</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #9F792C;
    color: white;
">
                              n Atlanta *
                              </th>
                              <td class="text-black-sm score">10/1</td>
                              <td class="text-black-sm score">0-3 L3.</td>
                              <td colspan="3" class="text-black-sm-borderl"></td>
                              <td class="text-black-sm-borderl" colspan="2">6-1 Ou Game 4</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #9F792C;
    color: white;
">
                              n Buffalo **
                              </th>
                              <td class="text-black-sm score">10/8</td>
                              <td colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">0-5 ATS Game 5</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #9F792C;
    color: white;
">
                              INDIANAPOLIS •
                              </th>
                              <td class="text-black-sm score">10/15</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              ^6-1 L7 / 7-2 H
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">1-4 oU Game 6</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #9F792C;
    color: white;
">
                              atNew Orleans T
                              </th>
                              <td class="text-black-sm score">10/19</td>
                              <td class="text-black-sm ps-1" colspan="4">
                                
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">1-4 oU Game 7</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #9F792C;
    color: white;
">
                              atPittsburgh
                              </th>
                              <td class="text-black-sm score">10/29</td>
                              <td style="border-right: 1px solid #000000" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #9F792C;
    color: white;
">
                              OPEN DATE
                              </th>
                              <td class="text-black-sm score">11/5</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">
                               
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                            
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #9F792C;
    color: white;
">
                              SAN FRANCISCO
                              </th>
                              <td class="text-black-sm score">11/12</td>
                              <td colspan="4" class="text-black-sm-borderl ps-1">0-3 L3</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              0-4 oU Game 9
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #9F792C;
    color: white;
">
                              TENNESSEE •
                              </th>
                              <td class="text-black-sm score">11/19</td>
                              <td class="text-black-sm ps-1" colspan="4">1-4 L5</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">1-7 oU Game 10</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #9F792C;
    color: white;
">
                              atHouston •
                              </th>
                              <td class="text-black-sm score">11/26</td>
                              <td class="text-black-sm ps-1" colspan="4">
                                1-3 L4
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              7-1 Ou Game 11
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #9F792C;
    color: white;
">
                              CINCINNATI M
                              </th>
                              <td class="text-black-sm score">12/4</td>
                              <td class="text-black-sm ps-1" colspan="4">3-1 L4</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              1-5 oU Game 12
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #9F792C;
    color: white;
">
                              atCleveland
                              </th>
                              <td class="text-black-sm score">12/10</td>
                              <td class="text-black-sm ps-1" colspan="4">4-0 L4</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              1-4 ATS Game 13
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #9F792C;
    color: white;
">
                              BALTIMORE
                              </th>
                              <td class="text-black-sm score">12/17</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              4-1-1 L6
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                           
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #9F792C;
    color: white;
">
                              atTampa Bay
                              </th>
                              <td class="text-black-sm score">12/24</td>
                              <td class="text-black-sm ps-1" colspan="4">
                    
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                           
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #9F792C;
    color: white;
">
                              CAROLINA
                              </th>
                              <td class="text-black-sm score">12/31</td>
                              <td class="text-black-sm ps-1" colspan="4">
                           
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                            
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #9F792C;
    color: white;
">
                              atTennessee •
                              </th>
                              <td class="text-black-sm score">1/7</td>
                              <td class="text-black-sm ps-1" colspan="4">1-4 L5
                         
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">0-2 oU Game 17</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                    <div class="col-md-6 cardinals-col pt-4 px-0">
                      <div class="box-red-top" style="
    background-color: #9F792C;
    color: white;
">
                        <h6>JAGUARS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                        <h6>HOME: 3-4 • AWAY: 5-4 • FAVS: 0-2 • DOGS: 8-6</h6>
                      </div>

                      <div class="row pt-4">
                        <div class="col-md-4 helmet-img-helmet">
                          <img src="{{ asset('img/helmets/JACKSONVILLE JAGUARS.png') }}" class="img-fluid d-block mx-auto" alt="Image">
                        </div>
                        <div class="col-md-8 pb-4 team-game-tendencies">
                          <div class="box-red-cardinals-top" style="
    background-color: #00839C;
    border: 1px solid black;
">
                            <h6 class="text-center cardinal-heading-text" style="
    color: white;
">
                            JACKSONVILLE JAGUARS
                            </h6>
                          </div>
                          <div class="row py-2 team-game-scoring">
                            <div class="col-md-9 pe-0 team-game-loss">
                              <ul class="list-unstyled">
                                <li>
                                  <h6 class="cardinal-score">
                                  0-6 division favs
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">
                                  1-6 vs foe off BB wins
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">
                                  1-6 A off SUATS loss w/ rvg
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">7-0 Ou dogs</h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-3 px-0 team-game-score">
                              <ul class="list-unstyled">
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                              </ul>
                            </div>
                          </div>
                        </div>
                        <div class="box-red-cardinals-bottom" style="
    background-color: #00839C;
    border: 1px solid black;
">
                          <h6 class="text-center cardinal-heading-text" style="
    color: white;
">
                          JAGUARS ATS RESULTS VS ALL FOES SINCE 2019
                          </h6>
                        </div>
                        <div class="row pt-2 pb-4 px-3 team-game-results">
                          <div class="col-md-4 team-game-3">
                            <div class="row">
                              <div class="col-md-6 pe-0 team-game-home">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">Home</h6></li>
                                  <li><h6 class="cardinal-score">H Fav</h6></li>
                                  <li><h6 class="cardinal-score">H Dog</h6></li>
                                  <li>
                                    <h6 class="cardinal-score">H Conf</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-6 pe-0 team-game-tallies" style="border-right: 1px solid #000000">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">13-18</h6></li>
                                  <li><h6 class="cardinal-score">1-6</h6></li>
                                  <li><h6 class="cardinal-score">12-12</h6></li>
                                  <li><h6 class="cardinal-score">12-10</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-4 team-game-3">
                            <div class="row">
                              <div class="col-md-6 pe-0 team-game-home">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">Away</h6></li>
                                  <li><h6 class="cardinal-score">A Fav</h6></li>
                                  <li><h6 class="cardinal-score">A Dog</h6></li>
                                  <li>
                                    <h6 class="cardinal-score">A Conf</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-6 pe-0 team-game-tallies">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">15-19</h6></li>
                                  <li><h6 class="cardinal-score">2-1</h6></li>
                                  <li><h6 class="cardinal-score">13-18</h6></li>
                                  <li><h6 class="cardinal-score">13-12</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-4 team-game-3" style="border-left: 1px solid #000000">
                            <div class="row">
                              <div class="col-md-9 ps-1 pe-0 team-game-home-away">
                                <ul class="list-unstyled">
                                  <li>
                                    <h6 class="cardinal-score">Hm off Away</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">2nd BB Home</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">Aw off Home</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">2nd BB Away</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-3 p-0 team-game-away-tallies">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">9-14</h6></li>
                                  <li><h6 class="cardinal-score">2-3</h6></li>
                                  <li><h6 class="cardinal-score">13-8</h6></li>
                                  <li><h6 class="cardinal-score">2-7</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="box-red-bottom" style="
    background-color: #9F792C;
    color: white;
">
                          <h6 class="heading-text-white text-center">
                          JAGUARS DIVISION DATA SINCE 2019
                          </h6>
                          <div class="row">
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled" style="border-right: 1px solid #ffffff">
                                <li>
                                  <h6 class="ps-2">
                                    H Favs<span class="ms-3">0-3</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    H Dogs<span class="ms-3">6-2</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    H vRvg<span class="ms-3">4-4</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled">
                                <li>
                                  <h6 class="ps-2">
                                    A Favs <span class="ms-3">1-1</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    A Dogs<span class="ms-3">5-5</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    A wRvg<span class="ms-3">5-3</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled" style="border-left: 1px solid #ffffff">
                                <li>
                                  <h6 class="ps-2">
                                    Before Div<span class="ms-1">8-14</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    2nd BB Div<span class="ms-2">2-5</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    After Div<span class="ms-2">8-13</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="row">
                    <div class="col-md-6 cardinals-table col-sm-12 pt-4 px-1">
                      <div class="box-grey-top" style="
    border: 1px solid #002A5C;
">
                        <div class="row">
                          <div class="col-md-3 ps-1 pe-0 team-scoring">
                            <ul class="list-unstyled">
                              <li><h6>RUSH: 125</h6></li>
                              <li><h6>OYPR:  4.4</h6></li>
                              <li><h6>PASS: 171</h6></li>
                            </ul>
                          </div>
                          <div class="col-md-6 px-0 py-1 team-versus">
                            <h6>
                              <strong>TENNESSEE TITANS • AFC SOUTH</strong>
                            </h6>
                            <h6>
                              <small>2022 • 7-10 | 2nd • 2023 Win Total: 7.5</small>
                            </h6>
                          </div>
                          <div class="col-md-3 pe-1 ps-0 team-scoring">
                            <ul class="list-unstyled">
                              <li><h6>RUSH: 77</h6></li>
                              <li><h6>DYPR: 3.4</h6></li>
                              <li><h6>PASS: 275</h6></li>
                            </ul>
                          </div>
                        </div>
                      </div>
                      <div class="py-1">
                        <table class="table first-table-border">
                          <thead class="custom-head-txt">
                            <tr style="
                                border-top: 1px solid #000000;
                                border-bottom: 1px solid #000000;
                              ">
                              <th class="head-red-text ps-2" style="border-right: 1px solid #000000" scope="col">
                                SITE/FOE
                              </th>
                              <th class="head-red-text text-center" style="border-right: 1px solid #000000" scope="col">
                                DATE
                              </th>
                              <th class="head-red-text text-center" style="border-right: 1px solid #000000" scope="col">
                                SU
                              </th>
                              <th class="head-red-text text-center" scope="col" colspan="2">
                                PF-PA
                              </th>
                              <th class="head-red-text text-center" scope="col">
                                LINE
                              </th>
                              <th class="head-red-text text-center" scope="col">
                                ROLE
                              </th>
                              <th class="head-red-text text-center" style="border-left: 1px solid #000000" scope="col">
                                OU RESULTS
                              </th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #002A5C;
    color: white;
">
                              at New Orleans
                              </th>
                              <td class="text-black-sm score">9/10</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #002A5C;
    color: white;
">
                                SITE/ FOE
                              </th>
                              <td class="text-black-sm">DATE</td>
                              <td class="text-black-sm-noborder" colspan="4">
                                ATS SERIES
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                                GAME NO. MRT
                              </td>
                              
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #002A5C;
    color: white;
">
                              at New Orleans
                              </th>
                              <td class="text-black-sm score">9/10</td>
                              <td class="text-black-sm-borderl ps-1"></td>
                              <td colspan="3"></td>
                              <td class="text-black-sm-borderl" colspan="2"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #002A5C;
    color: white;
">
                              LA CHARGERS
                              </th>
                              <td class="text-black-sm score">9/17</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">
                              1-1-3 L5
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #002A5C;
    color: white;
">
                              atCleveland
                              </th>
                              <td class="text-black-sm score">9/24</td>
                              <td colspan="4" class="text-black-sm-borderl ps-1">1-4 L5</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #002A5C;
    color: white;
">
                              CINCINNATI
                              </th>
                              <td class="text-black-sm score">10/1</td>
                              <td class="text-black-sm score">0-5 L5 / 0-3 L3H</td>
                              <td colspan="3"></td>
                              <td class="text-black-sm-borderl" colspan="2">4-1 ATS Game 4</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #002A5C;
    color: white;
">
                              atIndianapolis •
                              </th>
                              <td class="text-black-sm score">10/8</td>
                              <td colspan="4" class="text-black-sm ">5-0 L5</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">3-0 ATS Game 5</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #002A5C;
    color: white;
">
                              n BALTIMORE *
                              </th>
                              <td class="text-black-sm score">10/15</td>
                              <td class="text-black-sm ps-1" colspan="4">
                               
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">1-3 oU Game 6</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #002A5C;
    color: white;
">
                              OPEN DATE
                              </th>
                              <td class="text-black-sm score">10/22</td>
                              <td class="text-black-sm ps-1" colspan="4">
                          
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #002A5C;
    color: white;
">
                              ATLANTA
                              </th>
                              <td class="text-black-sm score">10/29</td>
                              <td style="border-right: 1px solid #000000" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              1-5 oU Game 7
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #002A5C;
    color: white;
">
                              atPittsburgh T
                              </th>
                              <td class="text-black-sm score">11/2</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">
                              0-3 L3
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              7-0 ATS Game 8
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #002A5C;
    color: white;
">
                              atTampa Bay
                              </th>
                              <td class="text-black-sm score">11/12</td>
                              <td colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                           
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #002A5C;
    color: white;
">
                              atJacksonville •
                              </th>
                              <td class="text-black-sm score">11/19</td>
                              <td class="text-black-sm ps-1" colspan="4">4-1 L5</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">6-1 Ou Game 10</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #002A5C;
    color: white;
">
                              CAROLINA
                              </th>
                              <td class="text-black-sm score">11/26</td>
                              <td class="text-black-sm ps-1" colspan="4">
                           
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              1-3 ATS Game 11
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #002A5C;
    color: white;
">
                              INDIANAPOLIS •
                              </th>
                              <td class="text-black-sm score">12/3</td>
                              <td class="text-black-sm ps-1" colspan="4">^5-0 L5</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              8-1 oU Game 12
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #002A5C;
    color: white;
">
                              atMiami M
                              </th>
                              <td class="text-black-sm score">12/11</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              4-1 ATS Game 13
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #002A5C;
    color: white;
">
                              HOUSTON •
                              </th>
                              <td class="text-black-sm score">12/17</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              1-4 L5
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              1-4 oU Game 14
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #002A5C;
    color: white;
">
                              SEATTLE
                              </th>
                              <td class="text-black-sm score">12/24</td>
                              <td class="text-black-sm ps-1" colspan="4">
                                3-0 L3
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              2-11 ATS Game 15


                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #002A5C;
    color: white;
">
                              atHouston •
                              </th>
                              <td class="text-black-sm score">12/31</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              ^1-4 L5 / 3-7 A
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #002A5C;
    color: white;
">
                              JACKSONVILLE •
                              </th>
                              <td class="text-black-sm score">1/7</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              4-1 L5
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                    <div class="col-md-6 cardinals-col col-sm-12 pt-4 px-0">
                      <div class="box-red-top" style="
    background-color: #002A5C;
    color: white;
">
                        <h6>TITANS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                        <h6>HOME: 3-4 • AWAY: 4-5 • FAVS: 1-8 • DOGS: 6-1</h6>
                      </div>

                      <div class="row pt-4">
                        <div class="col-md-4 helmet-img-helmet">
                          <img src="{{ asset('img/helmets/TENNESSEE TITANS.png') }}" class="img-fluid d-block mx-auto" alt="Image">
                        </div>
                        <div class="col-md-8 pb-4 team-game-tendencies">
                          <div class="box-red-cardinals-top" style="
    background-color: #4495D1;
">
                            <h6 class="text-center cardinal-heading-text" style="
    color: white;
">
                            TENNESSEE TITANS
                            </h6>
                          </div>
                          <div class="row py-2 team-game-scoring">
                            <div class="col-md-9 pe-0 team-game-loss">
                              <ul class="list-unstyled">
                                <li>
                                  <h6 class="cardinal-score">
                                  9-1 dogs
                                </h6></li>
                                <li>
                                  <h6 class="cardinal-score">
                                  10-2 dogs vs revenge
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">
                                  1-10 favs
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">1-6 away vs foe off loss</h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-3 px-0 team-game-score">
                              <ul class="list-unstyled">
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                              </ul>
                            </div>
                          </div>
                        </div>
                        <div class="box-red-cardinals-bottom" style="
    background-color: #4495D1;
">
                          <h6 class="text-center cardinal-heading-text" style="
    color: white;
">
                          TITANS ATS RESULTS VS ALL FOES SINCE 2019
                          </h6>
                        </div>
                        <div class="row pt-2 pb-4 px-3 team-game-results">
                          <div class="col-md-4 team-game-3">
                            <div class="row">
                              <div class="col-md-6 pe-0 team-game-home">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">Home</h6></li>
                                  <li><h6 class="cardinal-score">H Fav</h6></li>
                                  <li><h6 class="cardinal-score">H Dog</h6></li>
                                  <li>
                                    <h6 class="cardinal-score">H Conf</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-6 pe-0 team-game-tallies" style="border-right: 1px solid #000000">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">16-18</h6></li>
                                  <li><h6 class="cardinal-score">10-13</h6></li>
                                  <li><h6 class="cardinal-score">6-4</h6></li>
                                  <li><h6 class="cardinal-score">12-13</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-4 team-game-3">
                            <div class="row">
                              <div class="col-md-6 pe-0 team-game-home">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">Away</h6></li>
                                  <li><h6 class="cardinal-score">A Fav</h6></li>
                                  <li><h6 class="cardinal-score">A Dog</h6></li>
                                  <li>
                                    <h6 class="cardinal-score">A Conf</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-6 pe-0 team-game-tallies">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">20-15</h6></li>
                                  <li><h6 class="cardinal-score">7-7</h6></li>
                                  <li><h6 class="cardinal-score">13-8</h6></li>
                                  <li><h6 class="cardinal-score">15-11</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-4 team-game-3" style="border-left: 1px solid #000000">
                            <div class="row">
                              <div class="col-md-9 ps-1 pe-0 team-game-home-away">
                                <ul class="list-unstyled">
                                  <li>
                                    <h6 class="cardinal-score">Hm off Away</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">2nd BB Home</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">Aw off Home</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">2nd BB Away</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-3 p-0 team-game-away-tallies">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">11-11</h6></li>
                                  <li><h6 class="cardinal-score">5-5</h6></li>
                                  <li><h6 class="cardinal-score">10-12</h6></li>
                                  <li><h6 class="cardinal-score">9-2</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="box-red-bottom" style="
    background-color: #002A5C;
    color: white;
">
                          <h6 class="heading-text-white text-center">
                          TITANS DIVISION DATA SINCE 2019
                          </h6>
                          <div class="row">
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled" style="border-right: 1px solid #ffffff">
                                <li>
                                  <h6 class="ps-2">
                                    H Favs <span class="ms-3">5-6</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    H Dogs<span class="ms-3">0-0</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    H vRvg<span class="ms-3">1-2</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled">
                                <li>
                                  <h6 class="ps-2">
                                    A Favs <span class="ms-3">5-3</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    A Dogs<span class="ms-3">4-0</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    A wRvg<span class="ms-3">4-1</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled" style="border-left: 1px solid #ffffff">
                                <li>
                                  <h6 class="ps-2">
                                    Before Div<span class="ms-1">13-10</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    2nd BB Div<span class="ms-2">2-1</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    After Div<span class="ms-2">11-11</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-----------------------------Fourtheenth Table Row End------------------------------->

          <!-----------------------------Fifteenth Table Row Start------------------------------->
          <div class="fifteenth_table px-0">
            <div class="container">
              <div class="row">
                <div class="col-md-6">
                  <div class="row">
                    <div class="col-md-6 cardinals-table pt-4 px-1">
                      <div class="box-grey-top">
                        <div class="row">
                          <div class="col-md-3 ps-1 pe-0 team-scoring">
                            <ul class="list-unstyled">
                              <li><h6 style="
    color: #F05622;
">RUSH:  114</h6></li>
                              <li><h6 style="
    color: #F05622;
">OYPR:  4.4</h6></li>
                              <li><h6 style="
    color: #F05622;
">PASS: 211</h6></li>
                            </ul>
                          </div>
                          <div class="col-md-6 px-0 py-1 team-versus">
                            <h6>
                              <strong style="
    color: #F05622;
">DENVER BRONCOS • AFC WEST</strong>
                            </h6>
                            <h6>
                              <small style="
    color: #F05622;
">2022 • 5-12 | 4th • Win Total: 9.5</small>
                            </h6>
                          </div>
                          <div class="col-md-3 pe-1 ps-0 team-scoring">
                            <ul class="list-unstyled">
                              <li><h6 style="
    color: #F05622;
">RUSH:  110</h6></li>
                              <li><h6 style="
    color: #F05622;
">DYPR: 4.3</h6></li>
                              <li><h6 style="
    color: #F05622;
">PASS: 210</h6></li>
                            </ul>
                          </div>
                        </div>
                      </div>
                      <div class="py-1">
                        <table class="table first-table-border">
                          <thead class="custom-head-txt">
                            <tr style="
                                border-top: 1px solid #000000;
                                border-bottom: 1px solid #000000;
                              ">
                              <th class="head-red-text ps-2" style="background-color: #002A5C;border-right: 1px solid #000000" scope="col">
                                SITE/FOE
                              </th>
                              <th class="head-red-text text-center" style="background-color: #002A5C;border-right: 1px solid #000000" scope="col">
                                DATE
                              </th>
                              <th class="head-red-text text-center" style="background-color: #002A5C;border-right: 1px solid #000000" scope="col">
                                SU
                              </th>
                              <th class="head-red-text text-center" scope="col" colspan="2" style="
    background-color: #002A5C;
">
                                PF-PA
                              </th>
                              <th class="head-red-text text-center" scope="col" style="
    background-color: #002A5C;
">
                                LINE
                              </th>
                              <th class="head-red-text text-center" scope="col" style="
    background-color: #002A5C;
">
                                ROLE
                              </th>
                              <th class="head-red-text text-center" style="background-color: #002A5C;border-left: 1px solid #000000" scope="col">
                                OU RESULTS
                              </th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #F05622;
    color: white;
">
                              LAS VEGAS •
                              </th>
                              <td class="text-black-sm score">9/10</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #F05622;
    color: white;
">
                                SITE/ FOE
                              </th>
                              <td class="text-black-sm">DATE</td>
                              <td class="text-black-sm-noborder" colspan="4">
                                ATS SERIES
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                                GAME NO. MRT
                              </td>
                              
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #F05622;
    color: white;
">
                              LAS VEGAS •
                              </th>
                              <td class="text-black-sm score">9/10</td>
                              <td class="text-black-sm-borderl ps-1">0-4 L4</td>
                              <td colspan="3"></td>
                              <td class="text-black-sm-borderl" colspan="2">0-4 oU Game 1</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #F05622;
    color: white;
">
                              WASHINGTON
                              </th>
                              <td class="text-black-sm score">9/17</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">
                               
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">1-4 oU Game 2</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #F05622;
    color: white;
">
                              atMiami
                              </th>
                              <td class="text-black-sm score">9/24</td>
                              <td colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #F05622;
    color: white;
">
                              atChicago
                              </th>
                              <td class="text-black-sm score">10/1</td>
                              <td></td>
                              <td colspan="3"></td>
                              <td class="text-black-sm-borderl" colspan="2"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #F05622;
    color: white;
">
                              NY JETS
                              </th>
                              <td class="text-black-sm score">10/8</td>
                              <td colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #F05622;
    color: white;
">
                              atKansas City • T
                              </th>
                              <td class="text-black-sm score">10/12</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              3-0 L3
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">1-6 oU Game 6</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #F05622;
    color: white;
">
                              GREEN BAY
                              </th>
                              <td class="text-black-sm score">10/22</td>
                              <td class="text-black-sm ps-1" colspan="4">
                            
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #F05622;
    color: white;
">
                              KANSAS CITY •
                              </th>
                              <td class="text-black-sm score">10/29</td>
                              <td style="border-right: 1px solid #000000" colspan="4" class="text-black-sm ps-1">^3-0 L3</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              4-1 ATS Game 8
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #F05622;
    color: white;
">
                              OPEN DATE
                              </th>
                              <td class="text-black-sm score">11/5</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">
                             
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                             
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #F05622;
    color: white;
">
                              atBuffalo M
                              </th>
                              <td class="text-black-sm score">11/13</td>
                              <td colspan="4" class="text-black-sm-borderl ps-1">0-4 L4</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              1-4 Ou Game 9
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #F05622;
    color: white;
">
                              MINNESOTA
                              </th>
                              <td class="text-black-sm score">11/19</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">1-9 oU Game 10</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #F05622;
    color: white;
">
                              CLEVELAND
                              </th>
                              <td class="text-black-sm score">11/26</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              1-5 oU Game 11
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #F05622;
    color: white;
">
                              atHouston
                              </th>
                              <td class="text-black-sm score">12/3</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              13-2 ATS Game 12
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #F05622;
    color: white;
">
                              atLA CHARGERS •
                              </th>
                              <td class="text-black-sm score">12/10</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              4-0 ATS Game 13
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #F05622;
    color: white;
">
                              atDetroit S
                              </th>
                              <td class="text-black-sm score">12/16</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              3-0L3
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              1-4 ATS Game 14
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #F05622;
    color: white;
">
                              NEW ENGLAND
                              </th>
                              <td class="text-black-sm score">12/24</td>
                              <td class="text-black-sm ps-1" colspan="4">
                            
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              1-8 ATS Game 15
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #F05622;
    color: white;
">
                              LA CHARGERS •
                              </th>
                              <td class="text-black-sm score">12/31</td>
                              <td class="text-black-sm ps-1" colspan="4">
                          
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                               
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row">
                      
                              </th>
                              <td class="text-black-sm score">1/7</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              ^0-4 L4
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">2-0 Ou Game 17</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                    <div class="col-md-6 cardinals-col pt-4 px-0">
                      <div class="box-red-top" style="
    background-color: #002A5C;
">
                        <h6>BRONCOS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                        <h6>HOME: 4-4 • AWAY: 4-4 • FAVS: 3-5 • DOGS: 5-3</h6>
                      </div>

                      <div class="row pt-4">
                        <div class="col-md-4 helmet-img-helmet">
                          <img src="{{ asset('img/helmets/DENVER BRONCOS.png') }}" class="img-fluid d-block mx-auto" alt="Image">
                        </div>
                        <div class="col-md-8 pb-4 team-game-tendencies">
                          <div class="box-red-cardinals-top" style="
    background-color: #F05622;
">
                            <h6 class="text-center cardinal-heading-text" style="
    background-color: #F05622;
    color: white;
">
                            BRONCOS Q1 TENDENCIES
                            </h6>
                          </div>
                          <div class="row py-2 team-game-scoring">
                            <div class="col-md-9 pe-0 team-game-loss">
                              <ul class="list-unstyled">
                                <li>
                                  <h6 class="cardinal-score">9-1 off SuATS away win</h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">
                                  11-3 vs NDiv off loss
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">
                                  1-5 favs after Raiders
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">
                                  1-9 oU home games
                                  </h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-3 px-0 team-game-score">
                              <ul class="list-unstyled">
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                              </ul>
                            </div>
                          </div>
                        </div>
                        <div class="box-red-cardinals-bottom" style="
    background-color: #F05622;
">
                          <h6 class="text-center cardinal-heading-text" style="
    color: white;
">
                          BRONCOS ATS RESULTS VS ALL FOES SINCE 2019
                          </h6>
                        </div>
                        <div class="row pt-2 pb-4 px-3 team-game-results">
                          <div class="col-md-4 team-game-3">
                            <div class="row">
                              <div class="col-md-6 pe-0 team-game-home">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">Home</h6></li>
                                  <li><h6 class="cardinal-score">H Fav</h6></li>
                                  <li><h6 class="cardinal-score">H Dog</h6></li>
                                  <li>
                                    <h6 class="cardinal-score">H Conf</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-6 pe-0 team-game-tallies" style="border-right: 1px solid #000000">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">17-16</h6></li>
                                  <li><h6 class="cardinal-score">6-10</h6></li>
                                  <li><h6 class="cardinal-score">11-6</h6></li>
                                  <li><h6 class="cardinal-score">11-13</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-4 team-game-3">
                            <div class="row">
                              <div class="col-md-6 pe-0 team-game-home">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">Away</h6></li>
                                  <li><h6 class="cardinal-score">A Fav</h6></li>
                                  <li><h6 class="cardinal-score">A Dog</h6></li>
                                  <li>
                                    <h6 class="cardinal-score">A Conf</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-6 pe-0 team-game-tallies">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">15-17</h6></li>
                                  <li><h6 class="cardinal-score">2-5</h6></li>
                                  <li><h6 class="cardinal-score">13-12</h6></li>
                                  <li><h6 class="cardinal-score">11-12</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-4 team-game-3" style="border-left: 1px solid #000000">
                            <div class="row">
                              <div class="col-md-9 ps-1 pe-0 team-game-home-away">
                                <ul class="list-unstyled">
                                  <li>
                                    <h6 class="cardinal-score">Hm off Away</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">2nd BB Home</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">Aw off Home</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">2nd BB Away</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-3 p-0 team-game-away-tallies">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">12-11</h6></li>
                                  <li><h6 class="cardinal-score">4-5</h6></li>
                                  <li><h6 class="cardinal-score">9-10</h6></li>
                                  <li><h6 class="cardinal-score">5-4</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="box-red-bottom" style="
    background-color: #002A5C;
">
                          <h6 class="heading-text-white text-center">
                          BRONCOS DIVISION DATA SINCE 2019
                          </h6>
                          <div class="row">
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled" style="border-right: 1px solid #ffffff">
                                <li>
                                  <h6 class="ps-2">
                                    H Favs<span class="ms-3">0-4</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    H Dogs<span class="ms-3">6-2</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    H vRvg<span class="ms-3">4-6</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled">
                                <li>
                                  <h6 class="ps-2">
                                    A Favs <span class="ms-3">0-2</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    A Dogs<span class="ms-3">4-6</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    A wRvg<span class="ms-3">4-5</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled" style="border-left: 1px solid #ffffff">
                                <li>
                                  <h6 class="ps-2">
                                    Before Div<span class="ms-1">8-15</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    2nd BB Div<span class="ms-2">3-3</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    After Div<span class="ms-2">12-8</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="row">
                    <div class="col-md-6 cardinals-table col-sm-12 pt-4 px-1">
                      <div class="box-grey-top">
                        <div class="row">
                          <div class="col-md-3 ps-1 pe-0 team-scoring">
                            <ul class="list-unstyled">
                              <li><h6>RUSH: 116</h6></li>
                              <li><h6>OYPR: 4.7</h6></li>
                              <li><h6>PASS: 289</h6></li>
                            </ul>
                          </div>
                          <div class="col-md-6 px-0 py-1 team-versus">
                            <h6>
                              <strong>KANSAS CITY CHIEFS • AFC WEST</strong>
                            </h6>
                            <h6>
                              <small>2022 • 14-3 | 1st • Win Total: 11.5</small>
                            </h6>
                          </div>
                          <div class="col-md-3 pe-1 ps-0 team-scoring">
                            <ul class="list-unstyled">
                              <li><h6>RUSH:108</h6></li>
                              <li><h6>DYPR:  4.4</h6></li>
                              <li><h6>PASS:  225/h6&gt;</h6></li>
                            </ul>
                          </div>
                        </div>
                      </div>
                      <div class="py-1">
                        <table class="table first-table-border">
                          <thead class="custom-head-txt">
                            <tr style="
                                border-top: 1px solid #000000;
                                border-bottom: 1px solid #000000;
                              ">
                              <th class="head-red-text ps-2" style="background-color: #FFC20E;border-right: 1px solid #000000" scope="col">
                                SITE/FOE
                              </th>
                              <th class="head-red-text text-center" style="background-color: #FFC20E;border-right: 1px solid #000000" scope="col">
                                DATE
                              </th>
                              <th class="head-red-text text-center" style="background-color: #FFC20E;border-right: 1px solid #000000" scope="col">
                                SU
                              </th>
                              <th class="head-red-text text-center" scope="col" colspan="2" style="
    background-color: #FFC20E;
">
                                PF-PA
                              </th>
                              <th class="head-red-text text-center" scope="col" style="
    background-color: #FFC20E;
">
                                LINE
                              </th>
                              <th class="head-red-text text-center" scope="col" style="
    background-color: #FFC20E;
">
                                ROLE
                              </th>
                              <th class="head-red-text text-center" style="background-color: #FFC20E;border-left: 1px solid #000000" scope="col">
                                OU RESULTS
                              </th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #E31837;
    color: white;
">
                              DETROIT T
                              </th>
                              <td class="text-black-sm score">9/7</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #E31837;
    color: white;
">
                                SITE/ FOE
                              </th>
                              <td class="text-black-sm">DATE</td>
                              <td class="text-black-sm-noborder" colspan="4">
                                ATS SERIES
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                                GAME NO. MRT
                              </td>
                              
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #E31837;
    color: white;
">
                              DETROIT T
                              </th>
                              <td class="text-black-sm score">9/7</td>
                              <td class="text-black-sm-borderl ps-1">3-1 L4</td>
                              <td colspan="3"></td>
                              <td class="text-black-sm-borderl" colspan="2"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #E31837;
    color: white;
">
                              atJacksonville
                              </th>
                              <td class="text-black-sm score">9/17</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">
                             
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #E31837;
    color: white;
">
                              CHICAGO
                              </th>
                              <td class="text-black-sm score">9/24</td>
                              <td colspan="4" class="text-black-sm-borderl ps-1">3-1 L4</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">4-0 ATS Game 3</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #E31837;
    color: white;
">
                              atNY Jets
                              </th>
                              <td class="text-black-sm score">10/1</td>
                              <td></td>
                              <td colspan="3"></td>
                              <td class="text-black-sm-borderl" colspan="2"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #E31837;
    color: white;
">
                              atMinnesota
                              </th>
                              <td class="text-black-sm score">10/8</td>
                              <td colspan="4" class="text-black-sm ps-1">0-3 L3</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">0-4 ATS Game 5</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #E31837;
    color: white;
">
                              DENVER • T
                              </th>
                              <td class="text-black-sm score">10/12</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              1-5 L6 / 3-7 H
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">2-8 oU Game 6</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #E31837;
    color: white;
">
                              LA CHARGERS •
                              </th>
                              <td class="text-black-sm score">10/22</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              0-3 L3
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">4-1 ATS Game 7</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #E31837;
    color: white;
">
                              atDenver •
                              </th>
                              <td class="text-black-sm score">10/29</td>
                              <td style="border-right: 1px solid #000000" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              1-4 ATS Game 8
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #E31837;
    color: white;
">
                              n MIAMI *
                              </th>
                              <td class="text-black-sm score">11/5</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">
                               
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              5-0 SU Game 9
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #E31837;
    color: white;
">
                              OPEN DATE
                              </th>
                              <td class="text-black-sm score">11/12</td>
                              <td colspan="4" class="text-black-sm-borderl ps-1">4-0 L4</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                               
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #E31837;
    color: white;
">
                              PHILADELPHIA M
                              </th>
                              <td class="text-black-sm score">11/20</td>
                              <td class="text-black-sm ps-1" colspan="4">3-1 L4</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">1-6 ATS Game 10</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #E31837;
    color: white;
">
                              atLas Vegas •
                              </th>
                              <td class="text-black-sm score">11/26</td>
                              <td class="text-black-sm ps-1" colspan="4">
                                0-3 L4
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              0-4 oU Game 11
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #E31837;
    color: white;
">
                              atGreen Bay
                              </th>
                              <td class="text-black-sm score">12/3</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              0-4 oU Game 12
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #E31837;
    color: white;
">
                              BUFFALO
                              </th>
                              <td class="text-black-sm score">12/10</td>
                              <td class="text-black-sm ps-1" colspan="4">4-1 L5</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              4-1 Ou Game 13
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #E31837;
    color: white;
">
                              atNew England M
                              </th>
                              <td class="text-black-sm score">12/18</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              ^3-1 L4 / 7-3 H
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              4-1 Ou Game 14
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #E31837;
    color: white;
">
                              LAS VEGAS • M
                              </th>
                              <td class="text-black-sm score">12/25</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              1-3 L4
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #E31837;
    color: white;
">
                              CINCINNATI
                              </th>
                              <td class="text-black-sm score">12/31</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              1-5 L6 / 7-2 A
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              6-1 Ou Game 16
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #E31837;
    color: white;
">
                              atLA Chargers •
                              </th>
                              <td class="text-black-sm score">1/7</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              1-5 L6H
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">2-0 SU Game 17</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                    <div class="col-md-6 cardinals-col col-sm-12 pt-4 px-0">
                      <div class="box-red-top">
                        <h6>CHIEFS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                        <h6>HOME: 3-3 • AWAY: 6-4 • FAVS: 7-7 • DOGS: 2-0</h6>
                      </div>

                      <div class="row pt-4">
                        <div class="col-md-4 helmet-img-helmet">
                          <img src="{{ asset('img/helmets/KANSAS CITY CHIEFS.png') }}" class="img-fluid d-block mx-auto" alt="Image">
                        </div>
                        <div class="col-md-8 pb-4 team-game-tendencies">
                          <div class="box-red-cardinals-top">
                            <h6 class="text-center cardinal-heading-text">
                              CARDINALS Q1 TRENDS
                            </h6>
                          </div>
                          <div class="row py-2 team-game-scoring">
                            <div class="col-md-9 pe-0 team-game-loss">
                              <ul class="list-unstyled">
                                <li>
                                  <h6 class="cardinal-score">
                                  5-1 vs NFC foes
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">
                                  9-2 vs AFC East
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">
                                  1-5 favs off win
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">14-4 Ou vs NDiv foes</h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-3 px-0 team-game-score">
                              <ul class="list-unstyled">
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                              </ul>
                            </div>
                          </div>
                        </div>
                        <div class="box-red-cardinals-bottom">
                          <h6 class="text-center cardinal-heading-text">
                          CHIEFS ATS RESULTS VS ALL FOES SINCE 2019

                          </h6>
                        </div>
                        <div class="row pt-2 pb-4 px-3 team-game-results">
                          <div class="col-md-4 team-game-3">
                            <div class="row">
                              <div class="col-md-6 pe-0 team-game-home">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">Home</h6></li>
                                  <li><h6 class="cardinal-score">H Fav</h6></li>
                                  <li><h6 class="cardinal-score">H Dog</h6></li>
                                  <li>
                                    <h6 class="cardinal-score">H Conf</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-6 pe-0 team-game-tallies" style="border-right: 1px solid #000000">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">21-21</h6></li>
                                  <li><h6 class="cardinal-score">20-18</h6></li>
                                  <li><h6 class="cardinal-score">1-3</h6></li>
                                  <li><h6 class="cardinal-score">17-16</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-4 team-game-3">
                            <div class="row">
                              <div class="col-md-6 pe-0 team-game-home">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">Away</h6></li>
                                  <li><h6 class="cardinal-score">A Fav</h6></li>
                                  <li><h6 class="cardinal-score">A Dog</h6></li>
                                  <li>
                                    <h6 class="cardinal-score">A Conf</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-6 pe-0 team-game-tallies">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">16-16</h6></li>
                                  <li><h6 class="cardinal-score">13-16</h6></li>
                                  <li><h6 class="cardinal-score">3-0</h6></li>
                                  <li><h6 class="cardinal-score">10-13</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-4 team-game-3" style="border-left: 1px solid #000000">
                            <div class="row">
                              <div class="col-md-9 ps-1 pe-0 team-game-home-away">
                                <ul class="list-unstyled">
                                  <li>
                                    <h6 class="cardinal-score">Hm off Away</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">2nd BB Home</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">Aw off Home</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">2nd BB Away</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-3 p-0 team-game-away-tallies">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">10-11</h6></li>
                                  <li><h6 class="cardinal-score">9-9</h6></li>
                                  <li><h6 class="cardinal-score">10-11</h6></li>
                                  <li><h6 class="cardinal-score">4-5</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="box-red-bottom">
                          <h6 class="heading-text-white text-center">
                          CHIEFS DIVISION DATA SINCE 2019
                          </h6>
                          <div class="row">
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled" style="border-right: 1px solid #ffffff">
                                <li>
                                  <h6 class="ps-2">
                                    H Favs<span class="ms-3">5-6</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    H Dogs<span class="ms-3">0-1</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    H vRvg<span class="ms-3">0-1</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled">
                                <li>
                                  <h6 class="ps-2">
                                    A Favs <span class="ms-3">6-5</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    A Dogs<span class="ms-3">0-0</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    A wRvg<span class="ms-3">1-1</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled" style="border-left: 1px solid #ffffff">
                                <li>
                                  <h6 class="ps-2">
                                    Before Div<span class="ms-1">14-10</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    2nd BB Div<span class="ms-2">4-0</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    After Div<span class="ms-2">16-8</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-----------------------------Fifteenth Table Row End------------------------------->

          <!-----------------------------Sixteenth Table Row Start------------------------------->
          <div class="sixteenth_table px-0">
            <div class="container">
              <div class="row">
                <div class="col-md-6">
                  <div class="row">
                    <div class="col-md-6 cardinals-table pt-4 px-1">
                      <div class="box-grey-top" style="
    border: 1px solid #6D8295;
">
                        <div class="row">
                          <div class="col-md-3 ps-1 pe-0 team-scoring">
                            <ul class="list-unstyled">
                              <li><h6 style="
    color: black;
">RUSH: 121</h6></li>
                              <li><h6 style="
    color: black;
">OYPR: 4.8</h6></li>
                              <li><h6 style="
    color: black;
">PASS: 231</h6></li>
                            </ul>
                          </div>
                          <div class="col-md-6 px-0 py-1 team-versus">
                            <h6>
                              <strong style="
    color: black;
">LAS VEGAS RAIDERS • AFC WEST</strong>
                            </h6>
                            <h6>
                              <small style="
    color: black;
">2022 • 6-11 | 3rd • Win Total: 11.5</small>
                            </h6>
                          </div>
                          <div class="col-md-3 pe-1 ps-0 team-scoring">
                            <ul class="list-unstyled">
                              <li><h6 style="
    color: black;
">RUSH:  123</h6></li>
                              <li><h6 style="
    color: black;
">DYPR: 4.5</h6></li>
                              <li><h6 style="
    color: black;
">PASS: 243</h6></li>
                            </ul>
                          </div>
                        </div>
                      </div>
                      <div class="py-1">
                        <table class="table first-table-border">
                          <thead class="custom-head-txt">
                            <tr style="
                                border-top: 1px solid #000000;
                                border-bottom: 1px solid #000000;
                              ">
                              <th class="head-red-text ps-2" style="background-color: #6D8295;border-right: 1px solid #000000" scope="col">
                                SITE/FOE
                              </th>
                              <th class="head-red-text text-center" style="background-color: #6D8295;border-right: 1px solid #000000" scope="col">
                                DATE
                              </th>
                              <th class="head-red-text text-center" style="background-color: #6D8295;border-right: 1px solid #000000" scope="col">
                                SU
                              </th>
                              <th class="head-red-text text-center" scope="col" colspan="2" style="
    background-color: #6D8295;
">
                                PF-PA
                              </th>
                              <th class="head-red-text text-center" scope="col" style="
    background-color: #6D8295;
">
                                LINE
                              </th>
                              <th class="head-red-text text-center" scope="col" style="
    background-color: #6D8295;
">
                                ROLE
                              </th>
                              <th class="head-red-text text-center" style="background-color: #6D8295;border-left: 1px solid #000000" scope="col">
                                OU RESULTS
                              </th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: black;
    color: white;
">
                              at Denver •
                              </th>
                              <td class="text-black-sm score">9/10</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: black;
    color: white;
">
                                SITE/ FOE
                              </th>
                              <td class="text-black-sm">DATE</td>
                              <td class="text-black-sm-noborder" colspan="4">
                                ATS SERIES
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                                GAME NO. MRT
                              </td>
                              
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: black;
    color: white;
">
                              at Denver •
                              </th>
                              <td class="text-black-sm score">9/10</td>
                              <td class="text-black-sm-borderl ps-1">4-0 L4</td>
                              <td colspan="3"></td>
                              <td class="text-black-sm-borderl" colspan="2"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: black;
    color: white;
">
                              atBuffalo
                              </th>
                              <td class="text-black-sm score">9/17</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">
                            
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">1-4 oU Game 2</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: black;
    color: white;
">
                              PITTSBURGH
                              </th>
                              <td class="text-black-sm score">9/24</td>
                              <td colspan="4" class="text-black-sm-borderl ps-1">4-1 L5</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">0-6 ATS Game 3</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: black;
    color: white;
">
                              atLA Chargers •
                              </th>
                              <td class="text-black-sm score">10/1</td>
                              <td></td>
                              <td colspan="3"></td>
                              <td class="text-black-sm-borderl" colspan="2">4-1 Ou Game 4</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: black;
    color: white;
">
                              GREEN BAY M
                              </th>
                              <td class="text-black-sm score">10/9</td>
                              <td colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: black;
    color: white;
">
                              NEW ENGLAND
                              </th>
                              <td class="text-black-sm score">10/15</td>
                              <td class="text-black-sm ps-1" colspan="4">
                          
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">4-0 Ou Game 6</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: black;
    color: white;
">
                              atChicago
                              </th>
                              <td class="text-black-sm score">10/22</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: black;
    color: white;
">
                              atDetroit M
                              </th>
                              <td class="text-black-sm score">10/30</td>
                              <td style="border-right: 1px solid #000000" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: black;
    color: white;
">
                              NY GIANTS
                              </th>
                              <td class="text-black-sm score">11/5</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">
                               
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              8-2 Ou Game 9
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: black;
    color: white;
">
                              NY JETS
                              </th>
                              <td class="text-black-sm score">11/12</td>
                              <td colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                               
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: black;
    color: white;
">
                              atMiami
                              </th>
                              <td class="text-black-sm score">11/19</td>
                              <td class="text-black-sm ps-1" colspan="4">1-3-1 L5</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: black;
    color: white;
">
                              KANSAS CITY •  
                              </th>
                              <td class="text-black-sm score">11/26</td>
                              <td class="text-black-sm ps-1" colspan="4">
                                1-3 L4
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                               
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: black;
    color: white;
">
                              OPEN DATE
                              </th>
                              <td class="text-black-sm score">12/3</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              0-4 ATS Game 13
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: black;
    color: white;
">
                              MINNESOTA
                              </th>
                              <td class="text-black-sm score">12/10</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              1-4 ATS Game 14
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: black;
    color: white;
">
                              LA CHARGERS T
                              </th>
                              <td class="text-black-sm score">12/14</td>
                              <td class="text-black-sm ps-1" colspan="4">
                            
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              6-1 ATS Game 15
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: black;
    color: white;
">
                              atKansas City • M
                              </th>
                              <td class="text-black-sm score">12/25</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              ^1-3 L4 / 3-7 A
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                               
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: black;
    color: white;
">
                              atIndianapolis
                              </th>
                              <td class="text-black-sm score">12/31</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              3-0 L3
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: black;
    color: white;
">
                              DENVER •
                              </th>
                              <td class="text-black-sm score">1/7</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              ^4-0 L4
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                    <div class="col-md-6 cardinals-col pt-4 px-0">
                      <div class="box-red-top" style="
    background-color: black;
    color: white;
">
                        <h6>RAIDERS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                        <h6>HOME: 4-4 • AWAY: 3-5 • FAVS: 2-3 • DOGS: 5-6</h6>
                      </div>

                      <div class="row pt-4">
                        <div class="col-md-4 helmet-img-helmet">
                          <img src="{{ asset('img/helmets/LAS VEGAS RAIDERS.png') }}" class="img-fluid d-block mx-auto" alt="Image">
                        </div>
                        <div class="col-md-8 pb-4 team-game-tendencies">
                          <div class="box-red-cardinals-top" style="
    background-color: #6D8295;
    border: 1px solid black;
">
                            <h6 class="text-center cardinal-heading-text" style="
    color: white;
">
                            RAIDERS Q1 TENDENCIES
                            </h6>
                          </div>
                          <div class="row py-2 team-game-scoring">
                            <div class="col-md-9 pe-0 team-game-loss">
                              <ul class="list-unstyled">
                                <li>
                                  <h6 class="cardinal-score">
                                  0-7 sub 500 off div game
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">
                                  0-7 favs off div game
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">
                                  4-16 vs foe off $ATS loss
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">32-12 Ou vs NDiv AFC foe</h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-3 px-0 team-game-score">
                              <ul class="list-unstyled">
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                              </ul>
                            </div>
                          </div>
                        </div>
                        <div class="box-red-cardinals-bottom" style="
    background-color: #6D8295;
    border: 1px solid black;
">
                          <h6 class="text-center cardinal-heading-text" style="
    color: white;
">
                          RAIDERS ATS RESULTS VS ALL FOES SINCE 2019
                          </h6>
                        </div>
                        <div class="row pt-2 pb-4 px-3 team-game-results">
                          <div class="col-md-4 team-game-3">
                            <div class="row">
                              <div class="col-md-6 pe-0 team-game-home">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">Home</h6></li>
                                  <li><h6 class="cardinal-score">H Fav</h6></li>
                                  <li><h6 class="cardinal-score">H Dog</h6></li>
                                  <li>
                                    <h6 class="cardinal-score">H Conf</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-6 pe-0 team-game-tallies" style="border-right: 1px solid #000000">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">16-16</h6></li>
                                  <li><h6 class="cardinal-score">7-8</h6></li>
                                  <li><h6 class="cardinal-score">9-8</h6></li>
                                  <li><h6 class="cardinal-score">12-12</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-4 team-game-3">
                            <div class="row">
                              <div class="col-md-6 pe-0 team-game-home">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">Away</h6></li>
                                  <li><h6 class="cardinal-score">A Fav</h6></li>
                                  <li><h6 class="cardinal-score">A Dog</h6></li>
                                  <li>
                                    <h6 class="cardinal-score">A Conf</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-6 pe-0 team-game-tallies">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">15-19</h6></li>
                                  <li><h6 class="cardinal-score">2-10</h6></li>
                                  <li><h6 class="cardinal-score">13-9</h6></li>
                                  <li><h6 class="cardinal-score">12-13</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-4 team-game-3" style="border-left: 1px solid #000000">
                            <div class="row">
                              <div class="col-md-9 ps-1 pe-0 team-game-home-away">
                                <ul class="list-unstyled">
                                  <li>
                                    <h6 class="cardinal-score">Hm off Away</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">2nd BB Home</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">Aw off Home</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">2nd BB Away</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-3 p-0 team-game-away-tallies">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">11-10</h6></li>
                                  <li><h6 class="cardinal-score">3-6</h6></li>
                                  <li><h6 class="cardinal-score">9-13</h6></li>
                                  <li><h6 class="cardinal-score">5-4</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="box-red-bottom" style="
    background-color: black;
    color: white;
">
                          <h6 class="heading-text-white text-center">
                          RAIDERS DIVISION DATA SINCE 2019
                          </h6>
                          <div class="row">
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled" style="border-right: 1px solid #ffffff">
                                <li>
                                  <h6 class="ps-2">
                                    H Favs<span class="ms-3">3-1</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    H Dogs<span class="ms-3">5-3</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    H vRvg<span class="ms-3">4-3</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled">
                                <li>
                                  <h6 class="ps-2">
                                    A Favs <span class="ms-3">1-1</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    A Dogs<span class="ms-3">6-4</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    A wRvg<span class="ms-3">2-3</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled" style="border-left: 1px solid #ffffff">
                                <li>
                                  <h6 class="ps-2">
                                    Before Div<span class="ms-1">11-11</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    2nd BB Div<span class="ms-2">4-1</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    After Div<span class="ms-2">9-12</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="row">
                    <div class="col-md-6 cardinals-table col-sm-12 pt-4 px-1">
                      <div class="box-grey-top">
                        <div class="row">
                          <div class="col-md-3 ps-1 pe-0 team-scoring">
                            <ul class="list-unstyled">
                              <li><h6 style="
    color: #0080C6;
">RUSH:88</h6></li>
                              <li><h6 style="
    color: #0080C6;
">OYPR: 3.7</h6></li>
                              <li><h6 style="
    color: #0080C6;
">PASS: 269</h6></li>
                            </ul>
                          </div>
                          <div class="col-md-6 px-0 py-1 team-versus">
                            <h6>
                              <strong style="
    color: #0080C6;
">LOS ANGELES CHARGERS • AFC WEST</strong>
                            </h6>
                            <h6>
                              <small style="
    color: #0080C6;
">2022 • 10-7 | 2nd • Win Total: 8.5</small>
                            </h6>
                          </div>
                          <div class="col-md-3 pe-1 ps-0 team-scoring">
                            <ul class="list-unstyled">
                              <li><h6 style="
    color: #0080C6;
">RUSH:144</h6></li>
                              <li><h6 style="
    color: #0080C6;
">DYPR: 5.4</h6></li>
                              <li><h6 style="
    color: #0080C6;
">PASS: 204</h6></li>
                            </ul>
                          </div>
                        </div>
                      </div>
                      <div class="py-1">
                        <table class="table first-table-border">
                          <thead class="custom-head-txt">
                            <tr style="
                                border-top: 1px solid #000000;
                                border-bottom: 1px solid #000000;
                              ">
                              <th class="head-red-text ps-2" style="background-color: #FFC20E;border-right: 1px solid #000000" scope="col">
                                SITE/FOE
                              </th>
                              <th class="head-red-text text-center" style="background-color: #FFC20E;border-right: 1px solid #000000" scope="col">
                                DATE
                              </th>
                              <th class="head-red-text text-center" style="background-color: #FFC20E;border-right: 1px solid #000000" scope="col">
                                SU
                              </th>
                              <th class="head-red-text text-center" scope="col" colspan="2" style="
    background-color: #FFC20E;
">
                                PF-PA
                              </th>
                              <th class="head-red-text text-center" scope="col" style="
    background-color: #FFC20E;
">
                                LINE
                              </th>
                              <th class="head-red-text text-center" scope="col" style="
    background-color: #FFC20E;
">
                                ROLE
                              </th>
                              <th class="head-red-text text-center" style="background-color: #FFC20E;border-left: 1px solid #000000" scope="col">
                                OU RESULTS
                              </th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #0080C6;
    color: white;
">
                              MIAMI
                              </th>
                              <td class="text-black-sm score">9/10</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #0080C6;
    color: white;
">
                                SITE/ FOE
                              </th>
                              <td class="text-black-sm">DATE</td>
                              <td class="text-black-sm-noborder" colspan="4">
                                ATS SERIES
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                                GAME NO. MRT
                              </td>
                              
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #0080C6;
    color: white;
">
                              MIAMI
                              </th>
                              <td class="text-black-sm score">9/10</td>
                              <td class="text-black-sm-borderl ps-1">4-0 L4</td>
                              <td colspan="3"></td>
                              <td class="text-black-sm-borderl" colspan="2"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #0080C6;
    color: white;
">
                              atTennessee
                              </th>
                              <td class="text-black-sm score">9/17</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">
                              1-1-3 L5
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">0-4 oU Game 2</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #0080C6;
    color: white;
">
                              atMinnesota
                              </th>
                              <td class="text-black-sm score">9/24</td>
                              <td colspan="4" class="text-black-sm-borderl ps-1">0-3 L3</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">1-7 ATS Game 3</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #0080C6;
    color: white;
">
                              LAS VEGAS •
                              </th>
                              <td class="text-black-sm score">10/1</td>
                              <td></td>
                              <td colspan="3"></td>
                              <td class="text-black-sm-borderl" colspan="2">4-0 ATS Game 4</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #0080C6;
    color: white;
">
                              OPEN DATE
                              </th>
                              <td class="text-black-sm score">10/8</td>
                              <td colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3"></td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #0080C6;
    color: white;
">
                              DALLAS M
                              </th>
                              <td class="text-black-sm score">10/16</td>
                              <td class="text-black-sm ps-1" colspan="4">
                          
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">5-1 ATS Game 5</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #0080C6;
    color: white;
">
                              atKansas City •
                              </th>
                              <td class="text-black-sm score">10/22</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              5-1 L6
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">2-6 oU Game 6</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #0080C6;
    color: white;
">
                              CHICAGO
                              </th>
                              <td class="text-black-sm score">10/29</td>
                              <td style="border-right: 1px solid #000000" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              0-4 ATS Game 7
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #0080C6;
    color: white;
">
                              atNY Jets M
                              </th>
                              <td class="text-black-sm score">11/6</td>
                              <td class="text-black-sm-borderl ps-1" colspan="4">
                             
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              4-1 ATS Game 8
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #0080C6;
    color: white;
">
                              DETROIT
                              </th>
                              <td class="text-black-sm score">11/12</td>
                              <td colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              1-5 oU Game 9
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #0080C6;
    color: white;
">
                              atGreen Bay
                              </th>
                              <td class="text-black-sm score">11/19</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">6-1 Ou Game 10</td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #0080C6;
    color: white;
">
                              BALTIMORE
                              </th>
                              <td class="text-black-sm score">11/26</td>
                              <td class="text-black-sm ps-1" colspan="4">
                                1-3 L4
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              0-4 ATS Game 11
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #0080C6;
    color: white;
">
                              atNew England
                              </th>
                              <td class="text-black-sm score">12/3</td>
                              <td class="text-black-sm ps-1" colspan="4">0-5 L5</td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              2-6 ATS Game 12
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #0080C6;
    color: white;
">
                              DENVER •
                              </th>
                              <td class="text-black-sm score">12/10</td>
                              <td class="text-black-sm ps-1" colspan="4"></td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              4-0 ATS Game 13
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #0080C6;
    color: white;
">
                              atLas Vegas • T
                              </th>
                              <td class="text-black-sm score">12/14</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              4-1 Ou Game 14
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #0080C6;
    color: white;
">
                              BUFFALO S
                              </th>
                              <td class="text-black-sm score">12/23</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              3-1 L4
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              1-7 oU Game 15
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight ps-2" scope="row" style="
    background-color: #0080C6;
    color: white;
">
                              atDenver •
                              </th>
                              <td class="text-black-sm score">12/31</td>
                              <td class="text-black-sm ps-1" colspan="4">
                                5-1 L6
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">
                              5-1 ATS Game 16
                              </td>
                            </tr>
                            <tr class="divider-bottom">
                              <th class="text-grey-highlight-up ps-3" scope="row" style="
    background-color: #0080C6;
    color: white;
">
                              KANSAS CITY •
                              </th>
                              <td class="text-black-sm score">1/7</td>
                              <td class="text-black-sm ps-1" colspan="4">
                              ^5-1 L6 / 7-2 H
                              </td>
                              <td class="text-black-sm-borderl ps-1" colspan="3">2-0 Ou Game 17</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                    <div class="col-md-6 cardinals-col col-sm-12 pt-4 px-0">
                      <div class="box-red-top" style="
    background-color: #0080C6;
    color: white;
">
                        <h6>RCHARGERS Q1 • ATS RESULTS GAMES 1-4 2019</h6>
                        <h6>HOME: 4-4 • AWAY: 6-1 • FAVS: 5-4 • DOGS: 5-0</h6>
                      </div>

                      <div class="row pt-4">
                        <div class="col-md-4 helmet-img-helmet">
                          <img src="{{ asset('img/helmets/LOS ANGELES CHARGERS.png') }}" class="img-fluid d-block mx-auto" alt="Image">
                        </div>
                        <div class="col-md-8 pb-4 team-game-tendencies">
                          <div class="box-red-cardinals-top" style="
    background-color: #FFC20E;
">
                            <h6 class="text-center cardinal-heading-text" style="
    color: white;
">
                            CHARGERS Q1 TENDENCIES
                            </h6>
                          </div>
                          <div class="row py-2 team-game-scoring">
                            <div class="col-md-9 pe-0 team-game-loss">
                              <ul class="list-unstyled">
                                <li>
                                  <h6 class="cardinal-score">
                                  CHARGERS Q1 TENDENCIES
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">
                                  5-0 away off home
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">
                                  5-1 Game One vs NDiv
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="cardinal-score">2-8 vs NFC foes</h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-3 px-0 team-game-score">
                              <ul class="list-unstyled">
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                                <li><h6 class="cardinal-score">( 0-0 )</h6></li>
                              </ul>
                            </div>
                          </div>
                        </div>
                        <div class="box-red-cardinals-bottom" style="
    background-color: #FFC20E;
">
                          <h6 class="text-center cardinal-heading-text" style="
    color: white;
">
                          CHARGERS ATS RESULTS VS ALL FOES SINCE 2019
                        </h6></div>
                        <div class="row pt-2 pb-4 px-3 team-game-results">
                          <div class="col-md-4 team-game-3">
                            <div class="row">
                              <div class="col-md-6 pe-0 team-game-home">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">Home</h6></li>
                                  <li><h6 class="cardinal-score">H Fav</h6></li>
                                  <li><h6 class="cardinal-score">H Dog</h6></li>
                                  <li>
                                    <h6 class="cardinal-score">H Conf</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-6 pe-0 team-game-tallies" style="border-right: 1px solid #000000">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">14-17</h6></li>
                                  <li><h6 class="cardinal-score">10-14</h6></li>
                                  <li><h6 class="cardinal-score">4-3</h6></li>
                                  <li><h6 class="cardinal-score">10-12</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-4 team-game-3">
                            <div class="row">
                              <div class="col-md-6 pe-0 team-game-home">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">Away</h6></li>
                                  <li><h6 class="cardinal-score">A Fav</h6></li>
                                  <li><h6 class="cardinal-score">A Dog</h6></li>
                                  <li>
                                    <h6 class="cardinal-score">A Conf</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-6 pe-0 team-game-tallies">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">16-14</h6></li>
                                  <li><h6 class="cardinal-score">7-8</h6></li>
                                  <li><h6 class="cardinal-score">9-5</h6></li>
                                  <li><h6 class="cardinal-score">9-12</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-4 team-game-3" style="border-left: 1px solid #000000">
                            <div class="row">
                              <div class="col-md-9 ps-1 pe-0 team-game-home-away">
                                <ul class="list-unstyled">
                                  <li>
                                    <h6 class="cardinal-score">Hm off Away</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">2nd BB Home</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">Aw off Home</h6>
                                  </li>
                                  <li>
                                    <h6 class="cardinal-score">2nd BB Away</h6>
                                  </li>
                                </ul>
                              </div>
                              <div class="col-md-3 p-0 team-game-away-tallies">
                                <ul class="list-unstyled">
                                  <li><h6 class="cardinal-score">9-11 </h6></li>
                                  <li><h6 class="cardinal-score">2-6</h6></li>
                                  <li><h6 class="cardinal-score">11-11</h6></li>
                                  <li><h6 class="cardinal-score">4-2</h6></li>
                                </ul>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="box-red-bottom" style="
    background-color: #0080C6;
    color: white;
">
                          <h6 class="heading-text-white text-center">
                          CHARGERS DIVISION DATA SINCE 2019
                          </h6>
                          <div class="row">
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled" style="border-right: 1px solid #ffffff">
                                <li>
                                  <h6 class="ps-2">
                                    H Favs <span class="ms-3">4-3</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    H Dogs<span class="ms-3">2-2</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    H vRvg<span class="ms-3">5-2</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled">
                                <li>
                                  <h6 class="ps-2">
                                    A Favs <span class="ms-3">1-5</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    A Dogs<span class="ms-3">4-2</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    A wRvg<span class="ms-3">3-3</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                            <div class="col-md-4 p-0 team-game-hfavs">
                              <ul class="list-unstyled" style="border-left: 1px solid #ffffff">
                                <li>
                                  <h6 class="ps-2">
                                    Before Div<span class="ms-1">12-9</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    2nd BB Div<span class="ms-2">4-5</span>
                                  </h6>
                                </li>
                                <li>
                                  <h6 class="ps-2">
                                    After Div<span class="ms-2">8-13</span>
                                  </h6>
                                </li>
                              </ul>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-----------------------------Sixteenth Table Row End------------------------------->


          <!------------------------------------------------Page 10------------------------------------------------------->
          <div class="container">
            <div class="row">
              <div class="col-md-6">
                  <div class="sports_bg_logo">
                      <h2 class="sports_heading_top">SportsData Schedule</h2>
                  </div>
                  <div class="box-lightblue-tallies">
                        <div>

                          <div class="row py-2 tablewrapper">
                          <table class="table">
                                <thead>
                                  
                                <tr >
                                        <td colspan="8">NFL FOOTBALL THURSDAY 09.07.23</td>
                                    </tr>
                                </thead>
                                <tbody>
                                  
                                <tr>
                                        <th>08:20PM EST</th>
                                        <th>Open</th>
                                        <th>Current</th>
                                        <th>Mline</th>
                                        <th>(1st HL)</th>
                                        <th>1HSc</th>
                                        <th>SDProj </th>
                                        <th>Revenge</th>
                                    </tr>
                                    <tr>
                                        <td>451 Detroit Lions </td>
                                        <td>53.5 </td>
                                        <td>54</td>
                                        <td>+230 </td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td>Double Y2</td>
                                    </tr>
                                    <tr>
                                        <td>452 Kansas City Chiefs</td>
                                        <td>-7</td>
                                        <td>-7</td>
                                        <td>-280</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr >
                                        <td colspan="8">Last Mtg: 09/29/19 KC 34 @ DET 30 DET 7.5 || O 54.5</td>
                                    </tr>
                                </tbody>
                            </table>
                          </div>
                          
                        </div>
                        
                        
                        <div>
                     
                          <div class="row py-2 tablewrapper">
                          <table class="table">
                                <thead>
                                <tr >
                                        <td colspan="8">NFL FOOTBALL SUNDAY 09.10.23</td>
                                    </tr>
                                    <tr>
                                        <th>01:00 PM EST</th>
                                        <th>Open</th>
                                        <th>Current</th>
                                        <th>Mline</th>
                                        <th>(1st HL)</th>
                                        <th>1HSc</th>
                                        <th>SDProj </th>
                                        <th>Revenge</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>453 Carolina Panthers</td>
                                        <td>-3 </td>
                                        <td>43</td>
                                        <td>+135 </td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>454 Atlanta Falcons </td>
                                        <td>46.5 </td>
                                        <td>-3</td>
                                        <td>-155 </td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td>Single Y1</td>
                                    </tr>
                                    <tr >
                                        <td colspan="8">Last Mtg: 11/10/22 ATL 15 @ CAR 25 CAR 2.5 || U 41.5</td>
                                    </tr>
                                </tbody>
                            </table>
                            </div>
                       
                          <div class="row py-2 tablewrapper">
                          <table class="table">
                                <thead>
                                    <tr>
                                        <th>01:00 PM EST</th>
                                        <th>Open</th>
                                        <th>Current</th>
                                        <th>Mline</th>
                                        <th>(1st HL)</th>
                                        <th>1HSc</th>
                                        <th>SDProj </th>
                                        <th>Revenge</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>455 Houston Texans</td>
                                        <td>44.5 </td>
                                        <td>44.5</td>
                                        <td>+340 </td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>456 Baltimore Ravens</td>
                                        <td>-9.5</td>
                                        <td>-9.5</td>
                                        <td>-430 </td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td>Double Y2</td>
                                    </tr>
                                    <tr >
                                        <td colspan="8">Last Mtg: 09/20/20 BAL 33 @ HOU 16 BAL -7.5 || U 49.5</td>
                                    </tr>
                                </tbody>
                            </table>
                          </div>
                  

                          <div class="row py-2 tablewrapper">
                          <table class="table">
                                <thead>
                                    <tr>
                                        <th>01:00 PM EST</th>
                                        <th>Open</th>
                                        <th>Current</th>
                                        <th>Mline</th>
                                        <th>(1st HL)</th>
                                        <th>1HSc</th>
                                        <th>SDProj </th>
                                        <th>Revenge</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>457 Cincinnati Bengals</td>
                                        <td>46 </td>
                                        <td>2.5</td>
                                        <td>-135 </td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>458 Cleveland Browns </td>
                                        <td>-7</td>
                                        <td>47</td>
                                        <td>+115 </td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td>Single Y1</td>
                                    </tr>
                                    <tr >
                                        <td colspan="8">Last Mtg: 12/11/22 CLE 10 @ CIN 23 CIN -4.5 || U 47.5</td>
                                    </tr>
                                </tbody>
                            </table>
                          </div>
                            
                      

                          <div class="row py-2 tablewrapper">
                          <table class="table">
                                <thead>
                                    <tr>
                                        <th>01:00 PM EST</th>
                                        <th>Open</th>
                                        <th>Current</th>
                                        <th>Mline</th>
                                        <th>(1st HL)</th>
                                        <th>1HSc</th>
                                        <th>SDProj </th>
                                        <th>Revenge</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>459 Jacksonville Jaguars</td>
                                        <td>+0 </td>
                                        <td>-3.5 </td>
                                        <td>-170 </td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td>Single Y1</td>
                                    </tr>
                                    <tr>
                                        <td>460 Indianapolis Colts</td>
                                        <td>+0</td>
                                        <td>43.5</td>
                                        <td>+150 </td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr >
                                        <td colspan="8">Last Mtg: 10/16/22 JAC 27 @ IND 34 IND -1.0 || O 41.5</td>
                                    </tr>
                                </tbody>
                            </table>
                          </div>
                           
                  

                          <div class="row py-2 tablewrapper">
                          <table class="table">
                                <thead>
                                    <tr>
                                        <th>01:00 PM EST</th>
                                        <th>Open</th>
                                        <th>Current</th>
                                        <th>Mline</th>
                                        <th>(1st HL)</th>
                                        <th>1HSc</th>
                                        <th>SDProj </th>
                                        <th>Revenge</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>461 Tampa Bay Buccaneers</td>
                                        <td>-3.5 </td>
                                        <td>45.5 </td>
                                        <td>+230</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>462 Minnesota Vikings</td>
                                        <td>46</td>
                                        <td>-6.5</td>
                                        <td>-280</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td>Single Y1</td>
                                    </tr>
                                    <tr >
                                        <td colspan="8">Last Mtg: 12/13/20 MIN 14 @ TB 26 TB -7.0 || U 52.0</td>
                                    </tr>
                                </tbody>
                            </table>
                          </div>
                            
                         

                          <div class="row py-2 tablewrapper">
                          <table class="table">
                                <thead>
                                    <tr>
                                        <th>01:00 PM EST</th>
                                        <th>Open</th>
                                        <th>Current</th>
                                        <th>Mline</th>
                                        <th>(1st HL)</th>
                                        <th>1HSc</th>
                                        <th>SDProj </th>
                                        <th>Revenge</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>461 Tampa Bay Buccaneers</td>
                                        <td>-3.5 </td>
                                        <td>45.5 </td>
                                        <td>+230</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>462 Minnesota Vikings</td>
                                        <td>46</td>
                                        <td>-6.5</td>
                                        <td>-280</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td>Single Y1</td>
                                    </tr>
                                    <tr >
                                        <td colspan="8">Last Mtg: 11/14/21 NO 21 @ TEN 23 NO 3.0 || O 42.5</td>
                                    </tr>
                                </tbody>
                            </table>
                          </div>
                     

                          <div class="row py-2 tablewrapper">
                          <table class="table">
                                <thead>
                                    <tr>
                                        <th>4:05 PM EST</th>
                                        <th>Open</th>
                                        <th>Current</th>
                                        <th>Mline</th>
                                        <th>(1st HL)</th>
                                        <th>1HSc</th>
                                        <th>SDProj </th>
                                        <th>Revenge</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>465 San Francisco 49ers</td>
                                        <td>-2.5</td>
                                        <td>-3</td>
                                        <td>-150 </td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>466 Pittsburgh Steelers</td>
                                        <td>41.5</td>
                                        <td>41</td>
                                        <td>+130</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td>Single Y1</td>
                                    </tr>
                                    <tr >
                                        <td colspan="8">Last Mtg: 12/02/18 LAR 30 @ DET 16 LAR -10.5 || U 54.</td>
                                    </tr>
                                </tbody>
                            </table>
                            </div>
                  
                        </div>                      
                  </div>
              </div>

              <div class="col-md-6">
                <div class="sports_bg_logo">
                    <h2 class="sports_heading_top">SportsData Schedule</h2>
                </div>
                <div class="box-lightblue-tallies">
                  <div>

                    <div class="row py-2 tablewrapper">
                    <table class="table">
                                <thead>
                                <tr >
                                        <td colspan="8">NFL FOOTBALL SUNDAY 09.10.23</td>
                                    </tr>
                                    <tr>
                                        <th>4:05 PM EST</th>
                                        <th>Open</th>
                                        <th>Current</th>
                                        <th>Mline</th>
                                        <th>(1st HL)</th>
                                        <th>1HSc</th>
                                        <th>SDProj </th>
                                        <th>Revenge</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>467 Arizona Cardinals</td>
                                        <td>40</td>
                                        <td>40</td>
                                        <td>+210</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>468 Washington Commanders</td>
                                        <td>-6</td>
                                        <td>-6</td>
                                        <td>-250 </td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td>Single Y1</td>
                                    </tr>
                                    <tr >
                                        <td colspan="8">Last Mtg: 09/20/20 WAS 15 @ ARI 30 ARI -7.5 || U 46.5</td>
                                    </tr>
                                </tbody>
                            </table>
                            </div>
              
                  </div>
                  
                  
                  <div>
                    <div class="row py-2 tablewrapper">
                      <table class="table">
                                <thead>
                                    <tr>
                                        <th>4:05 PM EST</th>
                                        <th>Open</th>
                                        <th>Current</th>
                                        <th>Mline</th>
                                        <th>(1st HL)</th>
                                        <th>1HSc</th>
                                        <th>SDProj </th>
                                        <th>Revenge</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>469 Green Bay Packers</td>
                                        <td>45 </td>
                                        <td>44.5 </td>
                                        <td>+120</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>470 Chicago Bears</td>
                                        <td>-2.5 </td>
                                        <td>-2.5</td>
                                        <td>-140 </td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td>Octuple Y8</td>
                                    </tr>
                                    <tr >
                                        <td colspan="8">Last Mtg: 12/04/22 GB 28 @ CHI 19 GB -3.5 || O 44.5</td>
                                    </tr>
                                </tbody>
                            </table>
                            </div>
                   

                    <div class="row py-2 tablewrapper">
                    <table class="table">
                                <thead>
                                    <tr>
                                        <th>4:25 PM EST </th>
                                        <th>Open</th>
                                        <th>Current</th>
                                        <th>Mline</th>
                                        <th>(1st HL)</th>
                                        <th>1HSc</th>
                                        <th>SDProj </th>
                                        <th>Revenge</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>471 Las Vegas Raiders</td>
                                        <td>49</td>
                                        <td>44.5</td>
                                        <td>+160</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>472 Denver Broncos</td>
                                        <td>-2.5</td>
                                        <td>-3.5</td>
                                        <td>-185</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td>Sextuple Y6</td>
                                    </tr>
                                    <tr >
                                        <td colspan="8">Last Mtg: 11/20/22 LV 22 @ DEN 16 LV 2.5 || U 41.0</td>
                                    </tr>
                                </tbody>
                            </table>
                            </div>
               

                    <div class="row py-2 tablewrapper">
                    <table class="table">
                                <thead>
                                    <tr>
                                        <th>4:25 PM EST</th>
                                        <th>Open</th>
                                        <th>Current</th>
                                        <th>Mline</th>
                                        <th>(1st HL)</th>
                                        <th>1HSc</th>
                                        <th>SDProj </th>
                                        <th>Revenge</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>473 Miami Dolphins</td>
                                        <td>+0</td>
                                        <td>50</td>
                                        <td>+115</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td>Single Y1 </td>
                                    </tr>
                                    <tr>
                                        <td>474 Los Angeles Chargers</td>
                                        <td>+0</td>
                                        <td>-2.5</td>
                                        <td>-135</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr >
                                        <td colspan="8">Last Mtg: 12/11/22 MIA 17 @ LAC 23 LAC 3.0 || U 54.5</td>
                                    </tr>
                                </tbody>
                            </table>
                            </div>
                 
            

                    <div class="row py-2 tablewrapper">
                    <table class="table">
                                <thead>
                                    <tr>
                                        <th>8:20 PM EST</th>
                                        <th>Open</th>
                                        <th>Current</th>
                                        <th>Mline</th>
                                        <th>(1st HL)</th>
                                        <th>1HSc</th>
                                        <th>SDProj </th>
                                        <th>Revenge</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>475 Philadelphia Eagles</td>
                                        <td>46</td>
                                        <td>-5</td>
                                        <td>-210</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td>Single Y1 </td>
                                    </tr>
                                    <tr>
                                        <td>476 New England Patriots</td>
                                        <td>-2.5</td>
                                        <td>46</td>
                                        <td>+180</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr >
                                        <td colspan="8">Last Mtg: 11/17/19 NE 17 @ PHI 10 NE -4.5 || U 45.0</td>
                                    </tr>
                                </tbody>
                            </table>
                            </div>
                  
                    

                    <div class="row py-2 tablewrapper">
                    <table class="table">
                                <thead>
                                    <tr>
                                        <th>4:25 PM EST </th>
                                        <th>Open</th>
                                        <th>Current</th>
                                        <th>Mline</th>
                                        <th>(1st HL)</th>
                                        <th>1HSc</th>
                                        <th>SDProj </th>
                                        <th>Revenge</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>477 Los Angeles Rams</td>
                                        <td>41</td>
                                        <td>46.5</td>
                                        <td>+210</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td>Double Y2</td>
                                    </tr>
                                    <tr>
                                        <td>478 Seattle Seahawks</td>
                                        <td>-2.5</td>
                                        <td>-5.5</td>
                                        <td>-250</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr >
                                        <td colspan="8">Last Mtg: 01/08/23 LAR 16 @ SEA 19 LAR 5.5 || U 43.5</td>
                                    </tr>
                                </tbody>
                            </table>
                            </div>
                  

                    <div class="row py-2 tablewrapper">
                    <table class="table">
                                    <thead>
                                    <tr>
                                        <th>8:20 PM EST </th>
                                        <th>Open</th>
                                        <th>Current</th>
                                        <th>Mline</th>
                                        <th>(1st HL)</th>
                                        <th>1HSc</th>
                                        <th>SDProj </th>
                                        <th>Revenge</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>479 Dallas Cowboys</td>
                                        <td>-3</td>
                                        <td>-3</td>
                                        <td>-150</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>480 New York Giants</td>
                                        <td>47</td>
                                        <td>47</td>
                                        <td>+130</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td>Quadruple Y4</td>
                                    </tr>
                                    <tr >
                                        <td colspan="8">Last Mtg: 11/24/22 NYG 20 @ DAL 28 NYG 10.5 || O 45.5</td>
                                    </tr>
                                </tbody>
                            </table>
                            </div>
                      
                    

            
                    <div class="row py-2 tablewrapper">
                    <table class="table">
                                    <thead>
                                    <tr >
                                        <td colspan="8">NFL FOOTBALL MONDAY 09.11.23</td>
                                    </tr>
                                    <tr>
                                        <th>8:15 PM EST </th>
                                        <th>Open</th>
                                        <th>Current</th>
                                        <th>Mline</th>
                                        <th>(1st HL)</th>
                                        <th>1HSc</th>
                                        <th>SDProj </th>
                                        <th>Revenge</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>481 Buffalo Bills </td>
                                        <td>-1</td>
                                        <td>-1</td>
                                        <td>-120</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td>482 New York Jets</td>
                                        <td>47</td>
                                        <td>47</td>
                                        <td>+100</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td>Single Y1</td>
                                    </tr>
                                    <tr >
                                        <td colspan="8">Last Mtg: 12/11/22 NYJ 12 @ BUF 20 NYJ 10.0 || U 43.5</td>
                                    </tr>
                                </tbody>
                            </table>
                            </div>
                 
                  </div>                      
                </div>

              </div>
            </div>
          </div>
          <!------------------------------------------------Page 10------------------------------------------------------->


          <!------------------------------------------------Page 11------------------------------------------------------->
          <div class="container">
            <div class="row">
              <div class="col-md-6">
                  <div class="sports_bg_logo">
                      <h2 class="sports_heading_top">2023 SportsData NFL Overtime</h2>
                  </div>
                  <div class="border-line-narrow"></div>
                  <table class="table">
                    <thead class="aft-tallies">
                      <tr class="aft-tallies-wrap">
                        <th class="ps-2" scope="col">SITUATION</th>
                        <th scope="col">Arizona</th>
                        <th scope="col">Atlanta</th>
                        <th scope="col">Baltimore </th>
                        <th scope="col">Buffalo </th>
                        <th scope="col">Carolina </th>
                        <th scope="col">Chicago</th>
                        <th scope="col">Cincinnati </th>
                        <th scope="col">Cleveland</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr class="team-aft-text bg-light-yellow">
                        <th class="aft-border ps-1" scope="row">AFT OT SU</th>
                        <td>14-26</td>
                        <td>16-15</td>
                        <td>11-17</td>
                        <td>14-15</td>
                        <td>10-8</td>
                        <td>11-24</td>
                        <td>11-15</td>
                        <td>5-17</td>
                      </tr>
                      <tr class="team-aft-text bg-yellow">
                        <th class="aft-border ps-1" scope="row">AFT OT ATS</th>
                        <td>20-19</td>
                        <td>14-17</td>
                        <td>9-18</td>
                        <td>18-10</td>
                        <td>8-9</td>
                        <td>9-25</td>
                        <td>12-13</td>
                        <td>9-11</td>
                      </tr>
                      <tr class="team-aft-text bg-light-yellow">
                        <th class="aft-border ps-1" scope="row">AFT OT O/U</th>
                        <td>16-23</td>
                        <td>13-18</td>
                        <td>14-14</td>
                        <td>12-15</td>
                        <td>10-8</td>
                        <td>23-12</td>
                        <td>11-15</td>
                        <td>12-10</td>
                      </tr>
                      <tr class="team-aft-text bg-yellow">
                        <th class="aft-border ps-1" scope="row">AFT OT VS DIV</th>
                        <td>10-6</td>
                        <td>5-11</td>
                        <td>3-9</td>
                        <td>6-5</td>
                        <td>3-5</td>
                        <td>3-5</td>
                        <td>5-2</td>
                        <td>4-2</td>
                      </tr>
                      <tr class="team-aft-text bg-light-yellow">
                        <th class="aft-border ps-1" scope="row">OFF OT WIN</th>
                        <td>12-12</td>
                        <td>4-10</td>
                        <td>6-8</td>
                        <td>10-5</td>
                        <td>4-2</td>
                        <td>4-13</td>
                        <td>6-3</td>
                        <td>3-2</td>
                      </tr>
                      <tr class="team-aft-text bg-yellow">
                        <th class="aft-border ps-1" scope="row">OFF OT DOG WIN</th>
                        <td>6-4</td>
                        <td>3-5</td>
                        <td>2-1</td>
                        <td>5-1</td>
                        <td>3-2</td>
                        <td>2-4</td>
                        <td>3-3</td>
                        <td>1-2</td>
                      </tr>
                      <tr class="team-aft-text bg-light-yellow">
                        <th class="aft-border ps-1" scope="row">OFF OT LOSS</th>
                        <td>7-6</td>
                        <td>9-7</td>
                        <td>3-9</td>
                        <td>8-5</td>
                        <td>4-6</td>
                        <td>5-12</td>
                        <td>6-7</td>
                        <td>5-9</td>
                      </tr>
                      <tr class="team-aft-text bg-yellow">
                        <th class="aft-border ps-1" scope="row">OFF OT FAV LOSS</th>
                        <td>3-1</td>
                        <td>5-3</td>
                        <td>2-3</td>
                        <td>3-4</td>
                        <td>2-1</td>
                        <td>3-7</td>
                        <td>2-3</td>
                        <td>0-0</td>
                      </tr>
                    </tbody>
                  </table>
                  <div class="border-line-bottom"></div>

                  
                  <table class="table">
                    <thead class="aft-tallies">
                      <tr class="aft-tallies-wrap">
                        <th class="ps-2" scope="col">SITUATION</th>
                        <th scope="col">Dallas</th>
                        <th scope="col">Denver</th>
                        <th scope="col">Detroit</th>
                        <th scope="col">Green Bay</th>
                        <th scope="col">Houston</th>
                        <th scope="col">Indianapolis</th>
                        <th scope="col">Jacksonville</th>
                        <th scope="col">Kansas City</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr class="team-aft-text bg-light-yellow">
                        <th class="aft-border ps-1" scope="row">AFT OT SU</th>
                        <td>15-17</td>
                        <td>14-18</td>
                        <td>6-22</td>
                        <td>8-14</td>
                        <td>7-11</td>
                        <td>16-11</td>
                        <td>8-10</td>
                        <td>15-16</td>
                      </tr>
                      <tr class="team-aft-text bg-yellow">
                        <th class="aft-border ps-1" scope="row">AFT OT ATS</th>
                        <td>12-19</td>
                        <td>15-17</td>
                        <td>10-17</td>
                        <td>9-13</td>
                        <td>7-9</td>
                        <td>13-14</td>
                        <td>9-9</td>
                        <td>14-15</td>
                      </tr>
                      <tr class="team-aft-text bg-light-yellow">
                        <th class="aft-border ps-1" scope="row">AFT OT O/U</th>
                        <td>11-20</td>
                        <td>19-12</td>
                        <td>12-16</td>
                        <td>15-7</td>
                        <td>6-12</td>
                        <td>6-12</td>
                        <td>8-10</td>
                        <td>16-15</td>
                      </tr>
                      <tr class="team-aft-text bg-yellow">
                        <th class="aft-border ps-1" scope="row">AFT OT VS DIV</th>
                        <td>5-7</td>
                        <td>8-7</td>
                        <td>3-6</td>
                        <td>3-5</td>
                        <td>2-3</td>
                        <td>6-7</td>
                        <td>3-2</td>
                        <td>4-8</td>
                      </tr>
                      <tr class="team-aft-text bg-light-yellow">
                        <th class="aft-border ps-1" scope="row">OFF OT WIN</th>
                        <td>8-8</td>
                        <td>9-8</td>
                        <td>6-7</td>
                        <td>6-6</td>
                        <td>1-5</td>
                        <td>7-5</td>
                        <td>3-6</td>
                        <td>6-9</td>
                      </tr>
                      <tr class="team-aft-text bg-yellow">
                        <th class="aft-border ps-1" scope="row">OFF OT DOG WIN</th>
                        <td>4-2</td>
                        <td>3-1</td>
                        <td>5-3</td>
                        <td>2-0</td>
                        <td>0-0</td>
                        <td>6-2</td>
                        <td>2-3</td>
                        <td>2-3</td>
                      </tr>
                      <tr class="team-aft-text bg-light-yellow">
                        <th class="aft-border ps-1" scope="row">OFF OT LOSS</th>
                  
                        <td>4-11</td>
                        <td>6-9</td>
                        <td>3-10</td>
                        <td>3-5</td>
                        <td>5-4</td>
                        <td>6-8</td>
                        <td>6-3</td>
                        <td>8-6</td>
                      </tr>
                      <tr class="team-aft-text bg-yellow">
                        <th class="aft-border ps-1" scope="row">OFF OT FAV LOSS</th>
                        <td>2-5</td>
                        <td>3-4</td>
                        <td>1-4</td>
                        <td>1-2</td>
                        <td>0-1</td>
                        <td>1-3</td>
                        <td>2-1</td>
                        <td>1-4</td>
                      </tr>
                    </tbody>
                  </table>
                  <div class="border-line-bottom"></div>


                  <table class="table">
                    <thead class="aft-tallies">
                      <tr class="aft-tallies-wrap">
                        <th class="ps-2" scope="col">SITUATION</th>
                        <th scope="col">Las Vegas</th>
                        <th scope="col">LA Chargers</th>
                        <th scope="col">LA Rams</th>
                        <th scope="col">Miami</th>
                        <th scope="col">Minnesota</th>
                        <th scope="col">New England</th>
                        <th scope="col">New Orleans</th>
                        <th scope="col">NY Giants</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr class="team-aft-text bg-light-yellow">
                        <th class="aft-border ps-1" scope="row">AFT OT SU</th>
                        <td>14-14</td>
                        <td>10-17</td>
                        <td>8-11</td>
                        <td>10-15</td>
                        <td>13-19</td>
                        <td>22-8</td>
                        <td>7-15</td>
                        <td>13-15</td>
                      </tr>
                      <tr class="team-aft-text bg-yellow">
                        <th class="aft-border ps-1" scope="row">AFT OT ATS</th>
                        <td>12-16/td&gt;
                        </td><td>13-14</td>
                        <td>8-11</td>
                        <td>14-11</td>
                        <td>16-15</td>
                        <td>23-7</td>
                        <td>8-14</td>
                        <td>13-15</td>
                      </tr>
                      <tr class="team-aft-text bg-light-yellow">
                        <th class="aft-border ps-1" scope="row">AFT OT O/U</th>
                        <td>15-11</td>
                        <td>14-13</td>
                        <td>10-9</td>
                        <td>15-10</td>
                        <td>17-13</td>
                        <td>11-19</td>
                        <td>13-9</td>
                        <td>15-13</td>
                      </tr>
                      <tr class="team-aft-text bg-yellow">
                        <th class="aft-border ps-1" scope="row">AFT OT VS DIV</th>
                        <td>4-7</td>
                        <td>6-7</td>
                        <td>5-3</td>
                        <td>4-4</td>
                        <td>7-7</td>
                        <td>11-3</td>
                        <td>5-6</td>
                        <td>6-8</td>
                      </tr>
                      <tr class="team-aft-text bg-light-yellow">
                        <th class="aft-border ps-1" scope="row">OFF OT WIN</th>
                        <td>7-6</td>
                        <td>3-7</td>
                        <td>6-4</td>
                        <td>8-7</td>
                        <td>10-8</td>
                        <td>15-2</td>
                        <td>5-7</td>
                        <td>7-9</td>
                      </tr>
                      <tr class="team-aft-text bg-yellow">
                        <th class="aft-border ps-1" scope="row">OFF OT DOG WIN</th>
                        <td>2-4</td>
                        <td>0-5</td>
                        <td>3-2</td>
                        <td>4-4</td>
                        <td>2-2</td>
                        <td>7-0 </td>
                        <td>3-3</td>
                        <td>3-4</td>
                      </tr>
                      <tr class="team-aft-text bg-light-yellow">
                        <th class="aft-border ps-1" scope="row">OFF OT LOSS</th>
                        <td>5-10</td>
                        <td>10-7</td>
                        <td>2-6</td>
                        <td>6-4</td>
                        <td>5-6</td>
                        <td>8-5</td>
                        <td>3-7</td>
                        <td>6-4</td>
                      </tr>
                      <tr class="team-aft-text bg-yellow">
                        <th class="aft-border ps-1" scope="row">OFF OT FAV LOSS</th>
                        <td>2-7</td>
                        <td>3-2</td>
                        <td>3-2</td>
                        <td>1-2</td>
                        <td>3-5</td>
                        <td>5-3</td>
                        <td>2-7</td>
                        <td>2-1</td>
                      </tr>
                    </tbody>
                  </table>
                  <div class="border-line-bottom"></div>



                  <table class="table">
                    <thead class="aft-tallies">
                      <tr class="aft-tallies-wrap">
                        <th class="ps-2" scope="col">SITUATION</th>
                        <th scope="col">NY Jets </th>
                        <th scope="col">Philadelphia</th>
                        <th scope="col">Pittsburgh</th>
                        <th scope="col"> San Frans’co</th>
                        <th scope="col">Seattle</th>
                        <th scope="col">Tampa Bay</th>
                        <th scope="col">Tennessee </th>
                        <th scope="col">Washington</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr class="team-aft-text bg-light-yellow">
                        <th class="aft-border ps-1" scope="row">AFT OT SU</th>
                        <td>14-18</td>
                        <td>15-9</td>
                        <td>16-17</td>
                        <td>19-16</td>
                        <td>22-11</td>
                        <td>14-15</td>
                        <td>16-13</td>
                        <td>16-19</td>
                      </tr>
                      <tr class="team-aft-text bg-yellow">
                        <th class="aft-border ps-1" scope="row">AFT OT ATS</th>
                        <td>14-17</td>
                        <td>14-17</td>
                        <td>16-13</td>
                        <td>19-14</td>
                        <td>21-11</td>
                        <td>14-15</td>
                        <td>11-15</td>
                        <td>16-16</td>
                      </tr>
                      <tr class="team-aft-text bg-light-yellow">
                        <th class="aft-border ps-1" scope="row">AFT OT O/U</th>
                        <td>16-15</td>
                        <td>11-13</td>
                        <td>11-22</td>
                        <td>19-16</td>
                        <td>14-19</td>
                        <td>18-11</td>
                        <td>18-11</td>
                        <td>20-14</td>
                      </tr>
                      <tr class="team-aft-text bg-yellow">
                        <th class="aft-border ps-1" scope="row">AFT OT VS DIV</th>
                        <td>6-6</td>
                        <td>10-3</td>
                        <td>7-4</td>
                        <td>8-7</td>
                        <td>8-7</td>
                        <td>4-9</td>
                        <td>4-9</td>
                        <td>5-6</td>
                      </tr>
                      <tr class="team-aft-text bg-light-yellow">
                        <th class="aft-border ps-1" scope="row">OFF OT WIN</th>
                        <td>7-11</td>
                        <td>6-3</td>
                        <td>9-4</td>
                        <td>10-8</td>
                        <td>10-4</td>
                        <td>7-6</td>
                        <td>6-8</td>
                        <td>8-8</td>
                      </tr>
                      <tr class="team-aft-text bg-yellow">
                        <th class="aft-border ps-1" scope="row">OFF OT DOG WIN</th>
                        <td>4-4</td>
                        <td>1-0</td>
                        <td>2-2</td>
                        <td>2-6</td>
                        <td>6-1</td>
                        <td>3-4</td>
                        <td>4-3</td>
                        <td>2-4</td>
                      </tr>
                      <tr class="team-aft-text bg-light-yellow">
                        <th class="aft-border ps-1" scope="row">OFF OT LOSS</th>
                        <td>7-6</td>
                        <td>9-4</td>
                        <td>7-7</td>
                        <td>8-6</td>
                        <td>11-6</td>
                        <td>7-9</td>
                        <td>5-7</td>
                        <td>7-6</td>
                      </tr>
                      <tr class="team-aft-text bg-yellow">
                        <th class="aft-border ps-1" scope="row">OFF OT FAV LOSS</th>
                        <td>3-2</td>
                        <td>3-2</td>
                        <td>4-6</td>
                        <td>4-3</td>
                        <td>4-4</td>
                        <td>5-0</td>
                        <td>2-3</td>
                        <td>2-0</td>
                      </tr>
                    </tbody>
                  </table>
                  <div class="border-line-bottom"></div>
              </div>

              <div class="col-md-6">
                <div class="sports_bg_logo">
                    <h2 class="sports_heading_top">SportsData Touchdown</h2>
                </div>
                <div class="box-lightblue-top aft">
                  <div class="row">
                    <div class="col-md-6">
                      <h6 class="text-start ms-2"> VOLUME 3 • SPORTSDATA TOUCHDOWNE </h6>
                    </div>
                    <div class="col-md-6">
                      <h6 class="text-end me-2">SEPTEMBER 2023</h6>
                    </div>
                  </div>
                </div>
    
                <div class="row">
                  <div class="col-md-5">
                    <div class="box-lightblue-col-top aft">
                      <ul class="list-unstyled">
                        <li><h4 class="interactive">2021 SPORTSDATA</h4></li>
                        <li><h4 class="interactive">NFL DIVISION GUIDE</h4></li>
                      </ul>
                    </div>
    
                      <div class="row">
                        <div class="col-md-8">
                            <div class="box-hr-line mt-2">
                              <div class="box-lightblue-small home mt-3">
                                <ul class="list-unstyled mb-3">
                                  <li><h6>Last Week Home: </h6></li>
                                  <li><h6>YTD Home: 0-0</h6></li>
                                </ul>

                                <ul class="list-unstyled">
                                  <li><h6>Last Week HF’s:</h6></li>
                                  <li><h6>YTD Home Favs: 0-0</h6></li>
                                </ul>
                              </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                          <div class="border-line2-narrow"></div>
                            <div class="mt-2 mb-2">
                              <div class=" mt-2 mb-2">
                                  <div class="row">
                                    <div class="col-md-8">
                                        <div class="custom-control custom-checkbox">
                                          <input type="checkbox" class="custom-control-input" id="checkCircle4">
                                          <label class="custom-control-label" for="checkCircle4"></label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 checkbox-borderr"></div>
                                  </div>
                              </div>
                            </div>
                            <div class="border-line2-wide"></div>
                        </div>
                      </div>
    
                      <div class="row">
                        <div class="col-md-8">
                            <div class="box-lightblue-small home mt-3">
                              <ul class="list-unstyled mb-3">
                                <li><h6>Last Week Dogs:</h6></li>
                                <li><h6>YTD Dogs: 0-0</h6></li>
                              </ul>

                              <ul class="list-unstyled">
                                <li><h6>Last Week HD’s: </h6></li>
                                <li><h6>YTD Home Dogs: 0-0</h6></li>
                              </ul>
                            </div>
                        </div>
                        <div class="col-md-4">
                          <div class="border-line1"></div>
                            <div class="mt-2 mb-2">
                                <div class="row">
                                  <div class="col-md-8">
                                      <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="checkCircle5" checked="">
                                        <label class="custom-control-label" for="checkCircle5"></label>
                                      </div>
                                  </div>
                                  <div class="col-md-4 checkbox-borderr"></div>
                                </div>
                            </div>
                            <div class="border-line2-wide"></div>
                            <div class="border-line1"></div>
                        </div>
                      </div>
    
                      <div class="row">
                        <div class="col-md-8">
                            <div class="box-lightblue-small home mt-3">
                              <ul class="list-unstyled mb-3">
                                <li><h6>Week 6 Best Bets:</h6></li>
                                <li><h6>YTD Best Bets: 0-0</h6></li>
                              </ul>

                              <ul class="list-unstyled">
                                <li><h6>Week 6 Marquee:</h6></li>
                                <li><h6>YTD Marquee: 0-0</h6></li>
                              </ul>
                            </div>
                        </div>
                        <div class="col-md-4">
                          <div class="border-line2-wide"></div>
                          <div class="border-line1-bottom"></div>

                          <div class="mt-2 mb-2">
                              <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="checkCircle6">
                                <label class="custom-control-label" for="checkCircle6"></label>
                              </div>
                          </div>

                          <div class="border-line2-wide-bottom"></div>
                          <div class="border-line1-bottom"></div>
                        </div>
                      </div>
                  </div>
                  <div class="col-md-7">
                      <img src="{{ asset('img/helmets/sportsdata_img.png') }}" class="img-fluid sportsdata_img" alt="Image">
    
                      <div class="border-line"></div>
                      <div class="border-line"></div>
    
                      <div class="box-lightblue-col-bottom">
                        <ul class="list-unstyled mb-3">
                          <li><h4 class="interactive_spot">SPORTSDATA NFL </h4></li>
                          <li><h4 class="interactive_spot">DIVISION GUIDE</h4></li>
                        </ul>

                        <!-- <h4 class="interactive_spot">Spotlight • $11</h4> -->

                        <ul class="list-unstyled mt-3">
                          <li><h4 class="interactive_spot">Available Weekly</h4></li>
                          <li><h4 class="interactive_spot">Wednesday 9pm est</h4></li>
                        </ul>
                      </div>
                  </div>
                </div>
    
                <div class="border-line"></div>
              </div>
            </div>
          </div>
          <!------------------------------------------------Page 11------------------------------------------------------->



          <!------------------------------------------------Page 13------------------------------------------------------->
          
        </div>
      </div>
    </div>
                      
 
              </div>
          </div>
      
            </div>

            </div>
        </div>

@endsection