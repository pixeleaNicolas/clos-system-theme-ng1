(function($){
	
	$('.toggle-menu').on('click',  function(event) {
		$w_width =$(window).width();
		if($w_width <750){
			$('body').toggleClass('menuopen');
		}else{
			$('body').toggleClass('menuopen');
		}
	});
	$('.togglediv').on('click',  function(event) {
		$(this).parent().parent().toggleClass('open').toggleClass('close');
	});

	$('.menu-1>ul>li').on('mouseover',  function(event) {
		$elementmenu='.'+$(this).attr("class").replace(/ /g,".");
		console.log($elementmenu);
		$('.menu-2>ul').children($elementmenu).show();

	});


/*if (typeof jQuery != 'undefined') {

    alert(jQuery.fn.jquery);
}*/
	// -----------------------------------------------------------------------------
	// gestion du menu	
	// -----------------------------------------------------------------------------
	// Horizontal
	// -------------------------------------------------

	
	controlWidth();
	controlHeight();
	$( window ).resize(function() {
	  controlWidth();
	  controlHeight();
	});
$(document).ready(function() {
		controlWidth();
	controlHeight();
});
// -----------------------------------------------------------------------------
// enlever les attributs des images
// -----------------------------------------------------------------------------
	$('img').attr('width','');
	$('img').attr('height','');




	function controlWidth($param){
		$w_width =$(window).width();
		
		$('body').removeClass("menu-fixed").removeClass("reducemore").removeClass("cachereservation").removeClass("hidemenu").removeClass("menuopen").removeClass("menumobileopen");
		
		if ($w_width >= 1600 &&  $w_width <= 1900) {
			$('body').addClass('menu-fixed');
		}else if( $w_width >= 1200 &&  $w_width < 1600) {
			$('body').addClass('menu-fixed');
		}else if ($w_width < 1200){
			$('body').addClass('cachereservation');
		}

		if ($w_width <= 1024) {
			$('body').addClass('hidemenu');
		}
	}
	function controlHeight($param){
		$w_height =$(window).height();
		console.log($w_height);
		$('body').removeClass("smallheight");
		
		if ($w_height <= 830) {
			$('body').addClass('smallheight');
		}
	}



})(jQuery);