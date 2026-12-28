<?php
/**
 * Kopf mit Navigation.
 *
 * @package kurze-rippe
 */

defined( 'ABSPATH' ) || exit;
$nav = array(
	'kurse'      => 'Kurse',
	'preise'     => 'Preise',
	'kursplan'   => 'Kursplan',
	'trainer'    => 'Trainer',
	'gym-mieten' => 'Gym mieten',
	'kontakt'    => 'Kontakt',
);
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#top">Zum Inhalt springen</a>
<header class="nav<?php echo is_front_page() ? '' : ' solid'; ?>" id="nav">
	<div class="wrap">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Kurze Rippe Boxclub, Startseite">
			<img src="<?php echo kr_img( 'logo.png' ); ?>" alt="" width="58" height="42">
			<span>Kurze Rippe</span>
		</a>
		<nav aria-label="Hauptnavigation">
			<ul>
				<?php foreach ( $nav as $id => $label ) : ?>
					<li><a href="<?php echo kr_anchor( $id ); ?>"><?php echo esc_html( $label ); ?></a></li>
				<?php endforeach; ?>
				<li><a href="<?php echo esc_url( kr_news_url() ); ?>">Aktuelles</a></li>
			</ul>
		</nav>
		<a class="btn" href="<?php echo kr_anchor( 'probetraining' ); ?>">Probetraining</a>
		<button class="menu-btn" id="menuBtn" aria-expanded="false" aria-controls="sheet">Menü <i><b></b><b></b></i></button>
	</div>
</header>
<div class="sheet" id="sheet">
	<?php foreach ( $nav as $id => $label ) : ?>
		<a href="<?php echo kr_anchor( $id ); ?>"><?php echo esc_html( $label ); ?></a>
	<?php endforeach; ?>
	<a href="<?php echo esc_url( kr_news_url() ); ?>">Aktuelles</a>
	<a class="btn" href="<?php echo kr_anchor( 'probetraining' ); ?>">14 Tage gratis testen</a>
</div>
