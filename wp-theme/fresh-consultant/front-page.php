<?php
/**
 * Front Page Template (Daftar Program Pelatihan)
 *
 * @package Fresh_Consultant
 */

get_header();

$keyword     = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : '';
$kategori    = isset( $_GET['kategori'] ) ? sanitize_text_field( wp_unslash( $_GET['kategori'] ) ) : '';
$metode      = isset( $_GET['metode'] ) ? sanitize_text_field( wp_unslash( $_GET['metode'] ) ) : '';
$sertifikasi = isset( $_GET['sertifikasi'] ) ? sanitize_text_field( wp_unslash( $_GET['sertifikasi'] ) ) : '';
$lokasi      = isset( $_GET['lokasi'] ) ? sanitize_text_field( wp_unslash( $_GET['lokasi'] ) ) : '';
$urutkan     = isset( $_GET['urutkan'] ) ? sanitize_text_field( wp_unslash( $_GET['urutkan'] ) ) : 'DESC';

$base_tax_query = array();
if ( $kategori ) {
	$base_tax_query[] = array(
		'taxonomy' => 'kategori_pelatihan',
		'field'    => 'slug',
		'terms'    => $kategori,
	);
}
if ( $metode ) {
	$base_tax_query[] = array(
		'taxonomy' => 'metode_pelatihan',
		'field'    => 'slug',
		'terms'    => $metode,
	);
}
if ( $lokasi ) {
	$base_tax_query[] = array(
		'taxonomy' => 'lokasi_pelatihan',
		'field'    => 'slug',
		'terms'    => $lokasi,
	);
}

$order = ( 'ASC' === strtoupper( $urutkan ) ) ? 'ASC' : 'DESC';

$sertifikasi_tax   = $base_tax_query;
$sertifikasi_tax[] = array(
	'taxonomy' => 'jenis_sertifikasi',
	'field'    => 'slug',
	'terms'    => 'sertifikasi',
);

$q_sertifikasi = new WP_Query(
	array(
		'post_type'      => 'pelatihan',
		'posts_per_page' => 12,
		's'              => $keyword,
		'order'          => $order,
		'tax_query'      => $sertifikasi_tax,
	)
);

$non_sertifikasi_tax   = $base_tax_query;
$non_sertifikasi_tax[] = array(
	'taxonomy' => 'jenis_sertifikasi',
	'field'    => 'slug',
	'terms'    => 'non-sertifikasi',
);

$q_non_sertifikasi = new WP_Query(
	array(
		'post_type'      => 'pelatihan',
		'posts_per_page' => 12,
		's'              => $keyword,
		'order'          => $order,
		'tax_query'      => $non_sertifikasi_tax,
	)
);

$categories = get_terms( array( 'taxonomy' => 'kategori_pelatihan', 'hide_empty' => false ) );
$methods    = get_terms( array( 'taxonomy' => 'metode_pelatihan', 'hide_empty' => false ) );
$cert_types = get_terms( array( 'taxonomy' => 'jenis_sertifikasi', 'hide_empty' => false ) );
$locations  = get_terms( array( 'taxonomy' => 'lokasi_pelatihan', 'hide_empty' => false ) );
?>

<div class="wrap" id="pencarian">
	<form method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
		<div class="search">
			<input
				type="search"
				name="q"
				value="<?php echo esc_attr( $keyword ); ?>"
				placeholder="⌕  Cari pelatihan atau kompetensi..."
			/>
			<button type="submit" class="btn">Cari Pelatihan</button>
		</div>
		<div class="filters">
			<select name="kategori" onchange="this.form.submit()">
				<option value="">Kategori</option>
				<?php if ( ! is_wp_error( $categories ) ) : ?>
					<?php foreach ( $categories as $term ) : ?>
						<option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $kategori, $term->slug ); ?>>
							<?php echo esc_html( $term->name ); ?>
						</option>
					<?php endforeach; ?>
				<?php endif; ?>
			</select>

			<select name="metode" onchange="this.form.submit()">
				<option value="">Metode</option>
				<?php if ( ! is_wp_error( $methods ) ) : ?>
					<?php foreach ( $methods as $term ) : ?>
						<option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $metode, $term->slug ); ?>>
							<?php echo esc_html( $term->name ); ?>
						</option>
					<?php endforeach; ?>
				<?php endif; ?>
			</select>

			<select name="sertifikasi" onchange="this.form.submit()">
				<option value="">Sertifikasi</option>
				<?php if ( ! is_wp_error( $cert_types ) ) : ?>
					<?php foreach ( $cert_types as $term ) : ?>
						<option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $sertifikasi, $term->slug ); ?>>
							<?php echo esc_html( $term->name ); ?>
						</option>
					<?php endforeach; ?>
				<?php endif; ?>
			</select>

			<select name="lokasi" onchange="this.form.submit()">
				<option value="">Lokasi</option>
				<?php if ( ! is_wp_error( $locations ) ) : ?>
					<?php foreach ( $locations as $term ) : ?>
						<option value="<?php echo esc_attr( $term->slug ); ?>" <?php selected( $lokasi, $term->slug ); ?>>
							<?php echo esc_html( $term->name ); ?>
						</option>
					<?php endforeach; ?>
				<?php endif; ?>
			</select>

			<select name="urutkan" onchange="this.form.submit()">
				<option value="DESC" <?php selected( $urutkan, 'DESC' ); ?>>Urutkan: Terbaru</option>
				<option value="ASC" <?php selected( $urutkan, 'ASC' ); ?>>Urutkan: Terlama</option>
			</select>
		</div>
	</form>

	<?php if ( '' === $sertifikasi || 'sertifikasi' === $sertifikasi ) : ?>
		<h2 class="sec" style="margin-top: 100px">Sertifikasi</h2>
		<div class="grid">
			<?php if ( $q_sertifikasi->have_posts() ) : ?>
				<?php
				while ( $q_sertifikasi->have_posts() ) :
					$q_sertifikasi->the_post();
					fresh_consultant_render_card( get_the_ID() );
				endwhile;
				wp_reset_postdata();
				?>
			<?php else : ?>
				<?php
				$demo_titles = array(
					'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi ...',
					'Pelatihan Ahli K3 Umum',
					'Pelatihan Ahli K3 Umum',
					'Pelatihan Ahli K3 Umum',
					'Pelatihan Ahli K3 Umum',
					'Pelatihan Ahli K3 Umum',
				);
				foreach ( $demo_titles as $demo_title ) {
					fresh_consultant_render_card( null, array( 'title' => $demo_title ) );
				}
				?>
			<?php endif; ?>
		</div>
		<div class="pg">
			<span class="on">‹</span><span class="on">1</span><span>2</span><span>3</span><span class="on">›</span>
		</div>
	<?php endif; ?>
</div>

<?php if ( '' === $sertifikasi || 'non-sertifikasi' === $sertifikasi ) : ?>
<div class="blue">
	<div class="wrap">
		<h2 class="sec" style="margin-top: 80px">Non Sertifikasi</h2>
		<div class="grid">
			<?php if ( $q_non_sertifikasi->have_posts() ) : ?>
				<?php
				while ( $q_non_sertifikasi->have_posts() ) :
					$q_non_sertifikasi->the_post();
					fresh_consultant_render_card( get_the_ID() );
				endwhile;
				wp_reset_postdata();
				?>
			<?php else : ?>
				<?php
				for ( $i = 0; $i < 6; $i++ ) {
					fresh_consultant_render_card( null, array( 'title' => 'Pelatihan Ahli K3 Umum' ) );
				}
				?>
			<?php endif; ?>
		</div>
		<div class="pg" style="margin-bottom: 80px">
			<span class="on">‹</span><span class="on">1</span><span>2</span><span>3</span><span class="on">›</span>
		</div>
	</div>
</div>
<?php endif; ?>

<?php
get_footer();
