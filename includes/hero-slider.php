<section class="relative h-screen overflow-hidden">
    <style>
        .slider-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            filter: brightness(0.7) contrast(1.1) saturate(1.2);
            transition: all 0.5s ease-in-out;
        }
        
        .slide.active .slider-image {
            transform: scale(1.05);
            filter: brightness(0.8) contrast(1.15) saturate(1.3);
        }
        
        .slide {
            background: linear-gradient(45deg, rgba(0,0,0,0.3), rgba(0,0,0,0.1));
        }
        
        .gradient-overlay {
            background: linear-gradient(
                135deg,
                rgba(30, 58, 138, 0.4) 0%,
                rgba(245, 158, 11, 0.3) 25%,
                rgba(0, 0, 0, 0.5) 50%,
                rgba(6, 95, 70, 0.3) 75%,
                rgba(30, 64, 175, 0.4) 100%
            );
        }
        
        .text-shadow-strong {
            text-shadow: 2px 2px 4px rgba(0,0,0,0.8), 0px 0px 10px rgba(0,0,0,0.5);
        }
        
        .backdrop-blur-sm {
            backdrop-filter: blur(2px);
            background: rgba(0, 0, 0, 0.2);
        }
        
        .slide-content {
            animation: slideInUp 1s ease-out;
        }
        
        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
    
    <div class="slider-container relative w-full h-full">
        <div class="slide active absolute inset-0 transition-all duration-1000 ease-in-out">
            <div class="gradient-overlay absolute inset-0 z-10"></div>
            <img src="assets/images/slider/bsk1.jpg" alt="BSK School Campus" class="slider-image" loading="eager">
            <div class="absolute inset-0 flex items-center justify-center z-20">
                <div class="slide-content text-center text-white px-4 backdrop-blur-sm rounded-2xl p-8 max-w-5xl mx-auto">
                    <h1 class="text-5xl md:text-7xl font-bold mb-6 text-shadow-strong leading-tight">Welcome to BSK School</h1>
                    <p class="text-xl md:text-2xl mb-8 max-w-4xl mx-auto text-shadow-strong leading-relaxed">Nurturing excellence, inspiring innovation, and building tomorrow's leaders through quality education and character development.</p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                        <a href="admissions" class="bg-blue-800 hover:bg-blue-900 text-white px-10 py-4 rounded-xl font-bold text-lg transition-all duration-300 transform hover:scale-105 hover:shadow-2xl">Apply Now</a>
                        <a href="about" class="border-3 border-white text-white px-10 py-4 rounded-xl font-bold text-lg hover:bg-white hover:text-blue-800 transition-all duration-300 transform hover:scale-105 hover:shadow-2xl">Learn More</a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="slide absolute inset-0 transition-all duration-1000 ease-in-out opacity-0">
            <div class="gradient-overlay absolute inset-0 z-10"></div>
            <img src="assets/images/slider/bsk2.jpg" alt="BSK School Students" class="slider-image" loading="lazy">
            <div class="absolute inset-0 flex items-center justify-center z-20">
                <div class="slide-content text-center text-white px-4 backdrop-blur-sm rounded-2xl p-8 max-w-5xl mx-auto">
                    <h1 class="text-5xl md:text-7xl font-bold mb-6 text-shadow-strong leading-tight">Excellence in Education</h1>
                    <p class="text-xl md:text-2xl mb-8 max-w-4xl mx-auto text-shadow-strong leading-relaxed">Empowering students with knowledge, skills, and values needed for success in the 21st century.</p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                        <a href="academics" class="bg-emerald-700 hover:bg-emerald-800 text-white px-10 py-4 rounded-xl font-bold text-lg transition-all duration-300 transform hover:scale-105 hover:shadow-2xl">Our Programs</a>
                        <a href="contact" class="border-3 border-white text-white px-10 py-4 rounded-xl font-bold text-lg hover:bg-white hover:text-emerald-700 transition-all duration-300 transform hover:scale-105 hover:shadow-2xl">Contact Us</a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="slide absolute inset-0 transition-all duration-1000 ease-in-out opacity-0">
            <div class="gradient-overlay absolute inset-0 z-10"></div>
            <img src="assets/images/slider/bsk (2).jpg" alt="BSK School Facilities" class="slider-image" loading="lazy">
            <div class="absolute inset-0 flex items-center justify-center z-20">
                <div class="slide-content text-center text-white px-4 backdrop-blur-sm rounded-2xl p-8 max-w-5xl mx-auto">
                    <h1 class="text-5xl md:text-7xl font-bold mb-6 text-shadow-strong leading-tight">Modern Facilities</h1>
                    <p class="text-xl md:text-2xl mb-8 max-w-4xl mx-auto text-shadow-strong leading-relaxed">State-of-the-art classrooms, laboratories, and recreational facilities for holistic development.</p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                        <a href="about" class="bg-amber-600 hover:bg-amber-700 text-white px-10 py-4 rounded-xl font-bold text-lg transition-all duration-300 transform hover:scale-105 hover:shadow-2xl">Explore Campus</a>
                        <a href="admissions" class="border-3 border-white text-white px-10 py-4 rounded-xl font-bold text-lg hover:bg-white hover:text-amber-600 transition-all duration-300 transform hover:scale-105 hover:shadow-2xl">Join Us</a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="slide absolute inset-0 transition-all duration-1000 ease-in-out opacity-0">
            <div class="gradient-overlay absolute inset-0 z-10"></div>
            <img src="assets/images/slider/bsk (3).jpg" alt="BSK School Activities" class="slider-image" loading="lazy">
            <div class="absolute inset-0 flex items-center justify-center z-20">
                <div class="slide-content text-center text-white px-4 backdrop-blur-sm rounded-2xl p-8 max-w-5xl mx-auto">
                    <h1 class="text-5xl md:text-7xl font-bold mb-6 text-shadow-strong leading-tight">Holistic Development</h1>
                    <p class="text-xl md:text-2xl mb-8 max-w-4xl mx-auto text-shadow-strong leading-relaxed">Beyond academics - sports, arts, and character building for well-rounded students.</p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                        <a href="academics" class="bg-orange-600 hover:bg-orange-700 text-white px-10 py-4 rounded-xl font-bold text-lg transition-all duration-300 transform hover:scale-105 hover:shadow-2xl">Activities</a>
                        <a href="contact" class="border-3 border-white text-white px-10 py-4 rounded-xl font-bold text-lg hover:bg-white hover:text-orange-600 transition-all duration-300 transform hover:scale-105 hover:shadow-2xl">Learn More</a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="slide absolute inset-0 transition-all duration-1000 ease-in-out opacity-0">
            <div class="gradient-overlay absolute inset-0 z-10"></div>
            <img src="assets/images/slider/bsk (4).jpg" alt="BSK School Success" class="slider-image" loading="lazy">
            <div class="absolute inset-0 flex items-center justify-center z-20">
                <div class="slide-content text-center text-white px-4 backdrop-blur-sm rounded-2xl p-8 max-w-5xl mx-auto">
                    <h1 class="text-5xl md:text-7xl font-bold mb-6 text-shadow-strong leading-tight">Your Success Story Starts Here</h1>
                    <p class="text-xl md:text-2xl mb-8 max-w-4xl mx-auto text-shadow-strong leading-relaxed">Join thousands of successful graduates who began their journey at BSK School.</p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                        <a href="admissions" class="bg-red-700 hover:bg-red-800 text-white px-10 py-4 rounded-xl font-bold text-lg transition-all duration-300 transform hover:scale-105 hover:shadow-2xl">Apply Today</a>
                        <a href="about" class="border-3 border-white text-white px-10 py-4 rounded-xl font-bold text-lg hover:bg-white hover:text-red-700 transition-all duration-300 transform hover:scale-105 hover:shadow-2xl">Our Story</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 flex space-x-3 z-30">
        <button class="slider-dot w-4 h-4 rounded-full bg-white bg-opacity-60 hover:bg-opacity-90 transition-all duration-300 transform hover:scale-125 shadow-lg active border-2 border-white" onclick="currentSlide(1)"></button>
        <button class="slider-dot w-4 h-4 rounded-full bg-white bg-opacity-60 hover:bg-opacity-90 transition-all duration-300 transform hover:scale-125 shadow-lg border-2 border-transparent" onclick="currentSlide(2)"></button>
        <button class="slider-dot w-4 h-4 rounded-full bg-white bg-opacity-60 hover:bg-opacity-90 transition-all duration-300 transform hover:scale-125 shadow-lg border-2 border-transparent" onclick="currentSlide(3)"></button>
        <button class="slider-dot w-4 h-4 rounded-full bg-white bg-opacity-60 hover:bg-opacity-90 transition-all duration-300 transform hover:scale-125 shadow-lg border-2 border-transparent" onclick="currentSlide(4)"></button>
        <button class="slider-dot w-4 h-4 rounded-full bg-white bg-opacity-60 hover:bg-opacity-90 transition-all duration-300 transform hover:scale-125 shadow-lg border-2 border-transparent" onclick="currentSlide(5)"></button>
    </div>
    
    <button class="absolute left-6 top-1/2 transform -translate-y-1/2 bg-black bg-opacity-40 hover:bg-opacity-70 text-white p-4 rounded-full transition-all duration-300 transform hover:scale-110 shadow-2xl z-30" onclick="plusSlides(-1)">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
    </button>
    <button class="absolute right-6 top-1/2 transform -translate-y-1/2 bg-black bg-opacity-40 hover:bg-opacity-70 text-white p-4 rounded-full transition-all duration-300 transform hover:scale-110 shadow-2xl z-30" onclick="plusSlides(1)">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
        </svg>
    </button>
</section>

<script>
// Image Slider Functionality
let slideIndex = 1;
let slideTimer;

// Initialize slider
document.addEventListener('DOMContentLoaded', function() {
    showSlides(slideIndex);
    autoSlide();
});

// Next/previous controls
function plusSlides(n) {
    showSlides(slideIndex += n);
    resetTimer();
}

// Thumbnail image controls
function currentSlide(n) {
    showSlides(slideIndex = n);
    resetTimer();
}

function showSlides(n) {
    let slides = document.getElementsByClassName("slide");
    let dots = document.getElementsByClassName("slider-dot");
    
    if (n > slides.length) {slideIndex = 1}
    if (n < 1) {slideIndex = slides.length}
    
    // Hide all slides
    for (let i = 0; i < slides.length; i++) {
        slides[i].classList.remove("active");
        slides[i].style.opacity = "0";
    }
    
    // Remove active styling from all dots
    for (let i = 0; i < dots.length; i++) {
        dots[i].classList.remove("active");
        dots[i].classList.remove("border-white");
        dots[i].classList.add("border-transparent");
        dots[i].style.backgroundColor = "rgba(255, 255, 255, 0.6)";
        dots[i].style.transform = "scale(1)";
    }
    
    // Show current slide with enhanced effects
    if (slides[slideIndex - 1]) {
        slides[slideIndex - 1].classList.add("active");
        slides[slideIndex - 1].style.opacity = "1";
    }
    
    // Highlight current dot with enhanced styling
    if (dots[slideIndex - 1]) {
        dots[slideIndex - 1].classList.add("active");
        dots[slideIndex - 1].classList.remove("border-transparent");
        dots[slideIndex - 1].classList.add("border-white");
        dots[slideIndex - 1].style.backgroundColor = "rgba(255, 255, 255, 0.95)";
        dots[slideIndex - 1].style.transform = "scale(1.2)";
    }
}

// Auto slide functionality
function autoSlide() {
    slideTimer = setInterval(function() {
        slideIndex++;
        if (slideIndex > document.getElementsByClassName("slide").length) {
            slideIndex = 1;
        }
        showSlides(slideIndex);
    }, 5000); // Change slide every 5 seconds
}

// Reset timer when user manually changes slides
function resetTimer() {
    clearInterval(slideTimer);
    autoSlide();
}

// Pause auto-slide on hover
document.querySelector('.slider-container').addEventListener('mouseenter', function() {
    clearInterval(slideTimer);
});

document.querySelector('.slider-container').addEventListener('mouseleave', function() {
    autoSlide();
});

// Keyboard navigation
document.addEventListener('keydown', function(e) {
    if (e.key === 'ArrowLeft') {
        plusSlides(-1);
    } else if (e.key === 'ArrowRight') {
        plusSlides(1);
    }
});

// Touch/swipe support for mobile
let startX = 0;
let endX = 0;

document.querySelector('.slider-container').addEventListener('touchstart', function(e) {
    startX = e.changedTouches[0].screenX;
});

document.querySelector('.slider-container').addEventListener('touchend', function(e) {
    endX = e.changedTouches[0].screenX;
    handleSwipe();
});

function handleSwipe() {
    if (endX < startX - 50) {
        plusSlides(1); // Swipe left, next slide
    }
    if (endX > startX + 50) {
        plusSlides(-1); // Swipe right, previous slide
    }
}
</script>
