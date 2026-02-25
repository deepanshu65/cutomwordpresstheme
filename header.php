<?php
/**
 * The header for our theme - Clean and Minimal Design
 * FIXED VERSION - Desktop submenu hover working properly
 *
 * @package pinaak
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="google-site-verification" content="Aay5zYEcvLoVKpSGOFn6mMmMw3wnnMziMtojVF0lbJo" />
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <title><?php wp_title(); ?></title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        
        <link 
          href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&display=swap" 
          rel="stylesheet"
          media="print"
          onload="this.media='all'"
        >
    <!--<link-->
    <!--  href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"-->
    <!--  rel="stylesheet"-->
    <!--  media="print"-->
    <!--  onload="this.media='all'"-->
    <!-->
    
    <!--<noscript>-->
    <!--<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!--</noscript>-->


    
  
<!--    <link rel="preconnect" href="https://www.googletagmanager.com">-->
<!--<link rel="dns-prefetch" href="https://www.googletagmanager.com">-->
  <!-- Load Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Tag Manager -->
    
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-5292XCJX');</script>
    <!-- End Google Tag Manager -->
    
   <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "ProfessionalService",
          "@id": "https://theeatwellplate.in/#professionalservice",
          "name": "Dietitian Sangeeta – The Eat Well Plate",
          "url": "https://theeatwellplate.in/",
          "logo": {
            "@type": "ImageObject",
            "url": "https://theeatwellplate.in/wp-content/uploads/2026/02/the-eat-well-plate-logo.png"
          },
          "image": {
            "@type": "ImageObject",
            "url": "https://theeatwellplate.in/wp-content/uploads/2026/02/the-eat-well-plate-logo.png"
          },
          "telephone": "+91-82838-20521",
          "description": "Dietitian Sangeeta is a professional dietitian and nutritionist in Chandigarh offering personalized diet plans for weight loss, PCOD, diabetes, gut health, and lifestyle management.",
          "knowsAbout": [
            "Dietitian",
            "Nutritionist",
            "Weight Loss Diet",
            "PCOD Diet",
            "Diabetes Diet",
            "Gut Health Nutrition",
            "Sports Nutrition"
          ],
          "address": {
            "@type": "PostalAddress",
            "streetAddress": "SCO 8, Third Floor, 17E",
            "addressLocality": "Chandigarh",
            "addressRegion": "Chandigarh",
            "postalCode": "160017",
            "addressCountry": "IN"
          },
          "openingHoursSpecification": {
            "@type": "OpeningHoursSpecification",
            "dayOfWeek": [
              "Monday",
              "Tuesday",
              "Wednesday",
              "Thursday",
              "Friday",
              "Saturday"
            ],
            "opens": "09:30",
            "closes": "17:30"
          },
          "sameAs": [
            "https://www.instagram.com/theeatwellplate/",
            "https://www.facebook.com/TheEatwellPlate/",
            "https://www.youtube.com/@DietitianSangeeta-TheEatWellPl",
            "https://in.pinterest.com/TheEatwellPlate/"
          ],
          "priceRange": "₹₹",
          "areaServed": {
            "@type": "City",
            "name": "Chandigarh"
          }
        }
        </script>
        


 

    <!--<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />-->
    
    <?php wp_head(); ?>
    
    <style>
        /* Clean and Minimal Design Variables */
       :root {
            --primary-green: #25765F;
            --primary-pink: #FADCE9;
            --background-light: #FAF7F2;
            --text-dark: #25765F;
            --text-green: #FADCE9;
            --white: #ffffff;       
            --border-gray: #25765F;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --text-gray: #6b7280;
            --primary-green-hover: #1e5f4d;
            --font-primary: "Outfit", system-ui, -apple-system, sans-serif;
        }
         * {
            font-family: var(--font-primary);
            box-sizing: border-box;
            }

        /* Clean Header Styles */
        .clean-header {
            background: var(--white);
            border-bottom: 1px solid var(--border-gray);
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .clean-header.scrolled {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        /* Logo Styles */
        .logo-container {
            display: flex;
            align-items: center;
            text-decoration: none;
            transition: opacity 0.3s ease;
        }

        .logo-container:hover {
            opacity: 0.8;
        }

        .site-title {
            color: var(--text-dark);
            font-weight: 700;
            font-size: 1.5rem;
            margin: 0;
            line-height: 1.2;
        }

        .site-description {
            color: var(--text-gray);
            font-size: 0.875rem;
            margin: 0;
            font-weight: 500;
        }

        /* Clean Navigation */
        .nav-link {
            color: var(--text-dark);
            font-weight: 500;
            font-size: 17px;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
            display: flex;
            align-items: center;
        }

        .nav-link:hover {
            color: var(--primary-green);
            background-color: var(--gray-50);
        }

        .nav-link.active {
            color: var(--primary-green);
            background-color: var(--gray-100);
        }

        /* Services Dropdown - FIXED FOR DESKTOP HOVER */
        .services-dropdown {
            position: relative;
        }

        .services-dropdown .dropdown-icon {
            margin-left: 4px;
            transition: transform 0.3s ease;
            font-size: 0.75rem;
        }

        .services-dropdown:hover .dropdown-icon {
            transform: rotate(180deg);
        }

        /* Submenu container - DESKTOP HOVER FIX */
        .submenu {
            min-width: 12rem;
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05);
            margin-top: 0;
            padding-top: 8px;
            list-style: none;
            padding-left: 0;
        }

        /* DESKTOP: Show on hover */
        @media (min-width: 1024px) {
            .submenu {
                position: absolute;
                left: 0;
                top: 100%;
                background: var(--white);
                border: 1px solid var(--gray-300);
                border-radius: 0.375rem;
                opacity: 0;
                visibility: hidden;
                transition: opacity 0.2s ease, visibility 0.2s ease;
                z-index: 50;
            }

            .services-dropdown:hover .submenu {
                opacity: 1;
                visibility: visible;
            }

            /* Add padding area to bridge gap between link and menu */
            .services-dropdown::after {
                content: '';
                position: absolute;
                top: 100%;
                left: 0;
                right: 0;
                height: 8px;
            }
        }

        /* MOBILE: Hidden by default, toggle with JS */
        @media (max-width: 1023px) {
            .submenu {
                display: none;
                position: static;
                box-shadow: none;
                border: none;
                padding-left: 1rem;
                margin-top: 0.5rem;
            }

            .submenu.show-mobile {
                display: block;
            }
        }

        /* Submenu links */
        .submenu-link {
            font-family: var(--font-primary);
            font-size: 0.875rem;
            font-weight: 500;
            border-radius: 0.375rem;
            transition: background-color 0.2s ease, color 0.2s ease;
            display: block;
            padding: 0.5rem 1rem;
            color: var(--text-gray);
            text-decoration: none;
        }

        /* Submenu link hover/focus */
        .submenu-link:hover,
        .submenu-link:focus {
            background-color: var(--primary-green);
            color: var(--white);
            outline: none;
        }

        /* Mega Menu - Clean 4-Column Design */
        .mega-menu {
            position: absolute;
            top: calc(100% + 12px);
            left: 65%;
            transform: translateX(-50%);
            width: 1240px;
            max-width: 100vw;
            background: var(--white);
            border: 1px solid var(--border-gray);
            border-radius: 12px;
            box-shadow: 0 10px 25px -3px rgba(0, 0, 0, 0.1);
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 1000;
            padding: 32px;              
        }

        .mega-menu::before {
            content: '';
            position: absolute;
            top: -6px;
            left: 50%;
            transform: translateX(-50%);
            width: 12px;
            height: 12px;
            background: var(--white);
            border-left: 1px solid var(--border-gray);
            border-top: 1px solid var(--border-gray);
            transform: translateX(-50%) rotate(45deg);
        }

        .services-dropdown:hover .mega-menu {
            opacity: 1;
            visibility: visible;
        }

        /* 4-Column Grid */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 32px;
        }

        .service-column {
            border-right: 1px solid var(--gray-200);
            padding-right: 24px;
        }

        .service-column:last-child {
            border-right: none;
            padding-right: 0;
        }

        .service-header {
            display: flex;
            align-items: center;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--gray-100);
        }

        .service-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            font-size: 14px;
            color: var(--white);
        }

        .service-title {
            color: var(--text-dark);
            font-weight: 600;
            font-size: 0.875rem;
            margin: 0;
        }

        .service-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .service-link {
            display: block;
            color: var(--text-gray);
            font-size: 0.8125rem;
            padding: 6px 0;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .service-link:hover {
            color: var(--primary-green);
        }

        /* Clean CTA Button */
        .cta-button {
            background: var(--primary-green);
            color: var(--white);
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.875rem;
            text-decoration: none;
            transition: background-color 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .cta-button:hover {
            background: var(--primary-green-hover);
        }

        /* Header Action Buttons */
        .header-action-btn {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            background: var(--gray-100);
            border: 1px solid var(--border-gray);
            color: var(--text-gray);
            display: flex;
            align-items: center;
            justify-content: flex-start;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .header-action-btn:hover {
            background: var(--gray-200);
            color: var(--text-dark);
        }

        /* Announcement Bar - Clean */
        .announcement-bar {
            background: var(--primary-green);
            position: relative;
        }

        /* Mobile Menu */
        .mobile-menu {
            position: fixed;
            top: 0;
            right: -100%;
            width: 100%;
            max-width: 320px;
            height: 100vh;
            background: var(--white);
            transition: right 0.3s ease;
            z-index: 9999;
            box-shadow: -4px 0 6px -1px rgba(0, 0, 0, 0.1);
        }

        .mobile-menu.active {
            right: 0;
        }

        .mobile-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 9998;
        }

        .mobile-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .mobile-nav-link {
            display: flex;
            align-items: center;
            padding: 16px 24px;
            color: var(--text-dark);
            font-weight: 500;
            text-decoration: none;
            border-bottom: 1px solid var(--gray-100);
            transition: background-color 0.3s ease;
        }

        .mobile-nav-link:hover {
            background-color: var(--gray-50);
        }

        /* Hamburger Menu */
        .hamburger {
            width: 20px;
            height: 16px;
            position: relative;
            cursor: pointer;
        }

        .hamburger-line {
            position: absolute;
            width: 100%;
            height: 2px;
            background: var(--text-dark);
            border-radius: 2px;
            transition: all 0.3s ease;
        }

        .hamburger-line:nth-child(1) { top: 0; }
        .hamburger-line:nth-child(2) { top: 7px; }
        .hamburger-line:nth-child(3) { top: 14px; }

        .hamburger.active .hamburger-line:nth-child(1) {
            transform: rotate(45deg) translate(5px, 5px);
        }

        .hamburger.active .hamburger-line:nth-child(2) {
            opacity: 0;
        }

        .hamburger.active .hamburger-line:nth-child(3) {
            transform: rotate(-45deg) translate(5px, -5px);
        }

        /* Search Modal */
        .search-modal {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 9999;
        }

        .search-modal.active {
            opacity: 1;
            visibility: visible;
        }

        .search-content {
            background: var(--white);
            border-radius: 12px;
            padding: 32px;
            width: 90%;
            max-width: 480px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        .search-input {
            width: 100%;
            padding: 16px 48px 16px 16px;
            font-size: 1rem;
            border: 2px solid var(--border-gray);
            border-radius: 8px;
            background: var(--white);
            transition: border-color 0.3s ease;
        }

        .search-input:focus {
            outline: none;
            border-color: var(--primary-green);
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .services-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 24px;
            }
            
            .service-column {
                border-right: none;
                padding-right: 0;
                border-bottom: 1px solid var(--gray-200);
                padding-bottom: 24px;
                margin-bottom: 24px;
            }
            
            .service-column:nth-child(2n) {
                border-bottom: 1px solid var(--gray-200);
            }
            
            .service-column:last-child,
            .service-column:nth-last-child(2) {
                border-bottom: none;
                margin-bottom: 0;
                padding-bottom: 0;
            }
        }

        @media (max-width: 768px) {
            .services-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .mega-menu {
                padding: 24px;
            }
            
            .service-column {
                border-bottom: 1px solid var(--gray-200);
                padding-bottom: 20px;
                margin-bottom: 20px;
            }
            
            .service-column:last-child {
                border-bottom: none;
                margin-bottom: 0;
                padding-bottom: 0;
            }
        }

        /* Scroll Progress Bar */
        .scroll-progress {
            position: fixed;
            top: 0;
            left: 0;
            width: 0%;
            height: 3px;
            background: var(--primary-green);
            z-index: 9999;
            transition: width 0.1s ease;
        }

        /* Focus States */
        button:focus,
        a:focus,
        input:focus {
            outline: 2px solid var(--primary-green);
            outline-offset: 2px;
        }

        .header-overlay,
        .hero-overlay,
        .header::before,
        .header::after {
            pointer-events: none;
        }

    </style>
</head>
        
<body <?php body_class('antialiased'); ?>>
    
    <!-- Google Tag Manager (noscript) -->
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5292XCJX"
        height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
        <!-- End Google Tag Manager (noscript) -->
    <?php wp_body_open(); ?>

    <!-- Scroll Progress Bar -->
    <div id="scroll-progress" class="scroll-progress"></div>

    <div id="page" class="site min-h-screen">
        <a class="skip-link sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 bg-orange-500 text-white px-6 py-3 rounded-lg z-50 font-medium" href="#primary">
            <?php esc_html_e('Skip to content', 'textdomain'); ?>
        </a>

        <!-- Clean Header -->
        <header id="masthead" class="site-header clean-header sticky top-0 z-40">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">

                        <!-- Logo Section -->
                        <div class="site-branding flex-shrink-0">
                            <?php
                            $custom_logo_id = get_theme_mod('custom_logo');
                            if ($custom_logo_id):
                                $logo_url = wp_get_attachment_image_url($custom_logo_id, 'full');
                                $logo_alt = get_post_meta($custom_logo_id, '_wp_attachment_image_alt', true);
                            ?>
                                <a href="<?php echo esc_url(home_url('/')); ?>" class="logo-container" rel="home">
                                    <img src="<?php echo esc_url($logo_url); ?>" alt="<?php echo esc_attr($logo_alt ?: get_bloginfo('name')); ?>" class="!w-50 !h-12 rounded-lg mr-3">
                                    <svg width="137" height="14" viewBox="0 0 137 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M4.284 13V1.44H6.239V13H4.284ZM0.408 2.885V1.1H10.115V2.885H0.408ZM17.1554 13V8.291C17.1554 7.747 16.9797 7.29933 16.6284 6.948C16.2884 6.59667 15.8464 6.421 15.3024 6.421C14.9397 6.421 14.6167 6.50033 14.3334 6.659C14.0501 6.81767 13.8291 7.03867 13.6704 7.322C13.5117 7.60533 13.4324 7.92833 13.4324 8.291L12.7014 7.883C12.7014 7.25967 12.8374 6.71 13.1094 6.234C13.3814 5.74667 13.7554 5.367 14.2314 5.095C14.7187 4.81167 15.2627 4.67 15.8634 4.67C16.4754 4.67 17.0194 4.806 17.4954 5.078C17.9714 5.35 18.3454 5.72967 18.6174 6.217C18.8894 6.693 19.0254 7.24833 19.0254 7.883V13H17.1554ZM11.5624 13V0.76H13.4324V13H11.5624ZM24.7167 13.17C23.9007 13.17 23.164 12.9887 22.5067 12.626C21.8607 12.252 21.345 11.742 20.9597 11.096C20.5857 10.45 20.3987 9.72467 20.3987 8.92C20.3987 8.11533 20.5857 7.39567 20.9597 6.761C21.3337 6.115 21.838 5.605 22.4727 5.231C23.1187 4.857 23.8327 4.67 24.6147 4.67C25.374 4.67 26.0427 4.84567 26.6207 5.197C27.21 5.54833 27.669 6.03 27.9977 6.642C28.3377 7.254 28.5077 7.951 28.5077 8.733C28.5077 8.869 28.4963 9.01067 28.4737 9.158C28.4623 9.294 28.4397 9.447 28.4057 9.617H21.7077V8.087H27.4367L26.7397 8.699C26.717 8.20033 26.6207 7.781 26.4507 7.441C26.2807 7.101 26.037 6.84033 25.7197 6.659C25.4137 6.47767 25.034 6.387 24.5807 6.387C24.1047 6.387 23.691 6.489 23.3397 6.693C22.9883 6.897 22.7163 7.186 22.5237 7.56C22.331 7.92267 22.2347 8.359 22.2347 8.869C22.2347 9.379 22.3367 9.82667 22.5407 10.212C22.7447 10.5973 23.0337 10.8977 23.4077 11.113C23.7817 11.317 24.2123 11.419 24.6997 11.419C25.119 11.419 25.5043 11.3453 25.8557 11.198C26.2183 11.0507 26.5243 10.8353 26.7737 10.552L27.9637 11.759C27.567 12.2237 27.0853 12.575 26.5187 12.813C25.952 13.051 25.3513 13.17 24.7167 13.17ZM66.309 13L62.399 1.1H64.32L67.261 10.263H66.751L69.624 1.1H70.984L73.857 10.263H73.347L76.288 1.1H78.209L74.299 13H72.939L70.049 3.854H70.559L67.669 13H66.309ZM82.2909 13.17C81.4749 13.17 80.7382 12.9887 80.0809 12.626C79.4349 12.252 78.9192 11.742 78.5339 11.096C78.1599 10.45 77.9729 9.72467 77.9729 8.92C77.9729 8.11533 78.1599 7.39567 78.5339 6.761C78.9079 6.115 79.4122 5.605 80.0469 5.231C80.6929 4.857 81.4069 4.67 82.1889 4.67C82.9482 4.67 83.6169 4.84567 84.1949 5.197C84.7842 5.54833 85.2432 6.03 85.5719 6.642C85.9119 7.254 86.0819 7.951 86.0819 8.733C86.0819 8.869 86.0706 9.01067 86.0479 9.158C86.0366 9.294 86.0139 9.447 85.9799 9.617H79.2819V8.087H85.0109L84.3139 8.699C84.2912 8.20033 84.1949 7.781 84.0249 7.441C83.8549 7.101 83.6112 6.84033 83.2939 6.659C82.9879 6.47767 82.6082 6.387 82.1549 6.387C81.6789 6.387 81.2652 6.489 80.9139 6.693C80.5626 6.897 80.2906 7.186 80.0979 7.56C79.9052 7.92267 79.8089 8.359 79.8089 8.869C79.8089 9.379 79.9109 9.82667 80.1149 10.212C80.3189 10.5973 80.6079 10.8977 80.9819 11.113C81.3559 11.317 81.7866 11.419 82.2739 11.419C82.6932 11.419 83.0786 11.3453 83.4299 11.198C83.7926 11.0507 84.0986 10.8353 84.3479 10.552L85.5379 11.759C85.1412 12.2237 84.6596 12.575 84.0929 12.813C83.5262 13.051 82.9256 13.17 82.2909 13.17ZM87.5809 13V0.76H89.4509V13H87.5809ZM91.5321 13V0.76H93.4021V13H91.5321Z" fill="#D42084"/>
                        <path d="M33.665 13V1.1H35.62V13H33.665ZM35.008 13V11.215H41.672V13H35.008ZM35.008 7.781V6.064H41.094V7.781H35.008ZM35.008 2.885V1.1H41.587V2.885H35.008ZM46.7216 13.17C45.9849 13.17 45.3162 12.983 44.7156 12.609C44.1262 12.235 43.6559 11.7307 43.3046 11.096C42.9646 10.45 42.7946 9.73033 42.7946 8.937C42.7946 8.13233 42.9646 7.41267 43.3046 6.778C43.6559 6.132 44.1262 5.622 44.7156 5.248C45.3162 4.86267 45.9849 4.67 46.7216 4.67C47.3449 4.67 47.8946 4.806 48.3706 5.078C48.8579 5.33867 49.2432 5.70133 49.5266 6.166C49.8099 6.63067 49.9516 7.15767 49.9516 7.747V10.093C49.9516 10.6823 49.8099 11.2093 49.5266 11.674C49.2546 12.1387 48.8749 12.507 48.3876 12.779C47.9002 13.0397 47.3449 13.17 46.7216 13.17ZM47.0276 11.402C47.7189 11.402 48.2742 11.1697 48.6936 10.705C49.1242 10.2403 49.3396 9.64533 49.3396 8.92C49.3396 8.43267 49.2432 8.002 49.0506 7.628C48.8579 7.254 48.5859 6.965 48.2346 6.761C47.8946 6.54567 47.4922 6.438 47.0276 6.438C46.5742 6.438 46.1719 6.54567 45.8206 6.761C45.4806 6.965 45.2086 7.254 45.0046 7.628C44.8119 8.002 44.7156 8.43267 44.7156 8.92C44.7156 9.40733 44.8119 9.838 45.0046 10.212C45.2086 10.586 45.4806 10.8807 45.8206 11.096C46.1719 11.3 46.5742 11.402 47.0276 11.402ZM49.2206 13V10.807L49.5436 8.818L49.2206 6.846V4.84H51.0906V13H49.2206ZM54.4069 13V1.44H56.2769V13H54.4069ZM52.4519 6.54V4.84H58.2319V6.54H52.4519ZM100.485 8.512V6.812H103.46C103.868 6.812 104.225 6.73267 104.531 6.574C104.848 6.404 105.097 6.17167 105.279 5.877C105.46 5.571 105.551 5.214 105.551 4.806C105.551 4.398 105.46 4.04667 105.279 3.752C105.097 3.446 104.848 3.21367 104.531 3.055C104.225 2.885 103.868 2.8 103.46 2.8H100.485V1.1H103.562C104.31 1.1 104.978 1.253 105.568 1.559C106.168 1.865 106.639 2.29567 106.979 2.851C107.33 3.40633 107.506 4.058 107.506 4.806C107.506 5.554 107.33 6.20567 106.979 6.761C106.639 7.31633 106.168 7.747 105.568 8.053C104.978 8.359 104.31 8.512 103.562 8.512H100.485ZM99.1416 13V1.1H101.097V13H99.1416ZM109.146 13V0.76H111.016V13H109.146ZM116.515 13.17C115.778 13.17 115.109 12.983 114.509 12.609C113.919 12.235 113.449 11.7307 113.098 11.096C112.758 10.45 112.588 9.73033 112.588 8.937C112.588 8.13233 112.758 7.41267 113.098 6.778C113.449 6.132 113.919 5.622 114.509 5.248C115.109 4.86267 115.778 4.67 116.515 4.67C117.138 4.67 117.688 4.806 118.164 5.078C118.651 5.33867 119.036 5.70133 119.32 6.166C119.603 6.63067 119.745 7.15767 119.745 7.747V10.093C119.745 10.6823 119.603 11.2093 119.32 11.674C119.048 12.1387 118.668 12.507 118.181 12.779C117.693 13.0397 117.138 13.17 116.515 13.17ZM116.821 11.402C117.512 11.402 118.067 11.1697 118.487 10.705C118.917 10.2403 119.133 9.64533 119.133 8.92C119.133 8.43267 119.036 8.002 118.844 7.628C118.651 7.254 118.379 6.965 118.028 6.761C117.688 6.54567 117.285 6.438 116.821 6.438C116.367 6.438 115.965 6.54567 115.614 6.761C115.274 6.965 115.002 7.254 114.798 7.628C114.605 8.002 114.509 8.43267 114.509 8.92C114.509 9.40733 114.605 9.838 114.798 10.212C115.002 10.586 115.274 10.8807 115.614 11.096C115.965 11.3 116.367 11.402 116.821 11.402ZM119.014 13V10.807L119.337 8.818L119.014 6.846V4.84H120.884V13H119.014ZM124.2 13V1.44H126.07V13H124.2ZM122.245 6.54V4.84H128.025V6.54H122.245ZM132.942 13.17C132.126 13.17 131.39 12.9887 130.732 12.626C130.086 12.252 129.571 11.742 129.185 11.096C128.811 10.45 128.624 9.72467 128.624 8.92C128.624 8.11533 128.811 7.39567 129.185 6.761C129.559 6.115 130.064 5.605 130.698 5.231C131.344 4.857 132.058 4.67 132.84 4.67C133.6 4.67 134.268 4.84567 134.846 5.197C135.436 5.54833 135.895 6.03 136.223 6.642C136.563 7.254 136.733 7.951 136.733 8.733C136.733 8.869 136.722 9.01067 136.699 9.158C136.688 9.294 136.665 9.447 136.631 9.617H129.933V8.087H135.662L134.965 8.699C134.943 8.20033 134.846 7.781 134.676 7.441C134.506 7.101 134.263 6.84033 133.945 6.659C133.639 6.47767 133.26 6.387 132.806 6.387C132.33 6.387 131.917 6.489 131.565 6.693C131.214 6.897 130.942 7.186 130.749 7.56C130.557 7.92267 130.46 8.359 130.46 8.869C130.46 9.379 130.562 9.82667 130.766 10.212C130.97 10.5973 131.259 10.8977 131.633 11.113C132.007 11.317 132.438 11.419 132.925 11.419C133.345 11.419 133.73 11.3453 134.081 11.198C134.444 11.0507 134.75 10.8353 134.999 10.552L136.189 11.759C135.793 12.2237 135.311 12.575 134.744 12.813C134.178 13.051 133.577 13.17 132.942 13.17Z" fill="#2280BE"/>
                        </svg>
                        <div>
                                    <?php if (get_bloginfo('description')): ?>
                                    <p class="site-description hidden sm:block"><?php bloginfo('description'); ?></p>
                                    <?php endif; ?>
                                </div>
                            </a>
                        <?php else: ?>
                            <a href="<?php echo esc_url(home_url('/')); ?>" class="logo-container" rel="home">
                                <div class="w-10 h-10 bg-orange-500 rounded-lg flex items-center justify-center mr-3">
                                    <i class="fas fa-rocket text-white"></i>
                                </div>
                                <div>
                                    <h1 class="site-title"><?php bloginfo('name'); ?></h1>
                                    <?php if (get_bloginfo('description')): ?>
                                    <p class="site-description hidden sm:block"><?php bloginfo('description'); ?></p>
                                    <?php endif; ?>
                                </div>
                            </a>
                        <?php endif; ?>
                    </div>

                    <!-- Desktop Navigation -->
                    <nav id="site-navigation" class="main-navigation hidden lg:flex" aria-label="Primary menu">
                        <ul class="flex items-center space-x-1">
                            <li><a href="<?php echo esc_url(home_url('/')); ?>" class="nav-link">Home</a></li>
                            <li><a href="<?php echo esc_url(home_url('/about')); ?>" class="nav-link">About</a></li>
                            
                            <!-- Services Dropdown with Pure CSS Hover -->
                            <li class="services-dropdown relative group">
                                <a href="#" class="nav-link flex items-center">
                                    Our Services
                                    <svg class="dropdown-icon ml-1 w-3 h-3 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" aria-hidden="true">
                                        <path d="M5.25 7.5L10 12.25L14.75 7.5H5.25Z"/>
                                    </svg>
                                </a>
                                
                                <!-- Desktop Submenu (CSS Hover) -->
                                <ul class="submenu" role="menu" aria-label="Our Services Submenu">
                                    <li role="none"><a href="<?php echo esc_url(home_url('/losing-weight')); ?>" class="submenu-link" role="menuitem" tabindex="-1">Losing Weight</a></li>
                                    <li role="none"><a href="<?php echo esc_url(home_url('/gaining-weight')); ?>" class="submenu-link" role="menuitem" tabindex="-1">Gaining Weight</a></li>
                                    <li role="none"><a href="<?php echo esc_url(home_url('/diabetes')); ?>" class="submenu-link" role="menuitem" tabindex="-1">Diabetes</a></li>
                                    <li role="none"><a href="<?php echo esc_url(home_url('/thyroid')); ?>" class="submenu-link" role="menuitem" tabindex="-1">Thyroid</a></li>
                                    <li role="none"><a href="<?php echo esc_url(home_url('/pcod')); ?>" class="submenu-link" role="menuitem" tabindex="-1">PCOD</a></li>
                                    <li role="none"><a href="<?php echo esc_url(home_url('/blood-pressure')); ?>" class="submenu-link" role="menuitem" tabindex="-1">Blood Pressure</a></li>
                                    <li role="none"><a href="<?php echo esc_url(home_url('/gut-health')); ?>" class="submenu-link" role="menuitem" tabindex="-1">Gut Health</a></li>
                                </ul>
                            </li>
                            
                            <li><a href="<?php echo esc_url(home_url('/online-programs')); ?>" class="nav-link">Online Programs</a></li>
                            <li><a href="<?php echo esc_url(home_url('/packages')); ?>" class="nav-link">Our Packages</a></li>
                            <li><a href="<?php echo esc_url(home_url('/contact-us')); ?>" class="nav-link">Contact Us</a></li>
                        </ul>
                    </nav>

                    <!-- Header Actions -->
                    <div class="header-actions flex items-center space-x-3">
                        <!-- Mobile Menu Toggle -->
                        <button id="mobile-menu-toggle" class="lg:hidden header-action-btn" aria-label="Toggle mobile menu">
                            <div class="hamburger">
                                <span class="hamburger-line"></span>
                                <span class="hamburger-line"></span>
                                <span class="hamburger-line"></span>
                            </div>
                        </button>
                    </div>
                </div>
            </div>
        </header>

        <!-- Search Modal -->
        <div id="search-modal" class="search-modal">
            <div class="search-content">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-semibold text-gray-900">Search</h3>
                    <button id="close-search" class="text-gray-400 hover:text-gray-600" aria-label="Close search">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                
                <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>" class="relative">
                    <input type="search" name="s" class="search-input" placeholder="Search..." value="<?php echo get_search_query(); ?>" autocomplete="off">
                    <button type="submit" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-orange-500 hover:text-orange-600">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-overlay" class="mobile-overlay"></div>
        <div id="mobile-menu" class="mobile-menu">
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center justify-between">
                    <div class="site-branding flex-shrink-0">
                        <?php if ($custom_logo_id): ?>
                            <a href="<?php echo esc_url(home_url('/')); ?>" class="logo-container" rel="home">
                                <img src="<?php echo esc_url($logo_url); ?>" alt="<?php echo esc_attr($logo_alt ?: get_bloginfo('name')); ?>" class="!w-50 !h-12 rounded-lg">
                            </a>
                        <?php endif; ?>
                    </div>
                    <button id="close-mobile-menu" class="text-gray-400 hover:text-gray-600" aria-label="Close menu">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>

            <nav class="py-6">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="mobile-nav-link">Home</a>
                <a href="<?php echo esc_url(home_url('/about')); ?>" class="mobile-nav-link">About</a>
                
                <!-- Mobile Services Dropdown -->
                <div class="services-dropdown-mobile">
                    <button class="mobile-nav-link dropdown-toggle w-full text-left flex items-center justify-between" type="button">
                        Our Services
                        <svg class="ml-1 w-3 h-3 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path d="M5.25 7.5L10 12.25L14.75 7.5H5.25Z"/>
                        </svg>
                    </button>
                    <ul class="submenu ml-6">
                        <li><a href="<?php echo esc_url(home_url('/losing-weight')); ?>" class="mobile-nav-link">Losing Weight</a></li>
                        <li><a href="<?php echo esc_url(home_url('/gaining-weight')); ?>" class="mobile-nav-link">Gaining Weight</a></li>
                        <li><a href="<?php echo esc_url(home_url('/diabetes')); ?>" class="mobile-nav-link">Diabetes</a></li>
                        <li><a href="<?php echo esc_url(home_url('/thyroid')); ?>" class="mobile-nav-link">Thyroid</a></li>
                        <li><a href="<?php echo esc_url(home_url('/pcod')); ?>" class="mobile-nav-link">PCOD</a></li>
                        <li><a href="<?php echo esc_url(home_url('/blood-pressure')); ?>" class="mobile-nav-link">Blood Pressure</a></li>
                        <li><a href="<?php echo esc_url(home_url('/gut-health')); ?>" class="mobile-nav-link">Gut Health</a></li>
                    </ul>
                </div>
                
                <a href="<?php echo esc_url(home_url('/online-programs')); ?>" class="mobile-nav-link">Online Programs</a>
                <a href="<?php echo esc_url(home_url('/packages')); ?>" class="mobile-nav-link">Our Packages</a>
                <a href="<?php echo esc_url(home_url('/contact-us')); ?>" class="mobile-nav-link">Contact Us</a>
            </nav>
        </div>

        <!-- JavaScript for Header Functionality -->
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Header scroll effect
            const header = document.getElementById('masthead');
            const scrollProgress = document.getElementById('scroll-progress');

            function handleScroll() {
                const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
                const scrollHeight = document.documentElement.scrollHeight - window.innerHeight;
                const scrollPercent = (scrollTop / scrollHeight) * 100;
                
                scrollProgress.style.width = scrollPercent + '%';
                
                if (scrollTop > 10) {
                    header.classList.add('scrolled');
                } else {
                    header.classList.remove('scrolled');
                }
            }

            window.addEventListener('scroll', handleScroll, { passive: true });

            // Mobile menu toggle
            const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
            const mobileMenu = document.getElementById('mobile-menu');
            const mobileOverlay = document.getElementById('mobile-overlay');
            const closeMobileMenu = document.getElementById('close-mobile-menu');
            const hamburger = mobileMenuToggle.querySelector('.hamburger');

            function openMobileMenu() {
                mobileMenu.classList.add('active');
                mobileOverlay.classList.add('active');
                hamburger.classList.add('active');
                document.body.style.overflow = 'hidden';
            }

            function closeMobileMenuFunc() {
                mobileMenu.classList.remove('active');
                mobileOverlay.classList.remove('active');
                hamburger.classList.remove('active');
                document.body.style.overflow = '';
            }

            mobileMenuToggle.addEventListener('click', openMobileMenu);
            closeMobileMenu.addEventListener('click', closeMobileMenuFunc);
            mobileOverlay.addEventListener('click', closeMobileMenuFunc);

            // Mobile dropdown toggle (JavaScript for mobile only)
            const mobileDropdownToggles = document.querySelectorAll('.dropdown-toggle');
            
            mobileDropdownToggles.forEach(toggle => {
                toggle.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const submenu = toggle.nextElementSibling;
                    
                    // Toggle the submenu
                    submenu.classList.toggle('show-mobile');
                    
                    // Close other open menus
                    document.querySelectorAll('.submenu').forEach(menu => {
                        if (menu !== submenu) menu.classList.remove('show-mobile');
                    });
                });
            });

            // Close submenu when clicking elsewhere (mobile only)
            window.addEventListener('click', () => {
                if (window.innerWidth < 1024) {
                    document.querySelectorAll('.submenu').forEach(menu => {
                        menu.classList.remove('show-mobile');
                    });
                }
            });

            // Search modal
            const searchToggle = document.getElementById('search-toggle');
            const searchModal = document.getElementById('search-modal');
            const closeSearch = document.getElementById('close-search');

            if (searchToggle) {
                searchToggle.addEventListener('click', openSearchModal);
            }

            function openSearchModal() {
                searchModal.classList.add('active');
                document.body.style.overflow = 'hidden';
            }

            function closeSearchModal() {
                searchModal.classList.remove('active');
                document.body.style.overflow = '';
            }

            if (closeSearch) {
                closeSearch.addEventListener('click', closeSearchModal);
            }
            
            searchModal.addEventListener('click', function(e) {
                if (e.target === searchModal) closeSearchModal();
            });

            // Keyboard navigation
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    if (mobileMenu.classList.contains('active')) {
                        closeMobileMenuFunc();
                    }
                    if (searchModal.classList.contains('active')) {
                        closeSearchModal();
                    }
                }
            });
        });
        </script>

<main id="primary" class="site-main" role="main" tabindex="-1">