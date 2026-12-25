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
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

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

        Schema::disableForeignKeyConstraints();
        ProjectImage::query()->delete();
        Project::query()->forceDelete();
        DB::table('post_tag')->delete();
        Post::query()->forceDelete();
        Tag::query()->delete();
        PostCategory::query()->delete();
        Category::query()->delete();
        Schema::enableForeignKeyConstraints();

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
                'starting_price' => 'From KES 150,000',
                'sort_order' => 1,
            ],
            [
                'title' => 'E-Commerce Development',
                'slug' => 'e-commerce-development',
                'description' => 'Custom storefronts and operations platforms with payments, inventory and analytics that actually fit your business.',
                'icon' => 'cart',
                'features' => "Payments and checkout\nInventory and orders\nCustomer accounts\nSales reporting",
                'starting_price' => 'From KES 200,000',
                'sort_order' => 2,
            ],
            [
                'title' => 'Website Maintenance',
                'slug' => 'website-maintenance',
                'description' => 'Ongoing care, upgrades and monitoring so your application stays secure, current and quietly reliable.',
                'icon' => 'shield',
                'features' => "Security updates\nDependency upgrades\nUptime monitoring\nPriority support",
                'starting_price' => 'From KES 15,000/mo',
                'sort_order' => 3,
            ],
            [
                'title' => 'Performance Optimization',
                'slug' => 'performance-optimization',
                'description' => 'Faster pages, leaner queries and stronger Core Web Vitals — measured improvements, not guesswork.',
                'icon' => 'gauge',
                'features' => "Performance audit\nQuery and cache tuning\nAsset optimization\nBefore/after reporting",
                'starting_price' => 'From KES 50,000',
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

        Setting::flush();

        Setting::flush();
    }
}
