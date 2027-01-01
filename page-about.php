<?php

/**
 * Template Name: About Page
 */

require_once get_template_directory() . '/inc/design-system.php';

$barba_namespace = 'about';
get_header();
?>

<?php get_template_part('template-parts/breadcrumb'); ?>

<div class="min-h-screen max-w-screen bg-neutral-900 flex flex-col justify-start items-center overflow-x-hidden">
    <div class="w-full max-w-screen bg-neutral-900">

        <!-- 1. HERO MANIFESTE -->
        <section class="w-full pt-12 pb-20 px-4 md:px-24">
            <div class="w-full max-w-[1200px] mx-auto">
                <div class="flex flex-col gap-6">
                    <!-- Surtitre -->
                    <div class="text-neutral-400 text-xs font-normal uppercase tracking-wider">
                        <?php echo get_field('hero_subtitle') ?: 'Creative Developer'; ?>
                    </div>

                    <!-- Titre principal -->
                    <h1 class="text-neutral-50 text-4xl md:text-6xl lg:text-7xl font-bold leading-tight tracking-tight">
                        <?php echo get_field('hero_title') ?: 'Je conçois des expériences web immersives, narratives et techniques.'; ?>
                    </h1>

                    <!-- Manifeste -->
                    <p class="text-neutral-400 text-xl md:text-2xl font-light leading-relaxed max-w-3xl">
                        <?php echo get_field('hero_manifesto') ?: 'Entre code, motion et identité visuelle, je crée des interfaces qui racontent des histoires.'; ?>
                    </p>
                </div>
            </div>
        </section>

        <!-- BUILDER DE PAGE (sections dynamiques) -->
        <?php if (have_rows('page_builder')): ?>
            <?php while (have_rows('page_builder')): the_row(); ?>

                <!-- Séparateur -->
                <div class="w-full px-4 md:px-24">
                    <div class="w-full max-w-[1200px] mx-auto border-b border-neutral-800"></div>
                </div>

                <?php if (get_row_layout() === 'bloc_manifeste'): ?>
                    <?php DS::block_about_hero(); ?>

                <?php elseif (get_row_layout() === 'bloc_identite'): ?>
                    <?php DS::block_about_identity(); ?>

                <?php elseif (get_row_layout() === 'bloc_competences'): ?>
                    <?php DS::block_about_skills(); ?>

                <?php elseif (get_row_layout() === 'bloc_vision'): ?>
                    <?php DS::block_about_vision(); ?>

                <?php elseif (get_row_layout() === 'bloc_experiences'): ?>
                    <section class="w-full py-20 px-4 md:px-24">
                        <div class="w-full max-w-[1200px] mx-auto">
                            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
                                <div class="lg:col-span-3">
                                    <h2 class="text-neutral-50 text-2xl font-medium sticky top-24">
                                        <?php echo esc_html(get_sub_field('section_title') ?: 'Expériences'); ?>
                                    </h2>
                                </div>
                                <div class="lg:col-span-9 flex flex-col gap-8">
                                    <?php get_template_part('template-parts/experiences'); ?>
                                </div>
                            </div>
                        </div>
                    </section>

                <?php elseif (get_row_layout() === 'bloc_texte'): ?>
                    <?php DS::block_text(); ?>

                <?php elseif (get_row_layout() === 'bloc_galerie'): ?>
                    <?php DS::block_gallery(); ?>

                <?php elseif (get_row_layout() === 'video'): ?>
                    <?php DS::block_video(); ?>

                <?php endif; ?>

            <?php endwhile; ?>
        <?php endif; ?>

    </div>
</div>

<?php get_footer(); ?>