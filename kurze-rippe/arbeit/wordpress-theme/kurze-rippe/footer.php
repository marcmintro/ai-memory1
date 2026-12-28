<?php
/**
 * Fuß mit Links, Impressum und Datenschutz.
 *
 * @package kurze-rippe
 */

defined( 'ABSPATH' ) || exit;
$imp = get_page_by_path( 'impressum' );
$dsg = get_page_by_path( 'datenschutz' );
?>
<footer>
	<div class="wrap">
		<div class="foot">
			<div style="display:grid;gap:18px;align-content:start"><img src="<?php echo kr_img( 'logo.png' ); ?>" alt="Kurze Rippe Box-Club" width="150" height="109" loading="lazy"><p class="muted">Kölns Kultboxclub mit Old-School-Vibe. Zwei Standorte, Weyerstraße und Maybachstraße.</p></div>
			<div><h5>Club</h5><ul>
				<li><a href="<?php echo kr_anchor( 'kurse' ); ?>">Kurse</a></li>
				<li><a href="<?php echo kr_anchor( 'preise' ); ?>">Preise</a></li>
				<li><a href="<?php echo kr_anchor( 'kursplan' ); ?>">Kursplan</a></li>
				<li><a href="<?php echo kr_anchor( 'trainer' ); ?>">Trainer</a></li>
				<li><a href="<?php echo kr_anchor( 'frauen' ); ?>">Boxen für Frauen</a></li>
				<li><a href="<?php echo kr_anchor( 'faq' ); ?>">FAQ</a></li>
				<li><a href="<?php echo esc_url( kr_news_url() ); ?>">Aktuelles</a></li>
			</ul></div>
			<div><h5>Kontakt</h5><ul>
				<li><a href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', kr_opt( 'kr_phone' ) ) ); ?>"><?php echo esc_html( kr_opt( 'kr_phone' ) ); ?></a></li>
				<li><a href="mailto:<?php echo esc_attr( kr_opt( 'kr_email' ) ); ?>"><?php echo esc_html( kr_opt( 'kr_email' ) ); ?></a></li>
				<li class="muted">Weyerstraße 57, 50676 Köln</li>
				<li class="muted">Maybachstraße 171 (Toreinfahrt), 50670 Köln</li>
			</ul></div>
			<div><h5>Folge uns</h5><ul>
				<li><a href="<?php echo esc_url( kr_opt( 'kr_instagram' ) ); ?>" target="_blank" rel="noopener">Instagram</a></li>
				<li><a href="<?php echo esc_url( kr_opt( 'kr_facebook' ) ); ?>" target="_blank" rel="noopener">Facebook</a></li>
				<li><a href="<?php echo kr_anchor( 'gym-mieten' ); ?>">Gym mieten</a></li>
			</ul></div>
		</div>
		<div class="legal">
			<span>© <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( kr_opt( 'kr_company' ) ); ?>
				<?php if ( $imp ) : ?> · <a href="<?php echo esc_url( get_permalink( $imp ) ); ?>">Impressum</a><?php endif; ?>
				<?php if ( $dsg ) : ?> · <a href="<?php echo esc_url( get_permalink( $dsg ) ); ?>">Datenschutz</a><?php endif; ?>
			</span>
		</div>
	</div>
</footer>
<div class="dock" id="dock"><a class="btn" href="<?php echo kr_anchor( 'probetraining' ); ?>">14 Tage gratis testen</a></div>
<?php wp_footer(); ?>
</body>
</html>
