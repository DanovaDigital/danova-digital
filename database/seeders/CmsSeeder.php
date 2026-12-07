<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\PricingPlan;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class CmsSeeder extends Seeder
{
    public function run(): void
    {
        // Site settings - Contact
        $this->upsertSetting('contact.email', 'tanya@danovadigital.com', 'contact');
        $this->upsertSetting('contact.email_subject', 'Tanya Proyek Website | Danova', 'contact');
        $this->upsertSetting('contact.email_body', "Hi Danova Team,\n\nNama:\nBrand/Usaha:\nWebsite/Sosmed:\nLayanan yang dibutuhkan: (Website / Landing Page / Brand System)\nBudget range:\nTimeline:\nTujuan:\n\nThanks,", 'contact');
        $this->upsertSetting('contact.whatsapp', '6285111044812', 'contact');
        $this->upsertSetting('contact.whatsapp_prefill', 'Hi Danova, saya tertarik diskusi project website.', 'contact');
        $this->upsertSetting('contact.whatsapp_label', 'WhatsApp Kami', 'contact');
        $this->upsertSetting('contact.email_label', 'Email Danova', 'contact');

        // Site settings - Stats
        $this->upsertSetting('stats.projects', '100+', 'stats');
        $this->upsertSetting('stats.rating', '4.9', 'stats');
        $this->upsertSetting('stats.on_time', '95%', 'stats');

        // Site settings - Hero Features
        $this->upsertSetting('hero.feature1_title', 'UI/UX Design', 'hero');
        $this->upsertSetting('hero.feature1_description', 'Interface yang clean, jelas, dan premium.', 'hero');
        $this->upsertSetting('hero.feature2_title', 'Web Development', 'hero');
        $this->upsertSetting('hero.feature2_description', 'Blade SSR + performa yang ringan.', 'hero');

        // Pricing
        PricingPlan::query()->firstOrCreate(
            ['name' => 'Starter'],
            [
                'sort_order' => 1,
                'is_featured' => false,
                'is_published' => true,
                'price' => 'Rp 3jt+',
                'subtitle' => 'Landing page 1 halaman, cepat & rapi.',
                'features' => [
                    '1 page (Hero, Services, CTA)',
                    'Responsive design (mobile + desktop)',
                    'Basic SEO + performance',
                    '1–2 revisi desain',
                    'Estimasi: 10–14 hari kerja',
                    'Deliverables: HTML/CSS/JS final + assets',
                    'Pembayaran: 50% DP, 50% sebelum launch',
                ],
                'cta_label' => 'Choose Starter',
                'cta_package_name' => 'Starter',
                'cta_package_price' => 'Rp 3jt+',
            ]
        );

        PricingPlan::query()->firstOrCreate(
            ['name' => 'Growth'],
            [
                'sort_order' => 2,
                'is_featured' => true,
                'is_published' => true,
                'price' => 'Rp 7.5jt+',
                'subtitle' => 'Paket paling ideal untuk agency/business.',
                'features' => [
                    'Multi-section landing (5–7 sections)',
                    'Design system mini + komponen reusable',
                    'CMS integration (optional)',
                    'Performance + accessibility audit',
                    '3–4 revisi desain + 2 revisi konten',
                    'Estimasi: 3–4 minggu',
                    'Deliverables: Source code + dokumentasi',
                    'Pembayaran: 40% DP, 40% mid, 20% launch',
                ],
                'cta_label' => 'Choose Growth',
                'cta_package_name' => 'Growth',
                'cta_package_price' => 'Rp 7.5jt+',
            ]
        );

        PricingPlan::query()->firstOrCreate(
            ['name' => 'Premium'],
            [
                'sort_order' => 3,
                'is_featured' => false,
                'is_published' => true,
                'price' => 'Custom',
                'subtitle' => 'Untuk brand yang butuh full visual system.',
                'features' => [
                    'Discovery workshop + competitive analysis',
                    'Full website (multi-page) + brand system',
                    'Advanced interactions & animations',
                    'Content strategy + copywriting support',
                    'Unlimited revisions (dalam scope)',
                    'Estimasi: 6–10 minggu (project-based)',
                    'Deliverables: Full source + design files',
                    'Pembayaran: Milestone-based (custom)',
                ],
                'cta_label' => 'Request a Quote',
                'cta_package_name' => 'Premium',
                'cta_package_price' => 'Custom',
            ]
        );

        // Work projects
        Project::query()->firstOrCreate(
            ['slug' => 'ecommerce-brand-redesign'],
            [
                'sort_order' => 1,
                'is_published' => true,
                'title' => 'E-commerce Brand Redesign',
                'subtitle' => 'Transformasi total brand fashion e-commerce menjadi luxury experience. Konversi meningkat 65% dalam 3 bulan pertama.',
                'hero_image_url' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=1200&q=80',
                'challenge' => 'Tampilan brand terasa generik dan kurang premium.',
                'solution' => 'Membangun design system yang konsisten, micro-interactions yang halus, dan visual hierarchy yang kuat.',
                'results' => ['Konversi +65% dalam 3 bulan', 'Brand perception lebih premium'],
                'features' => ['Design system', 'Micro-interactions', 'Optimized checkout flow'],
                'tech' => ['Laravel', 'Blade', 'Vite'],
                'testimonial' => [
                    'text' => 'Transformasinya terasa sekali, lebih premium dan lebih meyakinkan.',
                    'author' => 'Client',
                    'role' => 'E-commerce Brand',
                ],
            ]
        );

        Project::query()->firstOrCreate(
            ['slug' => 'saas-landing-page'],
            [
                'sort_order' => 2,
                'is_published' => true,
                'title' => 'SaaS Landing Page',
                'subtitle' => 'Landing page modern dengan fokus pada clarity dan trust. Trial signup meningkat 320% dalam 2 bulan.',
                'hero_image_url' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=1200&q=80',
                'challenge' => 'Value proposition kurang jelas dan trust rendah.',
                'solution' => 'Data storytelling yang kuat, social proof strategis, dan CTA placement yang conversion-focused.',
                'results' => ['Trial signup +320% dalam 2 bulan', 'Bounce rate turun'],
                'features' => ['Hero messaging', 'Social proof', 'CTA funnel'],
                'tech' => ['Laravel', 'Blade', 'CSS'],
                'testimonial' => [
                    'text' => 'Visual dan struktur halamannya bikin produk kami jauh lebih meyakinkan.',
                    'author' => 'Client',
                    'role' => 'SaaS Team',
                ],
            ]
        );

        Project::query()->firstOrCreate(
            ['slug' => 'agency-portfolio-site'],
            [
                'sort_order' => 3,
                'is_published' => true,
                'title' => 'Agency Portfolio Site',
                'subtitle' => 'Portfolio visual-first dengan project showcase yang kuat. Inquiry rate meningkat 80% dan project value naik 2x.',
                'hero_image_url' => 'https://images.unsplash.com/photo-1557804506-669a67965ba0?w=1200&q=80',
                'challenge' => 'Portfolio kurang mencerminkan kualitas agency.',
                'solution' => 'Full-screen showcases, interaksi custom, dan layout yang menonjolkan outcome.',
                'results' => ['Inquiry rate +80%', 'Average project value 2x'],
                'features' => ['Project showcase', 'Interaction detail', 'Responsive layout'],
                'tech' => ['Laravel', 'Blade', 'Vite'],
                'testimonial' => [
                    'text' => 'Portfolio kami akhirnya tampil setara agency internasional.',
                    'author' => 'Client',
                    'role' => 'Creative Agency',
                ],
            ]
        );

        // Testimonials
        Testimonial::query()->firstOrCreate(
            ['name' => 'Rizky Ananda'],
            [
                'sort_order' => 1,
                'is_featured' => false,
                'is_published' => true,
                'title' => 'Founder, FreshBite (F&B)',
                'quote' => 'Website kami sekarang terlihat premium dan profesional. Dalam 2 bulan, online orders naik 120% dan brand awareness meningkat tajam. Worth every rupiah!',
                'avatar_url' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=200&h=200&fit=crop',
            ]
        );

        Testimonial::query()->firstOrCreate(
            ['name' => 'Maya Kusuma'],
            [
                'sort_order' => 2,
                'is_featured' => true,
                'is_published' => true,
                'title' => 'Marketing Lead, TechHub Indonesia',
                'quote' => 'Perhatian Danova pada detail piksel benar-benar terlihat. Bounce rate turun 40%, dan kami dapat feedback luar biasa tentang visual dari klien enterprise.',
                'avatar_url' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=200&h=200&fit=crop',
            ]
        );

        Testimonial::query()->firstOrCreate(
            ['name' => 'Arief Hidayat'],
            [
                'sort_order' => 3,
                'is_featured' => false,
                'is_published' => true,
                'title' => 'CEO, Kreativa Studio (Design Agency)',
                'quote' => 'Akhirnya portfolio kami tampil setara dengan agency internasional. Inquiry rate naik 3x dan rata-rata project value meningkat signifikan. Highly recommended!',
                'avatar_url' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=200&h=200&fit=crop',
            ]
        );

        // FAQs
        foreach (require database_path('data/faqs.php') as $index => [$question, $answer]) {
            Faq::query()->firstOrCreate(
                ['question' => $question],
                ['sort_order' => $index + 1, 'is_published' => true, 'answer' => $answer]
            );
        }
    }

    private function upsertSetting(string $key, string $value, ?string $group = null): void
    {
        SiteSetting::query()->firstOrCreate(
            ['key' => $key],
            [
                'group' => $group,
                'value' => $value,
            ]
        );
    }
}
