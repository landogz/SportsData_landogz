@extends('layouts.default')
@section('content')
<style>
    .sports-data-header {
        background-image: url('{{ asset("img/helmets/backgroundWithLogo.png") }}');
        background-position: center;
        background-size: contain;
        background-repeat: no-repeat;
        padding: 3.5rem 0;
    }

    .column-span-every-division {
        grid-column: span 4;
    }

    .column-span-every-division {
        margin: 5rem 0 1rem !important;
    }

    .every-division-column-middle {
        background-position: center;    
    }

    .vr-custom-for-table {
        border-right: 1px solid;
        padding-inline: 0px !important;
    }

    .tendecies-red-wrapper-table-between-inside,
    .border-red-solid-header-between-white-inside,
    .tendecies-blue-wrapper-table-between-inside,
    .tendecies-dark-light-green-wrapper-table-between-inside,
    .border-dark-light-green-solid-header-between-white-inside,
    .tendecies-red-yellow-wrapper-table-between-inside,
    .border-red-yellow-solid-header-between-white-inside,
    .tendecies-orange-violet-wrapper-table-between-inside,
    .border-orange-violet-solid-header-between-white-inside,
    .tendecies-sky-blue-wrapper-table-between-inside,
    .border-sky-blue-solid-header-between-white-inside,
    .tendecies-green-yellow-wrapper-table-between-inside,
    .border-green-yellow-solid-header-between-white-inside,
    .tendecies-purple-yellow-wrapper-table-between-inside,
    .border-purple-yellow-solid-header-between-white-inside,
    .tendecies-red-black-wrapper-table-between-inside,
    .border-red-black-solid-header-between-white-inside,
    .tendecies-sky-blue-black-wrapper-table-between-inside,
    .border-sky-blue-black-solid-header-between-white-inside,
    .tendecies-gold-black-wrapper-table-between-inside,
    .border-gold-black-solid-header-between-white-inside,
    .tendecies-red-brown-wrapper-table-between-inside,
    .border-red-brown-solid-header-between-white-inside,
    .tendecies-light-gold-red-wrapper-table-between-inside,
    .border-light-gold-red-solid-header-between-white-inside,
    .tendecies-light-blue-yellow-wrapper-table-between-inside,
    .border-light-blue-yellow-solid-header-between-white-inside,
    .tendecies-dark-red-light-brown-wrapper-table-between-inside,
    .border-dark-red-light-brown-solid-header-between-white-inside,
    .tendecies-light-green-dark-blue-wrapper-table-between-inside,
    .border-light-green-dark-blue-solid-header-between-white-inside,
    .tendecies-light-red-light-blue-wrapper-table-between-inside,
    .border-light-red-light-blue-solid-header-between-white-inside,
    .tendecies-light-blue-orange-blue-green-wrapper-table-between-inside,
    .border-light-blue-orange-blue-green-solid-header-between-white-inside,
    .tendecies-dark-blue-light-red-wrapper-table-between-inside,
    .border-dark-blue-light-red-solid-header-between-white-inside,
    .tendecies-medium-green-wrapper-table-between-inside,
    .border-medium-green-solid-header-between-white-inside,
    .tendecies-light-brown-light-purple-wrapper-table-between-inside,
    .border-light-brown-light-purple-solid-header-between-white-inside,
    .tendecies-light-orange-with-dark-color-wrapper-table-between-inside,
    .border-light-orange-with-dark-color-solid-header-between-white-inside,
    .border-pure-orange-with-dark-color-solid-header-between-white-inside,
    .border-pure-orange-with-dark-color-solid-header-between-white-inside,
    .tendecies-pure-yellow-with-black-color-wrapper-table-between-inside,
    .border-pure-yellow-with-black-color-solid-header-between-white-inside,
    .tendecies-pure-dark-purple-with-crimson-red-wrapper-table-between-inside,
    .border-pure-dark-purple-with-crimson-red-solid-header-between-white-inside,
    .tendecies-pure-slight-blue-with-slight-grey-wrapper-table-between-inside,
    .border-pure-slight-blue-with-slight-grey-solid-header-between-white-inside,
    .tendecies-golden-with-blue-green-black-wrapper-table-between-inside,
    .border-golden-with-blue-green-black-solid-header-between-white-inside,
    .tendecies-crimson-dark-bluey-wrapper-table-between-inside,
    .border-crimson-dark-bluey-solid-header-between-white-inside,
    .tendecies-crimson-orange-with-darky-blue-wrapper-table-between-inside,
    .border-crimson-orange-with-darky-blue-solid-header-between-white-inside,
    .tendecies-crimson-yellow-crimson-red-wrapper-table-between-inside,
    .border-crimson-yellow-crimson-red-solid-header-between-white-inside,
    .tendecies-blue-light-gray-with-darker-wrapper-table-between-inside,
    .border-blue-light-gray-with-darker-solid-header-between-white-inside,
    .tendecies-yellow-orange-with-blueish-wrapper-table-between-inside,
    .border-yellow-orange-with-blueish-solid-header-between-white-inside,
    .tendecies-pure-orange-with-dark-color-wrapper-table-between-inside{
        display: grid !important;
        grid-template-columns: 70px 1fr !important;
        /* gap: 10px !important; */
        white-space: nowrap;
    }

    

    .border-blue-solid-header .fourteen-px, .border-red-solid-header .fourteen-px, .border-dark-light-green-solid-header .fourteen-px, .border-red-yellow-solid-header .fourteen-px, .border-orange-violet-solid-header .fourteen-px, .border-sky-blue-solid-header .fourteen-px, .border-green-yellow-solid-header .fourteen-px, .border-purple-yellow-solid-header .fourteen-px, .border-red-black-solid-header .fourteen-px, .border-sky-blue-black-solid-header .fourteen-px, .border-gold-black-solid-header .fourteen-px, .border-red-brown-solid-header .fourteen-px, .border-light-gold-red-solid-header .fourteen-px, .border-light-blue-yellow-solid-header .fourteen-px, .border-dark-red-light-brown-solid-header .fourteen-px, .border-light-green-dark-blue-solid-header .fourteen-px, .border-light-red-light-blue-solid-header .fourteen-px, .border-light-blue-orange-blue-green-solid-header .fourteen-px, .border-dark-blue-light-red-solid-header .fourteen-px, .border-medium-green-solid-header .fourteen-px, 
    .border-medium-green-solid-header .fourteen-px,
    .border-light-brown-light-purple-solid-header .fourteen-px,
    .border-light-orange-with-dark-color-solid-header .fourteen-px,
    .border-pure-orange-with-dark-color-solid-header .fourteen-px,
    .border-pure-yellow-with-black-color-solid-header .fourteen-px,
    .border-pure-dark-purple-with-crimson-red-solid-header .fourteen-px,
    .border-pure-slight-blue-with-slight-grey-solid-header .fourteen-px,
    .border-golden-with-blue-green-black-solid-header .fourteen-px,
    .border-crimson-dark-bluey-solid-header .fourteen-px,
    .border-crimson-orange-with-darky-blue-solid-header .fourteen-px,
    .border-crimson-yellow-crimson-red-solid-header .fourteen-px,
    .border-blue-light-gray-with-darker-solid-header .fourteen-px,
    .border-yellow-orange-with-blueish-solid-header .fourteen-px{
        font-size: 14px !important;
    }

    .blue-solid-table h6{
        /* font-size: 14px !important; */
    }

    

    @media only screen and (max-width: 1439px){
        .column-span-every-division {
            grid-column: span 2;
        }

        
    }

    @media only screen and (min-width: 768px) and (max-width: 992px){
        .sports-data-header {
            padding-top: 14px;
            font-size: 17px !important;
        }
    }

    @media only screen and (min-width: 768px) and (max-width: 1236px){
        .every-division-wrapper {
            grid-template-columns: 1fr !important;
        }
        
        .every-division-column-middle {
            padding: 5rem 0 !important;
        }
    }

    @media only screen and (max-width: 425px) {
        .sports-data-header h2{
            padding-top: 10px ;
            font-size: 14px !important;
        }
    }

    @media only screen and (min-width: 426px) and (max-width: 767px) {
        .sports-data-header h2{
            padding-top: 16px;
            font-size: 18px;
        }
    }

    @media only screen and (min-width: 768px) and (max-width: 992px) {
        .sports-data-header h2{
            padding-top: 57px;
            font-size: 18px;
        }
    }

    @media only screen and (max-width: 767px){

            
        .breadcrumb-content li,.breadcrumb-content a {            
           font-size: 12px !important;
        }

        
        .column-span-every-division {
            grid-column: unset !important;
        } 

        .every-division-column-middle h6, .every-division-column-middle h3 {
            font-size: 10px;
        }

        .every-division-column-middle {
            padding: 1rem 0 !important;
        }

        .every-division-column-left, .every-division-column-right {
            padding: 0 0 !important;
        }

        .every-division-column-left h6, .every-division-column-right h6{
            font-size: 10px !important;
        }

        .every-division-wrapper {
            gap: 5px !important;
        }

        .custom-control {
            padding-left: 1rem !important;
            margin-right: 0 !important;
        }
         .bulk-various-color-table-wrapper table tr .first-column {
            color: white !important;
        }


        .blue-table {
        grid-area: 3;
    }

    .red-table {
        grid-area: 5;
    }

.dark-light-green-table {
    grid-area: 7;
}

.red-yellow-table {
    grid-area:9;
}

        .orange-violet-table {
            grid-area: 12;
        }
        .sky-blue-table {
            grid-area: 14;
        }
        .green-yellow-table{
            grid-area: 16;
        }
        .purple-yellow-table{
            grid-area: 18;
        }


        .red-black-table{
            grid-area: 21;
        }
        .sky-blue-black-table{
            grid-area: 23;
        }
        .gold-black-table{
            grid-area: 25;
        }
        .red-brown-table{
            grid-area: 27;
        }

        .light-gold-red-table{
            grid-area: 30;
        }
        .light-blue-yellow-table{
            grid-area: 32;
        }
        .dark-red-light-brown-table{
            grid-area: 34;
        }
        .light-green-dark-blue-table{
            grid-area: 36;
        }

        .light-red-light-blue-table{
            grid-area: 39;
        }
        .light-blue-orange-blue-green-table{
            grid-area: 41;
        }
        .dark-blue-light-red-table{
            grid-area: 43;
        }
        .medium-green-table{
            grid-area: 45;
        }

        .light-brown-light-purple-table{
            grid-area: 48;
        }
        .light-orange-with-dark-color-table{
            grid-area: 50;
        }
        .pure-orange-with-dark-color-table{
            grid-area: 52;
        }
        .pure-yellow-with-black-color-table{
            grid-area: 54;
        }

        .pure-dark-purple-with-crimson-red-table{
            grid-area: 57;
        }
        .pure-slight-blue-with-slight-grey-table{
            grid-area: 59;
        }
        .golden-with-blue-green-black-table{
            grid-area: 61;
        }
        .crimson-dark-bluey-table{
            grid-area: 63;
        }

        .crimson-orange-with-darky-blue-table{
            grid-area: 66;
        }
        .crimson-yellow-crimson-red-table{
            grid-area: 68;
        }
        .blue-light-gray-with-darker-table{
            grid-area: 70;
        }
        .yellow-orange-with-blueish-table{
            grid-area: 72;
        }


        
    }
    .categories-border-right{
        border-right: 1px solid black !important;
    }
    
    /* Mobile-specific border fixes for iPhone */
    @media (max-width: 768px) {
        .table_ou {
            border-collapse: collapse !important;
            border-spacing: 0 !important;
        }
        
        .table_ou td,
        .table_ou th {
            border: 1px solid black !important;
            -webkit-border-image: none !important;
            border-image: none !important;
        }
        
        .categories-border-right {
            border-right: 1px solid black !important;
            -webkit-border-right: 1px solid black !important;
        }
        
        .categories-border-right-header {
            border-right: 1px solid white !important;
            -webkit-border-right: 1px solid white !important;
        }
    }
    
    /* iPhone-specific fixes */
    @media screen and (-webkit-min-device-pixel-ratio: 2) {
        .table_ou td,
        .table_ou th {
            border: 1px solid black !important;
            -webkit-transform: translateZ(0) !important;
            transform: translateZ(0) !important;
        }
        
        .categories-border-right {
            border-right: 1px solid black !important;
            -webkit-transform: translateZ(0) !important;
            transform: translateZ(0) !important;
        }
    }

    

    /* Custom NFL/Playoff Header Styles */
    .nfl-playoff-header-outer {
        margin-top: 20px;
        display: flex;
    }
    .nfl-playoff-header-double-border {
        border: 4px double white;
        padding: 5px 5px;
        background: #fff;
        /* display: inline-block; */
        width: 72%;
        background-color: black;
    }
    .nfl-playoff-header-single-border {
        border: 3px solid #000;
        padding: 16px 32px;
    }
    .nfl-playoff-header-table {
        border-collapse: collapse;
        color: black;
    }
    .nfl-playoff-header-label {
        color: rgb(255, 68, 0) !important;
        font-weight: bold;
        font-size: 28px;
        padding-right: 32px;
        vertical-align: top;
        font-family: 'Times New Roman', Times, serif;
    }
    .nfl-playoff-header-years {
        font-size: 26px;
        font-family: 'Times New Roman', Times, serif;
    }
    .nfl-playoff-header-years-row {
        display: flex;
        flex-direction: row;
        align-items: center;
        gap: 0.5em;
        margin-bottom: 8px;
    }
    .nfl-playoff-header-years-row:last-child {
        margin-bottom: 0;
    }
    .nfl-playoff-header-link {
        color: rgb(255, 68, 0) !important;
        text-decoration: none;
        font-weight: bold;
        transition: color 0.2s;
    }
    .nfl-playoff-header-link:hover {
        color: #ff4400;
    }
    .nfl-playoff-header-bullet {
        color: rgb(255, 68, 0) !important;
        font-weight: bold;
        margin: 0 0.3em;
    }
    @media (max-width: 600px) {
        .nfl-playoff-header-label, .nfl-playoff-header-years {
            font-size: 16px;
            padding-right: 10px;
        }
        .nfl-playoff-header-double-border {
            padding: 8px 4px;
            width: 100% !important;
        }
        .nfl-playoff-header-single-border {
            padding: 6px 2px;
        }
        
    }

    /* Mobile optimization for Q1 Tendencies section */
    @media (max-width: 768px) {
        .title-box-nfl{
            width: 100% !important;
        }
        .outline-tendencies-wrapper {
            gap: 10px !important;
        }
        
        .outline-tendencies h6 {
            font-size: 12px !important;
            line-height: 1.2 !important;
        }
        
        .tendecies-score-data-flex h6 {
            font-size: 10px !important;
            line-height: 1.1 !important;
        }
    }

    @media (max-width: 480px) {
        .outline-tendencies-wrapper {
            gap: 5px !important;
        }
        
        .outline-tendencies h6 {
            font-size: 10px !important;
            padding: 5px 2px !important;
        }
        
        .tendecies-score-data-flex h6 {
            font-size: 9px !important;
            padding: 3px 1px !important;
        }
        
        /* Make the "This Year Results" text shorter on very small screens */
        .outline-tendencies h6:contains("This Year Results") {
            font-size: 9px !important;
        }
    }

    @media (max-width: 360px) {
        .outline-tendencies-wrapper {
            flex-direction: column !important;
            gap: 5px !important;
        }
        
        .outline-tendencies h6 {
            font-size: 9px !important;
        }
        
        .tendecies-score-data-flex h6 {
            font-size: 8px !important;
        }
    }

    /* CSS to automatically shorten "This Year Results" to "Results" on mobile */
    @media (max-width: 480px) {
        .outline-tendencies h6:contains("This Year Results")::after {
            content: "Results" !important;
        }
        
        .outline-tendencies h6:contains("This Year Results") {
            font-size: 0 !important;
        }
        
        .outline-tendencies h6:contains("This Year Results")::after {
            font-size: 10px !important;
            display: block !important;
        }
    }

    /* Hide table of contents when collapsed */
    .table-of-contents-grid.collapsible-content.collapsed {
        display: none !important;
    }
    .text-center{
    text-align: center !important;
}
.second-column-background{
    background-color: white;
    color: black;
}
.rvng-overlay::before {
    content: "🔒";
    font-size: 25px !important;
}

/* Professional Weather Card Styles (matching CFB design) */
.professional-weather-card {
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    padding: 15px;
    margin-bottom: 10px;
}

.weather-card-header h5 {
    margin-bottom: 15px;
}

.weather-header-section {
    padding: 15px 0;
    border-bottom: 1px solid #eee;
}

.weather-main-info {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 20px;
}

.weather-icon-large {
    display: flex;
    align-items: center;
    justify-content: center;
}

.weather-main-icon {
    width: 64px;
    height: 64px;
    object-fit: contain;
}

.weather-temp-section {
    text-align: left;
}

.weather-temperature {
    font-size: 1.5rem;
    font-weight: 700;
    color: #333;
    line-height: 1.2;
}

.weather-condition {
    font-size: 1rem;
    color: #666;
    margin-top: 4px;
}

.weather-stats-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
    padding: 15px 0;
    margin-top: 10px;
}

.weather-stat-item {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 12px;
    background: #f8f9fa;
    border-radius: 8px;
    flex-direction: column;
}

.weather-stat-item .stat-icon {
    width: 36px;
    height: 36px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #666;
    font-size: 18px;
}

.weather-stat-item .stat-content {
    text-align: center;
}

.weather-stat-item .stat-value {
    font-size: 16px;
    font-weight: 700;
    color: #333;
}

.weather-stat-item .stat-label {
    font-size: 10px;
    color: #888;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.weather-location {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    color: #666;
    font-size: 13px;
    padding: 10px 0;
}

.weather-location i {
    color: #dc3545;
}

.weather-description {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 12px;
    margin-top: 10px;
}

.weather-description p {
    font-size: 13px;
    color: #555;
    margin: 0;
    line-height: 1.5;
    text-align: center;
}

/* Margin/Insights Card Styles */
.margins-list {
    max-height: 150px;
    overflow-y: auto;
    padding-right: 8px;
}

.margin-line {
    background: #ffffff;
    border: 1px solid #e8e9ea;
    border-radius: 8px;
    margin-bottom: 2px;
    padding: 12px 16px;
    display: flex;
    align-items: center;
    gap: 12px;
    transition: all 0.3s ease;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.margin-line:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transform: translateY(-1px);
}

.margin-rating {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-shrink: 0;
}

.rating-number {
    font-weight: 700;
    font-size: 1.1rem;
    color: #2c3e50;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.margin-rating .rating-number {
    font-size: 16px;
    font-weight: bold;
    color: #2c3e50;
}

.margin-rating .stars {
    display: flex;
    gap: 1px;
    color: #ffc107;
}

.margin-rating .stars i {
    font-size: 0.9rem;
}

.pass-badge {
    background: #6c757d;
    color: white;
    padding: 4px 8px;
    border-radius: 12px;
    font-weight: 600;
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.team-logo {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #fff;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    flex-shrink: 0;
}

.team-logo-fallback {
    width: 32px;
    height: 32px;
    background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: bold;
    font-size: 0.8rem;
    box-shadow: 0 2px 4px rgba(30,64,175,0.3);
    flex-shrink: 0;
}

.margin-title {
    flex: 1;
    font-weight: 600;
    color: #2c3e50;
    font-size: 0.95rem;
    line-height: 1.3;
}

.result-badge {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.result-badge img {
    width: 20px;
    height: 20px;
}

.margin-synopsis {
    padding: 10px 0;
    border-top: 1px solid #eee;
    margin-top: 10px;
    font-size: 15px;
}

.margin-synopsis p {
    height: 194px;
    overflow: hidden;
    margin-top: 20px;
    padding: 5px;
    text-align: justify;
}

/* Synopsis Content Styles */
.synopsis-content {
    padding: 20px;
    background: #f8f9fa;
    border-radius: 8px;
    border: 1px solid #e9ecef;
}

.synopsis-content p {
    margin-bottom: 15px;
    text-align: justify;
}

/* Modal Margin Header Styles */
.modal-margin-header {
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    border: 1px solid #e3e6ea;
    border-radius: 16px;
    padding: 24px;
    margin-bottom: 32px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.08);
    position: relative;
    overflow: hidden;
}

.modal-margin-header::before {
    content: '';
    position: absolute;
    top: -20px;
    right: -20px;
    width: 100px;
    height: 100px;
    background: linear-gradient(135deg, rgba(0,123,255,0.1) 0%, rgba(40,167,69,0.1) 100%);
    border-radius: 50%;
    z-index: 0;
}

.modal-margin-content {
    display: flex;
    align-items: center;
    gap: 20px;
    position: relative;
    z-index: 1;
    flex-wrap: wrap;
}

.modal-rating-section {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    min-width: 80px;
}

.modal-rating-number {
    font-weight: 700;
    font-size: 1.5rem;
    color: #2c3e50;
    width: 45px;
    height: 45px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border: 2px solid #dee2e6;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.modal-rating-stars {
    display: flex;
    gap: 2px;
}

.modal-rating-stars .fas {
    color: #ffc107;
    font-size: 1.2rem;
}

.modal-pass-badge {
    background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
    color: white;
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 0.9rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.modal-team-logo-container {
    width: 100px;
    height: 50px;
    /* border-radius: 50%; */
    overflow: hidden;
    flex-shrink: 0;
}

.modal-team-logo {
    width: 100%;
    height: 100%;
    /* object-fit: cover; */
}

.modal-title-section {
    flex: 1;
    min-width: 200px;
}

.modal-title {
    font-weight: 600;
    color: #2c3e50;
    font-size: 1.3rem;
    line-height: 1.4;
    margin: 0;
    word-wrap: break-word;
}

.modal-result-badge {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.modal-result-icon {
    width: 50px;
    height: 50px;
}

/* Dimming/Fog Effect for Modal - Theatre Spotlight Effect */
.page-fog-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: #3a3a3a;
    z-index: 1040;
    pointer-events: none;
    opacity: 0;
    transition: opacity 1.5s ease-in-out;
}

.page-fog-overlay.active {
    opacity: 1;
}

/* Ensure modal stays above the fog */
#synopsisModalNFL {
    z-index: 9999 !important;
}

#synopsisModalNFL .modal-dialog {
    z-index: 10000 !important;
}

/* Mobile Responsive Styles for Modal */
@media (max-width: 768px) {
    #synopsisModalNFL.modal.show {
        z-index: 9999 !important;
    }

    .modal-result-badge {
        flex-direction: row !important;
    }
    
    #synopsisModalNFL .modal-dialog {
        margin: 0.5rem !important;
        max-width: calc(100% - 1rem) !important;
        z-index: 9999 !important;
    }
    
    #synopsisModalNFL .modal-content {
        border-radius: 8px !important;
        z-index: 9999 !important;
    }
    
    #synopsisModalNFL .modal-header {
        padding: 12px 15px !important;
    }
    
    #synopsisModalNFL .modal-body {
        max-height: 75vh !important;
        padding: 15px !important;
    }
    
    .modal-margin-header {
        padding: 15px !important;
        margin-bottom: 20px !important;
    }
    
    .modal-margin-content {
        gap: 12px !important;
        flex-wrap: wrap !important;
    }
    
    .modal-rating-section {
        min-width: 50px !important;
    }
    
    .modal-rating-number {
        width: 32px !important;
        height: 32px !important;
        font-size: 1.1rem !important;
    }
    
    .modal-rating-stars .fas {
        font-size: 1rem !important;
    }
    
    .modal-team-logo-container {
        width: 50px !important;
        height: 50px !important;
    }
    
    .modal-result-badge {
        width: 32px !important;
        height: 32px !important;
    }
    
    .modal-result-icon {
        width: 100% !important;
        height: 100% !important;
    }
    
    .modal-title {
        font-size: 1rem !important;
    }
    
    .modal-title-section {
        min-width: 150px !important;
        flex: 1 1 100% !important;
    }
}

@media (max-width: 480px) {
    #synopsisModalNFL .modal-dialog {
        margin: 0.25rem !important;
        max-width: calc(100% - 0.5rem) !important;
    }
    
    .modal-margin-header {
        padding: 12px !important;
        margin-bottom: 15px !important;
    }
    
    .modal-margin-content {
        flex-direction: column !important;
        text-align: center !important;
        gap: 10px !important;
    }
    
    .modal-rating-number {
        width: 28px !important;
        height: 28px !important;
        font-size: 1rem !important;
    }
    
    .modal-rating-stars .fas {
        font-size: 0.9rem !important;
    }
    
    .modal-team-logo-container {
        width: 45px !important;
        height: 45px !important;
    }
    
    .modal-result-badge {
        width: 28px !important;
        height: 28px !important;
    }
    
    .modal-title-section {
        min-width: 100% !important;
        margin-top: 5px !important;
    }
    
    .modal-title-section .modal-title {
        font-size: 0.95rem !important;
        word-break: break-word !important;
    }
}
</style>

<!-- breadcrumb begin -->
<div class="breadcrumb-bettix expert-page">
    <div class="container">
        <div class="row">
            <div class="col-xl-7 col-lg-7">
                <div class="breadcrumb-content">
                    <h2 class="sdexperts-text-air">NFLTouchDown</h2>
                    <div class="nfl-playoff-header-outer">
                    <div class="title-box-nfl"  style="width: 72%;" >
                            <div class="nfl-playoff-header-double-border" style="width: 100% !important;    padding: 0px 0px !important;">
                                <div class="nfl-playoff-header-single-border"  style="background-color: white;    padding: 10px 10px !important;">
                                    <table class="nfl-playoff-header-table">
                                        <tr>
                                            <td class="nfl-playoff-header-label" style="width: 100px !important;">NFL RegSeason</td>
                                            <td class="nfl-playoff-header-years" style="padding-left: 53px !important;"><span class="nfl-playoff-header-bullet"></span> <a href="/nfltouchdown2026" class="nfl-playoff-header-link">2026</a></td>
                                            <td class="nfl-playoff-header-years"><span class="nfl-playoff-header-bullet">•</span> <a href="/nfltouchdown2025" class="nfl-playoff-header-link">2025</a></td>
                                            <td class="nfl-playoff-header-years"><span class="nfl-playoff-header-bullet">•</span> <a href="/nfltouchdown2024" class="nfl-playoff-header-link">2024</a></td>
                                            <td class="nfl-playoff-header-years"><span class="nfl-playoff-header-bullet">•</span> <a href="/nfltouchdown2023" class="nfl-playoff-header-link">2023</a></td>
                                        </tr>
                                        <tr>
                                            <td class="nfl-playoff-header-label"  style="width: 100px !important;">Playoffs</td>
                                            <td class="nfl-playoff-header-years"><span class="nfl-playoff-header-bullet"></span> <a href="#" class="nfl-playoff-header-link"></a></td>
                                            <td class="nfl-playoff-header-years"><span class="nfl-playoff-header-bullet">•</span> <a href="/nfltouchdown" class="nfl-playoff-header-link">2024</a></td>
                                            <td class="nfl-playoff-header-years"><span class="nfl-playoff-header-bullet">•</span> <a href="javascript:void(0)" class="nfl-playoff-header-link">2023</a></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>       
                </div>
            </div>
        </div>
    </div>
</div>
<!-- breadcrumb end -->

<div class="container container-max-width-custom">

    <!--TABLE OF CONTENTS-->
    @include('pages.sub-sportsdata-table-contents-2026.sub-table-contents')

    <!--VARIOUS COLOR TABLES-->
    <div class="bulk-various-color-table-wrapper">

        <!--#####################################################################-->
        <div class="column-span-every-division">
            @include('pages.sub-title-division-2025_reg.one-every-division')
        </div>

    
        <!--BLUE TABLE COLOR-->
        @include('pages.sub-tables-2025_reg.dallas-cowboys',['data' => $weatherData['dallas-cowboys'],
       'games'   => $games['dallas-cowboys'],'teamStats' => $teamStats['dallas-cowboys'],'tendencies' => $tendenciesData['dallas-cowboys'],'boxes' => $boxesData['dallas-cowboys'],'injuries' => $injuriesData['dallas-cowboys'] ?? null,'margins' => $marginsData['dallas-cowboys'] ?? [],'rushingStats' => $rushingStatsData['dallas-cowboys'] ?? []] )

        <!--RED BLUE TABLE COLOR-->
        @include('pages.sub-tables-2025_reg.ny-giants',['data' => $weatherData['ny-giants'],
       'games'   => $games['ny-giants'],'teamStats' => $teamStats['ny-giants'],'tendencies' => $tendenciesData['ny-giants'],'boxes' => $boxesData['ny-giants'],'injuries' => $injuriesData['ny-giants'] ?? null,'margins' => $marginsData['ny-giants'] ?? [],'rushingStats' => $rushingStatsData['ny-giants'] ?? []] )

        
        <!--GREEN GREEN TABLE COLOR-->
        @include('pages.sub-tables-2025_reg.PHILADELPHIA-EAGLES',['data' => $weatherData['PHILADELPHIA-EAGLES'],
       'games'   => $games['PHILADELPHIA-EAGLES'],'teamStats' => $teamStats['PHILADELPHIA-EAGLES'],'tendencies' => $tendenciesData['PHILADELPHIA-EAGLES'],'boxes' => $boxesData['PHILADELPHIA-EAGLES'],'injuries' => $injuriesData['PHILADELPHIA-EAGLES'] ?? null,'margins' => $marginsData['PHILADELPHIA-EAGLES'] ?? [],'rushingStats' => $rushingStatsData['PHILADELPHIA-EAGLES'] ?? []] )

        <!--RED YELLOW TABLE COLOR-->
        @include('pages.sub-tables-2025_reg.WASHINGTON-COMMANDERS',['data' => $weatherData['WASHINGTON-COMMANDERS'],
       'games'   => $games['WASHINGTON-COMMANDERS'],'teamStats' => $teamStats['WASHINGTON-COMMANDERS'],'tendencies' => $tendenciesData['WASHINGTON-COMMANDERS'],'boxes' => $boxesData['WASHINGTON-COMMANDERS'],'injuries' => $injuriesData['WASHINGTON-COMMANDERS'] ?? null,'margins' => $marginsData['WASHINGTON-COMMANDERS'] ?? [],'rushingStats' => $rushingStatsData['WASHINGTON-COMMANDERS'] ?? []] )

         <!--#####################################################################-->
         <div class="column-span-every-division">
            @include('pages.sub-title-division-2025_reg.two-every-division')
         </div>

        
        <!--orange-violet TABLE COLOR-->
        @include('pages.sub-tables-2025_reg.CHICAGO-BEARS',['data' => $weatherData['CHICAGO-BEARS'],
       'games'   => $games['CHICAGO-BEARS'],'teamStats' => $teamStats['CHICAGO-BEARS'],'tendencies' => $tendenciesData['CHICAGO-BEARS'],'boxes' => $boxesData['CHICAGO-BEARS'],'injuries' => $injuriesData['CHICAGO-BEARS'] ?? null,'margins' => $marginsData['CHICAGO-BEARS'] ?? [],'rushingStats' => $rushingStatsData['CHICAGO-BEARS'] ?? []] )
                   
        <!--sky-blue TABLE COLOR-->
        @include('pages.sub-tables-2025_reg.DETROIT-LIONS',['data' => $weatherData['DETROIT-LIONS'],
       'games'   => $games['DETROIT-LIONS'],'teamStats' => $teamStats['DETROIT-LIONS'],'tendencies' => $tendenciesData['DETROIT-LIONS'],'boxes' => $boxesData['DETROIT-LIONS'],'injuries' => $injuriesData['DETROIT-LIONS'] ?? null,'margins' => $marginsData['DETROIT-LIONS'] ?? [],'rushingStats' => $rushingStatsData['DETROIT-LIONS'] ?? []] )

        <!--green-yellow TABLE COLOR-->
        @include('pages.sub-tables-2025_reg.GREEN-BAY-PACKERS',['data' => $weatherData['GREEN-BAY-PACKERS'],
       'games'   => $games['GREEN-BAY-PACKERS'],'teamStats' => $teamStats['GREEN-BAY-PACKERS'],'tendencies' => $tendenciesData['GREEN-BAY-PACKERS'],'boxes' => $boxesData['GREEN-BAY-PACKERS'],'injuries' => $injuriesData['GREEN-BAY-PACKERS'] ?? null,'margins' => $marginsData['GREEN-BAY-PACKERS'] ?? [],'rushingStats' => $rushingStatsData['GREEN-BAY-PACKERS'] ?? []] )

        <!--purple-yellow TABLE COLOR-->
        @include('pages.sub-tables-2025_reg.MINNESOTA-VIKINGS',['data' => $weatherData['MINNESOTA-VIKINGS'],
       'games'   => $games['MINNESOTA-VIKINGS'],'teamStats' => $teamStats['MINNESOTA-VIKINGS'],'tendencies' => $tendenciesData['MINNESOTA-VIKINGS'],'boxes' => $boxesData['MINNESOTA-VIKINGS'],'injuries' => $injuriesData['MINNESOTA-VIKINGS'] ?? null,'margins' => $marginsData['MINNESOTA-VIKINGS'] ?? [],'rushingStats' => $rushingStatsData['MINNESOTA-VIKINGS'] ?? []] )

         <!--#####################################################################-->
         <div class="column-span-every-division">
            @include('pages.sub-title-division-2025_reg.three-every-division')
         </div>

        <!--red-black TABLE COLOR-->
        @include('pages.sub-tables-2025_reg.ATLANTA-FALCONS',['data' => $weatherData['ATLANTA-FALCONS'],
       'games'   => $games['ATLANTA-FALCONS'],'teamStats' => $teamStats['ATLANTA-FALCONS'],'tendencies' => $tendenciesData['ATLANTA-FALCONS'],'boxes' => $boxesData['ATLANTA-FALCONS'],'injuries' => $injuriesData['ATLANTA-FALCONS'] ?? null,'margins' => $marginsData['ATLANTA-FALCONS'] ?? [],'rushingStats' => $rushingStatsData['ATLANTA-FALCONS'] ?? []] )
        
        <!--sky-blue-black TABLE COLOR-->
        @include('pages.sub-tables-2025_reg.CAROLINA-PANTHERS',['data' => $weatherData['CAROLINA-PANTHERS'],
       'games'   => $games['CAROLINA-PANTHERS'],'teamStats' => $teamStats['CAROLINA-PANTHERS'],'tendencies' => $tendenciesData['CAROLINA-PANTHERS'],'boxes' => $boxesData['CAROLINA-PANTHERS'],'injuries' => $injuriesData['CAROLINA-PANTHERS'] ?? null,'margins' => $marginsData['CAROLINA-PANTHERS'] ?? [],'rushingStats' => $rushingStatsData['CAROLINA-PANTHERS'] ?? []] )

        <!--gold-black TABLE COLOR-->
        @include('pages.sub-tables-2025_reg.NEW-ORLEANS-SAINTS',['data' => $weatherData['NEW-ORLEANS-SAINTS'],
       'games'   => $games['NEW-ORLEANS-SAINTS'],'teamStats' => $teamStats['NEW-ORLEANS-SAINTS'],'tendencies' => $tendenciesData['NEW-ORLEANS-SAINTS'],'boxes' => $boxesData['NEW-ORLEANS-SAINTS'],'injuries' => $injuriesData['NEW-ORLEANS-SAINTS'] ?? null,'margins' => $marginsData['NEW-ORLEANS-SAINTS'] ?? [],'rushingStats' => $rushingStatsData['NEW-ORLEANS-SAINTS'] ?? []] )

        <!--red-brown TABLE COLOR-->
        @include('pages.sub-tables-2025_reg.TAMPA-BAY-BUCANEERS',['data' => $weatherData['TAMPA-BAY-BUCANEERS'],
       'games'   => $games['TAMPA-BAY-BUCANEERS'],'teamStats' => $teamStats['TAMPA-BAY-BUCANEERS'],'tendencies' => $tendenciesData['TAMPA-BAY-BUCANEERS'],'boxes' => $boxesData['TAMPA-BAY-BUCANEERS'],'injuries' => $injuriesData['TAMPA-BAY-BUCANEERS'] ?? null,'margins' => $marginsData['TAMPA-BAY-BUCANEERS'] ?? [],'rushingStats' => $rushingStatsData['TAMPA-BAY-BUCANEERS'] ?? []] )

        <!--#####################################################################-->
         <div class="column-span-every-division">
            @include('pages.sub-title-division-2025_reg.four-every-division')
         </div>

        <!--light-gold-red TABLE COLOR-->
        @include('pages.sub-tables-2025_reg.ARIZONA-CARDINALS',['data' => $weatherData['ARIZONA-CARDINALS'],
       'games'   => $games['ARIZONA-CARDINALS'],'teamStats' => $teamStats['ARIZONA-CARDINALS'],'tendencies' => $tendenciesData['ARIZONA-CARDINALS'],'boxes' => $boxesData['ARIZONA-CARDINALS'],'injuries' => $injuriesData['ARIZONA-CARDINALS'] ?? null,'margins' => $marginsData['ARIZONA-CARDINALS'] ?? [],'rushingStats' => $rushingStatsData['ARIZONA-CARDINALS'] ?? []] )

        <!--light-blue-yellow TABLE COLOR-->
        @include('pages.sub-tables-2025_reg.LA-RAMS',['data' => $weatherData['LA-RAMS'],
       'games'   => $games['LA-RAMS'],'teamStats' => $teamStats['LA-RAMS'],'tendencies' => $tendenciesData['LA-RAMS'],'boxes' => $boxesData['LA-RAMS'],'injuries' => $injuriesData['LA-RAMS'] ?? null,'margins' => $marginsData['LA-RAMS'] ?? [],'rushingStats' => $rushingStatsData['LA-RAMS'] ?? []] )

        <!--dark-red-light-brown TABLE COLOR-->
        @include('pages.sub-tables-2025_reg.SAN-FRANCISCO-49ERS',['data' => $weatherData['SAN-FRANCISCO-49ERS'],
       'games'   => $games['SAN-FRANCISCO-49ERS'],'teamStats' => $teamStats['SAN-FRANCISCO-49ERS'],'tendencies' => $tendenciesData['SAN-FRANCISCO-49ERS'],'boxes' => $boxesData['SAN-FRANCISCO-49ERS'],'injuries' => $injuriesData['SAN-FRANCISCO-49ERS'] ?? null,'margins' => $marginsData['SAN-FRANCISCO-49ERS'] ?? [],'rushingStats' => $rushingStatsData['SAN-FRANCISCO-49ERS'] ?? []] )

        <!--light-green-dark-blue TABLE COLOR-->
        @include('pages.sub-tables-2025_reg.SEATTLE-SEAHAWKS',['data' => $weatherData['SEATTLE-SEAHAWKS'],
       'games'   => $games['SEATTLE-SEAHAWKS'],'teamStats' => $teamStats['SEATTLE-SEAHAWKS'],'tendencies' => $tendenciesData['SEATTLE-SEAHAWKS'],'boxes' => $boxesData['SEATTLE-SEAHAWKS'],'injuries' => $injuriesData['SEATTLE-SEAHAWKS'] ?? null,'margins' => $marginsData['SEATTLE-SEAHAWKS'] ?? [],'rushingStats' => $rushingStatsData['SEATTLE-SEAHAWKS'] ?? []] )

        <!--#####################################################################-->
         <div class="column-span-every-division">
            @include('pages.sub-title-division-2025_reg.five-every-division')
         </div>

        <!--light-red-light-blue TABLE COLOR-->
        @include('pages.sub-tables-2025_reg.BUFFALO-BILLS',['data' => $weatherData['BUFFALO-BILLS'],
       'games'   => $games['BUFFALO-BILLS'],'teamStats' => $teamStats['BUFFALO-BILLS'],'tendencies' => $tendenciesData['BUFFALO-BILLS'],'boxes' => $boxesData['BUFFALO-BILLS'],'injuries' => $injuriesData['BUFFALO-BILLS'] ?? null,'margins' => $marginsData['BUFFALO-BILLS'] ?? [],'rushingStats' => $rushingStatsData['BUFFALO-BILLS'] ?? []] )

        <!--light-blue-orange-blue-green TABLE COLOR-->
        @include('pages.sub-tables-2025_reg.MIAMI-DOLPHINS',['data' => $weatherData['MIAMI-DOLPHINS'],
       'games'   => $games['MIAMI-DOLPHINS'],'teamStats' => $teamStats['MIAMI-DOLPHINS'],'tendencies' => $tendenciesData['MIAMI-DOLPHINS'],'boxes' => $boxesData['MIAMI-DOLPHINS'],'injuries' => $injuriesData['MIAMI-DOLPHINS'] ?? null,'margins' => $marginsData['MIAMI-DOLPHINS'] ?? [],'rushingStats' => $rushingStatsData['MIAMI-DOLPHINS'] ?? []] )

        <!--dark-blue-light-red TABLE COLOR-->
        @include('pages.sub-tables-2025_reg.NEW-ENGLAND-PATRIOTS',['data' => $weatherData['NEW-ENGLAND-PATRIOTS'],
       'games'   => $games['NEW-ENGLAND-PATRIOTS'],'teamStats' => $teamStats['NEW-ENGLAND-PATRIOTS'],'tendencies' => $tendenciesData['NEW-ENGLAND-PATRIOTS'],'boxes' => $boxesData['NEW-ENGLAND-PATRIOTS'],'injuries' => $injuriesData['NEW-ENGLAND-PATRIOTS'] ?? null,'margins' => $marginsData['NEW-ENGLAND-PATRIOTS'] ?? [],'rushingStats' => $rushingStatsData['NEW-ENGLAND-PATRIOTS'] ?? []] )

        <!--medium-green TABLE COLOR-->
        @include('pages.sub-tables-2025_reg.NEW-YORK-JETS',['data' => $weatherData['NEW-YORK-JETS'],
       'games'   => $games['NEW-YORK-JETS'],'teamStats' => $teamStats['NEW-YORK-JETS'],'tendencies' => $tendenciesData['NEW-YORK-JETS'],'boxes' => $boxesData['NEW-YORK-JETS'],'injuries' => $injuriesData['NEW-YORK-JETS'] ?? null,'margins' => $marginsData['NEW-YORK-JETS'] ?? [],'rushingStats' => $rushingStatsData['NEW-YORK-JETS'] ?? []] )

        <!--#####################################################################-->
         <div class="column-span-every-division">
            @include('pages.sub-title-division-2025_reg.six-every-division')
         </div>

        <!--light-brown-light-purple TABLE COLOR-->
        @include('pages.sub-tables-2025_reg.BALTIMORE-RAVENS',['data' => $weatherData['BALTIMORE-RAVENS'],
       'games'   => $games['BALTIMORE-RAVENS'],'teamStats' => $teamStats['BALTIMORE-RAVENS'],'tendencies' => $tendenciesData['BALTIMORE-RAVENS'],'boxes' => $boxesData['BALTIMORE-RAVENS'],'injuries' => $injuriesData['BALTIMORE-RAVENS'] ?? null,'margins' => $marginsData['BALTIMORE-RAVENS'] ?? [],'rushingStats' => $rushingStatsData['BALTIMORE-RAVENS'] ?? []] )

        <!--light-orange-with-dark-color TABLE COLOR-->
        @include('pages.sub-tables-2025_reg.CINCINNATI-BENGALS',['data' => $weatherData['CINCINNATI-BENGALS'],
       'games'   => $games['CINCINNATI-BENGALS'],'teamStats' => $teamStats['CINCINNATI-BENGALS'],'tendencies' => $tendenciesData['CINCINNATI-BENGALS'],'boxes' => $boxesData['CINCINNATI-BENGALS'],'injuries' => $injuriesData['CINCINNATI-BENGALS'] ?? null,'margins' => $marginsData['CINCINNATI-BENGALS'] ?? [],'rushingStats' => $rushingStatsData['CINCINNATI-BENGALS'] ?? []] )

        <!--pure-orange-with-dark-color TABLE COLOR-->
        @include('pages.sub-tables-2025_reg.CLEVELAND-BROWNS',['data' => $weatherData['CLEVELAND-BROWNS'],
       'games'   => $games['CLEVELAND-BROWNS'],'teamStats' => $teamStats['CLEVELAND-BROWNS'],'tendencies' => $tendenciesData['CLEVELAND-BROWNS'],'boxes' => $boxesData['CLEVELAND-BROWNS'],'injuries' => $injuriesData['CLEVELAND-BROWNS'] ?? null,'margins' => $marginsData['CLEVELAND-BROWNS'] ?? [],'rushingStats' => $rushingStatsData['CLEVELAND-BROWNS'] ?? []] )

        <!--pure-yellow-with-black-color TABLE COLOR-->
        @include('pages.sub-tables-2025_reg.PITTSBURGH-STEELERS',['data' => $weatherData['PITTSBURGH-STEELERS'],
       'games'   => $games['PITTSBURGH-STEELERS'],'teamStats' => $teamStats['PITTSBURGH-STEELERS'],'tendencies' => $tendenciesData['PITTSBURGH-STEELERS'],'boxes' => $boxesData['PITTSBURGH-STEELERS'],'injuries' => $injuriesData['PITTSBURGH-STEELERS'] ?? null,'margins' => $marginsData['PITTSBURGH-STEELERS'] ?? [],'rushingStats' => $rushingStatsData['PITTSBURGH-STEELERS'] ?? []] )

        <!--#####################################################################-->
         <div class="column-span-every-division">
            @include('pages.sub-title-division-2025_reg.seven-every-division')
         </div>

        <!--pure-dark-purple-with-crimson-red TABLE COLOR-->
        @include('pages.sub-tables-2025_reg.HOUSTON-TEXANS',['data' => $weatherData['HOUSTON-TEXANS'],
       'games'   => $games['HOUSTON-TEXANS'],'teamStats' => $teamStats['HOUSTON-TEXANS'],'tendencies' => $tendenciesData['HOUSTON-TEXANS'],'boxes' => $boxesData['HOUSTON-TEXANS'],'injuries' => $injuriesData['HOUSTON-TEXANS'] ?? null,'margins' => $marginsData['HOUSTON-TEXANS'] ?? [],'rushingStats' => $rushingStatsData['HOUSTON-TEXANS'] ?? []] )

        <!--pure-slight-blue-with-slight-grey TABLE COLOR-->
        @include('pages.sub-tables-2025_reg.INDIANAPOLIS-COLTS',['data' => $weatherData['INDIANAPOLIS-COLTS'],
       'games'   => $games['INDIANAPOLIS-COLTS'],'teamStats' => $teamStats['INDIANAPOLIS-COLTS'],'tendencies' => $tendenciesData['INDIANAPOLIS-COLTS'],'boxes' => $boxesData['INDIANAPOLIS-COLTS'],'injuries' => $injuriesData['INDIANAPOLIS-COLTS'] ?? null,'margins' => $marginsData['INDIANAPOLIS-COLTS'] ?? [],'rushingStats' => $rushingStatsData['INDIANAPOLIS-COLTS'] ?? []] )

        <!--golden-with-blue-green-black TABLE COLOR-->
        @include('pages.sub-tables-2025_reg.JACKSONVILLE-JAGUARS',['data' => $weatherData['JACKSONVILLE-JAGUARS'],
       'games'   => $games['JACKSONVILLE-JAGUARS'],'teamStats' => $teamStats['JACKSONVILLE-JAGUARS'],'tendencies' => $tendenciesData['JACKSONVILLE-JAGUARS'],'boxes' => $boxesData['JACKSONVILLE-JAGUARS'],'injuries' => $injuriesData['JACKSONVILLE-JAGUARS'] ?? null,'margins' => $marginsData['JACKSONVILLE-JAGUARS'] ?? [],'rushingStats' => $rushingStatsData['JACKSONVILLE-JAGUARS'] ?? []] )

        <!--crimson-dark-bluey TABLE COLOR-->
        @include('pages.sub-tables-2025_reg.TENNESSEE-TITANS',['data' => $weatherData['TENNESSEE-TITANS'],
       'games'   => $games['TENNESSEE-TITANS'],'teamStats' => $teamStats['TENNESSEE-TITANS'],'tendencies' => $tendenciesData['TENNESSEE-TITANS'],'boxes' => $boxesData['TENNESSEE-TITANS'],'injuries' => $injuriesData['TENNESSEE-TITANS'] ?? null,'margins' => $marginsData['TENNESSEE-TITANS'] ?? [],'rushingStats' => $rushingStatsData['TENNESSEE-TITANS'] ?? []] )

        <!--#####################################################################-->
         <div class="column-span-every-division">
            @include('pages.sub-title-division-2025_reg.eight-every-division')
         </div>

        <!--crimson-orange-with-darky-blue TABLE COLOR-->
        @include('pages.sub-tables-2025_reg.DENVER-BRONCOS',['data' => $weatherData['DENVER-BRONCOS'],
       'games'   => $games['DENVER-BRONCOS'],'teamStats' => $teamStats['DENVER-BRONCOS'],'tendencies' => $tendenciesData['DENVER-BRONCOS'],'boxes' => $boxesData['DENVER-BRONCOS'],'injuries' => $injuriesData['DENVER-BRONCOS'] ?? null,'margins' => $marginsData['DENVER-BRONCOS'] ?? [],'rushingStats' => $rushingStatsData['DENVER-BRONCOS'] ?? []] )

        <!--crimson-yellow-crimson-red TABLE COLOR-->
        @include('pages.sub-tables-2025_reg.KANSAS-CITY-CHIEFS',['data' => $weatherData['KANSAS-CITY-CHIEFS'],
       'games'   => $games['KANSAS-CITY-CHIEFS'],'teamStats' => $teamStats['KANSAS-CITY-CHIEFS'],'tendencies' => $tendenciesData['KANSAS-CITY-CHIEFS'],'boxes' => $boxesData['KANSAS-CITY-CHIEFS'],'injuries' => $injuriesData['KANSAS-CITY-CHIEFS'] ?? null,'margins' => $marginsData['KANSAS-CITY-CHIEFS'] ?? [],'rushingStats' => $rushingStatsData['KANSAS-CITY-CHIEFS'] ?? []] )

        <!--blue-light-gray-with-darker TABLE COLOR-->
        @include('pages.sub-tables-2025_reg.LAS-VEGAS-RAIDERS',['data' => $weatherData['LAS-VEGAS-RAIDERS'],
       'games'   => $games['LAS-VEGAS-RAIDERS'],'teamStats' => $teamStats['LAS-VEGAS-RAIDERS'],'tendencies' => $tendenciesData['LAS-VEGAS-RAIDERS'],'boxes' => $boxesData['LAS-VEGAS-RAIDERS'],'injuries' => $injuriesData['LAS-VEGAS-RAIDERS'] ?? null,'margins' => $marginsData['LAS-VEGAS-RAIDERS'] ?? [],'rushingStats' => $rushingStatsData['LAS-VEGAS-RAIDERS'] ?? []] )

        <!--yellow-orange-with-blueish TABLE COLOR-->
        @include('pages.sub-tables-2025_reg.LOS-ANGELES-CHARGERS',['data' => $weatherData['LOS-ANGELES-CHARGERS'],
       'games'   => $games['LOS-ANGELES-CHARGERS'],'teamStats' => $teamStats['LOS-ANGELES-CHARGERS'],'tendencies' => $tendenciesData['LOS-ANGELES-CHARGERS'],'boxes' => $boxesData['LOS-ANGELES-CHARGERS'],'injuries' => $injuriesData['LOS-ANGELES-CHARGERS'] ?? null,'margins' => $marginsData['LOS-ANGELES-CHARGERS'] ?? [],'rushingStats' => $rushingStatsData['LOS-ANGELES-CHARGERS'] ?? []] )

        
        
        
    </div>

    <!--SPORTS DATA SCHEDULE TABLES-->
    @include('pages.sub-sportsdata-schedule-2025_reg.sportsdata-schedule')
</div>

<!-- Fog Overlay for Theatre Spotlight Effect -->
<div id="pageFogOverlay" class="page-fog-overlay"></div>

<!-- Generic Synopsis Modal for all NFL teams - USA Theme: Red, White & Blue -->
<div class="modal fade" id="synopsisModalNFL" tabindex="-1" aria-labelledby="synopsisModalNFLLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border: 4px solid #BF0A30; border-radius: 8px; overflow: hidden; box-shadow: 0 0 0 2px #002868, 0 8px 32px rgba(0,0,0,0.3);">
            <div class="modal-header" style="background: linear-gradient(135deg, #002868 0%, #003087 100%); border-bottom: 3px solid #BF0A30;">
                <h5 class="modal-title" id="synopsisModalNFLLabel" style="color: #BF0A30; font-weight: 700; text-shadow: 1px 1px 2px rgba(0,0,0,0.3);">&nbsp;</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="$(this).closest('.modal').modal('hide')" style="opacity: 1; background: none; border: none; color: #FFFFFF; font-size: 1.8rem; font-weight: bold; line-height: 1; padding: 0.5rem 0.75rem; cursor: pointer;">×</button>
            </div>
            <div class="modal-body" style="max-height: 70vh; overflow-y: auto; background: linear-gradient(180deg, #FFFFFF 0%, #F5F5F5 100%);">
                <div class="synopsis-content">
                    <div id="synopsisContentNFL" style="line-height: 1.6; font-size: 1rem; color: #333;">
                        <!-- Content will be populated by JavaScript -->
                    </div>
                </div>
            </div>
            <div class="modal-footer" style="background: linear-gradient(135deg, #002868 0%, #003087 100%); border-top: 3px solid #BF0A30;">
                <button type="button" class="btn" data-bs-dismiss="modal" onclick="$(this).closest('.modal').modal('hide')" style="background: #BF0A30; color: white; border: none; font-weight: 600; padding: 8px 20px; border-radius: 4px;">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Generic function to load team weather via AJAX (for all NFL teams)
function loadTeamWeather(teamId, teamName, containerId) {
    $.ajax({
        url: `https://sportsdata.com/api/weather/${teamId}`,
        method: 'GET',
        dataType: 'json',
        success: function(data) {
            const weatherHtml = `
                <div class="professional-weather-card">
                    <div class="weather-card-header">
                        <h5 class="text-dark mb-0 text-center" style="font-weight: 600; font-size: 1.1rem;">
                            <i class="fas fa-cloud-sun me-2" style="color: #666;"></i> ${data.team} Forecast
                        </h5>
                    </div>
                    
                    <div class="weather-header-section">
                        <div class="weather-main-info">
                            <div class="weather-icon-large">
                                <img src="${data.weatherIcon}" alt="${data.shortForecast}" class="weather-main-icon" onerror="this.src='/img/weather/default.png'">
                            </div>
                            <div class="weather-temp-section">
                                <div class="weather-temperature">${data.temperature}</div>
                                <div class="weather-condition">${data.shortForecast}</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="weather-stats-grid">
                        <div class="weather-stat-item">
                            <div class="stat-icon">
                                <i class="fas fa-cloud-rain"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-value">${data.chanceofrain}</div>
                                <div class="stat-label">RAIN CHANCE</div>
                            </div>
                        </div>
                        
                        <div class="weather-stat-item">
                            <div class="stat-icon">
                                <i class="fas fa-wind"></i>
                            </div>
                            <div class="stat-content">
                                <div class="stat-value">${data.windSpeed}</div>
                                <div class="stat-label">WIND SPEED</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="weather-location">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>${data.city}, ${data.state}</span>
                    </div>
                    
                    <div class="weather-description">
                        <p>${data.detailedForecast}</p>
                    </div>
                </div>
            `;
            
            $(`#${containerId}`).html(weatherHtml);
        },
        error: function(xhr, status, error) {
            $(`#${containerId}`).html(`
                <div class="text-center" style="padding: 20px;">
                    <i class="fas fa-exclamation-triangle text-warning" style="font-size: 24px;"></i>
                    <p class="text-muted mt-2" style="font-size: 0.9rem;">Unable to load weather data for ${teamName}</p>
                </div>
            `);
        }
    });
}

// Generic Show Synopsis Modal function for all NFL teams
function showSynopsisModalNFL(marginId, title, modalId = 'synopsisModalNFL', contentId = 'synopsisContentNFL') {
    // Try multiple selectors to find the synopsis element
    let synopsisElement = document.querySelector(`[onclick*="showSynopsisModalNFL(${marginId}"]`);
    
    if (!synopsisElement) {
        // Try alternative selector
        synopsisElement = document.querySelector(`[data-synopsis]`);
    }
    
    const synopsis = synopsisElement ? synopsisElement.getAttribute('data-synopsis') : '';
    
    // Get margin data from data attributes
    const rating = synopsisElement ? synopsisElement.getAttribute('data-rating') : '2';
    const result = synopsisElement ? synopsisElement.getAttribute('data-result') : 'Win';
    
    // Get logo from data-team-logo
    let teamLogo = synopsisElement ? synopsisElement.getAttribute('data-team-logo') : '';
    
    // If no logo found, use a default NFL logo
    if (!teamLogo || teamLogo === '') {
        teamLogo = 'img/noimage.png';
    }
    
    // Ensure logo path starts with / if it's a relative path
    if (teamLogo && !teamLogo.startsWith('http') && !teamLogo.startsWith('/')) {
        teamLogo = '/' + teamLogo;
    }
    
    const imageDisplay = synopsisElement ? synopsisElement.getAttribute('data-image-display') : 'money.png';
  
    // Set the synopsis content (decode HTML entities and render as HTML)
    let synopsisContent = synopsis || '<p>No synopsis content available.</p>';
    
    // Decode HTML entities manually
    synopsisContent = synopsisContent
        .replace(/&nbsp;/g, ' ')
        .replace(/&#39;/g, "'")
        .replace(/&amp;/g, '&')
        .replace(/&lt;/g, '<')
        .replace(/&gt;/g, '>')
        .replace(/&quot;/g, '"')
        .replace(/&#x27;/g, "'")
        .replace(/&#x2F;/g, '/');
    
    // Generate stars based on rating
    let starsHtml = '';
    let ratingNum = 0;
    if (rating === 'Pass' || rating === 'PASS') {
        // Pass badge handled separately
    } else {
        ratingNum = parseInt(rating) || 0;
        for (let i = 0; i < ratingNum; i++) {
            starsHtml += '<i class="fas fa-star" style="color: #ffc107; font-size: 2.2rem;"></i>';
        }
    }

    // Add professional mobile-optimized margin header with real database data
    const contentWithHeading = `
        <div class="modal-margin-header">
            <div class="modal-margin-content">
                <!-- Rating section -->
                ${rating === 'Pass' || rating === 'PASS' ? 
                        `<div class="modal-pass-badge">PASS</div>` : 
                        `<h3 class="modal-title">${rating}</h3>`
                    }
                        
                <div class="modal-result-badge" ${ratingNum === 2 ? 'style="flex-direction: column;"' : ''}>
                    ${starsHtml}
                </div>
                
                <!-- Team logo -->
                <div class="modal-team-logo-container">
                    <img src="${teamLogo.startsWith('http') || teamLogo.startsWith('/') ? teamLogo : '/' + teamLogo.replace(/^\/+/, '')}" alt="Team Logo" class="modal-team-logo" onerror="this.src='/img/nfllogo/DAL.png';">
                </div>
                
                <!-- Title section -->
                <div class="modal-title-section">
                    <h3 class="modal-title">${title}</h3>
                </div>
                
                <!-- Result badge -->
                <div class="modal-result-badge">
                    <img src="/img/adds/${imageDisplay}" alt="${result}" class="modal-result-icon">
                </div>
            </div>
        </div>
        ${synopsisContent}`;
    
    document.getElementById(contentId).innerHTML = contentWithHeading;
    
    // Show the modal using jQuery without backdrop
    $(`#${modalId}`).modal({
        backdrop: false,
        keyboard: true
    });
    $(`#${modalId}`).modal('show');
    
    // Ensure modal has high z-index and remove any backdrop
    $(`#${modalId}`).css('z-index', '9999');
    $('.modal-backdrop').remove();
    $('body').removeClass('modal-open');
    $('body').css('padding-right', '0');
    
    // Theatre Spotlight Effect: Start fog after 5.5 seconds
    clearTimeout(window.fogTimeout); // Clear any existing timeout
    window.fogTimeout = setTimeout(() => {
        // Only activate fog if modal is still open
        if ($(`#${modalId}`).hasClass('show')) {
            $('#pageFogOverlay').addClass('active');
        }
    }, 1000); // 5.5 seconds delay for dramatic effect
    
    // Remove fog when modal closes
    $(`#${modalId}`).off('hidden.bs.modal.fog').on('hidden.bs.modal.fog', function() {
        clearTimeout(window.fogTimeout);
        $('#pageFogOverlay').removeClass('active');
    });
}
</script>

@endsection