<?php
/**
 * Marco de teléfono reutilizable.
 *
 * @package QuantiaHub
 */

defined( 'ABSPATH' ) || exit;

$label           = $args['label']  ?? '';
$screen          = $args['screen'] ?? 'inicio';
$class           = $args['class']  ?? '';
$flat_bottom     = $args['flat_bottom'] ?? false;
$hide_status_bar = $args['hide_status_bar'] ?? false;

$image_from_args = trim( $args['screen_image'] ?? '' );

$outer_radius = $flat_bottom ? 'rounded-t-[2.6rem]' : 'rounded-[2.6rem]';
$inner_radius = $flat_bottom ? 'rounded-t-[2.1rem]' : 'rounded-[2.1rem]';

$frame_url = '';
$frame_key = '';
$frame_has = false;

if ( ! empty( $image_from_args ) ) {
    $frame_url = $image_from_args;
    $frame_has = true;
} else {
    $frame_key = function_exists( 'quantia_media_frame_key_for_screen' )
        ? quantia_media_frame_key_for_screen( $screen )
        : '';

    if ( $frame_key && function_exists( 'quantia_managed_image_src' ) ) {
        $frame_url = quantia_managed_image_src( $frame_key, 'large' );
        $frame_has = ! empty( $frame_url );
    }
}

if ( $frame_has && ! preg_match( '#^https?://#i', $frame_url ) ) {
    if ( strpos( $frame_url, '/wp-content/' ) === 0 ) {
        $frame_url = content_url( $frame_url );
    } elseif ( strpos( $frame_url, '/' ) === 0 ) {
        $frame_url = home_url( $frame_url );
    }
}
?>

<div role="<?php echo $label ? 'img' : ''; ?>"
    aria-label="<?php echo esc_attr( $label ); ?>"
    class="w-[280px] shrink-0 bg-ink p-2.5 shadow-[0_30px_60px_-24px_rgba(11,31,23,0.5)] [zoom:0.6] min-[400px]:[zoom:0.66] sm:[zoom:0.74] md:[zoom:0.8] lg:[zoom:0.88] <?php echo esc_attr( $outer_radius . ' ' . $class ); ?>">
    <div class="overflow-hidden <?php echo esc_attr( $inner_radius ); ?> bg-mist">
        <div class="h-[560px] relative">
            <?php if ( $frame_has ) : ?>
                <img src="<?php echo esc_url( $frame_url ); ?>"
                     alt=""
                     class="absolute inset-0 block h-full w-full object-cover z-10"
                     loading="lazy"
                     decoding="async">
            <?php else : ?>
                <div class="flex flex-col items-center justify-center h-full p-6 text-center text-sm text-red-600 bg-red-50">
                    <strong>Falta imagen</strong>
                    <span class="mt-2 text-xs">Pantalla: <?php echo esc_html( $screen ); ?></span>
                    <span class="mt-1 text-xs">Key: <?php echo esc_html( $frame_key ); ?></span>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>