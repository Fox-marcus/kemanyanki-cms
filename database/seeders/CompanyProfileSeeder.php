<?php
namespace Database\Seeders;

use App\Models\Certification;
use App\Models\Page;
use App\Models\Service;
use App\Models\TeamMember;
use Illuminate\Database\Seeder;

class CompanyProfileSeeder extends Seeder
{
    public function run(): void
    {
        // ============================================
        // PAGES — About (historia, vision, mission, values from Company Profile PDF)
        // ============================================

        $about = Page::firstOrCreate(
            ['template' => 'about'],
            ['workflow_status' => 'draft', 'is_active' => true, 'display_order' => 1]
        );

        $about->translations()->updateOrCreate(
            ['language_code' => 'en'],
            [
                'title' => 'About Us',
                'slug' => 'about',
                'excerpt' => 'Operating since 2016. Formally incorporated in July 2020.',
                'content' => <<<'HTML'
<h2>Who We Are</h2>
<p>Kemanyanki Contractors, Manpower &amp; General Supply Limited is committed to providing high quality and professional services to construction business, civil engineering, building contractors, building materials general supply, road construction, ground leveling, tunnels, aqueducts canals, river draining, dams, irrigation works, construction of any kind of buildings, real estates and generally execution of civil works of all kinds and nature.</p>
<p>Our Company is a registered Company with office situated in Tanzania Mainland. The company has a demonstrated experience working in mining industry even prior to its incorporation.</p>

<h2>Our History</h2>
<p>Kemanyanki began operations in 2016, building a track record in the mining industry before formal incorporation. On 3 July 2020, the company was incorporated in Tanzania under the Companies Act, 2002 (BRELA Registration No. 142041189).</p>

<h2>Our Vision</h2>
<p>To be the premier in every action on Construction &amp; mines distributors of specialty services and supporting operations to achieve goals and objectives of our clients basing on valuable ethics and integrity.</p>

<h2>Our Mission</h2>
<p>To be the leading service supplier with excellence and quality amenities of the best value to our clients basically in operational industries.</p>

<h2>Core Values</h2>
<p>Our Company Core values revolve around two key words that every action Construction takes must measure up to: <strong>Integrity</strong> and <strong>Pride</strong>.</p>
<h3>Integrity</h3>
<p>We will always do what is right and our business is based on trust. We will adhere to the highest ethical standards and pledge to be transparent, just and consistent in word and deed.</p>
<h3>Pride in Excellence (Continuous Improvement)</h3>
<p>We strive to always improve. We live by the notion that if you are not getting better, you are falling behind. We teach and encourage our team to improve performance and efficiency in order to add value beyond what is expected. We always base team rewards on results and promotion on ability.</p>
HTML,
                'seo_title' => 'About Kemanyanki Contractors | Construction & Mining Support Tanzania',
                'seo_description' => 'Kemanyanki Contractors — operating since 2016, formally incorporated in 2020. Construction, civil engineering, manpower, general supply, mining support.',
            ]
        );

        $about->translations()->updateOrCreate(
            ['language_code' => 'sw'],
            [
                'title' => 'Kuhusu Sisi',
                'slug' => 'kuhusu-sisi',
                'excerpt' => 'Tunafanya kazi tangu 2016. Tulisajiliwa rasmi Julai 2020.',
                'content' => <<<'HTML'
<h2>Sisi ni Nani</h2>
<p>Kemanyanki Contractors, Manpower &amp; General Supply Limited imejitolea kutoa huduma za ubora wa hali ya juu na kitaalamu kwa biashara ya ujenzi, uhandisi wa kiraia, wakandarasi wa majengo, ugavi wa jumla wa vifaa vya ujenzi, ujenzi wa barabara, usawazishaji wa ardhi, njia za chini ya ardhi, mifereji, mifereji ya kukausha mito, mabwawa, kazi za umwagiliaji, ujenzi wa aina yoyote ya majengo, mali isiyohamishika na kwa ujumla utekelezaji wa kazi za kiraia za aina zote na asili.</p>
<p>Kampuni yetu ni kampuni iliyosajiliwa yenye ofisi katika Tanzania Bara. Kampuni ina uzoefu ulioonyeshwa wa kufanya kazi katika tasnia ya madini hata kabla ya kusajiliwa kwake.</p>

<h2>Historia Yetu</h2>
<p>Kemanyanki ilianza shughuli mwaka 2016, ikijenga rekodi katika tasnia ya madini kabla ya kusajiliwa rasmi. Tarehe 3 Julai 2020, kampuni ilisajiliwa Tanzania chini ya Sheria ya Makampuni, 2002 (Usajili wa BRELA Na. 142041189).</p>

<h2>Dira Yetu</h2>
<p>Kuwa bora zaidi katika kila hatua ya ujenzi na usambazaji wa madini, huduma maalum na shughuli za usaidizi ili kufikia malengo na madhumuni ya wateja wetu kwa kuzingatia maadili na uadilifu.</p>

<h2>Dhamira Yetu</h2>
<p>Kuwa msambazaji anayeongoza wa huduma kwa ubora na huduma bora za thamani kwa wateja wetu hasa katika tasnia zinazoendeshwa.</p>

<h2>Maadili ya Msingi</h2>
<p>Maadili ya msingi ya Kampuni yetu yanazunguka maneno mawili muhimu ambayo kila hatua ya Ujenzi inapaswa kuyafikia: <strong>Uadilifu</strong> na <strong>Fahari</strong>.</p>
<h3>Uadilifu</h3>
<p>Tutafanya kile kilicho sahihi kila wakati na biashara yetu inategemea uaminifu. Tutazingatia viwango vya juu vya maadili na kuahidi kuwa wazi, wa haki na thabiti katika neno na tendo.</p>
<h3>Fahari katika Ubora (Kuboresha Kuendelea)</h3>
<p>Tunajitahidi kuboresha kila wakati. Tunaishi kwa dhana kwamba ikiwa hauboresha, unarudi nyuma. Tunafundisha na kuhimiza timu yetu kuboresha utendaji na ufanisi ili kuongeza thamani zaidi ya inayotarajiwa. Tuzo za timu zinategemea matokeo na kupandishwa cheo kunategemea uwezo.</p>
HTML,
                'seo_title' => 'Kuhusu Kemanyanki Contractors | Ujenzi na Usaidizi wa Madini Tanzania',
                'seo_description' => 'Kemanyanki Contractors — tunafanya kazi tangu 2016, tulisajiliwa rasmi 2020. Ujenzi, uhandisi wa kiraia, wafanyakazi, ugavi wa jumla, usaidizi wa madini.',
            ]
        );

        // ============================================
        // SERVICES — 7 services from Company Profile (draft, no fake content)
        // ============================================
        $services = [
            ['en_title' => 'Civil Engineering Works', 'en_slug' => 'civil-engineering-works', 'sw_title' => 'Kazi za Uhandisi wa Kiraia', 'sw_slug' => 'kazi-za-uhandisi-wa-kiraia', 'icon' => 'fa-hard-hat'],
            ['en_title' => 'Building & Construction Works', 'en_slug' => 'building-construction-works', 'sw_title' => 'Kazi za Ujenzi wa Majengo', 'sw_slug' => 'kazi-za-ujenzi-wa-majengo', 'icon' => 'fa-building'],
            ['en_title' => 'Mining Support Services', 'en_slug' => 'mining-support-services', 'sw_title' => 'Huduma za Usaidizi wa Madini', 'sw_slug' => 'huduma-za-usaidizi-wa-madini', 'icon' => 'fa-mountain'],
            ['en_title' => 'Goods & General Supply', 'en_slug' => 'goods-general-supply', 'sw_title' => 'Ugavi wa Bidhaa na Jumla', 'sw_slug' => 'ugavi-wa-bidhaa-na-jumla', 'icon' => 'fa-boxes-stacked'],
            ['en_title' => 'Manpower Supply', 'en_slug' => 'manpower-supply', 'sw_title' => 'Ugavi wa Wafanyakazi', 'sw_slug' => 'ugavi-wa-wafanyakazi', 'icon' => 'fa-users'],
            ['en_title' => 'Design Services', 'en_slug' => 'design-services', 'sw_title' => 'Huduma za Ubunifu', 'sw_slug' => 'huduma-za-ubunifu', 'icon' => 'fa-drafting-compass'],
            ['en_title' => 'Property Development', 'en_slug' => 'property-development', 'sw_title' => 'Maendeleo ya Mali', 'sw_slug' => 'maendeleo-ya-mali', 'icon' => 'fa-city'],
        ];

        foreach ($services as $i => $s) {
            $service = Service::firstOrCreate(
                ['icon' => $s['icon']],
                ['display_order' => $i + 1, 'is_featured' => $i < 4, 'workflow_status' => 'draft']
            );

            $service->translations()->updateOrCreate(
                ['language_code' => 'en'],
                [
                    'title' => $s['en_title'],
                    'slug' => $s['en_slug'],
                    'overview' => null,
                    'description' => null,
                ]
            );

            $service->translations()->updateOrCreate(
                ['language_code' => 'sw'],
                [
                    'title' => $s['sw_title'],
                    'slug' => $s['sw_slug'],
                ]
            );
        }

        // ============================================
        // TEAM — 8 members from Company Profile (draft, no bio, no photo)
        // ============================================
        $team = [
            ['name' => 'Nicolaus Mahando Mgaya',     'en_position' => 'Managing Director',              'sw_position' => 'Mkurugenzi Mtendaji',           'leadership' => true],
            ['name' => 'Zacharia Emmanuel Mwita',    'en_position' => 'Director',                       'sw_position' => 'Mkurugenzi',                     'leadership' => true],
            ['name' => 'Alexander Chacha Nyankaira', 'en_position' => 'Technical Director',             'sw_position' => 'Mkurugenzi wa Kiufundi',         'leadership' => true],
            ['name' => 'Selina James Mkaro',         'en_position' => 'Administrator',                  'sw_position' => 'Msimamizi',                      'leadership' => false],
            ['name' => 'Eng. Godfrey Julius Waigama','en_position' => 'Project Manager – Civil Works',  'sw_position' => 'Meneja wa Mradi – Kazi za Kiraia','leadership' => false],
            ['name' => 'Eng. Enock Geofrey Mahega',  'en_position' => 'Project Manager – Building Works','sw_position' => 'Meneja wa Mradi – Kazi za Majengo','leadership' => false],
            ['name' => 'Ryoba John Ryoba',           'en_position' => 'Safety Officer',                 'sw_position' => 'Afisa wa Usalama',               'leadership' => false],
            ['name' => 'Seleman Juma Hamis',         'en_position' => 'Supervisor',                     'sw_position' => 'Msimamizi',                      'leadership' => false],
        ];

        foreach ($team as $i => $t) {
            $slug = \Illuminate\Support\Str::slug($t['name']);
            $member = TeamMember::firstOrCreate(
                ['slug' => $slug],
                [
                    'name' => $t['name'],
                    'is_leadership' => $t['leadership'],
                    'display_order' => $i + 1,
                    'workflow_status' => 'draft',
                    'is_published' => false,
                ]
            );

            $member->translations()->updateOrCreate(
                ['language_code' => 'en'],
                ['position' => $t['en_position']]
            );

            $member->translations()->updateOrCreate(
                ['language_code' => 'sw'],
                ['position' => $t['sw_position']]
            );
        }

        // ============================================
        // CERTIFICATIONS — 4 verified certs from PDF (draft — Admin decides to publish)
        // ============================================
        $certs = [
            [
                'name' => 'Certificate of Incorporation',
                'slug' => 'brela-incorporation-2020',
                'issuing_authority' => 'BRELA (Business Registrations and Licensing Agency, Tanzania)',
                'certificate_number' => '142041189',
                'issued_date' => '2020-07-03',
                'description' => 'Incorporated under the Companies Act, 2002 (Company Limited) — Registration No. 142041189. Certificate No. 0003065.',
            ],
            [
                'name' => 'Taxpayer Identification Number (TIN)',
                'slug' => 'tra-tin',
                'issuing_authority' => 'Tanzania Revenue Authority (TRA)',
                'certificate_number' => '142-041-189',
                'issued_date' => '2020-07-03',
                'description' => 'Registered with TRA and assigned Taxpayer Identification Number (TIN) 142-041-189.',
            ],
            [
                'name' => 'Value Added Tax (VAT) Registration',
                'slug' => 'tra-vat',
                'issuing_authority' => 'Tanzania Revenue Authority (TRA)',
                'certificate_number' => '40-037754-L',
                'issued_date' => '2020-08-03',
                'description' => 'Registered for VAT under TIN 142-041-189; VRN 40-037754-L.',
            ],
            [
                'name' => 'OSHA Workplace Registration – Cleaning Services',
                'slug' => 'osha-cleaning-services',
                'issuing_authority' => 'Occupational Safety and Health Authority (OSHA, Tanzania)',
                'certificate_number' => '214 420 002',
                'issued_date' => '2023-10-01',
                'description' => 'Registered in accordance with Section 17 of the Occupational Health and Safety Act No. 5 of 2003. Nature of work: Cleaning Services (General cleaning of buildings). Address: Kewanja, Tarime District, Mara Region.',
            ],
        ];

        foreach ($certs as $i => $c) {
            Certification::firstOrCreate(
                ['slug' => $c['slug']],
                [
                    'name' => $c['name'],
                    'issuing_authority' => $c['issuing_authority'],
                    'certificate_number' => $c['certificate_number'],
                    'issued_date' => $c['issued_date'],
                    'description' => $c['description'],
                    'display_order' => $i + 1,
                    'workflow_status' => 'draft',
                    'is_published' => false,
                ]
            );
        }

        $this->command->info('✓ Pages: 1 (About, draft)');
        $this->command->info('✓ Services: 7 (draft)');
        $this->command->info('✓ Team members: 8 (draft)');
        $this->command->info('✓ Certifications: 4 verified (draft — publish in Admin)');
    }
}