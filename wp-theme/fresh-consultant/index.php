<?php
/**
 * Main Fallback Template
 *
 * @package Fresh_Consultant
 */

get_header();
?>

<div class="wrap" style="padding-top: 60px; padding-bottom: 80px;">
	<h2 class="sec" style="margin-top: 0;"><?php esc_html_e( 'Daftar Pelatihan & Artikel', 'fresh-consultant' ); ?></h2>
	<?php if ( have_posts() ) : ?>
		<div class="grid">
			<?php
			while ( have_posts() ) :
				the_post();
				fresh_consultant_render_card( get_the_ID() );
			endwhile;
			?>
		</div>
		<div class="pg">
			<?php
			echo wp_kses_post(
				paginate_links(
					array(
						'prev_text' => '‹',
						'next_text' => '›',
					)
				)
			);
			?>
		</div>
	<?php else : ?>
		<p><?php esc_html_e( 'Belum ada konten yang tersedia.', 'fresh-consultant' ); ?></p>
	<?php endif; ?>
</div>

<?php
get_footer();
