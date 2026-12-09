<?php

return [

    'groups' => [
        'general' => 'General',
        'branding' => 'Branding',
        'header' => 'Header',
        'footer' => 'Footer',
        'homepage' => 'Homepage',
        'contact' => 'Contact',
        'social' => 'Social Media',
        'analytics' => 'Analytics',
        'about' => 'About Page',
        'programs' => 'Programs Page',
        'blog' => 'Blog Page',
        'news' => 'News Page',
        'gallery' => 'Gallery Page',
        'resources' => 'Resources Page',
        'events' => 'Events Page',
        'books' => 'Books Page',
        'pen' => 'PEN Page',
        'login' => 'Login Page',
        'register' => 'Register Page',
        'profile' => 'Profile Page',
        'email' => 'Email',
        'comments' => 'Comments',
        'popup' => 'Popup Ad',
        'performance' => 'Performance',
        'security' => 'Security',
        'legal' => 'Legal',
    ],

    'settings' => [

        // ═══════════════════════════════════════════════
        // GENERAL
        // ═══════════════════════════════════════════════
        'name' => [
            'label' => 'Website Name',
            'group' => 'general',
            'type' => 'text',
            'rules' => 'required|string|max:255',
            'default' => 'Foundation of Educational Transparency',
            'description' => 'The full name of your organization as displayed throughout the site.',
        ],
        'short_name' => [
            'label' => 'Short Name',
            'group' => 'general',
            'type' => 'text',
            'rules' => 'required|string|max:50',
            'default' => 'FET',
            'description' => 'Abbreviated name used in the navigation bar and small spaces.',
        ],
        'tagline' => [
            'label' => 'Tagline',
            'group' => 'general',
            'type' => 'text',
            'rules' => 'nullable|string|max:500',
            'default' => 'Promoting Educational Transparency in Bangladesh',
            'description' => 'A short tagline displayed below the logo and in meta descriptions.',
        ],
        'description' => [
            'label' => 'Organization Description',
            'group' => 'general',
            'type' => 'textarea',
            'rules' => 'nullable|string|max:2000',
            'default' => 'A nonprofit educational organization based in Dhaka, Bangladesh.',
            'description' => 'A brief description of your organization used in meta tags and footer.',
        ],
        'organization_since' => [
            'label' => 'Organization Since',
            'group' => 'general',
            'type' => 'text',
            'rules' => 'nullable|string|max:20',
            'default' => '2021',
            'description' => 'The year your organization was founded (used in stats and footer).',
        ],

        // ═══════════════════════════════════════════════
        // BRANDING
        // ═══════════════════════════════════════════════
        'logo' => [
            'label' => 'Logo',
            'group' => 'branding',
            'type' => 'image',
            'rules' => 'nullable|image|mimes:png,jpg,jpeg,webp,svg|max:2048',
            'description' => 'Upload your primary logo. Recommended: transparent PNG or SVG.',
        ],
        'favicon' => [
            'label' => 'Favicon',
            'group' => 'branding',
            'type' => 'image',
            'rules' => 'nullable|image|mimes:ico,png,svg|max:1024',
            'description' => 'Browser tab icon. Recommended size: 32x32px. Use .ico or .png.',
        ],
        'apple_touch_icon' => [
            'label' => 'Apple Touch Icon',
            'group' => 'branding',
            'type' => 'image',
            'rules' => 'nullable|image|mimes:png|max:2048',
            'description' => 'Icon for iOS home screen bookmarks. Recommended size: 180x180px.',
        ],

        // ═══════════════════════════════════════════════
        // HEADER
        // ═══════════════════════════════════════════════
        'header.sticky' => [
            'label' => 'Sticky Header',
            'group' => 'header',
            'type' => 'boolean',
            'rules' => 'nullable|boolean',
            'default' => true,
            'description' => 'Keep the navigation bar fixed at the top when scrolling.',
        ],
        'header.transparent' => [
            'label' => 'Transparent Header',
            'group' => 'header',
            'type' => 'boolean',
            'rules' => 'nullable|boolean',
            'default' => true,
            'description' => 'Start with a transparent header on the homepage that becomes solid on scroll.',
        ],
        'header.cta_text' => [
            'label' => 'CTA Button Text',
            'group' => 'header',
            'type' => 'text',
            'rules' => 'nullable|string|max:50',
            'default' => 'Donate',
            'description' => 'Text for the call-to-action button in the header.',
        ],
        'header.cta_url' => [
            'label' => 'CTA Button URL',
            'group' => 'header',
            'type' => 'url',
            'rules' => 'nullable|url|max:500',
            'description' => 'URL the header CTA button links to.',
        ],
        'header.announcement_text' => [
            'label' => 'Announcement Bar Text',
            'group' => 'header',
            'type' => 'text',
            'rules' => 'nullable|string|max:500',
            'description' => 'Show an announcement banner at the top of the page. Leave empty to hide.',
        ],
        'header.announcement_url' => [
            'label' => 'Announcement Bar URL',
            'group' => 'header',
            'type' => 'url',
            'rules' => 'nullable|url|max:500',
            'description' => 'Optional link for the announcement bar.',
        ],

        // ═══════════════════════════════════════════════
        // FOOTER
        // ═══════════════════════════════════════════════
        'footer.description' => [
            'label' => 'Footer Description',
            'group' => 'footer',
            'type' => 'textarea',
            'rules' => 'nullable|string|max:1000',
            'default' => 'Foundation of Educational Transparency (FET) is dedicated to promoting transparency and quality in education across Bangladesh.',
            'description' => 'A short description displayed in the footer about your organization.',
        ],
        'footer.copyright' => [
            'label' => 'Footer Copyright',
            'group' => 'footer',
            'type' => 'text',
            'rules' => 'nullable|string|max:500',
            'description' => 'Copyright text. Use %year% as a placeholder for the current year.',
        ],
        'footer.show_social' => [
            'label' => 'Show Social Icons',
            'group' => 'footer',
            'type' => 'boolean',
            'rules' => 'nullable|boolean',
            'default' => true,
            'description' => 'Display social media icons in the footer.',
        ],
        'footer.show_newsletter' => [
            'label' => 'Show Newsletter Signup',
            'group' => 'footer',
            'type' => 'boolean',
            'rules' => 'nullable|boolean',
            'default' => true,
            'description' => 'Display the newsletter signup form in the footer.',
        ],

        // ═══════════════════════════════════════════════
        // HOMEPAGE
        // ═══════════════════════════════════════════════
        'homepage.hero_title' => [
            'label' => 'Hero Title',
            'group' => 'homepage',
            'type' => 'text',
            'rules' => 'nullable|string|max:255',
            'default' => 'Promoting Educational Transparency in Bangladesh',
            'description' => 'The main heading displayed in the homepage hero section.',
        ],
        'homepage.hero_subtitle' => [
            'label' => 'Hero Subtitle',
            'group' => 'homepage',
            'type' => 'text',
            'rules' => 'nullable|string|max:500',
            'default' => 'Through research, advocacy, and community engagement, we are building a transparent and equitable education system for every citizen.',
            'description' => 'The sub-heading text below the hero title.',
        ],
        'homepage.hero_image' => [
            'label' => 'Hero Background Image',
            'group' => 'homepage',
            'type' => 'image',
            'rules' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:4096',
            'description' => 'Background image for the hero section. Recommended: 1920x1080px.',
        ],
        'homepage.hero_interval' => [
            'label' => 'Hero Slideshow Interval',
            'group' => 'homepage',
            'type' => 'number',
            'rules' => 'nullable|integer|min:3|max:60',
            'default' => 6,
            'description' => 'Seconds between each hero background image transition. (3–60s)',
        ],
        'homepage.meta_description' => [
            'label' => 'Homepage Meta Description',
            'group' => 'homepage',
            'type' => 'textarea',
            'rules' => 'nullable|string|max:500',
            'description' => 'A custom meta description specifically for the homepage.',
        ],
        'homepage.featured_programs_count' => [
            'label' => 'Featured Programs Count',
            'group' => 'homepage',
            'type' => 'number',
            'rules' => 'nullable|integer|min:1|max:12',
            'default' => 6,
            'description' => 'Number of programs to display on the homepage.',
        ],
        'homepage.hero_images' => [
            'label' => 'Hero Slideshow Images (JSON)',
            'group' => 'homepage',
            'type' => 'text',
            'rules' => 'nullable|string',
            'description' => 'Managed from Page Settings > Home.',
        ],
        'homepage.events_count' => [
            'label' => 'Upcoming Events Count',
            'group' => 'homepage',
            'type' => 'number',
            'rules' => 'nullable|integer|min:1|max:12',
            'default' => 4,
            'description' => 'Number of upcoming events to show on the homepage.',
        ],
        'homepage.blog_count' => [
            'label' => 'Blog Posts Count',
            'group' => 'homepage',
            'type' => 'number',
            'rules' => 'nullable|integer|min:1|max:12',
            'default' => 4,
            'description' => 'Number of latest blog posts to display on the homepage.',
        ],
        'homepage.pen_count' => [
            'label' => 'PEN Articles Count',
            'group' => 'homepage',
            'type' => 'number',
            'rules' => 'nullable|integer|min:1|max:12',
            'default' => 4,
            'description' => 'Number of PEN articles to show on the homepage.',
        ],

        // ═══════════════════════════════════════════════
        // POPUP AD
        // ═══════════════════════════════════════════════
        'popup.enabled' => [
            'label' => 'Enable Popup Ad',
            'group' => 'popup',
            'type' => 'boolean',
            'rules' => 'nullable|boolean',
            'default' => false,
            'description' => 'Show the popup ad when visitors land on the homepage.',
        ],
        'popup.image' => [
            'label' => 'Popup Image',
            'group' => 'popup',
            'type' => 'image',
            'rules' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:4096',
            'description' => 'The ad image displayed in the popup. Recommended: 1280x720px for 16:9.',
        ],
        'popup.url' => [
            'label' => 'Link URL',
            'group' => 'popup',
            'type' => 'url',
            'rules' => 'nullable|url|max:500',
            'description' => 'Optional destination opened in a new tab when the ad is clicked.',
        ],
        'popup.size' => [
            'label' => 'Popup Size',
            'group' => 'popup',
            'type' => 'select',
            'rules' => 'nullable|in:wide,natural',
            'default' => 'wide',
            'options' => [
                'wide' => 'Widescreen (16:9)',
                'natural' => 'Original size',
            ],
            'description' => 'Show the image cropped to 16:9 or at its original aspect ratio.',
        ],
        'popup.delay' => [
            'label' => 'Delay Before Showing',
            'group' => 'popup',
            'type' => 'number',
            'rules' => 'nullable|integer|min:0|max:60',
            'default' => 0,
            'description' => 'Seconds to wait after the page loads before the popup appears. (0–60s)',
        ],
        'popup.auto_close' => [
            'label' => 'Auto-Close After',
            'group' => 'popup',
            'type' => 'number',
            'rules' => 'nullable|integer|min:0|max:120',
            'default' => 10,
            'description' => 'Seconds before the popup closes automatically. Set to 0 to stay open until the visitor closes it.',
        ],

        // ═══════════════════════════════════════════════
        // SECTION VISIBILITY
        // ═══════════════════════════════════════════════
        'homepage.show_hero' => [
            'label' => 'Show Hero Section',
            'group' => 'homepage',
            'type' => 'boolean',
            'rules' => 'nullable|boolean',
            'default' => true,
            'description' => 'Display the hero banner on the homepage.',
        ],
        'homepage.show_mission' => [
            'label' => 'Show Mission Section',
            'group' => 'homepage',
            'type' => 'boolean',
            'rules' => 'nullable|boolean',
            'default' => true,
            'description' => 'Display the mission section on the homepage.',
        ],
        'homepage.show_core_values' => [
            'label' => 'Show Core Values Section',
            'group' => 'homepage',
            'type' => 'boolean',
            'rules' => 'nullable|boolean',
            'default' => true,
            'description' => 'Display the core values section on the homepage.',
        ],
        'homepage.show_impact' => [
            'label' => 'Show Impact Section',
            'group' => 'homepage',
            'type' => 'boolean',
            'rules' => 'nullable|boolean',
            'default' => true,
            'description' => 'Display the impact/statistics section on the homepage.',
        ],
        'homepage.show_programs' => [
            'label' => 'Show Programs Section',
            'group' => 'homepage',
            'type' => 'boolean',
            'rules' => 'nullable|boolean',
            'default' => true,
            'description' => 'Display the featured programs section on the homepage.',
        ],
        'homepage.show_events' => [
            'label' => 'Show Events Section',
            'group' => 'homepage',
            'type' => 'boolean',
            'rules' => 'nullable|boolean',
            'default' => true,
            'description' => 'Display the upcoming events section on the homepage.',
        ],
        'homepage.show_pen_articles' => [
            'label' => 'Show PEN Articles Section',
            'group' => 'homepage',
            'type' => 'boolean',
            'rules' => 'nullable|boolean',
            'default' => true,
            'description' => 'Display the PEN initiative articles section on the homepage.',
        ],
        'homepage.show_blog' => [
            'label' => 'Show Blog Section',
            'group' => 'homepage',
            'type' => 'boolean',
            'rules' => 'nullable|boolean',
            'default' => true,
            'description' => 'Display the latest blog posts section on the homepage.',
        ],
        'homepage.show_books' => [
            'label' => 'Show Books Section',
            'group' => 'homepage',
            'type' => 'boolean',
            'rules' => 'nullable|boolean',
            'default' => true,
            'description' => 'Display the books and publications section on the homepage.',
        ],
        'homepage.show_gallery' => [
            'label' => 'Show Gallery Section',
            'group' => 'homepage',
            'type' => 'boolean',
            'rules' => 'nullable|boolean',
            'default' => true,
            'description' => 'Display the photo gallery section on the homepage.',
        ],
        'homepage.show_resources' => [
            'label' => 'Show Resources Section',
            'group' => 'homepage',
            'type' => 'boolean',
            'rules' => 'nullable|boolean',
            'default' => true,
            'description' => 'Display the downloadable resources section on the homepage.',
        ],
        'homepage.show_news_media' => [
            'label' => 'Show News & Media Section',
            'group' => 'homepage',
            'type' => 'boolean',
            'rules' => 'nullable|boolean',
            'default' => true,
            'description' => 'Display the FET news and media coverage section on the homepage.',
        ],
        'homepage.show_testimonials' => [
            'label' => 'Show Testimonials Section',
            'group' => 'homepage',
            'type' => 'boolean',
            'rules' => 'nullable|boolean',
            'default' => true,
            'description' => 'Display the testimonials section on the homepage.',
        ],
        'homepage.show_partners' => [
            'label' => 'Show Partners Section',
            'group' => 'homepage',
            'type' => 'boolean',
            'rules' => 'nullable|boolean',
            'default' => true,
            'description' => 'Display the partners and collaborators section on the homepage.',
        ],

        // ═══════════════════════════════════════════════
        // ABOUT PAGE
        // ═══════════════════════════════════════════════
        'about.hero_title' => [
            'label' => 'Hero Title',
            'group' => 'about',
            'type' => 'text',
            'rules' => 'nullable|string|max:255',
            'default' => 'About FET',
            'description' => 'The main heading for the About page hero section.',
        ],
        'about.hero_subtitle' => [
            'label' => 'Hero Subtitle',
            'group' => 'about',
            'type' => 'text',
            'rules' => 'nullable|string|max:500',
            'default' => 'Learn more about the Foundation of Educational Transparency, our mission, and vision.',
            'description' => 'The sub-heading for the About page hero.',
        ],
        'about.overview_title' => [
            'label' => 'Overview Section Title',
            'group' => 'about',
            'type' => 'text',
            'rules' => 'nullable|string|max:255',
            'default' => 'A Movement Born in 2021',
            'description' => 'Title for the "Who We Are" overview section.',
        ],
        'about.overview_description' => [
            'label' => 'Overview Description',
            'group' => 'about',
            'type' => 'textarea',
            'rules' => 'nullable|string|max:5000',
            'default' => "Founded in 2021, the Foundation of Educational Transparency (FET) began with a simple yet powerful idea — to make education not just a privilege, but a path toward a more transparent and humane society.\n\nWhat started as a small volunteer-driven initiative to promote reading and moral development has now evolved into a national movement for educational reform, cultural awareness, and skill empowerment.\n\nOver the years, FET has brought together educators, youth leaders, and social workers who share one vision — to nurture knowledge, ethics, and empathy as the foundation of national progress.",
            'description' => 'Main description text for the overview section.',
        ],
        'about.overview_image' => [
            'label' => 'Overview Image',
            'group' => 'about',
            'type' => 'text',
            'rules' => 'nullable|string',
            'default' => null,
            'description' => 'Uploaded from Page Settings > About. Shown beside the overview text.',
        ],
        'about.mission_title' => [
            'label' => 'Mission Section Title',
            'group' => 'about',
            'type' => 'text',
            'rules' => 'nullable|string|max:255',
            'default' => 'Our Mission',
            'description' => 'Title for the mission section on the mission sub-page.',
        ],
        'about.mission_description' => [
            'label' => 'Mission Description',
            'group' => 'about',
            'type' => 'textarea',
            'rules' => 'nullable|string|max:5000',
            'default' => 'To promote educational transparency through research, advocacy, and community engagement across Bangladesh. We believe that transparent education systems create accountable institutions, empowered citizens, and a brighter future for all.',
            'description' => 'The mission statement text.',
        ],
        'about.vision_title' => [
            'label' => 'Vision Section Title',
            'group' => 'about',
            'type' => 'text',
            'rules' => 'nullable|string|max:255',
            'default' => 'Our Vision',
            'description' => 'Title for the vision section on the mission sub-page.',
        ],
        'about.vision_description' => [
            'label' => 'Vision Description',
            'group' => 'about',
            'type' => 'textarea',
            'rules' => 'nullable|string|max:5000',
            'default' => 'A transparent and equitable education system that empowers every citizen of Bangladesh. We envision a nation where every student has access to quality education, every educator is supported, and every institution is accountable.',
            'description' => 'The vision statement text.',
        ],
        'about.hero_images' => [
            'label' => 'Hero Background Images (JSON)',
            'group' => 'about',
            'type' => 'text',
            'rules' => 'nullable|string',
            'description' => 'Managed from Page Settings > About.',
        ],
        'about.cta_title' => [
            'label' => 'CTA Section Title',
            'group' => 'about',
            'type' => 'text',
            'rules' => 'nullable|string|max:255',
            'default' => 'Join Our Mission',
            'description' => 'Title for the call-to-action section.',
        ],
        'about.cta_description' => [
            'label' => 'CTA Description',
            'group' => 'about',
            'type' => 'text',
            'rules' => 'nullable|string|max:500',
            'default' => 'Be part of the change. Together, we can transform education in Bangladesh.',
            'description' => 'Description for the call-to-action section.',
        ],

        // ═══════════════════════════════════════════════
        // PROGRAMS PAGE
        // ═══════════════════════════════════════════════
        'programs.hero_title' => [
            'label' => 'Hero Title',
            'group' => 'programs',
            'type' => 'text',
            'rules' => 'nullable|string|max:255',
            'default' => 'Our Programs & Activities',
            'description' => 'The main heading for the Programs listing page hero.',
        ],
        'programs.hero_subtitle' => [
            'label' => 'Hero Subtitle',
            'group' => 'programs',
            'type' => 'text',
            'rules' => 'nullable|string|max:500',
            'default' => 'Explore our initiatives, events, publications, and more.',
            'description' => 'The sub-heading for the Programs listing page hero.',
        ],
        'programs.hero_images' => [
            'label' => 'Hero Background Images (JSON)',
            'group' => 'programs',
            'type' => 'text',
            'rules' => 'nullable|string',
            'description' => 'Managed from Page Settings > Programs.',
        ],
        'programs.section_title' => [
            'label' => 'Section Title',
            'group' => 'programs',
            'type' => 'text',
            'rules' => 'nullable|string|max:255',
            'default' => 'What We Do',
            'description' => 'Title for the programs listing section.',
        ],
        'programs.section_subtitle' => [
            'label' => 'Section Subtitle',
            'group' => 'programs',
            'type' => 'text',
            'rules' => 'nullable|string|max:500',
            'default' => 'Our programs are designed to create lasting impact in Bangladesh\'s education sector.',
            'description' => 'Subtitle for the programs listing section.',
        ],
        'programs.per_page' => [
            'label' => 'Items Per Page',
            'group' => 'programs',
            'type' => 'number',
            'rules' => 'nullable|integer|min:6|max:60',
            'default' => 12,
            'description' => 'Number of programs/activities to display per page.',
        ],

        // ═══════════════════════════════════════════════
        // BLOG PAGE
        // ═══════════════════════════════════════════════
        'blog.hero_title' => [
            'label' => 'Hero Title',
            'group' => 'blog',
            'type' => 'text',
            'rules' => 'nullable|string|max:255',
            'default' => 'Our Blog',
            'description' => 'The main heading for the Blog listing page hero.',
        ],
        'blog.hero_subtitle' => [
            'label' => 'Hero Subtitle',
            'group' => 'blog',
            'type' => 'text',
            'rules' => 'nullable|string|max:500',
            'default' => 'Read our latest articles, insights, and updates on educational transparency.',
            'description' => 'The sub-heading for the Blog listing page hero.',
        ],
        'blog.hero_images' => [
            'label' => 'Hero Background Images (JSON)',
            'group' => 'blog',
            'type' => 'text',
            'rules' => 'nullable|string',
            'description' => 'Managed from Page Settings > Media > Blog.',
        ],
        'blog.section_title' => [
            'label' => 'Section Title',
            'group' => 'blog',
            'type' => 'text',
            'rules' => 'nullable|string|max:255',
            'default' => 'Latest Articles',
            'description' => 'Title for the blog posts section.',
        ],
        'blog.section_subtitle' => [
            'label' => 'Section Subtitle',
            'group' => 'blog',
            'type' => 'text',
            'rules' => 'nullable|string|max:500',
            'default' => 'Insights and analysis on educational transparency.',
            'description' => 'Subtitle for the blog posts section.',
        ],
        'blog.per_page' => [
            'label' => 'Posts Per Page',
            'group' => 'blog',
            'type' => 'number',
            'rules' => 'nullable|integer|min:3|max:60',
            'default' => 9,
            'description' => 'Number of blog posts to display per page.',
        ],

        // ═══════════════════════════════════════════════
        // NEWS PAGE
        // ═══════════════════════════════════════════════
        'news.hero_title' => [
            'label' => 'Hero Title',
            'group' => 'news',
            'type' => 'text',
            'rules' => 'nullable|string|max:255',
            'default' => 'FET News',
            'description' => 'The main heading for the News listing page hero.',
        ],
        'news.hero_subtitle' => [
            'label' => 'Hero Subtitle',
            'group' => 'news',
            'type' => 'text',
            'rules' => 'nullable|string|max:500',
            'default' => 'Latest news, announcements, and updates from the Foundation of Educational Transparency.',
            'description' => 'The sub-heading for the News listing page hero.',
        ],
        'news.hero_images' => [
            'label' => 'Hero Background Images (JSON)',
            'group' => 'news',
            'type' => 'text',
            'rules' => 'nullable|string',
            'description' => 'Managed from Page Settings > Media > News.',
        ],
        'news.section_title' => [
            'label' => 'Section Title',
            'group' => 'news',
            'type' => 'text',
            'rules' => 'nullable|string|max:255',
            'default' => 'Latest News',
            'description' => 'Title for the news items section.',
        ],
        'news.section_subtitle' => [
            'label' => 'Section Subtitle',
            'group' => 'news',
            'type' => 'text',
            'rules' => 'nullable|string|max:500',
            'default' => 'Stay informed with the latest updates from FET.',
            'description' => 'Subtitle for the news items section.',
        ],
        'news.per_page' => [
            'label' => 'News Per Page',
            'group' => 'news',
            'type' => 'number',
            'rules' => 'nullable|integer|min:3|max:60',
            'default' => 9,
            'description' => 'Number of news items to display per page.',
        ],

        // ═══════════════════════════════════════════════
        // GALLERY PAGE
        // ═══════════════════════════════════════════════
        'gallery.hero_title' => [
            'label' => 'Hero Title',
            'group' => 'gallery',
            'type' => 'text',
            'rules' => 'nullable|string|max:255',
            'default' => 'Photo Gallery',
            'description' => 'The main heading for the Gallery listing page hero.',
        ],
        'gallery.hero_subtitle' => [
            'label' => 'Hero Subtitle',
            'group' => 'gallery',
            'type' => 'text',
            'rules' => 'nullable|string|max:500',
            'default' => 'Moments from our events, programs, and community activities.',
            'description' => 'The sub-heading for the Gallery listing page hero.',
        ],
        'gallery.hero_images' => [
            'label' => 'Hero Background Images (JSON)',
            'group' => 'gallery',
            'type' => 'text',
            'rules' => 'nullable|string',
            'description' => 'Managed from Page Settings > Media > Gallery.',
        ],
        'gallery.section_title' => [
            'label' => 'Section Title',
            'group' => 'gallery',
            'type' => 'text',
            'rules' => 'nullable|string|max:255',
            'default' => 'Our Gallery',
            'description' => 'Title for the gallery albums section.',
        ],
        'gallery.section_subtitle' => [
            'label' => 'Section Subtitle',
            'group' => 'gallery',
            'type' => 'text',
            'rules' => 'nullable|string|max:500',
            'default' => 'Browse through photos from our events and activities.',
            'description' => 'Subtitle for the gallery albums section.',
        ],
        'gallery.per_page' => [
            'label' => 'Albums Per Page',
            'group' => 'gallery',
            'type' => 'number',
            'rules' => 'nullable|integer|min:3|max:60',
            'default' => 12,
            'description' => 'Number of gallery albums to display per page.',
        ],

        // ═══════════════════════════════════════════════
        // RESOURCES PAGE
        // ═══════════════════════════════════════════════
        'resources.hero_title' => [
            'label' => 'Hero Title',
            'group' => 'resources',
            'type' => 'text',
            'rules' => 'nullable|string|max:255',
            'default' => 'Resources',
            'description' => 'The main heading for the Resources listing page hero.',
        ],
        'resources.hero_subtitle' => [
            'label' => 'Hero Subtitle',
            'group' => 'resources',
            'type' => 'text',
            'rules' => 'nullable|string|max:500',
            'default' => 'Educational resources, reports, and downloads from FET.',
            'description' => 'The sub-heading for the Resources listing page hero.',
        ],
        'resources.hero_images' => [
            'label' => 'Hero Background Images (JSON)',
            'group' => 'resources',
            'type' => 'text',
            'rules' => 'nullable|string',
            'description' => 'Managed from Page Settings > Media > Resources.',
        ],
        'resources.section_title' => [
            'label' => 'Section Title',
            'group' => 'resources',
            'type' => 'text',
            'rules' => 'nullable|string|max:255',
            'default' => 'Downloadable Resources',
            'description' => 'Title for the resources section.',
        ],
        'resources.section_subtitle' => [
            'label' => 'Section Subtitle',
            'group' => 'resources',
            'type' => 'text',
            'rules' => 'nullable|string|max:500',
            'default' => 'Access our research reports, guides, and educational materials.',
            'description' => 'Subtitle for the resources section.',
        ],
        'resources.per_page' => [
            'label' => 'Resources Per Page',
            'group' => 'resources',
            'type' => 'number',
            'rules' => 'nullable|integer|min:3|max:60',
            'default' => 12,
            'description' => 'Number of resources to display per page.',
        ],

        // ═══════════════════════════════════════════════
        // EVENTS PAGE
        // ═══════════════════════════════════════════════
        'events.hero_title' => [
            'label' => 'Hero Title',
            'group' => 'events',
            'type' => 'text',
            'rules' => 'nullable|string|max:255',
            'default' => 'Events',
            'description' => 'The main heading for the Events listing page hero.',
        ],
        'events.hero_subtitle' => [
            'label' => 'Hero Subtitle',
            'group' => 'events',
            'type' => 'text',
            'rules' => 'nullable|string|max:500',
            'default' => 'Stay updated with our upcoming events, workshops, and community gatherings.',
            'description' => 'The sub-heading for the Events listing page hero.',
        ],
        'events.hero_images' => [
            'label' => 'Hero Background Images (JSON)',
            'group' => 'events',
            'type' => 'text',
            'rules' => 'nullable|string',
            'description' => 'Managed from Page Settings > Events.',
        ],
        'events.section_title' => [
            'label' => 'Section Title',
            'group' => 'events',
            'type' => 'text',
            'rules' => 'nullable|string|max:255',
            'default' => 'Upcoming Events',
            'description' => 'Title for the events listing section.',
        ],
        'events.section_subtitle' => [
            'label' => 'Section Subtitle',
            'group' => 'events',
            'type' => 'text',
            'rules' => 'nullable|string|max:500',
            'default' => 'Join us in our mission to promote educational transparency.',
            'description' => 'Subtitle for the events listing section.',
        ],
        'events.per_page' => [
            'label' => 'Events Per Page',
            'group' => 'events',
            'type' => 'number',
            'rules' => 'nullable|integer|min:3|max:60',
            'default' => 9,
            'description' => 'Number of events to display per page.',
        ],

        // ═══════════════════════════════════════════════
        // BOOKS PAGE
        // ═══════════════════════════════════════════════
        'books.hero_title' => [
            'label' => 'Hero Title',
            'group' => 'books',
            'type' => 'text',
            'rules' => 'nullable|string|max:255',
            'default' => 'Books & Publications',
            'description' => 'The main heading for the Books listing page hero.',
        ],
        'books.hero_subtitle' => [
            'label' => 'Hero Subtitle',
            'group' => 'books',
            'type' => 'text',
            'rules' => 'nullable|string|max:500',
            'default' => 'Explore our published works, research papers, and educational materials.',
            'description' => 'The sub-heading for the Books listing page hero.',
        ],
        'books.hero_images' => [
            'label' => 'Hero Background Images (JSON)',
            'group' => 'books',
            'type' => 'text',
            'rules' => 'nullable|string',
            'description' => 'Managed from Page Settings > Books.',
        ],
        'books.section_title' => [
            'label' => 'Section Title',
            'group' => 'books',
            'type' => 'text',
            'rules' => 'nullable|string|max:255',
            'default' => 'Our Publications',
            'description' => 'Title for the books listing section.',
        ],
        'books.section_subtitle' => [
            'label' => 'Section Subtitle',
            'group' => 'books',
            'type' => 'text',
            'rules' => 'nullable|string|max:500',
            'default' => 'Browse our collection of books, reports, and educational materials.',
            'description' => 'Subtitle for the books listing section.',
        ],
        'books.per_page' => [
            'label' => 'Books Per Page',
            'group' => 'books',
            'type' => 'number',
            'rules' => 'nullable|integer|min:3|max:60',
            'default' => 12,
            'description' => 'Number of books to display per page.',
        ],

        // ═══════════════════════════════════════════════
        // PEN PAGE
        // ═══════════════════════════════════════════════
        'pen.hero_title' => [
            'label' => 'Hero Title',
            'group' => 'pen',
            'type' => 'text',
            'rules' => 'nullable|string|max:255',
            'default' => 'PEN',
            'description' => 'The main heading for the PEN page hero.',
        ],
        'pen.hero_subtitle' => [
            'label' => 'Hero Subtitle',
            'group' => 'pen',
            'type' => 'text',
            'rules' => 'nullable|string|max:500',
            'default' => 'Positive Education for Nation — A platform for everyone to talk about education.',
            'description' => 'The sub-heading for the PEN page hero.',
        ],
        'pen.hero_images' => [
            'label' => 'Hero Background Images (JSON)',
            'group' => 'pen',
            'type' => 'text',
            'rules' => 'nullable|string',
            'description' => 'Managed from Page Settings > PEN.',
        ],
        'pen.section_title' => [
            'label' => 'Section Title',
            'group' => 'pen',
            'type' => 'text',
            'rules' => 'nullable|string|max:255',
            'default' => 'What is PEN?',
            'description' => 'Title for the PEN section.',
        ],
        'pen.section_subtitle' => [
            'label' => 'Section Subtitle',
            'group' => 'pen',
            'type' => 'text',
            'rules' => 'nullable|string|max:500',
            'description' => 'Subtitle for the PEN section.',
        ],
        'pen.per_page' => [
            'label' => 'Articles Per Page',
            'group' => 'pen',
            'type' => 'number',
            'rules' => 'nullable|integer|min:3|max:60',
            'default' => 12,
            'description' => 'Number of PEN articles to display per page.',
        ],

        // ═══════════════════════════════════════════════
        // LOGIN PAGE
        // ═══════════════════════════════════════════════
        'login.hero_title' => [
            'label' => 'Hero Title',
            'group' => 'login',
            'type' => 'text',
            'rules' => 'nullable|string|max:255',
            'default' => 'Welcome Back',
            'description' => 'The main heading for the Login page hero section.',
        ],
        'login.hero_subtitle' => [
            'label' => 'Hero Subtitle',
            'group' => 'login',
            'type' => 'text',
            'rules' => 'nullable|string|max:500',
            'default' => 'Continue contributing to educational transparency. Sign in to share ideas through PEN, manage your profile, and connect with the education community.',
            'description' => 'The sub-heading for the Login page hero.',
        ],
        'login.hero_images' => [
            'label' => 'Hero Background Images (JSON)',
            'group' => 'login',
            'type' => 'text',
            'rules' => 'nullable|string',
            'description' => 'Managed from Page Settings > Login.',
        ],

        // ═══════════════════════════════════════════════
        // REGISTER PAGE
        // ═══════════════════════════════════════════════
        'register.hero_title' => [
            'label' => 'Hero Title',
            'group' => 'register',
            'type' => 'text',
            'rules' => 'nullable|string|max:255',
            'default' => 'Create an Account',
            'description' => 'The main heading for the Register page hero section.',
        ],
        'register.hero_subtitle' => [
            'label' => 'Hero Subtitle',
            'group' => 'register',
            'type' => 'text',
            'rules' => 'nullable|string|max:500',
            'default' => 'Join our community and start contributing to educational transparency in Bangladesh.',
            'description' => 'The sub-heading for the Register page hero.',
        ],
        'register.hero_images' => [
            'label' => 'Hero Background Images (JSON)',
            'group' => 'register',
            'type' => 'text',
            'rules' => 'nullable|string',
            'description' => 'Managed from Page Settings > Register.',
        ],

        // ═══════════════════════════════════════════════
        // PROFILE PAGE
        // ═══════════════════════════════════════════════
        'profile.hero_title' => [
            'label' => 'Hero Title',
            'group' => 'profile',
            'type' => 'text',
            'rules' => 'nullable|string|max:255',
            'default' => 'My Profile',
            'description' => 'The main heading for the Profile page hero section.',
        ],
        'profile.hero_subtitle' => [
            'label' => 'Hero Subtitle',
            'group' => 'profile',
            'type' => 'text',
            'rules' => 'nullable|string|max:500',
            'default' => 'Manage your account, view your activity, and connect with the community.',
            'description' => 'The sub-heading for the Profile page hero.',
        ],
        'profile.hero_images' => [
            'label' => 'Hero Background Images (JSON)',
            'group' => 'profile',
            'type' => 'text',
            'rules' => 'nullable|string',
            'description' => 'Managed from Page Settings > Profile.',
        ],

        // ═══════════════════════════════════════════════
        // CONTACT
        // ═══════════════════════════════════════════════
        'contact.address' => [
            'label' => 'Address',
            'group' => 'contact',
            'type' => 'textarea',
            'rules' => 'nullable|string|max:1000',
            'default' => 'Dhaka, Bangladesh',
            'description' => 'Full postal address of your organization.',
        ],
        'contact.google_map' => [
            'label' => 'Google Map Embed URL',
            'group' => 'contact',
            'type' => 'url',
            'rules' => 'nullable|url|max:500',
            'description' => 'Google Maps embed URL for the contact page map.',
        ],
        'contact.phone' => [
            'label' => 'Phone',
            'group' => 'contact',
            'type' => 'text',
            'rules' => 'nullable|string|max:50',
            'description' => 'Primary phone number.',
        ],
        'contact.mobile' => [
            'label' => 'Mobile',
            'group' => 'contact',
            'type' => 'text',
            'rules' => 'nullable|string|max:50',
            'description' => 'Mobile phone number.',
        ],
        'contact.whatsapp' => [
            'label' => 'WhatsApp',
            'group' => 'contact',
            'type' => 'text',
            'rules' => 'nullable|string|max:50',
            'description' => 'WhatsApp number for direct messaging.',
        ],
        'contact.email' => [
            'label' => 'Email',
            'group' => 'contact',
            'type' => 'email',
            'rules' => 'nullable|email|max:255',
            'default' => 'info@fet.org.bd',
            'description' => 'Primary contact email address.',
        ],
        'contact.office_hours' => [
            'label' => 'Office Hours',
            'group' => 'contact',
            'type' => 'text',
            'rules' => 'nullable|string|max:255',
            'description' => 'Office hours text (e.g., Sun–Thu, 9 AM – 5 PM).',
        ],
        'contact.emergency_contact' => [
            'label' => 'Emergency Contact',
            'group' => 'contact',
            'type' => 'text',
            'rules' => 'nullable|string|max:255',
            'description' => 'Emergency contact information.',
        ],
        'contact.hero_title' => [
            'label' => 'Hero Title',
            'group' => 'contact',
            'type' => 'text',
            'rules' => 'nullable|string|max:255',
            'default' => 'Contact Us',
            'description' => 'The main heading for the Contact page hero.',
        ],
        'contact.hero_subtitle' => [
            'label' => 'Hero Subtitle',
            'group' => 'contact',
            'type' => 'text',
            'rules' => 'nullable|string|max:500',
            'default' => 'Get in touch with FET. We\'d love to hear from you.',
            'description' => 'The sub-heading for the Contact page hero.',
        ],
        'contact.hero_images' => [
            'label' => 'Hero Background Images (JSON)',
            'group' => 'contact',
            'type' => 'text',
            'rules' => 'nullable|string',
            'description' => 'Managed from Page Settings > Contact.',
        ],

        // ═══════════════════════════════════════════════
        // SOCIAL MEDIA
        // ═══════════════════════════════════════════════
        'social.facebook' => [
            'label' => 'Facebook',
            'group' => 'social',
            'type' => 'url',
            'rules' => 'nullable|url|max:500',
            'description' => 'Full URL to your Facebook page.',
        ],
        'social.instagram' => [
            'label' => 'Instagram',
            'group' => 'social',
            'type' => 'url',
            'rules' => 'nullable|url|max:500',
            'description' => 'Full URL to your Instagram profile.',
        ],
        'social.linkedin' => [
            'label' => 'LinkedIn',
            'group' => 'social',
            'type' => 'url',
            'rules' => 'nullable|url|max:500',
            'description' => 'Full URL to your LinkedIn page.',
        ],
        'social.youtube' => [
            'label' => 'YouTube',
            'group' => 'social',
            'type' => 'url',
            'rules' => 'nullable|url|max:500',
            'description' => 'Full URL to your YouTube channel.',
        ],
        'social.x' => [
            'label' => 'X (Twitter)',
            'group' => 'social',
            'type' => 'url',
            'rules' => 'nullable|url|max:500',
            'description' => 'Full URL to your X/Twitter profile.',
        ],
        'social.tiktok' => [
            'label' => 'TikTok',
            'group' => 'social',
            'type' => 'url',
            'rules' => 'nullable|url|max:500',
            'description' => 'Full URL to your TikTok profile.',
        ],
        'social.threads' => [
            'label' => 'Threads',
            'group' => 'social',
            'type' => 'url',
            'rules' => 'nullable|url|max:500',
            'description' => 'Full URL to your Threads profile.',
        ],

        // ═══════════════════════════════════════════════
        // ANALYTICS
        // ═══════════════════════════════════════════════
        'analytics.google_analytics_id' => [
            'label' => 'Google Analytics ID',
            'group' => 'analytics',
            'type' => 'text',
            'rules' => 'nullable|string|max:50',
            'description' => 'Google Analytics measurement ID (G-XXXXXXXXXX) or UA code.',
        ],
        'analytics.google_tag_manager' => [
            'label' => 'Google Tag Manager ID',
            'group' => 'analytics',
            'type' => 'text',
            'rules' => 'nullable|string|max:50',
            'description' => 'Google Tag Manager container ID (GTM-XXXXXXX).',
        ],
        'analytics.facebook_pixel' => [
            'label' => 'Meta Pixel ID',
            'group' => 'analytics',
            'type' => 'text',
            'rules' => 'nullable|string|max:50',
            'description' => 'Meta/Facebook Pixel ID for conversion tracking.',
        ],
        'analytics.microsoft_clarity' => [
            'label' => 'Microsoft Clarity ID',
            'group' => 'analytics',
            'type' => 'text',
            'rules' => 'nullable|string|max:50',
            'description' => 'Microsoft Clarity project ID for session recording.',
        ],

        // ═══════════════════════════════════════════════
        // EMAIL
        // ═══════════════════════════════════════════════
        'email.mail_from_name' => [
            'label' => 'Mail From Name',
            'group' => 'email',
            'type' => 'text',
            'rules' => 'nullable|string|max:255',
            'description' => 'The name that appears in the "From" field of outgoing emails.',
        ],
        'email.mail_from_address' => [
            'label' => 'Mail From Address',
            'group' => 'email',
            'type' => 'email',
            'rules' => 'nullable|email|max:255',
            'description' => 'The email address that appears in the "From" field.',
        ],
        'email.reply_to' => [
            'label' => 'Reply-To Address',
            'group' => 'email',
            'type' => 'email',
            'rules' => 'nullable|email|max:255',
            'description' => 'The email address where replies to outgoing emails are sent.',
        ],
        'email.support_email' => [
            'label' => 'Support Email',
            'group' => 'email',
            'type' => 'email',
            'rules' => 'nullable|email|max:255',
            'description' => 'Public support/contact email displayed to users.',
        ],
        'email.contact_email' => [
            'label' => 'Contact Form Recipient',
            'group' => 'email',
            'type' => 'email',
            'rules' => 'nullable|email|max:255',
            'description' => 'The email address where contact form submissions are sent.',
        ],

        // ═══════════════════════════════════════════════
        // COMMENTS
        // ═══════════════════════════════════════════════
        'comments.enabled' => [
            'label' => 'Enable Comments',
            'group' => 'comments',
            'type' => 'boolean',
            'rules' => 'nullable|boolean',
            'default' => false,
            'description' => 'Globally enable or disable the commenting system.',
        ],
        'comments.require_approval' => [
            'label' => 'Require Approval',
            'group' => 'comments',
            'type' => 'boolean',
            'rules' => 'nullable|boolean',
            'default' => true,
            'description' => 'New comments require admin approval before being published.',
        ],
        'comments.guest_comments' => [
            'label' => 'Allow Guest Comments',
            'group' => 'comments',
            'type' => 'boolean',
            'rules' => 'nullable|boolean',
            'default' => false,
            'description' => 'Allow unregistered users to post comments.',
        ],
        'comments.nested_replies' => [
            'label' => 'Enable Nested Replies',
            'group' => 'comments',
            'type' => 'boolean',
            'rules' => 'nullable|boolean',
            'default' => true,
            'description' => 'Allow threaded/nested replies to comments.',
        ],
        'comments.max_depth' => [
            'label' => 'Max Nesting Depth',
            'group' => 'comments',
            'type' => 'number',
            'rules' => 'nullable|integer|min:1|max:10',
            'default' => 3,
            'description' => 'Maximum depth of nested comment threads.',
        ],

        // ═══════════════════════════════════════════════
        // PERFORMANCE
        // ═══════════════════════════════════════════════
        'performance.cache_ttl' => [
            'label' => 'Cache TTL (seconds)',
            'group' => 'performance',
            'type' => 'number',
            'rules' => 'nullable|integer|min:0|max:86400',
            'default' => 3600,
            'description' => 'How long (in seconds) to cache common data. 0 = no caching.',
        ],
        'performance.image_quality' => [
            'label' => 'Image Quality (%)',
            'group' => 'performance',
            'type' => 'number',
            'rules' => 'nullable|integer|min:10|max:100',
            'default' => 80,
            'description' => 'Default image compression quality percentage.',
        ],
        'performance.lazy_load' => [
            'label' => 'Lazy Load Images',
            'group' => 'performance',
            'type' => 'boolean',
            'rules' => 'nullable|boolean',
            'default' => true,
            'description' => 'Enable native lazy loading for images to improve page speed.',
        ],

        // ═══════════════════════════════════════════════
        // SECURITY
        // ═══════════════════════════════════════════════
        'security.recaptcha_site_key' => [
            'label' => 'reCAPTCHA Site Key',
            'group' => 'security',
            'type' => 'text',
            'rules' => 'nullable|string|max:255',
            'description' => 'Google reCAPTCHA v2/v3 site key for forms.',
        ],
        'security.recaptcha_secret_key' => [
            'label' => 'reCAPTCHA Secret Key',
            'group' => 'security',
            'type' => 'text',
            'rules' => 'nullable|string|max:255',
            'description' => 'Google reCAPTCHA v2/v3 secret key.',
        ],
        'security.rate_limit_contact' => [
            'label' => 'Contact Form Rate Limit',
            'group' => 'security',
            'type' => 'number',
            'rules' => 'nullable|integer|min:1|max:100',
            'default' => 5,
            'description' => 'Maximum contact form submissions per IP per minute.',
        ],
        'security.rate_limit_login' => [
            'label' => 'Login Rate Limit',
            'group' => 'security',
            'type' => 'number',
            'rules' => 'nullable|integer|min:1|max:100',
            'default' => 5,
            'description' => 'Maximum login attempts per IP per minute.',
        ],
        'security.maintenance_mode' => [
            'label' => 'Maintenance Mode',
            'group' => 'security',
            'type' => 'boolean',
            'rules' => 'nullable|boolean',
            'default' => false,
            'description' => 'Enable Laravel maintenance mode for the public site.',
        ],
        'security.maintenance_message' => [
            'label' => 'Maintenance Mode Message',
            'group' => 'security',
            'type' => 'text',
            'rules' => 'nullable|string|max:500',
            'default' => 'We are performing scheduled maintenance. Please check back shortly.',
            'description' => 'Custom message shown during maintenance mode.',
        ],

        // ═══════════════════════════════════════════════
        // LEGAL
        // ═══════════════════════════════════════════════
        'legal.privacy_policy_url' => [
            'label' => 'Privacy Policy URL',
            'group' => 'legal',
            'type' => 'url',
            'rules' => 'nullable|url|max:500',
            'description' => 'Link to your Privacy Policy page or document.',
        ],
        'legal.terms_url' => [
            'label' => 'Terms of Service URL',
            'group' => 'legal',
            'type' => 'url',
            'rules' => 'nullable|url|max:500',
            'description' => 'Link to your Terms of Service page or document.',
        ],
        'legal.cookie_policy_url' => [
            'label' => 'Cookie Policy URL',
            'group' => 'legal',
            'type' => 'url',
            'rules' => 'nullable|url|max:500',
            'description' => 'Link to your Cookie Policy page or document.',
        ],

    ],
];
