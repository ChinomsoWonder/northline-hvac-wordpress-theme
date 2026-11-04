<?php
/**
 * Fallback template (posts, archives). The design has no blog, so this stays simple.
 */
get_header();
?>
<section class="bg-cream py-16 lg:py-24">
	<div class="container-x">
		<div class="mx-auto max-w-[760px]">
			<?php if ( have_posts() ) : ?>
				<?php if ( ! is_singular() ) : ?>
				<h1 class="h-section"><?php echo esc_html( wp_strip_all_tags( get_the_archive_title() ) ?: get_bloginfo( 'name' ) ); ?></h1>
				<?php endif; ?>
				<?php
				while ( have_posts() ) :
					the_post();
					if ( is_singular() ) :
						?>
				<h1 class="h-section"><?php the_title(); ?></h1>
				<div class="nl-prose mt-10"><?php the_content(); ?></div>
					<?php else : ?>
				<article class="border-b border-line py-8">
					<h2 class="font-display text-[28px] leading-tight" style="font-weight:400"><a href="<?php the_permalink(); ?>" class="hover:text-ember"><?php the_title(); ?></a></h2>
					<div class="mt-3 text-[15.5px] leading-relaxed text-muted"><?php the_excerpt(); ?></div>
				</article>
						<?php
					endif;
				endwhile;
				?>
			<?php else : ?>
				<h1 class="h-section"><?php esc_html_e( 'Nothing here yet.', 'northline' ); ?></h1>
			<?php endif; ?>
		</div>
	</div>
</section>
<?php
get_footer();
