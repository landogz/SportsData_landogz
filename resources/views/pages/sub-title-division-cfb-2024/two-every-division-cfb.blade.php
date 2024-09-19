<style>
    /* .every-division-wrapper {
        display: grid;
        grid-template-columns: 1fr 45rem 1fr;
        align-items: center;
        gap: 20px;
    } */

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
.every-division-column-left, .every-division-column-right {
         border: 8px solid #1f4328; 
         align-content: center;
        padding: 1rem 0;
    }
    .every-division-wrapper h6 {
    color:black;

}
.equal_left_side h6{
    font-size:1rem;
}
</style>

<div class="every-division-wrapper"  id="division_2">
    <div class="every-division-column-left"  style="height: 100%;">
    
        <div class="row equal_left_side">
                                <div class="row col-6">
                                    <div class="col-6"><h6>Favs</h6>
                                    </div>
                                    <div class="col-6"><h6>6-4</h6>
                                    </div>
                                </div>
                                <div class="row col-6">
                                    <div class="col-6"><h6>DD HF</h6>
                                    </div>
                                    <div class="col-6"><h6>3-4</h6>
                                    </div>
                                </div>
                            </div>
            
                            <div class="row equal_left_side">
                                <div class="row col-6">
                                    <div class="col-6"><h6>H Favs</h6>
                                    </div>
                                    <div class="col-6"><h6>3-4</h6>
                                    </div>
                                    </div>
                                <div class="row col-6">
                                    <div class="col-6"><h6>H Dogs</h6>
                                    </div>
                                    <div class="col-6"><h6>0-1</h6>
                                    </div>
                                </div>
                            </div>

    </div>

    <div class="every-division-column-middle" style="height: 100%;">
            <div class="d-flex justify-content-center align-items-center custom-gap-division"  style="margin-top: 10px;">
                    <div class="su-ats-ou">
                        <div class="py-1">
                            <h6 class="h6-border-right-white">SU</h6>
                            <h6>10-2</h6>
                        </div>
                        <div class="py-1">
                            <h6 class="h6-border-right-white">ATS</h6>
                            <h6>7-5</h6>
                        </div>
                        <div class="py-1">
                            <h6>OU</h6>
                            <h6>5-7</h6>
                        </div>
                        <div class="py-1">
                        <h3>Knockin On The Door</h3>     
                        </div>
                        
                    </div>     
            </div>
    </div>

    <div class="every-division-column-right"  style="height: 100%;">
        <div class="row equal_left_side">
                                <div class="row col-6">
                                    <div class="col-6"><h6>Dogs</h6>
                                    </div>
                                    <div class="col-6"><h6>1-1</h6>
                                    </div>
                                </div>
                                <div class="row col-6">
                                    <div class="col-6"><h6>DD RF </h6>
                                    </div>
                                    <div class="col-6"><h6>2-0</h6>
                                    </div>
                                </div>
                            </div>
            
                            <div class="row equal_left_side">
                                <div class="row col-6">
                                    <div class="col-6"><h6>R Dogs</h6>
                                    </div>
                                    <div class="col-6"><h6>1-0</h6>
                                    </div>
                                    </div>
                                <div class="row col-6">
                                    <div class="col-6"><h6>R Favs</h6>
                                    </div>
                                    <div class="col-6"><h6>3-0</h6>
                                    </div>
                                </div>
                            </div>

    </div>
</div>
