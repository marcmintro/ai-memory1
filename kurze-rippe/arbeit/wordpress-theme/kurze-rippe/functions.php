<?php
/**
 * Kurze Rippe Theme.
 *
 * @package kurze-rippe
 */

defined( 'ABSPATH' ) || exit;

define( 'KR_VERSION', '1.0.7' );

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

/*
 * Umleitungen alter Seiten und eigene llms.txt.
 * Steht in functions.php, weil der Theme-Editor keine neuen Dateien anlegen kann.
 */

/** Alte Seiten-Pfade => Ziel auf der Startseite. */
function kr_redirect_map() {
	return array(
		'kursplan'                => '/#kursplan',
		'kursplan-2'              => '/#kursplan',
		'kursplan-maybachstr-171' => '/#kursplan',
		'boxen'                   => '/#probetraining',
		'newsletter'              => '/',
	);
}

/** Aktueller Pfad ohne Schrägstriche, z. B. "kursplan" oder "classes/boxtraining". */
function kr_request_path() {
	$uri = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '';
	return trim( (string) wp_parse_url( $uri, PHP_URL_PATH ), '/' );
}

add_action(
	'template_redirect',
	function () {
		if ( is_admin() || is_customize_preview() ) {
			return;
		}
		$path = kr_request_path();
		if ( '' === $path ) {
			return;
		}
		if ( 'llms.txt' === $path ) {
			kr_send_llms_txt();
		}
		$map = kr_redirect_map();
		$to  = isset( $map[ $path ] ) ? $map[ $path ] : '';
		// Kurs- und Kursplan-Seiten des alten Timetable-Plugins.
		if ( ! $to && preg_match( '#^(classes|timetable)(/|$)#', $path ) ) {
			$to = '/#kurse';
		}
		if ( $to ) {
			wp_safe_redirect( home_url( $to ), 301, 'Kurze Rippe' );
			exit;
		}
	},
	1
);

// Umgeleitete Seiten gehören nicht mehr in die Yoast-Sitemap.
add_filter(
	'wpseo_exclude_from_sitemap_by_post_ids',
	function ( $ids ) {
		foreach ( array_keys( kr_redirect_map() ) as $slug ) {
			$page = get_page_by_path( $slug );
			if ( $page ) {
				$ids[] = (int) $page->ID;
			}
		}
		return $ids;
	}
);

/**
 * llms.txt: kurze, sachliche Zusammenfassung für KI-Suchen (ChatGPT,
 * Perplexity, Claude). Wird aus denselben Daten wie die Startseite gebaut,
 * damit Kursplan und Preise nicht auseinanderlaufen.
 */
function kr_llms_txt() {
	$home  = home_url( '/' );
	$locs  = kr_locations();
	$names = array(
		'city' => 'Boxclub Barbarossaplatz',
		'nord' => 'Boxclub Ebertplatz',
	);
	$out   = array();
	$out[] = '# Kurze Rippe Boxclub Köln';
	$out[] = '';
	$out[] = '> Boxclub in Köln mit zwei Standorten (Weyerstraße 57 am Barbarossaplatz und Maybachstraße 171 am Ebertplatz). Boxtraining für Anfänger, Fortgeschrittene, Wettkämpfer und Kinder, Frauen und Männer trainieren gemeinsam. 14 Tage kostenlos testen, ohne Anmeldung.';
	$out[] = '';
	$out[] = 'Kölns Kultboxclub mit Old-School-Vibe, betrieben von der ' . kr_opt( 'kr_company' ) . '. Trainiert wird meist in Gruppen von 90 Minuten mit Trainer, Montag bis Samstag. Die Trainer sind ehemalige und aktive Wettkampfboxer.';
	$out[] = '';
	$out[] = '## Wichtigste Fakten';
	$out[] = '- Probetraining: 14 Tage kostenlos und unverbindlich, einfach zu den Trainingszeiten vorbeikommen. Handschuhe und Bandagen werden gestellt.';
	$out[] = '- Mitgliedschaft: ' . kr_opt( 'kr_price_standard' ) . ' € im Monat für alle Kurse an beiden Standorten, Kinder ' . kr_opt( 'kr_price_kids' ) . ' € im Monat. Keine Anmeldegebühr.';
	$out[] = '- Anfänger: eigene Anfängergruppe mittwochs 19:00 und samstags 13:30 am Barbarossaplatz, Einstieg in Open-Level-Gruppen ist auch möglich.';
	$out[] = '- Kinder: Kindertraining für ca. 6 bis 12 Jahre, dienstags 17:00 am Barbarossaplatz.';
	$out[] = '- Frauen: Frauen und Männer trainieren gemeinsam, in den meisten Gruppen sind mehrere Frauen dabei. Es gibt keinen eigenen Frauenkurs.';
	$out[] = '- Sparring ist freiwillig.';
	$out[] = '- Kontakt: Telefon/WhatsApp ' . kr_opt( 'kr_phone' ) . ', E-Mail ' . kr_opt( 'kr_email' ) . '.';
	$out[] = '';
	$out[] = '## Standorte';
	foreach ( $locs as $key => $loc ) {
		$out[] = '- ' . $names[ $key ] . ': ' . $loc['street'] . ', ' . $loc['zip'] . ' ' . $loc['city'] . '. ' . $loc['note'];
	}
	$out[] = '';
	$out[] = '## Kursplan (Stand ' . kr_plan_stand() . ')';
	foreach ( kr_plan() as $key => $days ) {
		$out[] = '';
		$out[] = '### ' . $names[ $key ];
		foreach ( $days as $day => $slots ) {
			$parts = array();
			foreach ( $slots as $s ) {
				$parts[] = $s[0] . ' ' . $s[1] . ', Trainer ' . $s[2];
			}
			$out[] = '- ' . $day . ': ' . implode( '; ', $parts );
		}
	}
	$out[] = '';
	$out[] = '## Trainer';
	foreach ( kr_coaches() as $c ) {
		if ( 'Profil folgt.' === $c[3] || 0 === strpos( $c[3], 'Profil und Foto' ) ) {
			continue;
		}
		$out[] = '- ' . $c[0] . ' (' . $c[2] . '): ' . $c[3];
	}
	$out[] = '';
	$out[] = '## Häufige Fragen';
	foreach ( kr_faqs() as $f ) {
		$out[] = '- ' . $f[0] . ' ' . $f[1];
	}
	$out[] = '';
	$out[] = '## Seiten';
	$out[] = '- [Startseite mit Kursen, Preisen, Kursplan und Trainern](' . $home . ')';
	foreach ( array(
		'aktuelles'      => 'Aktuelles aus dem Club',
		'mitgliedschaft' => 'Mitgliedschaft und Kündigung',
		'trainer-2'      => 'Trainerteam',
		'faqs'           => 'Alle FAQ',
		'projekte'       => 'Gym mieten für Drehs und Events',
		'kontakt'        => 'Kontakt',
		'impressum'      => 'Impressum',
	) as $slug => $label ) {
		$page = get_page_by_path( $slug );
		if ( $page && 'publish' === $page->post_status ) {
			$out[] = '- [' . $label . '](' . get_permalink( $page ) . ')';
		}
	}
	$out[] = '- [Instagram](' . kr_opt( 'kr_instagram' ) . ')';
	return implode( "\n", $out ) . "\n";
}

/** Liefert die llms.txt aus und beendet die Anfrage. */
function kr_send_llms_txt() {
	status_header( 200 );
	header( 'Content-Type: text/plain; charset=utf-8' );
	header( 'X-Robots-Tag: noindex' );
	header( 'Cache-Control: public, max-age=3600' );
	echo kr_llms_txt(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- reiner Text.
	exit;
}

/*
 * Aktuelles (Blog): Beitragsseite und News-Karten.
 */

/** Adresse der Beitragsseite „Aktuelles“. */
function kr_news_url() {
	$id = (int) get_option( 'page_for_posts' );
	return $id ? get_permalink( $id ) : home_url( '/aktuelles/' );
}

/** Eine News-Karte für Startseite und Übersicht. */
function kr_news_card( $post ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return;
	}
	$excerpt = has_excerpt( $post ) ? get_the_excerpt( $post ) : wp_trim_words( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ), 22, ' …' );
	?>
	<a class="news-card" href="<?php echo esc_url( get_permalink( $post ) ); ?>">
		<?php if ( has_post_thumbnail( $post ) ) : ?>
			<?php echo get_the_post_thumbnail( $post, 'medium_large', array( 'loading' => 'lazy', 'alt' => '' ) ); ?>
		<?php endif; ?>
		<span class="nb">
			<time datetime="<?php echo esc_attr( get_the_date( 'c', $post ) ); ?>"><?php echo esc_html( get_the_date( 'j. F Y', $post ) ); ?></time>
			<span class="nt"><?php echo esc_html( get_the_title( $post ) ); ?></span>
			<span class="nx"><?php echo esc_html( $excerpt ); ?></span>
			<span class="more">Weiterlesen</span>
		</span>
	</a>
	<?php
}
