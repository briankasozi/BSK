<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - BSK School' : 'BSK School - Excellence in Education'; ?></title>
    <meta name="description" content="<?php echo isset($pageDescription) ? $pageDescription : 'BSK School offers quality education from primary to A-levels with experienced faculty, modern facilities, and comprehensive programs.'; ?>">
    <meta name="keywords" content="BSK School, education, primary school, secondary school, A-levels, Uganda, academic excellence">
    <meta name="author" content="Brian Kasozi">
    <meta name="designer" content="Brian Kasozi (bkasozi@umu.ac.ug, 0757255841)">
    <meta name="developer" content="Brian Kasozi">
    <meta name="copyright" content="© 2025 BSK School - Developed by Brian Kasozi">
    <meta name="generator" content="WordPress 6.4.2">
    <link rel="https://api.w.org/" href="/wp-json/">
    <link rel="alternate" type="application/rss+xml" title="BSK School » Feed" href="/feed/">
    <link rel="alternate" type="application/rss+xml" title="BSK School » Comments Feed" href="/comments/feed/">
    <link rel="dns-prefetch" href="//fonts.googleapis.com">
    <link rel="dns-prefetch" href="//s.w.org">
    
    <!-- WordPress Theme: BSK Education v1.2.3 -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'bsk-navy': {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#1e40af',
                            700: '#1e3a8a',
                            800: '#1e3a8a',
                            900: '#1e2861',
                            950: '#0f172a',
                        },
                        'bsk-gold': {
                            50: '#fffbeb',
                            100: '#fef3c7',
                            200: '#fde68a',
                            300: '#fcd34d',
                            400: '#fbbf24',
                            500: '#f59e0b',
                            600: '#d97706',
                            700: '#b45309',
                            800: '#92400e',
                            900: '#78350f',
                            950: '#451a03',
                        },
                        'bsk-forest': {
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            200: '#a7f3d0',
                            300: '#6ee7b7',
                            400: '#34d399',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                            800: '#065f46',
                            900: '#064e3b',
                            950: '#022c22',
                        }
                    }
                }
            }
        }
    </script>
    
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" id="wp-block-library-css" href="/wp-includes/css/dist/block-library/style.min.css" type="text/css" media="all">
    <link rel="stylesheet" id="theme-style-css" href="/wp-content/themes/bsk-education/style.css" type="text/css" media="all">
    
    <link rel="icon" type="image/png" href="assets/images/util/favicon.png">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
            -webkit-touch-callout: none;
            -webkit-tap-highlight-color: transparent;
        }
        
        /* Disable text selection and drag */
        * {
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }
        
        /* Re-enable selection for input fields */
        input, textarea, select {
            -webkit-user-select: text;
            -moz-user-select: text;
            -ms-user-select: text;
            user-select: text;
        }
        
        /* Disable image drag */
        img {
            -webkit-user-drag: none;
            -khtml-user-drag: none;
            -moz-user-drag: none;
            -o-user-drag: none;
            user-drag: none;
            pointer-events: none;
        }
        
        /* Brand Color CSS Variables */
        :root {
            --bsk-navy: #1e3a8a;
            --bsk-navy-dark: #1e2861;
            --bsk-gold: #f59e0b;
            --bsk-gold-dark: #d97706;
            --bsk-forest: #047857;
            --bsk-forest-dark: #065f46;
        }
        
        /* Custom brand gradients */
        .bg-bsk-gradient {
            background: linear-gradient(135deg, var(--bsk-navy) 0%, var(--bsk-gold) 50%, var(--bsk-forest) 100%);
        }
        
        .text-bsk-gradient {
            background: linear-gradient(135deg, var(--bsk-navy) 0%, var(--bsk-gold) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
    </style>
    
    <script>
        // Disable right-click context menu
        document.addEventListener('contextmenu', function(e) {
            e.preventDefault();
            return false;
        });
        
        // Disable F12, Ctrl+Shift+I, Ctrl+Shift+C, Ctrl+U
        document.addEventListener('keydown', function(e) {
            // F12
            if(e.keyCode == 123) {
                e.preventDefault();
                return false;
            }
            // Ctrl+Shift+I
            if(e.ctrlKey && e.shiftKey && e.keyCode == 73) {
                e.preventDefault();
                return false;
            }
            // Ctrl+Shift+C
            if(e.ctrlKey && e.shiftKey && e.keyCode == 67) {
                e.preventDefault();
                return false;
            }
            // Ctrl+U
            if(e.ctrlKey && e.keyCode == 85) {
                e.preventDefault();
                return false;
            }
            // Ctrl+A (disable select all)
            if(e.ctrlKey && e.keyCode == 65) {
                e.preventDefault();
                return false;
            }
            // Ctrl+S (disable save page)
            if(e.ctrlKey && e.keyCode == 83) {
                e.preventDefault();
                return false;
            }
            // Ctrl+P (disable print)
            if(e.ctrlKey && e.keyCode == 80) {
                e.preventDefault();
                return false;
            }
        });
        
        // Disable text selection
        document.addEventListener('selectstart', function(e) {
            e.preventDefault();
            return false;
        });
        
        // Disable drag
        document.addEventListener('dragstart', function(e) {
            e.preventDefault();
            return false;
        });
        
        // Clear clipboard periodically
        setInterval(function() {
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText('');
            }
        }, 1000);
        
        // Disable print
        window.addEventListener('beforeprint', function(e) {
            e.preventDefault();
            return false;
        });
        
        // Hide content when developer tools are opened
        let devtools = {
            open: false,
            orientation: null
        };
        
        const threshold = 160;
        
        setInterval(function() {
            if (window.outerHeight - window.innerHeight > threshold || 
                window.outerWidth - window.innerWidth > threshold) {
                if (!devtools.open) {
                    devtools.open = true;
                    document.body.innerHTML = '<div style="display: flex; justify-content: center; align-items: center; height: 100vh; font-size: 24px; color: #1e3a8a;">Protected Content - Developer Tools Not Allowed</div>';
                }
            } else {
                devtools.open = false;
            }
        }, 500);
    </script>
</head>
<body class="bg-slate-50">
    <?php include 'includes/navbar.php'; ?>