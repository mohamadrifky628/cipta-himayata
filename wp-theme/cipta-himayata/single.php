<?php get_header(); ?>

<main class="w-full bg-[#FEFEFE] py-14 md:py-24">
	<div class="max-w-[920px] mx-auto px-6">
		<?php while ( have_posts() ) : the_post(); ?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<div class="mb-6 flex flex-wrap items-center gap-3">
					<a href="<?php echo esc_url( home_url( '/#artikel' ) ); ?>" class="text-sm font-medium text-[#128F5E] hover:underline">&larr; Kembali ke Artikel</a>
					<span class="text-[#042619]/30">•</span>
					<span class="text-sm text-[#042619]/65"><?php echo esc_html( get_the_date( 'j F Y' ) ); ?></span>
				</div>

				<h1 class="font-onest text-[32px] sm:text-[42px] md:text-[48px] font-semibold leading-[1.15] tracking-[-1.2px] text-[#042619] mb-6">
					<?php the_title(); ?>
				</h1>

				<?php
				$tags = get_the_tags();
				if ( $tags ) :
					?>
					<div class="flex flex-wrap gap-2 mb-8">
						<?php foreach ( $tags as $t ) : ?>
							<span class="px-[10px] py-[3px] rounded-[6px] font-sans text-[13px] font-medium <?php echo esc_attr( ch_tag_style_class( $t->name ) ); ?>">
								<?php echo esc_html( $t->name ); ?>
							</span>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<?php if ( has_post_thumbnail() ) : ?>
					<div class="w-full rounded-[24px] overflow-hidden mb-10 border border-[#042619]/10 shadow-sm">
						<?php the_post_thumbnail( 'large', array( 'class' => 'w-full h-auto object-cover' ) ); ?>
					</div>
				<?php endif; ?>

				<div class="ch-prose">
					<?php the_content(); ?>
				</div>

				<!-- Consultation Banner -->
				<div class="mt-14 p-8 rounded-[24px] bg-[#F2FAF7] border border-[#128F5E]/15 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
					<div>
						<h3 class="font-onest text-xl font-semibold text-[#042619] mb-1">Butuh pendampingan dokumen lingkungan?</h3>
						<p class="font-sans text-sm text-[#042619]/75">Tim bersertifikat KTPA &amp; ATPA PT. Cipta Himayata siap membantu proyek Anda.</p>
					</div>
					<a href="<?php echo ch_cta_url(); ?>" target="_blank" rel="noopener" class="ch-swap-btn h-12 rounded-full bg-[#042619] text-white shrink-0">
						<span class="ch-swap-text text-sm font-medium">Konsultasi Gratis</span>
						<span class="ch-swap-icon w-8 h-8 rounded-full bg-white text-[#042619]">
							<svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
						</span>
					</a>
				</div>
			</article>
		<?php endwhile; ?>
	</div>
</main>

<?php get_footer(); ?>
