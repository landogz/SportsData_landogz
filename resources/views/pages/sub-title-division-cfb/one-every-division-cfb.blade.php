<style>
    .every-division-wrapper {
        display: grid;
        grid-template-columns: 400px 1fr 400px  !important;
        align-items: center;
        gap: 10px !important;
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
        /* border: 8px solid #1f4328; */
        padding: 1rem 0;
    }

    .every-division-column-middle {
        background-image: url('/img/division.png');
        background-size: cover;        
    background-repeat: no-repeat;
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
.equal_left_side{
    color: white;justify-content: center;align-items: center;font-weight: 600;margin-top:6px;margin-left:10px;
}
</style>

<div class="every-division-wrapper" id="division_1">
    <div class="every-division-column-left every-division-column-middle" style="height: 100%;">
                            <div class="row equal_left_side">
                                <div class="row col-6">
                                    <div class="col-6">Favs
                                    </div>
                                    <div class="col-6">19-19
                                    </div>
                                </div>
                                <div class="row col-6">
                                    <div class="col-6">DD&nbsp;HF
                                    </div>
                                    <div class="col-6">9-10
                                    </div>
                                </div>
                            </div>
            
                            <div class="row equal_left_side">
                                <div class="row col-6">
                                    <div class="col-6">H&nbsp;Favs
                                    </div>
                                    <div class="col-6">10-11
                                    </div>
                                    </div>
                                <div class="row col-6">
                                    <div class="col-6">H&nbsp;Dogs
                                    </div>
                                    <div class="col-6">0-0
                                    </div>
                                </div>
                            </div>
    </div>

        <div class="every-division-column-middle" style="height: 100%;">
            <div class="d-flex justify-content-center align-items-center custom-gap-division" style="margin-top: 10px;">
                    <div class="su-ats-ou">
                        <div class="py-1">
                            <h6 class="h6-border-right-white">SU</h6>
                            <h6>44-0</h6>
                        </div>
                        <div class="py-1">
                            <h6 class="h6-border-right-white">ATS</h6>
                            <h6>20-19</h6>
                        </div>
                        <div class="py-1">
                            <h6>OU</h6>
                            <h6>22-22</h6>
                        </div>
                        <div class="py-1">
                        <h3>First Four</h3>
                        </div>
                       
                        
                    </div>     
            </div>
        </div>

    <div class="every-division-column-right every-division-column-middle" style="height: 100%;">
    <div class="row equal_left_side">
                                <div class="row col-6">
                                    <div class="col-6">Dogs
                                    </div>
                                    <div class="col-6">1-0
                                    </div>
                                </div>
                                <div class="row col-6">
                                    <div class="col-6">DD&nbsp;RF
                                    </div>
                                    <div class="col-6">5-7
                                    </div>
                                </div>
                            </div>
            
                            <div class="row equal_left_side">
                                <div class="row col-6">
                                    <div class="col-6">R&nbsp;Dog
                                    </div>
                                    <div class="col-6">1-0
                                    </div>
                                    </div>
                                <div class="row col-6">
                                    <div class="col-6">R&nbsp;Favs
                                    </div>
                                    <div class="col-6">8-8
                                    </div>
                                </div>
                            </div>
    </div>
</div>
