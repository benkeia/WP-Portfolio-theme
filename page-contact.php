<?php
/**
 * Template for the Contact page (/contact/).
 *
 * @package Portfolio
 */

$barba_namespace = 'contact';
get_header();

$email = 'baptiste.saegaert@gmail.com';
?>

<section class="w-full px-4 md:px-24 py-16 md:py-24">
    <div class="w-full mx-auto max-w-[900px] flex flex-col gap-12 text-neutral-200">
        <header class="flex flex-col gap-4">
            <p class="text-sm uppercase tracking-widest text-neutral-400">Contact</p>
            <h1 class="text-3xl md:text-5xl font-light text-white leading-tight">
                Échanger autour d’un projet
            </h1>
            <p class="text-base md:text-lg text-neutral-400 font-light max-w-2xl leading-relaxed">
                Je suis <strong class="text-white font-normal">Baptiste Saegaert</strong>, développeur web indépendant basé en <strong class="text-white font-normal">Normandie</strong>. J’accompagne les <strong class="text-white font-normal">entreprises, TPE/PME, mairies, collectivités locales et associations</strong> dans la création ou la refonte de leur site web.
            </p>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="border border-neutral-800 rounded-xl p-6 flex flex-col gap-3 bg-neutral-900">
                <h2 class="text-sm uppercase tracking-widest text-neutral-400">E-mail</h2>
                <a href="mailto:<?php echo esc_attr($email); ?>"
                    class="text-lg md:text-xl text-white hover:text-neutral-300 transition-colors underline underline-offset-4 break-all">
                    <?php echo esc_html($email); ?>
                </a>
                <p class="text-sm text-neutral-400 font-light">
                    Le plus simple pour m’écrire directement.
                </p>
            </div>

            <div class="border border-neutral-800 rounded-xl p-6 flex flex-col gap-3 bg-neutral-900">
                <h2 class="text-sm uppercase tracking-widest text-neutral-400">Zone d’intervention</h2>
                <p class="text-lg md:text-xl text-white font-light">
                    Normandie
                </p>
                <p class="text-sm text-neutral-400 font-light">
                    Interventions en Normandie et partout en France à distance.
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-6 text-sm text-neutral-400">
            <a href="https://www.linkedin.com/in/baptiste-saegaert/" target="_blank" rel="noopener noreferrer"
                class="hover:text-white transition-colors underline underline-offset-4">
                LinkedIn
            </a>
            <a href="https://github.com/benkeia" target="_blank" rel="noopener noreferrer"
                class="hover:text-white transition-colors underline underline-offset-4">
                GitHub
            </a>
            <a href="<?php echo esc_url(home_url('/a-propos/')); ?>"
                class="hover:text-white transition-colors underline underline-offset-4">
                À propos
            </a>
            <a href="<?php echo esc_url(home_url('/projet/')); ?>"
                class="hover:text-white transition-colors underline underline-offset-4">
                Voir les projets
            </a>
        </div>
    </div>
</section>

<?php
get_footer();
