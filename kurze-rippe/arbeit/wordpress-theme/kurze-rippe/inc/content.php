<?php
/**
 * Inhalte der Startseite.
 *
 * Quellen: Briefing der Geschäftsführerin (13.11.2026), kurze-rippe.de
 * (Kursplan, Trainer, FAQ, Stand November 2026). Bei Änderungen hier pflegen.
 *
 * @package kurze-rippe
 */

defined( 'ABSPATH' ) || exit;

/** Stand des Kursplans, wird auf der Seite angezeigt. */
function kr_plan_stand() {
	return 'November 2026';
}

/**
 * Kursplan je Standort: Tag => Liste aus [Zeit, Kurs, Trainer, Art].
 * Art: '' (alle Level), 'beg' (Anfänger), 'adv' (Advanced), 'kid' (Kinder).
 */
function kr_plan() {
	return array(
		'city' => array(
			'Montag'     => array( array( '17:00–18:30', 'Boxtraining alle Level', 'Marc', '' ), array( '18:30–20:00', 'Boxtraining alle Level', 'Marc', '' ), array( '20:00–21:30', 'Boxtraining alle Level', 'Sebastian', '' ) ),
			'Dienstag'   => array( array( '15:30–17:00', 'Boxtraining alle Level', 'Rene', '' ), array( '17:00–18:00', 'Kids, ca. 6–12 Jahre', 'Rene', 'kid' ), array( '18:00–19:30', 'Boxtraining alle Level', 'Rene', '' ), array( '19:30–21:00', 'Boxtraining alle Level', 'Rene', '' ) ),
			'Mittwoch'   => array( array( '16:00–17:30', 'Boxtraining alle Level', 'Sebastian', '' ), array( '17:30–19:00', 'Boxtraining alle Level', 'Sebastian', '' ), array( '19:00–20:30', 'Anfänger only', 'Sebastian', 'beg' ) ),
			'Donnerstag' => array( array( '17:30–19:00', 'Boxtraining alle Level', 'Alex', '' ), array( '19:00–20:30', 'Boxtraining alle Level', 'Alex', '' ) ),
			'Freitag'    => array( array( '16:30–18:00', 'Boxtraining alle Level', 'Eike', '' ), array( '18:00–19:30', 'Sparring / Advanced', 'Eike', 'adv' ) ),
			'Samstag'    => array( array( '11:30–13:00', 'Boxtraining Advanced', 'Eike', 'adv' ), array( '13:30–15:00', 'Anfänger only', 'Sebastian', 'beg' ), array( '15:00–16:30', 'Boxtraining alle Level', 'Sebastian', '' ) ),
		),
		'nord' => array(
			'Montag'     => array( array( '18:00–19:30', 'Boxtraining alle Level', 'Fatih (Vertretung Eike)', '' ), array( '19:30–21:00', 'Boxtraining alle Level', 'Fatih (Vertretung Eike)', '' ) ),
			'Dienstag'   => array( array( '17:00–18:30', 'Boxtraining alle Level', 'Eike', '' ), array( '18:30–20:00', 'Boxtraining Advanced', 'Eike', 'adv' ) ),
			'Mittwoch'   => array( array( '18:00–19:30', 'Boxtraining alle Level', 'Alex', '' ), array( '19:30–21:00', 'Boxtraining alle Level', 'Alex', '' ) ),
			'Donnerstag' => array( array( '10:00–11:30', 'Boxtraining alle Level', 'Moris', '' ), array( '17:30–19:00', 'Boxtraining alle Level', 'Moris', '' ), array( '19:00–20:30', 'Boxtraining alle Level', 'Moris', '' ) ),
			'Freitag'    => array( array( '17:00–18:30', 'Boxtraining alle Level', 'Lukas', '' ) ),
			'Samstag'    => array( array( '11:00–12:30', 'Fitnessboxen alle Level', 'Bilal', '' ) ),
		),
	);
}

/** Trainer: [Name, Bild-Kürzel oder '', Titel, Text]. */
function kr_coaches() {
	return array(
		array( 'Rene', 'rene', 'Dienstältester Trainer', 'Ex Mittelrhein- und Westdeutscher Meister, Ligaboxer. Spezialisiert auf Jugendarbeit, Schulprojekte und Gewaltprävention.' ),
		array( 'Alex', 'alex', 'WM-Teilnehmer 2016 & 2019', 'Über 130 Amateurkämpfe, ukrainischer Meister, Bronze bei der Deutschen Meisterschaft 2022.' ),
		array( 'Marc', 'marc', 'WBF International Champion', 'Aktiver Profiboxer im Supermittelgewicht, Mittelrheinmeister, mehrfach Medaillen bei Hochschulmeisterschaften.' ),
		array( 'Sebastian', 'sebastian', 'Boxerfamilie in 3. Generation', 'Über 60 Amateurkämpfe in Deutschland, Italien und Ecuador. Mittelrhein- und NRW-Meister.' ),
		array( 'Eike', 'eike', 'Wettkampftrainer', 'DOSB-B-Lizenz, Deutscher Hochschulmeister. Seit zehn Jahren im Team und verantwortlich für unsere Kämpfer.' ),
		array( 'Moris', 'moris', 'Grenzen verschieben', '„Die Grenze ist nicht dort, wo es unangenehm wird. Da fängt das interessante Training meistens erst an.“' ),
		array( 'Bilal', 'bilal', 'Kraftausdauer', '14 Jahre Boxerfahrung. Sein Training bringt dich richtig ins Schwitzen, mit Fokus auf saubere Ausführung.' ),
		array( 'Fatih', 'fatih', 'Trainer city-nord', 'Profil folgt.' ),
		array( 'Lukas', '', 'Trainer city-nord', 'Profil und Foto folgen.' ),
	);
}

/** FAQ: [Frage, Antwort]. Wird sichtbar ausgegeben und als FAQPage-Schema. */
function kr_faqs() {
	return array(
		array( 'Ich habe noch nie geboxt. Wie steige ich ein?', 'Am besten über unsere Anfängergruppe, mittwochs 19:00 und samstags 13:30 in der Weyerstraße. Das ist eine Empfehlung, kein Muss. Du kannst auch direkt in eine Open-Level-Gruppe einsteigen.' ),
		array( 'Muss ich mich vorher anmelden?', 'Nein. Komm einfach während der Trainingszeiten vorbei und registriere dich vor Ort über den QR-Code. Das Probetraining dauert 14 Tage, ist kostenlos und unverbindlich.' ),
		array( 'Muss ich sparren?', 'Nein. Sparring ist freiwillig. Niemand muss in den Ring steigen, wenn er das nicht möchte.' ),
		array( 'Was brauche ich fürs Probetraining?', 'Sportkleidung, Hallenschuhe, ein Handtuch und etwas zu trinken. Handschuhe und Bandagen leihen wir dir für die Probezeit kostenlos.' ),
		array( 'Gibt es Boxen für Frauen?', 'Ja. Bei uns trainieren Frauen und Männer gemeinsam, in den meisten Gruppen sind mehrere Frauen dabei, vom Anfängerkurs bis zum Wettkampf. Einen eigenen Frauenkurs gibt es nicht. Wichtig: In der Weyerstraße gibt es keine separate Frauenumkleide. Komm am besten schon umgezogen oder nutz eine der abschließbaren Duschen.' ),
		array( 'Für welches Alter ist das Kindertraining?', 'Für Kinder von etwa 6 bis 12 Jahren, je nach Entwicklungsstand auch etwas darüber. Ab ca. 12–13 Jahren trainierst du in den normalen Gruppen.' ),
		array( 'Wie läuft ein Training ab?', '90 Minuten in der Gruppe mit Trainer: Aufwärmen, oft mit Seilspringen, dann Sandsack und Partnerübungen, wer will auch Sparring, zum Schluss Bauch- oder Krafttraining.' ),
		array( 'Wie melde ich mich an?', 'Nach dem Probetraining füllst du vor Ort die Anmeldekarte aus und gibst sie am Empfang oder beim Trainer ab. Eine Anmeldegebühr gibt es nicht.' ),
		array( 'Kann man das Gym mieten?', 'Ja. Außerhalb der Trainingszeiten vermieten wir die Halle mit Boxring für Drehs, Fotoshootings, Schulprojekte, Junggesellenabschiede und Firmen-Events. Anfrage per WhatsApp oder E-Mail.' ),
	);
}

/** Standorte für Anzeige und Schema. */
function kr_locations() {
	return array(
		'city' => array(
			'name'   => 'Kurze Rippe Boxclub city',
			'short'  => 'city',
			'street' => 'Weyerstraße 57',
			'zip'    => '50676',
			'city'   => 'Köln',
			'area'   => 'Barbarossaplatz',
			'note'   => 'Anfänger- und Kindertraining finden hier statt. Keine separate Frauenumkleide, abschließbare Duschen zum Umziehen.',
		),
		'nord' => array(
			'name'   => 'Kurze Rippe Boxclub city-nord',
			'short'  => 'city-nord',
			'street' => 'Maybachstraße 171',
			'zip'    => '50670',
			'city'   => 'Köln',
			'area'   => 'Toreinfahrt',
			'note'   => 'Früher Worthoff Boxing. Samstags Fitnessboxen mit Bilal.',
		),
	);
}
