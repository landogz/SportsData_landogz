<style>
@media (max-width: 767.98px) {
   #capper-container{
    margin-top: 45px !important;
    }
}
</style>

<div class="single-sidebar" style="display: flex;justify-content: center;flex-direction: column;    align-items: center;">
    {{-- <h4 class="title">Conference Tipoff</h4> --}}
    <img src="{{ asset('img/blog/finals - Copy.jpg') }}" alt="" style="width: 90%;height: auto;">
    <h4 class="" style="margin-top: 20px;">Conference Finals</h4>
    {{-- <img src="{{ asset('img/blog/four1.jpg') }}" alt="" style="width: 80%;height: auto;"><br>
    <img src="{{ asset('img/blog/four3.jpg') }}" alt="" style="width: 80%;height: auto;"> --}}
    <style>
        .custom-table {
            font-size: 16px;
            margin-top: 32px;
            margin-bottom: 0px;
            width: 100%;
            table-layout: fixed; /* Ensures column widths are respected */
        }
    
        .custom-table td {
            height: 40px;
            padding: 30px; /* Adds spacing */
        }
     
    </style> 
    
    <table class="table custom-table" style="display: none;">
        <colgroup>
            <col style="width: 35%;">
            <col style="width: 65%;">
        </colgroup>
        <tbody>
            <tr>
                <td>Rnd 1</td>
                <td>•&emsp; 3/18&emsp;&nbsp;&nbsp; >> &emsp;&nbsp;&nbsp;3/21</td>
            </tr>
            <tr>
                <td>Rnd 2</td>
                <td>•&emsp; 3/22&emsp;&nbsp;&nbsp; >> &emsp;&nbsp;&nbsp;3/23</td>
            </tr>
            <tr>
                <td>Sweet 16</td>
                <td>•&emsp; 3/27&emsp;&nbsp;&nbsp; >> &emsp;&nbsp;&nbsp;3/28</td>
            </tr>
            <tr>
                <td>Elite 8</td>
                <td>•&emsp; 3/29&emsp;&nbsp;&nbsp; >> &emsp;&nbsp;&nbsp;3/30</td>
            </tr>
        </tbody>
    </table>
</div>


<div class="single-sidebar">
    <h4 class="title">Yesterday Winners</h4>
    <div class="authority bettor-ranking" style="display: block;padding: 0px 0 !important;margin-top:0px;">
           
        <div class="container ran-cont">
            <div class="tab-content" id="rank-tabContent">
                <div class="tab-pane fade show active" id="rank-all" role="tabpanel" aria-labelledby="rank-all-tab">
                    <div class="all-members">
                        <div id="capper-container"  class="row g-lg-0 g-5" style="justify-content:center; margin-top: 0px;">
                                <!-- Dynamically populated capper data will go here -->
                            </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="single-sidebar">
    <h4 class="title">Important Links</h4>
    <div class="tags">
        <a href="/cfbplayoffs">CFB Playoffs</a>
        <a href="/nfltouchdown">NFL Touchdown</a>
        <a href="/home#results">Results Center</a>
        <a href="/alltime">All Time</a>
    </div>
</div>



 
<script src="https://www.playbooksports.com/sdexperts/assets/js/jquery-3.6.0.min.js"></script>
<script>
        document.getElementById('magic_modal_1').addEventListener('click', function () {
var modal = new bootstrap.Modal(document.getElementById('MARQUEE_modal'));
modal.show();
});

document.getElementById('btnMARQUEE_modal').addEventListener('click', function () {
const modals = document.getElementById('MARQUEE_modal');
if (modals.classList.contains('show')) {
    modals.classList.remove('show'); // Remove the "show" class
    modals.style.display = 'none'; // Hide the modal
    document.body.classList.remove('modal-open'); // Remove modal-open class from body
    document.body.style.paddingRight = ''; // Reset padding-right style
    const backdrop = document.querySelector('.modal-backdrop'); // Remove the backdrop
    if (backdrop) backdrop.remove();
}
});


    $(document).ready(function() {

// Make the AJAX request to the API
$.ajax({
    url: 'fetchData_yesterday',
    type: 'GET',
    dataType: 'json',
    success: function(response) {
        if (response.length > 0) {
            // Shuffle the array to randomize selection
            let shuffled = response.sort(() => 0.5 - Math.random());
            
            // Pick the first 3 items
            let selectedItems = shuffled.slice(0, 3);

            // Process and display only the selected items
            $.each(selectedItems, function(index, item) {
                var htmlContent = `
                   <div class="single-authority-member" style="margin-top:40px;">
                            <div class="part-pic">
                                <a href="https://www.picksite.com/picks?ECAPPER_ID=${item.ecapper_id}"><img class="${item.ecapper_id}" src="https://www.playbooksports.com${item.photo_lrg}" alt=""></a>
                            </div>
                            <div class="part-info" style="margin-left: auto;margin-right: auto;">
                                <span class="member-name">${item.ecapper_name}</span>
                                <span class="member-designation">
                                    <span class="winning-number">${item.total_record}<br>${item.total_record_10}</span>
                                </span>
                            </div>
                        </div>
                `;
                $('#capper-container').append(htmlContent);
            });
        }
    },
    error: function(xhr, status, error) {
        console.error('AJAX request failed:', error);
    }
});


});
</script>