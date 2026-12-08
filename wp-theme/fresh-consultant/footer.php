<?php
/**
 * Footer Template
 *
 * @package Fresh_Consultant
 */
?>
<footer>
	<div class="wrap">
		<div class="ft">
			<div class="l">
				<div class="logo">FRESH<b>Consultant</b></div>
				<b style="font-size: 15px">PT FRESH GALANG MANDIRI</b>
				<hr />
				<small>
					No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru,
					Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa
					Yogyakarta 55162
				</small>
				<hr />
				<div class="bdg">
					<div>
						Terdaftar di
						<div class="pill">ALPK3 INDONESIA</div>
					</div>
					<div>
						Tersertifikasi<br />
						<span class="iso">ISO</span>
						<span class="iso">ISO</span>
					</div>
				</div>
			</div>
			<div style="flex: 1"></div>
			<div>
				<h5>Navigasi</h5>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'fallback_cb'    => function () {
							echo '<ul>
								<li><a href="' . esc_url( home_url( '/' ) ) . '">Beranda</a></li>
								<li>Tentang Kami</li>
								<li>Kontak</li>
								<li>Artikel</li>
								<li>Aktivitas</li>
							</ul>';
						},
					)
				);
				?>
			</div>
			<div>
				<h5>Butuh bantuan?</h5>
				<div class="ct">
					<i><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg></i>
					<div>Kontak<br /><small>(0274) 422-1986</small></div>
				</div>
				<div class="ct">
					<i><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg></i>
					<div>Email<br /><small>fresh_consultant@yahoo.com</small></div>
				</div>
			</div>
		</div>
		<div class="cp">
			<span>Copyright <?php echo esc_html( gmdate( 'Y' ) ); ?>. PT FRESH GALANG MANDIRI</span>
			<div class="soc">
				<a href="#" aria-label="Instagram"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg></a>
				<a href="#" aria-label="Facebook"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg></a>
				<a href="#" aria-label="LinkedIn"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M6.94 5a2 2 0 1 1-4-.002 2 2 0 0 1 4 .002zM7 8.48H3V21h4V8.48zm6.32 0H9.34V21h3.94v-6.57c0-3.66 4.77-4 4.77 0V21H22v-7.93c0-6.17-7.06-5.94-8.72-2.91l.04-1.68z"/></svg></a>
				<a href="#" aria-label="YouTube"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.6A3 3 0 0 0 .5 6.2 31.4 31.4 0 0 0 0 12a31.4 31.4 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.6 9.4.6 9.4.6s7.5 0 9.4-.6a3 3 0 0 0 2.1-2.1A31.4 31.4 0 0 0 24 12a31.4 31.4 0 0 0-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z"/></svg></a>
				<a href="#" aria-label="X"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg></a>
			</div>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
