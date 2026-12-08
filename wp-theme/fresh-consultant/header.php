<?php
/**
 * Header Template
 *
 * @package Fresh_Consultant
 */

$is_hero_page = is_front_page() || is_home();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php if ( $is_hero_page ) : ?>
<div class="hero">
<?php endif; ?>

	<header class="nav">
		<div class="wrap">
			<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">FRESH<b>Consultant</b></a>
			<nav class="nav-menu" id="fc-nav-menu" aria-label="Navigasi Utama">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'fallback_cb'    => 'fresh_consultant_fallback_menu',
					)
				);
				?>
			</nav>
			<div class="sp">
				<a class="ico" href="#pencarian" aria-label="Cari">⌕</a>
				<a class="btn" href="<?php echo esc_url( fresh_consultant_get_daftar_url() ); ?>">Hubungi Kami</a>
				<button type="button" class="nav-toggle" id="fc-nav-toggle" aria-label="Buka Menu" aria-expanded="false">
					<span></span><span></span><span></span>
				</button>
			</div>
		</div>
	</header>

<?php if ( $is_hero_page ) : ?>
	<div class="hero-t">
		<span style="font-size: 16px">Program Pelatihan</span>
		<h1>Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional</h1>
	</div>
</div>
<?php endif; ?>
