<!-- Navigation Bar -->
<nav class="bg-white shadow-lg fixed w-full top-0 z-50">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center py-4">
            <!-- Logo -->
            <div class="flex items-center">
                <div class="bg-gradient-to-r from-blue-50 to-emerald-50 rounded-lg p-2 shadow-sm">
                    <img src="assets/images/util/logo.jpg" alt="BSK School Logo" class="h-12 w-auto filter brightness-110 contrast-110">
                </div>
            </div>
            
<!-- Navigation Bar -->
<nav class="bg-white shadow-lg fixed w-full top-0 z-50">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center py-4">
            <!-- Logo -->
            <div class="flex items-center">
                <div class="bg-gradient-to-r from-blue-50 to-emerald-50 rounded-lg p-2 shadow-sm">
                    <img src="assets/images/util/logo.jpg" alt="BSK School Logo" class="h-12 w-auto filter brightness-110 contrast-110">
                </div>
            </div>
            
            <!-- Desktop Navigation -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="index.php" class="text-gray-700 hover:text-blue-800 font-medium transition duration-300 <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'text-blue-800 border-b-2 border-amber-500' : ''; ?>">
                    Home
                </a>
                
                <!-- BSK Dropdown with Indicator -->
                <div class="relative group">
                    <a href="#" class="text-gray-700 hover:text-blue-800 font-medium transition duration-300 flex items-center <?php echo in_array(basename($_SERVER['PHP_SELF']), ['about.php', 'staff.php']) ? 'text-blue-800 border-b-2 border-amber-500' : ''; ?>">
                        BSK
                        <svg class="w-4 h-4 ml-1 transform group-hover:rotate-180 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </a>
                    <!-- Enhanced Dropdown Menu -->
                    <div class="absolute left-0 mt-3 w-64 bg-white rounded-xl shadow-xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transform translate-y-2 group-hover:translate-y-0 transition-all duration-300">
                        <div class="py-4">
                            <div class="px-4 py-2 border-b border-gray-100">
                                <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide">About BSK</h3>
                            </div>
                            <a href="about.php" class="flex items-center px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-800 transition duration-200">
                                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <div class="font-medium">About Us</div>
                                    <div class="text-xs text-gray-500">Our mission & leadership</div>
                                </div>
                            </a>
                            <a href="staff.php" class="flex items-center px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-800 transition duration-200">
                                <div class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center mr-3">
                                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <div class="font-medium">Our Staff</div>
                                    <div class="text-xs text-gray-500">Meet our dedicated teachers</div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Academics Mega Menu -->
                <div class="relative group">
                    <a href="academics.php" class="text-gray-700 hover:text-blue-800 font-medium transition duration-300 flex items-center <?php echo basename($_SERVER['PHP_SELF']) == 'academics.php' ? 'text-blue-800 border-b-2 border-amber-500' : ''; ?>">
                        Academics
                        <svg class="w-4 h-4 ml-1 transform group-hover:rotate-180 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </a>
                    <!-- Mega Menu -->
                    <div class="absolute left-0 mt-3 w-80 bg-white rounded-xl shadow-xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transform translate-y-2 group-hover:translate-y-0 transition-all duration-300">
                        <div class="py-4">
                            <div class="px-4 py-2 border-b border-gray-100">
                                <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Academic Programs</h3>
                            </div>
                            <div class="grid grid-cols-1 gap-1">
                                <a href="academics.php#olevels" class="flex items-center px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-800 transition duration-200">
                                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="font-medium">O-Level Program</div>
                                        <div class="text-xs text-gray-500">S1-S4 • Foundation studies</div>
                                    </div>
                                </a>
                                <a href="academics.php#alevels" class="flex items-center px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-800 transition duration-200">
                                    <div class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center mr-3">
                                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="font-medium">A-Level Program</div>
                                        <div class="text-xs text-gray-500">S5-S6 • Specialization streams</div>
                                    </div>
                                </a>
                                <a href="academics.php#programs" class="flex items-center px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-800 transition duration-200">
                                    <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                                        <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="font-medium">Special Programs</div>
                                        <div class="text-xs text-gray-500">Vocational & skills training</div>
                                    </div>
                                </a>
                                <a href="results.php" class="flex items-center px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-800 transition duration-200">
                                    <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center mr-3">
                                        <svg class="w-4 h-4 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="font-medium">Previous Performance</div>
                                        <div class="text-xs text-gray-500">Examination results & statistics</div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- School Life Dropdown with Indicator -->
                <div class="relative group">
                    <a href="#" class="text-gray-700 hover:text-blue-800 font-medium transition duration-300 flex items-center <?php echo in_array(basename($_SERVER['PHP_SELF']), ['school-rules.php']) ? 'text-blue-800 border-b-2 border-amber-500' : ''; ?>">
                        School Life
                        <svg class="w-4 h-4 ml-1 transform group-hover:rotate-180 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </a>
                    <!-- Enhanced Dropdown Menu -->
                    <div class="absolute left-0 mt-3 w-72 bg-white rounded-xl shadow-xl border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transform translate-y-2 group-hover:translate-y-0 transition-all duration-300">
                        <div class="py-4">
                            <div class="px-4 py-2 border-b border-gray-100">
                                <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Student Life</h3>
                            </div>
                            <a href="school-rules.php" class="flex items-center px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-800 transition duration-200">
                                <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center mr-3">
                                    <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <div class="font-medium">School Rules</div>
                                    <div class="text-xs text-gray-500">Guidelines & regulations</div>
                                </div>
                            </a>
                            <a href="students/login.php" class="flex items-center px-4 py-3 text-sm text-gray-700 hover:bg-blue-50 hover:text-blue-800 transition duration-200">
                                <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <div class="font-medium">Student Portal</div>
                                    <div class="text-xs text-gray-500">Login to access your account</div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                
                <a href="contact.php" class="text-gray-700 hover:text-blue-800 font-medium transition duration-300 <?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'text-blue-800 border-b-2 border-amber-500' : ''; ?>">
                    Contact
                </a>
                
                <!-- Call to Action Buttons -->
                <div class="flex items-center space-x-3">
                   <a href="admissions.php" class="bg-gradient-to-r from-blue-800 to-blue-900 text-white px-6 py-2 rounded-lg hover:from-blue-900 hover:to-blue-950 transition duration-300 font-medium shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        Apply Now
                    </a>
                </div>
            </div>
            
            <!-- Mobile Menu Button -->
            <div class="md:hidden">
                <button id="mobile-menu-button" class="text-gray-700 hover:text-blue-800 focus:outline-none transition duration-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>
        
        <!-- Mobile Navigation Menu -->
        <div id="mobile-menu" class="md:hidden hidden">
            <div class="px-2 pt-2 pb-3 space-y-1 bg-white border-t shadow-lg">
                <a href="index.php" class="block px-4 py-3 rounded-lg text-gray-700 hover:text-blue-800 hover:bg-blue-50 font-medium transition duration-200 <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'text-blue-800 bg-blue-100' : ''; ?>">
                    <div class="flex items-center">
                        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        Home
                    </div>
                </a>
                
                <!-- Mobile BSK Submenu -->
                <div>
                    <button id="mobile-bsk-btn" class="w-full text-left px-4 py-3 rounded-lg text-gray-700 hover:text-blue-800 hover:bg-blue-50 font-medium flex justify-between items-center transition duration-200 <?php echo in_array(basename($_SERVER['PHP_SELF']), ['about.php', 'staff.php']) ? 'text-blue-800 bg-blue-100' : ''; ?>">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                            BSK
                        </div>
                        <svg class="w-4 h-4 transform transition-transform duration-200" id="mobile-bsk-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div id="mobile-bsk-menu" class="hidden ml-6 mt-2 space-y-1 border-l-2 border-blue-100 pl-4">
                        <a href="about.php" class="block px-4 py-2 rounded-lg text-sm text-gray-600 hover:text-blue-800 hover:bg-blue-50 transition duration-200">
                            <div class="flex items-center">
                                <svg class="w-3 h-3 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                About
                            </div>
                        </a>
                        <a href="staff.php" class="block px-4 py-2 rounded-lg text-sm text-gray-600 hover:text-blue-800 hover:bg-blue-50 transition duration-200">
                            <div class="flex items-center">
                                <svg class="w-3 h-3 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                </svg>
                                Staff
                            </div>
                        </a>
                    </div>
                </div>
                
                <!-- Mobile Academics Submenu -->
                <div>
                    <button id="mobile-academics-btn" class="w-full text-left px-4 py-3 rounded-lg text-gray-700 hover:text-blue-800 hover:bg-blue-50 font-medium flex justify-between items-center transition duration-200 <?php echo basename($_SERVER['PHP_SELF']) == 'academics.php' ? 'text-blue-800 bg-blue-100' : ''; ?>">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                            Academics
                        </div>
                        <svg class="w-4 h-4 transform transition-transform duration-200" id="mobile-academics-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div id="mobile-academics-menu" class="hidden ml-6 mt-2 space-y-1 border-l-2 border-blue-100 pl-4">
                        <a href="academics.php#olevels" class="block px-4 py-2 rounded-lg text-sm text-gray-600 hover:text-blue-800 hover:bg-blue-50 transition duration-200">
                            <div class="flex items-center">
                                <svg class="w-3 h-3 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                                O-Level
                            </div>
                        </a>
                        <a href="academics.php#alevels" class="block px-4 py-2 rounded-lg text-sm text-gray-600 hover:text-blue-800 hover:bg-blue-50 transition duration-200">
                            <div class="flex items-center">
                                <svg class="w-3 h-3 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                                </svg>
                                A-Level
                            </div>
                        </a>
                        <a href="academics.php#programs" class="block px-4 py-2 rounded-lg text-sm text-gray-600 hover:text-blue-800 hover:bg-blue-50 transition duration-200">
                            <div class="flex items-center">
                                <svg class="w-3 h-3 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                                </svg>
                                Special Programs
                            </div>
                        </a>
                        <a href="results.php" class="block px-4 py-2 rounded-lg text-sm text-gray-600 hover:text-blue-800 hover:bg-blue-50 transition duration-200">
                            <div class="flex items-center">
                                <svg class="w-3 h-3 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                                Previous Performance
                            </div>
                        </a>
                    </div>
                </div>
                
                <!-- Mobile School Life Submenu -->
                <div>
                    <button id="mobile-school-life-btn" class="w-full text-left px-4 py-3 rounded-lg text-gray-700 hover:text-blue-800 hover:bg-blue-50 font-medium flex justify-between items-center transition duration-200 <?php echo basename($_SERVER['PHP_SELF']) == 'school-rules.php' ? 'text-blue-800 bg-blue-100' : ''; ?>">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                            School Life
                        </div>
                        <svg class="w-4 h-4 transform transition-transform duration-200" id="mobile-school-life-arrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div id="mobile-school-life-menu" class="hidden ml-6 mt-2 space-y-1 border-l-2 border-blue-100 pl-4">
                        <a href="school-rules.php" class="block px-4 py-2 rounded-lg text-sm text-gray-600 hover:text-blue-800 hover:bg-blue-50 transition duration-200">
                            <div class="flex items-center">
                                <svg class="w-3 h-3 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                School Rules
                            </div>
                        </a>
                        <a href="students/login.php" class="block px-4 py-2 rounded-lg text-sm text-gray-600 hover:text-blue-800 hover:bg-blue-50 transition duration-200">
                            <div class="flex items-center">
                                <svg class="w-3 h-3 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                                Student Portal
                            </div>
                        </a>
                    </div>
                </div>
                
                <a href="contact.php" class="block px-4 py-3 rounded-lg text-gray-700 hover:text-blue-800 hover:bg-blue-50 font-medium transition duration-200 <?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'text-blue-800 bg-blue-100' : ''; ?>">
                    <div class="flex items-center">
                        <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        Contact
                    </div>
                </a>
                
                <!-- Mobile Action Buttons -->
                <div class="px-4 py-3">
                    <a href="admissions.php" class="block w-full text-center bg-gradient-to-r from-blue-800 to-blue-900 text-white px-4 py-3 rounded-lg hover:from-blue-900 hover:to-blue-950 font-medium transition duration-300 shadow-lg hover:shadow-xl">
                        Apply Now
                    </a>
                </div>
            </div>
        </div>
    </div>
</nav>

<!-- Spacer for fixed navigation -->
<div class="h-20"></div>

<script>
// Mobile menu toggle
document.getElementById('mobile-menu-button').addEventListener('click', function() {
    const mobileMenu = document.getElementById('mobile-menu');
    mobileMenu.classList.toggle('hidden');
});

// Mobile academics submenu toggle
document.getElementById('mobile-academics-btn').addEventListener('click', function() {
    const submenu = document.getElementById('mobile-academics-menu');
    const arrow = document.getElementById('mobile-academics-arrow');
    
    submenu.classList.toggle('hidden');
    if (submenu.classList.contains('hidden')) {
        arrow.style.transform = 'rotate(0deg)';
    } else {
        arrow.style.transform = 'rotate(180deg)';
    }
});

// Mobile BSK submenu toggle
document.getElementById('mobile-bsk-btn').addEventListener('click', function() {
    const submenu = document.getElementById('mobile-bsk-menu');
    const arrow = document.getElementById('mobile-bsk-arrow');
    
    submenu.classList.toggle('hidden');
    if (submenu.classList.contains('hidden')) {
        arrow.style.transform = 'rotate(0deg)';
    } else {
        arrow.style.transform = 'rotate(180deg)';
    }
});

// Mobile school life submenu toggle
document.getElementById('mobile-school-life-btn').addEventListener('click', function() {
    const submenu = document.getElementById('mobile-school-life-menu');
    const arrow = document.getElementById('mobile-school-life-arrow');
    
    submenu.classList.toggle('hidden');
    if (submenu.classList.contains('hidden')) {
        arrow.style.transform = 'rotate(0deg)';
    } else {
        arrow.style.transform = 'rotate(180deg)';
    }
});

// Close mobile menu when clicking outside
document.addEventListener('click', function(event) {
    const mobileMenu = document.getElementById('mobile-menu');
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    
    if (!mobileMenu.contains(event.target) && !mobileMenuButton.contains(event.target)) {
        mobileMenu.classList.add('hidden');
    }
});

// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});
</script>