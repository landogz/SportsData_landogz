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

        /* Grid container for mobile layout */
        .bulk-various-color-table-wrapper {
            display: grid !important;
            grid-template-columns: 1fr !important;
            grid-auto-rows: auto;
            gap: 1rem !important;
        }

        /* NBA Team Grid Areas for Mobile */
        .boston-celtics-table {
            grid-area: 3;
        }

        .brooklyn-nets-table {
            grid-area: 5;
        }

        .new-york-knicks-table {
            grid-area: 7;
        }

        .philadelphia-76ers-table {
            grid-area: 9;
        }

        .toronto-raptors-table {
            grid-area: 11;
        }
    }
    .categories-border-right{
        border-right: 1px solid black !important;
    }
    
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

    .nfl-playoff-header-outer {
        margin-top: 20px;
        display: flex;
    }
    .nfl-playoff-header-double-border {
        border: 4px double white;
        padding: 5px 5px;
        background: #fff;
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

#synopsisModalNFL {
    z-index: 9999 !important;
}

#synopsisModalNFL .modal-dialog {
    z-index: 10000 !important;
}
/* Weather Card Styles */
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
/* End Weather Card Styles */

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
    overflow: hidden;
    flex-shrink: 0;
}

.modal-team-logo {
    width: 100%;
    height: 100%;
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

.blue-table table tbody tr td {
    font-size: 9px !important;
}

.container-max-width-custom {
    max-width: 1750px !important;
}

.bulk-various-color-table-wrapper {
    grid-template-columns: repeat(4, 424px);
    column-gap: 8px;
}
.tendencies-blue-wrapper {
    align-items: flex-start;
}

</style>

<!-- breadcrumb begin -->
<div class="breadcrumb-bettix expert-page">
    <div class="container">
        <div class="row">
            <div class="col-xl-7 col-lg-7">
                <div class="breadcrumb-content">
                    <h2 class="sdexperts-text-air">CBB</h2>
                    <div class="nfl-playoff-header-outer">
                        <div class="title-box-nfl" style="width: 72%;">
                            <div class="nfl-playoff-header-double-border" style="width: 100% !important; padding: 0px 0px !important;">
                                <div class="nfl-playoff-header-single-border" style="background-color: white; padding: 10px 10px !important;">
                                    <table class="nfl-playoff-header-table">
                                        <tr>
                                            <td class="nfl-playoff-header-label" style="width: 100px !important;">CBB RegSeason</td>
                                            <td class="nfl-playoff-header-years" style="padding-left: 53px !important;">
                                                <span class="nfl-playoff-header-bullet"></span>
                                                <a href="/cbbfastbreak2025" class="nfl-playoff-header-link">2025</a>
                                            </td>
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

<!-- Beta Banner -->
<div class="beta-banner" style="background: linear-gradient(135deg, #ff6b35 0%, #f7931e 100%); padding: 12px 0; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <p style="margin: 0; color: #ffffff; font-size: 14px; font-weight: 600; letter-spacing: 1px; text-transform: uppercase;">
                    <span style="background: rgba(255,255,255,0.2); padding: 4px 12px; border-radius: 4px; margin-right: 8px;">BETA VERSION</span>
                    <span style="opacity: 0.9;">This page is currently in beta. Features and Data might be updated Sporadically until further Notice.</span>
                </p>
            </div>
        </div>
    </div>
</div>

<div class="container container-max-width-custom">

    <!--TABLE OF CONTENTS-->
   

    @include('pages.sub-tables-cbb-2025_reg._cbb-mock-styles')

    <!--VARIOUS COLOR TABLES-->
    <div class="bulk-various-color-table-wrapper">


        
        <!--#####################################################################-->
        {{-- <div class="column-span-every-division">
            @include('pages.sub-title-division-nba-2025_reg.atlantic-division')
        </div> --}}
        
        @foreach($teamStats as $teamKey => $stats)
            @php
                // Use the exact view name from the mapping array
                $normalizedKey = strtoupper($teamKey); // ensure key matches array
                $viewFile = $viewName[$normalizedKey] ?? null;
            @endphp

            @if($viewFile)
                @includeIf('pages.sub-tables-cbb-2025_reg.' . $viewFile, [
                    'data' => $weatherData[$teamKey] ?? null,
                    'games' => $games[$teamKey] ?? [],
                    'teamStats' => $teamStats[$teamKey] ?? [],
                    'tendencies' => $tendenciesData[$teamKey] ?? [],
                    'boxes' => $boxesData[$teamKey] ?? [],
                    'injuries' => $injuriesData[$teamKey] ?? null,
                    'margins' => $marginsData[$teamKey] ?? [],
                    'rushingStats' => $rushingStatsData[$teamKey] ?? [],
                    'daysOfWeekData' => $daysOfWeekData[$teamKey] ?? []
                ])
            @endif
        @endforeach

       {{-- <!--PURDUE-->
        @include('pages.sub-tables-cbb-2025_reg.Purdue', [
            'data' => $weatherData['PURDUE'] ?? null,
            'games' => $games['PURDUE'] ?? [],
            'teamStats' => $teamStats['PURDUE'] ?? [],
            'tendencies' => $tendenciesData['PURDUE'] ?? [],
            'boxes' => $boxesData['PURDUE'] ?? [],
            'injuries' => $injuriesData['PURDUE'] ?? null,
            'margins' => $marginsData['PURDUE'] ?? [],
            'rushingStats' => $rushingStatsData['PURDUE'] ?? [],
            'daysOfWeekData' => $daysOfWeekData
        ])

        <!--HOUSTON U-->
        @include('pages.sub-tables-cbb-2025_reg.HoustonU', [
            'data' => $weatherData['HOUSTON-U'] ?? null,
            'games' => $games['HOUSTON-U'] ?? [],
            'teamStats' => $teamStats['HOUSTON-U'] ?? [],
            'tendencies' => $tendenciesData['HOUSTON-U'] ?? [],
            'boxes' => $boxesData['HOUSTON-U'] ?? [],
            'injuries' => $injuriesData['HOUSTON-U'] ?? null,
            'margins' => $marginsData['HOUSTON-U'] ?? [],
            'rushingStats' => $rushingStatsData['HOUSTON-U'] ?? [],
            'daysOfWeekData' => $daysOfWeekData
        ])
 
        <!--FLORIDA-->
        @include('pages.sub-tables-cbb-2025_reg.Florida', [
            'data' => $weatherData['FLORIDA'] ?? null,
            'games' => $games['FLORIDA'] ?? [],
            'teamStats' => $teamStats['FLORIDA'] ?? [],
            'tendencies' => $tendenciesData['FLORIDA'] ?? [],
            'boxes' => $boxesData['FLORIDA'] ?? [],
            'injuries' => $injuriesData['FLORIDA'] ?? null,
            'margins' => $marginsData['FLORIDA'] ?? [],
            'rushingStats' => $rushingStatsData['FLORIDA'] ?? [],
            'daysOfWeekData' => $daysOfWeekData
        ])

        <!--CONNECTICUT-->
        @include('pages.sub-tables-cbb-2025_reg.Connecticut', [
            'data' => $weatherData['CONNECTICUT'] ?? null,
            'games' => $games['CONNECTICUT'] ?? [],
            'teamStats' => $teamStats['CONNECTICUT'] ?? [],
            'tendencies' => $tendenciesData['CONNECTICUT'] ?? [],
            'boxes' => $boxesData['CONNECTICUT'] ?? [],
            'injuries' => $injuriesData['CONNECTICUT'] ?? null,
            'margins' => $marginsData['CONNECTICUT'] ?? [],
            'rushingStats' => $rushingStatsData['CONNECTICUT'] ?? [],
            'daysOfWeekData' => $daysOfWeekData
        ])

        <!--ST. JOHN'S-->
        @include('pages.sub-tables-cbb-2025_reg.StJohns', [
            'data' => $weatherData['STJOHNS'] ?? null,
            'games' => $games['STJOHNS'] ?? [],
            'teamStats' => $teamStats['STJOHNS'] ?? [],
            'tendencies' => $tendenciesData['STJOHNS'] ?? [],
            'boxes' => $boxesData['STJOHNS'] ?? [],
            'injuries' => $injuriesData['STJOHNS'] ?? null,
            'margins' => $marginsData['STJOHNS'] ?? [],
            'rushingStats' => $rushingStatsData['STJOHNS'] ?? [],
            'daysOfWeekData' => $daysOfWeekData
        ])

        <!--DUKE-->
        @include('pages.sub-tables-cbb-2025_reg.Duke', [
            'data' => $weatherData['DUKE'] ?? null,
            'games' => $games['DUKE'] ?? [],
            'teamStats' => $teamStats['DUKE'] ?? [],
            'tendencies' => $tendenciesData['DUKE'] ?? [],
            'boxes' => $boxesData['DUKE'] ?? [],
            'injuries' => $injuriesData['DUKE'] ?? null,
            'margins' => $marginsData['DUKE'] ?? [],
            'rushingStats' => $rushingStatsData['DUKE'] ?? [],
            'daysOfWeekData' => $daysOfWeekData
        ])

        <!--MICHIGAN-->
        @include('pages.sub-tables-cbb-2025_reg.Michigan', [
            'data' => $weatherData['MICHIGAN'] ?? null,
            'games' => $games['MICHIGAN'] ?? [],
            'teamStats' => $teamStats['MICHIGAN'] ?? [],
            'tendencies' => $tendenciesData['MICHIGAN'] ?? [],
            'boxes' => $boxesData['MICHIGAN'] ?? [],
            'injuries' => $injuriesData['MICHIGAN'] ?? null,
            'margins' => $marginsData['MICHIGAN'] ?? [],
            'rushingStats' => $rushingStatsData['MICHIGAN'] ?? [],
            'daysOfWeekData' => $daysOfWeekData
        ])

        <!--BYU-->
        @include('pages.sub-tables-cbb-2025_reg.BYU', [
            'data' => $weatherData['BYU'] ?? null,
            'games' => $games['BYU'] ?? [],
            'teamStats' => $teamStats['BYU'] ?? [],
            'tendencies' => $tendenciesData['BYU'] ?? [],
            'boxes' => $boxesData['BYU'] ?? [],
            'injuries' => $injuriesData['BYU'] ?? null,
            'margins' => $marginsData['BYU'] ?? [],
            'rushingStats' => $rushingStatsData['BYU'] ?? [],
            'daysOfWeekData' => $daysOfWeekData
        ])

        <!--KENTUCKY-->
        @include('pages.sub-tables-cbb-2025_reg.Kentucky', [
            'data' => $weatherData['KENTUCKY'] ?? null,
            'games' => $games['KENTUCKY'] ?? [],
            'teamStats' => $teamStats['KENTUCKY'] ?? [],
            'tendencies' => $tendenciesData['KENTUCKY'] ?? [],
            'boxes' => $boxesData['KENTUCKY'] ?? [],
            'injuries' => $injuriesData['KENTUCKY'] ?? null,
            'margins' => $marginsData['KENTUCKY'] ?? [],
            'rushingStats' => $rushingStatsData['KENTUCKY'] ?? [],
            'daysOfWeekData' => $daysOfWeekData
        ])

        <!--TEXAS TECH-->
        @include('pages.sub-tables-cbb-2025_reg.TexasTech', [
            'data' => $weatherData['TEXASTECH'] ?? null,
            'games' => $games['TEXASTECH'] ?? [],
            'teamStats' => $teamStats['TEXASTECH'] ?? [],
            'tendencies' => $tendenciesData['TEXASTECH'] ?? [],
            'boxes' => $boxesData['TEXASTECH'] ?? [],
            'injuries' => $injuriesData['TEXASTECH'] ?? null,
            'margins' => $marginsData['TEXASTECH'] ?? [],
            'rushingStats' => $rushingStatsData['TEXASTECH'] ?? [],
            'daysOfWeekData' => $daysOfWeekData
        ])

        <!--LOUISVILLE-->
        @include('pages.sub-tables-cbb-2025_reg.Louisville', [
            'data' => $weatherData['LOUISVILLE'] ?? null,
            'games' => $games['LOUISVILLE'] ?? [],
            'teamStats' => $teamStats['LOUISVILLE'] ?? [],
            'tendencies' => $tendenciesData['LOUISVILLE'] ?? [],
            'boxes' => $boxesData['LOUISVILLE'] ?? [],
            'injuries' => $injuriesData['LOUISVILLE'] ?? null,
            'margins' => $marginsData['LOUISVILLE'] ?? [],
            'rushingStats' => $rushingStatsData['LOUISVILLE'] ?? [],
            'daysOfWeekData' => $daysOfWeekData
        ])

        <!--UCLA-->
        @include('pages.sub-tables-cbb-2025_reg.UCLA', [
            'data' => $weatherData['UCLA'] ?? null,
            'games' => $games['UCLA'] ?? [],
            'teamStats' => $teamStats['UCLA'] ?? [],
            'tendencies' => $tendenciesData['UCLA'] ?? [],
            'boxes' => $boxesData['UCLA'] ?? [],
            'injuries' => $injuriesData['UCLA'] ?? null,
            'margins' => $marginsData['UCLA'] ?? [],
            'rushingStats' => $rushingStatsData['UCLA'] ?? [],
            'daysOfWeekData' => $daysOfWeekData
        ])

         <!--ARIZONA-->
        @include('pages.sub-tables-cbb-2025_reg.Arizona', [
            'data' => $weatherData['ARIZONA'] ?? null,
            'games' => $games['ARIZONA'] ?? [],
            'teamStats' => $teamStats['ARIZONA'] ?? [],
            'tendencies' => $tendenciesData['ARIZONA'] ?? [],
            'boxes' => $boxesData['ARIZONA'] ?? [],
            'injuries' => $injuriesData['ARIZONA'] ?? null,
            'margins' => $marginsData['ARIZONA'] ?? [],
            'rushingStats' => $rushingStatsData['ARIZONA'] ?? [],
            'daysOfWeekData' => $daysOfWeekData
        ])

        <!--ARKANSAS-->
        @include('pages.sub-tables-cbb-2025_reg.Arkansas', [
            'data' => $weatherData['ARKANSAS'] ?? null,
            'games' => $games['ARKANSAS'] ?? [],
            'teamStats' => $teamStats['ARKANSAS'] ?? [],
            'tendencies' => $tendenciesData['ARKANSAS'] ?? [],
            'boxes' => $boxesData['ARKANSAS'] ?? [],
            'injuries' => $injuriesData['ARKANSAS'] ?? null,
            'margins' => $marginsData['ARKANSAS'] ?? [],
            'rushingStats' => $rushingStatsData['ARKANSAS'] ?? [],
            'daysOfWeekData' => $daysOfWeekData
        ])

        <!--ALABAMA-->
        @include('pages.sub-tables-cbb-2025_reg.Alabama', [
            'data' => $weatherData['ALAMABA'] ?? null,
            'games' => $games['ALAMABA'] ?? [],
            'teamStats' => $teamStats['ALAMABA'] ?? [],
            'tendencies' => $tendenciesData['ALAMABA'] ?? [],
            'boxes' => $boxesData['ALAMABA'] ?? [],
            'injuries' => $injuriesData['ALAMABA'] ?? null,
            'margins' => $marginsData['ALAMABA'] ?? [],
            'rushingStats' => $rushingStatsData['ALAMABA'] ?? [],
            'daysOfWeekData' => $daysOfWeekData
        ])

         <!--IOWASTATE-->
        @include('pages.sub-tables-cbb-2025_reg.IowaState', [
            'data' => $weatherData['IOWASTATE'] ?? null,
            'games' => $games['IOWASTATE'] ?? [],
            'teamStats' => $teamStats['IOWASTATE'] ?? [],
            'tendencies' => $tendenciesData['IOWASTATE'] ?? [],
            'boxes' => $boxesData['IOWASTATE'] ?? [],
            'injuries' => $injuriesData['IOWASTATE'] ?? null,
            'margins' => $marginsData['IOWASTATE'] ?? [],
            'rushingStats' => $rushingStatsData['IOWASTATE'] ?? [],
            'daysOfWeekData' => $daysOfWeekData
        ])

         <!--ILLINOIS-->
        @include('pages.sub-tables-cbb-2025_reg.Illinois', [
            'data' => $weatherData['ILLINOIS'] ?? null,
            'games' => $games['ILLINOIS'] ?? [],
            'teamStats' => $teamStats['ILLINOIS'] ?? [],
            'tendencies' => $tendenciesData['ILLINOISE'] ?? [],
            'boxes' => $boxesData['ILLINOIS'] ?? [],
            'injuries' => $injuriesData['ILLINOIS'] ?? null,
            'margins' => $marginsData['ILLINOIS'] ?? [],
            'rushingStats' => $rushingStatsData['ILLINOIS'] ?? [],
            'daysOfWeekData' => $daysOfWeekData
        ])

        <!--TENNESSEE -->
        @include('pages.sub-tables-cbb-2025_reg.Tennessee', [
            'data' => $weatherData['TENNESSEE'] ?? null,
            'games' => $games['TENNESSEE'] ?? [],
            'teamStats' => $teamStats['TENNESSEE'] ?? [],
            'tendencies' => $tendenciesData['TENNESSEE'] ?? [],
            'boxes' => $boxesData['TENNESSEE'] ?? [],
            'injuries' => $injuriesData['TENNESSEE'] ?? null,
            'margins' => $marginsData['TENNESSEE'] ?? [],
            'rushingStats' => $rushingStatsData['TENNESSEE'] ?? [],
            'daysOfWeekData' => $daysOfWeekData
        ])

         <!--KANSAS -->
        @include('pages.sub-tables-cbb-2025_reg.Kansas', [
            'data' => $weatherData['KANSAS'] ?? null,
            'games' => $games['KANSAS'] ?? [],
            'teamStats' => $teamStats['KANSAS'] ?? [],
            'tendencies' => $tendenciesData['KANSAS'] ?? [],
            'boxes' => $boxesData['KANSAS'] ?? [],
            'injuries' => $injuriesData['KANSAS'] ?? null,
            'margins' => $marginsData['KANSAS'] ?? [],
            'rushingStats' => $rushingStatsData['KANSAS'] ?? [],
            'daysOfWeekData' => $daysOfWeekData
        ])

         <!--AUBURN -->
        @include('pages.sub-tables-cbb-2025_reg.Auburn', [
            'data' => $weatherData['AUBURN'] ?? null,
            'games' => $games['AUBURN'] ?? [],
            'teamStats' => $teamStats['AUBURN'] ?? [],
            'tendencies' => $tendenciesData['AUBURN'] ?? [],
            'boxes' => $boxesData['AUBURN'] ?? [],
            'injuries' => $injuriesData['AUBURN'] ?? null,
            'margins' => $marginsData['AUBURN'] ?? [],
            'rushingStats' => $rushingStatsData['AUBURN'] ?? [],
            'daysOfWeekData' => $daysOfWeekData
        ])

        <!--GONZAGA -->
        @include('pages.sub-tables-cbb-2025_reg.Gonzaga', [
            'data' => $weatherData['GONZAGA'] ?? null,
            'games' => $games['GONZAGA'] ?? [],
            'teamStats' => $teamStats['GONZAGA'] ?? [],
            'tendencies' => $tendenciesData['GONZAGA'] ?? [],
            'boxes' => $boxesData['GONZAGA'] ?? [],
            'injuries' => $injuriesData['GONZAGA'] ?? null,
            'margins' => $marginsData['GONZAGA'] ?? [],
            'rushingStats' => $rushingStatsData['GONZAGA'] ?? [],
            'daysOfWeekData' => $daysOfWeekData
        ])

        <!--MICHIGANSTATE -->
        @include('pages.sub-tables-cbb-2025_reg.MichiganState', [
            'data' => $weatherData['MICHIGANSTATE'] ?? null,
            'games' => $games['MICHIGANSTATE'] ?? [],
            'teamStats' => $teamStats['MICHIGANSTATE'] ?? [],
            'tendencies' => $tendenciesData['MICHIGANSTATE'] ?? [],
            'boxes' => $boxesData['MICHIGANSTATE'] ?? [],
            'injuries' => $injuriesData['MICHIGANSTATE'] ?? null,
            'margins' => $marginsData['MICHIGANSTATE'] ?? [],
            'rushingStats' => $rushingStatsData['MICHIGANSTATE'] ?? [],
            'daysOfWeekData' => $daysOfWeekData
        ])

        <!--CREIGHTON -->
        @include('pages.sub-tables-cbb-2025_reg.Creighton', [
            'data' => $weatherData['CREIGHTONE'] ?? null,
            'games' => $games['CREIGHTON'] ?? [],
            'teamStats' => $teamStats['CREIGHTON'] ?? [],
            'tendencies' => $tendenciesData['CREIGHTON'] ?? [],
            'boxes' => $boxesData['CREIGHTON'] ?? [],
            'injuries' => $injuriesData['CREIGHTON'] ?? null,
            'margins' => $marginsData['CREIGHTON'] ?? [],
            'rushingStats' => $rushingStatsData['CREIGHTON'] ?? [],
            'daysOfWeekData' => $daysOfWeekData
        ])

        <!--WISCONSIN -->
        @include('pages.sub-tables-cbb-2025_reg.Wisconsin', [
            'data' => $weatherData['WISCONSIN'] ?? null,
            'games' => $games['WISCONSIN'] ?? [],
            'teamStats' => $teamStats['WISCONSIN'] ?? [],
            'tendencies' => $tendenciesData['WISCONSIN'] ?? [],
            'boxes' => $boxesData['WISCONSIN'] ?? [],
            'injuries' => $injuriesData['WISCONSIN'] ?? null,
            'margins' => $marginsData['WISCONSIN'] ?? [],
            'rushingStats' => $rushingStatsData['WISCONSIN'] ?? [],
            'daysOfWeekData' => $daysOfWeekData
        ]) 
 --}}

    </div>

    <!--SPORTS DATA SCHEDULE TABLES-->
</div>

<!-- Fog Overlay for Theatre Spotlight Effect -->
<div id="pageFogOverlay" class="page-fog-overlay"></div>

<!-- Generic Synopsis Modal for all NBA teams - USA Theme: Red, White & Blue -->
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
// Generic function to load team weather via AJAX (for all NBA teams)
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

// Generic Show Synopsis Modal function for all NBA teams
function showSynopsisModalNFL(marginId, title, modalId = 'synopsisModalNFL', contentId = 'synopsisContentNFL') {
    let synopsisElement = document.querySelector(`[onclick*="showSynopsisModalNFL(${marginId}"]`);
    
    if (!synopsisElement) {
        synopsisElement = document.querySelector(`[data-synopsis]`);
    }
    
    const synopsis = synopsisElement ? synopsisElement.getAttribute('data-synopsis') : '';
    const rating = synopsisElement ? synopsisElement.getAttribute('data-rating') : '2';
    const result = synopsisElement ? synopsisElement.getAttribute('data-result') : 'Win';
    let teamLogo = synopsisElement ? synopsisElement.getAttribute('data-team-logo') : '';
    
    if (!teamLogo || teamLogo === '') {
        teamLogo = 'img/noimage.png';
    }
    
    if (teamLogo && !teamLogo.startsWith('http') && !teamLogo.startsWith('/')) {
        teamLogo = '/' + teamLogo;
    }
    
    const imageDisplay = synopsisElement ? synopsisElement.getAttribute('data-image-display') : 'money.png';
  
    let synopsisContent = synopsis || '<p>No synopsis content available.</p>';
    
    synopsisContent = synopsisContent
        .replace(/&nbsp;/g, ' ')
        .replace(/&#39;/g, "'")
        .replace(/&amp;/g, '&')
        .replace(/&lt;/g, '<')
        .replace(/&gt;/g, '>')
        .replace(/&quot;/g, '"')
        .replace(/&#x27;/g, "'")
        .replace(/&#x2F;/g, '/');
    
    let starsHtml = '';
    let ratingNum = 0;
    if (rating === 'Pass' || rating === 'PASS') {
    } else {
        ratingNum = parseInt(rating) || 0;
        for (let i = 0; i < ratingNum; i++) {
            starsHtml += '<i class="fas fa-star" style="color: #ffc107; font-size: 2.2rem;"></i>';
        }
    }

    const contentWithHeading = `
        <div class="modal-margin-header">
            <div class="modal-margin-content">
                ${rating === 'Pass' || rating === 'PASS' ? 
                        `<div class="modal-pass-badge">PASS</div>` : 
                        `<h3 class="modal-title">${rating}</h3>`
                    }
                        
                <div class="modal-result-badge" ${ratingNum === 2 ? 'style="flex-direction: column;"' : ''}>
                    ${starsHtml}
                </div>
                
                <div class="modal-team-logo-container">
                    <img src="${teamLogo.startsWith('http') || teamLogo.startsWith('/') ? teamLogo : '/' + teamLogo.replace(/^\/+/, '')}" alt="Team Logo" class="modal-team-logo" onerror="this.src='/img/nfllogo/DAL.png';">
                </div>
                
                <div class="modal-title-section">
                    <h3 class="modal-title">${title}</h3>
                </div>
                
                <div class="modal-result-badge">
                    <img src="/img/adds/${imageDisplay}" alt="${result}" class="modal-result-icon">
                </div>
            </div>
        </div>
        ${synopsisContent}`;
    
    document.getElementById(contentId).innerHTML = contentWithHeading;
    
    $(`#${modalId}`).modal({
        backdrop: false,
        keyboard: true
    });
    $(`#${modalId}`).modal('show');
    
    $(`#${modalId}`).css('z-index', '9999');
    $('.modal-backdrop').remove();
    $('body').removeClass('modal-open');
    $('body').css('padding-right', '0');
    
    clearTimeout(window.fogTimeout);
    window.fogTimeout = setTimeout(() => {
        if ($(`#${modalId}`).hasClass('show')) {
            $('#pageFogOverlay').addClass('active');
        }
    }, 1000);
    
    $(`#${modalId}`).off('hidden.bs.modal.fog').on('hidden.bs.modal.fog', function() {
        clearTimeout(window.fogTimeout);
        $('#pageFogOverlay').removeClass('active');
    });
}
</script>

@endsection

