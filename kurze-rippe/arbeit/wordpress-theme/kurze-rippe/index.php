<?php
/**
 * Rückfall-Vorlage.
 *
 * @package kurze-rippe
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="top">
	<section class="page-head"><div class="wrap"><span class="eyebrow">Kurze Rippe Boxclub Köln</span><h1 style="margin-top:22px"><?php echo esc_html( wp_strip_all_tags( get_the_archive_title() ?: get_bloginfo( 'name' ) ) ); ?></h1></div></section>
	<article class="entry"><div class="wrap">
	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
		<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<?php the_excerpt(); ?>
	<?php endwhile; else : ?>
		<p>Hier ist nichts. <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Zur Startseite</a></p>
	<?php endif; ?>
	</div></article>
</main>
<?php
get_footer();
