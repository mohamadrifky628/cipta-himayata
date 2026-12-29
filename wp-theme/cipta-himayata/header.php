<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<link rel="icon" type="image/svg+xml" href="<?php echo esc_url( ch_asset_url( 'brand/logo-mark.svg' ) ); ?>" />
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-[#FFFFFE] text-[#042619]' ); ?>>
<?php wp_body_open(); ?>

<?php if ( ! is_front_page() ) : ?>
<header class="w-full bg-white/90 backdrop-blur-md border-b border-[#042619]/[0.08] sticky top-0 z-50">
	<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center gap-2 hover:opacity-80 transition-opacity">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<img src="<?php echo esc_url( ch_asset_url( 'brand/logo-full.svg' ) ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="h-7 lg:h-8 w-auto" />
			<?php endif; ?>
		</a>

		<ul class="hidden lg:flex items-center gap-8">
			<li><a href="<?php echo esc_url( home_url( '/#beranda' ) ); ?>" class="font-inter text-base leading-6 tracking-[-0.3px] text-[#042619] opacity-80 hover:opacity-100 hover:font-bold transition-all">Beranda</a></li>
			<li><a href="<?php echo esc_url( home_url( '/#layanan' ) ); ?>" class="font-inter text-base leading-6 tracking-[-0.3px] text-[#042619] opacity-80 hover:opacity-100 hover:font-bold transition-all">Layanan</a></li>
			<li><a href="<?php echo esc_url( home_url( '/#alur-kerja' ) ); ?>" class="font-inter text-base leading-6 tracking-[-0.3px] text-[#042619] opacity-80 hover:opacity-100 hover:font-bold transition-all">Alur Kerja</a></li>
			<li><a href="<?php echo esc_url( home_url( '/#keunggulan' ) ); ?>" class="font-inter text-base leading-6 tracking-[-0.3px] text-[#042619] opacity-80 hover:opacity-100 hover:font-bold transition-all">Keunggulan</a></li>
			<li><a href="<?php echo esc_url( home_url( '/#pricing' ) ); ?>" class="font-inter text-base leading-6 tracking-[-0.3px] text-[#042619] opacity-80 hover:opacity-100 hover:font-bold transition-all">Paket</a></li>
			<li><a href="<?php echo esc_url( home_url( '/#artikel' ) ); ?>" class="font-inter text-base leading-6 tracking-[-0.3px] text-[#042619] font-bold">Artikel</a></li>
		</ul>

		<div class="flex items-center gap-4">
			<a href="<?php echo ch_cta_url(); ?>" class="hidden sm:inline-flex ch-swap-btn ch-swap-btn-sm rounded-full bg-[#042619] text-white h-11">
				<span class="ch-swap-text font-inter text-sm font-medium">Konsultasi Gratis</span>
				<span class="ch-swap-icon w-8 h-8 rounded-full bg-white text-[#042619]">
					<svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
				</span>
			</a>
			<button id="ch-mobile-open" type="button" aria-label="Buka Menu" class="lg:hidden p-2 text-[#042619] bg-[#042619]/5 rounded-full">
				<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
			</button>
		</div>
	</div>
</header>

<!-- Mobile Drawer -->
<div id="ch-mobile-drawer" class="fixed inset-0 z-[100] lg:hidden bg-white px-6 py-8 flex flex-col gap-8">
	<div class="flex items-center justify-between">
		<img src="<?php echo esc_url( ch_asset_url( 'brand/logo-full.svg' ) ); ?>" alt="PT. Cipta Himayata" class="h-8 w-auto" />
		<button id="ch-mobile-close" type="button" aria-label="Tutup Menu" class="p-2 text-[#042619] bg-[#042619]/5 rounded-full">
			<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
		</button>
	</div>
	<ul class="flex flex-col gap-6">
		<li><a href="<?php echo esc_url( home_url( '/#beranda' ) ); ?>" class="font-inter text-2xl font-semibold text-[#042619]">Beranda</a></li>
		<li><a href="<?php echo esc_url( home_url( '/#layanan' ) ); ?>" class="font-inter text-2xl font-semibold text-[#042619]">Layanan</a></li>
		<li><a href="<?php echo esc_url( home_url( '/#alur-kerja' ) ); ?>" class="font-inter text-2xl font-semibold text-[#042619]">Alur Kerja</a></li>
		<li><a href="<?php echo esc_url( home_url( '/#keunggulan' ) ); ?>" class="font-inter text-2xl font-semibold text-[#042619]">Keunggulan</a></li>
		<li><a href="<?php echo esc_url( home_url( '/#pricing' ) ); ?>" class="font-inter text-2xl font-semibold text-[#042619]">Paket</a></li>
		<li><a href="<?php echo esc_url( home_url( '/#artikel' ) ); ?>" class="font-inter text-2xl font-semibold text-[#042619]">Artikel</a></li>
	</ul>
	<div class="mt-auto">
		<a href="<?php echo ch_cta_url(); ?>" class="block text-center w-full py-4 rounded-full bg-[#042619] text-white font-inter font-medium text-lg">Konsultasi Gratis</a>
	</div>
</div>
<?php endif; ?>
