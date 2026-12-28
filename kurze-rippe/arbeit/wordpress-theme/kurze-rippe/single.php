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
	<section class="page-head"><div class="wrap"><span class="eyebrow">Kurze Rippe Boxclub Köln</span><h1 style="margin-top:22px"><?php the_title(); ?></h1></div></section>
	<article class="entry"><div class="wrap"><?php the_content(); ?></div></article>
<?php endwhile; ?>
</main>
<?php
get_footer();
