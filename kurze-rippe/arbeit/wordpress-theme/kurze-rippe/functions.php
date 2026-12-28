<?php
/**
 * Kurze Rippe Theme.
 *
 * @package kurze-rippe
 */

defined( 'ABSPATH' ) || exit;

define( 'KR_VERSION', '1.0.5' );

require_once get_template_directory() . '/inc/content.php';

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
		add_theme_support( 'responsive-embeds' );
	}
);

/** Adresse eines Theme-Bilds. */
function kr_img( $file ) {
	return esc_url( get_template_directory_uri() . '/assets/img/' . $file );
}

/** Ziel eines Abschnitts der Startseite, auch von Unterseiten aus. */
function kr_anchor( $id ) {
	return is_front_page() ? '#' . $id : esc_url( home_url( '/#' . $id ) );
}

add_action(
	'wp_enqueue_scripts',
	function () {
		$uri = get_template_directory_uri() . '/assets';
		wp_enqueue_style( 'kr-fonts', $uri . '/css/fonts.css', array(), KR_VERSION );
		wp_enqueue_style( 'kr-main', $uri . '/css/main.css', array( 'kr-fonts' ), KR_VERSION );
		if ( is_front_page() ) {
			wp_enqueue_script( 'kr-gsap', $uri . '/js/gsap.min.js', array(), '3.12.5', true );
			wp_enqueue_script( 'kr-st', $uri . '/js/ScrollTrigger.min.js', array( 'kr-gsap' ), '3.12.5', true );
			wp_enqueue_script( 'kr-main', $uri . '/js/main.js', array( 'kr-st' ), KR_VERSION, true );
		} else {
			wp_enqueue_script( 'kr-main', $uri . '/js/main.js', array(), KR_VERSION, true );
		}
	}
);

add_action(
	'wp_head',
	function () {
		$dir = get_template_directory_uri() . '/assets/fonts/';
		foreach ( array( 'big-shoulders-stencil-display-1.woff2', 'inter-tight-2.woff2' ) as $f ) {
			echo '<link rel="preload" href="' . esc_url( $dir . $f ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
		}
		echo '<link rel="icon" href="' . kr_img( 'logo.png' ) . '">' . "\n";
	},
	1
);

/* ---------- Customizer: Kontakt und Preise, damit der Club sie selbst ändern kann ---------- */

function kr_defaults() {
	return array(
		'kr_phone'          => '0171 5286751',
		'kr_email'          => 'worthoff@t-online.de',
		'kr_instagram'      => 'https://www.instagram.com/kurze_rippe_boxclub/',
		'kr_facebook'       => 'https://www.facebook.com/KurzeRippe/',
		'kr_price_standard' => '49',
		'kr_price_kids'     => '25',
		'kr_price_note'     => '',
		'kr_company'        => 'Worthoff-boxing GmbH',
	);
}

function kr_opt( $key ) {
	$d = kr_defaults();
	return get_theme_mod( $key, $d[ $key ] ?? '' );
}

add_action(
	'customize_register',
	function ( $wp ) {
		$wp->add_section( 'kr_club', array( 'title' => 'Kurze Rippe: Kontakt & Preise', 'priority' => 30 ) );
		$fields = array(
			'kr_phone'          => 'Telefon / WhatsApp',
			'kr_email'          => 'E-Mail',
			'kr_instagram'      => 'Instagram-Link',
			'kr_facebook'       => 'Facebook-Link',
			'kr_price_standard' => 'Preis Standard (€/Monat)',
			'kr_price_kids'     => 'Preis Kids (€/Monat)',
			'kr_price_note'     => 'Hinweis unter den Preisen (optional)',
			'kr_company'        => 'Firmenname im Footer',
		);
		foreach ( $fields as $id => $label ) {
			$wp->add_setting( $id, array( 'default' => kr_defaults()[ $id ], 'sanitize_callback' => 'sanitize_text_field' ) );
			$wp->add_control( $id, array( 'label' => $label, 'section' => 'kr_club', 'type' => 'text' ) );
		}
	}
);

/* ---------- Strukturierte Daten: Verein, zwei Standorte, FAQ ---------- */

/** Öffnungszeiten je Standort aus dem Kursplan ableiten. */
function kr_opening_hours( $loc ) {
	$days = array( 'Montag' => 'Monday', 'Dienstag' => 'Tuesday', 'Mittwoch' => 'Wednesday', 'Donnerstag' => 'Thursday', 'Freitag' => 'Friday', 'Samstag' => 'Saturday' );
	$out  = array();
	foreach ( kr_plan()[ $loc ] as $day => $slots ) {
		$first = explode( '–', $slots[0][0] );
		$last  = explode( '–', end( $slots )[0] );
		$out[] = array(
			'@type'     => 'OpeningHoursSpecification',
			'dayOfWeek' => 'https://schema.org/' . $days[ $day ],
			'opens'     => trim( $first[0] ),
			'closes'    => trim( $last[1] ),
		);
	}
	return $out;
}

add_action(
	'wp_footer',
	function () {
		if ( ! is_front_page() ) {
			return;
		}
		$home  = home_url( '/' );
		$phone = '+49 ' . ltrim( preg_replace( '/\s+/', ' ', kr_opt( 'kr_phone' ) ), '0' );
		$graph = array(
			array(
				'@type'       => 'SportsClub',
				'@id'         => $home . '#club',
				'name'        => 'Kurze Rippe Boxclub',
				'alternateName' => array( 'Kurze Rippe', 'Kurze Rippe Boxclub Köln' ),
				'description' => 'Boxclub in Köln mit zwei Standorten. Boxtraining für Frauen und Männer, Anfänger, Fortgeschrittene, Wettkämpfer und Kinder. 14 Tage kostenloses Probetraining ohne Anmeldung.',
				'url'         => $home,
				'logo'        => kr_img( 'logo.png' ),
				'image'       => kr_img( 'hero.webp' ),
				'telephone'   => $phone,
				'email'       => kr_opt( 'kr_email' ),
				'sport'       => 'Boxen',
				'areaServed'  => 'Köln',
				'sameAs'      => array_values( array_filter( array( kr_opt( 'kr_instagram' ), kr_opt( 'kr_facebook' ) ) ) ),
				'subOrganization' => array( array( '@id' => $home . '#city' ), array( '@id' => $home . '#nord' ) ),
			),
		);
		foreach ( kr_locations() as $key => $l ) {
			$graph[] = array(
				'@type'                     => 'SportsActivityLocation',
				'@id'                       => $home . '#' . $key,
				'name'                      => $l['name'],
				'parentOrganization'        => array( '@id' => $home . '#club' ),
				'url'                       => $home . '#kontakt',
				'telephone'                 => $phone,
				'image'                     => kr_img( 'gym.webp' ),
				'priceRange'                => '€',
				'address'                   => array(
					'@type'           => 'PostalAddress',
					'streetAddress'   => $l['street'],
					'postalCode'      => $l['zip'],
					'addressLocality' => $l['city'],
					'addressCountry'  => 'DE',
				),
				'openingHoursSpecification' => kr_opening_hours( $key ),
			);
		}
		$faq = array();
		foreach ( kr_faqs() as $f ) {
			$faq[] = array( '@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $f[1] ) );
		}
		$graph[] = array( '@type' => 'FAQPage', '@id' => $home . '#faq', 'mainEntity' => $faq );
		echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
	}
);

/* Kein Emoji-Skript von wordpress.org nachladen. */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
