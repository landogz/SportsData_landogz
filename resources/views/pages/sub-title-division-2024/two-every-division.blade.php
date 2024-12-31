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
    margin: 0px 10px;
}
</style>

<div class="every-division-wrapper"  id="division_2">
    <div class="every-division-column-left">
        <div class="d-flex justify-content-evenly align-items-center">
            <div class="d-flex-col-one">
                <h6>Vs NFC NORTH</h6>
                <div class="d-flex-col-one-inside">
                    <h6>HF 2-5</h6>
                    <h6>RF 2-1</h6>
                </div>
                <div class="d-flex-col-one-inside">
                    <h6>HD 1-2</h6>
                    <h6>RD 5-2</h6>
                </div>
            </div>

            <div class="vertical-line-custom"></div>

            <div class="d-flex-col-one">
                <h6>vs All Non Div</h6>
                <div class="d-flex-col-one-inside">
                    <h6>HF 13-5</h6>
                    <h6>RF 10-3</h6>
                </div>
                <div class="d-flex-col-one-inside">
                    <h6>HD 3-0</h6>
                    <h6>RD 1-5</h6>
                </div>
            </div>
        </div>
    </div>

    <div class="every-division-column-middle">
        <div class="d-flex justify-content-center align-items-center custom-gap-division">
            <div class="su-ats-ou">
                <div class="py-1">
                    <h6 class="h6-border-right-white">SU</h6>
                    <h6>45-20</h6>
                </div>
                <div class="py-1">
                    <h6 class="h6-border-right-white">ATS</h6>
                    <h6>38-22</h6>
                </div>
                <div class="py-1">
                    <h6>OU</h6>
                    <h6>29-33</h6>
                </div>
                
            </div>

            <h3>NFC North Division</h3>

            <div class="text-center">
                <h6>
                    Rank 1
                </h6>
            </div>
        </div>
    </div>

    <div class="every-division-column-right">
        <div class="d-flex justify-content-evenly align-items-center">
            <div class="d-flex-col-one">
                <h6>Vs NFC WEST</h6>
                <div class="d-flex-col-one-inside">
                    <h6>HF 5-1</h6>
                    <h6>RF 4-1</h6>
                </div>
                <div class="d-flex-col-one-inside">
                    <h6>HD 1-0</h6>
                    <h6>RD 0-2</h6>
                </div>
            </div>

            <div class="vertical-line-custom"></div>

            <div class="d-flex-col-one">
                <h6>Vs AFC SOUTH</h6>
                <div class="d-flex-col-one-inside">
                    <h6>HF 4-1</h6>
                    <h6>RF 2-2</h6>
                </div>
                <div class="d-flex-col-one-inside">
                    <h6>HD 2-0</h6>
                    <h6>RD 1-1</h6>
                </div>
            </div>
        </div>
    </div>
</div>
