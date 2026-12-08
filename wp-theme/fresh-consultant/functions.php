<?php
/**
 * Fresh Consultant Theme Functions
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Theme setup.
 */
function fresh_consultant_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'fresh-consultant' ),
			'footer'  => __( 'Footer Menu', 'fresh-consultant' ),
		)
	);
}
add_action( 'after_setup_theme', 'fresh_consultant_setup' );

/**
 * Enqueue styles and scripts.
 */
function fresh_consultant_enqueue_assets() {
	wp_enqueue_style(
		'fresh-consultant-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'fresh-consultant-style',
		get_stylesheet_uri(),
		array( 'fresh-consultant-fonts' ),
		wp_get_theme()->get( 'Version' )
	);

	wp_enqueue_script(
		'fresh-consultant-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		wp_get_theme()->get( 'Version' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'fresh_consultant_enqueue_assets' );

/**
 * Register Custom Post Types: Pelatihan & Pendaftaran.
 */
function fresh_consultant_register_cpts() {
	register_post_type(
		'pelatihan',
		array(
			'labels'       => array(
				'name'          => __( 'Pelatihan', 'fresh-consultant' ),
				'singular_name' => __( 'Pelatihan', 'fresh-consultant' ),
				'add_new_item'  => __( 'Tambah Pelatihan Baru', 'fresh-consultant' ),
				'edit_item'     => __( 'Edit Pelatihan', 'fresh-consultant' ),
			),
			'public'       => true,
			'has_archive'  => true,
			'menu_icon'    => 'dashicons-welcome-learn-more',
			'rewrite'      => array( 'slug' => 'pelatihan' ),
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
			'show_in_rest' => true,
		)
	);

	register_post_type(
		'pendaftaran',
		array(
			'labels'       => array(
				'name'          => __( 'Pendaftaran', 'fresh-consultant' ),
				'singular_name' => __( 'Pendaftaran', 'fresh-consultant' ),
			),
			'public'       => false,
			'show_ui'      => true,
			'menu_icon'    => 'dashicons-clipboard',
			'supports'     => array( 'title', 'editor' ),
			'capabilities' => array(
				'create_posts' => false,
			),
			'map_meta_cap' => true,
		)
	);
}
add_action( 'init', 'fresh_consultant_register_cpts' );

/**
 * Register Custom Taxonomies for Pelatihan.
 */
function fresh_consultant_register_taxonomies() {
	$taxonomies = array(
		'kategori_pelatihan' => array(
			'label' => __( 'Kategori Pelatihan', 'fresh-consultant' ),
			'slug'  => 'kategori-pelatihan',
		),
		'metode_pelatihan'   => array(
			'label' => __( 'Metode Pelatihan', 'fresh-consultant' ),
			'slug'  => 'metode-pelatihan',
		),
		'jenis_sertifikasi'  => array(
			'label' => __( 'Jenis Sertifikasi', 'fresh-consultant' ),
			'slug'  => 'jenis-sertifikasi',
		),
		'lokasi_pelatihan'   => array(
			'label' => __( 'Lokasi Pelatihan', 'fresh-consultant' ),
			'slug'  => 'lokasi-pelatihan',
		),
	);

	foreach ( $taxonomies as $key => $cfg ) {
		register_taxonomy(
			$key,
			'pelatihan',
			array(
				'label'        => $cfg['label'],
				'hierarchical' => true,
				'rewrite'      => array( 'slug' => $cfg['slug'] ),
				'show_in_rest' => true,
			)
		);
	}
}
add_action( 'init', 'fresh_consultant_register_taxonomies' );

/**
 * Add meta box for Pelatihan details.
 */
function fresh_consultant_add_meta_boxes() {
	add_meta_box(
		'fc_pelatihan_details',
		__( 'Detail Program Pelatihan', 'fresh-consultant' ),
		'fresh_consultant_render_meta_box',
		'pelatihan',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'fresh_consultant_add_meta_boxes' );

/**
 * Render Pelatihan meta box fields.
 *
 * @param WP_Post $post Current post object.
 */
function fresh_consultant_render_meta_box( $post ) {
	wp_nonce_field( 'fc_save_pelatihan_meta', 'fc_pelatihan_meta_nonce' );

	$fields = array(
		'fc_tanggal'       => array( 'label' => 'Tanggal Pelaksanaan', 'type' => 'text', 'placeholder' => '2 - 4 September 2026' ),
		'fc_tempat'        => array( 'label' => 'Tempat Pelaksanaan', 'type' => 'text', 'placeholder' => 'Hotel / Training Center' ),
		'fc_sertifikat'    => array( 'label' => 'Info Sertifikat', 'type' => 'text', 'placeholder' => 'Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)' ),
		'fc_modul'         => array( 'label' => 'Modul (1 baris per poin)', 'type' => 'textarea', 'placeholder' => 'Peraturan Perundang-Undangan K3 (2JP)' ),
		'fc_persyaratan'   => array( 'label' => 'Persyaratan Peserta (1 baris per poin)', 'type' => 'textarea', 'placeholder' => 'Berbadan sehat' ),
		'fc_fasilitas'     => array( 'label' => 'Fasilitas (1 baris per poin)', 'type' => 'textarea', 'placeholder' => 'Training Kit' ),
		'fc_method'        => array( 'label' => 'Training Method (1 baris per poin)', 'type' => 'textarea', 'placeholder' => 'Presentation' ),
	);

	echo '<table class="form-table">';
	foreach ( $fields as $meta_key => $cfg ) {
		$value = get_post_meta( $post->ID, $meta_key, true );
		echo '<tr><th><label for="' . esc_attr( $meta_key ) . '">' . esc_html( $cfg['label'] ) . '</label></th><td>';
		if ( 'textarea' === $cfg['type'] ) {
			echo '<textarea id="' . esc_attr( $meta_key ) . '" name="' . esc_attr( $meta_key ) . '" rows="4" class="large-text" placeholder="' . esc_attr( $cfg['placeholder'] ) . '">' . esc_textarea( $value ) . '</textarea>';
		} else {
			echo '<input type="text" id="' . esc_attr( $meta_key ) . '" name="' . esc_attr( $meta_key ) . '" value="' . esc_attr( $value ) . '" class="regular-text" placeholder="' . esc_attr( $cfg['placeholder'] ) . '" />';
		}
		echo '</td></tr>';
	}
	echo '</table>';
}

/**
 * Save Pelatihan meta box values.
 *
 * @param int $post_id Current post ID.
 */
function fresh_consultant_save_meta_box( $post_id ) {
	if ( ! isset( $_POST['fc_pelatihan_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fc_pelatihan_meta_nonce'] ) ), 'fc_save_pelatihan_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$text_keys     = array( 'fc_tanggal', 'fc_tempat', 'fc_sertifikat' );
	$textarea_keys = array( 'fc_modul', 'fc_persyaratan', 'fc_fasilitas', 'fc_method' );

	foreach ( $text_keys as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
	foreach ( $textarea_keys as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, $key, sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) ) );
		}
	}
}
add_action( 'save_post_pelatihan', 'fresh_consultant_save_meta_box' );

/**
 * Handle registration form submissions (both detail page & multi-step page).
 */
function fresh_consultant_handle_registration() {
	if ( ! isset( $_POST['fc_reg_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fc_reg_nonce'] ) ), 'fc_submit_registration' ) ) {
		wp_die( esc_html__( 'Permintaan tidak valid.', 'fresh-consultant' ) );
	}

	$nama       = isset( $_POST['nama_lengkap'] ) ? sanitize_text_field( wp_unslash( $_POST['nama_lengkap'] ) ) : '';
	$perusahaan = isset( $_POST['nama_perusahaan'] ) ? sanitize_text_field( wp_unslash( $_POST['nama_perusahaan'] ) ) : '';
	$email      = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$no_hp      = isset( $_POST['no_hp'] ) ? sanitize_text_field( wp_unslash( $_POST['no_hp'] ) ) : '';
	$judul      = isset( $_POST['judul_pelatihan'] ) ? sanitize_text_field( wp_unslash( $_POST['judul_pelatihan'] ) ) : '';
	$peserta    = isset( $_POST['jumlah_peserta'] ) ? sanitize_text_field( wp_unslash( $_POST['jumlah_peserta'] ) ) : '';
	$pesan      = isset( $_POST['pesan'] ) ? sanitize_textarea_field( wp_unslash( $_POST['pesan'] ) ) : '';
	$redirect   = isset( $_POST['redirect_to'] ) ? esc_url_raw( wp_unslash( $_POST['redirect_to'] ) ) : home_url( '/' );

	if ( empty( $perusahaan ) || ( empty( $nama ) && empty( $judul ) ) || ( ! empty( $email ) && ! is_email( $email ) ) ) {
		wp_safe_redirect( add_query_arg( 'reg_status', 'error', $redirect ) );
		exit;
	}

	$content_lines = array(
		'Nama Lengkap: ' . ( $nama ? $nama : '-' ),
		'Perusahaan: ' . $perusahaan,
		'Email: ' . ( $email ? $email : '-' ),
		'No HP: ' . ( $no_hp ? $no_hp : '-' ),
		'Judul Pelatihan: ' . ( $judul ? $judul : '-' ),
		'Jumlah Peserta: ' . ( $peserta ? $peserta : '-' ),
		'Pesan: ' . ( $pesan ? $pesan : '-' ),
	);

	wp_insert_post(
		array(
			'post_type'    => 'pendaftaran',
			'post_status'  => 'publish',
			'post_title'   => sprintf( '%s - %s', $perusahaan, $judul ? $judul : $nama ),
			'post_content' => implode( "\n", $content_lines ),
		)
	);

	wp_safe_redirect( add_query_arg( 'reg_status', 'success', $redirect ) );
	exit;
}
add_action( 'admin_post_fc_register_training', 'fresh_consultant_handle_registration' );
add_action( 'admin_post_nopriv_fc_register_training', 'fresh_consultant_handle_registration' );

/**
 * Helper: get first term name for a post taxonomy.
 *
 * @param int    $post_id  Post ID.
 * @param string $taxonomy Taxonomy slug.
 * @param string $fallback Fallback text if no term found.
 * @return string
 */
function fresh_consultant_first_term( $post_id, $taxonomy, $fallback = '' ) {
	$terms = get_the_terms( $post_id, $taxonomy );
	if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
		return $terms[0]->name;
	}
	return $fallback;
}

/**
 * Helper: get Daftar page URL.
 */
function fresh_consultant_get_daftar_url() {
	$pages = get_pages(
		array(
			'meta_key'   => '_wp_page_template',
			'meta_value' => 'page-daftar.php',
			'number'     => 1,
		)
	);
	if ( ! empty( $pages ) ) {
		return get_permalink( $pages[0]->ID );
	}
	return home_url( '/daftar/' );
}

/**
 * Helper: render a single training card.
 */
function fresh_consultant_render_card( $post_id = null, $fallback_data = array() ) {
	if ( $post_id ) {
		$link     = get_permalink( $post_id );
		$title    = get_the_title( $post_id );
		$metode   = fresh_consultant_first_term( $post_id, 'metode_pelatihan', 'Online' );
		$kategori = fresh_consultant_first_term( $post_id, 'kategori_pelatihan', 'K3 & Safety' );
		$lokasi   = fresh_consultant_first_term( $post_id, 'lokasi_pelatihan', 'Yogyakarta' );
		$tanggal  = get_post_meta( $post_id, 'fc_tanggal', true );
		$tanggal  = $tanggal ? $tanggal : '12 September 2026';
		$thumb    = get_the_post_thumbnail( $post_id, 'medium' );
	} else {
		$link     = ! empty( $fallback_data['link'] ) ? $fallback_data['link'] : '#';
		$title    = ! empty( $fallback_data['title'] ) ? $fallback_data['title'] : 'Pelatihan Ahli K3 Umum';
		$metode   = ! empty( $fallback_data['metode'] ) ? $fallback_data['metode'] : 'Online';
		$kategori = ! empty( $fallback_data['kategori'] ) ? $fallback_data['kategori'] : 'K3 & Safety';
		$lokasi   = ! empty( $fallback_data['lokasi'] ) ? $fallback_data['lokasi'] : 'Yogyakarta';
		$tanggal  = ! empty( $fallback_data['tanggal'] ) ? $fallback_data['tanggal'] : '12 September 2026';
		$thumb    = '';
	}
	?>
	<a class="card" href="<?php echo esc_url( $link ); ?>">
		<span class="tag"><?php echo esc_html( $metode ); ?></span>
		<div class="im">
			<?php echo $thumb ? wp_kses_post( $thumb ) : '👷'; ?>
		</div>
		<div>
			<h4><?php echo esc_html( $title ); ?></h4>
			<p><?php echo esc_html( $kategori . ' | ' . $lokasi ); ?><br /><br />▫ <?php echo esc_html( $tanggal ); ?></p>
		</div>
	</a>
	<?php
}

/**
 * Helper: fallback primary menu.
 */
function fresh_consultant_fallback_menu() {
	?>
	<ul>
		<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Beranda</a></li>
		<li><a href="#tentang">Tentang Kami</a></li>
		<li><a href="<?php echo esc_url( get_post_type_archive_link( 'pelatihan' ) ); ?>">Pelatihan ⌄</a></li>
		<li><a href="#artikel">Artikel</a></li>
		<li><a href="#aktivitas">Aktivitas</a></li>
		<li><a href="<?php echo esc_url( fresh_consultant_get_daftar_url() ); ?>">Kontak</a></li>
	</ul>
	<?php
}
