<?php
$sliderid ="56";
$slides=get_field("acf_slider",'options');
 ?>


	<div class="slider-prevision slider-prevision-<?php echo $sliderid; ?>">
		<div class="prevision-slick">
			<?php
			foreach ($slides as $slide) {

				$image_url= $slide['acf_image']['url'];
				$image_alt= $slide['acf_image']['alt'];
				$txt= $slide['txt'];
				echo "<div class='item'><img src='".$image_url."' alt='".$image_alt."' /><div class='overlay'></div><div class='txt'>".$txt."</div></div>";
			}
			?>

		</div>

		<div class="footer-slider">
			<div class="inner-control">
					<div class="slick-prev"><span class="ion-ios-arrow-left"></span></div>
					<div class="slick-next"><span class="ion-ios-arrow-right"></span></div>
			</div>
		</div>
	</div>


<script>

(function($){
	$( window ).load(function() {
		$('.prevision-slick').slick({
			dots: false,
			Arrow: false,
			prevArrow: false,
			nextArrow: false,
			responsive: true,
			infinite: true,
mobileFirst:true,
  			//centerMode: true,
  			//autoplay:true,

		});


		$('.inner-control .slick-prev').on('click', function(event) {
		   $('.prevision-slick').slick('slickPrev');

		});
		$(' .inner-control .slick-next').on('click', function(event) {
		   $('.prevision-slick').slick('slickNext');

		});

	});
})(jQuery);
</script>