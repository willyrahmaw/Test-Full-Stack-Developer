<?php
/**
 * Template Name: Pendaftaran Pelatihan
 *
 * @package Fresh_Consultant
 */

get_header();

$reg_status = isset( $_GET['reg_status'] ) ? sanitize_text_field( wp_unslash( $_GET['reg_status'] ) ) : '';
?>

<main class="reg-main">
	<div class="wrap">
		<div class="reg">
			<div class="side">
				<h2>Pendaftaran Pelatihan</h2>
				<p>Lengkapi data secara bertahap</p>
				<div class="im">👷</div>
			</div>

			<form class="fm" id="fc-multistep-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="fc_register_training" />
				<input type="hidden" name="redirect_to" value="<?php echo esc_url( get_permalink() ); ?>" />
				<?php wp_nonce_field( 'fc_submit_registration', 'fc_reg_nonce' ); ?>

				<h1>Daftarkan kebutuhan pelatihan Anda</h1>

				<?php if ( 'success' === $reg_status ) : ?>
					<div class="notice notice-success" style="margin-top: 20px;">
						Terima kasih! Pendaftaran pelatihan Anda berhasil dikirim. Tim Fresh Consultant akan segera menghubungi Anda.
					</div>
				<?php elseif ( 'error' === $reg_status ) : ?>
					<div class="notice notice-error" style="margin-top: 20px;">
						Mohon pastikan seluruh kolom wajib telah diisi dengan benar.
					</div>
				<?php endif; ?>

				<div class="bars" id="fc-step-bars">
					<i class="active"></i><i></i><i></i>
				</div>
				<div class="st">
					<span id="fc-step-counter">Langkah 1 dari 3</span>
					<span id="fc-step-label">Kebutuhan Pelatihan</span>
				</div>

				<!-- Step 1 -->
				<div class="step-panel active" data-step="1" data-label="Kebutuhan Pelatihan">
					<h3>Informasi Pelatihan</h3>
					<div class="r">
						<div>
							<label for="ms_judul" style="margin-top: 0">Judul Pelatihan <i>*</i></label>
							<input id="ms_judul" type="text" name="judul_pelatihan" placeholder="Masukkan judul pelatihan" required />
						</div>
						<div>
							<label for="ms_peserta" style="margin-top: 0">Jumlah Peserta</label>
							<input id="ms_peserta" type="number" min="1" name="jumlah_peserta" placeholder="Contoh: 10" />
						</div>
					</div>
					<label for="ms_perusahaan">Nama Perusahaan <i>*</i></label>
					<input id="ms_perusahaan" type="text" name="nama_perusahaan" placeholder="Masukkan nama perusahaan" required />
					<div class="nx">
						<button type="button" class="btn" data-next="2">Selanjutnya &nbsp;›</button>
					</div>
				</div>

				<!-- Step 2 -->
				<div class="step-panel" data-step="2" data-label="Data Kontak PIC">
					<h3>Informasi Kontak</h3>
					<div class="r">
						<div>
							<label for="ms_nama" style="margin-top: 0">Nama Lengkap <i>*</i></label>
							<input id="ms_nama" type="text" name="nama_lengkap" placeholder="Masukkan nama lengkap Anda" required />
						</div>
						<div>
							<label for="ms_hp" style="margin-top: 0">No HP / WhatsApp <i>*</i></label>
							<input id="ms_hp" type="tel" name="no_hp" placeholder="08xxxxxxxxxx" required />
						</div>
					</div>
					<label for="ms_email">Email <i>*</i></label>
					<input id="ms_email" type="email" name="email" placeholder="nama@perusahaan.com" required />
					<div class="nx">
						<button type="button" class="btn btn-outline" data-prev="1">‹&nbsp; Kembali</button>
						<button type="button" class="btn" data-next="3">Selanjutnya &nbsp;›</button>
					</div>
				</div>

				<!-- Step 3 -->
				<div class="step-panel" data-step="3" data-label="Catatan & Konfirmasi">
					<h3>Catatan Tambahan</h3>
					<label for="ms_pesan" style="margin-top: 0">Pesan / Kebutuhan Khusus</label>
					<textarea id="ms_pesan" name="pesan" placeholder="Tuliskan jadwal yang diinginkan, lokasi, atau catatan lain..."></textarea>
					<div class="nx">
						<button type="button" class="btn btn-outline" data-prev="2">‹&nbsp; Kembali</button>
						<button type="submit" class="btn">Kirim Pendaftaran</button>
					</div>
				</div>
			</form>
		</div>
	</div>
</main>

<?php
get_footer();
