<?php
/**
 * Single Pelatihan Template (Detail Pelatihan)
 *
 * @package Fresh_Consultant
 */

get_header();

while ( have_posts() ) :
	the_post();
	$post_id    = get_the_ID();
	$tanggal    = get_post_meta( $post_id, 'fc_tanggal', true ) ?: '2 - 4 September 2026';
	$tempat     = get_post_meta( $post_id, 'fc_tempat', true ) ?: '-';
	$sertifikat = get_post_meta( $post_id, 'fc_sertifikat', true ) ?: 'Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)';
	$metode     = fresh_consultant_first_term( $post_id, 'metode_pelatihan', 'Tatap Muka (Offline)' );
	$lokasi     = fresh_consultant_first_term( $post_id, 'lokasi_pelatihan', 'Yogyakarta' );

	$parse_lines = function ( $meta_key, $defaults ) use ( $post_id ) {
		$raw = trim( (string) get_post_meta( $post_id, $meta_key, true ) );
		if ( '' === $raw ) {
			return $defaults;
		}
		return array_filter( array_map( 'trim', explode( "\n", $raw ) ) );
	};

	$modul_list = $parse_lines(
		'fc_modul',
		array(
			'Peraturan Perundang-Undangan K3 dalam Pekerjaan Pada Ketinggian (2JP)',
			'Karakteristik Lantai Kerja Tetap dan Lantai Kerja Sementara (1JP)',
			'Alat Pencegah dan Penahan Jatuh Kolektif serta Alat Pembatas Gerak (1JP)',
			'Prinsip Penerapan Faktor Jatuh (1JP)',
			'Teori dan Praktek Upaya Penyelamatan dalam Keadaan Darurat (2JP)',
		)
	);

	$persyaratan_list = $parse_lines(
		'fc_persyaratan',
		array(
			'Berpendidikan sekurang-kurangnya berpendidikan SD',
			'Berbadan sehat',
			'Berkelakuan baik',
			'Bekerja penuh di instansi yang bersangkutan',
		)
	);

	$fasilitas_list = $parse_lines(
		'fc_fasilitas',
		array(
			'Training Kit',
			'Handout',
			'Sertifikat',
			'1x Makan Siang & 2x Coffee Break',
			'Souvenir',
		)
	);

	$method_list = $parse_lines(
		'fc_method',
		array(
			'Pre Test',
			'Presentation',
			'Discussion',
			'Case Study',
			'Post Test',
			'Evaluation',
		)
	);

	$reg_status = isset( $_GET['reg_status'] ) ? sanitize_text_field( wp_unslash( $_GET['reg_status'] ) ) : '';
	?>

	<div class="wrap top">
		<div>
			<h1><?php the_title(); ?></h1>
			<div class="chk">✓ <?php echo esc_html( $sertifikat ); ?></div>
			<a class="btn" href="#form-daftar">Daftar Pelatihan Sekarang</a>
		</div>
		<div class="im">
			<?php
			if ( has_post_thumbnail() ) {
				the_post_thumbnail( 'large' );
			} else {
				echo '👷';
			}
			?>
		</div>
	</div>

	<div class="info">
		<div class="wrap">
			<div>▦<br /><?php echo esc_html( $tanggal ); ?></div>
			<div>▯<br /><?php echo esc_html( $metode ); ?></div>
			<div>⌖<br /><?php echo esc_html( $lokasi ); ?></div>
		</div>
	</div>

	<div class="tabs">
		<div class="wrap">
			<a href="#overview" class="a">Overview</a>
			<a href="#kurikulum">Kurikulum</a>
			<a href="#persyaratan">Persyaratan</a>
			<a href="#fasilitas">Fasilitas</a>
			<a href="#training-method">Training Method</a>
			<a href="#jadwal">Jadwal</a>
		</div>
	</div>

	<div class="wrap main">
		<div class="cont">
			<h2 id="overview">Tentang Pelatihan</h2>
			<div class="entry-content">
				<?php
				if ( trim( get_the_content() ) ) {
					the_content();
				} else {
					echo '<p>Pelatihan ini dirancang untuk membekali peserta dengan pengetahuan dan keterampilan praktis untuk bekerja secara aman dan profesional sesuai standar industri.</p>';
				}
				?>
			</div>

			<h2 id="kurikulum">Modul yang Dipelajari</h2>
			<div class="box">
				<div class="hd">Materi Pelatihan<span>⌃</span></div>
				<ul>
					<?php foreach ( $modul_list as $item ) : ?>
						<li><?php echo esc_html( $item ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>

			<h2 id="persyaratan" style="margin-top: 50px">Persyaratan Peserta</h2>
			<div class="box">
				<ul>
					<?php foreach ( $persyaratan_list as $item ) : ?>
						<li><?php echo esc_html( $item ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>

			<h2 id="fasilitas" style="margin-top: 50px">Fasilitas</h2>
			<div class="box">
				<ul>
					<?php foreach ( $fasilitas_list as $item ) : ?>
						<li><?php echo esc_html( $item ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>

			<h2 id="training-method" style="margin-top: 50px">Training Method</h2>
			<div class="box">
				<ul>
					<?php foreach ( $method_list as $item ) : ?>
						<li><?php echo esc_html( $item ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>

			<h2 id="jadwal" style="margin-top: 50px">Jadwal Pelatihan Tersedia</h2>
			<div class="tb">
				<span>Tanggal</span><span>Tempat</span><span>Kota</span>
			</div>
			<div class="tr">
				<span><b><?php echo esc_html( $tanggal ); ?></b></span>
				<span><?php echo esc_html( $tempat ); ?></span>
				<span><?php echo esc_html( $lokasi ); ?></span>
			</div>
		</div>

		<form class="form" id="form-daftar" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<?php if ( 'success' === $reg_status ) : ?>
				<div class="notice notice-success">Pendaftaran Anda berhasil dikirim. Tim kami akan segera menghubungi Anda.</div>
			<?php elseif ( 'error' === $reg_status ) : ?>
				<div class="notice notice-error">Mohon lengkapi data wajib terlebih dahulu.</div>
			<?php endif; ?>

			<input type="hidden" name="action" value="fc_register_training" />
			<input type="hidden" name="redirect_to" value="<?php echo esc_url( get_permalink() . '#form-daftar' ); ?>" />
			<?php wp_nonce_field( 'fc_submit_registration', 'fc_reg_nonce' ); ?>

			<label for="fc_nama">Nama Lengkap <i>*</i></label>
			<input id="fc_nama" type="text" name="nama_lengkap" placeholder="Masukkan nama lengkap Anda" required />

			<label for="fc_perusahaan">Nama Perusahaan <i>*</i></label>
			<input id="fc_perusahaan" type="text" name="nama_perusahaan" placeholder="Masukkan nama perusahaan" required />

			<label for="fc_email">Email <i>*</i></label>
			<input id="fc_email" type="email" name="email" placeholder="Masukkan email Anda" required />

			<label for="fc_hp">No Hp <i>*</i></label>
			<input id="fc_hp" type="tel" name="no_hp" placeholder="Masukkan nomor HP Anda" required />

			<label for="fc_judul">Judul Pelatihan <i>*</i></label>
			<input id="fc_judul" type="text" name="judul_pelatihan" value="<?php echo esc_attr( get_the_title() ); ?>" required />

			<label for="fc_pesan">Pesan <i>*</i></label>
			<textarea id="fc_pesan" name="pesan" placeholder="Tulis pesan Anda" required></textarea>

			<button type="submit" class="btn">Daftar Pelatihan Sekarang</button>
		</form>
	</div>

	<div class="rel">
		<div class="wrap">
			<h2>Pelatihan yang Mungkin Anda Butuhkan</h2>
			<div class="grid">
				<?php
				$related = new WP_Query(
					array(
						'post_type'      => 'pelatihan',
						'posts_per_page' => 3,
						'post__not_in'   => array( $post_id ),
					)
				);
				if ( $related->have_posts() ) :
					while ( $related->have_posts() ) :
						$related->the_post();
						fresh_consultant_render_card( get_the_ID() );
					endwhile;
					wp_reset_postdata();
				else :
					for ( $i = 0; $i < 3; $i++ ) {
						fresh_consultant_render_card( null, array( 'title' => 'Pelatihan Ahli K3 Umum' ) );
					}
				endif;
				?>
			</div>
		</div>
	</div>
	<?php
endwhile;

get_footer();
