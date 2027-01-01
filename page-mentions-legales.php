<?php
/**
 * Template for the Mentions légales page (/mentions-legales/).
 *
 * @package Portfolio
 */

$barba_namespace = 'legal';
get_header();

$email = 'baptiste.saegaert@gmail.com';
?>

<section class="w-full px-4 md:px-24 py-16 md:py-24">
    <div class="w-full mx-auto max-w-[900px] flex flex-col gap-10 text-neutral-300">
        <header class="flex flex-col gap-3">
            <p class="text-sm uppercase tracking-widest text-neutral-400">Informations légales</p>
            <h1 class="text-3xl md:text-5xl font-light text-white">Mentions légales</h1>
            <p class="text-sm text-neutral-400 font-light">
                Conformément aux dispositions de la loi n°2004-575 du 21 juin 2004 pour la confiance en l’économie numérique (LCEN).
            </p>
        </header>

        <article class="flex flex-col gap-8 text-sm md:text-base font-light leading-relaxed">
            <section class="flex flex-col gap-2 border-t border-neutral-800 pt-6">
                <h2 class="text-lg font-normal text-white">1. Éditeur du site</h2>
                <p>
                    Le site <strong class="text-white font-normal">baptiste-saegaert.fr</strong> est édité par
                    <strong class="text-white font-normal">Baptiste Saegaert</strong>, développeur web indépendant basé en Normandie, France.
                </p>
                <p>
                    E-mail de contact :
                    <a href="mailto:<?php echo esc_attr($email); ?>" class="text-white underline underline-offset-4 hover:text-neutral-300">
                        <?php echo esc_html($email); ?>
                    </a>
                </p>
            </section>

            <section class="flex flex-col gap-2 border-t border-neutral-800 pt-6">
                <h2 class="text-lg font-normal text-white">2. Directeur de la publication</h2>
                <p>Baptiste Saegaert — <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="text-white underline underline-offset-4 hover:text-neutral-300">Page de contact</a></p>
            </section>

            <section class="flex flex-col gap-2 border-t border-neutral-800 pt-6">
                <h2 class="text-lg font-normal text-white">3. Hébergement</h2>
                <p>
                    Le site est hébergé par <strong class="text-white font-normal">Hostinger International Ltd.</strong><br>
                    61 Lordou Vironos Street, 6023 Larnaca, Chypre<br>
                    Site web : <a href="https://www.hostinger.fr" target="_blank" rel="noopener noreferrer" class="text-white underline underline-offset-4 hover:text-neutral-300">hostinger.fr</a>
                </p>
            </section>

            <section class="flex flex-col gap-2 border-t border-neutral-800 pt-6">
                <h2 class="text-lg font-normal text-white">4. Propriété intellectuelle</h2>
                <p>
                    L’ensemble des contenus présents sur ce site (textes, visuels, créations graphiques, code source, logo, structure) est la propriété exclusive de Baptiste Saegaert, sauf mention contraire. Toute reproduction ou représentation sans autorisation préalable est interdite.
                </p>
            </section>

            <section class="flex flex-col gap-2 border-t border-neutral-800 pt-6">
                <h2 class="text-lg font-normal text-white">5. Données personnelles &amp; cookies</h2>
                <p>
                    Ce site <strong class="text-white font-normal">ne collecte aucune donnée personnelle</strong> et ne stocke aucune information dans une base de données.
                </p>
                <p>
                    Aucun formulaire de collecte, aucun compte utilisateur, aucun cookie publicitaire et aucun traceur marketing ne sont utilisés sur ce site.
                </p>
                <p>
                    Si vous choisissez de me contacter par e-mail à
                    <a href="mailto:<?php echo esc_attr($email); ?>" class="text-white underline underline-offset-4 hover:text-neutral-300">
                        <?php echo esc_html($email); ?>
                    </a>,
                    votre message est uniquement utilisé pour vous répondre et n’est jamais transmis à des tiers. Conformément au RGPD, vous pouvez demander la suppression de cet échange à tout moment à cette même adresse.
                </p>
            </section>
        </article>
    </div>
</section>

<?php
get_footer();
