	function isMobileDevice() {
    return /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
}
	$(document).ready(function(){
		
		setTimeout(function() {

		$("#featured").hide();
        $('#featured_loading').html('<span class="loader"></span>');
		$.ajax({
		    url: '/fetch-data',
		    type: 'GET',
    		dataType: 'json', // expected data type of the response
		    success: function(response) {
				// Assuming response is an array with one item
				var data = response[0];

				var id = data.id;
		    	$('#short-desc').html(data.short_desc);
		    	$('#homelocation').text(data.homelocation);
        		$('#homenickname').text(data.homenickname);
		    	$('#awaylocation').text(data.awaylocation);
        		$('#awaynickname').text(data.awaynickname);
		    	$('#home1location').text(data.home1location);
        		$('#home1nickname').text(data.home1nickname);
		    	$('#away1location').text(data.away1location);
        		$('#away1nickname').text(data.away1nickname);
		    	$('#home2location').text(data.home2location);
        		$('#home2nickname').text(data.home2nickname);
		    	$('#away2location').text(data.away2location);
        		$('#away2nickname').text(data.away2nickname);
		    	$('#home3location').text(data.home3location);
        		$('#home3nickname').text(data.home3nickname);
		    	$('#away3location').text(data.away3location);
        		$('#away3nickname').text(data.away3nickname);
		    	$('#home4location').text(data.home4location);
        		$('#home4nickname').text(data.home4nickname);
		    	$('#away4location').text(data.away4location);
        		$('#away4nickname').text(data.away4nickname);
        		$('#sdx1_position').text(data.sdx1_position);
        		$('#sdx2_position').text(data.sdx2_position);
        		$('#sdx3_position').text(data.sdx3_position);
        		$('#sdx4_position').text(data.sdx4_position);
        		$('#sdx1streak').text(data.sdx1streak);
        		$('#sdx2streak').text(data.sdx2streak);
        		$('#sdx3streak').text(data.sdx3streak);
        		$('#sdx4streak').text(data.sdx4streak);
        		$('#paw').text('$' + data.paw);
        		$('#prepaid').text('$' + data.prepaid);
        		$('#yday').text(data.yday);
        		$('#streak').text(data.streak);
        		$('#mainCapperUrl').text(data.EcapersName);
        		$('#sdx1FirstName').text(data.sdx1FirstName);
        		$('#sdx1LastName').text(data.sdx1LastName);
        		$('#sdx2FirstName').text(data.sdx2FirstName);
        		$('#sdx2LastName').text(data.sdx2LastName);
        		$('#sdx3FirstName').text(data.sdx3FirstName);
        		$('#sdx3LastName').text(data.sdx3LastName);
        		$('#sdx4FirstName').text(data.sdx4FirstName);
        		$('#sdx4LastName').text(data.sdx4LastName);
        		$('#sdx1paw').text('$' + data.sdx1paw);
        		$('#sdx2paw').text('$' + data.sdx2paw);
        		$('#sdx3paw').text('$' + data.sdx3paw);
        		$('#sdx4paw').text('$' + data.sdx4paw);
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
				    $(".ydays").hide();
				    $("#result").show();
				    
				    var resultImage = data.result === 'win' ? 'money.png' : 'trash.png';

				    $('#result').attr('src', '/img/adds/' + resultImage).on('error', function() {
				        console.error('Error loading maincapper image:', '/img/adds/' + resultImage);
				    });
				} else {
				    $(".ydays").show();
				    $("#result").hide();
				}

				if (data.result1 !== '') {
				    $("#result1_text").hide();
				    $("#result1").show();
				    
				    var resultImage = data.result1 === 'win' ? 'money.png' : 'trash.png';

				    $('#result1, #result1_mobile').attr('src', '/img/adds/' + resultImage).on('error', function() {
				        console.error('Error loading maincapper image:', '/img/adds/' + resultImage);
				    });
				} else {
				    $("#result1_text").show();
				    $("#sdx1paw_mobile").show();
				    $("#result1").hide();
				}

				if (data.result2 !== '') {
				    $("#result2_text").hide();
				    $("#sdx2paw_mobile").hide();
				    $("#result2").show();
				    
				    var resultImage = data.result2 === 'win' ? 'money.png' : 'trash.png';

				    $('#result2, #result2_mobile').attr('src', '/img/adds/' + resultImage).on('error', function() {
				        console.error('Error loading maincapper image:', '/img/adds/' + resultImage);
				    });
				} else {
				    $("#result2_text").show();
				    $("#sdx2paw_mobile").show();
				    $("#result2").hide();
				}

				if (data.result3 !== '') {
				    $("#result3_text").hide();
				    $("#sdx3paw_mobile").hide();
				    $("#result3").show();
				    
				    var resultImage = data.result3 === 'win' ? 'money.png' : 'trash.png';

				    $('#result3, #result3_mobile').attr('src', '/img/adds/' + resultImage).on('error', function() {
				        console.error('Error loading maincapper image:', '/img/adds/' + resultImage);
				    });
				} else {
				    $("#result3_text").show();
				    $("#sdx3paw_mobile").show();
				    $("#result3").hide();
				}

				if (data.result4 !== '') {
				    $("#result4_text").hide();
				    $("#sdx4paw_mobile").hide();
				    $("#result4").show();
				    
				    var resultImage = data.result4 === 'win' ? 'money.png' : 'trash.png';

				    $('#result4, #result4_mobile').attr('src', '/img/adds/' + resultImage).on('error', function() {
				        console.error('Error loading maincapper image:', '/img/adds/' + resultImage);
				    });
				} else {
				    $("#result4_text").show();
				    $("#sdx4paw_mobile").show();
				    $("#result4").hide();
				}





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
				$('#teamhome').attr('src', '/img/'+ data.location +'' +data.homeImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.location +'/' +data.homeImage);
				});
				$('#teamhome2').attr('src', '/img/'+ data.loc1 +'' + data.team1homeImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc1 +'/' + data.team1homeImage);
				});
				$('#teamhome3').attr('src', '/img/'+ data.loc2 +'' + data.team2homeImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc2 +'/' + data.team2homeImage);
				});
				$('#teamhome4').attr('src', '/img/'+ data.loc3 +'' + data.team3homeImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc3 +'/' + data.team3homeImage);
				});
				$('#teamhome5').attr('src', '/img/'+ data.loc4 +'' + data.team4homeImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc4 +'/' + data.team4homeImage);
				});
				$('#teamaway').attr('src', '/img/'+ data.location +'' + data.awayImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.location +'/' + data.awayImage);
				});
				$('#teamaway2').attr('src', '/img/'+ data.loc1 +'' + data.team1awayImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc1 +'/' + data.team1awayImage);
				});
				$('#teamaway3').attr('src', '/img/'+ data.loc2 +'' + data.team2awayImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc2 +'/' + data.team2awayImage);
				});
				$('#teamaway4').attr('src', '/img/'+ data.loc3 +'' + data.team3awayImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc3 +'/' + data.team3awayImage);
				});
				$('#teamaway5').attr('src', '/img/'+ data.loc4 +'' + data.team4awayImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc4 +'/' + data.team4awayImage);
				});


				//mobile view
				$('#teamhome2_mobile').attr('src', '/img/'+ data.loc1 +'/' + data.team1homeImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc1 +'/' + data.team1homeImage);
				});
				$('#teamaway2_mobile').attr('src', '/img/'+ data.loc1 +'/' + data.team1awayImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc1 +'/' + data.team1awayImage);
				});
				$('#teamhome3_mobile').attr('src', '/img/'+ data.loc2 +'/' + data.team2homeImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc2 +'/' + data.team2homeImage);
				});
				$('#teamaway3_mobile').attr('src', '/img/'+ data.loc2 +'/' + data.team2awayImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc2 +'/' + data.team2awayImage);
				});
				$('#teamhome4_mobile').attr('src', '/img/'+ data.loc3 +'/' + data.team3homeImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc3 +'/' + data.team3homeImage);
				});
				$('#teamaway4_mobile').attr('src', '/img/'+ data.loc3 +'/' + data.team3awayImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc3 +'/' + data.team3awayImage);
				});
				$('#teamhome5_mobile').attr('src', '/img/'+ data.loc4 +'/' + data.team4homeImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc4 +'/' + data.team4homeImage);
				});
				$('#teamaway5_mobile').attr('src', '/img/'+ data.loc4 +'/' + data.team4awayImage).on('error', function() {
					console.error('Error loading maincapper image:', '/img/'+ data.loc4 +'/' + data.team4awayImage);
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
});