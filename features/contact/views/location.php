<?php
/**
 * Sección de ubicación y mapa.
 *
 * @package QuantiaHub
 */

defined( 'ABSPATH' ) || exit;

$building  = __( 'MMG Tower, planta baja', 'quantia-hub' );
$name      = quantia_option( 'site_bank', 'MMG Bank Corporation' );
$address   = __( 'Ave. Paseo del Mar, Costa del Este', 'quantia-hub' );
$city      = __( 'Ciudad de Panamá, República de Panamá', 'quantia-hub' );
$maps_url  = 'https://www.google.com/maps/place/MMG+Bank/@9.0080894,-79.4775544,67m/data=!3m1!1e3!4m14!1m7!3m6!1s0x8faca8e3c043b96d:0x950286a7dd698ae7!2sMMG+Bank!8m2!3d9.0080596!4d-79.4774438!16s%2Fg%2F1hc2k248w!3m5!1s0x8faca8e3c043b96d:0x950286a7dd698ae7!8m2!3d9.0080596!4d-79.4774438!16s%2Fg%2F1hc2k248w?entry=ttu&g_ep=EgoyMDI2MTEyMy4wIKXMDSoASAFQAw%3D%3D';
?>

<section aria-labelledby="oficina-titulo" class="w-full overflow-hidden bg-white py-12 sm:py-16 lg:py-24">
    <div class="mx-auto grid max-w-6xl grid-cols-1 items-center gap-10 px-5 sm:px-6 lg:grid-cols-[1fr_1.4fr] lg:gap-16">

        <div data-slide data-slide-from="-60">
            <h2 id="oficina-titulo" class="text-sm font-semibold text-ink/50">
                <?php esc_html_e( 'Nuestras oficinas', 'quantia-hub' ); ?>
            </h2>
            <address class="mt-3 not-italic">
                <span class="block font-display text-3xl font-extrabold tracking-[-0.03em] text-ink">
                    <?php echo esc_html( $building ); ?>
                </span>
                <span class="mt-2 block text-base leading-relaxed text-ink/65">
                    <?php echo esc_html( $name ); ?><br>
                    <?php echo esc_html( $address ); ?><br>
                    <?php echo esc_html( $city ); ?>
                </span>
            </address>
            <a href="<?php echo esc_url( $maps_url ); ?>" target="_blank" rel="noopener noreferrer"
                class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-qh-700 transition-colors hover:text-ink">
                <?php esc_html_e( 'Ver en Google Maps', 'quantia-hub' ); ?>
                <?php echo quantia_icon( 'external-link', 'h-4 w-4' ); ?>
            </a>
        </div>

        <div data-parallax data-parallax-speed="0.12">
            <div class="overflow-hidden rounded-[2rem]">
                <!-- MAPA OFICIAL DE GOOGLE MAPS -->
                <iframe 
                    id="google-maps-mmgtower"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d292.7877525812707!2d-79.47755444472365!3d9.008089393735279!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8faca8e3c043b96d%3A0x950286a7dd698ae7!2sMMG%20Bank!5e1!3m2!1sen!2spa!4v1795906952128!5m2!1sen!2spa" 
                    class="block h-[clamp(220px,40vw,300px)] w-full border-0" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="strict-origin-when-cross-origin">
                </iframe>
            </div>
        </div>
    </div>
</section>