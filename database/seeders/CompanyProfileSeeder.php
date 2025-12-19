<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Service;
use App\Models\Portfolio;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\Setting;

class CompanyProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Settings
        Setting::create(['key' => 'company_name', 'value' => 'PT Teknologi Digital Indonesia']);
        Setting::create(['key' => 'company_tagline', 'value' => 'Solusi Digital Transformation & IT Terpercaya']);
        Setting::create(['key' => 'company_description', 'value' => 'Kami adalah perusahaan teknologi yang berfokus pada transformasi digital dan solusi IT untuk membantu bisnis Anda berkembang di era digital.']);
        Setting::create(['key' => 'company_address', 'value' => 'Jl. Teknologi No. 123, Jakarta Selatan, DKI Jakarta 12345']);
        Setting::create(['key' => 'company_phone', 'value' => '+62 21 1234 5678']);
        Setting::create(['key' => 'company_email', 'value' => 'info@teknologidigital.id']);
        Setting::create(['key' => 'facebook_url', 'value' => 'https://facebook.com/teknologidigital']);
        Setting::create(['key' => 'twitter_url', 'value' => 'https://twitter.com/teknologidigital']);
        Setting::create(['key' => 'instagram_url', 'value' => 'https://instagram.com/teknologidigital']);
        Setting::create(['key' => 'linkedin_url', 'value' => 'https://linkedin.com/company/teknologidigital']);

        // Services
        Service::create([
            'title' => 'Pengembangan Website',
            'description' => 'Kami membuat website profesional yang responsif, cepat, dan SEO-friendly untuk meningkatkan kehadiran online bisnis Anda.',
            'icon' => 'heroicon-o-globe-alt',
            'order' => 1,
            'is_active' => true
        ]);

        Service::create([
            'title' => 'Aplikasi Mobile',
            'description' => 'Pengembangan aplikasi mobile native dan hybrid untuk iOS dan Android yang user-friendly dan performa tinggi.',
            'icon' => 'heroicon-o-device-phone-mobile',
            'order' => 2,
            'is_active' => true
        ]);

        Service::create([
            'title' => 'Cloud Solutions',
            'description' => 'Migrasi dan manajemen infrastruktur cloud untuk meningkatkan skalabilitas dan efisiensi operasional bisnis Anda.',
            'icon' => 'heroicon-o-cloud',
            'order' => 3,
            'is_active' => true
        ]);

        Service::create([
            'title' => 'Digital Marketing',
            'description' => 'Strategi pemasaran digital yang komprehensif untuk meningkatkan brand awareness dan konversi penjualan.',
            'icon' => 'heroicon-o-megaphone',
            'order' => 4,
            'is_active' => true
        ]);

        Service::create([
            'title' => 'UI/UX Design',
            'description' => 'Desain antarmuka yang menarik dan pengalaman pengguna yang optimal untuk aplikasi dan website Anda.',
            'icon' => 'heroicon-o-paint-brush',
            'order' => 5,
            'is_active' => true
        ]);

        Service::create([
            'title' => 'IT Consulting',
            'description' => 'Konsultasi teknologi informasi untuk membantu Anda membuat keputusan strategis dalam transformasi digital.',
            'icon' => 'heroicon-o-light-bulb',
            'order' => 6,
            'is_active' => true
        ]);

        // Portfolio
        Portfolio::create([
            'title' => 'E-Commerce Platform Nasional',
            'description' => 'Pengembangan platform e-commerce skala besar dengan fitur lengkap untuk marketplace B2B dan B2C.',
            'client' => 'PT Retail Indonesia',
            'category' => 'Web Development',
            'image' => 'portfolio1.jpg',
            'url' => 'https://example.com',
            'project_date' => '2024-01-15',
            'technologies' => ['Laravel', 'Vue.js', 'TailwindCSS', 'MySQL'],
            'order' => 1,
            'is_featured' => true,
            'is_active' => true
        ]);

        Portfolio::create([
            'title' => 'Aplikasi Banking Mobile',
            'description' => 'Aplikasi mobile banking yang aman dan mudah digunakan dengan fitur transfer, pembayaran, dan investasi.',
            'client' => 'Bank Digital Nusantara',
            'category' => 'Mobile App',
            'image' => 'portfolio2.jpg',
            'url' => 'https://example.com',
            'project_date' => '2024-03-20',
            'technologies' => ['Flutter', 'Firebase', 'Node.js'],
            'order' => 2,
            'is_featured' => true,
            'is_active' => true
        ]);

        Portfolio::create([
            'title' => 'Sistem Manajemen Rumah Sakit',
            'description' => 'Platform terintegrasi untuk manajemen pasien, jadwal dokter, dan administrasi rumah sakit.',
            'client' => 'RS Sehat Sentosa',
            'category' => 'Enterprise Software',
            'image' => 'portfolio3.jpg',
            'project_date' => '2023-11-10',
            'technologies' => ['Laravel', 'React', 'PostgreSQL'],
            'order' => 3,
            'is_featured' => false,
            'is_active' => true
        ]);

        // Team Members
        TeamMember::create([
            'name' => 'Budi Santoso',
            'position' => 'CEO & Founder',
            'bio' => 'Pemimpin visioner dengan pengalaman 15 tahun di industri teknologi dan transformasi digital.',
            'photo' => 'team1.jpg',
            'email' => 'budi@teknologidigital.id',
            'linkedin' => 'https://linkedin.com/in/budisantoso',
            'order' => 1,
            'is_active' => true
        ]);

        TeamMember::create([
            'name' => 'Siti Nurhaliza',
            'position' => 'CTO',
            'bio' => 'Expert dalam arsitektur software dan cloud computing dengan berbagai sertifikasi internasional.',
            'photo' => 'team2.jpg',
            'email' => 'siti@teknologidigital.id',
            'linkedin' => 'https://linkedin.com/in/sitinurhaliza',
            'order' => 2,
            'is_active' => true
        ]);

        TeamMember::create([
            'name' => 'Ahmad Pratama',
            'position' => 'Lead Developer',
            'bio' => 'Full-stack developer dengan spesialisasi dalam Laravel, Vue.js, dan React Native.',
            'photo' => 'team3.jpg',
            'email' => 'ahmad@teknologidigital.id',
            'linkedin' => 'https://linkedin.com/in/ahmadpratama',
            'order' => 3,
            'is_active' => true
        ]);

        TeamMember::create([
            'name' => 'Dewi Lestari',
            'position' => 'UI/UX Designer',
            'bio' => 'Designer kreatif yang passionate dalam menciptakan pengalaman pengguna yang luar biasa.',
            'photo' => 'team4.jpg',
            'email' => 'dewi@teknologidigital.id',
            'linkedin' => 'https://linkedin.com/in/dewilestari',
            'order' => 4,
            'is_active' => true
        ]);

        // Testimonials
        Testimonial::create([
            'client_name' => 'Andi Wijaya',
            'client_position' => 'Direktur Operasional',
            'client_company' => 'PT Retail Indonesia',
            'testimonial' => 'Kerjasama dengan tim Teknologi Digital Indonesia sangat memuaskan. Mereka profesional, responsif, dan menghasilkan produk berkualitas tinggi sesuai harapan.',
            'rating' => 5,
            'order' => 1,
            'is_active' => true
        ]);

        Testimonial::create([
            'client_name' => 'Maya Kusuma',
            'client_position' => 'VP Digital Banking',
            'client_company' => 'Bank Digital Nusantara',
            'testimonial' => 'Aplikasi yang dikembangkan sangat user-friendly dan aman. Proses pengembangan berjalan lancar dengan komunikasi yang baik.',
            'rating' => 5,
            'order' => 2,
            'is_active' => true
        ]);

        Testimonial::create([
            'client_name' => 'Dr. Rudi Hartono',
            'client_position' => 'Direktur Rumah Sakit',
            'client_company' => 'RS Sehat Sentosa',
            'testimonial' => 'Sistem manajemen rumah sakit yang mereka bangun sangat membantu meningkatkan efisiensi operasional kami. Highly recommended!',
            'rating' => 5,
            'order' => 3,
            'is_active' => true
        ]);
    }
}
