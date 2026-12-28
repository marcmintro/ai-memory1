<?php
/**
 * Seite nicht gefunden.
 *
 * @package kurze-rippe
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="top">
	<section class="page-head"><div class="wrap"><span class="eyebrow">Fehler 404</span><h1 style="margin-top:22px">Daneben&shy;gehauen</h1></div></section>
	<article class="entry"><div class="wrap"><p>Diese Seite gibt es nicht mehr. Vielleicht suchst du den <a href="<?php echo kr_anchor( 'kursplan' ); ?>">Kursplan</a> oder das <a href="<?php echo kr_anchor( 'probetraining' ); ?>">kostenlose Probetraining</a>.</p></div></article>
</main>
<?php
get_footer();
