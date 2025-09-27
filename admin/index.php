<?php
// Start session
session_start();

// Include database configuration
require_once '../config/db.php';

// Page title and description
$pageTitle = 'Admin Dashboard';
$pageDescription = 'BSK School Administration Panel';

// Check if admin is logged in (basic implementation)
// In a real application, you would have proper authentication
$isAdminLoggedIn = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

// Handle login
if ($_POST && isset($_POST['admin_login'])) {
    $username = sanitizeInput($_POST['username']);
    $password = sanitizeInput($_POST['password']);
    
    // Simple admin credentials (in production, use hashed passwords from database)
    if ($username === 'admin' && $password === 'admin123') {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_username'] = $username;
        logActivity('Admin login successful');
        header('Location: index.php');
        exit();
    } else {
        $login_error = 'Invalid username or password';
        logActivity('Admin login failed - Username: ' . $username);
    }
}

// Handle logout
if (isset($_GET['logout'])) {
    logActivity('Admin logout');
    session_destroy();
    header('Location: index.php');
    exit();
}

// If not logged in, show login form
if (!$isAdminLoggedIn) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin Login - BSK School</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="bg-gray-100 min-h-screen flex items-center justify-center">
        <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
            <div class="text-center mb-6">
                <div class="bg-blue-600 text-white w-16 h-16 rounded-full flex items-center justify-center font-bold text-2xl mx-auto mb-4">
                    BSK
                </div>
                <h1 class="text-2xl font-bold text-gray-800">Admin Login</h1>
                <p class="text-gray-600">BSK School Administration</p>
            </div>
            
            <?php if (isset($login_error)): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <?php echo $login_error; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Username</label>
                    <input type="text" name="username" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="Enter admin username">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                    <input type="password" name="password" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="Enter password">
                </div>
                
                <button type="submit" name="admin_login" 
                        class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 transition duration-300">
                    Login
                </button>
            </form>
            
            <div class="mt-4 text-center">
                <a href="../" class="text-blue-600 hover:text-blue-800 text-sm">
                    ← Back to Website
                </a>
            </div>
            
            <div class="mt-6 p-3 bg-yellow-50 border border-yellow-200 rounded">
                <p class="text-xs text-yellow-800">
                    <strong>Demo Credentials:</strong><br>
                    Username: admin<br>
                    Password: admin123
                </p>
            </div>
        </div>
    </body>
    </html>
    <?php
    exit();
}

// Admin Dashboard HTML
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .sidebar { min-height: 100vh; }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex">
        
        <div class="sidebar bg-gray-800 text-white w-64 p-6">
            <div class="mb-8">
                <div class="bg-blue-600 text-white w-12 h-12 rounded-lg flex items-center justify-center font-bold text-xl mb-3">
                    BSK
                </div>
                <h2 class="text-xl font-bold">Admin Panel</h2>
                <p class="text-gray-400 text-sm">Welcome, <?php echo $_SESSION['admin_username']; ?></p>
            </div>
            
            <nav class="space-y-2">
                <a href="#dashboard" class="block py-2 px-4 rounded hover:bg-gray-700 active bg-gray-700">
                    📊 Dashboard
                </a>
                <a href="#applications" class="block py-2 px-4 rounded hover:bg-gray-700">
                    📝 Applications
                </a>
                <a href="#messages" class="block py-2 px-4 rounded hover:bg-gray-700">
                    💬 Messages
                </a>
                <a href="#students" class="block py-2 px-4 rounded hover:bg-gray-700">
                    👥 Students
                </a>
                <a href="#settings" class="block py-2 px-4 rounded hover:bg-gray-700">
                    ⚙️ Settings
                </a>
                <a href="?logout=true" class="block py-2 px-4 rounded hover:bg-red-600 text-red-300">
                    🚪 Logout
                </a>
            </nav>
        </div>
        
        
        <div class="flex-1 p-8">
            
            <div class="bg-white rounded-lg shadow-sm p-6 mb-8">
                <h1 class="text-2xl font-bold text-gray-800">Admin Dashboard</h1>
                <p class="text-gray-600">Manage BSK School operations</p>
            </div>
            
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <div class="flex items-center">
                        <div class="bg-blue-100 p-3 rounded-full mr-4">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-600">Total Students</p>
                            <p class="text-2xl font-bold text-gray-900">1,247</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <div class="flex items-center">
                        <div class="bg-green-100 p-3 rounded-full mr-4">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-600">New Applications</p>
                            <p class="text-2xl font-bold text-gray-900">23</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <div class="flex items-center">
                        <div class="bg-yellow-100 p-3 rounded-full mr-4">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-600">Messages</p>
                            <p class="text-2xl font-bold text-gray-900">8</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <div class="flex items-center">
                        <div class="bg-purple-100 p-3 rounded-full mr-4">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-600">Teachers</p>
                            <p class="text-2xl font-bold text-gray-900">45</p>
                        </div>
                    </div>
                </div>
            </div>
            
            
            <div class="grid lg:grid-cols-2 gap-8">
                
                <div class="bg-white rounded-lg shadow-sm">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800">Recent Applications</h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div>
                                    <p class="font-medium text-gray-800">John Doe</p>
                                    <p class="text-sm text-gray-600">Grade 7 - Applied 2 hours ago</p>
                                </div>
                                <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs font-medium rounded-full">
                                    Pending
                                </span>
                            </div>
                            
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div>
                                    <p class="font-medium text-gray-800">Jane Smith</p>
                                    <p class="text-sm text-gray-600">Grade 5 - Applied 1 day ago</p>
                                </div>
                                <span class="px-2 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">
                                    Approved
                                </span>
                            </div>
                            
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div>
                                    <p class="font-medium text-gray-800">Michael Johnson</p>
                                    <p class="text-sm text-gray-600">A-Level - Applied 2 days ago</p>
                                </div>
                                <span class="px-2 py-1 bg-yellow-100 text-yellow-800 text-xs font-medium rounded-full">
                                    Pending
                                </span>
                            </div>
                        </div>
                        
                        <div class="mt-4 text-center">
                            <button class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                View All Applications →
                            </button>
                        </div>
                    </div>
                </div>
                
                
                <div class="bg-white rounded-lg shadow-sm">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800">Recent Messages</h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            <div class="p-3 bg-gray-50 rounded-lg">
                                <div class="flex justify-between items-start mb-2">
                                    <p class="font-medium text-gray-800">Sarah Wilson</p>
                                    <span class="text-xs text-gray-500">1 hour ago</span>
                                </div>
                                <p class="text-sm text-gray-600">Inquiry about admission requirements...</p>
                                <span class="inline-block mt-2 px-2 py-1 bg-red-100 text-red-800 text-xs font-medium rounded-full">
                                    Unread
                                </span>
                            </div>
                            
                            <div class="p-3 bg-gray-50 rounded-lg">
                                <div class="flex justify-between items-start mb-2">
                                    <p class="font-medium text-gray-800">David Brown</p>
                                    <span class="text-xs text-gray-500">3 hours ago</span>
                                </div>
                                <p class="text-sm text-gray-600">Question about school fees...</p>
                                <span class="inline-block mt-2 px-2 py-1 bg-gray-100 text-gray-800 text-xs font-medium rounded-full">
                                    Read
                                </span>
                            </div>
                            
                            <div class="p-3 bg-gray-50 rounded-lg">
                                <div class="flex justify-between items-start mb-2">
                                    <p class="font-medium text-gray-800">Emma Davis</p>
                                    <span class="text-xs text-gray-500">1 day ago</span>
                                </div>
                                <p class="text-sm text-gray-600">Transportation service inquiry...</p>
                                <span class="inline-block mt-2 px-2 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">
                                    Replied
                                </span>
                            </div>
                        </div>
                        
                        <div class="mt-4 text-center">
                            <button class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                View All Messages →
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            
            <div class="mt-8">
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Quick Actions</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4">
                        <button class="p-4 text-center border border-gray-200 rounded-lg hover:bg-gray-50 transition duration-300">
                            <div class="text-2xl mb-2">👥</div>
                            <div class="text-sm font-medium">Add Student</div>
                        </button>
                        
                        <button class="p-4 text-center border border-gray-200 rounded-lg hover:bg-gray-50 transition duration-300">
                            <div class="text-2xl mb-2">👨‍🏫</div>
                            <div class="text-sm font-medium">Add Teacher</div>
                        </button>
                        
                        <button class="p-4 text-center border border-gray-200 rounded-lg hover:bg-gray-50 transition duration-300">
                            <div class="text-2xl mb-2">📧</div>
                            <div class="text-sm font-medium">Send Notice</div>
                        </button>
                        
                        <button class="p-4 text-center border border-gray-200 rounded-lg hover:bg-gray-50 transition duration-300">
                            <div class="text-2xl mb-2">📊</div>
                            <div class="text-sm font-medium">Generate Report</div>
                        </button>
                        
                        <button class="p-4 text-center border border-gray-200 rounded-lg hover:bg-gray-50 transition duration-300">
                            <div class="text-2xl mb-2">💰</div>
                            <div class="text-sm font-medium">Fee Management</div>
                        </button>
                        
                        <button class="p-4 text-center border border-gray-200 rounded-lg hover:bg-gray-50 transition duration-300">
                            <div class="text-2xl mb-2">⚙️</div>
                            <div class="text-sm font-medium">Settings</div>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Simple navigation handling
        document.addEventListener('DOMContentLoaded', function() {
            const navLinks = document.querySelectorAll('nav a[href^="#"]');
            
            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    // Remove active class from all links
                    navLinks.forEach(l => l.classList.remove('bg-gray-700', 'active'));
                    
                    // Add active class to clicked link
                    this.classList.add('bg-gray-700', 'active');
                    
                    // Here you would normally load different content
                    // For now, just show which section was clicked
                    const section = this.getAttribute('href').substring(1);
                    console.log('Navigating to:', section);
                });
            });
        });
    </script>
</body>
</html>
