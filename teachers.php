<?php
/*
Template name: Teachers
*/
?>
<!DOCTYPE html>
<!-- Last Published: Wed Jan 10 2024 17:17:18 GMT+0000 (Coordinated Universal Time) -->
<html data-wf-page="657994adc8c9770e5b6a8da9" data-wf-site="64c872c9b2ba9d101d7bf871">
<?php get_template_part("header_block", ""); ?>

<!-- Google Tag Manager (noscript) -->
<?php if (function_exists('the_field')) {
	the_field('body_code', 'option');
} ?>

<?php get_template_part("template-parts/premain_blocks/form"); ?>

<?php get_template_part("template-parts/premain_blocks/navbar"); ?>

<?php get_template_part("template-parts/premain_blocks/leadcatcher");

$override = get_field('override_the_main_section');
if (!$override['override_main_section']) : ?>
	<section id="main" f_message="Главный экран" class="main m">
		<div class="columns-10 vd w-row">
			<div class="w-clearfix w-col w-col-6 w-col-stack">
				<div class="mtextdiv u w-clearfix">
					<h1 class="heading-2">
						<?php echo get_field('zagolovok') ?>
					</h1>
					<?php if (get_field('pokazat_podzagolovok')) { ?>
						<h2 class="heading-3">
							<?php echo get_field('podzagolovok') ?>
						</h2>
					<?php } ?>
					<?php if (get_field('pokazat_tekst')) { ?>
						<div class="text-block-77">
							<?php echo get_field('tekst') ?>
						</div>
					<?php } ?>
					<?php if (get_field('pokazat_knopku')) { ?><a href="#" class="link-block mainbtn w-inline-block" data-ix="pop-up-form">
							<div class="text-block-6 _3">Request a tour</div>
						</a>
					<?php } ?>
				</div>
			</div>
			<div class="column-11 w-clearfix w-col w-col-6 w-col-stack">
				<div class="mainvideo">
					<div style="padding-top:56.17021276595745%" class="w-embed-youtubevideo youtube-6">
						<iframe src="https://www.youtube-nocookie.com/embed/SgO3RoNYjTo?rel=0&controls=0&autoplay=0&mute=0&start=0" frameborder="0" style="position:absolute;left:0;top:0;width:100%;height:100%;pointer-events:auto" allow="autoplay; encrypted-media" allowfullscreen title="Legacy Online School: Meet Our Teachers!"></iframe>
					</div>
				</div>
			</div>
		</div>
		<div class="w-layout-blockcontainer container w-container"></div>
	</section>
<?php endif; ?>
<?php if ($override['override_main_section']) : ?>
	<section id="main" class="main nw">
		<div class="columns-10 w-row">
			<div class="w-clearfix w-col w-col-6">
				<div class="mtextdiv schll w-clearfix">
					<h1 class="heading-2">
						<?php echo $override['zagolovok'] ?>
					</h1>
					<?php if ($override['subscribe__price']) : ?>
						<div class="subscribe__price"><?= $override['subscribe__price']; ?></div>
					<?php elseif (get_field('subscribe__price', 'option')) : ?>
						<div class="subscribe__price"><?php the_field('subscribe__price', 'option'); ?></div>
					<?php endif; ?>
					<div class="text-block-77">
						<?php echo $override['tekst'] ?>
					</div>
					<div class="form-block schl w-form">
						<form id="wf-form-Main-Display-Form" name="wf-form-Main-Display-Form" data-name="Main Display Form" method="get" class="form-2 sch w-clearfix" data-wf-page-id="657994adc8c9770e5b6a8d9d" data-wf-element-id="2ec38e68-b013-86f8-3c91-c2ae293ea79d">
							<div class="formz req">
								<?php echo $override['zagolovok_glavnoj_formy'] ?>
							</div>
							<div class="text-block-53 _33">
								<?php echo $override['tekst_glavnoj_formy'] ?>
							</div>
							<div class="fielddiv pop w-clearfix">
								<div class="icona f w-clearfix">
									<div class="abouticon f"></div>
									<div class="abouticonline f"></div>
								</div>
								<input class="text-field _09 w-input" maxlength="256" name="Name" data-name="Name" placeholder="Name" type="text" id="Name" required>
							</div>
							<div class="fielddiv pop2 w-clearfix">
								<div class="icona f w-clearfix">
									<div class="abouticon f _2"></div>
									<div class="abouticonline f _2"></div>
								</div>
								<input ms-code-phone-number="ca,gb,us" class="input _10 w-input" maxlength="256" name="Phone" data-name="Phone" placeholder type="tel" id="Phone" required>
							</div>
							<div class="fielddiv pop w-clearfix">
								<div class="icona f w-clearfix">
									<div class="abouticon f _3"></div>
									<div class="abouticonline f _3"></div>
								</div>
								<input class="text-field _11 w-input" maxlength="256" name="Email" data-name="Email" placeholder="Email" type="email" id="Email" required>
							</div>
							<input type="submit" data-wait="Please wait..." class="submit-button pop w-button" value="Try for free">
		<div
			class="cf-turnstile"
 data-callback="onTurnstileSuccess"
			data-sitekey="0x4AAAAAAB49M9Z4lLOreICu"
			data-theme="auto"
			data-size="flexible"
			data-appearance="interaction-only"></div>
							<label class="w-checkbox checkbox-field">
								<div class="w-checkbox-input w-checkbox-input--inputType-custom checkbox w--redirected-checked" for="checkbox-2"></div>
								<input type="checkbox" id="checkbox-2" name="checkbox-2" data-name="Checkbox 2" required style="opacity:0;position:absolute;z-index:-1" checked><span class="checkbox-label w-form-label" for="checkbox-2">You acknowledge that you have read, understood, and agree to the <?php
																																																																											$prg = new prg_pattern();
																																																																											$data = [];
																																																																											$data['url'] = get_field('ssylka_politiki', 'options');
																																																																											$data['title'] =  'Terms and Conditions for SMS Messaging';
																																																																											$data['return'] = false;
																																																																											$data['class'] = 'link-11';
																																																																											$data['target'] = '_blank';
																																																																											$prg->wrap_link_hyde_noform($data);
																																																																											?></span>
							</label>
						</form>
<div class="cta-text">
								<h4>Have doubts? Learn how the enrollment process works:</h4>
								<a href="https://legacyonlineschool.com/how-to-enroll-new#stepper">How to Enroll</a>
							</div>
						<div class="success-message pp w-form-done res-success">
							<div class="text-block-21 pp">Thank you! Your submission has been received!</div>
						</div>
						<div class="error-message   res-fail">
							<div>Oops! Something went wrong while submitting the form.</div>
						</div>
					</div>
					<div class="videowdiv w-clearfix"><a href="<?php echo $override['ssylka_video'] ?>" class="playlink w-inline-block">
							<div class="playicon"></div>
						</a>
						<div class="text-block-14">Watch the video<br>about our school</div>
					</div>
				</div>
			</div>
			<div class="column-11 w-clearfix w-col w-col-6 w-col-stack">
				<div class="mainvideo">
					<div style="padding-top:56.17021276595745%" class="w-embed-youtubevideo youtube-6">
						<iframe src="https://www.youtube-nocookie.com/embed/SgO3RoNYjTo?rel=0&controls=0&autoplay=0&mute=0&start=0" frameborder="0" style="position:absolute;left:0;top:0;width:100%;height:100%;pointer-events:auto" allow="autoplay; encrypted-media" allowfullscreen title="Legacy Online School: Meet Our Teachers!"></iframe>
					</div>
				</div>
			</div>
		</div>

	</section>
<?php endif; ?>
<?php get_template_part('template-parts/blocks/block', 'asSeen'); ?>

<?php get_template_part("template-parts/blocks/block-yt-video"); ?>

<?php if (have_rows('sekcii_stranicy')) { ?>
	<?php get_template_part('template-parts/parent_sections/section', 'sekcii_stranicy') ?>
<?php } ?>

<?php
if ( is_page( 'our-teachers-alexey' ) ) {
    get_template_part('template-parts/blocks/block', 'teachers-steps');
} else {
    get_template_part('template-parts/blocks/block', 'how-we-select-teachers');
}

if ( is_page( 'our-teachers-alexey' ) ) {
    get_template_part('template-parts/blocks/block', 'supporting');
} else {
    get_template_part('template-parts/blocks/block', 'supporting-learners');
}
?>

<?php get_template_part('template-parts/parent_sections/section', 'downdiv') ?>
<?php get_template_part("footer_block", ""); ?>
</body>
</html>
