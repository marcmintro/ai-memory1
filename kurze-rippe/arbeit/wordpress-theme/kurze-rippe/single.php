<?php
/**
 * Einzelansicht (Kurse, Trainer, FAQ-Einträge aus den Plugins).
 *
 * @package kurze-rippe
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="top">
<?php while ( have_posts() ) : the_post(); ?>
	<?php if ( 'post' === get_post_type() ) : ?>
	<section class="page-head post-head"><div class="wrap"><a class="eyebrow" href="<?php echo esc_url( kr_news_url() ); ?>">Aktuelles</a><h1 style="margin-top:22px"><?php the_title(); ?></h1><time class="post-date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'j. F Y' ) ); ?></time></div></section>
	<article class="entry"><div class="wrap">
		<?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'large', array( 'class' => 'post-hero' ) ); } ?>
		<?php the_content(); ?>
		<p class="post-back"><a class="btn ghost" href="<?php echo esc_url( kr_news_url() ); ?>">Alle News</a> <a class="btn" href="<?php echo esc_url( home_url( '/#probetraining' ) ); ?>">14 Tage gratis testen</a></p>
	</div></article>
	<?php else : ?>
	<section class="page-head"><div class="wrap"><span class="eyebrow">Kurze Rippe Boxclub Köln</span><h1 style="margin-top:22px"><?php the_title(); ?></h1></div></section>
	<article class="entry"><div class="wrap"><?php the_content(); ?></div></article>
	<?php endif; ?>
<?php endwhile; ?>
</main>
<?php
get_footer();
