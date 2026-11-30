<?php

namespace Database\Seeders;

use App\Models\BuildingItem;
use App\Models\Document;
use App\Models\Experience;
use App\Models\HighlightItem;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\Skill;
use App\Models\TechStackItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Seeds the database with the real content migrated 1:1 from the original
 * static site (index.html), so the new stack launches with today's actual
 * portfolio instead of empty tables.
 */
class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedSiteSettings();
        $this->seedDocuments();
        $this->seedExperiences();
        $this->seedSkills();
        $this->seedTechStack();
        $this->seedProjects();
        $this->seedBuildingItems();
        $this->seedHighlights();
    }

    private function seedSiteSettings(): void
    {
        SiteSetting::query()->updateOrCreate(['id' => 1], [
            'name' => 'Yoga Ariyanto',
            'role' => 'QC Engineer & Web Developer',
            'hero_eyebrow' => 'Tersedia untuk proyek tertentu',
            'hero_title_line_1' => 'Precision-built',
            'hero_title_line_2' => 'digital',
            'hero_title_highlight' => 'experiences.',
            'hero_lead' => 'Saya Yoga Ariyanto — seorang Quality Control Engineer & Creative Web Developer. Saya membawa disiplin inspeksi manufaktur ke web, mengirimkan produk yang bersih, skalabel, dan dengan baik dirancang.',
            'years_count' => 2,
            'projects_count' => 10,
            'tech_count' => 8,
            'commitment_percent' => 100,
            'profile_quote' => 'Karena masa depan sungguh ada, dan harapanmu tidak akan hilang.',
            'about_paragraph_1' => 'Saya seorang Quality Control Engineer di manufaktur listrik yang menjalani kehidupan kedua sebagai web developer. Pada siang hari saya memverifikasi pengelasan, dimensi, dan spesifikasi terhadap standar toleransi nol. Pada malam hari saya membawa obsesi yang sama terhadap kebenaran kode.',
            'about_paragraph_2' => 'Saya membangun solusi web dan jaringan bersih, terstruktur, dan terukur — dari aplikasi keuangan Laravel ke dasbor real-time. Saya peduli dengan detail yang tidak pernah diperhatikan kebanyakan orang, karena di situlah kualitas hidup.',
            'about_philosophy_quote' => 'Filosofi saya: ukur dua kali, kirim sekali. Periksa semuanya. Buatlah dengan cepat, buatlah mudah diakses, buatlah terasa premium.',
            'about_soft_skills' => ['Analytical Thinking', 'Problem Solving', 'Communication', 'Teamwork', 'Adaptability'],
            'footer_quote' => 'Measure twice, ship once.',
            'email' => 'yogaariyanto312@gmail.com',
            'github_url' => 'https://github.com/yogaariyanto312',
            'instagram_url' => 'https://www.instagram.com/agoy_312',
            'linkedin_url' => null,
            'nav_brand' => 'Agoy.id',
            'nav_cta_label' => "Let's talk",
            'nav_link_about' => 'About',
            'nav_link_experience' => 'Experience',
            'nav_link_skills' => 'Skills',
            'nav_link_projects' => 'Projects',
            'nav_link_building' => 'Building',
            'nav_link_contact' => 'Contact',
        ]);
    }

    /**
     * The CV ships with the repo; the cover letter and certificates are
     * uploaded from the admin panel.
     */
    private function seedDocuments(): void
    {
        $sourceCv = base_path('../assets/Yoga-Ariyanto-CV.pdf');

        if (! is_file($sourceCv)) {
            return;
        }

        $path = 'documents/Yoga-Ariyanto-CV.pdf';
        Storage::disk('public')->put($path, file_get_contents($sourceCv));

        Document::query()->updateOrCreate(
            ['category' => Document::CATEGORY_CV, 'title' => 'Curriculum Vitae'],
            [
                'description' => self::asRichText('Ringkasan pengalaman, keahlian, dan pendidikan saya.'),
                'file_path' => $path,
                'sort_order' => 0,
            ],
        );
    }

    /**
     * Descriptions are rich text everywhere in the panel. They are written
     * above as plain sentences and stored as the HTML the editor and the
     * public page both expect.
     */
    private static function asRichText(string $text): string
    {
        return '<p>'.e($text).'</p>';
    }

    private function seedExperiences(): void
    {
        $rows = [
            [
                'title' => 'Quality Control Engineer',
                'organization' => 'PT. Asata Utama Electrical Industries',
                'period_label' => '2023 — Present',
                'tag' => 'Current',
                'description' => 'Visual & dimensional inspection, WPS verification, and defect documentation across electrical manufacturing lines — enforcing zero-tolerance quality standards.',
                'sort_order' => 1,
            ],
            [
                'title' => 'QC Intern',
                'organization' => 'SPC Official',
                'period_label' => '2021',
                'tag' => 'Internship',
                'description' => 'CCTV device testing, burn-in procedures, and firmware verification — building the testing discipline I now apply to software.',
                'sort_order' => 2,
            ],
        ];

        foreach ($rows as $row) {
            $row['description'] = self::asRichText($row['description']);

            Experience::query()->updateOrCreate(['title' => $row['title'], 'organization' => $row['organization']], $row);
        }
    }

    private function seedSkills(): void
    {
        $rows = [
            ['icon' => 'solar:code-square-bold-duotone', 'title' => 'Web Development', 'meta' => '2 yrs · Intermediate', 'description' => 'HTML, CSS & modern JavaScript — building responsive, accessible interfaces.', 'sort_order' => 1],
            ['icon' => 'solar:server-square-bold-duotone', 'title' => 'Backend', 'meta' => '2 yrs · Intermediate', 'description' => 'Laravel & PHP 8 with MySQL — structured, scalable application logic.', 'sort_order' => 2],
            ['icon' => 'solar:widget-5-bold-duotone', 'title' => 'UI Frameworks', 'meta' => '2 yrs · Advanced', 'description' => 'Tailwind CSS & Bootstrap for rapid, consistent, premium design systems.', 'sort_order' => 3],
            ['icon' => 'solar:shield-check-bold-duotone', 'title' => 'Quality Control', 'meta' => '2+ yrs · Expert', 'description' => 'QC, electrical & welding inspection against strict engineering standards.', 'sort_order' => 4],
            ['icon' => 'solar:bolt-circle-bold-duotone', 'title' => 'Electrical & Welding', 'meta' => '2 yrs · Intermediate', 'description' => 'SAW & GTAW welding awareness plus hands-on electrical work.', 'sort_order' => 5],
            ['icon' => 'solar:server-bold-duotone', 'title' => 'IT & Networking', 'meta' => '2 yrs · Intermediate', 'description' => 'IT support, self-hosting, Docker & server administration.', 'sort_order' => 6],
        ];

        foreach ($rows as $row) {
            $row['description'] = self::asRichText($row['description']);

            Skill::query()->updateOrCreate(['title' => $row['title']], $row);
        }
    }

    private function seedTechStack(): void
    {
        $rows = [
            ['name' => 'Laravel', 'icon' => 'logos:laravel'],
            ['name' => 'PHP', 'icon' => 'logos:php'],
            ['name' => 'JavaScript', 'icon' => 'logos:javascript'],
            ['name' => 'React', 'icon' => 'logos:react'],
            ['name' => 'Next.js', 'icon' => 'logos:nextjs-icon'],
            ['name' => 'Tailwind', 'icon' => 'logos:tailwindcss-icon'],
            ['name' => 'Bootstrap', 'icon' => 'logos:bootstrap'],
            ['name' => 'MySQL', 'icon' => 'logos:mysql-icon'],
            ['name' => 'Docker', 'icon' => 'logos:docker-icon'],
            ['name' => 'Java', 'icon' => 'logos:java'],
            ['name' => 'Git', 'icon' => 'logos:git-icon'],
            ['name' => 'Linux', 'icon' => 'logos:linux-tux'],
        ];

        foreach ($rows as $index => $row) {
            TechStackItem::query()->updateOrCreate(['name' => $row['name']], [...$row, 'sort_order' => $index + 1]);
        }
    }

    private function seedProjects(): void
    {
        $rows = [
            [
                'title' => 'AgoyFinance',
                'description' => 'Personal finance management app — budgeting, tracking, and reporting built for real daily use.',
                'cover_icon' => 'solar:wallet-money-bold-duotone',
                'status_label' => 'Live',
                'is_live' => true,
                'tags' => ['Laravel', 'Tailwind', 'MySQL', 'PHP 8'],
                'demo_url' => null,
                'code_url' => 'https://github.com/yogaariyanto312',
                'sort_order' => 1,
            ],
            [
                'title' => 'QC Process Tracker',
                'description' => 'Production QC monitoring dashboard — tracking inspections, defects, and pass rates in real time.',
                'cover_icon' => 'solar:clipboard-check-bold-duotone',
                'status_label' => 'Dashboard',
                'is_live' => false,
                'tags' => ['HTML', 'JavaScript', 'CSS'],
                'demo_url' => null,
                'code_url' => 'https://github.com/yogaariyanto312',
                'sort_order' => 2,
            ],
            [
                'title' => 'NeedTwoGoo',
                'description' => 'Self-hosted Minecraft server infrastructure with Docker orchestration and panel management.',
                'cover_icon' => 'solar:server-bold-duotone',
                'status_label' => 'Server',
                'is_live' => false,
                'tags' => ['Java', 'Kotlin', 'Docker', 'AMP'],
                'demo_url' => 'https://n2g.my.id',
                'code_url' => 'https://github.com/yogaariyanto312',
                'sort_order' => 3,
            ],
            [
                'title' => 'Card · LinkTree',
                'description' => 'Personal link aggregator with layered glassmorphism and smooth micro-interactions.',
                'cover_icon' => 'solar:link-circle-bold-duotone',
                'status_label' => 'Live',
                'is_live' => true,
                'tags' => ['HTML', 'JavaScript', 'CSS'],
                'demo_url' => 'https://card.yogaariyanto.com',
                'code_url' => 'https://github.com/yogaariyanto312',
                'sort_order' => 4,
            ],
            [
                'title' => 'TowerGame',
                'description' => 'Browser-based stack-the-tower arcade game with responsive controls and scoring.',
                'cover_icon' => 'solar:gamepad-bold-duotone',
                'status_label' => 'Game',
                'is_live' => false,
                'tags' => ['Bootstrap', 'HTML', 'JS'],
                'demo_url' => null,
                'code_url' => 'https://github.com/yogaariyanto312',
                'sort_order' => 5,
            ],
            [
                'title' => 'Arcade Collection',
                'description' => 'Snake, Chess (full piece logic), and a pixel-art Flappy clone — pure vanilla JS craft.',
                'cover_icon' => 'solar:gamepad-minimalistic-bold-duotone',
                'status_label' => 'Games',
                'is_live' => false,
                'tags' => ['HTML', 'JavaScript', 'CSS'],
                'demo_url' => null,
                'code_url' => 'https://github.com/yogaariyanto312',
                'sort_order' => 6,
            ],
        ];

        foreach ($rows as $row) {
            $row['description'] = self::asRichText($row['description']);

            Project::query()->updateOrCreate(['title' => $row['title']], $row);
        }
    }

    private function seedBuildingItems(): void
    {
        $rows = [
            ['title' => 'AgoyFinance', 'description' => 'Scaling the finance app into a multi-account platform with analytics.', 'icon' => 'solar:wallet-money-bold-duotone', 'progress_percent' => 70, 'state' => 'in_progress', 'sort_order' => 1],
            ['title' => 'AgoyCenter', 'description' => 'A unified dashboard hub connecting my apps, services and tools.', 'icon' => 'solar:widget-add-bold-duotone', 'progress_percent' => 40, 'state' => 'in_progress', 'sort_order' => 2],
            ['title' => 'ESP Dashboard', 'description' => 'Real-time ESP32 telemetry dashboard for sensors and controls.', 'icon' => 'solar:cpu-bold-duotone', 'progress_percent' => 55, 'state' => 'in_progress', 'sort_order' => 3],
            ['title' => 'IoT Monitoring', 'description' => 'Networked monitoring for devices, uptime and environmental data.', 'icon' => 'solar:wifi-router-bold-duotone', 'progress_percent' => 30, 'state' => 'planning', 'sort_order' => 4],
            ['title' => 'Future SaaS', 'description' => 'A product-in-stealth blending my QC domain with software automation.', 'icon' => 'solar:rocket-2-bold-duotone', 'progress_percent' => 12, 'state' => 'concept', 'sort_order' => 5],
        ];

        foreach ($rows as $row) {
            $row['description'] = self::asRichText($row['description']);

            BuildingItem::query()->updateOrCreate(['title' => $row['title']], $row);
        }
    }

    private function seedHighlights(): void
    {
        $rows = [
            ['category' => 'open_source', 'title' => '@yogaariyanto312', 'description' => 'Games, tools & web experiments — all public on GitHub.', 'url' => 'https://github.com/yogaariyanto312', 'sort_order' => 1],
            ['category' => 'open_source', 'title' => 'Vanilla JS Games', 'description' => 'Snake · Chess · Flappy · Tower — no frameworks, pure logic.', 'url' => null, 'sort_order' => 2],
            ['category' => 'certificate', 'title' => 'Welding Inspection', 'description' => 'Visual & dimensional inspection standards (SAW / GTAW).', 'url' => null, 'sort_order' => 1],
            ['category' => 'certificate', 'title' => 'Electrical QC', 'description' => 'Manufacturing quality control & WPS verification.', 'url' => null, 'sort_order' => 2],
            ['category' => 'learning', 'title' => 'React & Next.js', 'description' => 'Leveling up modern frontend architecture & SSR.', 'url' => null, 'sort_order' => 1],
            ['category' => 'learning', 'title' => 'IoT & ESP32', 'description' => 'Embedded firmware, MQTT and real-time dashboards.', 'url' => null, 'sort_order' => 2],
        ];

        foreach ($rows as $row) {
            $row['description'] = self::asRichText($row['description']);

            HighlightItem::query()->updateOrCreate(['category' => $row['category'], 'title' => $row['title']], $row);
        }
    }
}
