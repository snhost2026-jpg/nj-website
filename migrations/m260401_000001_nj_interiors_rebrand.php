<?php

use yii\db\Migration;

/**
 * Transforms existing database content from legacy branding to NJ Interiors.
 *
 * Run: php yii migrate
 */
class m260401_000001_nj_interiors_rebrand extends Migration
{
    public function safeUp()
    {
        $now = date('Y-m-d H:i:s');
        $j = static fn($v) => json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        // 1. Update global site settings (remove legacy branding & contact info)
        $this->update('{{%site_settings}}', [
            'company_name' => 'NJ Interiors',
            'tagline' => 'Crafting Luxury with Care.',
            'owner_name' => 'Nitesh Jangda',
            'phone_primary' => '',
            'phone_secondary' => '',
            'whatsapp_number' => '',
            'email' => '',
            'address' => 'Bhubaneswar, Odisha, India',
            'working_hours' => 'Mon – Sat · 10:00 AM – 7:30 PM',
            'map_embed_url' => 'https://www.google.com/maps?q=Bhubaneswar,Odisha,India&output=embed',
            'facebook_url' => '',
            'instagram_url' => '',
            'footer_text' => 'Established in 2016 in Bhubaneswar, NJ Interiors blends four generations of craftsmanship with contemporary residential and commercial interior architecture.',
            'meta_title' => 'NJ Interiors | Luxury Interior Designers in Bhubaneswar',
            'meta_description' => 'Discover NJ Interiors, a Bhubaneswar-based interior design studio established in 2016, blending generations of craftsmanship with modern residential and commercial design.',
        ]);

        // 2. Update admin user placeholder email if legacy email is present
        $this->update('{{%user}}', [
            'email' => 'admin@njinteriors.local',
        ], ['email' => 'iconicinterior2026@gmail.com']);

        // 3. Update CMS pages for NJ Interiors
        $pages = [
            'home' => [
                'title' => 'Spaces Designed to Inspire.',
                'subtitle' => 'Thoughtfully designed interiors that bring together timeless elegance, modern functionality and generations of craftsmanship.',
                'content_body' => '<p>Established in 2016, NJ Interiors brings together generations of craftsmanship, engineering expertise and contemporary design thinking. We create thoughtfully designed spaces that reflect individuality, enhance everyday living and stand the test of time.</p>',
                'meta_title' => 'NJ Interiors | Luxury Interior Designers in Bhubaneswar',
                'meta_description' => 'Discover NJ Interiors, a Bhubaneswar-based interior design studio established in 2016, blending generations of craftsmanship with modern residential and commercial design.',
            ],
            'about' => [
                'title' => 'A Legacy of Craftsmanship. A Vision for Modern Living.',
                'subtitle' => 'Rooted in four generations of construction, carpentry, and architectural metalwork, NJ Interiors crafts refined contemporary spaces in Bhubaneswar.',
                'content_body' => '<p>For Nitesh Jangda, interior design is more than a profession — it is a passion deeply rooted in a four-generation legacy of craftsmanship, engineering and construction.</p><p>In 2016, he founded NJ Interiors, bringing together his technical knowledge, creative vision and family’s rich heritage of craftsmanship.</p>',
                'meta_title' => 'About NJ Interiors | Nitesh Jangda & Four-Generation Craft Heritage',
                'meta_description' => 'Meet Nitesh Jangda, Creative Director of NJ Interiors in Bhubaneswar. Discover our four-generation legacy in construction, carpentry, engineering and contemporary interior design.',
            ],
            'services' => [
                'title' => 'Our Expertise',
                'subtitle' => 'End-to-end architectural interior solutions shaped by generations of joinery, metalwork and spatial precision.',
                'meta_title' => 'Interior Design Services in Bhubaneswar | NJ Interiors',
                'meta_description' => 'Explore Residential Interior Design, Commercial Interior Design, Modular Kitchens, Custom Furniture, Space Planning, Architectural Metalwork and Turnkey Interior Solutions by NJ Interiors.',
            ],
            'portfolio' => [
                'title' => 'Featured Projects',
                'subtitle' => 'An editorial showcase of residential, commercial, kitchen and custom architectural concepts.',
                'meta_title' => 'Interior Design Projects & Case Studies | NJ Interiors',
                'meta_description' => 'Explore residential and commercial interior design showcases curated by NJ Interiors in Bhubaneswar, Odisha.',
            ],
            'estimator' => [
                'title' => 'Interior Investment Estimator',
                'subtitle' => 'Plan your residential or commercial interior budget with a transparent, category-wise allocation.',
                'meta_title' => 'Interior Design Cost Estimator | NJ Interiors Bhubaneswar',
                'meta_description' => 'Estimate the interior design investment for your apartment, villa or commercial workplace in Bhubaneswar with NJ Interiors.',
            ],
            'contact' => [
                'title' => 'Let’s Create Something Extraordinary.',
                'subtitle' => 'Every remarkable space begins with a conversation. Schedule a consultation with Nitesh Jangda and the NJ Interiors studio.',
                'content_body' => '<p>Share your project vision, location and requirements with NJ Interiors. Our Bhubaneswar studio responds to every enquiry promptly.</p>',
                'meta_title' => 'Book a Consultation | Contact NJ Interiors Bhubaneswar',
                'meta_description' => 'Connect with NJ Interiors in Bhubaneswar, Odisha for luxury residential and commercial interior design consultations.',
            ],
        ];

        foreach ($pages as $slug => $data) {
            $data['updated_at'] = $now;
            $this->update('{{%cms_pages}}', $data, ['slug' => $slug]);
        }

        // 4. Update or insert the 7 NJ Interiors expertise services
        $tiers = static fn(string $e, string $l, string $b) => $j([
            ['name' => 'Essential', 'text' => $e],
            ['name' => 'Luxury Gold', 'text' => $l],
            ['name' => 'Bespoke Signature', 'text' => $b],
        ]);
        $icon = static fn(string $path) => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round">' . $path . '</svg>';

        $services = [
            [
                'old_slug' => 'residential-interiors',
                'title' => 'Residential Interior Design',
                'slug' => 'residential-interior-design',
                'icon_svg_or_class' => $icon('<path d="M3 11l9-7 9 7"/><path d="M5 10v10h14V10"/><path d="M10 20v-6h4v6"/>'),
                'short_description' => 'Bespoke luxury residences, villas and apartments crafted for timeless comfort and quiet architectural poise.',
                'full_description' => '<p>Every residence designed by NJ Interiors begins with a deep study of how your family lives, gathers and unwinds. From spatial planning and material curation to bespoke joinery, lighting and final styling, we shape homes that age gracefully.</p>',
                'featured_image' => 'uploads/seed/royal_noir_living.jpg',
                'deliverables_json' => $j(['Spatial planning & ergonomic furniture layouts', '3D architectural visualisations', 'Curated material, stone & timber palettes', 'Bespoke wardrobes, millwork & panelling', 'Layered architectural & ambient lighting', 'Supervised site execution & styling']),
                'material_tiers_json' => $tiers('BWP plywood, refined matte laminates and certified hardware.', 'Natural veneers, PU finishes, quartz surfaces and Hettich/Blum fittings.', 'Book-matched stone, fluted timber, architectural brass and custom furniture.'),
                'gallery_images_json' => $j(['uploads/seed/royal_noir_living.jpg', 'uploads/seed/modern_minimal_bedroom.jpg', 'uploads/seed/biophilic_zen_living.jpg']),
                'starting_price' => 450000,
                'sort_order' => 10,
            ],
            [
                'old_slug' => 'commercial-interiors',
                'title' => 'Commercial Interior Design',
                'slug' => 'commercial-interior-design',
                'icon_svg_or_class' => $icon('<rect x="4" y="3" width="16" height="18" rx="1"/><path d="M9 7h1M14 7h1M9 11h1M14 11h1M9 15h1M14 15h1"/><path d="M10 21v-3h4v3"/>'),
                'short_description' => 'Executive offices, studios, hospitality lounges and retail environments engineered for brand distinction.',
                'full_description' => '<p>We design commercial interiors that embody institutional trust and refined presence. Balancing acoustics, circulation, lighting and durable finishes, our studio delivers workplaces and client-facing environments on schedule.</p>',
                'featured_image' => 'uploads/seed/commercial_lobby.jpg',
                'deliverables_json' => $j(['Brand-aligned architectural concept', 'Executive cabins, boardrooms & lounges', 'Acoustic, lighting & MEP coordination', 'Custom reception & display millwork', 'Phased project scheduling']),
                'material_tiers_json' => $tiers('Durable modular workstations, clean gypsum ceilings and high-pressure laminates.', 'Acoustic wall panelling, glazed partitions and feature reception desks.', 'Stone receptions, bespoke metal inlays, architectural lighting and custom seating.'),
                'gallery_images_json' => $j(['uploads/seed/commercial_lobby.jpg', 'uploads/seed/industrial_office.jpg']),
                'starting_price' => 800000,
                'sort_order' => 20,
            ],
            [
                'old_slug' => 'modular-kitchens',
                'title' => 'Modular Kitchens',
                'slug' => 'modular-kitchens',
                'icon_svg_or_class' => $icon('<rect x="3" y="4" width="18" height="16" rx="1"/><path d="M3 10h18"/><path d="M8 7h.01M12 7h.01"/><path d="M9 14h6"/>'),
                'short_description' => 'Precision-engineered modular kitchens pairing ergonomic workflow with enduring materials and hardware.',
                'full_description' => '<p>Designed around clean work triangles and effortless maintenance, our modular kitchens combine moisture-resistant BWP carcasses, precision edge-banding, international soft-close hardware and stone countertops.</p>',
                'featured_image' => 'uploads/seed/minimal_kitchen.jpg',
                'deliverables_json' => $j(['Ergonomic L, U, parallel or island layouts', 'BWP marine-grade plywood carcasses', 'Soft-close Blum / Hettich hardware systems', 'Quartz, granite & sintered stone counters', 'Tall pantry & concealed appliance units']),
                'material_tiers_json' => $tiers('BWR/BWP carcass with matte laminates and soft-close channels.', 'Acrylic or PU-lacquered shutters, quartz counters and under-cabinet LED.', 'Fenix, fluted veneer or lacquered glass with waterfall islands and PVD trims.'),
                'gallery_images_json' => $j(['uploads/seed/minimal_kitchen.jpg', 'uploads/seed/royal_noir_kitchen.jpg']),
                'starting_price' => 185000,
                'sort_order' => 30,
            ],
            [
                'old_slug' => 'custom-furniture',
                'title' => 'Custom Furniture',
                'slug' => 'custom-furniture',
                'icon_svg_or_class' => $icon('<path d="M5 11V7a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v4"/><path d="M3 11h18v5H3z"/><path d="M5 16v3M19 16v3"/>'),
                'short_description' => 'Bespoke sofas, beds, dining tables and architectural consoles crafted to exact proportions and finishes.',
                'full_description' => '<p>Backed by multi-generational carpentry and steel fabrication mastery, NJ Interiors crafts signature furniture pieces tailored to the architecture of each room—combining seasoned hardwood, natural stone, upholstery and precision metalwork.</p>',
                'featured_image' => 'uploads/seed/custom_furniture.jpg',
                'deliverables_json' => $j(['Bespoke shop drawings & proportion studies', 'Seasoned hardwood, veneer & metal joinery', 'Tailored fabric and leather upholstery', 'Marble & natural stone tabletops', 'White-glove delivery & placement']),
                'material_tiers_json' => $tiers('Clean engineered timber and durable upholstery.', 'Natural veneers, brass-toned accents and textured bouclé or linen.', 'Solid teak/oak joinery, architectural steel frames and hand-finished stone.'),
                'gallery_images_json' => $j(['uploads/seed/custom_furniture.jpg']),
                'starting_price' => 35000,
                'sort_order' => 40,
            ],
            [
                'old_slug' => 'space-planning',
                'title' => 'Space Planning',
                'slug' => 'space-planning',
                'icon_svg_or_class' => $icon('<path d="M3 3h18v18H3z"/><path d="M3 9h8v12"/><path d="M11 13h10"/><path d="M15 3v6"/>'),
                'short_description' => 'Intelligent spatial zoning, circulation clarity and furniture layouts that unlock every square foot.',
                'full_description' => '<p>Before finishes or furnishings are chosen, great interiors depend on spatial harmony. We analyse natural daylight, movement lines, storage ergonomics and Vastu considerations to establish a thoughtful architectural plan.</p>',
                'featured_image' => 'uploads/seed/space_planning.jpg',
                'deliverables_json' => $j(['On-site dimensional survey & as-built plans', 'Zoning & circulation optimisation', 'Furniture placement & clearance drawings', 'Electrical, lighting & ceiling layouts', 'Complete working drawing packages']),
                'material_tiers_json' => $tiers('2D architectural layout options and furniture plans.', '2D zoning with 3D spatial massing and lighting schedules.', 'Comprehensive execution-ready drawing sets and walkthrough consultation.'),
                'gallery_images_json' => $j(['uploads/seed/space_planning.jpg']),
                'starting_price' => 15000,
                'sort_order' => 50,
            ],
            [
                'old_slug' => 'bedroom-designs',
                'title' => 'Architectural Metalwork',
                'slug' => 'architectural-metalwork',
                'icon_svg_or_class' => $icon('<path d="M4 4h16v16H4z"/><path d="M4 12h16M12 4v16"/><path d="M8 8l8 8M16 8l-8 8"/>'),
                'short_description' => 'Custom steel partitions, brass-toned screens, staircase balustrades and precision metal detailing.',
                'full_description' => '<p>Drawing directly from the engineering and steel fabrication legacy of Navadurga Engineering Works, NJ Interiors integrates architectural metalwork seamlessly into contemporary spaces—from slimline glass-and-steel partitions to bespoke screens, hardware and structural accents.</p>',
                'featured_image' => 'uploads/site/svc-cnc-jali.jpg',
                'deliverables_json' => $j(['Slimline steel & glass partitions', 'CNC-cut decorative screens & jali', 'Bespoke metal furniture frames & bases', 'Staircase railings & architectural grilles', 'Powder-coated, brushed & PVD finishes']),
                'material_tiers_json' => $tiers('Powder-coated mild steel partitions and structural frames.', 'Brushed stainless steel, matte bronze and laser-cut architectural screens.', 'Custom PVD-finished brass accents, fluted glass metalwork and bespoke fabrication.'),
                'gallery_images_json' => $j(['uploads/site/svc-cnc-jali.jpg', 'uploads/seed/industrial_office.jpg']),
                'starting_price' => 45000,
                'sort_order' => 60,
            ],
            [
                'old_slug' => null,
                'title' => 'Turnkey Interior Solutions',
                'slug' => 'turnkey-interior-solutions',
                'icon_svg_or_class' => $icon('<path d="M12 2l9 4.5v11L12 22l-9-4.5v-11L12 2z"/><path d="M12 22V11"/><path d="M21 6.5l-9 4.5-9-4.5"/>'),
                'short_description' => 'Single-point design-to-handover execution covering civil work, MEP, carpentry, metalwork and styling.',
                'full_description' => '<p>From initial brief to final handover, NJ Interiors assumes complete responsibility for design, budgeting, procurement, engineering coordination, site supervision and final styling—delivering peace of mind with uncompromising craftsmanship.</p>',
                'featured_image' => 'uploads/hero/20261101_9ddce80ba815f2e3a131.png',
                'deliverables_json' => $j(['Dedicated creative & engineering supervision', 'Transparent itemised BOQ & milestone schedule', 'Civil, electrical, plumbing & HVAC execution', 'In-house carpentry & metalwork coordination', 'Quality audits & final handover styling']),
                'material_tiers_json' => $tiers('Complete turnkey execution with curated standard finishes.', 'Elevated timber, stone, lighting and custom joinery packages.', 'Bespoke architectural residence & commercial turnkey delivery.'),
                'gallery_images_json' => $j(['uploads/hero/20261101_9ddce80ba815f2e3a131.png', 'uploads/seed/neoclassical_bedroom.jpg']),
                'starting_price' => 600000,
                'sort_order' => 70,
            ],
        ];

        foreach ($services as $s) {
            $oldSlug = $s['old_slug'];
            unset($s['old_slug']);
            $s['meta_title'] = $s['title'] . ' | NJ Interiors Bhubaneswar';
            $s['meta_description'] = $s['short_description'];
            $s['is_active'] = 1;

            $existing = null;
            if ($oldSlug) {
                $existing = (new \yii\db\Query())->from('{{%services}}')->where(['slug' => $oldSlug])->one($this->db);
            }
            if (!$existing) {
                $existing = (new \yii\db\Query())->from('{{%services}}')->where(['slug' => $s['slug']])->one($this->db);
            }
            if ($existing) {
                $this->update('{{%services}}', $s, ['id' => $existing['id']]);
            } else {
                $this->insert('{{%services}}', $s);
            }
        }

        // 5. Replace legacy Iconic seed projects with clearly identifiable temporary placeholders
        $sid = fn(string $slug) => (int) (new \yii\db\Query())->select('id')->from('{{%services}}')->where(['slug' => $slug])->scalar($this->db);

        $this->delete('{{%projects}}');
        $placeholders = [
            [
                'title' => 'Placeholder Showcase 01 — Contemporary Living Lounge',
                'slug' => 'placeholder-contemporary-living-lounge',
                'service_id' => $sid('residential-interior-design') ?: null,
                'category' => 'Residential',
                'client_name' => 'Temporary Placeholder (Awaiting Verified Project)',
                'location' => 'Placeholder Location — Bhubaneswar',
                'carpet_area' => null,
                'budget_tier' => 'Bespoke Showcase Concept',
                'completion_year' => null,
                'completion_time' => 'Concept Placeholder',
                'cover_image' => 'uploads/hero/20261101_9ddce80ba815f2e3a131.png',
                'before_image' => 'uploads/hero/20261101_43f7d288d3ce35b96b62.jpg',
                'gallery_images_json' => $j(['uploads/hero/20261101_9ddce80ba815f2e3a131.png', 'uploads/seed/modern_minimal_bedroom.jpg']),
                'summary' => 'Temporary architectural placeholder demonstrating daylight proportions, warm timber flooring and calm residential detailing. Replace with verified NJ Interiors project records in Admin CMS.',
                'client_requirements' => 'Placeholder brief — update with verified client brief once published.',
                'challenge_and_solution' => 'Placeholder narrative — update with verified NJ Interiors execution notes.',
                'is_featured' => 1,
            ],
            [
                'title' => 'Placeholder Showcase 02 — Sculptural Noir Living Salon',
                'slug' => 'placeholder-sculptural-noir-salon',
                'service_id' => $sid('residential-interior-design') ?: null,
                'category' => 'Residential',
                'client_name' => 'Temporary Placeholder (Awaiting Verified Project)',
                'location' => 'Placeholder Location — Odisha',
                'carpet_area' => null,
                'budget_tier' => 'Luxury Showcase Concept',
                'completion_year' => null,
                'completion_time' => 'Concept Placeholder',
                'cover_image' => 'uploads/seed/royal_noir_living.jpg',
                'before_image' => 'uploads/seed/before_living_shell.jpg',
                'gallery_images_json' => $j(['uploads/seed/royal_noir_living.jpg', 'uploads/seed/royal_noir_kitchen.jpg']),
                'summary' => 'Temporary architectural placeholder showcasing fluted panelling, stone veining and warm 2700K indirect illumination.',
                'client_requirements' => 'Placeholder brief — update with verified client brief once published.',
                'challenge_and_solution' => 'Placeholder narrative — update with verified NJ Interiors execution notes.',
                'is_featured' => 1,
            ],
            [
                'title' => 'Placeholder Showcase 03 — Architectural Culinary Studio',
                'slug' => 'placeholder-architectural-culinary-studio',
                'service_id' => $sid('modular-kitchens') ?: null,
                'category' => 'Modular Kitchens',
                'client_name' => 'Temporary Placeholder (Awaiting Verified Project)',
                'location' => 'Placeholder Location — Bhubaneswar',
                'carpet_area' => null,
                'budget_tier' => 'Modular Kitchen Concept',
                'completion_year' => null,
                'completion_time' => 'Concept Placeholder',
                'cover_image' => 'uploads/seed/minimal_kitchen.jpg',
                'before_image' => 'uploads/seed/before_room_shell.jpg',
                'gallery_images_json' => $j(['uploads/seed/minimal_kitchen.jpg', 'uploads/seed/royal_noir_kitchen.jpg']),
                'summary' => 'Temporary architectural placeholder illustrating handleless modular cabinetry, natural oak textures and monolithic stone island detailing.',
                'client_requirements' => 'Placeholder brief — update with verified client brief once published.',
                'challenge_and_solution' => 'Placeholder narrative — update with verified NJ Interiors execution notes.',
                'is_featured' => 1,
            ],
            [
                'title' => 'Placeholder Showcase 04 — Executive Reception & Studio',
                'slug' => 'placeholder-executive-reception-studio',
                'service_id' => $sid('commercial-interior-design') ?: null,
                'category' => 'Commercial',
                'client_name' => 'Temporary Placeholder (Awaiting Verified Project)',
                'location' => 'Placeholder Location — Bhubaneswar',
                'carpet_area' => null,
                'budget_tier' => 'Commercial Showcase Concept',
                'completion_year' => null,
                'completion_time' => 'Concept Placeholder',
                'cover_image' => 'uploads/seed/commercial_lobby.jpg',
                'before_image' => 'uploads/seed/before_living_shell.jpg',
                'gallery_images_json' => $j(['uploads/seed/commercial_lobby.jpg', 'uploads/seed/industrial_office.jpg']),
                'summary' => 'Temporary architectural placeholder showcasing backlit stone reception, acoustic fluted panelling and linear architectural lighting.',
                'client_requirements' => 'Placeholder brief — update with verified client brief once published.',
                'challenge_and_solution' => 'Placeholder narrative — update with verified NJ Interiors execution notes.',
                'is_featured' => 1,
            ],
            [
                'title' => 'Placeholder Showcase 05 — Custom Joinery & Metalwork',
                'slug' => 'placeholder-custom-joinery-metalwork',
                'service_id' => $sid('custom-furniture') ?: null,
                'category' => 'Custom Furniture',
                'client_name' => 'Temporary Placeholder (Awaiting Verified Project)',
                'location' => 'Placeholder Location — Odisha',
                'carpet_area' => null,
                'budget_tier' => 'Bespoke Craft Concept',
                'completion_year' => null,
                'completion_time' => 'Concept Placeholder',
                'cover_image' => 'uploads/seed/custom_furniture.jpg',
                'before_image' => null,
                'gallery_images_json' => $j(['uploads/seed/custom_furniture.jpg', 'uploads/site/svc-cnc-jali.jpg']),
                'summary' => 'Temporary architectural placeholder highlighting handcrafted fluted timber cabinetry paired with precision brass-toned steel framing.',
                'client_requirements' => 'Placeholder brief — update with verified client brief once published.',
                'challenge_and_solution' => 'Placeholder narrative — update with verified NJ Interiors execution notes.',
                'is_featured' => 1,
            ],
            [
                'title' => 'Placeholder Showcase 06 — Steel Glazing & Studio Office',
                'slug' => 'placeholder-steel-glazing-office',
                'service_id' => $sid('architectural-metalwork') ?: null,
                'category' => 'Architectural Metalwork',
                'client_name' => 'Temporary Placeholder (Awaiting Verified Project)',
                'location' => 'Placeholder Location — Bhubaneswar',
                'carpet_area' => null,
                'budget_tier' => 'Metalwork & Workspace Concept',
                'completion_year' => null,
                'completion_time' => 'Concept Placeholder',
                'cover_image' => 'uploads/seed/industrial_office.jpg',
                'before_image' => 'uploads/seed/before_living_shell.jpg',
                'gallery_images_json' => $j(['uploads/seed/industrial_office.jpg', 'uploads/site/svc-cnc-jali.jpg']),
                'summary' => 'Temporary architectural placeholder showcasing black steel-framed glazing, architectural metal partitions and warm walnut joinery.',
                'client_requirements' => 'Placeholder brief — update with verified client brief once published.',
                'challenge_and_solution' => 'Placeholder narrative — update with verified NJ Interiors execution notes.',
                'is_featured' => 1,
            ],
        ];

        foreach ($placeholders as $i => $p) {
            $p['is_active'] = 1;
            $p['created_at'] = date('Y-m-d H:i:s', time() - $i * 86400);
            $this->insert('{{%projects}}', $p);
        }

        // 6. Deactivate legacy Iconic testimonials (avoid fabricated/legacy client reviews)
        $this->update('{{%testimonials}}', ['is_active' => 0]);
    }

    public function safeDown()
    {
        // Non-destructive rollback note: re-seed if reverting.
    }
}
