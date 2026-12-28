<?php
/**
 * Kursplan als echter Text, je Standort ein Panel.
 *
 * @package kurze-rippe
 */

defined( 'ABSPATH' ) || exit;
foreach ( kr_plan() as $loc => $days ) : ?>
<div class="week week-panel" id="plan-<?php echo esc_attr( $loc ); ?>" role="tabpanel" aria-labelledby="tab-<?php echo esc_attr( $loc ); ?>"<?php echo 'city' === $loc ? '' : ' hidden'; ?>>
	<?php foreach ( $days as $day => $slots ) : ?>
	<div class="day"><h4><?php echo esc_html( $day ); ?></h4>
		<?php foreach ( $slots as $s ) : ?>
		<div class="slot <?php echo esc_attr( $s[3] ); ?>" data-type="<?php echo esc_attr( $s[3] ? $s[3] : 'all' ); ?>"><time><?php echo esc_html( $s[0] ); ?></time><b><?php echo esc_html( $s[1] ); ?></b><span><?php echo esc_html( $s[2] ); ?></span></div>
		<?php endforeach; ?>
	</div>
	<?php endforeach; ?>
</div>
<?php endforeach; ?>
