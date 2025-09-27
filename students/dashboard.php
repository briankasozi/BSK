<?php
// Start session
session_start();

// Include database configuration
require_once '../config/db.php';

// Check if student is logged in
if (!isset($_SESSION['student_logged_in']) || $_SESSION['student_logged_in'] !== true) {
    header('Location: login.php');
    exit();
}

// Handle logout
if (isset($_GET['logout'])) {
    logActivity('Student logout - ID: ' . $_SESSION['student_id']);
    session_destroy();
    header('Location: login.php');
    exit();
}

// Page title
$pageTitle = 'Student Dashboard';

// Get student info from session
$studentName = $_SESSION['student_name'];
$studentId = $_SESSION['student_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - BSK School</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    
    <nav class="bg-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <div class="bg-blue-600 text-white w-10 h-10 rounded-lg flex items-center justify-center font-bold text-lg mr-3">
                        BSK
                    </div>
                    <div>
                        <h1 class="text-lg font-bold text-gray-800">Student Portal</h1>
                        <p class="text-xs text-gray-600">Welcome, <?php echo $studentName; ?></p>
                    </div>
                </div>
                
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-gray-600">ID: <?php echo $studentId; ?></span>
                    <a href="?logout=true" class="text-red-600 hover:text-red-800 text-sm font-medium">Logout</a>
                </div>
            </div>
        </div>
    </nav>
    
    <div class="container mx-auto px-4 py-8">
        
        <div class="bg-gradient-to-r from-blue-600 to-purple-700 text-white rounded-lg p-8 mb-8">
            <h2 class="text-3xl font-bold mb-4">Welcome back, <?php echo $studentName; ?>!</h2>
            <p class="text-blue-100">Access your academic information, assignments, and school resources.</p>
        </div>
        
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center">
                    <div class="bg-green-100 p-3 rounded-full mr-4">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-600">Overall GPA</p>
                        <p class="text-2xl font-bold text-gray-900">3.8</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center">
                    <div class="bg-blue-100 p-3 rounded-full mr-4">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-600">Subjects</p>
                        <p class="text-2xl font-bold text-gray-900">8</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center">
                    <div class="bg-yellow-100 p-3 rounded-full mr-4">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-600">Pending Tasks</p>
                        <p class="text-2xl font-bold text-gray-900">3</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center">
                    <div class="bg-purple-100 p-3 rounded-full mr-4">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-600">Attendance</p>
                        <p class="text-2xl font-bold text-gray-900">94%</p>
                    </div>
                </div>
            </div>
        </div>
        
        
        <div class="grid lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-2 space-y-6">
                
                <div class="bg-white rounded-lg shadow-sm">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800">Recent Assignments</h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                <div>
                                    <h4 class="font-medium text-gray-800">Mathematics - Algebra Problems</h4>
                                    <p class="text-sm text-gray-600">Due: Tomorrow, 11:59 PM</p>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <span class="px-3 py-1 bg-red-100 text-red-800 text-xs font-medium rounded-full">
                                        Due Soon
                                    </span>
                                    <button class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                        View
                                    </button>
                                </div>
                            </div>
                            
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                <div>
                                    <h4 class="font-medium text-gray-800">English - Essay on Climate Change</h4>
                                    <p class="text-sm text-gray-600">Due: Oct 28, 2025</p>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <span class="px-3 py-1 bg-yellow-100 text-yellow-800 text-xs font-medium rounded-full">
                                        In Progress
                                    </span>
                                    <button class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                        View
                                    </button>
                                </div>
                            </div>
                            
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                <div>
                                    <h4 class="font-medium text-gray-800">Physics - Lab Report</h4>
                                    <p class="text-sm text-gray-600">Due: Oct 30, 2025</p>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-medium rounded-full">
                                        Submitted
                                    </span>
                                    <button class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                        View
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-4 text-center">
                            <button class="text-blue-600 hover:text-blue-800 font-medium">
                                View All Assignments →
                            </button>
                        </div>
                    </div>
                </div>
                
                
                <div class="bg-white rounded-lg shadow-sm">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800">Current Grades</h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            <div class="flex items-center justify-between p-3 border-l-4 border-green-500 bg-green-50">
                                <div>
                                    <h4 class="font-medium text-gray-800">Mathematics</h4>
                                    <p class="text-sm text-gray-600">Last updated: 3 days ago</p>
                                </div>
                                <div class="text-right">
                                    <div class="text-2xl font-bold text-green-600">A-</div>
                                    <div class="text-sm text-gray-500">92%</div>
                                </div>
                            </div>
                            
                            <div class="flex items-center justify-between p-3 border-l-4 border-blue-500 bg-blue-50">
                                <div>
                                    <h4 class="font-medium text-gray-800">English</h4>
                                    <p class="text-sm text-gray-600">Last updated: 1 week ago</p>
                                </div>
                                <div class="text-right">
                                    <div class="text-2xl font-bold text-blue-600">B+</div>
                                    <div class="text-sm text-gray-500">87%</div>
                                </div>
                            </div>
                            
                            <div class="flex items-center justify-between p-3 border-l-4 border-purple-500 bg-purple-50">
                                <div>
                                    <h4 class="font-medium text-gray-800">Physics</h4>
                                    <p class="text-sm text-gray-600">Last updated: 2 days ago</p>
                                </div>
                                <div class="text-right">
                                    <div class="text-2xl font-bold text-purple-600">A</div>
                                    <div class="text-sm text-gray-500">95%</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-4 text-center">
                            <button class="text-blue-600 hover:text-blue-800 font-medium">
                                View Full Report Card →
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            
            <div class="space-y-6">
                
                <div class="bg-white rounded-lg shadow-sm">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800">Quick Actions</h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-3">
                            <button class="w-full text-left p-3 rounded-lg border border-gray-200 hover:bg-gray-50 transition duration-300">
                                <div class="flex items-center">
                                    <div class="bg-blue-100 p-2 rounded mr-3">
                                        📚
                                    </div>
                                    <span class="font-medium">View Timetable</span>
                                </div>
                            </button>
                            
                            <button class="w-full text-left p-3 rounded-lg border border-gray-200 hover:bg-gray-50 transition duration-300">
                                <div class="flex items-center">
                                    <div class="bg-green-100 p-2 rounded mr-3">
                                        💰
                                    </div>
                                    <span class="font-medium">Fee Statement</span>
                                </div>
                            </button>
                            
                            <button class="w-full text-left p-3 rounded-lg border border-gray-200 hover:bg-gray-50 transition duration-300">
                                <div class="flex items-center">
                                    <div class="bg-purple-100 p-2 rounded mr-3">
                                        📄
                                    </div>
                                    <span class="font-medium">Download Documents</span>
                                </div>
                            </button>
                            
                            <button class="w-full text-left p-3 rounded-lg border border-gray-200 hover:bg-gray-50 transition duration-300">
                                <div class="flex items-center">
                                    <div class="bg-yellow-100 p-2 rounded mr-3">
                                        📝
                                    </div>
                                    <span class="font-medium">Submit Assignment</span>
                                </div>
                            </button>
                        </div>
                    </div>
                </div>
                
                
                <div class="bg-white rounded-lg shadow-sm">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800">Upcoming Events</h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            <div class="flex items-start space-x-3">
                                <div class="bg-red-100 text-red-600 p-2 rounded-lg text-sm font-bold">
                                    26<br>OCT
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-800">Math Test</h4>
                                    <p class="text-sm text-gray-600">Algebra & Geometry</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-3">
                                <div class="bg-blue-100 text-blue-600 p-2 rounded-lg text-sm font-bold">
                                    30<br>OCT
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-800">Science Fair</h4>
                                    <p class="text-sm text-gray-600">Project presentations</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-3">
                                <div class="bg-green-100 text-green-600 p-2 rounded-lg text-sm font-bold">
                                    05<br>NOV
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-800">Parent Meeting</h4>
                                    <p class="text-sm text-gray-600">Mid-term progress</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                
                <div class="bg-white rounded-lg shadow-sm">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800">Recent Messages</h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-3">
                            <div class="p-3 bg-gray-50 rounded-lg">
                                <div class="flex justify-between items-start mb-1">
                                    <p class="font-medium text-sm text-gray-800">Math Teacher</p>
                                    <span class="text-xs text-gray-500">2h ago</span>
                                </div>
                                <p class="text-sm text-gray-600">Great work on your last assignment!</p>
                            </div>
                            
                            <div class="p-3 bg-gray-50 rounded-lg">
                                <div class="flex justify-between items-start mb-1">
                                    <p class="font-medium text-sm text-gray-800">School Admin</p>
                                    <span class="text-xs text-gray-500">1d ago</span>
                                </div>
                                <p class="text-sm text-gray-600">Reminder: Science fair next week</p>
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
        </div>
    </div>
</body>
</html>
