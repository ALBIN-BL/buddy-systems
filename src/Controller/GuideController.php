<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class GuideController extends AbstractController
{
    private $client;

    public function __construct(HttpClientInterface $client)
    {
        $this->client = $client;
    }

    #[Route('/guide', name: 'app_guide')]
    public function index(CacheInterface $cache): Response
    {
        // Allow 120 seconds for loading
        set_time_limit(120);

        // Visits (Static)
        $visits = [
            ['name' => 'Cathédrale Notre-Dame', 'image' => 'guide/cathedral_reims.png'],
            ['name' => 'Palais du Tau', 'image' => 'guide/palace_tau.png'],
            ['name' => 'Basilique Saint-Rémi', 'image' => 'guide/basilica_saint_remi.png'],
            ['name' => 'Caves et Champagne', 'image' => 'guide/cellars_and_champagne.png'],
        ];

        // Coordinated town hall (center of Reims)
        $town_hall = [
            'latitude' => 49.258329,
            'longitude' => 4.031696,
        ];

        // List of banned
        $blacklistNames = [
            'Square Jean de La Fontaine',
            'LaserAddict',
            'Espace de loisirs Orgeval',
            'Le Saint-Valentin',
            'jardin de l\'espace culturel',
        ];

        // Adding manually when the API does not find it
        $manualPlaces = [
            'Recommandation' => [
                ['name' => 'Cathédrale Notre-Dame de Reims', 'lat' => 49.25341, 'lng' => 4.0331],
                ['name' => 'Palais du Tau', 'lat' => 49.25311, 'lng' => 4.0341],
                ['name' => 'Basilique Saint-Remi', 'lat' => 49.24312, 'lng' => 4.04206],
            ],
            'Kartings' => [
                ['name' => 'Karting 51', 'lat' => 49.2160298, 'lng' => 4.0627215],
                ['name' => 'Kart\'race', 'lat' => 49.2821734, 'lng' => 4.1358487],
            ],
            'Bowlings' => [
                ['name' => 'Colorbowl', 'lat' => 49.2399021, 'lng' => 3.9879362],
                ['name' => 'Plaza Bowling', 'lat' => 49.2548935, 'lng' => 3.9671468],
            ],
            'Laser Game & VR' => [
                ['name' => 'EVA Reims ', 'lat' => 49.2168126, 'lng' => 4.0638793],
                ['name' => 'Laser Game Evolution', 'lat' => 49.2274, 'lng' => 4.0536],
            ],
        ];

        /**
         * Definition of POI categories.
         *
         * Structure :
         * - group : Category name displayed to the user.
         * - icon  : visual representation.
         * - key   : Key of the column or tag in the database.
         * - value : Specific value sought.
         * - op    : Comparison operator for the query.
         */
        $categoriesDefinition = [
            ['group' => 'Recommandation',  'icon' => '⭐', 'key' => 'tourism', 'value' => 'wine_cellar',     'op' => '='],
            ['group' => 'Recommandation',  'icon' => '⭐', 'key' => 'craft',   'value' => 'winery',          'op' => '='],
            ['group' => 'Recommandation',  'icon' => '⭐', 'key' => 'museum',  'value' => 'wine',            'op' => '='],
            ['group' => 'Cinémas',         'icon' => '🎬', 'key' => 'amenity', 'value' => 'cinema',          'op' => '='],
            ['group' => 'Restaurants',     'icon' => '🍽️', 'key' => 'amenity', 'value' => 'restaurant',      'op' => '='],
            ['group' => 'Restaurants',     'icon' => '🍽️', 'key' => 'amenity', 'value' => 'fast_food',       'op' => '='],
            ['group' => 'Cafés',           'icon' => '☕', 'key' => 'amenity', 'value' => 'cafe',            'op' => '='],
            ['group' => 'Bars & Pubs',     'icon' => '🍺', 'key' => 'amenity', 'value' => 'bar',             'op' => '='],
            ['group' => 'Kartings',        'icon' => '🏎️', 'key' => 'sport',   'value' => 'karting',         'op' => '='],
            ['group' => 'Kartings',        'icon' => '🏎️', 'key' => 'sport',   'value' => 'kart',            'op' => '~'],
            ['group' => 'Musées',          'icon' => '🎨', 'key' => 'tourism', 'value' => 'museum',          'op' => '='],
            ['group' => 'Bowlings',        'icon' => '🎳', 'key' => 'leisure', 'value' => 'bowling_alley',   'op' => '='],
            ['group' => 'Parcs',           'icon' => '🌳', 'key' => 'leisure', 'value' => 'park',            'op' => '='],
            ['group' => 'Laser Game & VR', 'icon' => '🔫', 'key' => 'sport', 'value' => 'laser_tag',         'op' => '='],
        ];

        // Call from the API
        $cachedResult = $cache->get('guide_places_reims_overpass', function (ItemInterface $item) use ($categoriesDefinition, $town_hall, $manualPlaces, $blacklistNames) {
            $item->expiresAfter(3600 * 24);

            // Initialization of groups
            // We go through the lists to avoid duplicates, and we prepare the empty tables for the results of the API
            $finalOutputs = [];
            $errorMessage = null;
            foreach ($categoriesDefinition as $def) {
                $groupName = $def['group'];
                if (!isset($finalOutputs[$groupName])) {
                    $finalOutputs[$groupName] = [
                        'name' => $groupName,
                        'icon' => $def['icon'],
                        'coordinated' => [],
                        'sub_categories' => [],
                    ];
                }
            }

            // 2. Call API (Protected by Try/Catch)
            try {
                // throw new \Exception('Simulation of failure !');
                // Construction of the overpass request
                $queryParts = [];
                foreach ($categoriesDefinition as $cat) {
                    $queryParts[] = sprintf(
                        'nwr["%s"%s"%s"](around:6000, %s, %s);', // Radius of 6 km around the town hall
                        $cat['key'],
                        $cat['op'],
                        $cat['value'],
                        $town_hall['latitude'],
                        $town_hall['longitude']
                    );
                }

                $qlQuery = sprintf(
                    '[out:json][timeout:90]; // response in json and duration of the max calculation of 90 s
                    (
                      %s
                    );
                    out center;', // 'out center' Allows having a single point even for large buildings
                    implode("\n", $queryParts)
                );

                // Http call to the API
                $response = $this->client->request(
                    'GET',
                    'https://overpass-api.de/api/interpreter',
                    [
                        'query' => ['data' => $qlQuery],
                        'timeout' => 100, // PHP timeout aligned with that of the request
                    ]
                );

                $data = $response->toArray();
                $elements = $data['elements'] ?? [];

                // Processing API result
                foreach ($elements as $place) {
                    $tags = $place['tags'] ?? [];
                    $name = $tags['name'] ?? null;

                    // Blacklist Verification
                    if ($name && in_array($name, $blacklistNames)) {
                        continue;
                    }

                    // Coordinated recovery (API returns 'lon', we map to 'lng')
                    $lat = $place['lat'] ?? $place['center']['lat'] ?? null;
                    $lng = $place['lon'] ?? $place['center']['lon'] ?? null;

                    if ($name && $lat && $lng) {
                        // We are looking for which group this result belongs to
                        foreach ($categoriesDefinition as $def) {
                            $k = $def['key'];
                            $v = $def['value'];
                            $op = $def['op'];
                            $groupName = $def['group'];

                            $match = false;
                            // Check if the tags match the definition
                            if (isset($tags[$k])) {
                                if ('=' === $op && $tags[$k] === $v) {
                                    $match = true;
                                } elseif ('~' === $op && preg_match('/'.$v.'/i', $tags[$k])) {
                                    $match = true;
                                }
                            }

                            if ($match) {
                                // Duplicate check in current group
                                $exists = false;
                                foreach ($finalOutputs[$groupName]['coordinated'] as $existing) {
                                    if ($existing['name'] === $name) {
                                        $exists = true;
                                        break;
                                    }
                                }

                                if (!$exists) {
                                    $placeData = [
                                        'lat' => $lat,
                                        'lng' => $lng,
                                        'name' => $name,
                                    ];

                                    // Add the place to the main list for the map
                                    $finalOutputs[$groupName]['coordinated'][] = $placeData;

                                    // Specific logic for Restaurant sub-categories
                                    if ('Restaurants' === $groupName) {
                                        $subType = 'Brasserie';
                                        $cuisine = isset($tags['cuisine']) ? strtolower($tags['cuisine']) : '';
                                        $amenity = isset($tags['amenity']) ? strtolower($tags['amenity']) : '';
                                        $nameLower = strtolower($name);

                                        // Determine sub-category based on tags or name
                                        if ('fast_food' === $amenity
                                            || str_contains($cuisine, 'burger')
                                            || str_contains($cuisine, 'kebab')
                                            || str_contains($cuisine, 'sandwich')
                                            || str_contains($nameLower, 'quick')
                                            || str_contains($nameLower, 'mcdonald')
                                            || str_contains($nameLower, 'kfc')
                                            || str_contains($nameLower, 'burger king')
                                        ) {
                                            $subType = 'Fast Food';
                                        } elseif (str_contains($cuisine, 'pizza') || str_contains($cuisine, 'italian')) {
                                            $subType = 'Pizzeria';
                                        } elseif (str_contains($cuisine, 'asian') || str_contains($cuisine, 'chinese') || str_contains($cuisine, 'japanese') || str_contains($cuisine, 'sushi')) {
                                            $subType = 'Asiatique';
                                        }

                                        // Add to the specific sub-category list
                                        $finalOutputs[$groupName]['sub_categories'][$subType][] = $placeData;
                                    }
                                }
                            }
                        }
                    }
                }
            } catch (\Exception $e) {
                $item->expiresAfter(60);
                $errorMessage = 'Une erreur technique empêche le chargement des lieux.';
            }

            // Manual injection
            foreach ($manualPlaces as $group => $places) {
                if (isset($finalOutputs[$group])) {
                    foreach ($places as $manualPlace) {
                        // Check for strict duplicates to avoid adding it if the API already found it
                        $strictDuplicate = false;
                        foreach ($finalOutputs[$group]['coordinated'] as $apiPlace) {
                            if ($apiPlace['name'] === $manualPlace['name']) {
                                $strictDuplicate = true;
                                break;
                            }
                        }

                        if (!$strictDuplicate) {
                            // Add the manual place to the main list
                            $finalOutputs[$group]['coordinated'][] = $manualPlace;

                            // Specific logic for Restaurant sub-categories for manual places
                            if ('Restaurants' === $group) {
                                $subType = 'Autres'; // Default sub-category
                                $nameLower = strtolower($manualPlace['name']);

                                // Add to the specific sub-category list
                                if (str_contains($nameLower, 'quick')
                                    || str_contains($nameLower, 'mcdonald')
                                    || str_contains($nameLower, 'kfc')
                                    || str_contains($nameLower, 'burger')) {
                                    $subType = 'Fast Food';
                                }

                                $finalOutputs[$group]['sub_categories'][$subType][] = $manualPlace;
                            }
                        }
                    }
                }
            }

            return [
                'data' => array_values($finalOutputs),
                'error' => $errorMessage,
            ];
        });

        // Render the template with visits, API/Manual results, and map center
        return $this->render('guide/index.html.twig', [
            'visits' => $visits,
            'outputs' => $cachedResult['data'],
            'town_hall' => $town_hall,
            'api_error' => $cachedResult['error'],
        ]);
    }
}
