<?php
/**
 * Beitragsübersicht „Aktuelles“ und Rückfall-Vorlage.
 *
 * @package kurze-rippe
 */

defined( 'ABSPATH' ) || exit;
get_header();
$kr_is_news = is_home() || is_category() || is_tag() || is_date();
$kr_title   = is_home() ? get_the_title( (int) get_option( 'page_for_posts' ) ) : wp_strip_all_tags( get_the_archive_title() );
?>
<main id="top">
	<section class="page-head"><div class="wrap"><span class="eyebrow">Kurze Rippe Boxclub Köln</span><h1 style="margin-top:22px"><?php echo esc_html( $kr_title ? $kr_title : get_bloginfo( 'name' ) ); ?></h1>
	<?php if ( $kr_is_news ) : ?><p class="lead" style="margin-top:22px">Neuigkeiten aus beiden Clubs: Termine, Kämpfe, Trainingszeiten und alles, was gerade los ist.</p><?php endif; ?>
	</div></section>
	<?php if ( $kr_is_news ) : ?>
		<section class="news-list"><div class="wrap">
		<?php if ( have_posts() ) : ?>
			<div class="news-grid">
				<?php while ( have_posts() ) : the_post(); kr_news_card( get_the_ID() ); endwhile; ?>
			</div>
			<div class="news-pages"><?php the_posts_pagination( array( 'prev_text' => 'Neuer', 'next_text' => 'Älter' ) ); ?></div>
		<?php else : ?>
			<p class="plan-empty">Hier erscheinen bald die ersten News. Bis dahin: <a href="<?php echo esc_url( home_url( '/#kursplan' ) ); ?>">zum Kursplan</a>.</p>
		<?php endif; ?>
		</div></section>
	<?php else : ?>
	<article class="entry"><div class="wrap">
	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
		<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<?php the_excerpt(); ?>
	<?php endwhile; else : ?>
		<p>Hier ist nichts. <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Zur Startseite</a></p>
	<?php endif; ?>
	</div></article>
	<?php endif; ?>
</main>
<?php
get_footer();
