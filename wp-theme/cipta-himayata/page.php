<?php get_header(); ?>

<main class="w-full bg-[#FEFEFE] py-14 md:py-24">
	<div class="max-w-[960px] mx-auto px-6">
		<?php while ( have_posts() ) : the_post(); ?>
			<article id="page-<?php the_ID(); ?>" <?php post_class(); ?>>
				<h1 class="font-onest text-[34px] sm:text-[44px] font-semibold leading-[1.15] tracking-[-1.2px] text-[#042619] mb-8">
					<?php the_title(); ?>
				</h1>
				<div class="ch-prose">
					<?php the_content(); ?>
				</div>
			</article>
		<?php endwhile; ?>
	</div>
</main>

<?php get_footer(); ?>
