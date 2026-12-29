<?php get_header(); ?>

<main class="w-full bg-[#FEFEFE] py-16 md:py-24">
	<div class="max-w-[1248px] mx-auto px-6">
		<div class="text-center mb-14">
			<span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-[#E5F2EA] border border-[#128F5E]/10 mb-5 text-[#128F5E] text-[13px] font-medium uppercase tracking-wider">Artikel &amp; Wawasan</span>
			<h1 class="font-onest text-[36px] md:text-[52px] font-semibold text-[#042619] leading-tight tracking-[-1.6px]">
				Pembaruan Regulasi &amp; <span class="font-playfair italic text-black/40">Keberlanjutan</span>
			</h1>
		</div>

		<?php if ( have_posts() ) : ?>
			<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
				<?php while ( have_posts() ) : the_post(); ?>
					<a href="<?php the_permalink(); ?>" class="group flex flex-col bg-white hover:bg-[#F6FDFF] rounded-[24px] overflow-hidden border border-[#042619]/10 shadow-[0_4px_24px_rgba(4,39,24,0.02)] hover:shadow-[0_20px_60px_rgba(4,39,24,0.08)] transition-all duration-500">
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="w-full h-[260px] md:h-[320px] overflow-hidden">
								<?php the_post_thumbnail( 'large', array( 'class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-700' ) ); ?>
							</div>
						<?php endif; ?>
						<div class="flex flex-col p-6 md:p-8 gap-3">
							<span class="text-sm text-[#042619]/65"><?php echo esc_html( get_the_date( 'j M Y' ) ); ?></span>
							<h2 class="font-onest text-[24px] md:text-[28px] font-semibold text-[#042619] leading-snug tracking-[-0.6px]"><?php the_title(); ?></h2>
							<p class="font-sans text-base text-[#042619]/75 leading-relaxed"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
						</div>
					</a>
				<?php endwhile; ?>
			</div>

			<div class="mt-12 flex justify-center">
				<?php the_posts_pagination( array( 'mid_size' => 2 ) ); ?>
			</div>
		<?php else : ?>
			<p class="text-center text-[#042619]/70">Belum ada artikel yang dipublikasikan.</p>
		<?php endif; ?>
	</div>
</main>

<?php get_footer(); ?>
