<?php
// Start session
session_start();

// Include database configuration
require_once '../config/db.php';

// Page title and description
$pageTitle = 'Student Portal Login';
$pageDescription = 'Login to access student dashboard and resources';

// Handle login form submission
if ($_POST && isset($_POST['student_login'])) {
    $username = sanitizeInput($_POST['username']);
    $password = sanitizeInput($_POST['password']);
    
    // Basic validation
    if (empty($username) || empty($password)) {
        $login_error = 'Please enter both username and password';
    } else {
        // In a real application, you would verify against the database
        // For demo purposes, we'll use simple credentials
        if ($username === 'student' && $password === 'student123') {
            $_SESSION['student_logged_in'] = true;
            $_SESSION['student_username'] = $username;
            $_SESSION['student_id'] = 'STU001';
            $_SESSION['student_name'] = 'John Doe';
            
            logActivity('Student login successful - Username: ' . $username);
            header('Location: dashboard.php');
            exit();
        } else {
            $login_error = 'Invalid username or password';
            logActivity('Student login failed - Username: ' . $username);
        }
    }
}

// If already logged in, redirect to dashboard
if (isset($_SESSION['student_logged_in']) && $_SESSION['student_logged_in'] === true) {
    header('Location: dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - BSK School</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .login-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
    </style>
</head>
<body>
    <div class="login-bg flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-md">
            
            <div class="px-8 pt-8 pb-6 text-center">
                <div class="bg-blue-600 text-white w-16 h-16 rounded-full flex items-center justify-center font-bold text-2xl mx-auto mb-4">
                    BSK
                </div>
                <h1 class="text-2xl font-bold text-gray-800">Student Portal</h1>
                <p class="text-gray-600 mt-2">Access your academic dashboard</p>
            </div>
            
            
            <div class="px-8 pb-8">
                <?php if (isset($login_error)): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                        <?php echo $login_error; ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST" class="space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Student ID / Username</label>
                        <input type="text" name="username" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-300"
                               placeholder="Enter your student ID">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                        <input type="password" name="password" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-300"
                               placeholder="Enter your password">
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input type="checkbox" name="remember" class="mr-2">
                            <label class="text-sm text-gray-600">Remember me</label>
                        </div>
                        <a href="#" class="text-sm text-blue-600 hover:text-blue-800">Forgot password?</a>
                    </div>
                    
                    <button type="submit" name="student_login" 
                            class="w-full bg-blue-600 text-white py-3 px-4 rounded-lg hover:bg-blue-700 transition duration-300 font-semibold">
                        Login to Portal
                    </button>
                </form>
                
                
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <div class="text-center space-y-3">
                        <p class="text-sm text-gray-600">Need help accessing your account?</p>
                        <div class="flex justify-center space-x-4 text-sm">
                            <a href="../contact" class="text-blue-600 hover:text-blue-800">Contact Support</a>
                            <span class="text-gray-400">|</span>
                            <a href="../admissions" class="text-blue-600 hover:text-blue-800">New Student?</a>
                        </div>
                    </div>
                </div>
                
                
                <div class="mt-6 text-center">
                    <a href="../" class="text-gray-600 hover:text-gray-800 text-sm">
                        ← Back to BSK School Website
                    </a>
                </div>
                
                
                <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                    <p class="text-sm text-blue-800 font-medium mb-2">Demo Credentials:</p>
                    <div class="text-xs text-blue-700 space-y-1">
                        <p><strong>Username:</strong> student</p>
                        <p><strong>Password:</strong> student123</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    
    <div class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 p-4">
        <div class="max-w-4xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-center">
                <div class="flex items-center justify-center space-x-2 text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    <span class="text-sm font-medium">View Grades</span>
                </div>
                <div class="flex items-center justify-center space-x-2 text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4m-6 0h6a2 2 0 012 2v10a2 2 0 01-2 2H8a2 2 0 01-2-2V9a2 2 0 012-2z"></path>
                    </svg>
                    <span class="text-sm font-medium">Assignments</span>
                </div>
                <div class="flex items-center justify-center space-x-2 text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                    </svg>
                    <span class="text-sm font-medium">Messages</span>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const username = this.username.value.trim();
            const password = this.password.value.trim();
            
            if (!username || !password) {
                e.preventDefault();
                alert('Please enter both username and password');
                return false;
            }
            
            // Show loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            submitBtn.innerHTML = 'Logging in...';
            submitBtn.disabled = true;
        });
        
        // Auto-focus on username field
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelector('input[name="username"]').focus();
        });
    </script>
</body>
</html>
