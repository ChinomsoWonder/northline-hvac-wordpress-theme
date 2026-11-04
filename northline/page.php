<?php
/**
 * Free-form pages (privacy policy etc.), edited with the block editor.
 */
get_header();
while ( have_posts() ) :
	the_post();
	?>
<section class="bg-cream py-16 lg:py-24">
	<div class="container-x">
		<div class="mx-auto max-w-[760px]">
			<h1 class="h-section"><?php the_title(); ?></h1>
			<div class="nl-prose mt-10"><?php the_content(); ?></div>
		</div>
	</div>
</section>
	<?php
endwhile;
get_footer();
