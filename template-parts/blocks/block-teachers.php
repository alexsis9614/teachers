<?php
wp_enqueue_style( 'teachers-list-alex' );

function get_initials( $name ): string {
	$name     = trim( $name );
	$words    = preg_split( '/\s+/', $name );
	$initials = '';

	foreach ( $words as $word ) {
		if ( ! empty( $word ) ) {
			$initials .= strtoupper( mb_substr( $word, 0, 1 ) );
		}
	}

	return $initials;
}
?>

<section id="teachers" class="teachersblock">
	<div class="w-layout-blockcontainer container w-clearfix w-container">
		<h2 class="heading">
			<?php echo esc_html( get_sub_field( 'zagolovok' ) ); ?>
		</h2>
		<?php if ( get_sub_field( 'pokazat_podzagolovok' ) ) { ?>
			<div class="text-block">
				<?php echo esc_html( get_sub_field( 'podzagolovok' ) ); ?>
			</div>
		<?php } ?>
		<?php if ( get_sub_field( 'pokazat_tekst' ) ) { ?>
			<div class="text-block-2">
				<?php echo wp_kses_post( get_sub_field( 'tekst' ) ); ?>
			</div>
		<?php } ?>
	</div>

	<?php if ( have_rows( 'blok_uchitelej' ) ) : ?>
		<div id="teachers-section" class="teachers-section">
			<div class="container">
				<div class="teachers-list">
					<?php
					while ( have_rows( 'blok_uchitelej' ) ) :
						the_row();
						$name = get_sub_field( 'imya_uchitelya' );
						?>
						<div class="teacher-card">
							<div class="teacher-photo flex-shrink-0 ring-4">
								<?php
								$field = get_sub_field( 'foto_uchitelya' );

								if ( isset( $field['url'] ) ) {
									$photo_link = $field['url'];
								} elseif ( is_numeric( $field ) ) {
									$photo_link = wp_get_attachment_image_url( $field, 'full' );
								} else {
									$photo_link = $field;
								}

								if ( ! empty( $photo_link ) ) :
									?>
									<img src="<?php echo esc_url( $photo_link ); ?>" alt="<?php echo esc_attr( $name ); ?>">
								<?php else : ?>
									<div class="teacher-initials"><?php echo esc_html( get_initials( $name ) ); ?></div>
								<?php endif; ?>
							</div>
							<div class="teacher-info">
								<h3 class="teacher-name font-bold text-2xl mb-1">
									<?php echo esc_html( $name ); ?>
								</h3>
								<div class="teacher-position text-lg font-semibold">
									<?php echo esc_html( get_sub_field( 'dolzhnost_uchitelya' ) ); ?>
								</div>
								<div class="teacher-description leading-relaxed">
									<?php echo esc_html( get_sub_field( 'opisanie_pro_uchitelya' ) ); ?>
								</div>
								<a href="<?php echo esc_url( get_sub_field( 'video_link_uchitelya' ) ?: 'https://www.youtube.com/watch?v=SgO3RoNYjTo' ); ?>" class="button-watch">
									<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-play w-4 h-4"><polygon points="6 3 20 12 6 21 6 3"></polygon></svg>
									<?php esc_html_e( 'Watch in Action', 'legacyonlineschool' ); ?>
								</a>
							</div>
						</div>
					<?php endwhile; ?>
				</div>
			</div>
		</div>
	<?php endif; ?>
</section>
