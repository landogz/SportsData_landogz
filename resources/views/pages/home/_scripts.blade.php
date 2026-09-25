    <script>
		

	document.addEventListener('DOMContentLoaded', function () {
	
		 // Initialize the modal with Bootstrap
		 var modalElement = document.getElementById('scrollModal');
    var modal = new bootstrap.Modal(modalElement, {
        backdrop: 'static',  // Ensures modal does not close when clicking outside
        keyboard: false      // Prevents closing with the escape key
    });

 // Close the modal when clicking the "Continue reading" button
 document.querySelector('.btn-close-custom-close').addEventListener('click', function() {
	const modals = document.getElementById('scrollModal');
        if (modals.classList.contains('show')) {
            modals.classList.remove('show'); // Remove the "show" class
            modals.style.display = 'none'; // Hide the modal
            document.body.classList.remove('modal-open'); // Remove modal-open class from body
            document.body.style.paddingRight = ''; // Reset padding-right style
            const backdrop = document.querySelector('.modal-backdrop'); // Remove the backdrop
            if (backdrop) backdrop.remove();
        }
    });
	

	
    // Custom JavaScript to prevent closing the modal when clicking outside
    document.querySelector('.modal').addEventListener('click', function(event) {
        // Prevent the modal from closing when clicking the backdrop
        if (event.target === document.querySelector('.modal')) {
            event.stopPropagation(); // Prevent click from reaching the modal backdrop
        }
    });

	var isLoggedIn = {{ Auth::check() ? 'true' : 'false' }};

	// document.addEventListener('scroll', function () {
	// 	if (isLoggedIn) return; // Prevent modal if user is logged in
    //     const secondSection = document.getElementById('winloss'); // ID of the second section
    //     const scrollPosition = window.scrollY + window.innerHeight;
    //     const sectionTop = secondSection.offsetTop;
    //     const sectionHeight = secondSection.offsetHeight;

    //     // Trigger modal when scrolling into the second section
    //     if (scrollPosition >= sectionTop && scrollPosition <= sectionTop + sectionHeight) {
    //         const scrollModal = new bootstrap.Modal(document.getElementById('scrollModal'));
    //         scrollModal.show();

    //         // Prevent it from showing again
    //         document.removeEventListener('scroll', arguments.callee);
    //     }
    // });


	document.getElementById('magic_modal').addEventListener('click', function () {
        var modal = new bootstrap.Modal(document.getElementById('MARQUEE_modal'));
        modal.show();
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



	});
    </script>
<script>
	document.addEventListener('DOMContentLoaded', function () {
    // Get the modal element and the custom close button
    const modal = document.getElementById('scrollModal');
    const closeButton = document.querySelector('.btn-close-custom');

    // Add a click event listener to the custom close button
    closeButton.addEventListener('click', function () {
        if (modal.classList.contains('show')) {
            modal.classList.remove('show'); // Remove the "show" class
            modal.style.display = 'none'; // Hide the modal
            document.body.classList.remove('modal-open'); // Remove modal-open class from body
            document.body.style.paddingRight = ''; // Reset padding-right style
            const backdrop = document.querySelector('.modal-backdrop'); // Remove the backdrop
            if (backdrop) backdrop.remove();
        }
    });


	document.getElementById('registerBtn').addEventListener('click', function (event) {
    const emailInput = document.getElementById('emailInput');

    // Check if the email input is empty
    if (!emailInput.value.trim()) {
        // Highlight the input box (or provide visual feedback)
        emailInput.classList.add('is-invalid');

        // Prevent the default form submission
        event.preventDefault();
        return;
    } else {
        // Remove any error feedback if input is valid
        emailInput.classList.remove('is-invalid');
    }

    // Redirect to the register URL
    this.form.action = this.getAttribute('formaction');
    this.form.submit();
});

document.getElementById('signInBtn').addEventListener('click', function (event) {
    const emailInput = document.getElementById('emailInput');

    // Check if the email input is empty
    if (!emailInput.value.trim()) {
        // Highlight the input box (or provide visual feedback)
        emailInput.classList.add('is-invalid');

        // Prevent the default form submission
        event.preventDefault();
        return;
    } else {
        // Remove any error feedback if input is valid
        emailInput.classList.remove('is-invalid');
    }

    // Redirect to the login URL
    this.form.action = this.getAttribute('formaction');
    this.form.submit();
});

	
});
			
		</script>

<script>

function handleSelection_sport(select) {
    const selectedSport = select.value;
	if(selectedSport == 'alltime')
{
	window.location.href = '/alltime'; 
}
else{
	$.ajax({
        url: '{{ route("get_sport_data") }}', // Define your route in web.php
        method: 'GET',
        data: { sport: selectedSport },
        success: function(response) {
            if (response.status == 200) {
				console.log(response.data.sport);
				if(response.data.sport == '4core')
			{
                $('.core_win').text(response.data.win ?? 0);
                $('.core_loss').text(response.data.loss ?? 0);
                $('.core_profit').html("Y'Day Profit<br>" + (response.data.profit ?? '0'));
                $('.core_date').html(response.data.label || ("4 Core " + (response.data.date || "")));

                $('.core_win_mobile').text(response.data.win ?? 0);
                $('.core_loss_mobile').text(response.data.loss ?? 0);
                $('.core_profit_mobile').html("Y'Day Profit<br>" + (response.data.profit ?? '0'));
                $('.core_date_mobile').html(response.data.label || ("4 Core " + (response.data.date || "")));
			}
			else{
                // Assuming response contains the necessary data
                $('.minutes_win').text(response.data.win ?? 0);
                $('.minutes_loss').text(response.data.loss ?? 0);
                $('.minutes_profit').html("Y'Day Profit<br>" + (response.data.profit ?? '0'));
                $('.minutes_date').html("2 Mins Reports " + (response.data.date || ""));
				
                $('.minutes_win_mobile').text(response.data.win ?? 0);
                $('.minutes_loss_mobile').text(response.data.loss ?? 0);
                $('.minutes_profit_mobile').html("Y'Day Profit<br>" + (response.data.profit ?? '0'));
                $('.minutes_date_mobile').html("2 Mins Reports " + (response.data.date || ""));
			}
            } else {
                console.log('Error: Could not fetch data for the selected sport.');
            }
        },
        error: function() {
            console.log('Error: An error occurred while fetching data.');
        }
    });
}
   
}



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
						<div class="col-xl-3 col-lg-3 col-md-6 col-12 aos-init aos-animate" data-aos="fade-up" data-aos-delay="100" data-aos-duration="500" data-aos-easing="ease-in" style="margin-top: 30px;">
							<div class="single-authority-member">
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
						</div>
					`;
					$('#capper-container').append(htmlContent);
				});
			},
			error: function(xhr, status, error) {
				console.error('AJAX request failed:', error);
			}
		});


		// $.ajax({
		// 	url: 'fetchData_7',
		// 	type: 'GET',
		// 	dataType: 'json',
		// 	success: function(response) {
		// 		// Process the response as usual
		// 		$.each(response, function(index, item) {
		// 			var htmlContent = `
		// 				<div class="col-xl-3 col-lg-3 col-md-6 col-12 aos-init aos-animate" data-aos="fade-up" data-aos-delay="100" data-aos-duration="500" data-aos-easing="ease-in">
		// 					<div class="single-authority-member">
		// 						<div class="part-pic">
		// 							<img src="https://www.playbooksports.com${item.photo_lrg}" alt="">
		// 						</div>
		// 						<div class="part-info">
		// 							<span class="member-name">${item.ecapper_name}</span>
		// 							<span class="member-designation">
		// 								<span class="sub-title">7 Day Graded Results</span>
		// 								<span class="member-designation"><span class="winning-number" style="font-size: 14px;">${item.W}&nbsp;W's&nbsp;&nbsp;${item.L}&nbsp;L's&nbsp;&nbsp;${item.T}&nbsp;T's&nbsp;-&nbsp;${item.P}%</span></span>
		// 							</span>
		// 						</div>
		// 					</div>
		// 				</div>
		// 			`;
		// 			$('#capper-container_1').append(htmlContent);
		// 		});
		// 	},
		// 	error: function(xhr, status, error) {
		// 		console.error('AJAX request failed:', error);
		// 	}
		// });

		
		// $.ajax({
		// 	url: 'fetchData_30',
		// 	type: 'GET',
		// 	dataType: 'json',
		// 	success: function(response) {
		// 		// Process the response as usual
		// 		$.each(response, function(index, item) {
		// 			var htmlContent = `
		// 				<div class="col-xl-3 col-lg-3 col-md-6 col-12 aos-init aos-animate" data-aos="fade-up" data-aos-delay="100" data-aos-duration="500" data-aos-easing="ease-in">
		// 					<div class="single-authority-member">
		// 						<div class="part-pic">
		// 							<img src="https://www.playbooksports.com${item.photo_lrg}" alt="">
		// 						</div>
		// 						<div class="part-info">
		// 							<span class="member-name">${item.ecapper_name}</span>
		// 							<span class="member-designation">
		// 								<span class="sub-title" style="font-size: 14px;">30 Day Pick Packages Graded Results</span>
		// 								<span class="member-designation"><span class="winning-number" style="font-size: 14px;">${item.W}&nbsp;W's&nbsp;&nbsp;${item.L}&nbsp;L's&nbsp;&nbsp;${item.T}&nbsp;T's&nbsp;-&nbsp;${item.P}%</span></span>
		// 							</span>
		// 						</div>
		// 					</div>
		// 				</div>
		// 			`;
		// 			$('#capper-container_2').append(htmlContent);
		// 		});
		// 	},
		// 	error: function(xhr, status, error) {
		// 		console.error('AJAX request failed:', error);
		// 	}
		// });

		
		// $.ajax({
		// 	url: 'fetchData_all',
		// 	type: 'GET',
		// 	dataType: 'json',
		// 	success: function(response) {
		// 		// Process the response as usual
		// 		$.each(response, function(index, item) {
		// 			var htmlContent = `
		// 				<div class="col-xl-3 col-lg-3 col-md-6 col-12 aos-init aos-animate" data-aos="fade-up" data-aos-delay="100" data-aos-duration="500" data-aos-easing="ease-in">
		// 					<div class="single-authority-member">
		// 						<div class="part-pic">
		// 							<img src="https://www.playbooksports.com${item.photo_lrg}" alt="">
		// 						</div>
		// 						<div class="part-info">
		// 							<span class="member-name">${item.ecapper_name}</span>
		// 							<span class="member-designation">
		// 								<span class="sub-title" style="font-size: 14px;">90 Day Pick Packages Graded Results</span>
		// 								<span class="member-designation"><span class="winning-number" style="font-size: 14px;">${item.W}&nbsp;W's&nbsp;&nbsp;${item.L}&nbsp;L's&nbsp;&nbsp;${item.T}&nbsp;T's&nbsp;-&nbsp;${item.P}%</span></span>
		// 							</span>
		// 						</div>
		// 					</div>
		// 				</div>
		// 			`;
		// 			$('#capper-container_3').append(htmlContent);
		// 		});
		// 	},
		// 	error: function(xhr, status, error) {
		// 		console.error('AJAX request failed:', error);
		// 	}
		// });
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
		// Broken/missing/misspelled team logo -> fall back to default.png in that same
		// folder (e.g. img/fifalogo/default.png). Runs from the img's error handler.
		function teamLogoFallback(el) {
			if (!el || el.dataset.triedDefault) return;   // only try once per image
			el.dataset.triedDefault = '1';
			var src = el.getAttribute('src') || '';
			var cut = src.lastIndexOf('/');
			// Only when the src points inside a logo folder and isn't already default.png.
			if (cut > -1 && src.indexOf('/img/') !== -1 && src.substring(cut + 1) !== 'default.png') {
				el.src = src.substring(0, cut + 1) + 'default.png';
			}
		}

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
				console.log(data.loc4);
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
				// Team logos resolved server-side from the local `teams` table by team_id
				// (see ProxyController@attachTeamLogos), with the external path as fallback.
				$('#teamhome').attr('src', data.mainHomeLogo).on('error', function() {
					teamLogoFallback(this);
				});
				$('#teamhome2').attr('src', data.home1Logo).on('error', function() {
					teamLogoFallback(this);
				});
				$('#teamhome3').attr('src', data.home2Logo).on('error', function() {
					teamLogoFallback(this);
				});
				$('#teamhome4').attr('src', data.home3Logo).on('error', function() {
					teamLogoFallback(this);
				});
				$('#teamhome5').attr('src', data.home4Logo).on('error', function() {
					teamLogoFallback(this);
				});
				$('#teamaway').attr('src', data.mainAwayLogo).on('error', function() {
					teamLogoFallback(this);
				});
				$('#teamaway2').attr('src', data.away1Logo).on('error', function() {
					teamLogoFallback(this);
				});
				$('#teamaway3').attr('src', data.away2Logo).on('error', function() {
					teamLogoFallback(this);
				});
				$('#teamaway4').attr('src', data.away3Logo).on('error', function() {
					teamLogoFallback(this);
				});
				$('#teamaway5').attr('src', data.away4Logo).on('error', function() {
					teamLogoFallback(this);
				});


				//mobile view
				$('#teamhome2_mobile').attr('src', data.home1Logo).on('error', function() {
					teamLogoFallback(this);
				});
				$('#teamaway2_mobile').attr('src', data.away1Logo).on('error', function() {
					teamLogoFallback(this);
				});
				$('#teamhome3_mobile').attr('src', data.home2Logo).on('error', function() {
					teamLogoFallback(this);
				});
				$('#teamaway3_mobile').attr('src', data.away2Logo).on('error', function() {
					teamLogoFallback(this);
				});
				$('#teamhome4_mobile').attr('src', data.home3Logo).on('error', function() {
					teamLogoFallback(this);
				});
				$('#teamaway4_mobile').attr('src', data.away3Logo).on('error', function() {
					teamLogoFallback(this);
				});
				$('#teamhome5_mobile').attr('src', data.home4Logo).on('error', function() {
					teamLogoFallback(this);
				});
				$('#teamaway5_mobile').attr('src', data.away4Logo).on('error', function() {
					teamLogoFallback(this);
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

