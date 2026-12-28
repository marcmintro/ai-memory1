<?php
/**
 * Trainerkarten.
 *
 * @package kurze-rippe
 */

defined( 'ABSPATH' ) || exit;
foreach ( kr_coaches() as $c ) : ?>
<article class="coach"><figure>
	<?php if ( $c[1] ) : ?>
		<img src="<?php echo kr_img( 't_' . $c[1] . '.webp' ); ?>" alt="Trainer <?php echo esc_attr( $c[0] ); ?>" loading="lazy">
	<?php else : ?>
		<div class="ph"><?php echo esc_html( mb_substr( $c[0], 0, 1 ) ); ?><small>Foto folgt</small></div>
	<?php endif; ?>
</figure><span class="ttl"><?php echo esc_html( $c[2] ); ?></span><h3><?php echo esc_html( $c[0] ); ?></h3><p><?php echo esc_html( $c[3] ); ?></p></article>
<?php endforeach; ?>
