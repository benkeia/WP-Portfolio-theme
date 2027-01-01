<?php

/**
 * Archive Template for 'projet' Post Type
 *
 * @package Portfolio
 */

$barba_namespace = 'projects';
get_header();

$all_projects_query = new WP_Query(array(
    'post_type'      => 'projet',
    'post_status'    => 'publish',
    'posts_per_page' => -1,
    'orderby'        => array('menu_order' => 'ASC', 'date' => 'DESC'),
));

// Trier côté serveur dans le même ordre par défaut que le JS (date-desc : année ACF desc, puis timestamp desc)
// afin qu'aucune carte ne bouge au chargement de la page.
$ordered_projects = $all_projects_query->posts;
if (!empty($ordered_projects)) {
    usort($ordered_projects, function ($a, $b) {
        $year_a = trim((string) get_field('annee', $a->ID));
        $year_b = trim((string) get_field('annee', $b->ID));
        $ya = is_numeric($year_a) ? (int) $year_a : (int) get_the_date('Y', $a);
        $yb = is_numeric($year_b) ? (int) $year_b : (int) get_the_date('Y', $b);
        if ($ya !== $yb) {
            return $yb <=> $ya;
        }
        return (int) get_the_date('U', $b) <=> (int) get_the_date('U', $a);
    });
    $all_projects_query->posts = $ordered_projects;
}

$domaines = get_terms(array(
    'taxonomy'   => 'domaine',
    'hide_empty' => true,
    'orderby'    => 'count',
    'order'      => 'DESC',
));

$technologies = get_terms(array(
    'taxonomy'   => 'technologie',
    'hide_empty' => true,
    'orderby'    => 'count',
    'order'      => 'DESC',
));

$total_projects = (int) $all_projects_query->found_posts;
?>

<?php get_template_part('template-parts/breadcrumb'); ?>

<div id="projects-archive" class="site-main w-full max-w-7xl mx-auto bg-neutral-900 px-4 md:px-8 pb-20">
    <div class="w-full mx-auto pt-8">
        <div class="w-full flex flex-wrap items-baseline justify-between gap-4 mb-8">
            <h1 class="text-neutral-50 text-4xl font-normal font-['Wikolia_Pixel'] leading-tight drop-shadow-lg">
                <?php post_type_archive_title(); ?>
            </h1>
            <button type="button" id="projects-reset-btn" class="filter-reset-btn hidden">
                Réinitialiser
            </button>
        </div>

        <!-- FILTRES & TRI (minimaliste) -->
        <div class="mb-10 pb-4 border-b border-neutral-800 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <?php if (!empty($domaines) && !is_wp_error($domaines)) : ?>
                <div class="relative flex flex-wrap items-center gap-x-5 gap-y-2 pb-1" data-filter-group="domaine" role="group" aria-label="Filtrer par domaine">
                    <button type="button" class="filter-btn active" data-filter="*" data-type="domaine" aria-pressed="true">
                        Tous <span class="count" data-count-for="*"><?php echo esc_html($total_projects); ?></span>
                    </button>
                    <?php foreach ($domaines as $domaine) : ?>
                        <button type="button" class="filter-btn" data-filter="domaine-<?php echo esc_attr($domaine->slug); ?>" data-type="domaine" aria-pressed="false">
                            <?php echo esc_html($domaine->name); ?>
                            <span class="count" data-count-for="domaine-<?php echo esc_attr($domaine->slug); ?>"><?php echo esc_html($domaine->count); ?></span>
                        </button>
                    <?php endforeach; ?>
                    <span class="filter-indicator" data-indicator="domaine" aria-hidden="true"></span>
                </div>
            <?php endif; ?>

            <div class="relative flex flex-wrap items-center gap-x-4 gap-y-2 pb-1 text-xs" data-filter-group="sort" role="group" aria-label="Trier les projets">
                <button type="button" class="filter-btn active" data-sort="date-desc" aria-pressed="true">Récent</button>
                <button type="button" class="filter-btn" data-sort="date-asc" aria-pressed="false">Ancien</button>
                <button type="button" class="filter-btn" data-sort="title-asc" aria-pressed="false">A–Z</button>
                <button type="button" class="filter-btn" data-sort="title-desc" aria-pressed="false">Z–A</button>
                <span class="filter-indicator" data-indicator="sort" aria-hidden="true"></span>
            </div>
        </div>

        <?php if ($all_projects_query->have_posts()) : ?>
            <div id="projects-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 w-full mx-auto items-stretch">
                <?php
                $index = 0;
                while ($all_projects_query->have_posts()) : $all_projects_query->the_post();
                    $post_id        = get_the_ID();
                    $filter_classes = array('project-card');
                    $domaine_slugs  = array();
                    $tech_slugs     = array();
                    $domaine_labels = array();

                    $domaines_terms = get_the_terms($post_id, 'domaine');
                    if ($domaines_terms && !is_wp_error($domaines_terms)) {
                        foreach ($domaines_terms as $term) {
                            $slug             = 'domaine-' . $term->slug;
                            $filter_classes[] = $slug;
                            $domaine_slugs[]  = $slug;
                            $domaine_labels[] = $term->name;
                        }
                    }

                    $tech_terms = get_the_terms($post_id, 'technologie');
                    if ($tech_terms && !is_wp_error($tech_terms)) {
                        foreach ($tech_terms as $term) {
                            $slug             = 'tech-' . $term->slug;
                            $filter_classes[] = $slug;
                            $tech_slugs[]     = $slug;
                        }
                    }

                    $acf_year  = trim((string) get_field('annee', $post_id));
                    $sort_year = is_numeric($acf_year) ? (int) $acf_year : (int) get_the_date('Y');
                    $sort_ts   = (int) get_the_date('U');
                    $subtitle  = get_field('sous_titre', $post_id);
                    $company_name = get_field('company_name', $post_id);
                    $company_icon = get_field('company_icon', $post_id);
                ?>
                    <a href="<?php the_permalink(); ?>"
                        class="<?php echo esc_attr(implode(' ', $filter_classes)); ?> group bg-neutral-900 border border-neutral-800 flex flex-col rounded-lg overflow-hidden relative w-full h-full transition duration-200 hover:border-neutral-600 hover:shadow-lg no-underline"
                        data-original-index="<?php echo esc_attr($index); ?>"
                        data-sort-year="<?php echo esc_attr($sort_year); ?>"
                        data-sort-date="<?php echo esc_attr($sort_ts); ?>"
                        data-sort-title="<?php echo esc_attr(get_the_title()); ?>"
                        data-domaines="<?php echo esc_attr(implode(',', $domaine_slugs)); ?>"
                        data-techs="<?php echo esc_attr(implode(',', $tech_slugs)); ?>">

                        <div class="w-full aspect-video relative overflow-hidden bg-neutral-800">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php
                                the_post_thumbnail('card-projet-desktop', array(
                                    'class' => 'w-full h-full object-cover transition-transform duration-500 group-hover:scale-105',
                                    'sizes' => '(max-width: 768px) 600px, 1024px',
                                ));
                                ?>
                            <?php else : ?>
                                <div class="w-full h-full flex items-center justify-center text-neutral-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            <?php endif; ?>
                            <?php if ($acf_year) : ?>
                                <span class="absolute top-3 right-3 px-2 py-0.5 rounded bg-neutral-950/80 border border-neutral-700/70 text-[11px] font-light text-neutral-200">
                                    <?php echo esc_html($acf_year); ?>
                                </span>
                            <?php endif; ?>
                        </div>

                        <div class="w-full p-5 flex flex-col flex-grow gap-2">
                            <?php if ($company_icon || $company_name || !empty($domaine_labels)) : ?>
                                <div class="flex items-center justify-between gap-2 text-xs text-neutral-400">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <?php if ($company_icon) : ?>
                                            <?php if (is_numeric($company_icon)) : ?>
                                                <?php echo wp_get_attachment_image($company_icon, 'thumbnail', false, array('class' => 'w-5 h-5 rounded object-contain shrink-0')); ?>
                                            <?php else : ?>
                                                <img src="<?php echo esc_url($company_icon); ?>" alt="" class="w-5 h-5 rounded object-contain shrink-0" />
                                            <?php endif; ?>
                                        <?php endif; ?>
                                        <?php if ($company_name) : ?>
                                            <span class="font-light uppercase tracking-wide truncate"><?php echo esc_html($company_name); ?></span>
                                        <?php elseif (!empty($domaine_labels)) : ?>
                                            <span class="font-light uppercase tracking-wide truncate"><?php echo esc_html($domaine_labels[0]); ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <h2 class="text-lg font-medium text-neutral-50 group-hover:text-white transition-colors">
                                <?php the_title(); ?>
                            </h2>

                            <?php if ($subtitle) : ?>
                                <p class="text-neutral-400 text-sm font-light">
                                    <?php echo esc_html($subtitle); ?>
                                </p>
                            <?php elseif (has_excerpt()) : ?>
                                <div class="text-neutral-400 text-sm line-clamp-2 mt-auto">
                                    <?php the_excerpt(); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </a>
                <?php
                    $index++;
                endwhile;
                wp_reset_postdata();
                ?>
            </div>

            <!-- État vide (aucun résultat pour la combinaison de filtres) -->
            <div id="projects-empty" class="hidden text-center py-16 px-4 rounded-xl border border-dashed border-neutral-800 mt-4">
                <p class="text-neutral-300 text-base mb-4">Aucun projet ne correspond à cette combinaison de filtres.</p>
                <button type="button" class="filter-reset-btn" data-reset-filters>
                    Réinitialiser les filtres
                </button>
            </div>
        <?php else : ?>
            <div class="text-center py-20">
                <p class="text-neutral-400 text-lg">Aucun projet trouvé pour le moment.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
get_footer();
