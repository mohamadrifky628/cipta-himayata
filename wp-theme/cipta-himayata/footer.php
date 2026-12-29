<!-- Section 10: CTA & Footer -->
<footer id="kontak" class="relative w-full overflow-hidden flex flex-col items-center">
	<!-- Background Video -->
	<div class="absolute inset-0 z-0">
		<video autoplay loop muted playsinline poster="<?php echo esc_url( ch_asset_url( 'video/hero-bg-base.png' ) ); ?>" class="w-full h-full object-cover">
			<source src="<?php echo esc_url( ch_asset_url( 'video/hero-bg.mp4' ) ); ?>" type="video/mp4" />
		</video>
		<div class="absolute inset-0 bg-white/20"></div>
		<div class="absolute bottom-0 left-0 right-0 h-[400px] bg-white/[0.02] backdrop-blur-[2px]" style="mask-image:linear-gradient(to top,black 40%,transparent);-webkit-mask-image:linear-gradient(to top,black 40%,transparent);"></div>
	</div>

	<!-- CTA Section -->
	<section class="w-full relative pt-[120px] pb-0 overflow-hidden flex flex-col items-center">
		<div class="absolute inset-0 z-0 bg-gradient-to-b from-white via-white/40 to-transparent"></div>

		<div class="max-w-[1440px] w-full mx-auto px-6 lg:px-[96px] relative z-10 flex flex-col items-center">
			<div class="max-w-[1248px] w-full flex flex-col items-center">
				<div class="ch-reveal inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-[#E4F2EA] border border-[#128F5E]/10 mb-[30px]">
					<svg class="w-3.5 h-3.5 text-[#128F5E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l1.9 5.8a2 2 0 0 0 1.3 1.3L21 12l-5.8 1.9a2 2 0 0 0-1.3 1.3L12 21l-1.9-5.8a2 2 0 0 0-1.3-1.3L3 12l5.8-1.9a2 2 0 0 0 1.3-1.3L12 3z"/></svg>
					<span class="text-[#128F5E] text-[13px] font-sans font-medium uppercase tracking-wider">Mitra Strategis Lingkungan</span>
				</div>

				<h2 class="ch-reveal w-full max-w-[780px] text-center text-[#042619] font-onest font-semibold text-[38px] md:text-[64px] leading-[1.1] md:leading-[74px] tracking-tight md:tracking-[-2.2px] mb-[16px]">
					Wujudkan kepastian izin <span class="font-playfair italic font-semibold text-[rgba(0,0,0,0.40)]">lingkungan</span> bisnis Anda hari ini
				</h2>

				<p class="ch-reveal w-full max-w-[660px] text-center text-[#042619] font-sans text-lg md:text-[20px] leading-[1.5] md:leading-[30px] tracking-tight md:tracking-[-0.4px] opacity-80 mb-[56px]">
					Konsultasikan rencana proyek, kebutuhan AMDAL/UKL-UPL, Pertek, maupun target PROPER perusahaan Anda bersama tim ahli PT. Cipta Himayata.
				</p>

				<div class="ch-reveal flex flex-col sm:flex-row items-center gap-4">
					<a href="<?php echo ch_cta_url(); ?>" target="_blank" rel="noopener" class="ch-swap-btn h-[56px] rounded-full bg-[#042619] text-white shadow-[0_8px_32px_rgba(4,39,24,0.15)]">
						<span class="ch-swap-text font-sans font-medium text-[18px] leading-[28px]">Jadwalkan Konsultasi Gratis</span>
						<span class="ch-swap-icon w-10 h-10 rounded-full bg-white text-[#042619]">
							<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
						</span>
					</a>

					<a href="mailto:<?php echo esc_attr( get_theme_mod( 'ch_email', 'halo@ciptahimayata.co.id' ) ); ?>" class="ch-swap-btn h-[56px] rounded-full bg-white/25 backdrop-blur-xl border border-white/60 text-[#042619] w-full sm:w-auto justify-between shadow-[0_8px_32px_rgba(255,255,255,0.1)]">
						<span class="ch-swap-text font-sans font-medium text-[18px] leading-[28px]">Hubungi Tim Ahli</span>
						<span class="ch-swap-icon w-10 h-10 rounded-full bg-[#042619] text-white">
							<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
						</span>
					</a>
				</div>
			</div>
		</div>
	</section>

	<!-- Footer Links Section -->
	<div class="relative w-full flex flex-col items-center">
		<div class="relative z-10 w-full max-w-[1440px] px-6 lg:px-[96px] pt-[64px] pb-[32px] flex flex-col items-start bg-transparent">
			<div class="w-full lg:w-[1248px] pt-[60px] lg:pt-[110px] pb-[60px] lg:pb-[88px] flex flex-col lg:flex-row items-start gap-[60px] lg:gap-[110px]">
				<!-- Left Column: Newsletter -->
				<div class="w-full lg:w-[440px] flex flex-col gap-6">
					<h3 class="text-[#042619] font-onest text-[24px] font-semibold leading-[30px] tracking-[-0.8px]">
						Dapatkan buletin regulasi lingkungan
					</h3>
					<p class="text-[#042619] font-sans text-[18px] font-normal leading-[28px] opacity-80">
						Pembaruan aturan KLHK, panduan kepatuhan, dan wawasan ESG langsung ke email Anda.
					</p>

					<form id="ch-newsletter-form" class="mt-2 relative w-full lg:w-[440px] flex flex-col sm:flex-row items-stretch sm:items-center p-3 sm:p-[6px] gap-3 sm:gap-0 rounded-[28px] sm:rounded-full border border-white/60 bg-white/15 backdrop-blur-xl shadow-[0_4px_30px_rgba(0,0,0,0.05)]">
						<input type="email" required placeholder="Masukkan email perusahaan" class="flex-1 bg-transparent border-none outline-none px-4 py-2 sm:py-0 font-sans text-[16px] text-[#042619] placeholder:text-[#042619]/60" />
						<button type="submit" class="flex items-center justify-between sm:justify-start gap-3 bg-white pl-6 pr-2 py-2 sm:pl-[24px] sm:pr-[8px] sm:py-[8px] rounded-full shadow-sm hover:shadow-md transition-all duration-300 cursor-pointer">
							<span class="font-sans text-[16px] font-medium text-[#042619]">Kirim</span>
							<div class="w-[36px] h-[36px] bg-[#042619] rounded-full flex items-center justify-center shrink-0">
								<svg class="w-[18px] h-[18px] text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
							</div>
						</button>
					</form>
					<p id="ch-newsletter-feedback" class="hidden text-sm font-medium text-[#042619] bg-white/60 px-4 py-2 rounded-xl"></p>
				</div>

				<!-- Right Column: 3 Link Lists -->
				<div class="lg:ml-auto grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:flex lg:flex-nowrap gap-y-12 gap-x-8 lg:gap-[64px] w-full lg:w-auto">
					<div class="lg:w-[172px] flex flex-col gap-[20px] relative">
						<h4 class="text-[#042619] font-onest text-[24px] font-semibold leading-[30px] tracking-[-0.8px]">Layanan</h4>
						<ul class="flex flex-col gap-[16px]">
							<li><a href="<?php echo esc_url( home_url( '/#layanan' ) ); ?>" class="text-[#042619] font-sans text-[17px] leading-[26px] opacity-80 hover:opacity-100 hover:font-medium transition-all">AMDAL &amp; UKL-UPL</a></li>
							<li><a href="<?php echo esc_url( home_url( '/#layanan' ) ); ?>" class="text-[#042619] font-sans text-[17px] leading-[26px] opacity-80 hover:opacity-100 hover:font-medium transition-all">Pertek &amp; SLO</a></li>
							<li><a href="<?php echo esc_url( home_url( '/#layanan' ) ); ?>" class="text-[#042619] font-sans text-[17px] leading-[26px] opacity-80 hover:opacity-100 hover:font-medium transition-all">Pemantauan RKL-RPL</a></li>
							<li><a href="<?php echo esc_url( home_url( '/#layanan' ) ); ?>" class="text-[#042619] font-sans text-[17px] leading-[26px] opacity-80 hover:opacity-100 hover:font-medium transition-all">ESG &amp; PROPER</a></li>
						</ul>
						<div class="absolute top-0 -right-[32px] h-full w-[1px] bg-[#042619]/10 hidden lg:block"></div>
					</div>

					<div class="lg:w-[162px] flex flex-col gap-[20px] relative">
						<h4 class="text-[#042619] font-onest text-[24px] font-semibold leading-[30px] tracking-[-0.8px]">Perusahaan</h4>
						<ul class="flex flex-col gap-[16px]">
							<li><a href="<?php echo esc_url( home_url( '/#keunggulan' ) ); ?>" class="text-[#042619] font-sans text-[17px] leading-[26px] opacity-80 hover:opacity-100 hover:font-medium transition-all">Tentang Kami</a></li>
							<li><a href="<?php echo esc_url( home_url( '/#alur-kerja' ) ); ?>" class="text-[#042619] font-sans text-[17px] leading-[26px] opacity-80 hover:opacity-100 hover:font-medium transition-all">Alur Kerja</a></li>
							<li><a href="<?php echo esc_url( home_url( '/#pricing' ) ); ?>" class="text-[#042619] font-sans text-[17px] leading-[26px] opacity-80 hover:opacity-100 hover:font-medium transition-all">Skema Layanan</a></li>
							<li><a href="<?php echo esc_url( home_url( '/#artikel' ) ); ?>" class="text-[#042619] font-sans text-[17px] leading-[26px] opacity-80 hover:opacity-100 hover:font-medium transition-all">Artikel</a></li>
						</ul>
						<div class="absolute top-0 -right-[32px] h-full w-[1px] bg-[#042619]/10 hidden lg:block"></div>
					</div>

					<div class="lg:w-[200px] flex flex-col gap-[20px]">
						<h4 class="text-[#042619] font-onest text-[24px] font-semibold leading-[30px] tracking-[-0.8px]">Kontak &amp; Sosial</h4>
						<ul class="flex flex-col gap-[16px]">
							<li><a href="<?php echo esc_url( get_theme_mod( 'ch_social_linkedin', '#' ) ); ?>" class="flex items-center gap-3 text-[#042619] font-sans text-[17px] opacity-80 hover:opacity-100 hover:font-medium transition-all"><svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="currentColor"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6zM2 9h4v12H2z"/><circle cx="4" cy="4" r="2"/></svg>LinkedIn</a></li>
							<li><a href="<?php echo esc_url( get_theme_mod( 'ch_social_instagram', '#' ) ); ?>" class="flex items-center gap-3 text-[#042619] font-sans text-[17px] opacity-80 hover:opacity-100 hover:font-medium transition-all"><svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>Instagram</a></li>
							<li><a href="<?php echo esc_url( get_theme_mod( 'ch_social_facebook', '#' ) ); ?>" class="flex items-center gap-3 text-[#042619] font-sans text-[17px] opacity-80 hover:opacity-100 hover:font-medium transition-all"><svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>Facebook</a></li>
							<li><a href="<?php echo ch_cta_url(); ?>" target="_blank" rel="noopener" class="flex items-center gap-3 text-[#042619] font-sans text-[17px] opacity-80 hover:opacity-100 hover:font-medium transition-all"><svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>WhatsApp</a></li>
						</ul>
					</div>
				</div>
			</div>

			<!-- Monumental Brand Wordmark -->
			<div class="w-full lg:w-[1248px] py-6 md:py-10 flex flex-col justify-center items-center select-none mx-auto overflow-hidden">
				<p class="ch-reveal w-full text-center text-[#042619] font-onest text-[42px] sm:text-[64px] md:text-[96px] lg:text-[156px] whitespace-nowrap font-bold leading-none tracking-[-1.8px] md:tracking-[-4px] lg:tracking-[-6.5px]">
					Cipta Himayata
				</p>
			</div>

			<!-- Bottom Copyright Row -->
			<div class="w-full lg:w-[1248px] mt-[16px] pt-8 border-t border-white/15 flex flex-col lg:flex-row items-center justify-between gap-6">
				<div class="flex items-center gap-8 text-white font-sans text-[15px] md:text-[16px] opacity-85">
					<a href="#" class="hover:opacity-100 hover:font-medium transition-all">Syarat &amp; Ketentuan</a>
					<a href="#" class="hover:opacity-100 hover:font-medium transition-all">Kebijakan Privasi</a>
				</div>

				<div class="text-white font-sans text-[15px] md:text-[16px] opacity-85 text-center lg:text-left">
					<?php echo esc_html( get_theme_mod( 'ch_copyright', '© 2026 PT. Cipta Himayata. Hak cipta dilindungi.' ) ); ?>
				</div>

				<div class="text-white font-sans text-[15px] md:text-[16px] opacity-85 text-center">
					Konsultan Lingkungan &amp; Keberlanjutan Indonesia
				</div>
			</div>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
