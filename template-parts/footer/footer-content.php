<?php
/**
 * Contenido del Footer principal.
 *
 * @package QuantiaHub
 */

defined( 'ABSPATH' ) || exit;

$is_visible = function( $vis_id ) {
    if ( function_exists( 'quantia_section_visible' ) ) {
        return quantia_section_visible( $vis_id );
    }
    return true;
};

$show_inv = $is_visible( 'product_inversiones' );
$show_jub = $is_visible( 'product_jubilacion' );
$show_int = $is_visible( 'product_interes' );
$show_kua = $is_visible( 'product_kuara' );
$show_alc = $is_visible( 'product_alcancias' );
$show_tar = $is_visible( 'product_tarjeta' );
$has_products = $show_inv || $show_jub || $show_int || $show_kua || $show_alc || $show_tar;

$show_tarifas = $is_visible( 'page_tarifas' ) && get_page_by_path( 'tarifas' );
$show_soporte = $is_visible( 'page_soporte' ) && get_page_by_path( 'soporte' );
$show_nosotros = $is_visible( 'page_nosotros' ) && get_page_by_path( 'nosotros' );
$has_site = $show_tarifas || $show_soporte || $show_nosotros;

$show_legal_terms = $is_visible( 'legal_terminos' ) && get_page_by_path( 'legal/terminos-legales', OBJECT, 'documento_legal' );
$show_legal_privacy = $is_visible( 'legal_privacidad' ) && get_page_by_path( 'legal/aviso-de-privacidad', OBJECT, 'documento_legal' );
$show_legal_claims = $is_visible( 'legal_aclaraciones' ) && get_page_by_path( 'legal/aclaraciones-y-reclamaciones', OBJECT, 'documento_legal' );
$show_legal_fees = $is_visible( 'legal_costos' ) && get_page_by_path( 'legal/costos-y-comisiones', OBJECT, 'documento_legal' );
$has_legal = $show_legal_terms || $show_legal_privacy || $show_legal_claims || $show_legal_fees;
?>

<footer class="w-full overflow-hidden bg-ink pb-12 pt-20 text-white">
    <div class="mx-auto max-w-6xl px-5 sm:px-6">

        <div class="grid gap-10 border-b border-white/10 pb-10 lg:grid-cols-[minmax(0,1.2fr)_repeat(3,minmax(0,1fr))]">
            <div>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Quantia Hub" class="inline-block transition-opacity hover:opacity-80">
                    <img src="<?php echo esc_url( quantia_managed_image_src( 'brand_logo' ) ); ?>" alt="Quantia Hub" class="h-8 w-auto brightness-0 invert">
                </a>
                <p class="mt-4 max-w-xs text-sm leading-relaxed text-white/55">Ahorra, invierte y planifica tu retiro con el respaldo de MMG Bank Corporation.</p>
                <div class="mt-6 flex items-center gap-2.5">
                    <a href="https://www.instagram.com/quantiahub/" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="flex h-9 w-9 items-center justify-center rounded-full border border-white/15 text-white/70 transition-colors duration-150 ease-out hover:border-qh hover:text-qh-300">
                        <?php echo quantia_icon( 'instagram', 'h-4 w-4' ); ?>
                    </a>
                    <a href="https://www.facebook.com/p/Quantia-Hub-61554626611782/" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="flex h-9 w-9 items-center justify-center rounded-full border border-white/15 text-white/70 transition-colors duration-150 ease-out hover:border-qh hover:text-qh-300">
                        <?php echo quantia_icon( 'facebook', 'h-4 w-4' ); ?>
                    </a>
                    <a href="https://www.linkedin.com/company/quantia-hub/home/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" class="flex h-9 w-9 items-center justify-center rounded-full border border-white/15 text-white/70 transition-colors duration-150 ease-out hover:border-qh hover:text-qh-300">
                        <?php echo quantia_icon( 'linkedin', 'h-4 w-4' ); ?>
                    </a>
                    <a href="https://www.youtube.com/@QuantiaHub" target="_blank" rel="noopener noreferrer" aria-label="YouTube" class="flex h-9 w-9 items-center justify-center rounded-full border border-white/15 text-white/70 transition-colors duration-150 ease-out hover:border-qh hover:text-qh-300">
                        <?php echo quantia_icon( 'youtube', 'h-4 w-4' ); ?>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-8 sm:grid-cols-3 lg:col-span-3">
                <?php if ( $has_products ) : ?>
                <nav aria-labelledby="footer-products">
                    <h3 id="footer-products" class="text-xs font-semibold text-qh-300">Productos</h3>
                    <ul class="mt-4 space-y-2.5">
                        <?php if ( $show_inv ) : ?>
                            <li><a class="text-sm text-white/65 transition-colors duration-150 ease-out hover:text-white" href="<?php echo esc_url( home_url( '/#beneficio-inversiones' ) ); ?>">Inversiones</a></li>
                        <?php endif; ?>
                        <?php if ( $show_jub ) : ?>
                            <li><a class="text-sm text-white/65 transition-colors duration-150 ease-out hover:text-white" href="<?php echo esc_url( home_url( '/#beneficio-jubilación' ) ); ?>">Jubilación</a></li>
                        <?php endif; ?>
                        <?php if ( $show_int ) : ?>
                            <li><a class="text-sm text-white/65 transition-colors duration-150 ease-out hover:text-white" href="<?php echo esc_url( home_url( '/#beneficio-interes' ) ); ?>">Cuenta corriente</a></li>
                        <?php endif; ?>
                        <?php if ( $show_kua ) : ?>
                            <li><a class="text-sm text-white/65 transition-colors duration-150 ease-out hover:text-white" href="<?php echo esc_url( home_url( '/#beneficio-kuara' ) ); ?>">Kuara</a></li>
                        <?php endif; ?>
                        <?php if ( $show_alc ) : ?>
                            <li><a class="text-sm text-white/65 transition-colors duration-150 ease-out hover:text-white" href="<?php echo esc_url( home_url( '/#beneficio-alcancias' ) ); ?>">Alcancías</a></li>
                        <?php endif; ?>
                        <?php if ( $show_tar ) : ?>
                            <li><a class="text-sm text-white/65 transition-colors duration-150 ease-out hover:text-white" href="<?php echo esc_url( home_url( '/#beneficio-tarjeta' ) ); ?>">Tarjeta Visa Débito</a></li>
                        <?php endif; ?>
                    </ul>
                </nav>
                <?php endif; ?>

                <?php if ( $has_site ) : ?>
                <nav aria-labelledby="footer-site">
                    <h3 id="footer-site" class="text-xs font-semibold text-qh-300">Sitio</h3>
                    <ul class="mt-4 space-y-2.5">
                        <li><a class="text-sm text-white/65 transition-colors duration-150 ease-out hover:text-white" href="<?php echo esc_url( home_url( '/' ) ); ?>">Inicio</a></li>
                        <?php if ( $show_tarifas ) : ?>
                            <li><a class="text-sm text-white/65 transition-colors duration-150 ease-out hover:text-white" href="<?php echo esc_url( home_url( '/tarifas' ) ); ?>">Tarifas</a></li>
                        <?php endif; ?>
                        <?php if ( $show_soporte ) : ?>
                            <li><a class="text-sm text-white/65 transition-colors duration-150 ease-out hover:text-white" href="<?php echo esc_url( home_url( '/soporte' ) ); ?>">Soporte</a></li>
                        <?php endif; ?>
                        <?php if ( $show_nosotros ) : ?>
                            <li><a class="text-sm text-white/65 transition-colors duration-150 ease-out hover:text-white" href="<?php echo esc_url( home_url( '/nosotros' ) ); ?>">Nosotros</a></li>
                        <?php endif; ?>
                    </ul>
                </nav>
                <?php endif; ?>

                <?php if ( $has_legal ) : ?>
                <nav aria-labelledby="footer-legal">
                    <h3 id="footer-legal" class="text-xs font-semibold text-qh-300">Legal</h3>
                    <ul class="mt-4 space-y-2.5">
                        <?php if ( $show_legal_terms ) : ?>
                            <li><a href="<?php echo esc_url( home_url( '/legal/terminos-legales' ) ); ?>" class="text-sm text-white/65 underline-offset-4 transition-colors hover:text-white hover:underline">Términos legales</a></li>
                        <?php endif; ?>
                        <?php if ( $show_legal_privacy ) : ?>
                            <li><a href="<?php echo esc_url( home_url( '/legal/aviso-de-privacidad' ) ); ?>" class="text-sm text-white/65 underline-offset-4 transition-colors hover:text-white hover:underline">Aviso de Privacidad</a></li>
                        <?php endif; ?>
                        <?php if ( $show_legal_claims ) : ?>
                            <li><a href="<?php echo esc_url( home_url( '/legal/aclaraciones-y-reclamaciones' ) ); ?>" class="text-sm text-white/65 underline-offset-4 transition-colors hover:text-white hover:underline">Aclaraciones y reclamaciones</a></li>
                        <?php endif; ?>
                        <?php if ( $show_legal_fees ) : ?>
                            <li><a href="<?php echo esc_url( home_url( '/legal/costos-y-comisiones' ) ); ?>" class="text-sm text-white/65 underline-offset-4 transition-colors hover:text-white hover:underline">Costos y comisiones</a></li>
                        <?php endif; ?>
                    </ul>
                </nav>
                <?php endif; ?>

                <div class="col-span-2 sm:col-span-1">
                    <h3 class="text-xs font-semibold text-qh-300">Contacto</h3>
                    <ul class="mt-4 space-y-2.5">
                        <li>
                            <a href="https://wa.me/50764777460" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-sm text-white/65 transition-colors duration-150 ease-out hover:text-white">
                                <?php echo quantia_icon( 'message-circle', 'h-4 w-4' ); ?>+507 6477-7460
                            </a>
                        </li>
                        <li>
                            <a href="tel:+5072087024" class="inline-flex items-center gap-2 text-sm text-white/65 transition-colors duration-150 ease-out hover:text-white">
                                <?php echo quantia_icon( 'phone', 'h-4 w-4' ); ?>+507 208-7024
                            </a>
                        </li>
                        <li>
                            <a href="mailto:quantia@mmgbank.com" class="inline-flex items-center gap-2 break-all text-sm text-white/65 transition-colors duration-150 ease-out hover:text-white">
                                <?php echo quantia_icon( 'mail', 'h-4 w-4' ); ?>quantia@mmgbank.com
                            </a>
                        </li>
                        <li>
                            <a href="mailto:reclamos@mmgbank.com" class="text-sm text-white/65 transition-colors duration-150 ease-out hover:text-white">Atención de reclamos</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <section aria-labelledby="footer-trust" class="mt-10 rounded-3xl bg-white/[0.04] p-6 ring-1 ring-white/10 sm:p-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8 w-full items-end">
                
                <div class="w-full flex flex-col justify-end">
                    <h3 id="footer-trust" class="mb-4 flex items-center gap-2 text-[11px] font-semibold uppercase tracking-wider text-white/55">
                        Regulado por
                    </h3>
                    <span title="Superintendencia de Bancos de Panamá" class="flex w-full items-center gap-3 rounded-xl bg-white/[0.06] p-2 pr-4 ring-1 ring-white/15 transition-colors hover:bg-white/[0.09]">
                        <span class="flex h-16 w-20 shrink-0 items-center justify-center rounded-lg bg-white p-1.5">
                            <img src="<?php echo esc_url( quantia_managed_image_src( 'regulator_sbp' ) ); ?>" alt="Logo SBP" class="h-full w-full object-contain">
                        </span>
                        <span class="text-xs font-medium leading-tight text-white/80">Superintendencia de Bancos</span>
                    </span>
                </div>

                <div class="w-full flex flex-col justify-end">
                    <span title="Superintendencia del Mercado de Valores" class="flex w-full items-center gap-3 rounded-xl bg-white/[0.06] p-2 pr-4 ring-1 ring-white/15 transition-colors hover:bg-white/[0.09]">
                        <span class="flex h-16 w-20 shrink-0 items-center justify-center rounded-lg bg-white p-1.5">
                            <img src="<?php echo esc_url( quantia_managed_image_src( 'regulator_smv' ) ); ?>" alt="Logo SMV" class="h-full w-full object-contain">
                        </span>
                        <span class="text-xs font-medium leading-tight text-white/80">Superintendencia de Valores</span>
                    </span>
                </div>

                <div class="w-full flex flex-col justify-end">
                    <p class="mb-4 text-[11px] font-semibold uppercase tracking-wider text-white/55">Participante</p>
                    <span title="Latinex" class="flex w-full items-center gap-3 rounded-xl bg-white/[0.06] p-2 pr-4 ring-1 ring-white/15 transition-colors hover:bg-white/[0.09]">
                        <span class="flex h-16 w-20 shrink-0 items-center justify-center rounded-lg bg-white p-1.5">
                            <img src="<?php echo esc_url( quantia_managed_image_src( 'regulator_latinex' ) ); ?>" alt="Logo Latinex" class="h-full w-full object-contain">
                        </span>
                        <span class="text-xs font-medium leading-tight text-white/80">Latinex</span>
                    </span>
                </div>

            </div>
        </section>

        <div class="mt-12 flex flex-col gap-5 border-t border-white/10 pt-10 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex flex-col gap-2">
                <p class="shrink-0 text-xs text-white/45">© 2026 MMG Bank Corporation. Todos los derechos reservados.</p>
                <a href="https://www.mmgbank.com/en-pdp/" target="_blank" rel="noopener noreferrer" class="text-xs text-white/45 underline-offset-2 transition-colors duration-150 ease-out hover:text-white hover:underline">
                    Política de Privacidad y Seguridad en línea.
                </a>
            </div>
        </div>

        <p class="mt-6 max-w-4xl text-[11px] leading-relaxed text-white/45">
            Quantia Hub es la aplicación financiera de MMG Bank Corporation, entidad regulada en Panamá. La información de este sitio es de carácter informativo y no constituye una oferta ni una recomendación de inversión. Consulta tarifas vigentes y documentos regulatorios antes de contratar. Operación exclusiva para Panamá. 
            <a href="https://www.mmgbank.com" target="_blank" rel="noopener noreferrer" class="text-white/65 underline underline-offset-4 hover:text-white">Conoce MMG Bank</a>
        </p>

    </div>
</footer>