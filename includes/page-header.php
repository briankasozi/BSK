<?php
// Define page-specific header configurations
$headerConfigs = [
    'about.php' => [
        'image' => 'assets/images/header/MDD1.jpg',
        'title' => 'About BSK School',
        'subtitle' => 'Discover our mission, vision, and commitment to educational excellence',
        'gradient' => 'from-blue-900/70 via-blue-800/60 to-blue-700/70'
    ],
    'academics.php' => [
        'image' => 'assets/images/header/MDD2.jpg',
        'title' => 'Academic Excellence',
        'subtitle' => 'Nurturing minds and building futures through comprehensive education',
        'gradient' => 'from-emerald-900/70 via-emerald-800/60 to-emerald-700/70'
    ],
    'staff.php' => [
        'image' => 'assets/images/header/MDD4.jpg',
        'title' => 'Our Dedicated Staff',
        'subtitle' => 'Meet our passionate educators committed to your success',
        'gradient' => 'from-purple-900/70 via-purple-800/60 to-purple-700/70'
    ],
    'admissions.php' => [
        'image' => 'assets/images/header/MDD5.jpg',
        'title' => 'Admissions',
        'subtitle' => 'Begin your journey to excellence with BSK School',
        'gradient' => 'from-orange-900/70 via-orange-800/60 to-orange-700/70'
    ],
    'contact.php' => [
        'image' => 'assets/images/header/MDD6.jpg',
        'title' => 'Contact Us',
        'subtitle' => 'Get in touch and discover how we can help your child succeed',
        'gradient' => 'from-teal-900/70 via-teal-800/60 to-teal-700/70'
    ],
    'results.php' => [
        'image' => 'assets/images/header/MDD7.jpg',
        'title' => 'Academic Results',
        'subtitle' => 'Our students\' outstanding achievements and performance',
        'gradient' => 'from-indigo-900/70 via-indigo-800/60 to-indigo-700/70'
    ],
    'school-rules.php' => [
        'image' => 'assets/images/header/MDD8.jpg',
        'title' => 'School Rules & Guidelines',
        'subtitle' => 'Building character and maintaining excellence through discipline',
        'gradient' => 'from-red-900/70 via-red-800/60 to-red-700/70'
    ],
    // Default fallback
    'default' => [
        'image' => 'assets/images/header/MDD.jpg',
        'title' => 'BSK School',
        'subtitle' => 'Excellence in Education',
        'gradient' => 'from-blue-900/70 via-blue-800/60 to-blue-700/70'
    ]
];

// Get current page filename
$currentPage = basename($_SERVER['PHP_SELF']);

// Get configuration for current page or use default
$config = isset($headerConfigs[$currentPage]) ? $headerConfigs[$currentPage] : $headerConfigs['default'];

// Allow page-specific overrides
$headerImage = isset($pageHeaderImage) ? $pageHeaderImage : $config['image'];
$headerTitle = isset($pageHeaderTitle) ? $pageHeaderTitle : $config['title'];
$headerSubtitle = isset($pageHeaderSubtitle) ? $pageHeaderSubtitle : $config['subtitle'];
$headerGradient = isset($pageHeaderGradient) ? $pageHeaderGradient : $config['gradient'];
?>

<section class="relative h-80 md:h-96 overflow-hidden">
    <div class="absolute inset-0">
        <img src="<?php echo $headerImage; ?>" 
             alt="<?php echo $headerTitle; ?>" 
             class="w-full h-full object-cover object-center transform scale-105 transition-transform duration-700 hover:scale-110">
    </div>
    
    <div class="absolute inset-0 bg-gradient-to-br <?php echo $headerGradient; ?>"></div>
    
    <div class="relative z-10 h-full flex items-center justify-center">
        <div class="container mx-auto px-4 text-center text-white">
            <div class="max-w-4xl mx-auto">
                <h1 class="text-4xl md:text-6xl font-bold mb-4 text-shadow-strong leading-tight">
                    <?php echo $headerTitle; ?>
                </h1>
                <p class="text-lg md:text-xl max-w-3xl mx-auto text-shadow-strong leading-relaxed opacity-95">
                    <?php echo $headerSubtitle; ?>
                </p>
                
                <div class="mt-8 flex justify-center">
                    <div class="w-24 h-1 bg-gradient-to-r from-transparent via-white to-transparent opacity-70 rounded-full"></div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="absolute top-10 right-10 w-20 h-20 bg-white/10 rounded-full blur-xl opacity-70 animate-pulse"></div>
    <div class="absolute bottom-10 left-10 w-16 h-16 bg-white/10 rounded-full blur-xl opacity-50 animate-pulse" style="animation-delay: 1s;"></div>
    <div class="absolute top-1/2 left-20 w-12 h-12 bg-white/10 rounded-full blur-xl opacity-60 animate-pulse" style="animation-delay: 2s;"></div>
</section>

<style>
    .text-shadow-strong {
        text-shadow: 2px 2px 4px rgba(0,0,0,0.8), 0px 0px 10px rgba(0,0,0,0.5);
    }
    
    @keyframes pulse {
        0%, 100% { opacity: 0.4; }
        50% { opacity: 0.8; }
    }
    
    .animate-pulse {
        animation: pulse 3s ease-in-out infinite;
    }
</style>