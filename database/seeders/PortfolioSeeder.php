<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Certification;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Profile;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Skill;
use App\Models\SocialLink;
use App\Models\Tag;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        Profile::flush();
        Setting::flush();

        Profile::query()->updateOrCreate(['id' => 1], [
            'name' => 'Mugo Alfred Karimi',
            'title' => 'Laravel & Full-Stack Developer',
            'tagline' => 'Transforming Ideas Into Innovative Digital Experiences.',
            'bio' => 'I design and engineer scalable web applications with clean architecture, thoughtful interfaces and measurable business impact.',
            'about' => 'I am a Nairobi-based software engineer with a passion for crafting elegant digital products. Over the last six years I have partnered with startups and established teams to ship secure Laravel platforms, API-driven products and interfaces that feel effortless. My work sits at the intersection of engineering discipline and creative design — dependable systems that people genuinely enjoy using.',
            'email' => 'hello@mugoalfred.dev',
            'phone' => '+254 712 345 678',
            'location' => 'Nairobi, Kenya',
            'availability' => 'Available for freelance & full-time roles',
            'years_experience' => 6,
            'avatar_path' => 'images/profile.png',
        ]);

        $settings = [
            'owner_name' => 'Mugo Alfred Karimi',
            'owner_email' => 'hello@mugoalfred.dev',
            'owner_phone' => '+254 712 345 678',
            'location' => 'Nairobi, Kenya',
            'availability' => 'Available for new projects',
            'hero_badge' => 'Available for freelance & full-time roles',
            'hero_heading' => 'Digital experiences engineered with clarity and craft.',
            'cta_heading' => 'Have a project in mind? Let’s build something remarkable.',
            'cta_text' => 'Whether you need a new platform, a performance rescue or a long-term engineering partner, I would love to hear about it.',
            'footer_text' => 'Laravel engineer and product thinker building calm, scalable digital experiences from Nairobi to the world.',
            'seo_description' => 'Portfolio of Mugo Alfred Karimi — Laravel & full-stack developer crafting scalable web applications, APIs and premium digital experiences.',
            'seo_keywords' => 'Laravel developer, full-stack developer, Nairobi, PHP, portfolio, APIs, SaaS',
        ];

        foreach ($settings as $key => $value) {
            Setting::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        }

        $socials = [
            ['name' => 'GitHub', 'url' => 'https://github.com/mugoalfred', 'icon' => 'github', 'sort_order' => 1],
            ['name' => 'LinkedIn', 'url' => 'https://linkedin.com/in/mugoalfred', 'icon' => 'linkedin', 'sort_order' => 2],
            ['name' => 'X / Twitter', 'url' => 'https://x.com/mugoalfred', 'icon' => 'x', 'sort_order' => 3],
            ['name' => 'Instagram', 'url' => 'https://instagram.com/mugoalfred', 'icon' => 'instagram', 'sort_order' => 4],
            ['name' => 'YouTube', 'url' => 'https://youtube.com/@mugoalfred', 'icon' => 'youtube', 'sort_order' => 5],
            ['name' => 'Email', 'url' => 'mailto:hello@mugoalfred.dev', 'icon' => 'mail', 'sort_order' => 6],
        ];

        foreach ($socials as $social) {
            SocialLink::query()->updateOrCreate(['name' => $social['name']], $social + ['is_active' => true]);
        }

        $categories = [
            'saas' => 'SaaS',
            'ecommerce' => 'E-Commerce',
            'api' => 'API',
            'management' => 'Management',
            'security' => 'Security',
        ];

        foreach ($categories as $slug => $name) {
            Category::query()->updateOrCreate(['slug' => $slug], ['name' => $name]);
        }

        $projects = [
            [
                'title' => 'ElPaso General Merchants',
                'category' => 'ecommerce',
                'short_description' => 'Inventory, procurement and point-of-sale suite for a growing retail distributor.',
                'description' => 'A complete retail operations suite covering inventory, supplier procurement and point-of-sale for a distribution business with multiple branches.',
                'problem' => 'Stock discrepancies and manual reconciliation were costing the client time and margin every week.',
                'solution' => 'I built a branch-aware inventory engine with barcode-driven sales, automated reorder points and financial reporting, wrapped in a fast, keyboard-friendly interface for busy counters.',
                'features' => "Multi-branch inventory\nBarcode point of sale\nAutomated purchase orders\nSupplier and customer ledgers\nDaily sales analytics",
                'image' => 'images/project-elpason.svg',
                'technologies' => 'Laravel, MySQL, Alpine.js, Tailwind CSS, Chart.js',
                'client' => 'ElPaso General Merchants',
                'completed_at' => '2025-06-20',
                'live_url' => null,
                'github_url' => null,
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Safiri Rugby Event Management System',
                'category' => 'management',
                'short_description' => 'Tournament scheduling, team registration and live matchday operations for a rugby league.',
                'description' => 'An end-to-end event management platform for a rugby league, covering team registration, fixture scheduling, venue allocation, match official assignments and live results.',
                'problem' => 'Fixtures, team rosters and match results were tracked across spreadsheets and WhatsApp groups, causing scheduling clashes and slow public updates.',
                'solution' => 'I built a role-based event engine that generates conflict-free fixtures, assigns venues and officials, records live scores and publishes standings automatically.',
                'features' => "Team and player registration\nAutomated fixture scheduling\nVenue and official assignment\nLive score and standings updates\nMatchday reports and exports",
                'image' => 'images/project-hostel.svg',
                'technologies' => 'Laravel, MySQL, Livewire, Tailwind CSS, Alpine.js',
                'client' => 'Safiri Rugby League',
                'completed_at' => '2025-03-14',
                'live_url' => null,
                'github_url' => null,
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Online Voting System for Thika TTT',
                'category' => 'security',
                'short_description' => 'Secure, auditable electronic voting platform for student and staff elections.',
                'description' => 'A secure online voting platform built for Thika Technical Training Institute to run student and staff elections with verifiable, tamper-evident results.',
                'problem' => 'Manual ballot counting was slow, prone to disputes and made it hard to guarantee one-person-one-vote for a large student body.',
                'solution' => 'I delivered an authenticated voting flow with one-time ballot tokens, encrypted vote storage, audited admin actions and instant, verifiable result tallies.',
                'features' => "One-person-one-vote enforcement\nOne-time ballot tokens\nEncrypted vote storage\nAudited admin actions\nInstant result tallies",
                'image' => 'images/project-votex.svg',
                'technologies' => 'Laravel, PostgreSQL, Livewire, Tailwind CSS, Redis',
                'client' => 'Thika Technical Training Institute',
                'completed_at' => '2024-11-08',
                'live_url' => null,
                'github_url' => null,
                'is_featured' => true,
                'sort_order' => 3,
            ],
        ];

        $keptProjectSlugs = [];

        foreach ($projects as $data) {
            $category = Category::query()->where('slug', $data['category'])->first();
            unset($data['category']);
            $data['category_id'] = $category?->id;
            $data['is_published'] = true;

            $project = Project::query()->updateOrCreate(['slug' => str($data['title'])->slug()], $data);
            $keptProjectSlugs[] = $project->slug;

            ProjectImage::query()->where('project_id', $project->id)->delete();
            ProjectImage::query()->create([
                'project_id' => $project->id,
                'path' => $data['image'],
                'caption' => $project->title.' — primary interface',
                'sort_order' => 1,
            ]);
        }

        Project::query()->whereNotIn('slug', $keptProjectSlugs)->delete();

        $skills = [
            // KNEC Diploma (ICT) foundation
            ['Computer Applications (MS Office)', 'KNEC Diploma', 'layout', 92, 4, 1],
            ['Programming Fundamentals (C/C++)', 'KNEC Diploma', 'code', 85, 3, 2],
            ['Database Management (SQL/MySQL)', 'KNEC Diploma', 'database', 90, 4, 3],
            ['Systems Analysis & Design', 'KNEC Diploma', 'layers', 86, 3, 4],
            ['Computer Networking', 'KNEC Diploma', 'server', 82, 3, 5],
            ['Web Design (HTML, CSS & JavaScript)', 'KNEC Diploma', 'code', 93, 4, 6],
            ['IT Support & Hardware Maintenance', 'KNEC Diploma', 'terminal', 84, 3, 7],

            // Relevant additions
            ['Full-Stack Web Development (Laravel & PHP)', 'Web Development', 'php', 91, 4, 1],
            ['Graphic Design (Photoshop & Illustrator)', 'Graphic Design', 'sparkles', 88, 3, 1],
        ];

        $keptSkillNames = [];

        foreach ($skills as [$name, $category, $icon, $proficiency, $years, $order]) {
            Skill::query()->updateOrCreate(['name' => $name], [
                'category' => $category,
                'icon' => $icon,
                'proficiency' => $proficiency,
                'years_experience' => $years,
                'sort_order' => $order,
                'is_active' => true,
            ]);
            $keptSkillNames[] = $name;
        }

        Skill::query()->whereNotIn('name', $keptSkillNames)->delete();

        $services = [
            [
                'title' => 'Web Application Development',
                'slug' => 'web-application-development',
                'description' => 'Secure, scalable Laravel applications engineered around your business logic and built to grow with you.',
                'icon' => 'code',
                'features' => "Discovery and architecture\nLaravel engineering\nAutomated testing\nDeployment and handover",
                'starting_price' => 'From $2,500',
                'sort_order' => 1,
            ],
            [
                'title' => 'E-Commerce Development',
                'slug' => 'e-commerce-development',
                'description' => 'Custom storefronts and operations platforms with payments, inventory and analytics that actually fit your business.',
                'icon' => 'cart',
                'features' => "Payments and checkout\nInventory and orders\nCustomer accounts\nSales reporting",
                'starting_price' => 'From $3,000',
                'sort_order' => 2,
            ],
            [
                'title' => 'Website Maintenance',
                'slug' => 'website-maintenance',
                'description' => 'Ongoing care, upgrades and monitoring so your application stays secure, current and quietly reliable.',
                'icon' => 'shield',
                'features' => "Security updates\nDependency upgrades\nUptime monitoring\nPriority support",
                'starting_price' => 'From $300/mo',
                'sort_order' => 3,
            ],
            [
                'title' => 'Performance Optimization',
                'slug' => 'performance-optimization',
                'description' => 'Faster pages, leaner queries and stronger Core Web Vitals — measured improvements, not guesswork.',
                'icon' => 'gauge',
                'features' => "Performance audit\nQuery and cache tuning\nAsset optimization\nBefore/after reporting",
                'starting_price' => 'From $900',
                'sort_order' => 4,
            ],
        ];

        foreach ($services as $service) {
            Service::query()->updateOrCreate(['slug' => $service['slug']], $service + [
                'cta_label' => 'Start a project',
                'cta_url' => '#contact',
                'is_active' => true,
            ]);
        }

        $experiences = [
            [
                'title' => 'Senior Full-Stack Developer',
                'company' => 'ApexCloud Inc.',
                'location' => 'Remote',
                'start_date' => '2023-03-01',
                'is_current' => true,
                'description' => 'Lead backend engineer for a multi-tenant SaaS platform. I own the domain architecture, mentor two engineers and partner with product on roadmap delivery.',
                'technologies' => 'Laravel, Vue, MySQL, Redis, Docker, AWS',
                'sort_order' => 1,
            ],
            [
                'title' => 'Laravel Developer',
                'company' => 'HostelHub Kenya',
                'location' => 'Nairobi, Kenya',
                'start_date' => '2022-01-10',
                'end_date' => '2023-02-28',
                'description' => 'Built and scaled the HostelHub management platform, integrating mobile money payments and automating monthly rent workflows for 40+ properties.',
                'technologies' => 'Laravel, Livewire, MySQL, M-Pesa API',
                'sort_order' => 2,
            ],
            [
                'title' => 'Full-Stack Developer',
                'company' => 'CivicTech Consortium',
                'location' => 'Nairobi, Kenya',
                'start_date' => '2020-06-01',
                'end_date' => '2022-01-05',
                'description' => 'Delivered secure civic technology platforms, including the VoteX electronic voting system used by universities and professional bodies.',
                'technologies' => 'PHP, Laravel, PostgreSQL, Alpine.js',
                'sort_order' => 3,
            ],
            [
                'title' => 'Junior Web Developer',
                'company' => 'Freelance',
                'location' => 'Nairobi, Kenya',
                'start_date' => '2019-01-15',
                'end_date' => '2020-05-30',
                'description' => 'Partnered with small businesses to design and build their first professional web presence and internal tools.',
                'technologies' => 'PHP, JavaScript, MySQL, HTML & CSS',
                'sort_order' => 4,
            ],
        ];

        foreach ($experiences as $experience) {
            Experience::query()->updateOrCreate(
                ['title' => $experience['title'], 'company' => $experience['company']],
                $experience + ['end_date' => null, 'is_current' => false],
            );
        }

        Education::query()->updateOrCreate(['degree' => 'BSc. Computer Science'], [
            'institution' => 'University of Nairobi',
            'field' => 'Computer Science',
            'start_date' => '2015-09-01',
            'end_date' => '2019-11-30',
            'description' => 'Graduated with honours. Focused on software engineering, distributed systems and human-computer interaction.',
            'sort_order' => 1,
        ]);

        Education::query()->updateOrCreate(['degree' => 'Full-Stack Engineering Program'], [
            'institution' => 'Moringa School',
            'field' => 'Software Engineering',
            'start_date' => '2020-01-10',
            'end_date' => '2020-08-20',
            'description' => 'Intensive immersive program covering modern web engineering, product thinking and team delivery.',
            'sort_order' => 2,
        ]);

        $certifications = [
            ['name' => 'AWS Certified Cloud Practitioner', 'issuer' => 'Amazon Web Services', 'issued_at' => '2024-05-12', 'credential_id' => 'AWS-CP-884213'],
            ['name' => 'Laravel Certified Developer', 'issuer' => 'Laravel', 'issued_at' => '2023-09-01', 'credential_id' => 'LAR-DEV-20931'],
            ['name' => 'Professional Scrum Master I', 'issuer' => 'Scrum.org', 'issued_at' => '2022-11-18', 'credential_id' => 'PSM-77120'],
            ['name' => 'Google UX Design Certificate', 'issuer' => 'Google', 'issued_at' => '2022-04-04', 'credential_id' => 'GOOG-UX-55192'],
        ];

        foreach ($certifications as $index => $certification) {
            Certification::query()->updateOrCreate(['name' => $certification['name']], $certification + [
                'sort_order' => $index + 1,
                'credential_url' => 'https://example.com/credentials/'.str($certification['name'])->slug(),
            ]);
        }

        $testimonials = [
            [
                'client_name' => 'Grace Wanjiru',
                'client_position' => 'Head of Product',
                'company' => 'ApexCloud Inc.',
                'quote' => 'Mugo turns ambiguous product ideas into clean, dependable systems. He communicates like a partner and ships like a team of three.',
                'rating' => 5,
                'sort_order' => 1,
            ],
            [
                'client_name' => 'Daniel Otieno',
                'client_position' => 'Managing Director',
                'company' => 'ElPaso General Merchants',
                'quote' => 'Our stock reconciliation dropped from days to minutes. The system feels simple because the engineering behind it is thoughtful.',
                'rating' => 5,
                'sort_order' => 2,
            ],
            [
                'client_name' => 'Aisha Mohamed',
                'client_position' => 'Operations Lead',
                'company' => 'HostelHub Kenya',
                'quote' => 'He understood our day-to-day reality before writing a line of code. That empathy shows in every corner of the platform.',
                'rating' => 5,
                'sort_order' => 3,
            ],
            [
                'client_name' => 'Peter Kamau',
                'client_position' => 'CTO',
                'company' => 'Pulse Labs',
                'quote' => 'Rare combination of backend depth and design sensibility. Mugo is the engineer we call when quality cannot be compromised.',
                'rating' => 5,
                'sort_order' => 4,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::query()->updateOrCreate(['client_name' => $testimonial['client_name']], $testimonial + [
                'is_published' => true,
            ]);
        }

        $postCategories = ['Laravel' => 'laravel', 'APIs' => 'apis', 'Performance' => 'performance'];

        foreach ($postCategories as $name => $slug) {
            PostCategory::query()->updateOrCreate(['slug' => $slug], ['name' => $name]);
        }

        $tags = ['Laravel', 'PHP', 'Architecture', 'APIs', 'Performance', 'Security', 'MySQL', 'Testing'];

        foreach ($tags as $tag) {
            Tag::query()->updateOrCreate(['slug' => str($tag)->slug()], ['name' => $tag]);
        }

        $admin = User::query()->where('email', 'admin@mugoalfred.dev')->first();

        $posts = [
            [
                'title' => 'Designing Laravel Applications That Age Gracefully',
                'excerpt' => 'The architectural habits that keep Laravel codebases maintainable years after launch.',
                'content' => '<p>Most Laravel applications do not fail because of a missing feature. They fail slowly, through accumulated shortcuts that make every new change feel expensive.</p><h2>Start with boundaries, not folders</h2><p>Before reaching for patterns, define the boundaries of your domain. A clean folder structure without clear responsibilities is simply a tidier kind of chaos.</p><h2>Keep controllers thin and explicit</h2><p>Controllers should translate HTTP into intent and back again. When they start orchestrating ten steps, move that workflow into a focused service or action.</p><h2>Write tests for the behaviour that hurts</h2><p>You do not need 100% coverage. You need confidence around the paths where a mistake would cost real money, trust or sleep.</p><p>Architecture is not a one-time decision. It is a habit of leaving the codebase easier to change than you found it.</p>',
                'image' => 'images/blog-laravel.svg',
                'reading_time' => 6,
                'category_slug' => 'laravel',
                'tags' => ['Laravel', 'Architecture', 'Testing'],
                'published_at' => '2025-11-02',
            ],
            [
                'title' => 'A Practical Guide to Versioned APIs in Laravel',
                'excerpt' => 'How to ship API changes without breaking the clients that depend on you.',
                'content' => '<p>An API is a promise. Versioning is how you keep that promise when the world around it changes.</p><h2>Version the contract, not the code</h2><p>Route versioning is the simplest visible signal, but the real work happens in how you evolve resources and validation.</p><h2>Prefer additive change</h2><p>New fields, new endpoints and new optional parameters are gifts. Renaming and removing are negotiations.</p><h2>Document with the same care you code</h2><p>An OpenAPI specification that is generated, tested and published keeps your documentation honest.</p><p>Treat your API consumers as long-term collaborators, and your platform will earn their trust.</p>',
                'image' => 'images/blog-api.svg',
                'reading_time' => 5,
                'category_slug' => 'apis',
                'tags' => ['APIs', 'Laravel', 'Architecture'],
                'published_at' => '2025-09-14',
            ],
            [
                'title' => 'Core Web Vitals for Laravel Teams',
                'excerpt' => 'A calm, repeatable process for making Laravel applications measurably faster.',
                'content' => '<p>Performance work goes wrong when it starts with tools instead of measurement. Start with real-user data, then earn each optimisation.</p><h2>Find the slowest request</h2><p>Laravel Telescope and query logs reveal the usual suspects: N+1 queries, missing indexes and work that belongs in a queue.</p><h2>Cache with intention</h2><p>Cache the expensive reads, not everything. Every cache entry is a future invalidation problem.</p><h2>Ship fewer bytes</h2><p>Compress images, split bundles and remove unused CSS. Your users feel the difference before any dashboard does.</p><p>Fast is a feature. Treat it with the same discipline as correctness.</p>',
                'image' => 'images/blog-perf.svg',
                'reading_time' => 7,
                'category_slug' => 'performance',
                'tags' => ['Performance', 'Laravel', 'MySQL'],
                'published_at' => '2025-07-08',
            ],
            [
                'title' => 'Hardening a Laravel Application Without the Drama',
                'excerpt' => 'The security foundations that every production Laravel application deserves.',
                'content' => '<p>Security is rarely a single dramatic fix. It is a collection of small, consistent decisions made long before an incident.</p><h2>Validate at the boundary</h2><p>Every request that enters your application should be validated by a Form Request or an explicit schema.</p><h2>Authorise every sensitive action</h2><p>Authentication answers who you are. Authorisation answers whether this specific action is allowed. They are not interchangeable.</p><h2>Keep dependencies current</h2><p>A scheduled dependency update is cheaper than an emergency patch under pressure.</p><p>Calm security is boring security — and boring is exactly what you want.</p>',
                'image' => 'images/blog-security.svg',
                'reading_time' => 4,
                'category_slug' => 'laravel',
                'tags' => ['Security', 'Laravel', 'PHP'],
                'published_at' => '2025-04-21',
            ],
        ];

        foreach ($posts as $postData) {
            $category = PostCategory::query()->where('slug', $postData['category_slug'])->first();
            $tagNames = $postData['tags'];
            unset($postData['category_slug'], $postData['tags']);

            $post = Post::query()->updateOrCreate(['slug' => str($postData['title'])->slug()], $postData + [
                'post_category_id' => $category?->id,
                'user_id' => $admin?->id,
                'is_published' => true,
                'seo_title' => $postData['title'],
                'seo_description' => $postData['excerpt'],
            ]);

            $post->tags()->sync(Tag::query()->whereIn('name', $tagNames)->pluck('id'));
        }

        Setting::flush();
    }
}
