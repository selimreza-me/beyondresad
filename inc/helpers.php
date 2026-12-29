<?php
/**
 * Helper functions and defaults for Beyondresad v3.5.0.
 *
 * @package Beyondresad
 * @since   3.5.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return default configuration for Header, Footer, WhatsApp, Mobile Dock, and Colors.
 *
 * @return array<string, mixed>
 */
function beyondresad_get_defaults() {
	return array(
		// Revision tracking
		'settings_revision'           => 1,
		'last_updated'                => '',

		// General Brand
		'site_title'                  => 'Beyondresad',
		'logo_url'                    => '',
		'logo_height'                 => 36,
		'phone'                       => '+1 (302) 555-0194',
		'email'                       => 'hello@beyondresad.com',
		'office_address'              => 'Dhaka · London · Remote Worldwide',
		'default_cta_text'            => 'Free SEO Audit',
		'default_cta_url'             => '#audit',
		'copyright_text'              => '© ' . gmdate( 'Y' ) . ' Beyondresad. All rights reserved.',

		// Header & Topbar
		'topbar_enabled'              => true,
		'topbar_show_phone_desktop'   => true,
		'topbar_show_phone_mobile'    => false,
		'topbar_show_email_desktop'   => true,
		'topbar_show_email_mobile'    => true,
		'topbar_show_address_desktop' => true,
		'topbar_show_address_mobile'  => false,
		'topbar_show_social_desktop'  => true,
		'topbar_show_social_mobile'   => true,
		'header_sticky'               => true,
		'header_show_cta'             => true,
		'header_cta_text'             => 'Book a Call',
		'header_cta_url'              => '#contact',
		'header_cta_new_tab'          => false,
		'header_cta_show_mobile'      => true,
		'header_nav_items'            => array(
			array( 'label' => 'Home', 'url' => home_url( '/' ) ),
			array( 'label' => 'SEO Services', 'url' => '#services' ),
			array( 'label' => 'Case Studies', 'url' => '#case-studies' ),
			array( 'label' => 'About', 'url' => '#about' ),
			array( 'label' => 'Blog', 'url' => '#blog' ),
		),
		'drawer_subtitle'             => 'SEO Consultant & Search Architect',
		'drawer_show_contact'         => true,
		'drawer_cta_text'             => 'Free SEO Audit',
		'drawer_cta_url'              => '#audit',

		// Footer
		'footer_logo_url'             => '',
		'footer_logo_height'          => 36,
		'footer_logo_invert'          => false,
		'footer_brand_title'          => '',
		'footer_description'          => 'Independent SEO Consultant & Technical Search Architect helping B2B SaaS, Ecommerce, and service brands compound qualified organic revenue.',
		'footer_show_social'          => true,
		'footer_show_col1'            => true,
		'footer_col1_title'           => 'SEO Services',
		'footer_col1_links'           => array(
			array( 'label' => 'Technical SEO', 'url' => '#services' ),
			array( 'label' => 'On-Page SEO', 'url' => '#services' ),
			array( 'label' => 'Local SEO', 'url' => '#services' ),
			array( 'label' => 'Ecommerce SEO', 'url' => '#services' ),
			array( 'label' => 'WordPress SEO', 'url' => '#services' ),
			array( 'label' => 'AI SEO / AEO / GEO', 'url' => '#services' ),
		),
		'footer_show_col2'            => true,
		'footer_col2_title'           => 'Important Pages',
		'footer_col2_links'           => array(
			array( 'label' => 'About Beyondresad', 'url' => '#about' ),
			array( 'label' => 'Case Studies', 'url' => '#case-studies' ),
			array( 'label' => 'Client Reviews', 'url' => '#reviews' ),
			array( 'label' => 'Free SEO Audit', 'url' => '#audit' ),
			array( 'label' => 'Blog', 'url' => '#blog' ),
		),
		'footer_show_contact'         => true,
		'footer_contact_title'        => 'Direct Contact',
		'footer_contact_email'        => '',
		'footer_contact_phone'        => '',
		'footer_contact_address'      => '',
		'footer_show_bottom'          => true,
		'footer_privacy_label'        => 'Privacy Policy',
		'footer_privacy_url'          => home_url( '/privacy-policy/' ),
		'footer_terms_label'          => 'Terms & Conditions',
		'footer_terms_url'            => home_url( '/terms-and-conditions/' ),
		'social_links'                => array(
			array( 'platform' => 'youtube', 'label' => 'YouTube', 'url' => 'https://youtube.com/@beyondresad' ),
			array( 'platform' => 'facebook', 'label' => 'Facebook', 'url' => 'https://facebook.com/beyondresad' ),
			array( 'platform' => 'linkedin', 'label' => 'LinkedIn', 'url' => 'https://linkedin.com/in/beyondresad' ),
			array( 'platform' => 'x', 'label' => 'X (Twitter)', 'url' => 'https://x.com/beyondresad' ),
		),
		'social_linkedin'             => 'https://linkedin.com/in/beyondresad',
		'social_youtube'              => 'https://youtube.com/@beyondresad',
		'social_x'                    => 'https://x.com/beyondresad',
		'social_facebook'             => 'https://facebook.com/beyondresad',

		// WhatsApp Button
		'whatsapp_enabled'            => true,
		'whatsapp_show_desktop'       => true,
		'whatsapp_show_mobile'        => true,
		'whatsapp'                    => '8801712345678',
		'whatsapp_text'               => 'Chat on WhatsApp',
		'whatsapp_message'            => 'Hello Beyondresad, I would like to discuss SEO services.',
		'whatsapp_position'           => 'right',
		'whatsapp_show_mobile_text'   => false,
		'whatsapp_use_gradient'       => true,
		'whatsapp_custom_color'       => '#16A34A',

		// Mobile Bottom Dock
		'mobile_bar_enabled'          => true,
		'mobile_bar_items'            => array(
			array( 'label' => 'Home', 'icon' => 'home', 'link_mode' => 'auto', 'auto_target' => 'home', 'custom_url' => '', 'highlight' => false ),
			array( 'label' => 'Services', 'icon' => 'briefcase', 'link_mode' => 'auto', 'auto_target' => 'services', 'custom_url' => '', 'highlight' => false ),
			array( 'label' => 'Free Audit', 'icon' => 'search', 'link_mode' => 'auto', 'auto_target' => 'audit', 'custom_url' => '', 'highlight' => true ),
			array( 'label' => 'Hire Me', 'icon' => 'phone', 'link_mode' => 'auto', 'auto_target' => 'contact', 'custom_url' => '', 'highlight' => false ),
			array( 'label' => 'Menu', 'icon' => 'menu', 'link_mode' => 'auto', 'auto_target' => 'menu', 'custom_url' => '', 'highlight' => false ),
		),

		// Colors & Gradient (all theme tokens)
		'color_primary'               => '#02B3DF',
		'color_secondary'             => '#071A3D',
		'color_bright'                => '#0183E5',
		'color_cyan'                  => '#02AEDF',
		'color_aqua'                  => '#03CDE1',
		'color_heading'               => '#152B4A',
		'color_body'                  => '#475569',
		'color_muted'                 => '#64748B',
		'color_bg'                    => '#F4F8FF',
		'color_card_bg'               => '#FFFFFF',
		'color_soft_blue'             => '#EAF4FF',
		'color_header_bg'             => '#FFFFFF',
		'color_footer_bg'             => '#071A3D',
		'color_footer_text'           => '#CBD5E1',
		'color_border'                => '#DCE8F7',
		'color_btn_bg'                => '#02B3DF',
		'color_btn_text'              => '#FFFFFF',
		'gradient_btn_start'          => '#02B3DF',
		'gradient_btn_end'            => '#0076D6',
		'color_link'                  => '#0186C4',
		'color_hover'                 => '#03CDE1',

		// Typography & Fonts
		'font_heading'                => 'Plus Jakarta Sans',
		'font_body'                   => 'DM Sans',
		'font_button'                 => 'Plus Jakarta Sans',
		'font_bengali'                => 'Hind Siliguri',
		'font_mono'                   => 'JetBrains Mono',
		'font_size_base'              => 16,
		'line_height_base'            => 1.6,
		'heading_weight'              => 700,
		'heading_letter_spacing'      => -0.02,

		// Layout
		'container_width'             => 1240,
		'header_height'               => 74,
		'border_radius'               => 12,
		'button_radius'               => 8,

		// 8. Home Page (Front Page — 7 Editable Sections)
		'home_hero_enabled'            => true,
		'home_hero_eyebrow'            => 'Technical SEO · AEO · GEO Consultant',
		'home_hero_heading'            => 'Grow Qualified Organic Revenue Across Google & AI Search',
		'home_hero_description'        => 'I am Risad, an independent SEO consultant and search architect helping B2B SaaS, ecommerce, and service brands rank on Google, answer engines, and generative AI platforms.',
		'home_hero_primary_cta_text'   => 'Get a Free SEO Audit',
		'home_hero_primary_cta_url'    => '#audit',
		'home_hero_secondary_cta_text' => 'View Work Process',
		'home_hero_secondary_cta_url'  => '#work-process',
		'home_hero_image_url'          => '',
		'home_hero_image_alt'          => 'Risad — Independent SEO, AEO & GEO Consultant',
		'home_hero_badge1_label'       => 'SEO',
		'home_hero_badge1_sub'         => 'Google Rankings',
		'home_hero_badge2_label'       => 'AEO',
		'home_hero_badge2_sub'         => 'Answer Engines',
		'home_hero_badge3_label'       => 'GEO',
		'home_hero_badge3_sub'         => 'AI Visibility',

		'home_stats_enabled'           => true,
		'home_stats'                   => array(
			array( 'value' => '140', 'suffix' => '+', 'label' => 'SEO Projects Completed' ),
			array( 'value' => '99', 'suffix' => '%', 'label' => 'Job Success Rate' ),
			array( 'value' => '8', 'suffix' => '+', 'label' => 'Years Experience' ),
			array( 'value' => '65', 'suffix' => '+', 'label' => 'Brands Worked With' ),
		),

		'home_about_enabled'           => true,
		'home_about_eyebrow'           => 'About Risad',
		'home_about_heading'           => 'Strategy-First Search Architect Built for Measurable Growth',
		'home_about_body'              => "I work directly with founders, marketing heads, and engineering teams to turn search into a predictable revenue channel. From deep crawl diagnostics and Core Web Vitals fixes to entity-first content architecture, every action ties back to qualified leads and sales.\n\nBeyond classic Google SEO, I optimize brands for Answer Engines (AEO) and Generative AI platforms (GEO) so your business gets recommended when buyers ask ChatGPT, Perplexity, or Google AI Overviews.",
		'home_about_image_url'         => '',
		'home_about_image_alt'         => 'Risad technical SEO strategy and analytics workspace',
		'home_about_image_caption'     => 'Audit · Architecture · Execution',
		'home_about_cta_text'          => 'More About Me',
		'home_about_cta_url'           => '#contact',
		'home_about_show_social'       => true,
		'home_about_social_links'      => array(
			array( 'platform' => 'linkedin', 'label' => 'LinkedIn', 'url' => 'https://linkedin.com/in/beyondresad' ),
			array( 'platform' => 'youtube', 'label' => 'YouTube', 'url' => 'https://youtube.com/@beyondresad' ),
			array( 'platform' => 'facebook', 'label' => 'Facebook', 'url' => 'https://facebook.com/beyondresad' ),
			array( 'platform' => 'x', 'label' => 'X (Twitter)', 'url' => 'https://x.com/beyondresad' ),
		),

		'home_skills_enabled'          => true,
		'home_skills_eyebrow'          => 'Core Expertise',
		'home_skills_heading'          => 'Skills & Search Disciplines',
		'home_skills_subtitle'         => 'Hands-on execution across classic search engines, structured data, and AI answer visibility.',
		'home_skills'                  => array(
			array( 'name' => 'Technical SEO', 'level' => 96, 'note' => 'Crawl budget, Core Web Vitals, indexing & log analysis' ),
			array( 'name' => 'On-Page SEO', 'level' => 95, 'note' => 'Search intent mapping, semantic briefs & internal linking' ),
			array( 'name' => 'AEO (Answer Engine Optimization)', 'level' => 92, 'note' => 'Featured snippets, PAA capture & entity clarity' ),
			array( 'name' => 'GEO (Generative Engine Optimization)', 'level' => 90, 'note' => 'Citations inside ChatGPT, Perplexity & AI Overviews' ),
			array( 'name' => 'Ecommerce & Shopify SEO', 'level' => 94, 'note' => 'Collection hierarchy, faceted URLs & product schema' ),
			array( 'name' => 'WordPress SEO', 'level' => 97, 'note' => 'Theme speed, clean markup & Rank Math/Yoast setup' ),
			array( 'name' => 'Local SEO', 'level' => 91, 'note' => 'Google Business Profile, citations & local landing pages' ),
			array( 'name' => 'Off-Page & Digital PR', 'level' => 89, 'note' => 'Authority link acquisition & brand mention strategy' ),
		),

		'home_process_enabled'         => true,
		'home_process_eyebrow'         => 'Work Process',
		'home_process_heading'         => 'How Every Search Engagement Runs',
		'home_process_subtitle'        => 'A clear four-step workflow designed to eliminate guesswork and compound qualified organic pipeline.',
		'home_process_steps'           => array(
			array( 'step' => '01', 'title' => 'Discovery & Full Audit', 'description' => 'Deep technical crawl diagnostics, AI citation benchmarking, competitor gap mapping, and revenue-priority keyword discovery.' ),
			array( 'step' => '02', 'title' => '90-Day Search Roadmap', 'description' => 'Prioritized sprint sequence covering technical fixes, content architecture, structured data upgrades, and authority building.' ),
			array( 'step' => '03', 'title' => 'Hands-On Execution', 'description' => 'Direct implementation on WordPress, Shopify, or dev tickets alongside editorial briefs built for Google and AI answers.' ),
			array( 'step' => '04', 'title' => 'Tracking & Compounding Growth', 'description' => 'Monthly revenue-first reporting covering rankings, conversions, Core Web Vitals, and generative AI citation share.' ),
		),

		'home_reviews_enabled'         => true,
		'home_reviews_eyebrow'         => 'Client Reviews',
		'home_reviews_heading'         => 'Trusted by Growth Teams & Founders',
		'home_reviews_subtitle'        => 'Real feedback from SEO, AEO, and GEO engagements focused on qualified inbound leads and revenue.',
		'home_reviews_limit'           => 3,
		'home_reviews'                 => array(
			array( 'name' => 'Tariq Mahmud', 'role' => 'Head of Growth', 'company' => 'ScaleFlow SaaS', 'rating' => 5, 'result' => '+185% organic pipeline in 6 months', 'quote' => 'Risad rebuilt our technical foundation and topic clusters cleanly. Within two quarters, organic search became our highest-converting acquisition channel.' ),
			array( 'name' => 'Hannah Abbott', 'role' => 'Ecommerce Director', 'company' => 'Northline Home', 'rating' => 5, 'result' => '2.4x non-brand revenue growth', 'quote' => 'Most SEO audits hand over a 90-page PDF and vanish. Risad prioritized collection fixes, resolved index bloat, and worked directly with our Shopify team.' ),
			array( 'name' => 'Daniel Brooks', 'role' => 'Founder', 'company' => 'ClearPath Advisory', 'rating' => 5, 'result' => 'Top 3 Map Pack in 90 days', 'quote' => 'Clear weekly communication and zero fluff. Our local visibility jumped across all three target cities and qualified consultations doubled.' ),
			array( 'name' => 'Nadia Karim', 'role' => 'VP Marketing', 'company' => 'CartNova', 'rating' => 5, 'result' => '+42% AI Overview citations', 'quote' => 'His AEO and GEO entity work put our comparison pages directly inside Google AI Overviews and Perplexity answers for buyer-intent queries.' ),
			array( 'name' => 'Omar Faruq', 'role' => 'Managing Partner', 'company' => 'BrightLedger', 'rating' => 5, 'result' => '-61% crawl errors post-migration', 'quote' => 'We hired Risad before a risky domain redesign. Zero traffic loss during launch and Core Web Vitals moved into the green across mobile.' ),
			array( 'name' => 'Sophie Lin', 'role' => 'Co-Founder', 'company' => 'Koto Skincare', 'rating' => 5, 'result' => '+138% Shopify organic sales', 'quote' => 'Thoughtful keyword strategy paired with clean product schema. Our organic revenue grew steadily month over month without relying on paid ads.' ),
		),

		'home_faq_enabled'             => true,
		'home_faq_eyebrow'             => 'Frequently Asked Questions',
		'home_faq_heading'             => 'Clear Answers Before We Start',
		'home_faq_subtitle'            => 'Everything founders and marketing leads ask before starting an SEO, AEO, or GEO project.',
		'home_faqs'                    => array(
			array( 'question' => 'What is the difference between SEO, AEO, and GEO?', 'answer' => 'SEO improves your rankings in traditional Google organic results. AEO (Answer Engine Optimization) structures content so search engines pull your brand into featured snippets and direct answers. GEO (Generative Engine Optimization) builds authority and entity clarity so ChatGPT, Perplexity, and Google AI Overviews cite your business.' ),
			array( 'question' => 'How long does it take to see measurable results?', 'answer' => 'Technical fixes and quick-win on-page improvements often show indexing and ranking movement within 4 to 8 weeks. Compounding non-brand revenue growth and strong AI citation share typically build steadily over 3 to 6 months depending on competition.' ),
			array( 'question' => 'Do you work with WordPress, Shopify, and custom sites?', 'answer' => 'Yes. I handle hands-on implementation on WordPress and Shopify directly, and collaborate smoothly with Next.js, React, or custom engineering teams using clear developer-ready specifications.' ),
			array( 'question' => 'Will I work directly with you or get passed to juniors?', 'answer' => 'You work directly with me on strategy, audits, roadmaps, and monthly reviews. Every recommendation is reviewed personally and tied to clear business outcomes.' ),
			array( 'question' => 'How do you report progress and ROI?', 'answer' => 'Every month you receive a clear report tracking organic revenue/leads, priority keyword movements, technical health fixes shipped, AI visibility mentions, and the exact next sprint plan.' ),
			array( 'question' => 'How do we get started?', 'answer' => 'Start by requesting a Free SEO Audit or booking a quick discovery call. I will review your website, highlight the top 3 growth bottlenecks, and recommend the right roadmap.' ),
		),

		// 9. About Page (7 Editable Sections)
		'about_hero_enabled'           => true,
		'about_hero_eyebrow'           => 'About Risad · Beyondresad',
		'about_hero_heading'           => 'Search Architect Helping Ambitious Brands Win Google & AI Discovery',
		'about_hero_lead'              => 'I am Risad — an independent SEO consultant specializing in Technical SEO, AEO (Answer Engine Optimization), and GEO (Generative Engine Optimization). Over the last 8+ years, I have helped SaaS teams, ecommerce stores, and service businesses build durable organic revenue instead of chasing short-lived algorithm tricks.',
		'about_hero_primary_cta_text'  => 'Book a Strategy Call',
		'about_hero_primary_cta_url'   => '#contact',
		'about_hero_secondary_cta_text' => 'Get a Free SEO Audit',
		'about_hero_secondary_cta_url' => '#audit',
		'about_hero_image_url'         => '',
		'about_hero_image_alt'         => 'Risad working on technical SEO strategy and site architecture',
		'about_hero_image_caption'     => 'Independent Consultant · Direct Collaboration',
		'about_fact1_label'            => 'Based In',
		'about_fact1_value'            => 'Dhaka · Remote Worldwide',
		'about_fact2_label'            => 'Experience',
		'about_fact2_value'            => '8+ Years in Search',
		'about_fact3_label'            => 'Focus',
		'about_fact3_value'            => 'Technical SEO · AEO · GEO',
		'about_fact4_label'            => 'Availability',
		'about_fact4_value'            => '2 Client Slots / Quarter',

		'about_story_enabled'          => true,
		'about_story_eyebrow'          => 'My Story',
		'about_story_heading'          => 'Why I Built Beyondresad Around Engineering-Grade SEO',
		'about_story_body'             => "My journey started by fixing slow, unindexed WordPress and custom websites that had great products but almost zero organic visibility. Early on, I noticed a clear pattern: most agencies handed over generic 80-page checklists without understanding how search crawlers, rendering pipelines, or buyer intent actually work.\n\nSince then, I have worked hands-on alongside founders, product leads, and developers across North America, Europe, and South Asia. Whether untangling faceted navigation on a 40,000-URL Shopify store, leading a zero-loss domain migration, or structuring comparison content for SaaS pipelines, I treat search as a compounding product investment.\n\nToday, buyers search differently. Alongside Google organic rankings, I help brands structure clear entities, authoritative proof, and answer-first pages so ChatGPT, Perplexity, and Google AI Overviews cite your brand directly when decisions happen.",
		'about_story_quote'            => 'Good SEO never tries to trick search engines. It makes your website unmistakably clear, fast, and trustworthy for both humans and AI systems.',
		'about_story_quote_author'     => 'Risad — Founder, Beyondresad',
		'about_story_image_url'        => '',
		'about_story_image_alt'        => 'Risad SEO research and analytics desk',
		'about_story_image_caption'    => 'Research · Diagnostics · Measurable Execution',

		'about_stats_enabled'          => true,
		'about_stats_eyebrow'          => 'Track Record',
		'about_stats_heading'          => 'Numbers Behind Every Search Engagement',
		'about_stats'                  => array(
			array( 'value' => '140', 'suffix' => '+', 'label' => 'Audits & SEO Projects Delivered' ),
			array( 'value' => '65', 'suffix' => '+', 'label' => 'Global Brands Supported' ),
			array( 'value' => '99', 'suffix' => '%', 'label' => 'Client Satisfaction & Retention' ),
			array( 'value' => '8', 'suffix' => '+', 'label' => 'Years Hands-On Experience' ),
		),

		'about_values_enabled'         => true,
		'about_values_eyebrow'         => 'How I Work',
		'about_values_heading'         => 'Core Principles That Guide Every Project',
		'about_values_subtitle'        => 'No bloated account layers, no copy-paste templates — just transparent, revenue-aligned search work.',
		'about_values'                 => array(
			array( 'number' => '01', 'title' => 'Revenue Before Vanity Traffic', 'description' => 'Every keyword, page template, and technical fix is prioritized by pipeline impact and conversion intent rather than empty impression spikes.' ),
			array( 'number' => '02', 'title' => 'Direct Senior Execution', 'description' => 'You communicate directly with me from audit to implementation. Strategy never gets diluted across junior handoffs.' ),
			array( 'number' => '03', 'title' => 'Built for Google & AI Search', 'description' => 'Modern visibility spans blue links, featured snippets, AI Overviews, and LLMs. Every content and schema system is engineered for all of them.' ),
			array( 'number' => '04', 'title' => 'Radical Clarity & Reporting', 'description' => 'Expect plain-language roadmaps, clean dev tickets, and honest monthly updates detailing what shipped, what moved, and what comes next.' ),
		),

		'about_timeline_enabled'       => true,
		'about_timeline_eyebrow'       => 'Experience',
		'about_timeline_heading'       => 'Career Journey & Milestones',
		'about_timeline_subtitle'      => 'A focused path from technical web optimization to leading full-stack SEO, AEO, and GEO engagements.',
		'about_timeline'               => array(
			array( 'period' => '2022 – Present', 'role' => 'Founder & Principal SEO Consultant', 'organization' => 'Beyondresad', 'summary' => 'Partnering directly with B2B SaaS, ecommerce, and advisory brands on Technical SEO, AI search visibility (AEO/GEO), migrations, and compounding organic roadmaps.' ),
			array( 'period' => '2020 – 2022', 'role' => 'Senior Technical SEO Strategist', 'organization' => 'Remote Growth Consultancy', 'summary' => 'Led technical site audits, Core Web Vitals remediation, and scalable programmatic content systems across multi-region WordPress and Shopify properties.' ),
			array( 'period' => '2018 – 2020', 'role' => 'SEO Specialist & Web Optimizer', 'organization' => 'Digital Commerce Projects', 'summary' => 'Executed on-page architecture, schema implementation, local search growth, and page-speed tuning for SMBs and fast-growing online stores.' ),
		),

		'about_tools_enabled'          => true,
		'about_tools_eyebrow'          => 'Stack & Platforms',
		'about_tools_heading'          => 'Tools, Platforms & Capabilities',
		'about_tools_subtitle'         => 'Battle-tested diagnostic tools and CMS environments used across daily client engagements.',
		'about_tools'                  => array(
			array( 'name' => 'Google Search Console', 'category' => 'Diagnostics', 'note' => 'Indexing, query intent & CTR analysis' ),
			array( 'name' => 'Screaming Frog SEO Spider', 'category' => 'Technical', 'note' => 'Deep crawl diagnostics & log checks' ),
			array( 'name' => 'Ahrefs & Semrush', 'category' => 'Research', 'note' => 'Competitive gaps & authority tracking' ),
			array( 'name' => 'GA4 & Looker Studio', 'category' => 'Analytics', 'note' => 'Revenue attribution & clean reporting' ),
			array( 'name' => 'Schema.org / JSON-LD', 'category' => 'AEO / GEO', 'note' => 'Entity graphs & rich result markup' ),
			array( 'name' => 'WordPress & Shopify', 'category' => 'CMS', 'note' => 'Direct theme, speed & SEO implementation' ),
			array( 'name' => 'PageSpeed & CrUX', 'category' => 'Performance', 'note' => 'Core Web Vitals & rendering optimization' ),
			array( 'name' => 'AI Search Benchmarking', 'category' => 'GEO', 'note' => 'ChatGPT, Perplexity & AI Overview citations' ),
		),

		'about_cta_enabled'            => true,
		'about_cta_eyebrow'            => 'Work Together',
		'about_cta_heading'            => 'Ready to Turn Search Into Your Most Reliable Growth Channel?',
		'about_cta_description'        => 'Send over your website for a focused SEO, AEO & GEO diagnostic — or book a direct call to discuss your goals and roadmap.',
		'about_cta_primary_text'       => 'Book a Strategy Call',
		'about_cta_primary_url'        => '#contact',
		'about_cta_secondary_text'     => 'Request Free SEO Audit',
		'about_cta_secondary_url'      => '#audit',
		'about_show_social'            => true,
		'about_social_links'           => array(
			array( 'platform' => 'linkedin', 'label' => 'LinkedIn', 'url' => 'https://linkedin.com/in/beyondresad' ),
			array( 'platform' => 'youtube', 'label' => 'YouTube', 'url' => 'https://youtube.com/@beyondresad' ),
			array( 'platform' => 'facebook', 'label' => 'Facebook', 'url' => 'https://facebook.com/beyondresad' ),
			array( 'platform' => 'x', 'label' => 'X (Twitter)', 'url' => 'https://x.com/beyondresad' ),
		),

		// Contact Page — All Direct Channels (Strictly Zero Forms)
		'contact_hero_enabled'         => true,
		'contact_hero_eyebrow'         => 'Direct Contact · No Forms',
		'contact_hero_heading'         => 'Reach Me Directly on the Channel You Prefer',
		'contact_hero_lead'            => 'No slow contact forms or ticket queues. Pick WhatsApp, email, phone, Telegram, LinkedIn, Messenger, or book a live discovery call directly with Risad.',
		'contact_status_label'         => 'Availability',
		'contact_status_value'         => 'Open for New SEO, AEO & GEO Projects',
		'contact_response_label'       => 'Typical Reply Time',
		'contact_response_value'       => 'Under 2–4 Business Hours',
		'contact_hours_short_label'    => 'Working Window',
		'contact_hours_short_value'    => 'Sat–Thu · 9:00 AM – 8:00 PM (GMT+6)',
		'contact_primary_cta_text'     => 'Book a 20-Min Call',
		'contact_primary_cta_url'      => 'https://cal.com/beyondresad',
		'contact_secondary_cta_text'   => 'Chat on WhatsApp',
		'contact_secondary_cta_url'    => 'https://wa.me/8801712345678?text=Hello%20Risad%2C%20I%20would%20like%20to%20discuss%20an%20SEO%20project.',
		'contact_fact1_label'          => 'Response Time',
		'contact_fact1_value'          => 'Within 2–4 Hours',
		'contact_fact2_label'          => 'Time Zone',
		'contact_fact2_value'          => 'GMT+6 (Dhaka) · Global Overlap',
		'contact_fact3_label'          => 'Languages',
		'contact_fact3_value'          => 'English & Bengali',
		'contact_fact4_label'          => 'Initial Call',
		'contact_fact4_value'          => '20 Min · Free · No Obligation',

		'contact_channels_enabled'     => true,
		'contact_channels_eyebrow'     => 'All Direct Channels',
		'contact_channels_heading'     => 'Every Way to Start a Conversation',
		'contact_channels_subtitle'    => 'Choose the platform that fits how you work — from instant chat and voice calls to detailed email briefs.',
		'contact_channels'             => array(
			array(
				'icon'         => 'whatsapp',
				'category'     => 'Instant Chat',
				'title'        => 'WhatsApp',
				'value'        => '+880 1712-345678',
				'note'         => 'Fastest way for quick questions, voice notes, or urgent SEO issues.',
				'action_label' => 'Chat on WhatsApp',
				'url'          => 'https://wa.me/8801712345678?text=Hello%20Risad%2C%20I%20would%20like%20to%20discuss%20SEO.',
				'copyable'     => true,
			),
			array(
				'icon'         => 'mail',
				'category'     => 'Email',
				'title'        => 'Direct Email',
				'value'        => 'hello@beyondresad.com',
				'note'         => 'Best for detailed project briefs, website URLs, RFPs, and audit requests.',
				'action_label' => 'Send Email',
				'url'          => 'mailto:hello@beyondresad.com?subject=SEO%20%2F%20AEO%20%2F%20GEO%20Inquiry',
				'copyable'     => true,
			),
			array(
				'icon'         => 'phone',
				'category'     => 'Voice Call',
				'title'        => 'Phone Call',
				'value'        => '+1 (302) 555-0194',
				'note'         => 'Call directly during working hours for time-sensitive consultations.',
				'action_label' => 'Call Now',
				'url'          => 'tel:+13025550194',
				'copyable'     => true,
			),
			array(
				'icon'         => 'telegram',
				'category'     => 'Instant Chat',
				'title'        => 'Telegram',
				'value'        => '@beyondresad',
				'note'         => 'Great for async discussions, screenshots, and sharing crawl reports.',
				'action_label' => 'Open Telegram',
				'url'          => 'https://t.me/beyondresad',
				'copyable'     => true,
			),
			array(
				'icon'         => 'calendar',
				'category'     => 'Video Meeting',
				'title'        => 'Book a Strategy Call',
				'value'        => 'cal.com/beyondresad',
				'note'         => 'Pick a time slot directly for a focused 20-minute Google Meet or Zoom call.',
				'action_label' => 'Schedule Time',
				'url'          => 'https://cal.com/beyondresad',
				'copyable'     => false,
			),
			array(
				'icon'         => 'linkedin',
				'category'     => 'Direct Message',
				'title'        => 'LinkedIn DM',
				'value'        => 'linkedin.com/in/beyondresad',
				'note'         => 'Connect for B2B SEO retainers, agency partnerships, and leadership roles.',
				'action_label' => 'Message on LinkedIn',
				'url'          => 'https://linkedin.com/in/beyondresad',
				'copyable'     => false,
			),
			array(
				'icon'         => 'messenger',
				'category'     => 'Instant Chat',
				'title'        => 'Facebook Messenger',
				'value'        => 'm.me/beyondresad',
				'note'         => 'Convenient for direct chatting in either Bengali or English.',
				'action_label' => 'Open Messenger',
				'url'          => 'https://m.me/beyondresad',
				'copyable'     => false,
			),
			array(
				'icon'         => 'x',
				'category'     => 'Direct Message',
				'title'        => 'X (Twitter) DM',
				'value'        => '@beyondresad',
				'note'         => 'Reach out with quick search questions, threads, or collaboration ideas.',
				'action_label' => 'Message on X',
				'url'          => 'https://x.com/beyondresad',
				'copyable'     => true,
			),
			array(
				'icon'         => 'instagram',
				'category'     => 'Direct Message',
				'title'        => 'Instagram DM',
				'value'        => '@beyondresad',
				'note'         => 'Send a quick DM or follow behind-the-scenes SEO breakdowns.',
				'action_label' => 'Message on Instagram',
				'url'          => 'https://instagram.com/beyondresad',
				'copyable'     => true,
			),
		),

		'contact_meeting_enabled'        => true,
		'contact_meeting_eyebrow'        => 'Book a Live Session',
		'contact_meeting_heading'        => 'Prefer a Face-to-Face Video Call?',
		'contact_meeting_description'    => 'Share your website ahead of time and we will spend 20 focused minutes reviewing your current rankings, technical bottlenecks, and fastest opportunities across Google and AI search.',
		'contact_meeting_meta'           => '20 Minutes · Google Meet or Zoom · Free Discovery Call',
		'contact_meeting_primary_text'   => 'Choose a Time Slot',
		'contact_meeting_primary_url'    => 'https://cal.com/beyondresad',
		'contact_meeting_secondary_text' => 'Message on WhatsApp',
		'contact_meeting_secondary_url'  => 'https://wa.me/8801712345678?text=Hello%20Risad%2C%20I%20want%20to%20schedule%20a%20discovery%20call.',
		'contact_prep_heading'           => 'Helpful Details to Include When You Message',
		'contact_prep_items'             => array(
			array( 'label' => '01 · Website URL', 'detail' => 'Share your main domain (or staging URL) plus your target country or city.' ),
			array( 'label' => '02 · Primary Goal', 'detail' => 'Let me know if you need more leads, technical fixes, a migration, or AI/AEO/GEO growth.' ),
			array( 'label' => '03 · Current Platform', 'detail' => 'Mention whether your site runs on WordPress, Shopify, Webflow, or a custom stack.' ),
			array( 'label' => '04 · Timeline', 'detail' => 'Tell me when you want to start and whether you prefer a one-time audit or monthly partner.' ),
		),

		'contact_social_enabled'       => true,
		'contact_social_eyebrow'       => 'Social Profiles',
		'contact_social_heading'       => 'Connect Across Social & Community Platforms',
		'contact_social_subtitle'      => 'Follow regular SEO, AEO & GEO notes or send a direct message on any platform below.',
		'contact_social_links'         => array(
			array( 'platform' => 'linkedin', 'label' => 'LinkedIn', 'url' => 'https://linkedin.com/in/beyondresad' ),
			array( 'platform' => 'youtube', 'label' => 'YouTube', 'url' => 'https://youtube.com/@beyondresad' ),
			array( 'platform' => 'facebook', 'label' => 'Facebook', 'url' => 'https://facebook.com/beyondresad' ),
			array( 'platform' => 'x', 'label' => 'X (Twitter)', 'url' => 'https://x.com/beyondresad' ),
			array( 'platform' => 'instagram', 'label' => 'Instagram', 'url' => 'https://instagram.com/beyondresad' ),
			array( 'platform' => 'telegram', 'label' => 'Telegram', 'url' => 'https://t.me/beyondresad' ),
		),

		'contact_details_enabled'      => true,
		'contact_details_eyebrow'      => 'Availability & Locations',
		'contact_details_heading'      => 'Where & When to Reach Me',
		'contact_office_title'         => 'Base Location',
		'contact_office_address'       => 'Dhaka, Bangladesh · Remote Worldwide',
		'contact_office_note'          => 'Working seamlessly with clients across the USA, UK, Europe, Australia, Middle East, and South Asia.',
		'contact_office_map_label'     => 'View Dhaka on Google Maps',
		'contact_office_map_url'       => 'https://maps.google.com/?q=Dhaka,Bangladesh',
		'contact_hours_title'          => 'Working Hours (GMT+6)',
		'contact_hours_rows'           => array(
			array( 'label' => 'Saturday – Wednesday', 'detail' => '9:00 AM – 8:00 PM' ),
			array( 'label' => 'Thursday', 'detail' => '9:00 AM – 6:00 PM' ),
			array( 'label' => 'Friday', 'detail' => 'Closed (Async WhatsApp / Email)' ),
		),
		'contact_routing_title'        => 'Best Channel by Inquiry',
		'contact_routing_rows'         => array(
			array( 'label' => 'Quick SEO Question', 'detail' => 'WhatsApp or Telegram' ),
			array( 'label' => 'Full Audit / Proposal', 'detail' => 'Direct Email' ),
			array( 'label' => 'Strategy Discussion', 'detail' => 'Book a Video Call' ),
			array( 'label' => 'Agency Partnership', 'detail' => 'LinkedIn DM or Email' ),
		),

		'contact_faq_enabled'          => true,
		'contact_faq_eyebrow'          => 'Before You Reach Out',
		'contact_faq_heading'          => 'Quick Contact Questions',
		'contact_faq_subtitle'         => 'Short answers on how direct communication works.',
		'contact_faqs'                 => array(
			array(
				'question' => 'Why is there no contact form on this page?',
				'answer'   => 'Contact forms often get lost in spam filters or force long back-and-forth emails. Direct channels like WhatsApp, email, Telegram, phone, and instant booking links start a real conversation immediately.',
			),
			array(
				'question' => 'How quickly will I get a reply?',
				'answer'   => 'Messages sent on WhatsApp, Telegram, or email during working hours usually receive a personal reply within 2–4 hours. Weekend or overnight messages are answered first thing the next business day.',
			),
			array(
				'question' => 'Can we communicate in Bengali or English?',
				'answer'   => 'Yes. I work comfortably in both Bengali and English across chat, email, phone, and live video calls.',
			),
			array(
				'question' => 'Is the first discovery call free?',
				'answer'   => 'Yes. The initial 20-minute video call is completely free and focused on reviewing your website goals, biggest search bottlenecks, and whether we are a good fit.',
			),
		),

		// Blog Page & Single Article Reader (v3.3.0).
		'blog_hero_enabled'            => 1,
		'blog_hero_eyebrow'            => 'Journal & Field Notes',
		'blog_hero_heading'            => 'SEO, AEO & GEO Insights Built from Real Work',
		'blog_hero_lead'               => 'Practical guides, technical teardowns, and search architecture notes written for founders, marketers, and teams who care about measurable organic growth.',
		'blog_show_search'             => 1,
		'blog_show_category_filter'    => 1,
		'blog_show_featured'           => 1,
		'blog_featured_eyebrow'        => 'Featured Essay',
		'blog_posts_per_row'           => 3,
		'blog_single_show_progress'    => 1,
		'blog_single_show_toc'         => 1,
		'blog_single_show_author_box'  => 1,
		'blog_single_show_share'       => 1,
		'blog_single_show_related'     => 1,
		'blog_single_back_label'       => 'Back to all articles',
		'blog_single_author_name'      => 'Risad',
		'blog_single_author_role'      => 'Independent SEO & AI Search Consultant',
		'blog_single_author_bio'       => 'Helping B2B SaaS, ecommerce, and service brands compound qualified organic revenue through Technical SEO, clean architecture, AEO, and Generative Engine Optimization.',
		'blog_single_author_image_url' => '',
		'blog_cta_enabled'             => 1,
		'blog_cta_eyebrow'             => 'Apply This to Your Site',
		'blog_cta_heading'             => 'Want a clear SEO roadmap for your own website?',
		'blog_cta_description'         => 'Skip the guesswork. Reach out directly on WhatsApp, email, or a quick 20-minute video call to review your biggest organic growth opportunities.',
		'blog_cta_primary_text'        => 'Start a Direct Chat',
		'blog_cta_primary_url'         => '#contact',
		'blog_cta_secondary_text'      => 'Explore About',
		'blog_cta_secondary_url'       => '#about',

		// Case Studies Page & Deep-Dive Reader (v3.4.0).
		'cases_hero_enabled'           => 1,
		'cases_hero_eyebrow'           => 'Proven Client Outcomes',
		'cases_hero_heading'           => 'SEO, AEO & GEO Case Studies Backed by Real Numbers',
		'cases_hero_lead'              => 'See the exact baseline, technical bottlenecks, execution roadmap, and verified business growth across B2B SaaS, ecommerce, publishing, and local service brands.',
		'cases_show_summary_strip'     => 1,
		'cases_summary_stats'          => array(
			array( 'value' => '85', 'suffix' => '+', 'label' => 'Audits & Growth Campaigns' ),
			array( 'value' => '+218', 'suffix' => '%', 'label' => 'Avg. Organic Lift (6 mo)' ),
			array( 'value' => '42', 'suffix' => '+', 'label' => 'AI Overview Citations Won' ),
			array( 'value' => '96', 'suffix' => '%', 'label' => 'Client Retention Rate' ),
		),
		'cases_show_filter'            => 1,
		'cases_show_featured'          => 1,
		'cases_featured_label'         => 'Featured Case Study',
		'cases_cta_enabled'            => 1,
		'cases_cta_eyebrow'            => 'Ready for Similar Results?',
		'cases_cta_heading'            => 'Let us map out your next 6 months of organic growth',
		'cases_cta_description'        => 'No contact forms or agency runaround. Start a direct conversation on WhatsApp, email, or a free 20-minute video call to inspect your site together.',
		'cases_cta_primary_text'       => 'Start a Direct Chat',
		'cases_cta_primary_url'        => '#contact',
		'cases_cta_secondary_text'     => 'Read the Blog',
		'cases_cta_secondary_url'      => '#blog',
		'case_studies'                 => beyondresad_get_default_case_studies(),

		// Client Reviews Page (v3.5.0).
		'reviews_hero_enabled'         => 1,
		'reviews_hero_eyebrow'         => 'Verified Client Feedback',
		'reviews_hero_heading'         => 'What Founders & Marketing Leaders Say About Working Together',
		'reviews_hero_lead'            => 'Unfiltered feedback from SaaS teams, ecommerce founders, publishers, and local business owners after technical audits, SEO campaigns, and AI search visibility sprints.',
		'reviews_show_summary_card'    => 1,
		'reviews_overall_score'        => '4.9',
		'reviews_count_label'          => 'Based on 68+ verified reviews & contracts',
		'reviews_show_stats_strip'     => 1,
		'reviews_stats'                => array(
			array( 'value' => '4.9', 'suffix' => '/5', 'label' => 'Average Client Rating' ),
			array( 'value' => '68', 'suffix' => '+', 'label' => 'Verified Client Reviews' ),
			array( 'value' => '96', 'suffix' => '%', 'label' => 'Long-Term Retention Rate' ),
			array( 'value' => '100', 'suffix' => '%', 'label' => 'Direct Senior Delivery' ),
		),
		'reviews_show_featured'        => 1,
		'reviews_featured_label'       => 'Featured Client Story',
		'reviews_show_filter'          => 1,
		'reviews_show_platforms'       => 1,
		'reviews_platforms_heading'    => 'Where Clients Leave Verified Feedback',
		'reviews_platforms'            => beyondresad_get_default_review_platforms(),
		'reviews_cta_enabled'          => 1,
		'reviews_cta_eyebrow'          => 'Start a Conversation',
		'reviews_cta_heading'          => 'Ready to become the next growth story?',
		'reviews_cta_description'      => 'Skip long forms and agency sales calls. Message me directly on WhatsApp, email, or book a quick 20-minute review of your website.',
		'reviews_cta_primary_text'     => 'Start a Direct Chat',
		'reviews_cta_primary_url'      => '#contact',
		'reviews_cta_secondary_text'   => 'Explore Case Studies',
		'reviews_cta_secondary_url'    => '#case-studies',
		'client_reviews'               => beyondresad_get_default_client_reviews(),
	);
}

/**
 * Catalog of all 18 selectable WordPress Page Templates shipped in Beyondresad v3.5.0.
 *
 * @return array<int, array{file:string, name:string, group:string, status:string}>
 */
function beyondresad_get_page_templates_catalog() {
	return array(
		array( 'file' => 'templates/template-home.php', 'name' => 'Home Page', 'group' => 'Core Pages', 'status' => 'Built' ),
		array( 'file' => 'templates/template-about.php', 'name' => 'About Page', 'group' => 'Core Pages', 'status' => 'Built' ),
		array( 'file' => 'templates/template-contact.php', 'name' => 'Contact Page', 'group' => 'Core Pages', 'status' => 'Built' ),
		array( 'file' => 'templates/template-blog.php', 'name' => 'Blog Page', 'group' => 'Core Pages', 'status' => 'Built' ),
		array( 'file' => 'templates/template-case-studies.php', 'name' => 'Case Studies Page', 'group' => 'Core Pages', 'status' => 'Built' ),
		array( 'file' => 'templates/template-client-reviews.php', 'name' => 'Client Reviews Page', 'group' => 'Core Pages', 'status' => 'Built' ),
		array( 'file' => 'templates/template-free-seo-audit.php', 'name' => 'Free SEO Audit Page', 'group' => 'Core Pages', 'status' => 'Ready' ),
		array( 'file' => 'templates/template-services.php', 'name' => 'Services Page', 'group' => 'Services', 'status' => 'Ready' ),
		array( 'file' => 'templates/template-service-seo.php', 'name' => 'Service - SEO', 'group' => 'Services · SEO', 'status' => 'Ready' ),
		array( 'file' => 'templates/template-service-on-page-seo.php', 'name' => 'Service - On Page SEO', 'group' => 'Services · SEO', 'status' => 'Ready' ),
		array( 'file' => 'templates/template-service-off-page-seo.php', 'name' => 'Service - Off Page SEO', 'group' => 'Services · SEO', 'status' => 'Ready' ),
		array( 'file' => 'templates/template-service-technical-seo.php', 'name' => 'Service - Technical SEO', 'group' => 'Services · SEO', 'status' => 'Ready' ),
		array( 'file' => 'templates/template-service-aeo.php', 'name' => 'Service - AEO', 'group' => 'Services', 'status' => 'Ready' ),
		array( 'file' => 'templates/template-service-geo.php', 'name' => 'Service - GEO', 'group' => 'Services', 'status' => 'Ready' ),
		array( 'file' => 'templates/template-service-local-seo.php', 'name' => 'Service - Local SEO', 'group' => 'Services', 'status' => 'Ready' ),
		array( 'file' => 'templates/template-service-ecommerce-seo.php', 'name' => 'Service - Ecommerce SEO', 'group' => 'Services', 'status' => 'Ready' ),
		array( 'file' => 'templates/template-service-wordpress-seo.php', 'name' => 'Service - WordPress SEO', 'group' => 'Services', 'status' => 'Ready' ),
		array( 'file' => 'templates/template-service-shopify-seo.php', 'name' => 'Service - Shopify SEO', 'group' => 'Services', 'status' => 'Ready' ),
	);
}

/**
 * Curated Google Font allowlists for strict validation and dynamic loading.
 *
 * @return array<string, array<int, string>>
 */
function beyondresad_get_font_allowlists() {
	return array(
		'latin'   => array(
			'Plus Jakarta Sans',
			'DM Sans',
			'Outfit',
			'Manrope',
			'Urbanist',
			'Sora',
			'Public Sans',
			'Lora',
			'Playfair Display',
		),
		'bengali' => array(
			'Hind Siliguri',
			'Noto Sans Bengali',
			'Anek Bangla',
			'Tiro Bangla',
		),
		'mono'    => array(
			'JetBrains Mono',
			'IBM Plex Mono',
			'Fira Code',
		),
	);
}

/**
 * Retrieve a Beyondresad option value with fallback to default.
 *
 * @param string $key     Option key.
 * @param mixed  $default Optional explicit fallback.
 * @return mixed
 */
function beyondresad_get_option( $key, $default = null ) {
	$saved    = get_option( BEYONDRESAD_OPTION_KEY, array() );
	$defaults = beyondresad_get_defaults();
	$saved    = is_array( $saved ) ? $saved : array();

	$legacy_desktop_map = array(
		'topbar_show_phone_desktop'   => 'topbar_show_phone',
		'topbar_show_email_desktop'   => 'topbar_show_email',
		'topbar_show_address_desktop' => 'topbar_show_address',
		'topbar_show_social_desktop'  => 'topbar_show_social',
	);
	$legacy_mobile_map = array(
		'topbar_show_email_mobile'  => 'topbar_show_email',
		'topbar_show_social_mobile' => 'topbar_show_social',
	);
	if ( ! array_key_exists( $key, $saved ) ) {
		if ( isset( $legacy_desktop_map[ $key ] ) && array_key_exists( $legacy_desktop_map[ $key ], $saved ) ) {
			return (bool) $saved[ $legacy_desktop_map[ $key ] ];
		}
		if ( isset( $legacy_mobile_map[ $key ] ) && array_key_exists( $legacy_mobile_map[ $key ], $saved ) ) {
			return (bool) $saved[ $legacy_mobile_map[ $key ] ];
		}
	}

	$merged = wp_parse_args( $saved, $defaults );

	if ( array_key_exists( $key, $merged ) ) {
		return $merged[ $key ];
	}

	return null !== $default ? $default : '';
}

/**
 * Sanitize any URL for safe HTML href output.
 *
 * @param string $url Raw URL.
 * @return string
 */
function beyondresad_safe_url( $url ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return '#';
	}
	if ( 0 === strpos( $url, '#' ) || 0 === strpos( $url, '/' ) ) {
		return esc_url( $url );
	}
	return esc_url( $url, array( 'http', 'https', 'mailto', 'tel' ) );
}

/**
 * Build a clean WhatsApp wa.me URL with optional pre-filled greeting message.
 *
 * @return string
 */
function beyondresad_get_whatsapp_url() {
	$number = preg_replace( '/[^0-9]/', '', (string) beyondresad_get_option( 'whatsapp', '' ) );
	if ( '' === $number ) {
		return '';
	}
	$msg = trim( (string) beyondresad_get_option( 'whatsapp_message', '' ) );
	if ( '' !== $msg ) {
		return 'https://wa.me/' . $number . '?text=' . rawurlencode( $msg );
	}
	return 'https://wa.me/' . $number;
}

/**
 * Resolve automatic or custom URL for a mobile bottom bar item.
 *
 * @param array<string, mixed> $item Mobile bar item configuration.
 * @return string
 */
function beyondresad_resolve_mobile_item_url( $item ) {
	if ( isset( $item['link_mode'] ) && 'custom' === $item['link_mode'] && ! empty( $item['custom_url'] ) ) {
		return beyondresad_safe_url( (string) $item['custom_url'] );
	}

	$target = $item['auto_target'] ?? 'home';
	switch ( $target ) {
		case 'whatsapp':
			return beyondresad_get_whatsapp_url() ?: '#';
		case 'phone':
			$tel = preg_replace( '/[^0-9+]/', '', (string) beyondresad_get_option( 'phone', '' ) );
			return $tel ? 'tel:' . $tel : '#';
		case 'audit':
			return beyondresad_safe_url( (string) beyondresad_get_option( 'default_cta_url', home_url( '/' ) ) );
		case 'contact':
			return beyondresad_safe_url( (string) beyondresad_get_option( 'header_cta_url', home_url( '/' ) ) );
		case 'home':
		default:
			return home_url( '/' );
	}
}

/**
 * Determine whether a mobile bottom bar item matches the current WordPress route.
 *
 * @param array<string, mixed> $item Mobile bar item configuration.
 * @return bool
 */
function beyondresad_is_mobile_item_active( $item ) {
	$target = $item['auto_target'] ?? 'home';
	if ( 'home' === $target ) {
		return is_front_page();
	}
	return ! empty( $item['highlight'] ) && ! is_front_page();
}

/**
 * Minimal inline SVG icons used strictly by Header, Drawer, Footer & Mobile Dock.
 *
 * @param string $name  Icon identifier.
 * @param string $class CSS classes.
 * @return string
 */
function beyondresad_icon( $name, $class = 'beyondresad-icon' ) {
	$cls   = esc_attr( $class );
	$icons = array(
		'home'      => '<svg class="' . $cls . '" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>',
		'briefcase' => '<svg class="' . $cls . '" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="14" x="2" y="7" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>',
		'menu'      => '<svg class="' . $cls . '" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="6" y2="6"/><line x1="4" x2="20" y1="18" y2="18"/></svg>',
		'search'    => '<svg class="' . $cls . '" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>',
		'arrow'     => '<svg class="' . $cls . '" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>',
		'phone'     => '<svg class="' . $cls . '" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>',
		'mail'      => '<svg class="' . $cls . '" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>',
		'map'       => '<svg class="' . $cls . '" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>',
		'whatsapp'  => '<svg class="' . $cls . '" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>',
		'star'      => '<svg class="' . $cls . '" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>',
		'chart'     => '<svg class="' . $cls . '" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/></svg>',
		'close'     => '<svg class="' . $cls . '" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>',
	);

	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}

/**
 * Supported solid social media platforms and their accessible display labels.
 *
 * @return array<string, string>
 */
function beyondresad_get_social_platforms() {
	return array(
		'youtube'   => 'YouTube',
		'facebook'  => 'Facebook',
		'linkedin'  => 'LinkedIn',
		'x'         => 'X (Twitter)',
		'instagram' => 'Instagram',
		'tiktok'    => 'TikTok',
		'github'    => 'GitHub',
		'pinterest' => 'Pinterest',
		'telegram'  => 'Telegram',
		'whatsapp'  => 'WhatsApp',
		'threads'   => 'Threads',
		'behance'   => 'Behance',
		'dribbble'  => 'Dribbble',
		'globe'     => 'Website',
	);
}

/**
 * Retrieve active social links with safe fallback migration from legacy URL fields.
 *
 * @return array<int, array{platform:string, label:string, url:string}>
 */
function beyondresad_get_social_links() {
	$platforms = beyondresad_get_social_platforms();
	$saved     = get_option( BEYONDRESAD_OPTION_KEY, array() );
	$raw_list  = null;

	if ( is_array( $saved ) && array_key_exists( 'social_links', $saved ) && is_array( $saved['social_links'] ) ) {
		$raw_list = $saved['social_links'];
	} else {
		$legacy = array(
			'youtube'  => trim( (string) beyondresad_get_option( 'social_youtube', '' ) ),
			'facebook' => trim( (string) beyondresad_get_option( 'social_facebook', '' ) ),
			'linkedin' => trim( (string) beyondresad_get_option( 'social_linkedin', '' ) ),
			'x'        => trim( (string) beyondresad_get_option( 'social_x', '' ) ),
		);
		$raw_list = array();
		foreach ( $legacy as $plat => $url ) {
			if ( '' !== $url ) {
				$raw_list[] = array(
					'platform' => $plat,
					'label'    => $platforms[ $plat ],
					'url'      => $url,
				);
			}
		}
	}

	$clean = array();
	foreach ( array_slice( $raw_list, 0, 12 ) as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$plat = isset( $row['platform'] ) && isset( $platforms[ $row['platform'] ] ) ? (string) $row['platform'] : 'globe';
		$url  = trim( (string) ( $row['url'] ?? '' ) );
		if ( '' === $url ) {
			continue;
		}
		$label   = trim( (string) ( $row['label'] ?? '' ) );
		$clean[] = array(
			'platform' => $plat,
			'label'    => '' !== $label ? $label : $platforms[ $plat ],
			'url'      => $url,
		);
	}

	return $clean;
}

/**
 * Return crisp solid-filled SVG brand icon markup for a social platform.
 *
 * @param string $platform Platform key.
 * @param string $class    CSS class attribute.
 * @return string
 */
function beyondresad_social_icon( $platform, $class = 'beyondresad-social-svg' ) {
	$cls   = esc_attr( $class );
	$paths = array(
		'youtube'   => 'M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z',
		'facebook'  => 'M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z',
		'linkedin'  => 'M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z',
		'x'         => 'M18.901 1.153h3.68l-8.04 9.19L24 22.846h-7.406l-5.8-7.584-6.638 7.584H.474l8.6-9.83L0 1.154h7.594l5.243 6.932ZM17.61 20.644h2.039L6.486 3.24H4.298Z',
		'instagram' => 'M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 0 0 0-12.324zM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm6.406-11.845a1.44 1.44 0 1 0 0 2.881 1.44 1.44 0 0 0 0-2.881z',
		'tiktok'    => 'M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z',
		'github'    => 'M12 .297c-6.63 0-12 5.373-12 12 0 5.303 3.438 9.8 8.205 11.385.6.113.82-.258.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61C4.422 18.07 3.633 17.7 3.633 17.7c-1.087-.744.084-.729.084-.729 1.205.084 1.838 1.236 1.838 1.236 1.07 1.835 2.809 1.305 3.495.998.108-.776.417-1.305.76-1.605-2.665-.3-5.466-1.332-5.466-5.93 0-1.31.465-2.38 1.235-3.22-.135-.303-.54-1.523.105-3.176 0 0 1.005-.322 3.3 1.23.96-.267 1.98-.399 3-.405 1.02.006 2.04.138 3 .405 2.28-1.552 3.285-1.23 3.285-1.23.645 1.653.24 2.873.12 3.176.765.84 1.23 1.91 1.23 3.22 0 4.61-2.805 5.625-5.475 5.92.42.36.81 1.096.81 2.22 0 1.606-.015 2.896-.015 3.286 0 .315.21.69.825.57C20.565 22.092 24 17.592 24 12.297c0-6.627-5.373-12-12-12',
		'pinterest' => 'M12.017 0C5.396 0 .029 5.367.029 11.987c0 5.079 3.158 9.417 7.618 11.162-.105-.949-.199-2.403.041-3.439.219-.937 1.406-5.957 1.406-5.957s-.359-.72-.359-1.781c0-1.663.967-2.911 2.168-2.911 1.024 0 1.518.769 1.518 1.688 0 1.029-.653 2.567-.992 3.992-.285 1.193.6 2.165 1.775 2.165 2.128 0 3.768-2.245 3.768-5.487 0-2.861-2.063-4.869-5.008-4.869-3.41 0-5.409 2.562-5.409 5.199 0 1.033.394 2.143.889 2.741.099.12.112.225.085.345-.09.375-.293 1.199-.334 1.363-.053.225-.172.271-.401.165-1.495-.69-2.433-2.878-2.433-4.646 0-3.776 2.748-7.252 7.92-7.252 4.158 0 7.392 2.967 7.392 6.923 0 4.135-2.607 7.462-6.233 7.462-1.214 0-2.354-.629-2.758-1.379l-.749 2.848c-.269 1.045-1.004 2.352-1.498 3.146 1.123.345 2.306.535 3.55.535 6.607 0 11.985-5.365 11.985-11.987C23.97 5.39 18.592.026 11.985.026L12.017 0z',
		'telegram'  => 'M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z',
		'whatsapp'  => 'M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z',
		'threads'   => 'M12.186 24h-.007c-3.581-.024-6.334-1.205-8.184-3.509C2.35 18.44 1.5 15.586 1.472 12.01v-.017c.03-3.579.879-6.43 2.525-8.482C5.845 1.205 8.6.024 12.18 0h.014c2.746.02 5.043.725 6.826 2.098 1.677 1.29 2.858 3.13 3.509 5.467l-2.04.569c-1.104-3.96-3.898-5.984-8.304-6.015-2.91.022-5.11.936-6.54 2.717C4.307 6.504 3.616 8.914 3.589 12c.027 3.086.718 5.496 2.057 7.164 1.43 1.783 3.631 2.698 6.54 2.717 2.623-.02 4.358-.631 5.8-2.045 1.647-1.613 1.618-3.593 1.09-4.798-.31-.71-.873-1.3-1.634-1.75-.192 1.352-.622 2.446-1.284 3.272-.886 1.102-2.14 1.704-3.73 1.79-1.202.065-2.361-.218-3.259-.801-1.063-.689-1.685-1.74-1.752-2.964-.065-1.19.408-2.285 1.33-3.082.88-.76 2.119-1.207 3.583-1.291a13.853 13.853 0 0 1 3.02.142c-.126-.742-.375-1.332-.75-1.757-.513-.586-1.308-.883-2.359-.89h-.029c-.844 0-1.992.232-2.721 1.32L7.734 7.847c.98-1.454 2.568-2.256 4.478-2.256h.044c3.194.02 5.097 1.975 5.287 5.388.108.046.216.094.321.142 1.49.7 2.58 1.761 3.154 3.07.797 1.82.871 4.79-1.548 7.158-1.85 1.81-4.094 2.628-7.277 2.65Zm1.003-11.69c-.242 0-.487.007-.739.021-1.836.103-2.98.946-2.916 2.143.067 1.256 1.452 1.839 2.784 1.767 1.224-.065 2.818-.543 3.086-3.71a10.5 10.5 0 0 0-2.215-.221z',
		'behance'   => 'M22 7h-7v-2h7v2zm1.726 10c-.442 1.297-2.029 3-5.101 3-3.074 0-5.564-1.729-5.564-5.675 0-3.91 2.325-5.92 5.466-5.92 3.082 0 4.964 1.782 5.375 4.426.078.506.109 1.188.095 2.14H15.97c.13 3.211 3.483 3.312 4.588 2.029h3.168zm-7.686-4h4.965c-.105-1.547-1.136-2.219-2.477-2.219-1.466 0-2.277.768-2.488 2.219zm-9.574 6.988H0V5.021h6.953c5.476.081 5.58 5.444 2.72 6.906 3.461 1.26 3.577 8.061-3.207 8.061zM3 11h3.584c2.508 0 2.906-3-.312-3H3v3zm3.391 3H3v3.016h3.341c3.055 0 2.868-3.016.05-3.016z',
		'dribbble'  => 'M12 24C5.385 24 0 18.615 0 12S5.385 0 12 0s12 5.385 12 12-5.385 12-12 12zm10.12-10.358c-.35-.11-3.17-.953-6.384-.438 1.34 3.684 1.887 6.684 1.992 7.308 2.3-1.555 3.936-4.02 4.395-6.87zm-6.115 7.808c-.153-.9-.75-4.032-2.19-7.77l-.066.02c-5.79 2.015-7.86 6.025-8.04 6.4 1.73 1.358 3.92 2.166 6.29 2.166 1.42 0 2.77-.29 4-.814zm-11.62-2.58c.232-.4 3.045-5.055 8.332-6.765.135-.045.27-.084.405-.12-.26-.585-.54-1.167-.832-1.74C7.17 11.775 2.206 11.71 1.756 11.7l-.004.312c0 2.633.998 5.037 2.634 6.855zm-2.42-8.955c.46.008 4.683.026 9.477-1.248-1.698-3.018-3.53-5.558-3.8-5.928-2.868 1.35-5.01 3.99-5.676 7.17zM9.6 2.052c.282.38 2.145 2.914 3.822 6 3.645-1.365 5.19-3.44 5.373-3.702-1.81-1.61-4.19-2.586-6.795-2.586-.825 0-1.63.1-2.4.285zm10.335 3.483c-.218.29-1.935 2.493-5.724 4.04.24.49.47.985.68 1.486.08.18.15.36.22.53 3.41-.43 6.8.26 7.14.33-.02-2.42-.88-4.64-2.31-6.38z',
		'globe'     => 'M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z',
	);
	$d = isset( $paths[ $platform ] ) ? $paths[ $platform ] : $paths['globe'];
	return '<svg class="' . $cls . '" width="15" height="15" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="' . $d . '"/></svg>';
}

/**
 * Supported icon keys and labels for Contact Page direct channels.
 *
 * @return array<string, string>
 */
function beyondresad_get_contact_channel_icons() {
	return array(
		'whatsapp'  => 'WhatsApp',
		'mail'      => 'Email',
		'phone'     => 'Phone',
		'telegram'  => 'Telegram',
		'calendar'  => 'Calendar / Booking',
		'linkedin'  => 'LinkedIn',
		'facebook'  => 'Facebook',
		'x'         => 'X (Twitter)',
		'instagram' => 'Instagram',
		'youtube'   => 'YouTube',
		'messenger' => 'Messenger',
		'video'     => 'Video Call (Meet / Zoom)',
		'message'   => 'SMS / Direct Chat',
		'globe'     => 'Website / Portal',
		'mappin'    => 'Office / Location',
		'github'    => 'GitHub',
		'discord'   => 'Discord',
		'slack'     => 'Slack',
	);
}

/**
 * Return crisp inline SVG icon markup for a Contact Page direct channel.
 *
 * @param string $icon  Channel icon key.
 * @param string $class CSS class attribute.
 * @return string
 */
function beyondresad_contact_channel_icon( $icon, $class = 'br-contact-svg' ) {
	$social_keys = array( 'whatsapp', 'telegram', 'linkedin', 'facebook', 'x', 'instagram', 'youtube', 'github' );
	if ( in_array( $icon, $social_keys, true ) ) {
		return beyondresad_social_icon( $icon, $class );
	}
	$cls = esc_attr( $class );
	$map = array(
		'mail'      => '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
		'phone'     => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>',
		'calendar'  => '<rect width="18" height="18" x="3" y="4" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/>',
		'video'     => '<path d="m22 8-6 4 6 4V8Z"/><rect width="14" height="12" x="2" y="6" rx="2"/>',
		'messenger' => '<path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>',
		'discord'   => '<path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>',
		'slack'     => '<path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>',
		'mappin'    => '<path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>',
		'globe'     => '<circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>',
		'message'   => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
	);
	$body = isset( $map[ $icon ] ) ? $map[ $icon ] : $map['message'];
	return '<svg class="' . $cls . '" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $body . '</svg>';
}

/**
 * Sanitize an image URL strictly to http/https/relative paths.
 *
 * @param string $url Raw image URL.
 * @return string Safe URL or empty string.
 */
function beyondresad_safe_image_url( $url ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return '';
	}
	if ( 0 === strpos( $url, '/' ) && 0 !== strpos( $url, '//' ) ) {
		return $url;
	}
	$clean = esc_url_raw( $url, array( 'http', 'https' ) );
	return is_string( $clean ) ? $clean : '';
}

/**
 * Estimate reading time label from raw post content.
 *
 * @param string $content Post content HTML/text.
 * @return string
 */
function beyondresad_estimate_read_time( $content ) {
	$words = str_word_count( wp_strip_all_tags( (string) $content ) );
	$mins  = max( 1, (int) ceil( $words / 220 ) );
	/* translators: %d: estimated reading minutes */
	return sprintf( __( '%d min read', 'beyondresad' ), $mins );
}

/**
 * Resolve the primary Blog page URL (Blog template page, Posts page, or home).
 *
 * @return string
 */
function beyondresad_get_blog_page_url() {
	$posts_page_id = (int) get_option( 'page_for_posts' );
	if ( $posts_page_id > 0 ) {
		$url = get_permalink( $posts_page_id );
		if ( $url ) {
			return $url;
		}
	}
	$pages = get_pages(
		array(
			'meta_key'   => '_wp_page_template',
			'meta_value' => 'templates/template-blog.php',
			'number'     => 1,
		)
	);
	if ( ! empty( $pages ) ) {
		$url = get_permalink( $pages[0]->ID );
		if ( $url ) {
			return $url;
		}
	}
	return home_url( '/' );
}

/**
 * Allowed bundled cover image options for Case Studies.
 *
 * @return array<string, array{label:string, file:string}>
 */
function beyondresad_get_case_cover_options() {
	return array(
		'case-saas-analytics'   => array( 'label' => 'B2B SaaS Analytics', 'file' => 'case-saas-analytics.jpg' ),
		'case-ecommerce-growth' => array( 'label' => 'Ecommerce Store Growth', 'file' => 'case-ecommerce-growth.jpg' ),
		'case-healthcare-local' => array( 'label' => 'Local Healthcare & Clinic', 'file' => 'case-healthcare-local.jpg' ),
		'blog-technical-seo'    => array( 'label' => 'Technical SEO Audit', 'file' => 'blog-technical-seo.jpg' ),
		'blog-featured-aeo'     => array( 'label' => 'AI Search / AEO & GEO', 'file' => 'blog-featured-aeo.jpg' ),
		'blog-local-seo'        => array( 'label' => 'Local Retail & Maps', 'file' => 'blog-local-seo.jpg' ),
	);
}

/**
 * Resolve a case study cover key or safe URL to a usable image URL.
 *
 * @param string $cover Cover key or URL.
 * @return string
 */
function beyondresad_resolve_case_cover( $cover ) {
	$options = beyondresad_get_case_cover_options();
	$cover   = trim( (string) $cover );
	if ( isset( $options[ $cover ] ) ) {
		return BEYONDRESAD_URI . 'assets/images/' . $options[ $cover ]['file'];
	}
	$safe = beyondresad_safe_image_url( $cover );
	if ( '' !== $safe ) {
		return $safe;
	}
	return BEYONDRESAD_URI . 'assets/images/case-saas-analytics.jpg';
}

/**
 * Default documented Case Studies shipped with Beyondresad v3.4.0.
 *
 * @return array<int, array<string, mixed>>
 */
function beyondresad_get_default_case_studies() {
	return array(
		array(
			'slug'            => 'b2b-saas-organic-pipeline',
			'client'          => 'Northline Cloud',
			'industry'        => 'B2B SaaS',
			'service'         => 'Technical SEO & AEO',
			'market'          => 'US & UK',
			'timeframe'       => '7 Months',
			'title'           => 'Scaling a B2B SaaS Site from Stagnant Traffic to +312% Qualified Demo Pipeline',
			'summary'         => 'Rebuilt crawl architecture, consolidated cannibalized product guides, and launched answer-first comparison hubs that earned 42 Google AI Overview citations alongside non-brand organic signups.',
			'headline_stat'   => '+312%',
			'headline_label'  => 'Organic Demo Signups',
			'secondary_stat'  => '42',
			'secondary_label' => 'AI Overview Citations',
			'cover_image'     => 'case-saas-analytics',
			'featured'        => 1,
			'challenge'       => 'Northline Cloud published over 180 blog posts yet saw flat organic demos for nine consecutive months. Heavy documentation subdomains split authority, dozens of thin glossary entries cannibalized commercial keywords, and slow LCP scripts slowed mobile landing pages above 4.2 seconds.',
			'strategy'        => 'Instead of publishing more volume, we focused on technical consolidation, commercial-intent landing hubs, and structured answer blocks engineered to capture both classic rankings and AI-generated comparison citations.',
			'steps'           => array(
				array( 'title' => 'Technical Consolidation & Crawl Cleanup', 'detail' => 'Removed 640 low-value parameter and tag URLs, redirected 42 overlapping articles into 14 pillar guides, and trimmed render-blocking scripts to drop mobile LCP from 4.2s to 1.6s.' ),
				array( 'title' => 'High-Intent Solution & Comparison Architecture', 'detail' => 'Designed 18 modular integration and alternative pages mapped directly to sales-qualified bottom-of-funnel prompts with contextual internal linking from top-performing docs.' ),
				array( 'title' => 'Answer-First Formatting & Entity Schema', 'detail' => 'Added concise 45-word direct summaries under buyer questions, verifiable author/organization JSON-LD schema, and original benchmark tables quoted by Perplexity and AI Overviews.' ),
			),
			'metrics'         => array(
				array( 'label' => 'Monthly Non-Brand Clicks', 'before' => '14,200', 'after' => '61,800', 'change' => '+335%' ),
				array( 'label' => 'Qualified Demo Signups / mo', 'before' => '34', 'after' => '140', 'change' => '+312%' ),
				array( 'label' => 'Top-3 Commercial Keywords', 'before' => '19', 'after' => '86', 'change' => '+353%' ),
				array( 'label' => 'Mobile LCP Speed', 'before' => '4.2s', 'after' => '1.6s', 'change' => '-62%' ),
			),
			'curve_labels'    => array( 'M1', 'M2', 'M3', 'M4', 'M5', 'M6', 'M7' ),
			'curve_values'    => array( 14.2, 16.8, 22.4, 31.0, 41.5, 52.9, 61.8 ),
			'curve_unit'      => 'k clicks/mo',
			'quote'           => 'Every recommendation tied directly to pipeline instead of vanity traffic charts. Within two quarters, organic search replaced paid search as our lowest-CAC demo channel.',
			'quote_author'    => 'Daniel Reid',
			'quote_role'      => 'VP of Growth, Northline Cloud',
		),
		array(
			'slug'            => 'ecommerce-collection-seo-growth',
			'client'          => 'Loom & Clay Goods',
			'industry'        => 'Ecommerce',
			'service'         => 'Ecommerce SEO',
			'market'          => 'UK & Europe',
			'timeframe'       => '6 Months',
			'title'           => 'Doubling Organic Store Revenue by Re-Architecting Shopify Collection Pages',
			'summary'         => 'Fixed faceted URL bloat, launched 38 high-intent material and style collections, and added lightweight buying guidance that lifted organic revenue by +168% without hurting conversion UX.',
			'headline_stat'   => '+168%',
			'headline_label'  => 'Organic Store Revenue',
			'secondary_stat'  => '3.4x',
			'secondary_label' => 'Collection Impressions',
			'cover_image'     => 'case-ecommerce-growth',
			'featured'        => 0,
			'challenge'       => 'Thousands of auto-generated Shopify filter URLs were indexed and competing against main collections. High-margin categories lacked semantic sub-intent coverage and sat buried three to four clicks deep.',
			'strategy'        => 'We kept core merchandising layouts clean while elevating validated sub-collections, locking down faceted crawl traps, and routing internal link equity from top editorial buying guides directly into seasonal collections.',
			'steps'           => array(
				array( 'title' => 'Faceted Navigation & Canonical Hardening', 'detail' => 'Applied clean canonical rules and template-level robots hygiene across sort, color, and price parameters, slashing duplicate indexed URLs by 71%.' ),
				array( 'title' => 'Sub-Intent Collection Expansion', 'detail' => 'Built 38 curated static collection URLs targeting proven shopper modifiers (organic cotton, travel-size, minimalist gift sets) with crisp titles and concise bottom FAQs.' ),
				array( 'title' => 'Internal Link & Product Schema Refinement', 'detail' => 'Connected sibling collections via clean breadcrumb clusters and enriched Product/Offer schema with verified ratings, stock state, and shipping metadata.' ),
			),
			'metrics'         => array(
				array( 'label' => 'Monthly Organic Revenue', 'before' => '$42,600', 'after' => '$114,200', 'change' => '+168%' ),
				array( 'label' => 'Collection Organic Sessions', 'before' => '18,900', 'after' => '54,300', 'change' => '+187%' ),
				array( 'label' => 'Indexed Duplicate Filter URLs', 'before' => '4,120', 'after' => '1,180', 'change' => '-71%' ),
				array( 'label' => 'Organic Conversion Rate', 'before' => '1.9%', 'after' => '2.7%', 'change' => '+42%' ),
			),
			'curve_labels'    => array( 'M1', 'M2', 'M3', 'M4', 'M5', 'M6' ),
			'curve_values'    => array( 42.6, 48.2, 61.5, 79.4, 96.8, 114.2 ),
			'curve_unit'      => '$k/mo',
			'quote'           => 'Risad understood both ecommerce UX and technical SEO. Our pages look cleaner than ever and bring in steady full-price orders every single day.',
			'quote_author'    => 'Hannah Cole',
			'quote_role'      => 'Founder, Loom & Clay Goods',
		),
		array(
			'slug'            => 'multi-location-local-seo-calls',
			'client'          => 'Harbor Dental Group',
			'industry'        => 'Local Services',
			'service'         => 'Local SEO',
			'market'          => '3 Metro Clinics',
			'timeframe'       => '5 Months',
			'title'           => 'Generating +224% More Patient Call Bookings Across Three Local Dental Clinics',
			'summary'         => 'Aligned Google Business Profile categories, built authentic neighborhood service pages, and established a consistent review workflow that placed all three clinics inside the Map Pack top 3.',
			'headline_stat'   => '+224%',
			'headline_label'  => 'Monthly Patient Calls',
			'secondary_stat'  => '3 / 3',
			'secondary_label' => 'Top-3 Map Pack Clinics',
			'cover_image'     => 'case-healthcare-local',
			'featured'        => 0,
			'challenge'       => 'Two newer branch locations were invisible outside a 1-mile radius, phone bookings skewed heavily toward expensive local ads, and inconsistent NAP citations confused map rankings.',
			'strategy'        => 'We standardized every local entity signal across the web, rebuilt unique proof-driven clinic landing pages, and turned post-visit patient satisfaction into steady monthly Google review growth.',
			'steps'           => array(
				array( 'title' => 'GBP Overhaul & Citation Standardization', 'detail' => 'Updated primary/secondary categories, uploaded authentic clinic photography, audited 60+ healthcare directories, and resolved duplicate legacy listings.' ),
				array( 'title' => 'Neighborhood-Specific Clinic Pages', 'detail' => 'Replaced generic templates with distinct doctor profiles, local transit directions, insurance FAQs, and one-tap call & WhatsApp booking actions.' ),
				array( 'title' => 'Steady Review & Q&A Velocity', 'detail' => 'Introduced a polite 24-hour SMS/email review follow-up flow that lifted average monthly reviews from 5 to 26 across all branches with thoughtful owner replies.' ),
			),
			'metrics'         => array(
				array( 'label' => 'GBP Phone Calls / mo', 'before' => '118', 'after' => '382', 'change' => '+224%' ),
				array( 'label' => 'Direction Requests / mo', 'before' => '204', 'after' => '610', 'change' => '+199%' ),
				array( 'label' => 'New Google Reviews / mo', 'before' => '5', 'after' => '26', 'change' => '+420%' ),
				array( 'label' => 'Top-3 Local Pack Keywords', 'before' => '7', 'after' => '41', 'change' => '+486%' ),
			),
			'curve_labels'    => array( 'M1', 'M2', 'M3', 'M4', 'M5' ),
			'curve_values'    => array( 118, 152, 214, 298, 382 ),
			'curve_unit'      => 'calls/mo',
			'quote'           => 'Our front desk started noticing callers saying they found us right on Google Maps before checking anyone else. Ad spend dropped while new patient chairs stayed full.',
			'quote_author'    => 'Dr. Imran Rahman',
			'quote_role'      => 'Managing Partner, Harbor Dental Group',
		),
		array(
			'slug'            => 'wordpress-core-update-recovery',
			'client'          => 'FinLedger Insights',
			'industry'        => 'Publishing & Media',
			'service'         => 'Technical SEO',
			'market'          => 'Global English',
			'timeframe'       => '4 Months',
			'title'           => 'Recovering a 90k/mo WordPress Publisher After a Major Core Algorithm Drop',
			'summary'         => 'Audited template bloat, pruned thin syndicated posts, strengthened real author E-E-A-T signals, and restored organic readership past pre-drop highs.',
			'headline_stat'   => '+142%',
			'headline_label'  => 'Traffic Recovery Gain',
			'secondary_stat'  => '1.3s',
			'secondary_label' => 'Mobile LCP Speed',
			'cover_image'     => 'blog-technical-seo',
			'featured'        => 0,
			'challenge'       => 'After a broad core update, organic traffic dropped 48% in six weeks. Over 1,100 archived short posts, intrusive sidebar widgets, and missing reviewer credentials weakened site-wide trust signals.',
			'strategy'        => 'We stripped template weight, cleaned up author transparency pages, merged overlapping news digests into authoritative evergreen explainers, and fixed internal crawl depth.',
			'steps'           => array(
				array( 'title' => 'Content Quality Audit & Pruning', 'detail' => 'Categorized 1,100+ articles by clicks, links, and topical relevance — merging 210 overlapping pieces and safely retiring 340 obsolete zero-click notices.' ),
				array( 'title' => 'E-E-A-T & Editorial Credibility Layer', 'detail' => 'Added verified reviewer profiles, transparent editorial policies, dated update stamps, and valid Article + Person schema linked to authoritative credentials.' ),
				array( 'title' => 'Theme & Core Web Vitals Rebuild', 'detail' => 'Removed 9 redundant plugins, optimized hero image preloading, and cut mobile CLS to 0.01 across article templates.' ),
			),
			'metrics'         => array(
				array( 'label' => 'Organic Visits / mo', 'before' => '46,800', 'after' => '113,400', 'change' => '+142%' ),
				array( 'label' => 'Avg. Engagement Time', 'before' => '1m 12s', 'after' => '2m 48s', 'change' => '+133%' ),
				array( 'label' => 'Active WP Plugins', 'before' => '31', 'after' => '14', 'change' => '-55%' ),
				array( 'label' => 'Core Web Vitals Passed', 'before' => '38%', 'after' => '96%', 'change' => '+153%' ),
			),
			'curve_labels'    => array( 'M1', 'M2', 'M3', 'M4' ),
			'curve_values'    => array( 46.8, 62.4, 88.0, 113.4 ),
			'curve_unit'      => 'k visits/mo',
			'quote'           => 'Most consultants told us to just publish more articles. Pruning, speeding up WordPress, and proving real editorial expertise brought our entire audience back stronger.',
			'quote_author'    => 'Maya Patel',
			'quote_role'      => 'Head of Content, FinLedger Insights',
		),
		array(
			'slug'            => 'ai-search-geo-citation-sprint',
			'client'          => 'ScaleOps Advisory',
			'industry'        => 'B2B Consulting',
			'service'         => 'AEO & GEO',
			'market'          => 'North America',
			'timeframe'       => '90 Days',
			'title'           => 'Capturing 38% Citation Share Across ChatGPT, Perplexity & Google AI Overviews',
			'summary'         => 'Transformed dense consulting PDFs into indexable semantic HTML research hubs with crisp definitions, original frameworks, and structured citations tailored for generative search.',
			'headline_stat'   => '38%',
			'headline_label'  => 'AI Prompt Citation Share',
			'secondary_stat'  => '+190%',
			'secondary_label' => 'Branded Search Lift',
			'cover_image'     => 'blog-featured-aeo',
			'featured'        => 0,
			'challenge'       => 'Competitors dominated AI-generated shortlists for enterprise RevOps queries because ScaleOps locked all original frameworks inside gated PDF decks that answer engines ignored.',
			'strategy'        => 'We opened flagship research into crisp, scannable web pages backed by transparent methodology blocks, quotable takeaways, and consistent third-party entity mentions.',
			'steps'           => array(
				array( 'title' => 'Prompt Benchmark & Entity Gap Audit', 'detail' => 'Audited 60 buyer-intent prompts across ChatGPT, Perplexity, and Google AI Overviews to map which domains and page formats consistently earned citations.' ),
				array( 'title' => 'Ungating Research into Answer-First Hubs', 'detail' => 'Converted 8 flagship PDFs into structured HTML guides featuring concise definitions, HTML comparison tables, and clear JSON-LD Article/FAQ markup.' ),
				array( 'title' => 'Digital PR & Source Corroboration', 'detail' => 'Secured 16 industry newsletter and podcast mentions referencing the exact proprietary framework names so models reinforced brand authority.' ),
			),
			'metrics'         => array(
				array( 'label' => 'AI Prompt Citation Share', 'before' => '4%', 'after' => '38%', 'change' => '+850%' ),
				array( 'label' => 'Branded Monthly Searches', 'before' => '620', 'after' => '1,800', 'change' => '+190%' ),
				array( 'label' => 'Inbound Advisory Inquiries', 'before' => '9', 'after' => '27', 'change' => '+200%' ),
				array( 'label' => 'Referring Authority Domains', 'before' => '58', 'after' => '91', 'change' => '+57%' ),
			),
			'curve_labels'    => array( 'D1', 'D30', 'D60', 'D90' ),
			'curve_values'    => array( 4, 14, 27, 38 ),
			'curve_unit'      => '% share',
			'quote'           => 'Prospects literally started telling us on discovery calls that ChatGPT recommended our framework first. That shift changed the quality of every conversation.',
			'quote_author'    => 'Trevor Mills',
			'quote_role'      => 'Managing Director, ScaleOps Advisory',
		),
		array(
			'slug'            => 'multi-market-local-retail-seo',
			'client'          => 'Kanso Home Studio',
			'industry'        => 'Local Services',
			'service'         => 'Local SEO & Content',
			'market'          => 'London & Manchester',
			'timeframe'       => '6 Months',
			'title'           => 'Driving +205% Showroom Visits for an Independent Architectural Home Studio',
			'summary'         => 'Built localized showroom landing pages, refined high-intent interior consultation keywords, and optimized Google Maps media to turn organic search into booked design appointments.',
			'headline_stat'   => '+205%',
			'headline_label'  => 'Showroom Appointments',
			'secondary_stat'  => '+174%',
			'secondary_label' => 'Local Organic Traffic',
			'cover_image'     => 'blog-local-seo',
			'featured'        => 0,
			'challenge'       => 'Despite strong Instagram engagement, high-budget showroom visitors still discovered Kanso mostly through paid ads while local search rankings trailed national retail chains.',
			'strategy'        => 'We combined crisp visual project case logs with hyper-local showroom pages, clean structured address data, and internal linking anchored around real room-by-room consultation intent.',
			'steps'           => array(
				array( 'title' => 'Showroom Landing Page Architecture', 'detail' => 'Built dedicated London and Manchester appointment pages with parking notes, live hours, real showroom photography, and direct WhatsApp/phone booking buttons.' ),
				array( 'title' => 'Commercial Project Portfolio Optimization', 'detail' => 'Turned completed residential projects into concise SEO-friendly stories targeting neighborhood + architectural style search terms.' ),
				array( 'title' => 'Local Authority & Press Links', 'detail' => 'Earned features from regional interior design publications linking straight to the corresponding showroom pages.' ),
			),
			'metrics'         => array(
				array( 'label' => 'Booked Showroom Visits / mo', 'before' => '21', 'after' => '64', 'change' => '+205%' ),
				array( 'label' => 'Local Organic Clicks / mo', 'before' => '3,400', 'after' => '9,310', 'change' => '+174%' ),
				array( 'label' => 'Map Pack Impressions / mo', 'before' => '14,800', 'after' => '49,200', 'change' => '+232%' ),
				array( 'label' => 'Paid Search Dependency', 'before' => '68%', 'after' => '34%', 'change' => '-50%' ),
			),
			'curve_labels'    => array( 'M1', 'M2', 'M3', 'M4', 'M5', 'M6' ),
			'curve_values'    => array( 21, 27, 36, 46, 55, 64 ),
			'curve_unit'      => 'visits/mo',
			'quote'           => 'Organic search now delivers our highest-value design consultations every single month without escalating ad budgets.',
			'quote_author'    => 'Claire Bennett',
			'quote_role'      => 'Co-Founder, Kanso Home Studio',
		),
	);
}

/**
 * Render a zero-dependency inline SVG area growth trajectory chart.
 *
 * @param array<int, string> $labels X-axis labels.
 * @param array<int, float>  $values Numeric values.
 * @param string             $unit   Display unit.
 * @param string             $accent Accent hex color.
 * @param string             $navy   Heading hex color.
 * @return string Safe HTML markup.
 */
function beyondresad_render_growth_svg( $labels, $values, $unit, $accent, $navy ) {
	$vals = array_map( 'floatval', array_values( (array) $values ) );
	$lbls = array_values( (array) $labels );
	if ( count( $vals ) < 2 ) {
		return '';
	}

	$accent  = beyondresad_sanitize_hex( $accent, '#0183E5' );
	$navy    = beyondresad_sanitize_hex( $navy, '#071A3D' );
	$w       = 680;
	$h       = 230;
	$pad_x   = 36;
	$pad_top = 26;
	$pad_bot = 36;
	$inner_w = $w - ( $pad_x * 2 );
	$inner_h = $h - $pad_top - $pad_bot;

	$max_v    = max( max( $vals ), 1.0 );
	$min_v    = min( min( $vals ), 0.0 );
	$base_min = $min_v * 0.6;
	$span     = max( 1.0, $max_v - $base_min );

	$points   = array();
	$count    = count( $vals );
	$line_cmd = array();
	for ( $i = 0; $i < $count; $i++ ) {
		$x          = $pad_x + ( $inner_w * $i ) / max( 1, $count - 1 );
		$y          = $pad_top + $inner_h - ( ( $vals[ $i ] - $base_min ) / $span ) * $inner_h;
		$lbl        = isset( $lbls[ $i ] ) && '' !== $lbls[ $i ] ? (string) $lbls[ $i ] : 'P' . ( $i + 1 );
		$points[]   = array( 'x' => $x, 'y' => $y, 'v' => $vals[ $i ], 'label' => $lbl );
		$line_cmd[] = ( 0 === $i ? 'M ' : 'L ' ) . number_format( $x, 1, '.', '' ) . ' ' . number_format( $y, 1, '.', '' );
	}
	$line_path = implode( ' ', $line_cmd );
	$last_pt   = $points[ $count - 1 ];
	$first_pt  = $points[0];
	$bot_y     = number_format( $pad_top + $inner_h, 1, '.', '' );
	$area_path = $line_path . ' L ' . number_format( $last_pt['x'], 1, '.', '' ) . ' ' . $bot_y . ' L ' . number_format( $first_pt['x'], 1, '.', '' ) . ' ' . $bot_y . ' Z';

	$grad_id = 'brCaseCurveGrad';
	$out     = '<div class="br-case-panel br-case-chart-panel">';
	$out    .= '<div class="br-case-chart-head"><div><p class="br-case-section-kicker">' . esc_html__( 'Growth Trajectory', 'beyondresad' ) . '</p><h3>' . esc_html__( 'Progress Over Engagement', 'beyondresad' ) . '</h3></div>';
	$out    .= '<span class="br-case-chart-delta br-tabular">' . esc_html( rtrim( rtrim( number_format( $first_pt['v'], 1, '.', '' ), '0' ), '.' ) . ' → ' . rtrim( rtrim( number_format( $last_pt['v'], 1, '.', '' ), '0' ), '.' ) . ' ' . $unit ) . '</span></div>';
	$out    .= '<div class="br-case-chart-scroll"><svg viewBox="0 0 ' . $w . ' ' . $h . '" class="br-case-chart-svg" role="img" aria-label="' . esc_attr( sprintf( 'Growth trajectory from %s to %s %s', $first_pt['v'], $last_pt['v'], $unit ) ) . '">';
	$out    .= '<defs><linearGradient id="' . esc_attr( $grad_id ) . '" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="' . esc_attr( $accent ) . '" stop-opacity="0.22"/><stop offset="100%" stop-color="' . esc_attr( $accent ) . '" stop-opacity="0.01"/></linearGradient></defs>';

	foreach ( array( 0, 0.33, 0.66, 1 ) as $t ) {
		$gy   = number_format( $pad_top + $inner_h * $t, 1, '.', '' );
		$out .= '<line x1="' . $pad_x . '" y1="' . $gy . '" x2="' . ( $w - $pad_x ) . '" y2="' . $gy . '" stroke="#E6EFFA" stroke-width="1"/>';
	}
	$out .= '<path d="' . esc_attr( $area_path ) . '" fill="url(#' . esc_attr( $grad_id ) . ')"/>';
	$out .= '<path d="' . esc_attr( $line_path ) . '" fill="none" stroke="' . esc_attr( $accent ) . '" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>';

	foreach ( $points as $pt ) {
		$px   = number_format( $pt['x'], 1, '.', '' );
		$py   = number_format( $pt['y'], 1, '.', '' );
		$ty   = number_format( $pt['y'] - 11, 1, '.', '' );
		$vstr = rtrim( rtrim( number_format( $pt['v'], 1, '.', '' ), '0' ), '.' );
		$out .= '<g>';
		$out .= '<circle cx="' . $px . '" cy="' . $py . '" r="4.5" fill="#FFFFFF" stroke="' . esc_attr( $accent ) . '" stroke-width="2.5"/>';
		$out .= '<text x="' . $px . '" y="' . $ty . '" text-anchor="middle" font-size="11" font-weight="700" fill="' . esc_attr( $navy ) . '">' . esc_html( $vstr ) . '</text>';
		$out .= '<text x="' . $px . '" y="' . ( $h - 12 ) . '" text-anchor="middle" font-size="11" font-weight="600" fill="#64748B">' . esc_html( $pt['label'] ) . '</text>';
		$out .= '</g>';
	}

	$out .= '</svg></div></div>';
	return $out;
}

/**
 * Default verified review platforms for Client Reviews Page (v3.5.0).
 *
 * @return array<int, array<string, string>>
 */
function beyondresad_get_default_review_platforms() {
	return array(
		array( 'id' => 'rp-google', 'name' => 'Google Business', 'rating' => '5.0', 'count_label' => '24 verified reviews', 'url' => '#contact' ),
		array( 'id' => 'rp-upwork', 'name' => 'Upwork Top Rated', 'rating' => '5.0', 'count_label' => '28 completed contracts', 'url' => '#contact' ),
		array( 'id' => 'rp-clutch', 'name' => 'Clutch', 'rating' => '4.9', 'count_label' => '9 client interviews', 'url' => '#contact' ),
		array( 'id' => 'rp-linkedin', 'name' => 'LinkedIn', 'rating' => '4.9', 'count_label' => '14 recommendations', 'url' => '#contact' ),
	);
}

/**
 * Default client reviews linked to Case Studies slugs (v3.5.0).
 *
 * @return array<int, array<string, mixed>>
 */
function beyondresad_get_default_client_reviews() {
	return array(
		array(
			'id'              => 'rev-northline',
			'name'            => 'Daniel Reid',
			'role'            => 'VP of Growth',
			'company'         => 'Northline Cloud',
			'service'         => 'Technical SEO',
			'platform'        => 'Clutch',
			'date'            => 'Mar 2026',
			'rating'          => 5,
			'result_headline' => '+312% qualified organic demo signups in 7 months',
			'quote'           => 'Every recommendation tied directly to pipeline instead of vanity traffic charts. Within two quarters, organic search replaced paid search as our lowest-CAC demo channel and earned steady citations inside Google AI Overviews.',
			'case_study_slug' => 'b2b-saas-organic-pipeline',
			'featured'        => 1,
		),
		array(
			'id'              => 'rev-loom-clay',
			'name'            => 'Hannah Cole',
			'role'            => 'Founder',
			'company'         => 'Loom & Clay Goods',
			'service'         => 'Ecommerce SEO',
			'platform'        => 'Google Business',
			'date'            => 'Feb 2026',
			'rating'          => 5,
			'result_headline' => '+168% organic store revenue in 6 months',
			'quote'           => 'Risad understood both ecommerce merchandising and technical SEO. He cleaned up thousands of duplicate filter URLs and rebuilt our key collection hubs without bloating the design. Full-price organic orders climb every month.',
			'case_study_slug' => 'ecommerce-collection-seo-growth',
			'featured'        => 0,
		),
		array(
			'id'              => 'rev-harbor-dental',
			'name'            => 'Dr. Imran Rahman',
			'role'            => 'Managing Partner',
			'company'         => 'Harbor Dental Group',
			'service'         => 'Local SEO',
			'platform'        => 'Google Business',
			'date'            => 'Jan 2026',
			'rating'          => 5,
			'result_headline' => '+224% patient phone bookings across 3 clinics',
			'quote'           => 'Two of our newer clinics barely showed up on Maps before working together. Our front desk now hears callers say they found us right in the top three local results before comparing anyone else.',
			'case_study_slug' => 'multi-location-local-seo-calls',
			'featured'        => 0,
		),
		array(
			'id'              => 'rev-scaleops',
			'name'            => 'Trevor Mills',
			'role'            => 'Managing Director',
			'company'         => 'ScaleOps Advisory',
			'service'         => 'AEO & GEO',
			'platform'        => 'LinkedIn',
			'date'            => 'Dec 2025',
			'rating'          => 5,
			'result_headline' => '38% citation share across ChatGPT & Perplexity',
			'quote'           => 'Prospects literally started telling us on discovery calls that ChatGPT recommended our framework first. Converting our gated decks into crisp, structured research hubs changed the quality of every inbound lead.',
			'case_study_slug' => 'ai-search-geo-citation-sprint',
			'featured'        => 0,
		),
		array(
			'id'              => 'rev-finledger',
			'name'            => 'Maya Patel',
			'role'            => 'Head of Content',
			'company'         => 'FinLedger Insights',
			'service'         => 'Technical SEO',
			'platform'        => 'Clutch',
			'date'            => 'Nov 2025',
			'rating'          => 5,
			'result_headline' => '+142% traffic recovery after core update drop',
			'quote'           => 'Most consultants told us to publish twice as fast. Pruning weak legacy posts, stripping redundant WordPress plugins, and strengthening real author trust signals brought our readership back stronger than before.',
			'case_study_slug' => 'wordpress-core-update-recovery',
			'featured'        => 0,
		),
		array(
			'id'              => 'rev-kanso',
			'name'            => 'Claire Bennett',
			'role'            => 'Co-Founder',
			'company'         => 'Kanso Home Studio',
			'service'         => 'Local SEO',
			'platform'        => 'Upwork',
			'date'            => 'Oct 2025',
			'rating'          => 5,
			'result_headline' => '+205% showroom consultation bookings in 6 months',
			'quote'           => 'Clear weekly updates, honest expectations, and zero fluff. Organic search now delivers our highest-value residential design consultations in both London and Manchester while reducing our ad dependency in half.',
			'case_study_slug' => 'multi-market-local-retail-seo',
			'featured'        => 0,
		),
		array(
			'id'              => 'rev-meridian',
			'name'            => 'Arif Chowdhury',
			'role'            => 'Product Lead',
			'company'         => 'Meridian Pay',
			'service'         => 'AEO & GEO',
			'platform'        => 'LinkedIn',
			'date'            => 'Sep 2025',
			'rating'          => 5,
			'result_headline' => '19 target buyer queries cited in AI Overviews',
			'quote'           => 'We needed someone who could speak comfortably with both engineering and marketing. The schema cleanup and concise answer-first templates were shipped in two sprints and immediately lifted branded search.',
			'case_study_slug' => '',
			'featured'        => 0,
		),
		array(
			'id'              => 'rev-nordic-brew',
			'name'            => 'Jonas Lind',
			'role'            => 'Ecommerce Director',
			'company'         => 'Nordic Brew Co.',
			'service'         => 'Ecommerce SEO',
			'platform'        => 'Upwork',
			'date'            => 'Aug 2025',
			'rating'          => 4,
			'result_headline' => '+94% non-brand subscription traffic in 5 months',
			'quote'           => 'Very structured technical audit and practical Shopify recommendations. Our engineering backlog took a few weeks to implement the changes, and once live, subscription signups from organic search nearly doubled.',
			'case_study_slug' => '',
			'featured'        => 0,
		),
	);
}


