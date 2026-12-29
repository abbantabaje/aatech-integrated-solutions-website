-- ==========================================================================
-- AATech Integrated Solutions Ltd
-- Sample / default data. Safe to run after schema.sql.
--
-- NOTE: No administrator account is created here. The first administrator is
-- created securely during installation (see install.php). Never hardcode
-- passwords in source code or seed files.
-- ==========================================================================

SET NAMES utf8mb4;

-- --------------------------------------------------------------------------
-- Site settings (company profile, homepage content, contact details)
-- --------------------------------------------------------------------------
INSERT INTO `settings` (`key`, `value`) VALUES
('company_name',        'AATech Integrated Solutions Ltd'),
('company_short_name',  'AATech'),
('company_tagline',     'Technology. Innovation. Reliable Solutions.'),
('company_rc',          'RC 9801367'),
('company_type',        'Private Company Limited by Shares'),
('company_reg_date',    '2026-08-25'),
('company_status',      'Active'),
('company_country',     'Nigeria'),
('company_state',       'Katsina State'),
('company_address',     'No. 10, Amadi Kurti Road, Rimi, Katsina State, Nigeria.'),
('company_email',       'aatechsolutionltd@gmail.com'),
('company_phone',       '+2348101014911'),
('company_whatsapp',    '+2348101014911'),
('director_name',       'Abba Abubakar'),
('hero_eyebrow',        'Integrated ICT & Engineering Solutions'),
('hero_title',          'Reliable technology solutions for modern organisations'),
('hero_subtitle',       'AATech Integrated Solutions Ltd delivers software development, computer networking, CCTV security, solar and inverter installations, IT support and emerging-technology solutions for businesses, hospitals, schools and government.'),
('hero_image',          ''),
('about_intro',         'AATech Integrated Solutions Ltd is a Nigerian technology company providing integrated ICT, software development, computer networking, CCTV security systems, solar and inverter installations, and technical support services. We aim to provide reliable, affordable and innovative technology solutions to businesses, healthcare institutions, educational institutions, government organisations and individuals.'),
('about_mission',       'To deliver practical technology solutions that improve productivity, security, connectivity and business operations for every client we serve.'),
('about_vision',        'To become a trusted technology partner across Nigeria, recognised for reliability, innovation and dependable support.'),
('why_choose',          '[{"title":"Verified & Registered","text":"A CAC-registered Nigerian company (RC 9801367) you can trust with your projects."},{"title":"Integrated Capability","text":"Software, networking, security, power and AI delivered by one accountable team."},{"title":"Practical Solutions","text":"We focus on outcomes that improve productivity, security and connectivity - not buzzwords."},{"title":"Reliable Support","text":"Installation is only the beginning - we provide maintenance, troubleshooting and upgrades."}]'),
('process_steps',       '[{"title":"Consultation","text":"We listen to understand your goals, challenges and budget before proposing anything."},{"title":"Design & Proposal","text":"We design the right solution and provide a clear, itemised proposal and quotation."},{"title":"Implementation","text":"Our engineers install, configure and test everything on site with minimal disruption."},{"title":"Support & Maintenance","text":"We train your team and provide ongoing support, monitoring and upgrades."}]'),
('stat_projects',       '120'),
('stat_clients',        '80'),
('stat_years',          '8'),
('stat_support',        '24/7'),
('contact_hours',       'Mon - Sat: 8:00 AM - 6:00 PM'),
('map_embed',           ''),
('social_facebook',     ''),
('social_twitter',      ''),
('social_linkedin',     ''),
('social_instagram',    ''),
('social_github',       ''),
('meta_description',    'AATech Integrated Solutions Ltd - software development, networking, CCTV, solar and inverter, IT support, drone and AI solutions in Katsina State, Nigeria.'),
('meta_keywords',       'AATech, software development Nigeria, CCTV installation Katsina, networking, solar inverter, hospital management system, IT support')
ON DUPLICATE KEY UPDATE `value` = VALUES(`value`);

-- --------------------------------------------------------------------------
-- Project categories
-- --------------------------------------------------------------------------
INSERT INTO `categories` (`id`, `name`, `slug`, `type`, `description`, `sort_order`) VALUES
(1, 'Software Development',            'software-development',     'project', 'Custom web applications, management systems and databases.', 1),
(2, 'Networking',                      'networking',               'project', 'LAN/WAN, structured cabling, MikroTik, Starlink and Wi-Fi.', 2),
(3, 'CCTV Installation',               'cctv-installation',        'project', 'CCTV, IP cameras, NVR/DVR and remote surveillance.', 3),
(4, 'Solar and Inverter Installation', 'solar-inverter',           'project', 'Solar panels, inverters, batteries and backup power.', 4),
(5, 'IT Support',                      'it-support',               'project', 'Computer setup, servers, maintenance and consultancy.', 5),
(6, 'Drone Technology',                'drone-technology',         'project', 'Drone assembly, Pixhawk, QGroundControl and training.', 6),
(7, 'AI and Emerging Technologies',    'ai-emerging-technologies', 'project', 'AI integration, automation and digital literacy.', 7)
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- --------------------------------------------------------------------------
-- Blog categories
-- --------------------------------------------------------------------------
INSERT INTO `categories` (`id`, `name`, `slug`, `type`, `description`, `sort_order`) VALUES
(20, 'Company News',          'company-news',          'blog', 'Updates and announcements from AATech.', 1),
(21, 'Technology Insights',   'technology-insights',   'blog', 'Practical articles about the technologies we use.', 2)
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- --------------------------------------------------------------------------
-- Services + features
-- --------------------------------------------------------------------------
INSERT INTO `services` (`id`, `title`, `slug`, `icon`, `short_description`, `description`, `sort_order`, `status`) VALUES
(1, 'Software Development', 'software-development', 'code',
 'Custom PHP web applications, management systems and databases built to fit your workflow.',
 '<p>We design and build practical, maintainable software that solves real business problems. From hospital and laboratory management systems to POS and inventory platforms, every solution is developed around how your organisation actually works.</p>',
 1, 'published'),
(2, 'Computer Networking', 'computer-networking', 'network',
 'LAN/WAN design, structured cabling, MikroTik, Starlink and reliable Wi-Fi coverage.',
 '<p>We plan, install and maintain dependable networks for offices, hospitals, schools and campuses. Our work covers structured cabling, routing and switching, wireless access and network security.</p>',
 2, 'published'),
(3, 'CCTV & Security Systems', 'cctv-security-systems', 'shield',
 'CCTV, IP camera and NVR/DVR installation with secure remote viewing on your phone.',
 '<p>Protect your people and property with professionally installed surveillance systems. We handle analogue and IP cameras, recording configuration and secure remote access.</p>',
 3, 'published'),
(4, 'Solar & Inverter Solutions', 'solar-inverter-solutions', 'sun',
 'Solar panel, inverter and battery systems designed for dependable backup power.',
 '<p>We design and install solar and inverter systems that keep your operations running through outages - sized correctly for your load and budget.</p>',
 4, 'published'),
(5, 'IT Support & Consultancy', 'it-support-consultancy', 'tools',
 'Computer setup, server configuration, maintenance, training and IT consultancy.',
 '<p>From single workstations to server rooms, we keep your technology working. We also provide consultancy and training to help your team get the most from your investment.</p>',
 5, 'published'),
(6, 'Drone Technology', 'drone-technology', 'drone',
 'Drone assembly, Pixhawk and QGroundControl configuration, training and R&D.',
 '<p>We assemble, configure and support drones for imaging, monitoring and research, including Pixhawk flight controllers and QGroundControl mission planning.</p>',
 6, 'published'),
(7, 'Artificial Intelligence & Emerging Technology', 'ai-emerging-technology', 'cpu',
 'AI integration, automation, digital literacy platforms and open-source development.',
 '<p>We help organisations adopt practical AI and automation - from business process automation to digital literacy platforms and open-source technology development.</p>',
 7, 'published')
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`);

INSERT INTO `service_features` (`service_id`, `feature`, `sort_order`) VALUES
(1, 'Custom PHP web application development', 1),
(1, 'Hospital Management Systems', 2),
(1, 'Laboratory Management Systems', 3),
(1, 'POS software', 4),
(1, 'Inventory Management Systems', 5),
(1, 'Business Management Systems', 6),
(1, 'Database development', 7),
(1, 'Software maintenance and support', 8),
(2, 'LAN and WAN installation', 1),
(2, 'CAT6 structured cabling', 2),
(2, 'Network design and implementation', 3),
(2, 'MikroTik configuration', 4),
(2, 'Router and switch configuration', 5),
(2, 'Wireless access point installation', 6),
(2, 'Wi-Fi hotspot management', 7),
(2, 'Starlink installation and integration', 8),
(2, 'Network troubleshooting and maintenance', 9),
(2, 'Network monitoring and security', 10),
(3, 'CCTV camera installation', 1),
(3, 'IP camera installation', 2),
(3, 'Analog CCTV installation', 3),
(3, 'NVR and DVR configuration', 4),
(3, 'Remote CCTV viewing on mobile phones', 5),
(3, 'Security camera maintenance', 6),
(3, 'CCTV troubleshooting', 7),
(3, 'Office, hospital, school and residential surveillance installations', 8),
(3, 'Network video surveillance integration', 9),
(4, 'Solar panel installation', 1),
(4, 'Inverter installation', 2),
(4, 'Battery installation and configuration', 3),
(4, 'Solar system design', 4),
(4, 'Backup power solutions', 5),
(4, 'Solar and inverter troubleshooting', 6),
(4, 'Maintenance and system upgrades', 7),
(5, 'Computer installation and configuration', 1),
(5, 'Computer hardware troubleshooting', 2),
(5, 'Operating system installation', 3),
(5, 'Server configuration', 4),
(5, 'IT infrastructure maintenance', 5),
(5, 'Technical support', 6),
(5, 'IT consultancy and training', 7),
(6, 'Drone assembly', 1),
(6, 'Pixhawk flight controller configuration', 2),
(6, 'QGroundControl setup', 3),
(6, 'Drone maintenance and troubleshooting', 4),
(6, 'Drone training', 5),
(6, 'Aerial imaging and monitoring solutions', 6),
(6, 'Drone research and development', 7),
(7, 'AI-powered software solutions', 1),
(7, 'Digital literacy platforms', 2),
(7, 'AI integration', 3),
(7, 'Open-source technology development', 4),
(7, 'Business process automation', 5),
(7, 'Technology education', 6);

-- --------------------------------------------------------------------------
-- Existing product: AATech Digital Safety & Literacy Platform
-- GitHub repository (verified, public):
--   https://github.com/abbantabaje/aatech-digital-safety
-- This product is maintained in its own existing repository and is NOT
-- recreated here. Only the portfolio entry links to it.
-- --------------------------------------------------------------------------
INSERT INTO `projects`
(`id`, `title`, `slug`, `category_id`, `short_description`, `description`, `technologies`, `client_name`, `client_authorised`, `location`, `completion_date`, `live_url`, `github_url`, `status`, `is_featured`, `is_demo`)
VALUES
(1, 'AATech Digital Safety & Literacy Platform', 'aatech-digital-safety-literacy-platform', 7,
 'An early-stage platform to improve digital safety awareness and literacy.',
 '<p>The AATech Digital Safety & Literacy Platform is an early-stage product focused on helping users build safer digital habits and stronger digital literacy. It is maintained as a separate product with its own repository.</p><h3>Implemented features</h3><ul><li>Core platform structure and content foundation.</li><li>Public-facing informational pages.</li></ul><h3>Planned features</h3><ul><li>Interactive learning modules and assessments.</li><li>User accounts and progress tracking.</li><li>AI-assisted guidance and content recommendations.</li></ul><p><em>This entry is linked to the existing project repository. Feature status is documented honestly and updated as the product develops.</em></p>',
 'PHP, MySQL, JavaScript, HTML5, CSS3',
 NULL, 0, 'Katsina State, Nigeria', NULL, NULL, 'https://github.com/abbantabaje/aatech-digital-safety',
 'published', 1, 0);

-- --------------------------------------------------------------------------
-- Clearly-labelled DEMONSTRATION projects (not real installations).
-- These give the portfolio a starting structure and must remain labelled.
-- --------------------------------------------------------------------------
INSERT INTO `projects`
(`title`, `slug`, `category_id`, `short_description`, `description`, `technologies`, `client_name`, `client_authorised`, `location`, `completion_date`, `live_url`, `github_url`, `status`, `is_featured`, `is_demo`)
VALUES
('[DEMO] Hospital Management System (Demonstration)', 'demo-hospital-management-system', 1,
 'Sample demonstration entry showing how a completed software project will be presented.',
 '<p><strong>Demonstration project.</strong> This is a sample entry used to illustrate how software development projects will be showcased in this portfolio. It does not represent a real delivered installation.</p>',
 'PHP, MySQL, Bootstrap, AJAX', NULL, 0, NULL, NULL, NULL, NULL, 'published', 0, 1),
('[DEMO] Office CCTV Surveillance Installation (Demonstration)', 'demo-office-cctv-installation', 3,
 'Sample demonstration entry showing how a CCTV installation project will be presented.',
 '<p><strong>Demonstration project.</strong> This is a sample entry used to illustrate how CCTV installation projects will be showcased. It does not represent a real delivered installation.</p>',
 'IP Cameras, NVR, PoE, Remote Access', NULL, 0, NULL, NULL, NULL, NULL, 'published', 0, 1),
('[DEMO] Solar & Inverter Backup System (Demonstration)', 'demo-solar-inverter-backup-system', 4,
 'Sample demonstration entry showing how a solar and inverter project will be presented.',
 '<p><strong>Demonstration project.</strong> This is a sample entry used to illustrate how solar and inverter projects will be showcased. It does not represent a real delivered installation.</p>',
 'Solar Panels, Hybrid Inverter, Lithium Battery', NULL, 0, NULL, NULL, NULL, NULL, 'published', 0, 1);

-- --------------------------------------------------------------------------
-- Clearly-labelled DEMONSTRATION blog posts
-- --------------------------------------------------------------------------
INSERT INTO `posts`
(`title`, `slug`, `category_id`, `excerpt`, `content`, `author_id`, `status`, `is_demo`, `published_at`)
VALUES
('[DEMO] Welcome to the AATech Blog', 'demo-welcome-to-the-aatech-blog', 20,
 'A sample article used to demonstrate the blog layout. Replace it with your own news.',
 '<p><strong>Demonstration article.</strong> This post illustrates how blog articles appear on the site. It is sample content and should be replaced with genuine company news.</p><p>Use the admin dashboard to create, edit and publish your own articles.</p>',
 NULL, 'published', 1, NOW()),
('[DEMO] Choosing the Right CCTV System', 'demo-choosing-the-right-cctv-system', 21,
 'A sample article used to demonstrate the blog layout. Replace it with your own insights.',
 '<p><strong>Demonstration article.</strong> This post illustrates how technical articles appear on the site and does not contain advice for a specific deployment.</p>',
 NULL, 'published', 1, NOW());

-- --------------------------------------------------------------------------
-- Static pages
-- --------------------------------------------------------------------------
INSERT INTO `pages` (`slug`, `title`, `content`) VALUES
('privacy-policy', 'Privacy Policy',
 '<h2>1. Introduction</h2><p>AATech Integrated Solutions Ltd ("AATech", "we", "us") respects your privacy and is committed to protecting your personal data. This policy explains how we collect, use and safeguard information when you use our website or contact us.</p><h2>2. Information We Collect</h2><p>We may collect your name, email address, phone number, company and the details you provide through our enquiry and quotation forms.</p><h2>3. How We Use Your Information</h2><p>We use your information to respond to enquiries, prepare quotations, deliver our services and improve our website. We do not sell your personal data.</p><h2>4. Data Security</h2><p>We apply reasonable technical and organisational measures to protect your information. Enquiry and administrator data is stored securely with hashed credentials and controlled access.</p><h2>5. Cookies</h2><p>Our website may use essential cookies to operate correctly, including session and cross-site request forgery protection cookies.</p><h2>6. Your Rights</h2><p>You may request access to, correction of, or deletion of your personal data by contacting us at aatechsolutionltd@gmail.com.</p><h2>7. Contact</h2><p>AATech Integrated Solutions Ltd, No. 10, Amadi Kurti Road, Rimi, Katsina State, Nigeria. Email: aatechsolutionltd@gmail.com. Phone: +2348101014911.</p>'),
('terms-and-conditions', 'Terms and Conditions',
 '<h2>1. Acceptance of Terms</h2><p>By accessing this website you agree to these Terms and Conditions. If you do not agree, please discontinue use of the site.</p><h2>2. Services</h2><p>AATech Integrated Solutions Ltd provides technology services including software development, networking, CCTV, solar and inverter installation, IT support, drone and AI solutions. Information on this website is provided for general guidance and does not constitute a binding offer.</p><h2>3. Quotations</h2><p>Quotations and project scopes are provided following consultation and may be subject to survey, availability of materials and site conditions.</p><h2>4. Intellectual Property</h2><p>All content, branding and source code on this website are the property of AATech Integrated Solutions Ltd unless otherwise stated. The website source code is released under the MIT licence.</p><h2>5. Limitation of Liability</h2><p>To the extent permitted by law, AATech shall not be liable for indirect or consequential losses arising from use of this website.</p><h2>6. Governing Law</h2><p>These terms are governed by the laws of the Federal Republic of Nigeria.</p><h2>7. Contact</h2><p>Email: aatechsolutionltd@gmail.com. Phone: +2348101014911.</p>')
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`);
