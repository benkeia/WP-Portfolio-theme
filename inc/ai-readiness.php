<?php
/**
 * AI & Agent Readiness module for Baptiste Saegaert's portfolio.
 *
 * Covers:
 * - Complete JSON-LD schema (Person + ProfessionalService/LocalBusiness + WebSite)
 * - Machine-readable contact details (email, location, services, areaServed)
 * - Markdown content negotiation (Accept: text/markdown or ?format=markdown)
 * - WebMCP tools registration (navigator.modelContext.registerTool)
 * - Lightweight MCP JSON-RPC endpoint (/wp-json/portfolio/v1/mcp)
 * - robots.txt Content-Signal fallback filter
 *
 * @package Portfolio
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Central business & identity data used across JSON-LD, Markdown, WebMCP & MCP.
 */
function portfolio_ai_profile(): array
{
    $home = trailingslashit(home_url('/'));

    return [
        'name'        => 'Baptiste Saegaert',
        'job_title'   => 'Développeur web indépendant',
        'email'       => 'baptiste.saegaert@gmail.com',
        'url'         => $home,
        'description' => 'Développeur web indépendant basé en Normandie. Création et refonte de sites web sur mesure, WordPress, vitrines et outils métier pour entreprises, TPE/PME, mairies, collectivités locales et associations.',
        'location'    => [
            'region'  => 'Normandie',
            'country' => 'FR',
        ],
        'area_served' => [
            'Normandie',
            'France',
        ],
        'services' => [
            [
                'name'        => 'Sites web pour TPE / PME et indépendants',
                'description' => 'Création et refonte de sites vitrines rapides, accessibles, responsive et optimisés SEO pour générer des clients.',
            ],
            [
                'name'        => 'Sites de mairies et collectivités locales',
                'description' => 'Conception de sites municipaux clairs, faciles à administrer (WordPress), adaptés aux citoyens et aux démarches en ligne.',
            ],
            [
                'name'        => 'Sites pour associations',
                'description' => 'Mise en place de sites associatifs modernes pour présenter les activités, événements, actualités et faciliter la prise de contact.',
            ],
            [
                'name'        => 'Développement sur mesure & WordPress',
                'description' => 'Thèmes WordPress sur mesure (Tailwind CSS, Vite, ACF/SCF), interfaces interactives, performance et maintenance.',
            ],
        ],
        'knows_about' => [
            'Développement web',
            'WordPress',
            'Sites de mairies',
            'Sites pour associations',
            'Sites pour TPE et PME',
            'Tailwind CSS',
            'JavaScript',
            'PHP',
            'SEO technique',
            'Accessibilité web',
            'UI/UX Design',
        ],
        'socials' => [
            'https://github.com/benkeia',
            'https://www.linkedin.com/in/baptiste-saegaert/',
            'https://www.instagram.com/bptoo/',
        ],
        'pages' => [
            'home'    => $home,
            'about'   => trailingslashit(home_url('/a-propos')),
            'projets' => trailingslashit(home_url('/projet')),
            'contact' => trailingslashit(home_url('/contact')),
            'legal'   => trailingslashit(home_url('/mentions-legales')),
            'llms'    => home_url('/llms.txt'),
        ],
    ];
}

/**
 * 1. Inject complete JSON-LD (@graph: Person + ProfessionalService/LocalBusiness + WebSite)
 *    plus alternate discovery links in <head>.
 */
add_action('wp_head', function () {
    $profile = portfolio_ai_profile();
    $home    = $profile['url'];
    $logo    = 'https://baptiste-saegaert.fr/wp-content/uploads/2026/01/sfgsd.jpg';

    $offers = array_map(function ($service) {
        return [
            '@type'       => 'Offer',
            'itemOffered' => [
                '@type'       => 'Service',
                'name'        => $service['name'],
                'description' => $service['description'],
            ],
        ];
    }, $profile['services']);

    $area_served = array_map(function ($area) {
        return [
            '@type' => 'AdministrativeArea',
            'name'  => $area,
        ];
    }, $profile['area_served']);

    $schema = [
        '@context' => 'https://schema.org',
        '@graph'   => [
            [
                '@type'       => ['LocalBusiness', 'ProfessionalService'],
                '@id'         => $home . '#business',
                'name'        => 'Baptiste Saegaert — Développeur web en Normandie',
                'alternateName' => 'Baptiste Saegaert',
                'url'         => $home,
                'logo'        => $logo,
                'image'       => $logo,
                'email'       => $profile['email'],
                'description' => $profile['description'],
                'priceRange'  => '€€',
                'address'     => [
                    '@type'          => 'PostalAddress',
                    'addressRegion'  => 'Normandie',
                    'addressCountry' => 'FR',
                ],
                'areaServed'  => $area_served,
                'knowsAbout'  => $profile['knows_about'],
                'sameAs'      => $profile['socials'],
                'founder'     => [
                    '@id' => $home . '#person',
                ],
                'contactPoint' => [
                    [
                        '@type'             => 'ContactPoint',
                        'contactType'       => 'customer service',
                        'email'             => $profile['email'],
                        'url'               => $profile['pages']['contact'],
                        'availableLanguage' => ['French', 'English'],
                        'areaServed'        => 'FR',
                    ],
                ],
                'hasOfferCatalog' => [
                    '@type'           => 'OfferCatalog',
                    'name'            => 'Prestations de développement web en Normandie',
                    'itemListElement' => $offers,
                ],
            ],
            [
                '@type'       => 'Person',
                '@id'         => $home . '#person',
                'name'        => $profile['name'],
                'jobTitle'    => $profile['job_title'],
                'description' => $profile['description'],
                'url'         => $home,
                'image'       => $logo,
                'email'       => $profile['email'],
                'address'     => [
                    '@type'           => 'PostalAddress',
                    'addressRegion'   => 'Normandie',
                    'addressCountry'  => 'FR',
                ],
                'knowsAbout'  => $profile['knows_about'],
                'sameAs'      => $profile['socials'],
                'worksFor'    => [
                    '@id' => $home . '#business',
                ],
            ],
            [
                '@type'       => 'WebSite',
                '@id'         => $home . '#website',
                'url'         => $home,
                'name'        => 'Baptiste Saegaert — Portfolio & Développement web en Normandie',
                'description' => $profile['description'],
                'inLanguage'  => 'fr-FR',
                'publisher'   => [
                    '@id' => $home . '#business',
                ],
            ],
        ],
    ];

    echo "\n<!-- AI & Agent Readiness: Structured Data -->\n";
    echo '<link rel="alternate" type="text/plain" href="' . esc_url($profile['pages']['llms']) . '" title="llms.txt">' . "\n";
    echo '<link rel="alternate" type="text/markdown" href="' . esc_url(add_query_arg('format', 'markdown', home_url(add_query_arg([], $GLOBALS['wp']->request ?? '')))) . '" title="Markdown version">' . "\n";
    echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
}, 5);

/**
 * 1b. Enrich Yoast SEO's own Person/Organization schema so no incomplete
 *     Organization block is emitted (fixes missing url/description/email/address
 *     and broken sameAs like linkedin.com/feed/).
 */
add_filter('wpseo_schema_person', function (array $data): array {
    $profile = portfolio_ai_profile();

    $data['url']         = $profile['url'];
    $data['description'] = $profile['description'];
    $data['email']       = $profile['email'];
    $data['jobTitle']    = $profile['job_title'];
    $data['address']     = [
        '@type'          => 'PostalAddress',
        'addressRegion'  => 'Normandie',
        'addressCountry' => 'FR',
    ];
    $data['areaServed']  = array_map(function ($area) {
        return [
            '@type' => 'AdministrativeArea',
            'name'  => $area,
        ];
    }, $profile['area_served']);
    $data['contactPoint'] = [
        [
            '@type'             => 'ContactPoint',
            'contactType'       => 'customer service',
            'email'             => $profile['email'],
            'url'               => $profile['pages']['contact'],
            'availableLanguage' => ['French', 'English'],
            'areaServed'        => 'FR',
        ],
    ];
    $data['sameAs']      = $profile['socials'];
    $data['knowsAbout']  = $profile['knows_about'];

    // Remove sensitive personal fields from public JSON-LD
    unset($data['birthDate'], $data['gender'], $data['pronouns']);

    return $data;
}, 20);

/**
 * 1c. Block unauthenticated public listing of /wp/v2/media to prevent
 *     enumeration of uploaded PDFs (CV, presentations, etc.) and images.
 */
add_filter('rest_pre_dispatch', function ($result, WP_REST_Server $server, WP_REST_Request $request) {
    $route = $request->get_route();
    if (preg_match('#^/wp/v2/media(/|$)#', $route) && !is_user_logged_in()) {
        return new WP_Error(
            'rest_forbidden',
            __('Accès restreint aux utilisateurs connectés.', 'tailpress'),
            ['status' => 403]
        );
    }
    return $result;
}, 10, 3);

add_filter('wpseo_schema_organization', function (array $data): array {
    $profile = portfolio_ai_profile();

    $data['url']         = $profile['url'];
    $data['description'] = $profile['description'];
    $data['email']       = $profile['email'];
    $data['address']     = [
        '@type'          => 'PostalAddress',
        'addressRegion'  => 'Normandie',
        'addressCountry' => 'FR',
    ];
    $data['sameAs']      = $profile['socials'];

    return $data;
}, 20);

/**
 * 1d. Clean French meta description for the Projects archive if none is set in Yoast.
 */
add_filter('wpseo_metadesc', function (string $desc): string {
    if ($desc === '' && is_post_type_archive('projet')) {
        return 'Découvrez les projets web, 3D, jeu vidéo, design et audiovisuel réalisés par Baptiste Saegaert, développeur web et étudiant ingénieur IMAC.';
    }
    return $desc;
}, 20);

/**
 * 2. WebMCP tools registration for in-browser AI agents (navigator.modelContext.registerTool).
 */
add_action('wp_footer', function () {
    $profile = portfolio_ai_profile();
    $config  = [
        'profile' => $profile,
        'restUrl' => esc_url_raw(rest_url('wp/v2/projet')),
    ];
    ?>
    <script>
    (function () {
        const SITE_DATA = <?php echo wp_json_encode($config, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>;

        function registerWebMcpTools() {
            const ctx = navigator.modelContext;
            if (!ctx || typeof ctx.registerTool !== 'function') {
                return;
            }
            if (window.__portfolioWebMcpRegistered) {
                return;
            }
            window.__portfolioWebMcpRegistered = true;

            const tools = [
                {
                    name: 'get_developer_profile',
                    description: 'Retourne le profil de Baptiste Saegaert, développeur web indépendant basé en Normandie pour entreprises, TPE/PME, mairies et associations.',
                    inputSchema: {
                        type: 'object',
                        properties: {},
                        additionalProperties: false
                    },
                    execute: async function () {
                        return SITE_DATA.profile;
                    }
                },
                {
                    name: 'get_contact_info',
                    description: 'Retourne les coordonnées lisibles par machine (email, page de contact, zone d’intervention en Normandie) pour contacter Baptiste Saegaert.',
                    inputSchema: {
                        type: 'object',
                        properties: {},
                        additionalProperties: false
                    },
                    execute: async function () {
                        return {
                            name: SITE_DATA.profile.name,
                            email: SITE_DATA.profile.email,
                            mailto: 'mailto:' + SITE_DATA.profile.email,
                            contactPage: SITE_DATA.profile.pages.contact,
                            legalPage: SITE_DATA.profile.pages.legal,
                            location: SITE_DATA.profile.location,
                            areaServed: SITE_DATA.profile.area_served
                        };
                    }
                },
                {
                    name: 'list_projects',
                    description: 'Liste les projets web réalisés par Baptiste Saegaert (titre, lien, slug).',
                    inputSchema: {
                        type: 'object',
                        properties: {
                            limit: {
                                type: 'number',
                                description: 'Nombre maximum de projets à retourner (1 à 20)',
                                default: 10
                            }
                        },
                        additionalProperties: false
                    },
                    execute: async function (args) {
                        const limit = Math.min(Math.max(Number(args && args.limit) || 10, 1), 20);
                        const res = await fetch(SITE_DATA.restUrl + '?per_page=' + limit + '&_fields=id,slug,title,link');
                        if (!res.ok) {
                            return { error: 'Impossible de récupérer les projets', status: res.status };
                        }
                        const items = await res.json();
                        return items.map(function (item) {
                            return {
                                id: item.id,
                                slug: item.slug,
                                title: item.title && item.title.rendered ? item.title.rendered : '',
                                url: item.link
                            };
                        });
                    }
                }
            ];

            tools.forEach(function (tool) {
                try {
                    ctx.registerTool(tool);
                } catch (err) {
                    // Ignore duplicate or unsupported registration errors silently.
                }
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', registerWebMcpTools);
        } else {
            registerWebMcpTools();
        }
    })();
    </script>
    <?php
}, 30);

/**
 * 3. Markdown content negotiation when an agent requests Accept: text/markdown
 *    or ?format=markdown.
 */
function portfolio_ai_wants_markdown(): bool
{
    if (is_admin() || wp_doing_ajax() || wp_doing_cron()) {
        return false;
    }

    if (isset($_GET['format']) && strtolower(sanitize_text_field(wp_unslash($_GET['format']))) === 'markdown') {
        return true;
    }

    $accept = isset($_SERVER['HTTP_ACCEPT']) ? strtolower(sanitize_text_field(wp_unslash($_SERVER['HTTP_ACCEPT']))) : '';
    if ($accept !== '' && str_contains($accept, 'text/markdown')) {
        return true;
    }

    return false;
}

function portfolio_ai_html_to_markdown(string $html): string
{
    $text = preg_replace('/<(script|style)[^>]*>.*?<\/\1>/is', '', $html);
    $text = preg_replace('/<h1[^>]*>(.*?)<\/h1>/is', "\n# $1\n\n", $text);
    $text = preg_replace('/<h2[^>]*>(.*?)<\/h2>/is', "\n## $1\n\n", $text);
    $text = preg_replace('/<h3[^>]*>(.*?)<\/h3>/is', "\n### $1\n\n", $text);
    $text = preg_replace('/<a[^>]+href=["\']([^"\']+)["\'][^>]*>(.*?)<\/a>/is', '[$2]($1)', $text);
    $text = preg_replace('/<li[^>]*>(.*?)<\/li>/is', "- $1\n", $text);
    $text = preg_replace('/<(br|\/p|\/div|\/section|\/article)[^>]*>/i', "\n\n", $text);
    $text = wp_strip_all_tags($text);
    $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $text = preg_replace("/\n{3,}/", "\n\n", $text);

    return trim($text);
}

add_action('template_redirect', function () {
    // Advertise Accept negotiation for caching proxies & agents.
    if (!headers_sent()) {
        header('Vary: Accept', false);
    }

    if (!portfolio_ai_wants_markdown()) {
        return;
    }

    $profile = portfolio_ai_profile();
    $lines   = [];

    if (is_front_page() || is_home()) {
        $lines[] = '# ' . $profile['name'] . ' — Développeur web en Normandie';
        $lines[] = '';
        $lines[] = '> ' . $profile['description'];
        $lines[] = '';
        $lines[] = '## Prestations';
        foreach ($profile['services'] as $service) {
            $lines[] = '- **' . $service['name'] . '** : ' . $service['description'];
        }
        $lines[] = '';
        $lines[] = '## Zone d’intervention';
        $lines[] = implode(', ', $profile['area_served']) . '.';
        $lines[] = '';
        $lines[] = '## Projets récents';
        $projects = get_posts([
            'post_type'      => 'projet',
            'post_status'    => 'publish',
            'posts_per_page' => 10,
            'orderby'        => 'date',
            'order'          => 'DESC',
        ]);
        foreach ($projects as $project) {
            $lines[] = '- [' . html_entity_decode(get_the_title($project), ENT_QUOTES | ENT_HTML5, 'UTF-8') . '](' . get_permalink($project) . ')';
        }
        $lines[] = '';
        $lines[] = '## Liens utiles';
        $lines[] = '- [À propos](' . $profile['pages']['about'] . ')';
        $lines[] = '- [Projets](' . $profile['pages']['projets'] . ')';
        $lines[] = '- [Contact](' . $profile['pages']['contact'] . ')';
        $lines[] = '- [Mentions légales](' . $profile['pages']['legal'] . ')';
        $lines[] = '- [llms.txt](' . $profile['pages']['llms'] . ')';
        $lines[] = '';
        $lines[] = '## Contact';
        $lines[] = '- Email : [' . $profile['email'] . '](mailto:' . $profile['email'] . ')';
    } elseif (is_post_type_archive('projet')) {
        $lines[] = '# Projets — ' . $profile['name'];
        $lines[] = '';
        $lines[] = '> Sélection de projets web réalisés par ' . $profile['name'] . ', développeur web en Normandie.';
        $lines[] = '';
        $projects = get_posts([
            'post_type'      => 'projet',
            'post_status'    => 'publish',
            'posts_per_page' => 50,
        ]);
        foreach ($projects as $project) {
            $lines[] = '- [' . html_entity_decode(get_the_title($project), ENT_QUOTES | ENT_HTML5, 'UTF-8') . '](' . get_permalink($project) . ')';
        }
    } elseif (is_singular()) {
        $post_id = get_queried_object_id();
        $post    = get_post($post_id);
        $title   = $post ? html_entity_decode(get_the_title($post), ENT_QUOTES | ENT_HTML5, 'UTF-8') : get_bloginfo('name');
        $lines[] = '# ' . $title;
        $lines[] = '';
        $excerpt = $post ? wp_strip_all_tags(get_the_excerpt($post)) : '';
        if ($excerpt !== '') {
            $lines[] = '> ' . $excerpt;
            $lines[] = '';
        }
        $content = $post ? apply_filters('the_content', $post->post_content) : '';
        $md_body = portfolio_ai_html_to_markdown($content);
        if ($md_body !== '') {
            $lines[] = $md_body;
            $lines[] = '';
        }
        $lines[] = '---';
        $lines[] = 'Auteur : ' . $profile['name'] . ' — Développeur web basé en Normandie';
        $lines[] = 'Contact : [' . $profile['email'] . '](mailto:' . $profile['email'] . ')';
    } else {
        $lines[] = '# ' . get_bloginfo('name');
        $lines[] = '';
        $lines[] = '> ' . $profile['description'];
        $lines[] = '';
        $lines[] = '- [Accueil](' . $profile['pages']['home'] . ')';
        $lines[] = '- [Contact](' . $profile['pages']['contact'] . ')';
    }

    $output = implode("\n", $lines) . "\n";

    status_header(200);
    header('Content-Type: text/markdown; charset=UTF-8');
    header('X-Robots-Tag: all');
    echo $output;
    exit;
}, 1);

/**
 * 4. Lightweight MCP JSON-RPC endpoint backing /.well-known/mcp/server-card.json
 *    URL: /wp-json/portfolio/v1/mcp
 */
add_action('rest_api_init', function () {
    register_rest_route('portfolio/v1', '/mcp', [
        'methods'             => ['GET', 'POST'],
        'permission_callback' => '__return_true',
        'callback'            => function (WP_REST_Request $request) {
            $profile = portfolio_ai_profile();

            if ($request->get_method() === 'GET') {
                return new WP_REST_Response([
                    'name'        => 'baptiste-saegaert-portfolio',
                    'version'     => '1.0.0',
                    'description' => $profile['description'],
                    'endpoint'    => rest_url('portfolio/v1/mcp'),
                    'capabilities' => [
                        'tools' => new stdClass(),
                    ],
                ], 200);
            }

            $body   = $request->get_json_params() ?: [];
            $id     = $body['id'] ?? null;
            $method = $body['method'] ?? '';
            $params = $body['params'] ?? [];

            if ($method === 'initialize') {
                return new WP_REST_Response([
                    'jsonrpc' => '2.0',
                    'id'      => $id,
                    'result'  => [
                        'protocolVersion' => '2025-03-26',
                        'capabilities'    => [
                            'tools' => new stdClass(),
                        ],
                        'serverInfo'      => [
                            'name'    => 'baptiste-saegaert-portfolio',
                            'version' => '1.0.0',
                        ],
                    ],
                ], 200);
            }

            if ($method === 'tools/list') {
                return new WP_REST_Response([
                    'jsonrpc' => '2.0',
                    'id'      => $id,
                    'result'  => [
                        'tools' => [
                            [
                                'name'        => 'get_developer_profile',
                                'description' => 'Profil, prestations et zone d’intervention de Baptiste Saegaert (développeur web basé en Normandie).',
                                'inputSchema' => [
                                    'type'       => 'object',
                                    'properties' => new stdClass(),
                                ],
                            ],
                            [
                                'name'        => 'get_contact_info',
                                'description' => 'Coordonnées de contact (email, pages Contact et Mentions légales, zone d’intervention).',
                                'inputSchema' => [
                                    'type'       => 'object',
                                    'properties' => new stdClass(),
                                ],
                            ],
                            [
                                'name'        => 'list_projects',
                                'description' => 'Liste les projets web publiés sur le portfolio.',
                                'inputSchema' => [
                                    'type'       => 'object',
                                    'properties' => new stdClass(),
                                ],
                            ],
                        ],
                    ],
                ], 200);
            }

            if ($method === 'tools/call') {
                $tool_name = $params['name'] ?? '';
                if ($tool_name === 'get_developer_profile') {
                    $payload = $profile;
                } elseif ($tool_name === 'get_contact_info') {
                    $payload = [
                        'name'        => $profile['name'],
                        'email'       => $profile['email'],
                        'mailto'      => 'mailto:' . $profile['email'],
                        'contactPage' => $profile['pages']['contact'],
                        'legalPage'   => $profile['pages']['legal'],
                        'location'    => $profile['location'],
                        'areaServed'  => $profile['area_served'],
                    ];
                } elseif ($tool_name === 'list_projects') {
                    $projects = get_posts([
                        'post_type'      => 'projet',
                        'post_status'    => 'publish',
                        'posts_per_page' => 20,
                    ]);
                    $payload = array_map(function ($p) {
                        return [
                            'id'    => $p->ID,
                            'slug'  => $p->post_name,
                            'title' => html_entity_decode(get_the_title($p), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
                            'url'   => get_permalink($p),
                        ];
                    }, $projects);
                } else {
                    return new WP_REST_Response([
                        'jsonrpc' => '2.0',
                        'id'      => $id,
                        'error'   => [
                            'code'    => -32601,
                            'message' => 'Unknown tool: ' . $tool_name,
                        ],
                    ], 404);
                }

                return new WP_REST_Response([
                    'jsonrpc' => '2.0',
                    'id'      => $id,
                    'result'  => [
                        'content' => [
                            [
                                'type' => 'text',
                                'text' => wp_json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT),
                            ],
                        ],
                    ],
                ], 200);
            }

            return new WP_REST_Response([
                'jsonrpc' => '2.0',
                'id'      => $id,
                'error'   => [
                    'code'    => -32601,
                    'message' => 'Method not found',
                ],
            ], 404);
        },
    ]);
});

/**
 * 5. robots.txt filter fallback adding Content-Signal for AI search/input/training.
 */
add_filter('robots_txt', function (string $output): string {
    if (stripos($output, 'Content-Signal:') !== false) {
        return $output;
    }

    $signal = "\nContent-Signal: search=yes, ai-input=yes, ai-train=yes\n";
    if (preg_match('/User-agent:\s*\*/i', $output)) {
        return preg_replace('/(User-agent:\s*\*[^\n]*\n)/i', '$1' . "Content-Signal: search=yes, ai-input=yes, ai-train=yes\n", $output, 1);
    }

    return "User-agent: *\n" . $signal . "\n" . $output;
}, 99);
