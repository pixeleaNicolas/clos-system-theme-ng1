
<div class="star">
	<div class="bloc-liens-produits">
	<ul >
		<?php $produits=get_field('bloc-liens','options'); ?>

		<?php foreach ($produits as $produit): ?>
			<li><a href="<?php echo $produit['lien']; ?>">
				<div class="txt"><?php echo $produit['txt']; ?></div>
			<img src="<?php echo $produit['vignette']['url']; ?>" alt="<?php echo $produit['vignette']['alt']; ?>">
			</a></li>

		<?php endforeach ?>
	</ul>
	<div class="txt-liens">
		<?php echo get_field('txt_liens','options') ?>
	</div>
	<div class="services">	PROFESSIONNELS & PARTICULIERS • SERVICE • QUALITÉ • CONSEIL</div>
	</div>
</div>

<div class="bottom">
<?php
		$contacts = get_field("bloc-contact",'options');?>
		<?php $z=0; ?>
		<?php if ($contacts): ?>

			<div class="bloc-contacts">
			<?php foreach ($contacts as $contact): ?>
				<div class="contact">
				<?php
				if ($contact['lien']){
					echo "<a href='".$contact['lien']."' title='".$contact['titre']."' target='_blank' rel='nofollow'>";
				}
				echo "<img src='".$contact['logo']['sizes']['medium']."' alt='".$contact['titre']."' >";
				if ($contact['lien']){
					echo "</a>";
				}
				?>
				</div>

			<?php endforeach ?>
			</div>
		<?php endif ?>
</div>

<div class="star green">
	<div class="txt-liens-smart">
		<?php echo get_field('txt_liens_2','options') ?>
	</div>
<!-- 	<div class="bloc-partenaires">
<ul >
	<?php $partenaires=get_field('bloc-partenaire','options'); ?>

	<?php foreach ($partenaires as $partenaire): ?>
 			<li><img src="<?php echo $partenaire['sizes']['medium']; ?>" alt="<?php echo $partenaire['alt']; ?>"></li>
	<?php endforeach ?>
</ul>

</div> -->
</div>

<footer class="footer">
	<div class="copyright">
		Copyright © 2020 | <a href="/mentions-legales">Mentions légales</a> | <a href="/politique-de-confidentialite">Politique de confidentialité</a> | Conception & développement : Studio Pixelea
	</div>

	<script>
	window.axeptioSettings = {
	  clientId: "60c31ad8f2af487d38b55635",
	  cookiesVersion: "https://closystem/-base",
	  userCookiesDuration: 6*30,
	};
 
	(function(d, s) {
		var t = d.getElementsByTagName(s)[0], e = d.createElement(s);
		e.async = true; e.src = "//static.axept.io/sdk.js";
		t.parentNode.insertBefore(e, t);
	})(document, "script");
	</script>

</footer>


