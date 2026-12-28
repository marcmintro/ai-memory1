<?php
/**
 * FAQ als Akkordeon. Antworten stehen im HTML, auch wenn sie zugeklappt sind.
 *
 * @package kurze-rippe
 */

defined( 'ABSPATH' ) || exit;
foreach ( kr_faqs() as $i => $f ) : ?>
<div class="qa<?php echo 0 === $i ? ' open' : ''; ?>"><h3 style="font:inherit;margin:0;text-transform:none"><button id="q<?php echo (int) $i; ?>" aria-expanded="<?php echo 0 === $i ? 'true' : 'false'; ?>" aria-controls="a<?php echo (int) $i; ?>"><span><?php echo esc_html( $f[0] ); ?></span><span class="pm" aria-hidden="true"></span></button></h3><div class="a" id="a<?php echo (int) $i; ?>" role="region" aria-labelledby="q<?php echo (int) $i; ?>"><div><p><?php echo esc_html( $f[1] ); ?></p></div></div></div>
<?php endforeach; ?>
