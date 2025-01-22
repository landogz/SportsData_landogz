<style>
    .every-division-wrapper {
        display: grid;
        grid-template-columns: 1fr 45rem 1fr;
        align-items: center;
        gap: 20px;
    }

    .every-division-wrapper h6 {
        font-weight: 600;
    }

    .d-flex-col-one-inside {
        display: flex;
        justify-content: space-between;
    }
    .su-ats-ou {
        display: flex;
        justify-content: space-between;
        text-align: center;
        gap: 20px;
    }

    .every-division-column-left, .every-division-column-right {
        border: 8px solid #1f4328;
        padding: 1rem 0;
    }

    .every-division-column-middle {
        background-image: url('/img/division.png');
        background-size: cover;
        padding: 2rem 0;
    }

    .every-division-column-middle h6, .every-division-column-middle h3{
        color: white !important;
        padding-inline: 10px;
    }

    .h6-border-right-white {
        border-right: 1px solid #fff;
        padding-inline: 10px;
    }

    .custom-gap-division {
        gap: 20px;
    }

    .justify-content-evenly {
        justify-content: space-evenly;
    }

    .vertical-line-custom {
        height: 40px;
        border-right: 1px solid #868686;
        align-self: flex-end !important;
    }

    @media only screen and (max-width: 767px) {
        .every-division-wrapper {
            grid-template-columns: 1fr !important;
        }
    }

 .d-flex-col-one h6 {
    text-align: center;
}

.d-flex-col-one-inside h6 {
    margin: 0px 4px;
    font-size: 12px;
}.d-flex-col-one-inside {
    margin-top: 5px;
}
</style>

<div class="every-division-wrapper" id="division_1">
    <div class="every-division-column-left">
        <div class="d-flex justify-content-evenly align-items-center">
            <div class="d-flex-col-one">
                <h6>vs All Division</h6>
                <div class="d-flex-col-one-inside">
                    <h6>HF 1-5</h6>
                    <h6>RF 1-2</h6>
                </div>
                <div class="d-flex-col-one-inside">
                    <h6>HD 0-0</h6>
                    <h6>RD 1-1</h6>
                </div>
            </div>

            <div class="vertical-line-custom"></div>

            <div class="d-flex-col-one">
                <h6>vs All Non Division</h6>
                <div class="d-flex-col-one-inside">
                    <h6>HF 9-4</h6>
                    <h6>RF 5-2</h6>
                </div>
                <div class="d-flex-col-one-inside">
                    <h6>HD 1-0</h6>
                    <h6>RD 2-3</h6>
                </div>
            </div>
        </div>
    </div>

    <div class="every-division-column-middle">
        <div class="d-flex justify-content-center align-items-center custom-gap-division">
            <div class="su-ats-ou">
                <div class="py-1">
                    <h6 class="h6-border-right-white">SU</h6>
                    <h6>31-6</h6>
                </div>
                <div class="py-1">
                    <h6 class="h6-border-right-white">ATS</h6>
                    <h6>19-17</h6>
                </div>
                <div class="py-1">
                    <h6>OU</h6>
                    <h6>19-17</h6>
                </div>
                
            </div>

            <h3>AFC Championship</h3>

            <div class="text-center">
                <h6>
                    
                </h6>
            </div>
        </div>
    </div>

    <div class="every-division-column-right">
        
        <h6 class="text-center mb-2">Performance</h6>
        <div class="d-flex justify-content-evenly align-items-center">
            <div class="d-flex-col-one">
                <h6></h6>
                <div class="d-flex-col-one-inside">
                    <h6>off Win  &nbsp; &nbsp;15-13</h6>
                    <h6>off Su$ W 12-10</h6>
                </div>
                <div class="d-flex-col-one-inside">
                    <h6>off BB W &nbsp;9-8</h6>
                    <h6>off BB $W 3-5</h6>
                </div>
            </div>

            <div class="vertical-line-custom"></div>

            <div class="d-flex-col-one">
                <h6></h6>
                <div class="d-flex-col-one-inside">
                    <h6>foe off W &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;9-7</h6>
                    <h6>F off Su$ W 4-3</h6>
                </div>
                <div class="d-flex-col-one-inside">
                    <h6>foe off BB W  6-6</h6>
                    <h6>F off BB $W 1-2</h6>
                </div>
            </div>
        </div>
    </div>
</div>
