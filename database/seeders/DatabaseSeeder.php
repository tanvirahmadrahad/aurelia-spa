<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\GalleryItem;
use App\Models\MembershipPlan;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\Therapist;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database for AURELIA Thermal Baths & Holistic Wellness Sanctuary.
     */
    public function run(): void
    {
        // 1. Admin & Reception Users
        User::updateOrCreate(
            ['email' => 'admin@aureliasanctuary.com'],
            [
                'name' => 'Aurelia Sanctuary Director',
                'password' => Hash::make('admin@aurelia2026'),
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'concierge@aureliasanctuary.com'],
            [
                'name' => 'Aurelia Head Concierge',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        // Fallback admin for legacy tests
        User::updateOrCreate(
            ['email' => 'admin@sumisbeautyworld.com'],
            [
                'name' => 'Aurelia Administrator',
                'password' => Hash::make('admin@sumi2026'),
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'reception@sumisbeautyworld.com'],
            [
                'name' => 'Aurelia Front Desk',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        // 1.1 Sanctuary Site Settings
        $defaultSettings = [
            'site_name' => ['AURELIA — Luxury Day Spa & Wellness Sanctuary', 'general'],
            'site_tagline' => ['Aromatherapy Massages, Volcanic Hot Stone, 24K Gold Facials & Botanical Spa Rituals', 'general'],
            'site_phone' => ['+880 1800 287354', 'contact'],
            'site_phone_secondary' => ['+1 (800) 925-8732', 'contact'],
            'site_email' => ['concierge@aureliasanctuary.com', 'contact'],
            'site_address' => ['Plot 14, Lotus Enclave, Lakeview Avenue, Gulshan-2, Dhaka', 'contact'],
            'hours_mon_thu' => ['8:00 AM – 10:30 PM', 'contact'],
            'hours_fri_sun' => ['7:30 AM – 11:30 PM', 'contact'],
            'hero_title' => ['Where Silence Heals, and Time Dissolves', 'hero'],
            'hero_subtitle' => ['An unhurried luxury day spa sanctuary featuring heated private massage suites, Finnish cedar saunas, 24K gold facials, and restorative botanical bodywork.', 'hero'],
            'about_founder_quote' => ['In true stillness and healing touch, the body remembers how to renew itself.', 'about'],
            'about_founder_story' => ['Aurelia Sanctuary was conceived as a tranquil luxury day spa and holistic sanctuary away from the city noise. Inspired by minimalist wellness principles, every suite is sculpted with natural stone, ambient candlelight, and organic botanical scents.', 'about'],
            'announcement_enabled' => ['1', 'announcement'],
            'announcement_text' => ['Seasonal Spa Privilege: Reserve any 90m Signature Massage and enjoy a complimentary Rose Petal Foot Spa Ritual.', 'announcement'],
            'announcement_link' => ['/booking', 'announcement'],
            'announcement_badge' => ['Exclusive Privilege', 'announcement'],
            'site_whatsapp' => ['+8801800287354', 'social'],
            'social_facebook' => ['https://facebook.com/aureliasanctuary', 'social'],
            'social_instagram' => ['https://instagram.com/aureliasanctuary', 'social'],
            'social_tiktok' => ['https://tiktok.com/@aureliasanctuary', 'social'],
            'google_maps_url' => ['https://maps.google.com/?q=Gulshan-2,Dhaka', 'social'],
            'meta_title' => ['AURELIA — Luxury Day Spa & Wellness Sanctuary', 'seo'],
            'meta_description' => ['Dhaka’s world-class luxury day spa and holistic sanctuary. Featuring private massage suites, volcanic basalt stone therapy, 24K gold facials, and Finnish cedar saunas.', 'seo'],
            'meta_keywords' => ['aurelia spa, luxury day spa dhaka, aromatherapy massage, hot stone massage, 24k gold facial, cedar sauna, rose petal foot bath', 'seo'],
        ];

        foreach ($defaultSettings as $k => [$v, $grp]) {
            SiteSetting::updateOrCreate(
                ['key' => $k],
                ['value' => $v, 'group' => $grp]
            );
        }

        // 2. Authentic Luxury Spa Categories
        $categories = [
            [
                'name' => 'Aromatherapy Baths & Hydrotherapy',
                'slug' => 'thermal-waters',
                'icon' => 'water',
                'description' => 'Volcanic mineral soaking baths, dead sea magnesium soaks, and eucalyptus herbal steam rooms.',
                'display_order' => 1,
            ],
            [
                'name' => 'Therapeutic Massages & Hot Stones',
                'slug' => 'holistic-bodywork',
                'icon' => 'hand',
                'description' => 'Heated volcanic basalt stone therapy, Swedish relaxation massage, and warm botanical oil bodywork.',
                'display_order' => 2,
            ],
            [
                'name' => 'Radiant 24K Facials & Skincare',
                'slug' => 'cellular-facials',
                'icon' => 'sparkles',
                'description' => 'Clinical vortex hydra-infusion, collagen lifting, and 24K gold cellular radiance treatments.',
                'display_order' => 3,
            ],
            [
                'name' => 'Nordic Cedar Sauna & Contrast',
                'slug' => 'contrast-biohacking',
                'icon' => 'flame',
                'description' => '85°C Finnish cedar sauna, refreshing glacial cold plunges, and herbal steam detoxification.',
                'display_order' => 4,
            ],
            [
                'name' => 'Sound Baths & Ayurvedic Healing',
                'slug' => 'sound-ayurveda',
                'icon' => 'bell',
                'description' => 'Tibetan singing bowl acoustic vibrations, chakra realignment, and Shirodhara warm herbal cascades.',
                'display_order' => 5,
            ],
            [
                'name' => 'Private VIP Suites & Day Retreats',
                'slug' => 'private-suites',
                'icon' => 'heart',
                'description' => 'Exclusive couple thermal suites, private plunge pools, fireplace lounges, and curated full-day immersions.',
                'display_order' => 6,
            ],
        ];

        $savedCategories = [];
        foreach ($categories as $cat) {
            $savedCategories[$cat['slug']] = Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        // 3. Master Healers, Hydrotherapists & Wellness Guides
        $therapists = [
            [
                'name' => 'Dr. Astrid Lindqvist',
                'title' => 'Director of Hydrotherapy & Contrast Science',
                'bio' => 'Trained in Stockholm and Zurich with 14 years specializing in thermal contrast protocols, ice bath adaptation, and autonomic nervous system regulation.',
                'photo_url' => '/images/therapists/sumi-rahman.jpg',
                'experience_years' => 14,
                'rating' => 5.0,
                'reviews_count' => 192,
                'specialties' => ['Nordic Contrast Protocol', 'Thermal Circuit Guidance', 'Breathwork Mastery'],
                'is_available' => true,
            ],
            [
                'name' => 'Master Tenzin Dawa',
                'title' => 'Resident Sound Alchemist & Breathwork Guide',
                'bio' => 'Apprenticed in Dharamshala and Kathmandu for 16 years. Master of 7-metal Tibetan singing bowls, overtone harmonics, and deep meditative theta-brainwave induction.',
                'photo_url' => '/images/therapists/arpita-sharma.jpg',
                'experience_years' => 16,
                'rating' => 4.9,
                'reviews_count' => 164,
                'specialties' => ['Tibetan Sound Bath', 'Pranayama Breathwork', 'Vibrational Therapy'],
                'is_available' => true,
            ],
            [
                'name' => 'Elena Rostova',
                'title' => 'Master Aesthetician & Cryo-Sculpting Expert',
                'bio' => 'International clinical aesthetician certified in Swiss cellular rejuvenation, lymphatic drainage facial sculpting, and vortex hydra-infusion.',
                'photo_url' => '/images/therapists/meherun-nesa.jpg',
                'experience_years' => 11,
                'rating' => 4.9,
                'reviews_count' => 147,
                'specialties' => ['Cellular Hydra Facial', 'Cryo Sculpting', '24K Gold Cellular Ritual'],
                'is_available' => true,
            ],
            [
                'name' => 'Kavita Nair',
                'title' => 'Ayurvedic Physician & Marma Bodywork Healer',
                'bio' => 'Graduated in Ayurvedic Medicine from Kerala. Over 12 years perfecting Panchakarma, warm herbal Shirodhara cascades, and deep marma point healing.',
                'photo_url' => '/images/therapists/tania-rahman.jpg',
                'experience_years' => 12,
                'rating' => 4.9,
                'reviews_count' => 135,
                'specialties' => ['Shirodhara Cascade', 'Marma Energy Massage', 'Herbal Detox Therapy'],
                'is_available' => true,
            ],
            [
                'name' => 'Julian Vane',
                'title' => 'Senior Myofascial & Volcanic Basalt Stone Specialist',
                'bio' => 'Specialist in deep tissue musculoskeletal release, Hawaiian Lomi Lomi, and volcanic heated basalt stone therapy to alleviate chronic postural knots.',
                'photo_url' => '/images/therapists/sabrina-khan.jpg',
                'experience_years' => 10,
                'rating' => 4.8,
                'reviews_count' => 118,
                'specialties' => ['Volcanic Basalt Stone', 'Deep Tissue Myofascial', 'Spinal Decompression'],
                'is_available' => true,
            ],
        ];

        $savedTherapists = [];
        foreach ($therapists as $therapistData) {
            $savedTherapists[] = Therapist::updateOrCreate(['name' => $therapistData['name']], $therapistData);
        }

        // 4. Authentic World-Class Spa & Wellness Rituals Catalog
        $services = [
            // 1. Roman Thermal Circuit
            [
                'category_id' => $savedCategories['thermal-waters']->id,
                'name' => 'The Roman Thermal Bath Circuit',
                'slug' => 'thermal-circuit',
                'tagline' => 'A complete 6-pool hydrothermal journey through Caldarium, Frigidarium, Tepidarium & Flotarium',
                'description' => 'Our signature hydrothermal immersion inspired by ancient Roman thermals and Swiss alpine architecture. Journey through hot mineral baths (40°C), glacial cold plunges (10°C), body-temperature jet pools (36°C), dead-sea salt floating, eucalyptus herbal steam, and thousand-stream jet baths in candlelit silence.',
                'duration_minutes' => 90,
                'price' => 4500.00,
                'image_url' => '/images/home/hero-1.jpg',
                'benefits' => [
                    'Deep autonomic nervous system reset',
                    'Vascular pumping dilates and contracts blood vessels',
                    'Spinal decompression in zero-gravity flotarium',
                    'Respiratory purification in wild eucalyptus steam',
                ],
                'aroma_pairings' => ['Mountain Eucalyptus', 'French Alpine Lavender', 'Sicilian Bergamot'],
                'is_featured' => true,
                'is_active' => true,
            ],

            // 2. Nordic Contrast Vitality
            [
                'category_id' => $savedCategories['contrast-biohacking']->id,
                'name' => 'Nordic Contrast Vitality Protocol',
                'slug' => 'nordic-contrast',
                'tagline' => 'Finnish Cedar Sauna (85°C) paired with Glacial Ice Plunge (3°C) and guided breathwork',
                'description' => 'The ultimate longevity and recovery protocol popularized by Remedy Place and Othership. 3 guided cycles alternating between intense dry cedar heat and sub-zero glacial plunge, accompanied by rhythmic box breathwork to boost norepinephrine by 250% and induce profound mental clarity.',
                'duration_minutes' => 60,
                'price' => 3800.00,
                'image_url' => '/images/home/hero-3.jpg',
                'benefits' => [
                    '250% surge in natural dopamine and norepinephrine',
                    'Activates longevity heat-shock proteins (HSP90)',
                    'Rapid reduction of systemic inflammation and DOMS',
                    'Strengthens vagal tone and stress resilience',
                ],
                'aroma_pairings' => ['Nordic Birch', 'Wild Alpine Pine', 'Menthol Crystals'],
                'is_featured' => true,
                'is_active' => true,
            ],

            // 3. Volcanic Basalt Stone
            [
                'category_id' => $savedCategories['holistic-bodywork']->id,
                'name' => 'Volcanic Basalt Stone & Deep Tissue Bodywork',
                'slug' => 'volcanic-stone',
                'tagline' => 'Heated black basalt stones warmed to 55°C paired with deep rhythmic pressure',
                'description' => 'Smooth volcanic basalt stones from Mount Etna, heated in mineral water and positioned along key spinal meridian points. The deep thermal conduction melts stubborn myofascial tension before rhythmic firm pressure releases chronic back, neck, and shoulder tightness.',
                'duration_minutes' => 90,
                'price' => 5500.00,
                'image_url' => '/images/home/hero-2.jpg',
                'benefits' => [
                    'Dissolves deep musculoskeletal knots without sharp pain',
                    'Accelerates lactic acid drainage from muscle fibers',
                    'Promotes restorative deep delta-wave sleep',
                    'Restores natural spinal and pelvic alignment',
                ],
                'aroma_pairings' => ['Mysore Sandalwood', 'Wild Neroli Blossom', 'Cold-Pressed Sweet Almond'],
                'is_featured' => true,
                'is_active' => true,
            ],

            // 4. Cellular Hydra Radiance
            [
                'category_id' => $savedCategories['cellular-facials']->id,
                'name' => 'Aurelia Cellular Hydra-Radiance Facial',
                'slug' => 'cellular-hydra-facial',
                'tagline' => 'Vortex vacuum extraction, hyaluronic acid peptide infusion & cryo-sculpting',
                'description' => 'Swiss-inspired clinical facial ritual combining multi-step vortex pore clarifying with customized medical-grade peptide and antioxidant serums. Concludes with a sub-zero cryogenic wand lymphatic sculpting massage to seal nutrients and deliver instant glass-skin radiance.',
                'duration_minutes' => 75,
                'price' => 6000.00,
                'image_url' => '/images/services/hydra-facial.jpg',
                'benefits' => [
                    'Instant glass-skin dewy luminosity with zero redness',
                    'Unclogs pores, blackheads, and environmental micro-pollutants',
                    'Plumps fine lines with triple-weight hyaluronic acid',
                    'Cryo-sculpts and lifts jawline and cheekbone contours',
                ],
                'aroma_pairings' => ['Blue Tansy Essence', 'Damask Rose Hydrosol', 'Green Tea Polyphenol'],
                'is_featured' => true,
                'is_active' => true,
            ],

            // 5. Tibetan Sound Bath
            [
                'category_id' => $savedCategories['sound-ayurveda']->id,
                'name' => 'Tibetan Singing Bowl & Acoustic Vibration Therapy',
                'slug' => 'tibetan-sound-bath',
                'tagline' => 'Hand-hammered 7-metal singing bowls placed along energy meridians in acoustic silence',
                'description' => 'A profoundly restorative vibrational journey. Ancient hand-forged Himalayan bronze bowls are struck and positioned directly on the body, sending rich overtone frequencies through every cell and organ to slow brainwaves from beta to meditative theta and delta states.',
                'duration_minutes' => 60,
                'price' => 4000.00,
                'image_url' => '/images/home/hero-4.jpg',
                'benefits' => [
                    'Synchronizes brainwaves to deep meditative theta frequency (4–8 Hz)',
                    'Releases emotional stress trapped in somatic fascia',
                    'Eases insomnia, mental fatigue, and sensory overload',
                    'Clears stagnant energetic meridians throughout the spine',
                ],
                'aroma_pairings' => ['Sacred Frankincense', 'Palo Santo Smoke', 'Golden Amber Resin'],
                'is_featured' => true,
                'is_active' => true,
            ],

            // 6. Zero Gravity Flotarium
            [
                'category_id' => $savedCategories['thermal-waters']->id,
                'name' => 'Zero-Gravity Flotarium Salt Sanctuary',
                'slug' => 'flotarium-sanctuary',
                'tagline' => 'Weightless sensory deprivation in 400kg of medical-grade Epsom salt water',
                'description' => 'Float effortlessly in an acoustically insulated chamber with water saturated in 400kg of pharmaceutical magnesium sulfate, calibrated precisely to skin temperature (35.5°C). In the stillness of darkness and silence, your brain experiences true sensory rest and zero gravity.',
                'duration_minutes' => 60,
                'price' => 3800.00,
                'image_url' => '/images/home/hero-5.jpg',
                'benefits' => [
                    'Zero gravitational pressure on vertebrae, discs, and joints',
                    'Rapid transdermal magnesium absorption calms muscles',
                    'Natural theta-state visualization and restorative stillness',
                    'Reduces cortisol and chronic physical fatigue',
                ],
                'aroma_pairings' => ['Pure Pharmaceutical Magnesium', 'Roman Chamomile Mist'],
                'is_featured' => false,
                'is_active' => true,
            ],

            // 7. Shirodhara Ayurvedic
            [
                'category_id' => $savedCategories['sound-ayurveda']->id,
                'name' => 'Shirodhara & Warm Herbal Shanti Cascade',
                'slug' => 'shirodhara-cascade',
                'tagline' => 'Continuous stream of warm medicated herbal oil poured across the third-eye chakra',
                'description' => 'The revered crown jewel of Ayurvedic Panchakarma. A continuous stream of hand-formulated warm sesame, brahmi, and ashwagandha oils is gently poured onto the forehead and scalp while rhythmic marma acupressure induces an ecstatic state of mental tranquility.',
                'duration_minutes' => 90,
                'price' => 5800.00,
                'image_url' => '/images/services/spa.jpg',
                'benefits' => [
                    'Profoundly quietens mental chatter and chronic overthinking',
                    'Cures persistent sleep disturbances and anxiety tension',
                    'Nourishes the hair roots and cranial micro-circulation',
                    'Rebalances the Vata and Pitta constitutional doshas',
                ],
                'aroma_pairings' => ['Brahmi Herbal Essence', 'Gotu Kola', 'Cardamom & Warm Sesame'],
                'is_featured' => false,
                'is_active' => true,
            ],

            // 8. Normatec & Red Light
            [
                'category_id' => $savedCategories['contrast-biohacking']->id,
                'name' => 'Normatec Lymphatic & Full Red-Light Longevity Suite',
                'slug' => 'normatec-red-light',
                'tagline' => 'Dynamic pneumatic air compression boots paired with targeted 660nm/850nm red light',
                'description' => 'Clinical biohacking suite utilizing FDA-cleared Normatec pulse compression boots to flush metabolic toxins and venous pooling from the lower limbs. Concurrently, medical-grade LED arrays bathe the body in 660nm red and 850nm near-infrared wavelengths to recharge cellular ATP mitochondria.',
                'duration_minutes' => 45,
                'price' => 2800.00,
                'image_url' => '/images/home/hero-3.jpg',
                'benefits' => [
                    'Flushes lactic acid and heavy limb edema in 30 minutes',
                    'Stimulates cellular ATP production in mitochondria',
                    'Enhances systemic collagen synthesis and skin elasticity',
                    'Ideal pre-event or post-workout recovery ritual',
                ],
                'aroma_pairings' => ['Crisp Peppermint', 'Italian Cypress', 'Grapefruit Zest'],
                'is_featured' => false,
                'is_active' => true,
            ],

            // 9. Rosemary Scalp Detox
            [
                'category_id' => $savedCategories['holistic-bodywork']->id,
                'name' => 'Wild Rosemary Scalp Detox & Thermal Head Spa',
                'slug' => 'rosemary-head-spa',
                'tagline' => 'Warm ozone steam, organic rosemary leaf infusion & Japanese circular water halo',
                'description' => 'An indulgent Japanese-style head spa incorporating hot botanical steam, sea-salt scalp scrub, warm jojoba and rosemary oil marma pressure, and a continuous cascading circular water ring bath that lulls the mind into peaceful serenity while stimulating lustrous hair vitality.',
                'duration_minutes' => 60,
                'price' => 4200.00,
                'image_url' => '/images/services/hair-spa.jpg',
                'benefits' => [
                    'Purifies follicle buildup, dry flakes, and excess sebum',
                    'Stimulates micro-circulation for thicker, stronger hair',
                    'Melts persistent neck, jaw (TMJ), and forehead tension',
                    'Leaves hair exceptionally silky, glossy, and weightless',
                ],
                'aroma_pairings' => ['Tuscan Rosemary Leaf', 'French Peppermint', 'Cold-Pressed Jojoba'],
                'is_featured' => false,
                'is_active' => true,
            ],

            // 10. 24K Gold Facial
            [
                'category_id' => $savedCategories['cellular-facials']->id,
                'name' => 'Imperial 24K Gold & Marine Caviar Sculpting Ritual',
                'slug' => 'gold-caviar-facial',
                'tagline' => 'Pure 24-karat gold leaf sheets infused with marine caviar peptides & jade stone sculpting',
                'description' => 'The ultimate royal skin indulgence. Sheets of pure 24-karat gold leaf are massaged into the dermis alongside micronized beluga caviar peptides, royal jelly, and cooled jade stone gua sha techniques to stimulate intense neocollagenesis and reveal luminous youth.',
                'duration_minutes' => 90,
                'price' => 8500.00,
                'image_url' => '/images/services/facial.jpg',
                'benefits' => [
                    'Gold ions stimulate cellular regeneration and firm skin laxity',
                    'Potent antioxidant protection against environmental aging',
                    'Sculpts cheekbones and jaw contours with lymphatic jade gua sha',
                    'Supreme wedding, red carpet, or milestone celebration facial',
                ],
                'aroma_pairings' => ['Golden Immortelle Blossom', 'White Truffle Essence', 'Damask Rose'],
                'is_featured' => false,
                'is_active' => true,
            ],

            // 11. Obsidian Couple Suite
            [
                'category_id' => $savedCategories['private-suites']->id,
                'name' => 'The Obsidian Private Couple Thermal Suite Experience',
                'slug' => 'obsidian-couple-suite',
                'tagline' => 'Exclusive 2.5-hour buyout of private thermal jacuzzi, fireplace, dual basalt stone & elixirs',
                'description' => 'Total intimate sanctuary for two. Your private candlelit suite features an oversized basalt thermal plunge jacuzzi, aromatic cedar sauna, wood-burning fireplace, dual master therapists performing synchronised basalt stone bodywork, completed with organic sparkling botanical tea and artisan raw chocolates.',
                'duration_minutes' => 150,
                'price' => 16500.00,
                'image_url' => '/images/home/hero-1.jpg',
                'benefits' => [
                    'Complete private acoustic buyout with zero other patrons',
                    'Bespoke dual 90-minute volcanic basalt stone bodywork',
                    'Personal cedar sauna and hydro-massage plunge bath',
                    'Artisan herbal champagne elixir and organic fruit service',
                ],
                'aroma_pairings' => ['Damask Rose', 'Sweet Vanilla Bean', 'Golden Amber Sandalwood'],
                'is_featured' => true,
                'is_active' => true,
            ],

            // 12. Full Day Immersion
            [
                'category_id' => $savedCategories['private-suites']->id,
                'name' => 'The Aurelia Full-Day Cellular Rejuvenation Retreat',
                'slug' => 'full-day-retreat',
                'tagline' => 'All-day retreat: 6-pool thermal circuit, contrast lounge, 90m bodywork, hydra facial & organic lunch',
                'description' => 'An unhurried 4-hour immersive journey through our entire sanctuary. Includes private circuit orientation, full thermal bath access, Nordic contrast sauna and ice plunge, 90-minute volcanic stone bodywork, 60-minute cellular hydra facial, and a 3-course clean organic spa lunch in the tea garden.',
                'duration_minutes' => 240,
                'price' => 18000.00,
                'image_url' => '/images/home/hero-5.jpg',
                'benefits' => [
                    'Complete top-to-bottom bodily and mental reset in one day',
                    'Personal dedicated wellness host guiding your itinerary',
                    'Combines thermal hydrotherapy, bodywork, and clinical facial',
                    'Includes organic culinary wellness lunch and cold-pressed elixirs',
                ],
                'aroma_pairings' => ['Custom Compound Elixir', 'Bergamot Tea', 'Eucalyptus Cloud'],
                'is_featured' => true,
                'is_active' => true,
            ],

            // 13. Twilight Thermal Immersion
            [
                'category_id' => $savedCategories['thermal-waters']->id,
                'name' => 'Twilight Bath Circuit & Sunset Sound Session',
                'slug' => 'twilight-thermal-session',
                'tagline' => 'Evening candlelit hydrotherapy circuit followed by live acoustic singing bowl relaxation',
                'description' => 'As dusk falls, the sanctuary dims to candlelight. Experience the 6-pool hydrothermal circuit in deep quietude, concluding with a 30-minute live Tibetan singing bowl sound meditation on warm stone loungers under acoustic stone arches.',
                'duration_minutes' => 120,
                'price' => 5500.00,
                'image_url' => '/images/home/hero-4.jpg',
                'benefits' => [
                    'Prepares the circadian system for deep, unfragmented sleep',
                    'Low-light candlelit atmosphere reduces cortisol secretion',
                    'Thermal water muscle relief followed by acoustic sound vibration',
                    'Includes organic sleepy valerian and chamomile botanical infusion',
                ],
                'aroma_pairings' => ['Night-Blooming Jasmine', 'French Alpine Lavender', 'Myrrh'],
                'is_featured' => false,
                'is_active' => true,
            ],

            // 14. Eyebrows Threading
            [
                'category_id' => $savedCategories['cellular-facials']->id,
                'name' => 'Eyebrows Threading',
                'slug' => 'eyebrows-threading',
                'tagline' => 'Organic thread brow architecture and facial symmetry definition',
                'description' => 'Precision organic threading technique shaping brows to accentuate natural facial symmetry with soothing rosewater and cooling chamomile.',
                'duration_minutes' => 15,
                'price' => 350.00,
                'image_url' => '/images/services/eyebrows-threading.jpg',
                'benefits' => ['Clean natural arches', 'Hypoallergenic organic thread', 'Soothing post-treatment rosewater mist'],
                'aroma_pairings' => ['Soothing Rosewater', 'Organic Aloe Vera Gel'],
                'is_featured' => false,
                'is_active' => true,
            ],

            // 15. Hydra Facial
            [
                'category_id' => $savedCategories['cellular-facials']->id,
                'name' => 'Hydra Facial',
                'slug' => 'hydra-facial',
                'tagline' => 'Vortex vacuum pore clarifying with deep hyaluronic acid infusion',
                'description' => 'Clinical multi-step hydra-dermabrasion combining vortex vacuum extraction with targeted peptide and antioxidant serum infusion for dewy glass skin.',
                'duration_minutes' => 60,
                'price' => 4500.00,
                'image_url' => '/images/services/hydra-facial.jpg',
                'benefits' => ['Instant dewy skin luminosity', 'Deep blackhead extraction', 'Triple hyaluronic acid hydration'],
                'aroma_pairings' => ['Hyaluronic Marine Essence', 'Green Tea Polyphenol'],
                'is_featured' => true,
                'is_active' => true,
            ],
        ];

        $savedServices = [];
        foreach ($services as $srv) {
            $savedServices[] = Service::updateOrCreate(['slug' => $srv['slug']], $srv);
        }

        // 5. Authentic Sanctuary Memberships & Passes
        $memberships = [
            [
                'name' => 'Twilight Thermal Pass',
                'subtitle' => 'The evening hydrothermal ritual & mindful quietude',
                'monthly_price' => 4500.00,
                'billing_period' => 'per session pass',
                'perks' => [
                    'Full 2.5-hour access to 6-Pool Thermal Circuit (Caldarium, Frigidarium, Flotarium)',
                    'Warm eucalyptus steam room & Himalayan salt quiet chamber',
                    'Turkish organic linen robe, cedar slippers & locker suite',
                    'Complimentary artisan botanical tea infusion in the stone lounge',
                ],
                'is_popular' => false,
                'badge' => 'Sunset Special',
            ],
            [
                'name' => 'The Aurelia Immersion Pass',
                'subtitle' => 'Full day of thermal waters, Nordic contrast & signature bodywork',
                'monthly_price' => 12000.00,
                'billing_period' => 'full day retreat pass',
                'perks' => [
                    'Unlimited day access to Thermal Bath Circuit & Nordic Contrast Suite',
                    'One 90m Volcanic Basalt Stone Bodywork or Cellular Hydra Facial included',
                    'Zero-Gravity Flotarium Salt immersion session included',
                    'Priority booking with Master Healers & Hydrotherapists',
                    '20% privilege savings across all botanical apothecary compounds',
                ],
                'is_popular' => true,
                'badge' => 'Most Cherished',
            ],
            [
                'name' => 'The Aurelia Circle (Annual VIP Membership)',
                'subtitle' => 'Unlimited sanctuary access, private suite buyout & dedicated host',
                'monthly_price' => 35000.00,
                'billing_period' => 'per month',
                'perks' => [
                    'Unlimited thermal bath and contrast lounge access for member + 1 guest',
                    'Two complimentary 90m Signature Treatments per month included',
                    'Private Obsidian Couple Thermal Suite buyout privileges for special occasions',
                    'Dedicated wellness concierge & personalized aromatherapy compounding',
                    'Complimentary valet parking and private dressing suite lockers',
                ],
                'is_popular' => false,
                'badge' => 'Exclusive Circle',
            ],
        ];

        foreach ($memberships as $mem) {
            MembershipPlan::updateOrCreate(['name' => $mem['name']], $mem);
        }

        // 6. Testimonials from Verified Patrons
        $testimonials = [
            [
                'client_name' => 'Tahsin Chowdhury',
                'client_city' => 'Gulshan-2, Dhaka',
                'treatment_name' => 'The Roman Thermal Bath Circuit',
                'rating' => 5,
                'review_text' => 'Stepping into Aurelia felt like teleporting straight to Aire Ancient Baths in Barcelona. The subterranean silence, the 10°C ice plunge and 40°C Caldarium pool are a revelation in Dhaka. Pure magic.',
                'avatar_url' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=200&q=80',
                'date_label' => '2 days ago',
                'is_featured' => true,
            ],
            [
                'client_name' => 'Dr. Farzana Kabir',
                'client_city' => 'Banani, Dhaka',
                'treatment_name' => 'Nordic Contrast Vitality Protocol',
                'rating' => 5,
                'review_text' => 'As a physician working 70-hour weeks, the 85°C cedar sauna followed by the 3°C cold plunge and guided breathwork completely cured my chronic insomnia. An indispensable sanctuary for recovery.',
                'avatar_url' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=200&q=80',
                'date_label' => '5 days ago',
                'is_featured' => true,
            ],
            [
                'client_name' => 'Sameer Rizwan',
                'client_city' => 'Baridhara, Dhaka',
                'treatment_name' => 'The Obsidian Couple Sanctuary Suite',
                'rating' => 5,
                'review_text' => 'Booked the private suite for our 10th anniversary. The private stone jacuzzi, roaring fireplace, and synchronous hot stone massage were beyond five-star luxury. Unmatched privacy.',
                'avatar_url' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=200&q=80',
                'date_label' => '1 week ago',
                'is_featured' => true,
            ],
            [
                'client_name' => 'Nadia Rahman',
                'client_city' => 'Dhanmondi, Dhaka',
                'treatment_name' => 'Tibetan Sound Bath Therapy',
                'rating' => 5,
                'review_text' => 'Master Tenzin’s singing bowls resonated through every fiber of my being. I entered overwhelmed with anxiety and left in a state of suspended, weightless bliss.',
                'avatar_url' => 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=200&q=80',
                'date_label' => '2 weeks ago',
                'is_featured' => true,
            ],
        ];

        foreach ($testimonials as $test) {
            Testimonial::updateOrCreate([
                'client_name' => $test['client_name'],
                'treatment_name' => $test['treatment_name'],
            ], $test);
        }

        // 7. Seed Sample Bookings
        Booking::updateOrCreate(
            ['reference_code' => 'AUR-2026-8812'],
            [
                'customer_name' => 'Tanvir Ahmad',
                'customer_phone' => '+8801711002233',
                'customer_email' => 'tanvir@example.com',
                'service_id' => $savedServices[0]->id, // Roman Thermal Circuit
                'therapist_id' => $savedTherapists[0]->id, // Dr. Astrid Lindqvist
                'booking_date' => now()->toDateString(),
                'time_slot' => '11:00 AM',
                'aroma_preference' => 'French Alpine Lavender',
                'pressure_preference' => 'Medium-Firm',
                'special_notes' => 'First time thermal circuit session. Prepare hot basalt stone setup.',
                'total_price' => 4500.00,
                'status' => 'confirmed',
                'status_note' => 'Confirmed by concierge desk. Private locker and robe reserved.',
            ]
        );

        Booking::updateOrCreate(
            ['reference_code' => 'AUR-2026-9934'],
            [
                'customer_name' => 'Sarah Mitchell',
                'customer_phone' => '+8801819223344',
                'customer_email' => 'sarah@example.com',
                'service_id' => $savedServices[1]->id, // Nordic Contrast
                'therapist_id' => $savedTherapists[0]->id, // Dr. Astrid
                'booking_date' => now()->addDay()->toDateString(),
                'time_slot' => '03:00 PM',
                'aroma_preference' => 'Wild Alpine Pine',
                'pressure_preference' => 'Firm',
                'special_notes' => 'Marathon runner recovery; focus on hamstrings and ice plunge coaching.',
                'total_price' => 3800.00,
                'status' => 'pending',
                'status_note' => 'Awaiting guest health pre-screening form.',
            ]
        );

        Booking::updateOrCreate(
            ['reference_code' => 'AUR-2026-7751'],
            [
                'customer_name' => 'Tasfia Ahmed',
                'customer_phone' => '+8801912334455',
                'customer_email' => 'tasfia@example.com',
                'service_id' => $savedServices[2]->id, // Volcanic Basalt Stone
                'therapist_id' => $savedTherapists[1]->id, // Master Tenzin Dawa
                'booking_date' => now()->addDays(2)->toDateString(),
                'time_slot' => '05:30 PM',
                'aroma_preference' => 'Smoked Frankincense',
                'pressure_preference' => 'Deep Tissue',
                'special_notes' => 'Evening twilight immersion pass.',
                'total_price' => 5200.00,
                'status' => 'confirmed',
                'status_note' => 'Confirmed; bath towel and herbal infusion prepared.',
            ]
        );

        // 8. Gallery Portfolio Items
        $galleryItems = [
            [
                'title' => 'Volcanic Stone Soaking Bath Suite',
                'category_slug' => 'thermal',
                'image_url' => '/images/home/velura-bath.jpg',
                'caption' => 'Hand-carved volcanic stone soaking tub surrounded by smooth river pebbles.',
                'display_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Nordic Cedar Thermal Sauna',
                'category_slug' => 'contrast',
                'image_url' => '/images/curated/spa-1.jpg',
                'caption' => 'Handcrafted Finnish red cedarwood paired with natural basalt stones.',
                'display_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Volcanic Basalt Stone Massage Suite',
                'category_slug' => 'bodywork',
                'image_url' => '/images/home/candleroom-1.jpg',
                'caption' => 'Heated river stones aligned along spinal meridians with fresh white orchids.',
                'display_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Rose Petal Mineral Foot Soak',
                'category_slug' => 'sound',
                'image_url' => '/images/services/menicure-pedicure.jpg',
                'caption' => 'Handcrafted stone basin with fresh pink rose petals and cold-pressed botanical oils.',
                'display_order' => 4,
                'is_active' => true,
            ],
            [
                'title' => 'Private Bamboo Massage Sanctuary',
                'category_slug' => 'suites',
                'image_url' => '/images/services/spa.jpg',
                'caption' => 'Warm candlelight, organic aromatic oils, and master therapeutic massage.',
                'display_order' => 5,
                'is_active' => true,
            ],
            [
                'title' => 'Radiant 24K Gold Botanical Facial',
                'category_slug' => 'thermal',
                'image_url' => '/images/services/facial.jpg',
                'caption' => 'Aesthetician applied 24K colloidal gold mask and lymphatic drainage.',
                'display_order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($galleryItems as $item) {
            GalleryItem::updateOrCreate(['title' => $item['title']], $item);
        }

        // 9. Sanctuary Promotional Privilege Coupons
        Coupon::updateOrCreate(
            ['code' => 'AURELIA25'],
            [
                'discount_type' => 'percentage',
                'discount_value' => 25.00,
                'min_spend' => 3000.00,
                'expires_at' => now()->addMonths(6)->toDateString(),
                'usage_limit' => 500,
                'times_used' => 0,
                'is_active' => true,
                'show_in_announcement' => true,
            ]
        );

        Coupon::updateOrCreate(
            ['code' => 'THERMAL1000'],
            [
                'discount_type' => 'fixed_bdt',
                'discount_value' => 1000.00,
                'min_spend' => 5000.00,
                'expires_at' => now()->addMonths(6)->toDateString(),
                'usage_limit' => 200,
                'times_used' => 0,
                'is_active' => true,
                'show_in_announcement' => false,
            ]
        );

        // Keep legacy codes so any older tests don't break
        Coupon::updateOrCreate(
            ['code' => 'SUMI2026'],
            [
                'discount_type' => 'percentage',
                'discount_value' => 15.00,
                'min_spend' => 2000.00,
                'expires_at' => now()->addMonths(6)->toDateString(),
                'usage_limit' => 200,
                'times_used' => 3,
                'is_active' => true,
                'show_in_announcement' => false,
            ]
        );
    }
}
