<?php
/**
 * Landing Page Template — PT. Cipta Himayata (10 Sections)
 */
get_header();

$video_url  = ch_asset_url( 'video/hero-bg.mp4' );
$poster_url = ch_asset_url( 'video/hero-bg-base.png' );
$cta_href   = ch_cta_url();
?>

<main class="min-h-screen w-full overflow-x-clip">

	<!-- ============================================================
	     SECTION 1: HERO & NAVBAR
	     ============================================================ -->
	<section id="beranda" class="relative w-full overflow-hidden min-h-[800px] lg:min-h-[900px]">
		<!-- Background Video -->
		<div class="absolute inset-0 z-0">
			<video autoplay loop muted playsinline poster="<?php echo esc_url( $poster_url ); ?>" class="w-full h-full object-cover">
				<source src="<?php echo esc_url( $video_url ); ?>" type="video/mp4" />
			</video>
		</div>

		<div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 lg:pt-8 pb-12">
			<!-- Navigation -->
			<nav class="flex items-center justify-between">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center gap-2 hover:opacity-80 transition-opacity">
					<?php if ( has_custom_logo() ) : ?>
						<?php the_custom_logo(); ?>
					<?php else : ?>
						<img src="<?php echo esc_url( ch_asset_url( 'brand/logo-full.svg' ) ); ?>" alt="PT. Cipta Himayata" class="h-7 lg:h-8 w-auto" />
					<?php endif; ?>
				</a>

				<ul class="hidden lg:flex items-center gap-8">
					<li><a href="#beranda" class="font-inter text-base leading-6 tracking-[-0.3px] text-[#042619] font-bold opacity-100">Beranda</a></li>
					<li><a href="#layanan" class="font-inter text-base leading-6 tracking-[-0.3px] text-[#042619] font-normal opacity-80 hover:opacity-100 hover:font-bold transition-all">Layanan</a></li>
					<li><a href="#alur-kerja" class="font-inter text-base leading-6 tracking-[-0.3px] text-[#042619] font-normal opacity-80 hover:opacity-100 hover:font-bold transition-all">Alur Kerja</a></li>
					<li><a href="#keunggulan" class="font-inter text-base leading-6 tracking-[-0.3px] text-[#042619] font-normal opacity-80 hover:opacity-100 hover:font-bold transition-all">Keunggulan</a></li>
					<li><a href="#pricing" class="font-inter text-base leading-6 tracking-[-0.3px] text-[#042619] font-normal opacity-80 hover:opacity-100 hover:font-bold transition-all">Paket</a></li>
					<li><a href="#artikel" class="font-inter text-base leading-6 tracking-[-0.3px] text-[#042619] font-normal opacity-80 hover:opacity-100 hover:font-bold transition-all">Artikel</a></li>
				</ul>

				<div class="flex items-center gap-4">
					<a href="<?php echo $cta_href; ?>" target="_blank" rel="noopener" class="hidden sm:inline-flex ch-swap-btn ch-swap-btn-sm rounded-full bg-white/15 backdrop-blur-sm border border-white/40 h-11 text-[#042619]">
						<span class="ch-swap-text font-inter text-base font-medium leading-6 tracking-[-0.3px]">Konsultasi Gratis</span>
						<span class="ch-swap-icon w-8 h-8 rounded-full bg-white text-[#042619]">
							<svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
						</span>
					</a>

					<button id="ch-mobile-open" type="button" aria-label="Buka Menu" class="lg:hidden p-2 text-[#042619] bg-white/25 backdrop-blur-md rounded-full">
						<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
					</button>
				</div>
			</nav>

			<!-- Mobile Navigation Drawer -->
			<div id="ch-mobile-drawer" class="fixed inset-0 z-[100] lg:hidden bg-white px-6 py-8 flex flex-col gap-8">
				<div class="flex items-center justify-between">
					<img src="<?php echo esc_url( ch_asset_url( 'brand/logo-full.svg' ) ); ?>" alt="PT. Cipta Himayata" class="h-8 w-auto" />
					<button id="ch-mobile-close" type="button" aria-label="Tutup Menu" class="p-2 text-[#042619] bg-[#042619]/5 rounded-full">
						<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
					</button>
				</div>
				<ul class="flex flex-col gap-6">
					<li><a href="#beranda" class="font-inter text-2xl font-semibold text-[#042619]">Beranda</a></li>
					<li><a href="#layanan" class="font-inter text-2xl font-semibold text-[#042619]">Layanan</a></li>
					<li><a href="#alur-kerja" class="font-inter text-2xl font-semibold text-[#042619]">Alur Kerja</a></li>
					<li><a href="#keunggulan" class="font-inter text-2xl font-semibold text-[#042619]">Keunggulan</a></li>
					<li><a href="#pricing" class="font-inter text-2xl font-semibold text-[#042619]">Paket</a></li>
					<li><a href="#artikel" class="font-inter text-2xl font-semibold text-[#042619]">Artikel</a></li>
				</ul>
				<div class="mt-auto">
					<a href="<?php echo $cta_href; ?>" target="_blank" rel="noopener" class="block text-center w-full py-4 rounded-full bg-[#042619] text-white font-inter font-medium text-lg">Ajukan Konsultasi Gratis</a>
				</div>
			</div>

			<!-- Hero Content -->
			<div class="flex flex-col items-center mt-14 lg:mt-[84px]">
				<div class="ch-reveal flex flex-row items-center gap-1.5 sm:gap-2 px-3 sm:px-[16px] py-1.5 rounded-full bg-white/25 backdrop-blur-sm border border-white/50 mb-6 whitespace-nowrap">
					<div class="flex items-center gap-1.5 shrink-0">
						<svg class="w-4 h-4 text-[#042619]" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.1 6.3L20.4 10l-6.3 2.1L12 18.4l-2.1-6.3L3.6 10l6.3-1.7L12 2z"/></svg>
						<span class="font-inter text-sm sm:text-base lg:text-[17px] font-semibold leading-[26px] text-[#042619]"><?php echo esc_html( get_theme_mod( 'ch_hero_badge_bold', '99.4% kelulusan' ) ); ?></span>
					</div>
					<span class="font-inter text-sm sm:text-base lg:text-[17px] font-normal leading-[26px] text-[#000000] opacity-65 shrink-0"><?php echo esc_html( get_theme_mod( 'ch_hero_badge_sub', 'dari 350+ dokumen lingkungan' ) ); ?></span>
				</div>

				<h1 class="ch-reveal max-w-[820px] w-full text-center font-onest text-[38px] sm:text-[50px] lg:text-[66px] font-semibold leading-tight lg:leading-[74px] tracking-tight lg:tracking-[-2.8px] text-[#042619]" data-delay="100">
					Solusi Perizinan &amp; Kajian <span class="font-playfair italic font-semibold text-[#000000] opacity-50 tracking-normal lg:tracking-[-2px]">Lingkungan</span> Terintegrasi
				</h1>

				<p class="ch-reveal max-w-[660px] w-full text-center mt-5 font-inter text-base sm:text-lg lg:text-[20px] font-normal leading-relaxed lg:leading-[30px] tracking-[-0.3px] text-[#042619] opacity-85" data-delay="180">
					<?php echo esc_html( get_theme_mod( 'ch_hero_subtitle', 'Pendampingan profesional penyusunan AMDAL, UKL-UPL, Persetujuan Teknis (Pertek), pemantauan RKL-RPL, hingga strategi PROPER & ESG untuk kepastian operasional bisnis Anda.' ) ); ?>
				</p>

				<div class="ch-reveal mt-8 lg:mt-11" data-delay="260">
					<a href="<?php echo $cta_href; ?>" target="_blank" rel="noopener" class="ch-swap-btn h-14 rounded-full bg-[#042619] border border-white/20 text-white shadow-[0_12px_32px_rgba(4,38,25,0.2)]">
						<span class="ch-swap-text font-inter text-base lg:text-[18px] font-medium leading-[28px]"><?php echo esc_html( get_theme_mod( 'ch_hero_cta_text', 'Ajukan Konsultasi Gratis' ) ); ?></span>
						<span class="ch-swap-icon w-10 h-10 rounded-full bg-white text-[#042619]">
							<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
						</span>
					</a>
				</div>

				<!-- Bottom Partner Branding Marquee -->
				<div class="ch-reveal mt-20 lg:mt-[196px] flex flex-col items-center gap-9 w-full" data-delay="340">
					<div class="px-[18px] py-1.5 rounded-full bg-white/10 backdrop-blur-sm border border-white/25">
						<p class="font-inter text-sm lg:text-base font-medium leading-6 tracking-[-0.2px] text-white text-center">
							Dipercaya berbagai korporasi industri, energi &amp; infrastruktur di Indonesia
						</p>
					</div>

					<div class="w-full overflow-hidden" style="mask-image:linear-gradient(to right,transparent,black 18%,black 82%,transparent);-webkit-mask-image:linear-gradient(to right,transparent,black 18%,black 82%,transparent);">
						<div class="ch-marquee-track gap-12 sm:gap-16 lg:gap-24">
							<?php for ( $i = 0; $i < 2; $i++ ) : ?>
								<img src="<?php echo esc_url( ch_asset_url( 'partners/econusa.svg' ) ); ?>" alt="EcoNusa Energi" class="h-7 sm:h-8 lg:h-10 w-auto shrink-0 opacity-95 hover:opacity-100 transition-opacity" />
								<img src="<?php echo esc_url( ch_asset_url( 'partners/bumikarya.svg' ) ); ?>" alt="BumiKarya" class="h-7 sm:h-8 lg:h-10 w-auto shrink-0 opacity-95 hover:opacity-100 transition-opacity" />
								<img src="<?php echo esc_url( ch_asset_url( 'partners/agrolestari.svg' ) ); ?>" alt="AgroLestari" class="h-7 sm:h-8 lg:h-10 w-auto shrink-0 opacity-95 hover:opacity-100 transition-opacity" />
								<img src="<?php echo esc_url( ch_asset_url( 'partners/tirtamandiri.svg' ) ); ?>" alt="TirtaMandiri" class="h-7 sm:h-8 lg:h-10 w-auto shrink-0 opacity-95 hover:opacity-100 transition-opacity" />
								<img src="<?php echo esc_url( ch_asset_url( 'partners/primamineral.svg' ) ); ?>" alt="PrimaMineral" class="h-7 sm:h-8 lg:h-10 w-auto shrink-0 opacity-95 hover:opacity-100 transition-opacity" />
							<?php endfor; ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- ============================================================
	     SECTION 2: DAMPAK KLIEN & METRIK KORPORASI
	     ============================================================ -->
	<section class="w-full bg-[#F6FCFE] py-20 lg:py-32 flex justify-center">
		<div class="w-full max-w-[1440px] px-6 lg:px-[96px]">
			<div class="w-full max-w-[1248px] mx-auto">
				<div class="flex flex-col md:flex-row md:justify-between md:items-end mb-10 md:mb-[64px] gap-8">
					<h2 class="ch-reveal-left max-w-[610px] text-[34px] md:text-[50px] font-heading font-semibold leading-[40px] md:leading-[56px] tracking-[-1.2px] md:tracking-[-1.8px] text-[#042619]">
						Pendampingan teknis yang terukur untuk pertumbuhan <i class="font-playfair text-[rgba(0,0,0,0.40)]">berkelanjutan</i>
					</h2>

					<a href="<?php echo $cta_href; ?>" target="_blank" rel="noopener" class="ch-reveal-right ch-swap-btn h-[56px] min-w-fit w-max bg-[#042619] rounded-full text-white hover:bg-[#063b24]">
						<span class="ch-swap-text font-sans text-[18px] font-medium leading-[28px]">Jadwalkan Survei</span>
						<span class="ch-swap-icon w-[40px] h-[40px] bg-white rounded-full text-[#042619]">
							<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
						</span>
					</a>
				</div>

				<div class="flex flex-col lg:flex-row gap-[24px]">
					<?php
					$case_cards = array(
						array(
							'bg'    => '#D3DDEA',
							'logo'  => 'partners/bumikarya.svg',
							'alt'   => 'BumiKarya',
							'desc'  => 'Percepatan penyusunan dokumen AMDAL & Andalalin terpadu untuk proyek infrastruktur strategis dengan kepatuhan penuh PP 22/2021.',
							'num'   => 45,
							'label' => 'Lebih cepat dalam proses persetujuan teknis',
							'delay' => 100,
						),
						array(
							'bg'    => '#EAE2D3',
							'logo'  => 'partners/agrolestari.svg',
							'alt'   => 'AgroLestari',
							'desc'  => 'Optimalisasi pengelolaan air limbah IPAL, pemantauan berkala RKL-RPL, dan program efisiensi sumber daya menuju PROPER Hijau.',
							'num'   => 38,
							'label' => 'Efisiensi biaya pengelolaan & kepatuhan lingkungan',
							'delay' => 200,
						),
						array(
							'bg'    => '#D4E4CC',
							'logo'  => 'partners/tirtamandiri.svg',
							'alt'   => 'TirtaMandiri',
							'desc'  => 'Audit kepatuhan lingkungan menyeluruh, penyusunan Pertek Emisi & Rintek Limbah B3 hingga terbitnya Sertifikat Laik Operasi (SLO).',
							'num'   => 100,
							'label' => 'Tingkat kepatuhan baku mutu & pelaporan SIMPEL',
							'delay' => 300,
						),
					);
					foreach ( $case_cards as $card ) :
						?>
						<div class="ch-reveal flex w-full lg:w-[400px] p-6 md:p-8 flex-col items-start rounded-[24px]" style="background-color:<?php echo esc_attr( $card['bg'] ); ?>;" data-delay="<?php echo esc_attr( $card['delay'] ); ?>">
							<div class="flex items-center gap-[12px] mb-[20px]">
								<div class="h-[36px] flex items-center" style="filter:brightness(0) saturate(100%) invert(11%) sepia(21%) saturate(2304%) hue-rotate(111deg) brightness(91%) contrast(100%);">
									<img src="<?php echo esc_url( ch_asset_url( $card['logo'] ) ); ?>" alt="<?php echo esc_attr( $card['alt'] ); ?>" class="h-[36px] w-auto" />
								</div>
							</div>
							<p class="font-sans text-[16px] md:text-[18px] font-medium leading-[24px] md:leading-[28px] text-[#042619] opacity-80 min-h-0 md:min-h-[112px]">
								<?php echo esc_html( $card['desc'] ); ?>
							</p>
							<div class="mt-12 md:mt-[76px]">
								<h3 class="font-heading text-[40px] md:text-[52px] font-semibold leading-[46px] md:leading-[58px] tracking-[-1.2px] md:tracking-[-1.8px] text-[#042619]">
									<span data-counter="<?php echo esc_attr( $card['num'] ); ?>" data-suffix="%">0%</span>
								</h3>
								<p class="mt-[12px] md:mt-[16px] font-sans text-[16px] md:text-[18px] font-normal leading-[24px] md:leading-[28px] text-[#042619] opacity-80">
									<?php echo esc_html( $card['label'] ); ?>
								</p>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>

	<!-- ============================================================
	     SECTION 3: LAYANAN UNGGULAN (2x2 GRID)
	     ============================================================ -->
	<section id="layanan" class="w-full bg-[#FFFFFE] py-20 lg:py-32 overflow-hidden">
		<div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8">
			<div class="flex flex-col items-center">
				<div class="ch-reveal flex items-center gap-2 px-4 py-1.5 rounded-full border border-[#188F38]/10 bg-[#188F38]/5 whitespace-nowrap">
					<svg class="w-4 h-4 text-[#188F38]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l1.9 5.8a2 2 0 0 0 1.3 1.3L21 12l-5.8 1.9a2 2 0 0 0-1.3 1.3L12 21l-1.9-5.8a2 2 0 0 0-1.3-1.3L3 12l5.8-1.9a2 2 0 0 0 1.3-1.3L12 3z"/></svg>
					<span class="text-[#188F38] font-inter text-base font-normal leading-6 tracking-[-0.3px]">Layanan Unggulan Kami</span>
				</div>

				<h2 class="ch-reveal mt-6 w-full max-w-[740px] text-[#042619] text-center font-onest text-[32px] sm:text-[40px] lg:text-[52px] font-semibold leading-tight lg:leading-[58px] tracking-[-1.2px] sm:tracking-[-1.8px]" data-delay="100">
					Kelola Kepatuhan Lingkungan dengan Layanan <span class="text-black/40 font-playfair italic font-semibold">Terpadu</span>
				</h2>

				<p class="ch-reveal mt-3 w-full max-w-[580px] text-[#042619] text-center font-inter text-base sm:text-lg font-normal leading-relaxed sm:leading-7 opacity-80" data-delay="180">
					Seluruh kebutuhan dokumen lingkungan, kajian teknis, hingga pelaporan keberlanjutan ditangani oleh tenaga ahli bersertifikat KTPA &amp; ATPA.
				</p>

				<div class="mt-12 lg:mt-16 grid grid-cols-1 lg:grid-cols-2 gap-6 w-full">
					<?php
					$features = array(
						array(
							'title' => 'Penyusunan AMDAL, UKL-UPL & DELH',
							'desc'  => 'Kajian dampak lingkungan komprehensif terintegrasi AMDALNET & OSS RBA beserta pendampingan penuh sidang komisi penilai.',
							'ui'    => 'features/feature-01-amdal.svg',
							'icon'  => '<svg class="w-6 h-6 text-[#188F38]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M21.21 15.89A10 10 0 1 1 8 2.83"/><path d="M22 12A10 10 0 0 0 12 2v10z"/></svg>',
							'delay' => 100,
						),
						array(
							'title' => 'Persetujuan Teknis (Pertek) & SLO',
							'desc'  => 'Penyusunan kajian teknis pembuangan air limbah, emisi udara, Rintek Limbah B3, dan Andalalin hingga terbitnya SLO.',
							'ui'    => 'features/feature-02-pertek.svg',
							'icon'  => '<svg class="w-6 h-6 text-[#188F38]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>',
							'delay' => 200,
						),
						array(
							'title' => 'Pemantauan RKL-RPL & Uji Lab KAN',
							'desc'  => 'Pengambilan sampel udara, air, tanah, dan kebisingan bersama laboratorium terakreditasi KAN serta pelaporan SIMPEL KLHK.',
							'ui'    => 'features/feature-03-monitoring.svg',
							'icon'  => '<svg class="w-6 h-6 text-[#188F38]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
							'delay' => 300,
						),
						array(
							'title' => 'Konsultasi ESG, Karbon & PROPER',
							'desc'  => 'Pendampingan peningkatan peringkat PROPER Biru/Hijau/Emas, inventarisasi emisi GRK Scope 1–3, dan Sustainability Report.',
							'ui'    => 'features/feature-04-esg-proper.svg',
							'icon'  => '<svg class="w-6 h-6 text-[#188F38]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>',
							'delay' => 400,
						),
					);
					foreach ( $features as $f ) :
						?>
						<div class="ch-reveal flex flex-col items-start shrink-0 border border-[#042619]/10 overflow-hidden bg-white group w-full rounded-[24px] sm:rounded-[32px]" data-delay="<?php echo esc_attr( $f['delay'] ); ?>">
							<div class="relative w-full h-[300px] sm:h-[380px] lg:h-[420px] overflow-hidden flex items-center justify-center p-5 sm:p-8 bg-[#F8FAFA]">
								<video autoplay loop muted playsinline poster="<?php echo esc_url( $poster_url ); ?>" class="absolute inset-0 w-full h-full object-cover opacity-50 group-hover:scale-105 transition-transform duration-700">
									<source src="<?php echo esc_url( $video_url ); ?>" type="video/mp4" />
								</video>
								<div class="relative z-10 w-full h-full flex items-center justify-center">
									<img src="<?php echo esc_url( ch_asset_url( $f['ui'] ) ); ?>" alt="<?php echo esc_attr( $f['title'] ); ?>" class="h-full w-full object-contain pointer-events-none select-none transition-transform duration-500 group-hover:-translate-y-2" />
								</div>
							</div>

							<div class="p-6 sm:p-10 flex flex-col sm:flex-row items-start gap-5 self-stretch bg-white">
								<div class="w-11 h-11 p-2 flex items-center justify-center border border-[#188F38]/20 bg-[#188F38]/5 rounded-lg shrink-0">
									<?php echo $f['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</div>
								<div class="flex flex-col gap-[10px]">
									<h3 class="text-[#042619] font-onest text-xl sm:text-2xl font-semibold leading-tight sm:leading-[30px] tracking-[-0.8px]"><?php echo esc_html( $f['title'] ); ?></h3>
									<p class="text-[#042619] font-inter text-base sm:text-lg font-normal leading-relaxed sm:leading-[28px] opacity-80"><?php echo esc_html( $f['desc'] ); ?></p>
								</div>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>

	<!-- ============================================================
	     SECTION 4: 4 TAHAP PENDAMPINGAN (INTERACTIVE TABS)
	     ============================================================ -->
	<section id="alur-kerja" class="w-full bg-[#F6FCFF] py-20 lg:py-32 overflow-hidden">
		<div class="w-full max-w-[1248px] mx-auto relative px-4 md:px-6">
			<div class="flex flex-col items-start gap-12 lg:gap-16">
				<div class="flex flex-col items-start">
					<div class="ch-reveal flex items-center gap-2 px-4 py-1.5 rounded-full border border-[#188E38]/10 bg-[#188E38]/5 whitespace-nowrap mb-6">
						<svg class="w-4 h-4 text-[#188E38]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l1.9 5.8a2 2 0 0 0 1.3 1.3L21 12l-5.8 1.9a2 2 0 0 0-1.3 1.3L12 21l-1.9-5.8a2 2 0 0 0-1.3-1.3L3 12l5.8-1.9a2 2 0 0 0 1.3-1.3L12 3z"/></svg>
						<span class="text-[#188E38] font-inter text-base font-normal leading-6 tracking-[-0.3px]">Alur Kerja</span>
					</div>

					<h2 class="ch-reveal text-[#042718] font-onest text-[32px] sm:text-[44px] lg:text-[52px] font-semibold leading-tight lg:leading-[58px] tracking-[-1.2px] lg:tracking-[-1.8px] w-full lg:max-w-[650px] text-left" data-delay="100">
						Pengurusan izin lingkungan dalam <span class="text-black/40 font-playfair italic font-semibold">4 tahap</span> sistematis
					</h2>
				</div>

				<div class="w-full flex flex-col gap-6">
					<!-- Tabs Row -->
					<div class="ch-reveal w-full bg-white p-3 lg:px-5 lg:py-3.5 rounded-2xl shadow-[0_1px_20px_0_rgba(4,39,24,0.04)] flex items-center lg:justify-between gap-2 overflow-x-auto scrollbar-hide snap-x">
						<button type="button" data-process-tab="1" class="ch-process-tab is-active flex items-center gap-3 px-4 sm:px-5 py-2.5 rounded-xl transition-all duration-300 shrink-0 snap-start cursor-pointer hover:bg-[#F6FCFF]">
							<svg class="ch-tab-icon w-[22px] h-[22px] text-[#042718]/60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"/><path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"/></svg>
							<span class="ch-tab-label font-inter text-base sm:text-[17px] leading-[26px] whitespace-nowrap text-[#042718]/60">Penapisan &amp; survei tapak</span>
						</button>
						<button type="button" data-process-tab="2" class="ch-process-tab flex items-center gap-3 px-4 sm:px-5 py-2.5 rounded-xl transition-all duration-300 shrink-0 snap-start cursor-pointer hover:bg-[#F6FCFF]">
							<svg class="ch-tab-icon w-[22px] h-[22px] text-[#042718]/60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 2v7.527a2 2 0 0 1-.211.896L4.72 20.55a1 1 0 0 0 .9 1.45h12.76a1 1 0 0 0 .9-1.45l-5.069-10.127A2 2 0 0 1 14 9.527V2"/><path d="M8.5 2h7"/><path d="M7 16h10"/></svg>
							<span class="ch-tab-label font-inter text-base sm:text-[17px] leading-[26px] whitespace-nowrap text-[#042718]/60">Uji lab &amp; analisis dampak</span>
						</button>
						<button type="button" data-process-tab="3" class="ch-process-tab flex items-center gap-3 px-4 sm:px-5 py-2.5 rounded-xl transition-all duration-300 shrink-0 snap-start cursor-pointer hover:bg-[#F6FCFF]">
							<svg class="ch-tab-icon w-[22px] h-[22px] text-[#042718]/60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
							<span class="ch-tab-label font-inter text-base sm:text-[17px] leading-[26px] whitespace-nowrap text-[#042718]/60">Penyusunan &amp; sidang komisi</span>
						</button>
						<button type="button" data-process-tab="4" class="ch-process-tab flex items-center gap-3 px-4 sm:px-5 py-2.5 rounded-xl transition-all duration-300 shrink-0 snap-start cursor-pointer hover:bg-[#F6FCFF]">
							<svg class="ch-tab-icon w-[22px] h-[22px] text-[#042718]/60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
							<span class="ch-tab-label font-inter text-base sm:text-[17px] leading-[26px] whitespace-nowrap text-[#042718]/60">Terbit izin &amp; pemantauan</span>
						</button>
					</div>

					<!-- Main Card -->
					<div class="w-full bg-white rounded-[32px] border border-[#042718]/[0.04] shadow-[0_0_20px_0_rgba(4,39,24,0.04)] flex flex-col lg:flex-row items-center justify-between p-6 lg:pt-4 lg:pr-4 lg:pb-4 lg:pl-16 gap-12 lg:gap-0 overflow-hidden">
						<div id="ch-process-text" class="w-full lg:w-[534px] flex flex-col items-start text-left">
							<div id="ch-process-icon" class="w-16 h-16 rounded-xl border border-[#042718]/10 bg-white shadow-sm flex items-center justify-center p-4 mb-4">
								<svg class="w-8 h-8 text-[#188E38]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"/><path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"/></svg>
							</div>

							<h3 id="ch-process-title" class="text-[#042718] font-onest text-[28px] lg:text-[34px] font-semibold leading-tight lg:leading-[38px] tracking-[-1px] mb-4">
								Penapisan Regulasi &amp; Survei Tapak
							</h3>

							<p id="ch-process-desc" class="text-[#042718] font-inter text-base lg:text-[18px] font-normal leading-relaxed lg:leading-[28px] opacity-80 mb-8">
								Tim ahli kami memetakan kewajiban dokumen lingkungan sesuai KBLI proyek Anda serta melakukan observasi rona lingkungan awal di lapangan.
							</p>

							<div id="ch-process-list" class="flex flex-col gap-3 mb-10">
								<div class="flex items-center gap-3">
									<div class="w-5 h-5 rounded-full bg-[#188E38]/10 flex items-center justify-center shrink-0"><svg class="w-3 h-3 text-[#188E38]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></div>
									<span class="text-[#042718] font-inter text-base font-medium leading-6 tracking-[-0.3px]">Analisis kesesuaian tata ruang (KKPR/WebGIS)</span>
								</div>
								<div class="flex items-center gap-3">
									<div class="w-5 h-5 rounded-full bg-[#188E38]/10 flex items-center justify-center shrink-0"><svg class="w-3 h-3 text-[#188E38]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></div>
									<span class="text-[#042718] font-inter text-base font-medium leading-6 tracking-[-0.3px]">Penapisan kewajiban AMDAL, UKL-UPL, atau Pertek</span>
								</div>
								<div class="flex items-center gap-3">
									<div class="w-5 h-5 rounded-full bg-[#188E38]/10 flex items-center justify-center shrink-0"><svg class="w-3 h-3 text-[#188E38]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></div>
									<span class="text-[#042718] font-inter text-base font-medium leading-6 tracking-[-0.3px]">Survei lapangan &amp; pemetaan rona lingkungan awal</span>
								</div>
							</div>

							<a href="<?php echo $cta_href; ?>" target="_blank" rel="noopener" class="ch-swap-btn h-14 rounded-full bg-[#042718] text-white">
								<span class="ch-swap-text font-inter text-base lg:text-[18px] font-medium leading-[28px]">Mulai Konsultasi</span>
								<span class="ch-swap-icon w-10 h-10 rounded-full bg-white text-[#042718]">
									<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
								</span>
							</a>
						</div>

						<!-- Right Column Dynamic Image -->
						<div class="w-full lg:w-[516px] h-[400px] sm:h-[500px] lg:h-[560px] relative rounded-[24px] overflow-hidden flex items-center justify-center">
							<div class="absolute inset-0 z-0">
								<video autoplay loop muted playsinline poster="<?php echo esc_url( $poster_url ); ?>" class="w-full h-full object-cover opacity-60">
									<source src="<?php echo esc_url( $video_url ); ?>" type="video/mp4" />
								</video>
							</div>
							<div class="relative z-10 w-full flex items-center justify-center p-6 lg:p-8">
								<img id="ch-process-img" src="<?php echo esc_url( ch_asset_url( 'process/process-01-survei.png' ) ); ?>" alt="Penapisan Regulasi &amp; Survei Tapak" class="w-full max-w-[384px] h-auto object-contain drop-shadow-2xl" />
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- ============================================================
	     SECTION 5: KEUNGGULAN KAMI (STICKY 300VH SCROLLYTELLING)
	     ============================================================ -->
	<section id="keunggulan" class="w-full bg-white py-16 md:py-24 lg:py-[120px] flex justify-center">
		<div class="w-full max-w-[1440px] px-6 lg:px-[96px]">
			<div class="w-full max-w-[1248px] mx-auto">
				<div class="flex flex-col lg:flex-row items-start gap-16 lg:gap-[48px] justify-between">
					<!-- Left Sticky Column -->
					<div class="w-full lg:max-w-[600px] flex flex-col items-start lg:sticky lg:top-[120px] self-start">
						<div class="ch-reveal px-4 py-2 bg-[#F2FAF7] border border-[#128F5E]/15 rounded-full flex items-center gap-2 mb-8">
							<svg class="w-4 h-4 text-[#128F5E]" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.1 6.3L20.4 10l-6.3 2.1L12 18.4l-2.1-6.3L3.6 10l6.3-1.7L12 2z"/></svg>
							<span class="text-[#128F5E] font-sans text-sm font-medium">Keunggulan</span>
						</div>

						<h2 class="ch-reveal-left text-[#052718] font-onest text-[32px] sm:text-[42px] md:text-[52px] font-semibold leading-[38px] sm:leading-[48px] md:leading-[58px] tracking-[-1.2px] md:tracking-[-1.8px] mb-4">
							Pastikan kepatuhan operasional bersama konsultan <i class="font-playfair text-[rgba(0,0,0,0.40)]">berpengalaman</i>
						</h2>

						<p class="ch-reveal-left text-[#052718] font-sans text-lg md:text-[20px] font-normal leading-[26px] md:leading-[30px] opacity-80 mb-12 max-w-[540px]" data-delay="120">
							Kami memadukan ketajaman sains lingkungan, penguasaan regulasi terbaru, dan manajemen proyek yang transparan.
						</p>

						<div class="ch-reveal flex flex-wrap gap-3" data-delay="220">
							<?php
							$tags = array( 'Tim Bersertifikat KTPA & ATPA', 'Mitra Lab Terakreditasi KAN', 'Terintegrasi AMDALNET & OSS', 'Pendampingan Sidang Penuh', 'Strategi PROPER & ESG' );
							foreach ( $tags as $tag ) :
								?>
								<span class="px-5 py-2.5 border border-[#052718]/10 rounded-full text-[#052718] font-sans text-[15px] md:text-[16px] font-normal hover:bg-[#F6FCFE] transition-colors cursor-default"><?php echo esc_html( $tag ); ?></span>
							<?php endforeach; ?>
						</div>
					</div>

					<!-- Right Scrollable 300vh Track -->
					<div id="ch-benefits-track" class="flex-1 lg:max-w-[578px] flex items-start pr-0 lg:h-[300vh] h-auto relative w-full">
						<div class="lg:sticky lg:top-[120px] lg:h-[800px] h-auto flex items-start w-full lg:overflow-hidden overflow-visible">
							<div class="hidden lg:block absolute top-0 left-0 w-full h-24 bg-gradient-to-b from-white via-white/95 to-transparent z-10 pointer-events-none"></div>

							<div class="hidden lg:flex flex-col items-center mr-10 xl:mr-12 relative w-[2px] bg-[#128F5E]/10 self-stretch">
								<div id="ch-benefits-progress" class="w-full bg-[#128F5E] absolute top-0 left-0 h-full origin-top" style="transform:scaleY(0);"></div>
							</div>

							<div id="ch-benefits-list" class="w-full lg:w-[514px] flex flex-col gap-10 md:gap-12 lg:gap-16 lg:pt-28 lg:pb-40 pt-0 pb-0 will-change-transform">
								<?php
								$benefits = array(
									array( 'Tenaga ahli bersertifikat resmi', 'Didukung Ketua & Anggota Tim Penyusun AMDAL (KTPA/ATPA) beregistrasi kompetensi.' ),
									array( 'Proses terukur & tepat waktu', 'Timeline kerja jelas dengan pemantauan progres di setiap tahapan kajian hingga izin terbit.' ),
									array( 'Solusi sesuai karakter sektor', 'Pendekatan teknis spesifik untuk manufaktur, energi, pertambangan, properti, hingga rumah sakit.' ),
									array( 'Efisiensi desain pengelolaan', 'Rekomendasi IPAL, pengendalian emisi, dan TPS B3 yang efektif secara teknis maupun biaya investasi.' ),
									array( 'Komunikasi & laporan transparan', 'Pembaruan berkala yang mudah dipahami oleh tim HSE, legal, maupun jajaran direksi.' ),
									array( 'Jaminan kerahasiaan data (NDA)', 'Seluruh dokumen proses produksi dan data internal perusahaan dilindungi perjanjian kerahasiaan ketat.' ),
									array( 'Jangkauan proyek seluruh Indonesia', 'Pengalaman menangani perizinan lingkungan tingkat kabupaten/kota, provinsi, hingga KLHK pusat.' ),
									array( 'Analisis spasial & pemodelan akurat', 'Didukung pemetaan WebGIS, drone fotogrametri, serta pemodelan dispersi udara & hidrologi.' ),
									array( 'Pembaruan regulasi proaktif', 'Selalu selaras dengan pembaruan PP 22/2021, Permen LHK terbaru, dan kebijakan OSS RBA.' ),
									array( 'Kemitraan jangka panjang', 'Pendampingan berlanjut pasca-izin terbit untuk RKL-RPL semesteran, audit lingkungan, dan PROPER.' ),
								);
								foreach ( $benefits as $b ) :
									?>
									<div class="flex gap-6">
										<div class="flex-shrink-0 w-10 h-10 bg-[#f8fafb] border border-[#128F5E]/10 rounded-lg flex items-center justify-center">
											<svg class="w-5 h-5 text-[#128F5E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
										</div>
										<div class="flex flex-col gap-1">
											<h3 class="text-[#052718] font-onest text-[20px] md:text-[24px] font-semibold leading-[26px] md:leading-[30px] tracking-[-0.6px] md:tracking-[-0.8px]"><?php echo esc_html( $b[0] ); ?></h3>
											<p class="text-[#052718] font-sans text-base md:text-[18px] font-normal leading-[24px] md:leading-[28px] opacity-80"><?php echo esc_html( $b[1] ); ?></p>
										</div>
									</div>
								<?php endforeach; ?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- ============================================================
	     SECTION 6: REKAM JEJAK & TESTIMONI
	     ============================================================ -->
	<div class="flex flex-col w-full">
		<section class="w-full bg-[#F6FCFE] py-16 lg:pt-32 lg:pb-16 overflow-hidden flex justify-center">
			<div class="w-full max-w-[1248px] px-6 lg:px-0 flex flex-col items-center">
				<div class="ch-reveal flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#E4F3EC] border border-[#042619]/[0.08]">
					<svg class="w-3.5 h-3.5 text-[#15813C]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l1.9 5.8a2 2 0 0 0 1.3 1.3L21 12l-5.8 1.9a2 2 0 0 0-1.3 1.3L12 21l-1.9-5.8a2 2 0 0 0-1.3-1.3L3 12l5.8-1.9a2 2 0 0 0 1.3-1.3L12 3z"/></svg>
					<span class="text-sm font-medium text-[#15813C]">Rekam Jejak</span>
				</div>

				<h2 data-char-reveal class="mt-6 sm:mt-8 w-full max-w-[970px] text-center font-onest text-[28px] sm:text-[36px] lg:text-[42px] font-semibold leading-[1.2] sm:leading-[44px] lg:leading-[50px] tracking-[-1px] sm:tracking-[-1.8px]">
					Mendampingi industri tumbuh selaras dengan regulasi lingkungan, mempercepat persetujuan teknis, dan membangun reputasi keberlanjutan bersama PT. Cipta Himayata.
				</h2>

				<div class="mt-12 sm:mt-16 lg:mt-20 flex flex-col sm:flex-row flex-wrap justify-center lg:justify-between items-center sm:items-start gap-10 sm:gap-x-6 lg:gap-[24px] w-full">
					<?php
					$m1 = absint( get_theme_mod( 'ch_metric_1_num', 350 ) );
					$m2 = absint( get_theme_mod( 'ch_metric_2_num', 99 ) );
					$m3 = absint( get_theme_mod( 'ch_metric_3_num', 120 ) );
					$metrics = array(
						array( $m1, 'Dok+', 'Dokumen Lingkungan Disetujui', 'Mencakup AMDAL, UKL-UPL, DELH/DPLH, Pertek, dan Rintek B3 di berbagai sektor industri.', 100 ),
						array( $m2, '%', 'Tingkat Kelulusan Sidang', 'Kajian berbasis data ilmiah akurat memastikan kelancaran evaluasi teknis bersama instansi terkait.', 200 ),
						array( $m3, 'Klien+', 'Mitra Korporasi & Kawasan', 'Dipercaya perusahaan nasional maupun multinasional di seluruh wilayah Indonesia.', 300 ),
					);
					foreach ( $metrics as $m ) :
						?>
						<div class="ch-reveal flex flex-col items-start w-full sm:w-[390px]" data-delay="<?php echo esc_attr( $m[4] ); ?>">
							<div class="flex flex-col items-start w-full sm:w-[310px] p-[20px_24px] gap-2.5 rounded-[24px] bg-white/60 backdrop-blur-md border border-white/40 shadow-[0_8px_32px_rgba(4,39,24,0.06)]">
								<div class="flex items-baseline gap-[3px]">
									<span class="text-[#042619] font-onest text-[50px] font-semibold leading-[56px] tracking-[-1.8px]" data-counter="<?php echo esc_attr( $m[0] ); ?>" data-suffix="">0</span>
									<span class="text-black/40 font-onest text-[36px] font-semibold leading-[44px] tracking-[-1.4px]"><?php echo esc_html( $m[1] ); ?></span>
								</div>
								<p class="text-[#042619] text-[18px] font-medium leading-[26px]"><?php echo esc_html( $m[2] ); ?></p>
							</div>
							<p class="mt-4 text-[#042619] text-[16px] font-normal leading-[24px] tracking-[-0.2px] opacity-80 pr-[16px]"><?php echo esc_html( $m[3] ); ?></p>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<!-- Testimonials Carousel -->
		<section class="w-full bg-[#F6FCFE] py-16 lg:pt-16 lg:pb-32 overflow-hidden flex justify-center">
			<div class="w-full max-w-[1440px] flex flex-col items-center overflow-hidden">
				<div class="w-full max-w-[1248px] px-6 lg:px-0 flex flex-col items-center text-center mb-14">
					<div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#128E5E]/[0.06] border border-[#128E5E]/10 mb-4">
						<svg class="w-3.5 h-3.5 text-[#128E5E]" viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
						<span class="text-[14px] font-medium text-[#128E5E] tracking-tight">Testimoni</span>
					</div>

					<h2 class="text-[#042619] font-onest text-[28px] sm:text-[36px] md:text-[50px] font-semibold leading-tight tracking-tight max-w-[740px] mb-4 lg:mb-5">
						Dipercaya pemimpin industri <i class="font-playfair text-[rgba(0,0,0,0.40)]">yang mengutamakan</i> kepatuhan lingkungan
					</h2>

					<p class="text-[#042619] opacity-80 text-[16px] md:text-[18px] leading-[24px] md:leading-[28px] max-w-[580px]">
						Bagaimana korporasi mempercepat persetujuan lingkungan dan memperkuat kinerja keberlanjutan bersama kami.
					</p>
				</div>

				<div id="ch-testi-viewport" class="relative w-full overflow-hidden">
					<div class="relative flex justify-start items-center min-h-[380px] md:min-h-[460px]">
						<div id="ch-testi-track" class="flex gap-6 items-center flex-nowrap will-change-transform"></div>
					</div>
					<div class="absolute inset-y-0 left-0 w-[60px] md:w-[160px] z-20 pointer-events-none bg-gradient-to-r from-[#F6FCFE] via-[#F6FCFE]/70 to-transparent"></div>
					<div class="absolute inset-y-0 right-0 w-[60px] md:w-[160px] z-20 pointer-events-none bg-gradient-to-l from-[#F6FCFE] via-[#F6FCFE]/70 to-transparent"></div>
				</div>

				<div class="w-full max-w-[1248px] flex items-center justify-center gap-3 mt-10">
					<button id="ch-testi-prev" type="button" aria-label="Sebelumnya" class="w-[48px] h-[48px] md:w-[60px] md:h-[60px] rounded-full border transition-all duration-300 flex items-center justify-center cursor-pointer border-[#042718]/[0.12] bg-white hover:bg-[#E4F3EC]">
						<svg class="w-5 h-5 md:w-6 md:h-6 text-[#042619]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
					</button>
					<button id="ch-testi-next" type="button" aria-label="Berikutnya" class="w-[48px] h-[48px] md:w-[60px] md:h-[60px] rounded-full transition-all duration-300 flex items-center justify-center cursor-pointer bg-[#042619] hover:bg-[#063b24] shadow-lg">
						<svg class="w-5 h-5 md:w-6 md:h-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
					</button>
				</div>
			</div>
		</section>
	</div>

	<!-- ============================================================
	     SECTION 7: SKEMA / PAKET LAYANAN KONSULTASI
	     ============================================================ -->
	<section id="pricing" class="w-full bg-[#fffffe] py-20 lg:py-32 overflow-hidden flex justify-center">
		<div class="w-full max-w-[1248px] lg:px-0 px-6 flex flex-col items-center">
			<div class="ch-reveal flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#E4F2ED] border border-[#042619]/[0.08]">
				<svg class="w-3.5 h-3.5 text-[#14813C]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l1.9 5.8a2 2 0 0 0 1.3 1.3L21 12l-5.8 1.9a2 2 0 0 0-1.3 1.3L12 21l-1.9-5.8a2 2 0 0 0-1.3-1.3L3 12l5.8-1.9a2 2 0 0 0 1.3-1.3L12 3z"/></svg>
				<span class="font-inter text-sm font-medium text-[#14813C]">Skema Layanan</span>
			</div>

			<h2 class="ch-reveal mt-6 w-full max-w-[820px] text-center text-[#042619] font-onest text-[34px] sm:text-[46px] lg:text-[60px] font-semibold leading-[1.1] tracking-[-1.8px] sm:tracking-[-2.6px]" data-delay="100">
				Pilih <span class="font-playfair italic font-medium text-black/40">skema</span> pendampingan sesuai skala bisnis Anda
			</h2>

			<p class="ch-reveal mt-5 w-full max-w-[620px] text-center font-inter text-[16px] sm:text-[18px] font-normal leading-[24px] sm:leading-[28px] text-[#042619] opacity-80" data-delay="180">
				Fleksibel untuk pengurusan dokumen proyek baru maupun pendampingan kepatuhan lingkungan tahunan.
			</p>

			<div class="ch-reveal mt-10 flex items-center p-1.5 bg-white border border-[#042619]/[0.08] rounded-full shadow-sm mb-14" data-delay="240">
				<button type="button" data-billing="project" class="px-6 sm:px-8 py-2 h-11 flex items-center justify-center rounded-full text-[15px] font-medium transition-all duration-300 cursor-pointer bg-[#042619] text-white shadow-md shadow-[#042619]/10">
					Proyek Satuan
				</button>
				<button type="button" data-billing="retainer" class="px-6 sm:px-8 py-2 h-11 flex items-center justify-center rounded-full text-[15px] font-medium transition-all duration-300 gap-2 cursor-pointer text-[#042619]/60 hover:text-[#042619]">
					Retainer Tahunan
					<span class="px-2 py-0.5 rounded-full bg-[#22C45E] text-[10px] text-white font-bold whitespace-nowrap">Hemat 20%</span>
				</button>
			</div>

			<div class="flex flex-col lg:flex-row gap-6 w-full justify-center items-stretch">
				<?php
				$plans = array(
					array(
						'name'          => 'Paket UKL-UPL & Pertek',
						'desc'          => 'Ideal untuk fasilitas usaha menengah & non-AMDAL',
						'price_project' => 'Rp 25jt',
						'price_retain'  => 'Rp 20jt',
						'note_project'  => 'Estimasi mulai dari • Sesuai skala KBLI',
						'note_retain'   => 'Per periode • Kontrak tahunan',
						'features'      => array( 'Penapisan KBLI & kesesuaian ruang', 'Penyusunan formulir UKL-UPL / DPLH', '1 Kajian Pertek atau Rintek TPS B3', 'Integrasi akun OSS RBA & AMDALNET', 'Pendampingan verifikasi teknis dinas' ),
					),
					array(
						'name'          => 'Paket AMDAL Terpadu',
						'desc'          => 'Solusi lengkap proyek strategis & wajib AMDAL',
						'price_project' => 'Rp 75jt',
						'price_retain'  => 'Rp 60jt',
						'note_project'  => 'Estimasi mulai dari • Tim KTPA & ATPA',
						'note_retain'   => 'Per periode • Termasuk monitoring',
						'features'      => array( 'Seluruh tahapan KA-ANDAL, ANDAL & RKL-RPL', 'Pengujian sampel Lab Terakreditasi KAN', 'Konsultasi publik & pengumuman media', 'Kajian Pertek Air Limbah / Emisi & Andalalin', 'Pendampingan penuh sidang komisi hingga SKKL' ),
					),
					array(
						'name'          => 'Paket Korporasi & ESG',
						'desc'          => 'Pendampingan kepatuhan tahunan, PROPER & GRI',
						'price_project' => 'Rp 120jt',
						'price_retain'  => 'Rp 96jt',
						'note_project'  => 'Program komprehensif • Multi-fasilitas',
						'note_retain'   => 'Per tahun • Prioritas tim ahli',
						'features'      => array( 'Pemantauan & uji lab RKL-RPL berkala', 'Pelaporan elektronik SIMPEL KLHK', 'Gap analysis & pendampingan PROPER Hijau/Emas', 'Inventarisasi emisi GRK (Scope 1, 2 & 3)', 'Penyusunan Laporan Keberlanjutan (GRI/OJK)' ),
					),
				);
				foreach ( $plans as $idx => $p ) :
					?>
					<div class="ch-pricing-card relative flex flex-col items-start w-full lg:w-[400px] p-[32px] rounded-[30px] border overflow-hidden cursor-pointer <?php echo ( 1 === $idx ) ? 'is-active' : ''; ?>">
						<div class="ch-card-video-wrap absolute inset-0 z-0">
							<video autoplay loop muted playsinline poster="<?php echo esc_url( $poster_url ); ?>" class="w-full h-full object-cover">
								<source src="<?php echo esc_url( $video_url ); ?>" type="video/mp4" />
							</video>
							<div class="absolute inset-0 bg-[#042619]/15 backdrop-blur-[2px]"></div>
						</div>

						<div class="relative z-10 w-full flex flex-col flex-1">
							<div class="flex flex-col gap-[6px]">
								<h3 class="text-[#042619] font-onest text-[25px] font-semibold leading-[32px] tracking-[-0.6px]"><?php echo esc_html( $p['name'] ); ?></h3>
								<p class="text-[#042619] font-inter text-[15px] leading-[22px] opacity-80"><?php echo esc_html( $p['desc'] ); ?></p>
							</div>

							<div class="ch-price-divider mt-[18px] border-t w-full transition-colors duration-300"></div>

							<div class="mt-[18px] flex flex-col">
								<span data-price-project="<?php echo esc_attr( $p['price_project'] ); ?>" data-price-retainer="<?php echo esc_attr( $p['price_retain'] ); ?>" class="text-[#042619] font-onest text-[48px] font-semibold leading-[56px] tracking-[-1.8px]"><?php echo esc_html( $p['price_project'] ); ?></span>
								<p data-price-note data-note-project="<?php echo esc_attr( $p['note_project'] ); ?>" data-note-retainer="<?php echo esc_attr( $p['note_retain'] ); ?>" class="mt-[10px] text-[#042619] font-inter text-[15px] leading-[22px] opacity-80"><?php echo esc_html( $p['note_project'] ); ?></p>
							</div>

							<a href="<?php echo $cta_href; ?>" target="_blank" rel="noopener" class="ch-price-cta ch-swap-btn mt-[24px] h-[54px] w-full justify-between rounded-full border">
								<span class="ch-swap-text font-inter text-[16px] font-medium">Konsultasi Skema Ini</span>
								<span class="ch-swap-icon w-10 h-10 rounded-full">
									<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
								</span>
							</a>

							<div class="mt-[26px] flex flex-col">
								<p class="ch-features-label font-inter text-[13px] font-medium uppercase tracking-wider transition-colors duration-300">CAKUPAN LAYANAN</p>
								<ul class="mt-[16px] flex flex-col gap-[12px]">
									<?php foreach ( $p['features'] as $feat ) : ?>
										<li class="flex items-start gap-3">
											<span class="ch-feature-check mt-0.5 flex items-center justify-center w-6 h-6 rounded-full shrink-0 transition-all duration-300">
												<svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
											</span>
											<span class="ch-feature-text font-inter text-[15.5px] leading-[24px] transition-colors duration-300"><?php echo esc_html( $feat ); ?></span>
										</li>
									<?php endforeach; ?>
								</ul>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- ============================================================
	     SECTION 8: EKOSISTEM REGULASI & STANDAR (HUB & SPOKE)
	     ============================================================ -->
	<section class="w-full bg-[#F4FAFB] py-16 md:py-[100px] overflow-hidden relative flex justify-center">
		<div class="w-full max-w-[1440px] px-6 lg:px-[96px]">
			<div class="w-full max-w-[1248px] mx-auto">
				<div class="flex flex-col items-center text-center mb-12 md:mb-[80px]">
					<div class="ch-reveal inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#128E5E]/5 border border-[#128E5E]/10 mb-6">
						<svg class="w-4 h-4 text-[#128E5E]" viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
						<span class="text-[#128E5E] text-[14px] font-medium font-sans">Ekosistem &amp; Standar</span>
					</div>

					<h2 class="ch-reveal text-[32px] sm:text-[40px] md:text-[52px] font-onest font-semibold text-[#042718] leading-[1.2] md:leading-[58px] tracking-tight md:tracking-[-1.8px] mb-5 max-w-3xl text-center" data-delay="100">
						Terintegrasi dengan sistem perizinan &amp; standar <span class="font-playfair italic text-[rgba(0,0,0,0.40)]">resmi</span>
					</h2>

					<p class="ch-reveal text-[15px] md:text-[18px] text-[#042718] leading-[1.6] md:leading-[28px] max-w-[640px] font-sans opacity-80 text-center" data-delay="180">
						Setiap kajian dan laporan disusun selaras dengan platform digital pemerintah serta standar manajemen lingkungan internasional.
					</p>
				</div>

				<!-- Visualization -->
				<div class="relative w-full max-w-[1240px] mx-auto min-h-[400px] lg:h-[368px] flex items-center justify-center">
					<!-- Desktop Animated SVG Bezier Lines -->
					<svg class="absolute inset-0 w-full h-full pointer-events-none hidden lg:block" viewBox="0 0 1240 368">
						<defs>
							<linearGradient id="ch-line-left" x1="0%" y1="0%" x2="100%" y2="0%">
								<stop offset="0%" stop-color="#128E5E" stop-opacity="0.06"/>
								<stop offset="100%" stop-color="#128E5E" stop-opacity="0.48"/>
							</linearGradient>
							<linearGradient id="ch-line-right" x1="100%" y1="0%" x2="0%" y2="0%">
								<stop offset="0%" stop-color="#128E5E" stop-opacity="0.06"/>
								<stop offset="100%" stop-color="#128E5E" stop-opacity="0.48"/>
							</linearGradient>
						</defs>
						<?php
						$card_ys = array( 40, 136, 232, 328 );
						$l_angles = array( 225, 195, 165, 135 );
						foreach ( $l_angles as $i => $deg ) :
							$rad = deg2rad( $deg );
							$sx  = round( 620 + 84 * cos( $rad ), 1 );
							$sy  = round( 184 + 84 * sin( $rad ), 1 );
							$cy  = $card_ys[ $i ];
							$d   = "M $sx $sy Q " . ( $sx - 150 ) . " $sy 280 $cy";
							?>
							<path d="<?php echo esc_attr( $d ); ?>" stroke="url(#ch-line-left)" fill="none" stroke-width="1.8" stroke-dasharray="4 4"/>
							<circle r="3.5" fill="#128E5E"><animateMotion dur="3.5s" repeatCount="indefinite" path="<?php echo esc_attr( $d ); ?>" begin="<?php echo esc_attr( $i * 0.4 ); ?>s"/></circle>
							<circle cx="<?php echo esc_attr( $sx ); ?>" cy="<?php echo esc_attr( $sy ); ?>" r="4.5" fill="#128E5E"/>
						<?php endforeach; ?>
						<?php
						$r_angles = array( -45, -15, 15, 45 );
						foreach ( $r_angles as $i => $deg ) :
							$rad = deg2rad( $deg );
							$sx  = round( 620 + 84 * cos( $rad ), 1 );
							$sy  = round( 184 + 84 * sin( $rad ), 1 );
							$cy  = $card_ys[ $i ];
							$d   = "M $sx $sy Q " . ( $sx + 150 ) . " $sy 960 $cy";
							?>
							<path d="<?php echo esc_attr( $d ); ?>" stroke="url(#ch-line-right)" fill="none" stroke-width="1.8" stroke-dasharray="4 4"/>
							<circle r="3.5" fill="#128E5E"><animateMotion dur="3.5s" repeatCount="indefinite" path="<?php echo esc_attr( $d ); ?>" begin="<?php echo esc_attr( $i * 0.4 + 0.2 ); ?>s"/></circle>
							<circle cx="<?php echo esc_attr( $sx ); ?>" cy="<?php echo esc_attr( $sy ); ?>" r="4.5" fill="#128E5E"/>
						<?php endforeach; ?>
					</svg>

					<div class="w-full flex flex-col lg:block relative z-10 lg:h-full">
						<!-- Left Column -->
						<div class="flex flex-wrap lg:block justify-center gap-4 lg:absolute lg:left-0 lg:top-0 lg:h-full lg:w-[280px] mb-8 lg:mb-0">
							<?php
							$left_int = array(
								array( 'AMDALNET', 'Sistem dokumen KLHK', 'integrations/01-amdalnet.svg', 0 ),
								array( 'OSS RBA', 'Perizinan berbasis risiko', 'integrations/02-oss-rba.svg', 96 ),
								array( 'SIMPEL KLHK', 'Pelaporan elektronik', 'integrations/03-simpel-klhk.svg', 192 ),
								array( 'PROPER KLHK', 'Peringkat kinerja perusahaan', 'integrations/04-proper.svg', 288 ),
							);
							foreach ( $left_int as $item ) :
								?>
								<div class="w-[240px] sm:w-[260px] lg:w-[280px] h-[72px] lg:h-[80px] bg-white rounded-[16px] lg:rounded-[20px] p-3 lg:p-[16px] flex items-center gap-3 lg:gap-4 shadow-[0_4px_20px_rgba(4,39,24,0.02)] hover:shadow-[0_12px_40px_rgba(4,39,24,0.06)] transition-all border border-black/[0.03] lg:absolute lg:left-0" style="top:<?php echo esc_attr( $item[3] ); ?>px;">
									<img src="<?php echo esc_url( ch_asset_url( $item[2] ) ); ?>" alt="<?php echo esc_attr( $item[0] ); ?>" class="w-[48px] h-[48px] object-contain shrink-0" />
									<div class="flex flex-col">
										<span class="text-[#042718] font-semibold text-[14px] lg:text-[16px] leading-tight"><?php echo esc_html( $item[0] ); ?></span>
										<span class="text-[#042718]/50 text-[12px] lg:text-[13px] font-sans mt-0.5"><?php echo esc_html( $item[1] ); ?></span>
									</div>
								</div>
							<?php endforeach; ?>
						</div>

						<!-- Center Hub -->
						<div class="flex items-center justify-center py-8 lg:py-0 lg:absolute lg:left-1/2 lg:top-1/2 lg:-translate-x-1/2 lg:-translate-y-1/2">
							<div class="relative w-[100px] lg:w-[124px] h-[100px] lg:h-[124px] flex items-center justify-center">
								<div class="ch-hub-pulse absolute inset-0 -m-8 lg:-m-[58px] rounded-full bg-[#E5F3EA]/70"></div>
								<div class="absolute inset-0 -m-4 lg:-m-[32px] rounded-full bg-white/50 backdrop-blur-[1px]"></div>
								<div class="w-full h-full rounded-full bg-white shadow-[0_12px_48px_rgba(19,142,95,0.14)] flex items-center justify-center relative z-10">
									<div class="w-[84px] lg:w-[104px] h-[84px] lg:h-[104px] rounded-full bg-[#FAFEFD] flex items-center justify-center">
										<img src="<?php echo esc_url( ch_asset_url( 'brand/logo-mark.svg' ) ); ?>" alt="PT. Cipta Himayata" class="w-[54px] lg:w-[68px] h-[54px] lg:h-[68px] object-contain" />
									</div>
								</div>
							</div>
						</div>

						<!-- Right Column -->
						<div class="flex flex-wrap lg:block justify-center gap-4 lg:absolute lg:right-0 lg:top-0 lg:h-full lg:w-[280px] mt-8 lg:mt-0">
							<?php
							$right_int = array(
								array( 'ISO 14001', 'Manajemen lingkungan', 'integrations/05-iso-14001.svg', 0 ),
								array( 'Lab Uji KAN', 'Pengujian air, udara & B3', 'integrations/06-lab-kan.svg', 96 ),
								array( 'WebGIS Spasial', 'Pemetaan tata ruang', 'integrations/07-webgis.svg', 192 ),
								array( 'SRN PPI & GRI', 'Karbon & sustainability', 'integrations/08-srn-esg.svg', 288 ),
							);
							foreach ( $right_int as $item ) :
								?>
								<div class="w-[240px] sm:w-[260px] lg:w-[280px] h-[72px] lg:h-[80px] bg-white rounded-[16px] lg:rounded-[20px] p-3 lg:p-[16px] flex items-center gap-3 lg:gap-4 shadow-[0_4px_20px_rgba(4,39,24,0.02)] hover:shadow-[0_12px_40px_rgba(4,39,24,0.06)] transition-all border border-black/[0.03] lg:absolute lg:right-0" style="top:<?php echo esc_attr( $item[3] ); ?>px;">
									<img src="<?php echo esc_url( ch_asset_url( $item[2] ) ); ?>" alt="<?php echo esc_attr( $item[0] ); ?>" class="w-[48px] h-[48px] object-contain shrink-0" />
									<div class="flex flex-col">
										<span class="text-[#042718] font-semibold text-[14px] lg:text-[16px] leading-tight"><?php echo esc_html( $item[0] ); ?></span>
										<span class="text-[#042718]/50 text-[12px] lg:text-[13px] font-sans mt-0.5"><?php echo esc_html( $item[1] ); ?></span>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				</div>

				<div class="flex flex-col items-center mt-12 md:mt-[76px] gap-6">
					<div class="inline-flex items-center gap-3 px-5 md:px-[24px] py-2.5 rounded-full border border-[#128E5E]/15 bg-white/70 shadow-[0_4px_24px_rgba(19,142,95,0.04)]">
						<svg class="w-5 h-5 text-[#128E5E] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
						<p class="text-[13px] md:text-[15px] font-sans">
							<span class="text-[#128E5E] font-semibold">Kerahasiaan data terjamin.</span>
							<span class="text-[#042718]/60">Seluruh dokumen teknis dilindungi NDA &amp; protokol keamanan ketat.</span>
						</p>
					</div>

					<p class="text-[13px] md:text-[15px] text-[#042718]/55 font-sans tracking-tight text-center px-4">
						Selaras dengan <span class="font-semibold text-[#128E5E]">PP 22/2021</span> dan melayani proyek di <span class="font-semibold text-[#128E5E]">38 provinsi</span> di seluruh Indonesia.
					</p>
				</div>
			</div>
		</div>
	</section>

	<!-- ============================================================
	     SECTION 9: ARTIKEL & WAWASAN REGULASI (DINAMIS DARI WP POSTS)
	     ============================================================ -->
	<section id="artikel" class="w-full bg-[#FEFEFE] py-16 md:py-[100px] flex justify-center">
		<div class="w-full max-w-[1440px] px-6 lg:px-[96px]">
			<div class="w-full max-w-[1248px] mx-auto">
				<div class="flex flex-col items-center text-center mb-12 md:mb-[76px]">
					<div class="ch-reveal inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-[#E5F2EA] border border-[#128F5E]/10 mb-6">
						<svg class="w-3.5 h-3.5 text-[#128F5E]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l1.9 5.8a2 2 0 0 0 1.3 1.3L21 12l-5.8 1.9a2 2 0 0 0-1.3 1.3L12 21l-1.9-5.8a2 2 0 0 0-1.3-1.3L3 12l5.8-1.9a2 2 0 0 0 1.3-1.3L12 3z"/></svg>
						<span class="text-[#128F5E] text-[13px] font-sans font-medium uppercase tracking-wider">Artikel Terbaru</span>
					</div>

					<h2 class="ch-reveal text-[32px] sm:text-[40px] md:text-[52px] font-onest font-semibold text-[#042619] leading-[1.1] md:leading-[58px] tracking-tight md:tracking-[-2px] mb-5 max-w-3xl" data-delay="100">
						Wawasan praktis untuk <span class="font-playfair italic text-[rgba(4,39,24,0.40)]">mengelola</span> kepatuhan lingkungan
					</h2>

					<p class="ch-reveal text-[15px] md:text-[18px] text-[#042619] leading-[1.6] md:leading-[28px] max-w-[620px] font-sans opacity-65" data-delay="180">
						Pelajari perkembangan regulasi KLHK, strategi persetujuan teknis, dan praktik keberlanjutan industri terbaru.
					</p>
				</div>

				<?php
				$recent_query = new WP_Query(
					array(
						'post_type'      => 'post',
						'post_status'    => 'publish',
						'posts_per_page' => 2,
						'ignore_sticky_posts' => 1,
					)
				);

				$blog_items = array();
				if ( $recent_query->have_posts() ) {
					while ( $recent_query->have_posts() ) {
						$recent_query->the_post();
						if ( 'hello-world' === get_post_field( 'post_name', get_the_ID() ) ) {
							continue;
						}
						$post_tags = get_the_tags();
						$tag_names = array();
						if ( $post_tags ) {
							foreach ( array_slice( $post_tags, 0, 3 ) as $pt ) {
								$tag_names[] = $pt->name;
							}
						} else {
							$cats = get_the_category();
							if ( $cats ) {
								$tag_names[] = $cats[0]->name;
							}
						}
						$thumb = has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'large' ) : ch_asset_url( count( $blog_items ) === 0 ? 'blog/blog-01-amdal-oss.png' : 'blog/blog-02-esg-proper.png' );
						$blog_items[] = array(
							'url'   => get_permalink(),
							'img'   => $thumb,
							'date'  => get_the_date( 'j M Y' ),
							'title' => get_the_title(),
							'desc'  => wp_trim_words( get_the_excerpt(), 22, '...' ),
							'tags'  => ! empty( $tag_names ) ? $tag_names : array( 'Regulasi', 'Lingkungan' ),
						);
					}
					wp_reset_postdata();
				}

				// Fallback default articles so a fresh WordPress install looks complete immediately
				if ( count( $blog_items ) < 2 ) {
					$fallbacks = array(
						array(
							'url'   => '#',
							'img'   => ch_asset_url( 'blog/blog-01-amdal-oss.png' ),
							'date'  => '18 Feb 2026',
							'title' => 'Panduan Lengkap Sinkronisasi Persetujuan Lingkungan di AMDALNET dan OSS RBA',
							'desc'  => 'Pelajari alur penapisan KBLI, syarat Persetujuan Teknis (Pertek), hingga strategi menghindari kendala verifikasi izin lingkungan.',
							'tags'  => array( 'Regulasi', 'AMDAL', 'OSS RBA' ),
						),
						array(
							'url'   => '#',
							'img'   => ch_asset_url( 'blog/blog-02-esg-proper.png' ),
							'date'  => '12 Mei 2026',
							'title' => 'Strategi Meraih Peringkat PROPER Hijau & Emas Melalui Efisiensi Energi dan Air',
							'desc'  => 'Langkah terukur menyusun dokumen ringkasan kinerja pengelolaan lingkungan (DRKPL), eco-inovasi, dan pemberdayaan masyarakat.',
							'tags'  => array( 'ESG', 'PROPER', 'Keberlanjutan' ),
						),
					);
					while ( count( $blog_items ) < 2 ) {
						$blog_items[] = $fallbacks[ count( $blog_items ) ];
					}
				}
				?>

				<div class="flex flex-col lg:flex-row gap-6 justify-center">
					<?php foreach ( $blog_items as $i => $article ) : $img_top = ( 0 === $i ); ?>
						<a href="<?php echo esc_url( $article['url'] ); ?>" class="ch-reveal group cursor-pointer flex flex-col items-start bg-white hover:bg-[#F6FDFF] rounded-[24px] overflow-hidden border border-[#042619]/10 shadow-[0_4px_24px_rgba(4,39,24,0.02)] hover:shadow-[0_20px_60px_rgba(4,39,24,0.08)] transition-all duration-500 w-full lg:w-[612px]" data-delay="<?php echo esc_attr( 150 + $i * 120 ); ?>">
							<?php if ( $img_top ) : ?>
								<div class="w-full h-[280px] md:h-[420px] overflow-hidden">
									<img src="<?php echo esc_url( $article['img'] ); ?>" alt="<?php echo esc_attr( $article['title'] ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" />
								</div>
							<?php endif; ?>

							<div class="flex flex-col p-6 md:p-[40px] gap-4 w-full self-stretch">
								<span class="text-[#042619] font-sans text-base md:text-[17px] leading-[26px] opacity-75"><?php echo esc_html( $article['date'] ); ?></span>
								<h3 class="text-[#042619] font-onest text-[24px] md:text-[32px] font-semibold leading-[1.15] md:leading-[38px] tracking-[-0.8px]"><?php echo esc_html( $article['title'] ); ?></h3>
								<p class="text-[#042619] font-sans text-base md:text-[17px] leading-[26px] opacity-80"><?php echo esc_html( $article['desc'] ); ?></p>
								<div class="flex flex-wrap gap-3 pt-1">
									<?php foreach ( $article['tags'] as $tg ) : ?>
										<span class="px-[10px] py-[3px] rounded-[6px] text-center font-sans text-[14px] font-medium leading-[20px] <?php echo esc_attr( ch_tag_style_class( $tg ) ); ?>"><?php echo esc_html( $tg ); ?></span>
									<?php endforeach; ?>
								</div>
							</div>

							<?php if ( ! $img_top ) : ?>
								<div class="w-full h-[280px] md:h-[420px] overflow-hidden mt-auto">
									<img src="<?php echo esc_url( $article['img'] ); ?>" alt="<?php echo esc_attr( $article['title'] ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" />
								</div>
							<?php endif; ?>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>

</main>

<?php get_footer(); ?>
