<style>
@media (max-width: 767.98px) {
   #capper-container{
    margin-top: 45px !important;
    }
}

/* Lightbox Modal Styles */
.lightbox-modal {
    display: none;
    position: fixed;
    z-index: 9999;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.9);
    animation: fadeIn 0.3s ease-in-out;
}

.lightbox-content {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    max-width: 90%;
    max-height: 90%;
    animation: zoomIn 0.3s ease-in-out;
}

.lightbox-content img {
    width: 100%;
    height: auto;
    border-radius: 8px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
}

.lightbox-close {
    position: absolute;
    top: 20px;
    right: 35px;
    color: #fff;
    font-size: 40px;
    font-weight: bold;
    cursor: pointer;
    z-index: 10000;
    transition: color 0.3s ease;
}

.lightbox-close:hover {
    color: #ccc;
}

.clickable-image {
    cursor: pointer;
    transition: transform 0.2s ease, opacity 0.2s ease;
}

.clickable-image:hover {
    transform: scale(1.02);
    opacity: 0.9;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes zoomIn {
    from { transform: translate(-50%, -50%) scale(0.8); opacity: 0; }
    to { transform: translate(-50%, -50%) scale(1); opacity: 1; }
}

/* Mobile responsive */
@media (max-width: 768px) {
    .lightbox-content {
        max-width: 95%;
        max-height: 95%;
    }
    
    .lightbox-close {
        top: 10px;
        right: 20px;
        font-size: 30px;
    }
}
</style>

<div class="single-sidebar" style="display: flex;justify-content: center;flex-direction: column;    align-items: center;padding: 10px 0px;">
    {{-- <h4 class="title">Conference Tipoff</h4> --}}
    <img src="{{ asset('img/blog/PastedGraphic-1.png') }}" alt="" class="clickable-image" style="width: 100%;height: auto;" onclick="openLightbox('{{ asset('img/blog/PastedGraphic-1.png') }}')">
    <h4 class="" style="margin-top: 20px;">Tipoff Sept 14th</h4>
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

<!-- Lightbox Modal -->
<div id="lightboxModal" class="lightbox-modal">
    <span class="lightbox-close" onclick="closeLightbox()">&times;</span>
    <div class="lightbox-content">
        <img id="lightboxImage" src="" alt="">
    </div>
</div>

 
<script src="https://www.playbooksports.com/sdexperts/assets/js/jquery-3.6.0.min.js"></script>
<script>
// Lightbox Functions
function openLightbox(imageSrc) {
    const modal = document.getElementById('lightboxModal');
    const lightboxImage = document.getElementById('lightboxImage');
    
    lightboxImage.src = imageSrc;
    modal.style.display = 'block';
    document.body.style.overflow = 'hidden'; // Prevent background scrolling
}

function closeLightbox() {
    const modal = document.getElementById('lightboxModal');
    modal.style.display = 'none';
    document.body.style.overflow = 'auto'; // Restore scrolling
}

// Close lightbox when clicking outside the image
document.getElementById('lightboxModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeLightbox();
    }
});

// Close lightbox with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeLightbox();
    }
});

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