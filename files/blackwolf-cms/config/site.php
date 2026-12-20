<?php

// Editable site content. Defaults live here; admins override them from Admin > Site Content.
// type: text | textarea. Use [[word]] in titles to get the gradient highlight.
return [
    'groups' => ['general' => 'General', 'hero' => 'Hero', 'stats' => 'Hero stats', 'products' => 'Products section', 'about' => 'About', 'services' => 'Services section', 'process' => 'Process', 'contact' => 'Contact'],

    'settings' => [
        'site_name' => ['group' => 'general', 'label' => 'Site name', 'type' => 'text', 'default' => 'BlackWolf Solutions'],
        'meta_description' => ['group' => 'general', 'label' => 'SEO description', 'type' => 'textarea', 'default' => 'BlackWolf Solutions builds ERP-level enterprise software and Uber-like on-demand mobile applications, plus web and AI solutions.'],
        'footer_text' => ['group' => 'general', 'label' => 'Footer text', 'type' => 'text', 'default' => 'BlackWolf Solutions. All rights reserved.'],

        'hero_pill' => ['group' => 'hero', 'label' => 'Small badge text', 'type' => 'text', 'default' => 'Software studio · Lahore, Pakistan'],
        'hero_title' => ['group' => 'hero', 'label' => 'Headline (use [[word]] to highlight)', 'type' => 'text', 'default' => 'We build [[ERP-grade]] software and Uber-like apps.'],
        'hero_text' => ['group' => 'hero', 'label' => 'Intro paragraph', 'type' => 'textarea', 'default' => 'BlackWolf Solutions is an expert team for enterprise ERP systems, Uber-like mobile apps, Shopify stores, job portals and learning platforms. We ship fast with AI-assisted development, always starting with a test version.'],

        'stat1_value' => ['group' => 'stats', 'label' => 'Stat 1 number', 'type' => 'text', 'default' => '50+'],
        'stat1_label' => ['group' => 'stats', 'label' => 'Stat 1 label', 'type' => 'text', 'default' => 'Projects delivered'],
        'stat2_value' => ['group' => 'stats', 'label' => 'Stat 2 number', 'type' => 'text', 'default' => '8+'],
        'stat2_label' => ['group' => 'stats', 'label' => 'Stat 2 label', 'type' => 'text', 'default' => 'Years of experience'],
        'stat3_value' => ['group' => 'stats', 'label' => 'Stat 3 number', 'type' => 'text', 'default' => '100%'],
        'stat3_label' => ['group' => 'stats', 'label' => 'Stat 3 label', 'type' => 'text', 'default' => 'Custom-built'],

        'products_title' => ['group' => 'products', 'label' => 'Section title', 'type' => 'text', 'default' => 'Built in-house by BlackWolf.'],
        'products_text' => ['group' => 'products', 'label' => 'Section text', 'type' => 'textarea', 'default' => 'Beyond client work, we design and run our own products.'],

        'about_title' => ['group' => 'about', 'label' => 'Title', 'type' => 'text', 'default' => 'Creative developers. Clear thinkers.'],
        'about_text' => ['group' => 'about', 'label' => 'Text', 'type' => 'textarea', 'default' => 'BlackWolf Solutions is a privately owned company delivering IT solutions to clients of every size. We help businesses get more from their technology, from networking and security to development and software.'],

        'services_title' => ['group' => 'services', 'label' => 'Section title', 'type' => 'text', 'default' => 'All your needs, taken care of.'],
        'services_text' => ['group' => 'services', 'label' => 'Section text', 'type' => 'textarea', 'default' => 'From first idea to launch and beyond, one team covers the whole stack.'],

        'process_title' => ['group' => 'process', 'label' => 'Title', 'type' => 'text', 'default' => 'Ship faster, test first.'],
        'process_text' => ['group' => 'process', 'label' => 'Text', 'type' => 'textarea', 'default' => 'We are experts in AI-assisted "vibe coding", so we ship much faster than conventional development. Every project goes out as a test version you can try before the full launch.'],

        'contact_title' => ['group' => 'contact', 'label' => 'Title', 'type' => 'text', 'default' => "Have an idea? Let's build it."],
        'contact_text' => ['group' => 'contact', 'label' => 'Text', 'type' => 'textarea', 'default' => 'Tell us a little about your project and we will get back to you shortly.'],
        'phone' => ['group' => 'contact', 'label' => 'Phone', 'type' => 'text', 'default' => '+92-336-6355596'],
        'address' => ['group' => 'contact', 'label' => 'Address', 'type' => 'text', 'default' => 'K, 7-K Commercial Block, Block K Model Town, Lahore, 54700'],
        'notify_email' => ['group' => 'contact', 'label' => 'Email that receives contact messages', 'type' => 'text', 'default' => 'contact@naiknikunj.me'],
    ],
];
