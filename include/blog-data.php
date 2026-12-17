<?php
/**
 * Rishaan Techno - Blog data source
 * ------------------------------------------------------------------
 * Add / edit blog posts here. blog-grid.php (listing + pagination)
 * and blog-details.php (single post) are both driven by this file.
 *
 * Content block types:
 *   ['p', 'paragraph text']
 *   ['h', 'sub heading']
 *   ['list', ['point 1', 'point 2']]
 *   ['quote', 'quote text', 'Author name']
 */

if (!defined('BLOG_PER_PAGE')) {
    define('BLOG_PER_PAGE', 6);
}

$blog_posts = [
    [
        'id' => 1,
        'slug' => 'importance-of-cyber-security-services-from-it-experts',
        'title' => 'The Importance of Cyber Security Services from IT Experts',
        'category' => 'Cyber Security',
        'date' => '2025-06-15',
        'author' => 'Admin',
        'comments' => 3,
        'tags' => ['Cyber Security', 'Risk Management', 'Compliance'],
        'excerpt' => 'Cyber threats are growing in scale and sophistication. Here is why a dedicated security partner is now a business necessity.',
        'content' => [
            ['p', 'Every organisation that stores customer data, processes payments or relies on connected systems is a potential target. Attacks such as ransomware, phishing and credential theft no longer focus only on large enterprises; small and mid-sized businesses are targeted precisely because their defences are often thinner. A single incident can mean lost revenue, regulatory penalties and long-term damage to customer trust.'],
            ['h', 'Why in-house tools alone are not enough'],
            ['p', 'Off-the-shelf antivirus and a firewall are a starting point, not a strategy. Modern attackers move laterally across networks, exploit unpatched software and abuse legitimate credentials. Defending against this requires continuous monitoring, threat intelligence and specialists who handle incidents every day.'],
            ['quote', 'Security is not a product you install once. It is a process of identifying risk, reducing it and proving that it stays reduced.', 'Rishaan Techno Security Team'],
            ['h', 'What professional cyber security services include'],
            ['list', ['Vulnerability assessment and penetration testing to find weaknesses before attackers do', '24/7 monitoring and incident response with clear escalation paths', 'Endpoint, network and cloud security hardening', 'Security awareness training so employees become a line of defence', 'Policy, audit and compliance support for standards such as ISO 27001 and GDPR']],
            ['p', 'Working with an experienced IT partner turns security from a recurring worry into a managed, measurable function. You gain visibility into your real risk, a tested response plan and the confidence to focus on growth.'],
        ],
    ],
    [
        'id' => 2,
        'slug' => 'how-emerging-technologies-are-reshaping-business',
        'title' => 'How Emerging Technologies Are Reshaping Business',
        'category' => 'Technology Trends',
        'date' => '2025-06-12',
        'author' => 'Admin',
        'comments' => 5,
        'tags' => ['Innovation', 'AI', 'Digital Strategy'],
        'excerpt' => 'From AI and IoT to extended reality, emerging technologies are redefining how companies compete, operate and serve customers.',
        'content' => [
            ['p', 'Technologies that were experimental a few years ago are now practical tools. Artificial intelligence, the Internet of Things, edge computing and immersive experiences are changing how products are designed, how supply chains run and how customers are served.'],
            ['h', 'Where the impact is greatest'],
            ['list', ['Operations: predictive maintenance and automation reduce downtime and cost', 'Customer experience: personalised recommendations and 24/7 intelligent support', 'Decision making: real-time analytics replace slow, manual reporting', 'Product design: simulation and virtual prototyping shorten development cycles']],
            ['p', 'The businesses that benefit most are not those that adopt every new tool, but those that connect technology to a clear business problem. Start with a measurable goal, such as reducing order-processing time by 30%, and choose technology that serves it.'],
            ['quote', 'The question is no longer whether to adopt emerging technology, but how to adopt it responsibly and profitably.', 'Rishaan Techno Strategy Team'],
            ['h', 'A practical way to begin'],
            ['p', 'Run a small pilot, measure the result, and scale only what works. Pair the pilot with training for your team and a plan for data security. This approach limits risk while building internal confidence and capability.'],
        ],
    ],
    [
        'id' => 3,
        'slug' => 'how-custom-software-development-changes-the-game',
        'title' => 'How Custom Software Development Changes the Game',
        'category' => 'Software Development',
        'date' => '2025-06-09',
        'author' => 'Admin',
        'comments' => 4,
        'tags' => ['Custom Software', 'Scalability', 'Automation'],
        'excerpt' => 'Off-the-shelf software forces you to adapt your process. Custom software adapts to you, and gives you a lasting competitive edge.',
        'content' => [
            ['p', 'Packaged software is built for the average business. When your workflows, customers or regulations are unique, you end up paying for features you never use while working around the ones you need. Custom software reverses that relationship: the system is designed around the way you actually work.'],
            ['h', 'Key advantages of custom-built solutions'],
            ['list', ['Fit: every module maps to a real process in your organisation', 'Scalability: architecture grows with users, data and new locations', 'Integration: connects cleanly with your existing ERP, CRM and payment tools', 'Ownership: no per-seat licence surprises or vendor lock-in', 'Security: controls designed for your specific risk profile']],
            ['quote', 'Good software removes friction. Great software removes entire steps from the way a company works.', 'Rishaan Techno Engineering Team'],
            ['h', 'How a successful project runs'],
            ['p', 'It begins with discovery workshops to define goals and priorities, followed by a prototype that stakeholders can test early. Development then proceeds in short iterations so feedback is incorporated continuously, and a structured QA and deployment process ensures a stable launch. Post-launch support keeps the product healthy as your needs evolve.'],
        ],
    ],
    [
        'id' => 4,
        'slug' => 'value-of-it-consulting-for-growing-businesses',
        'title' => 'The Value of IT Consulting for Growing Businesses',
        'category' => 'IT Consulting',
        'date' => '2025-06-05',
        'author' => 'Admin',
        'comments' => 2,
        'tags' => ['IT Consulting', 'Strategy', 'Budgeting'],
        'excerpt' => 'Technology decisions made early shape cost and agility for years. An experienced IT consultant helps you make them well.',
        'content' => [
            ['p', 'As a company grows, its technology needs become more complex. New offices, more users, compliance requirements and customer expectations all place demands on systems that were originally set up for a much smaller operation. IT consulting provides the outside perspective and expertise needed to navigate this stage.'],
            ['h', 'What a consultant brings to the table'],
            ['list', ['An unbiased assessment of your current infrastructure, applications and risks', 'A technology roadmap aligned with business goals and budget', 'Vendor selection support so you choose tools on merit, not marketing', 'Governance, documentation and process improvements', 'Access to specialist skills without the cost of a full-time hire']],
            ['p', 'Consultants also help avoid expensive mistakes. A poorly chosen platform, an under-sized network or a missing backup strategy can cost far more to fix later than to design correctly now.'],
            ['quote', 'The cheapest technology decision is the one you get right the first time.', 'Rishaan Techno Consulting Team'],
            ['p', 'Whether you need a one-time audit or an ongoing advisory partnership, the goal is the same: technology that supports growth instead of limiting it.'],
        ],
    ],
    [
        'id' => 5,
        'slug' => 'cloud-migration-a-practical-guide-for-business-leaders',
        'title' => 'Cloud Migration: A Practical Guide for Business Leaders',
        'category' => 'Cloud Solutions',
        'date' => '2025-06-02',
        'author' => 'Admin',
        'comments' => 6,
        'tags' => ['Cloud', 'Migration', 'DevOps'],
        'excerpt' => 'Moving to the cloud can cut costs and boost agility, but only with a clear plan. Learn the steps that keep migrations on track.',
        'content' => [
            ['p', 'Cloud platforms offer flexibility, resilience and pay-as-you-use economics. Yet many migrations stall or overspend because they begin with tools rather than a plan. A successful migration is a business project supported by technology, not the other way around.'],
            ['h', 'Five steps to a smooth migration'],
            ['list', ['Assess: inventory applications, dependencies and data volumes', 'Decide: choose the right strategy for each workload (rehost, refactor or replace)', 'Design: plan security, networking, identity and cost controls from day one', 'Migrate: move in phases, starting with low-risk workloads', 'Optimise: monitor usage, right-size resources and automate operations']],
            ['quote', 'Lift-and-shift gets you into the cloud. Optimisation is what makes it worth being there.', 'Rishaan Techno Cloud Team'],
            ['h', 'Common pitfalls to avoid'],
            ['p', 'The most frequent issues are unmanaged cloud spending, weak access controls and skipping staff training. Setting budgets and alerts, enforcing least-privilege access and investing in team skills prevents most of them.'],
        ],
    ],
    [
        'id' => 6,
        'slug' => 'ai-and-machine-learning-practical-use-cases-for-business',
        'title' => 'AI and Machine Learning: Practical Use Cases for Business',
        'category' => 'AI & Automation',
        'date' => '2025-05-28',
        'author' => 'Admin',
        'comments' => 7,
        'tags' => ['AI', 'Machine Learning', 'Automation'],
        'excerpt' => 'AI delivers real value when applied to focused problems. Explore the use cases that are paying off for businesses today.',
        'content' => [
            ['p', 'Artificial intelligence is no longer limited to research labs. Machine learning models now power fraud detection, demand forecasting, document processing and customer support in companies of every size. The key to success is selecting problems where data is available and the outcome is measurable.'],
            ['h', 'High-value applications'],
            ['list', ['Forecasting: predict demand, inventory needs and cash flow with greater accuracy', 'Automation: extract data from invoices, forms and emails without manual entry', 'Customer service: chatbots that resolve routine queries and hand off complex ones', 'Quality control: detect defects or anomalies in real time', 'Personalisation: tailor offers and content to individual customers']],
            ['quote', 'AI works best when it assists people, taking over repetitive work so teams can focus on judgement and creativity.', 'Rishaan Techno AI Team'],
            ['h', 'Before you start'],
            ['p', 'Audit the quality of your data, define success metrics and plan for ongoing monitoring. Models degrade as conditions change, so maintenance is as important as the initial build.'],
        ],
    ],
    [
        'id' => 7,
        'slug' => 'modern-web-development-trends-that-matter-in-2025',
        'title' => 'Modern Web Development Trends That Matter in 2025',
        'category' => 'Web Development',
        'date' => '2025-05-24',
        'author' => 'Admin',
        'comments' => 3,
        'tags' => ['Web Development', 'Performance', 'SEO'],
        'excerpt' => 'Speed, accessibility and security now define a successful website. These are the web development practices worth investing in.',
        'content' => [
            ['p', 'Your website is often the first interaction a customer has with your brand. Users expect pages to load quickly, work on any device and protect their data. Search engines reward the same qualities, so technical quality and business results are closely linked.'],
            ['h', 'Trends shaping modern websites'],
            ['list', ['Performance first: optimised images, lazy loading and efficient code for fast load times', 'Mobile-first design: layouts built for small screens, then enhanced for larger ones', 'Accessibility: inclusive design that meets WCAG guidelines', 'Progressive web apps: app-like speed and offline capability in the browser', 'API-driven architecture: flexible back ends that serve web, mobile and partners']],
            ['quote', 'A fast, accessible website is not a luxury. It is the baseline for earning attention and trust online.', 'Rishaan Techno Web Team'],
            ['h', 'Security is part of development'],
            ['p', 'Input validation, HTTPS everywhere, secure authentication and regular dependency updates should be built into the development process, not added at the end.'],
        ],
    ],
    [
        'id' => 8,
        'slug' => 'data-analytics-turning-business-data-into-decisions',
        'title' => 'Data Analytics: Turning Business Data into Better Decisions',
        'category' => 'Data & Analytics',
        'date' => '2025-05-20',
        'author' => 'Admin',
        'comments' => 4,
        'tags' => ['Analytics', 'Business Intelligence', 'Data'],
        'excerpt' => 'Most companies collect more data than they use. Learn how analytics turns raw numbers into clear, confident decisions.',
        'content' => [
            ['p', 'Sales records, website activity, support tickets and machine logs all contain insights, but only when they are organised and analysed. Data analytics bridges the gap between collecting information and acting on it.'],
            ['h', 'Building an analytics foundation'],
            ['list', ['Define the questions: start with decisions you need to make, not with dashboards', 'Consolidate sources: bring scattered data into a single, trusted warehouse', 'Ensure quality: clean, validate and document your data', 'Visualise: use dashboards that show the right metrics to the right people', 'Act and review: tie insights to actions and measure the results']],
            ['quote', 'Data does not create value by existing. It creates value when someone makes a better decision because of it.', 'Rishaan Techno Data Team'],
            ['p', 'Even simple reporting, such as tracking customer retention or delivery times weekly, can reveal opportunities that were invisible before. Advanced techniques like forecasting and segmentation can then build on that base.'],
        ],
    ],
    [
        'id' => 9,
        'slug' => 'digital-transformation-roadmap-for-small-and-mid-sized-businesses',
        'title' => 'A Digital Transformation Roadmap for Small and Mid-Sized Businesses',
        'category' => 'Digital Transformation',
        'date' => '2025-05-16',
        'author' => 'Admin',
        'comments' => 5,
        'tags' => ['Digital Transformation', 'Strategy', 'SMB'],
        'excerpt' => 'Digital transformation is a journey, not a single project. This roadmap helps smaller businesses move forward with confidence.',
        'content' => [
            ['p', 'Digital transformation means using technology to improve how a business operates and delivers value. For small and mid-sized companies, it does not require a huge budget; it requires focus, sequencing and the right partners.'],
            ['h', 'A phased approach'],
            ['list', ['Phase 1, Foundation: secure infrastructure, reliable connectivity, cloud email and backups', 'Phase 2, Efficiency: automate repetitive workflows and replace spreadsheets with proper systems', 'Phase 3, Insight: unify data and introduce reporting and analytics', 'Phase 4, Innovation: launch new digital products, services or customer channels']],
            ['quote', 'Transformation succeeds when people adopt the change. Technology is only half the work.', 'Rishaan Techno Advisory Team'],
            ['h', 'Do not forget people'],
            ['p', 'Involve employees early, communicate the benefits clearly and provide training. Teams that understand why a change is happening are far more likely to use new tools effectively.'],
        ],
    ],
    [
        'id' => 10,
        'slug' => 'ui-ux-design-principles-that-improve-conversions',
        'title' => 'UI/UX Design Principles That Improve Conversions',
        'category' => 'UI/UX Design',
        'date' => '2025-05-12',
        'author' => 'Admin',
        'comments' => 2,
        'tags' => ['UI/UX', 'Design', 'Conversion'],
        'excerpt' => 'Great design guides users effortlessly toward their goals. These principles make products easier to use and more profitable.',
        'content' => [
            ['p', 'Good user experience design is not about decoration. It is about understanding what users are trying to achieve and removing every obstacle between them and that goal. Businesses that invest in UX see higher conversion, lower support costs and better retention.'],
            ['h', 'Core principles'],
            ['list', ['Clarity: every screen has one primary action that is obvious', 'Consistency: patterns, colours and language behave the same everywhere', 'Feedback: the interface confirms every action and explains every error', 'Simplicity: remove fields, steps and options that do not add value', 'Accessibility: sufficient contrast, readable type and keyboard support']],
            ['quote', 'If users have to think about how to use your product, the design still has work to do.', 'Rishaan Techno Design Team'],
            ['h', 'Test with real users'],
            ['p', 'Assumptions are the biggest risk in design. Short usability tests with five to eight representative users reveal most major problems and give your team evidence to prioritise improvements.'],
        ],
    ],
    [
        'id' => 11,
        'slug' => 'agile-software-delivery-how-iterative-development-reduces-risk',
        'title' => 'Agile Software Delivery: How Iterative Development Reduces Risk',
        'category' => 'Software Development',
        'date' => '2025-05-08',
        'author' => 'Admin',
        'comments' => 3,
        'tags' => ['Agile', 'Project Management', 'Delivery'],
        'excerpt' => 'Delivering software in small, tested increments keeps projects on budget, on schedule and aligned with what users actually need.',
        'content' => [
            ['p', 'Large software projects have historically failed because requirements change while teams work for months without feedback. Agile delivery addresses this by building in short cycles, typically two weeks, each producing a working, reviewable increment.'],
            ['h', 'What agile gives you'],
            ['list', ['Early visibility: you see real progress every sprint, not just status reports', 'Flexibility: priorities can change without derailing the whole project', 'Quality: continuous testing catches defects while they are cheap to fix', 'Transparency: clear backlogs, estimates and burn-down charts', 'Reduced risk: you can stop, pivot or scale based on evidence']],
            ['quote', 'The best way to predict the future of a software project is to ship something small, learn from it and repeat.', 'Rishaan Techno Delivery Team'],
            ['h', 'Making it work'],
            ['p', 'Agile succeeds with a committed product owner, regular demos and a team empowered to make technical decisions. Combined with automated testing and CI/CD pipelines, it produces faster releases and more reliable software.'],
        ],
    ],
    [
        'id' => 12,
        'slug' => 'managed-it-services-reliable-support-without-the-overhead',
        'title' => 'Managed IT Services: Reliable Support Without the Overhead',
        'category' => 'IT Solutions',
        'date' => '2025-05-03',
        'author' => 'Admin',
        'comments' => 4,
        'tags' => ['Managed Services', 'IT Support', 'Infrastructure'],
        'excerpt' => 'Outsourcing day-to-day IT to a managed service provider gives you predictable costs, proactive support and less downtime.',
        'content' => [
            ['p', 'Downtime, slow systems and unresolved technical issues quietly drain productivity. For many businesses, hiring a full in-house IT department is costly and difficult to scale. Managed IT services offer a more flexible and cost-effective alternative.'],
            ['h', 'What is typically covered'],
            ['list', ['Help desk and remote support with defined response times', 'Proactive monitoring and patch management for servers and devices', 'Backup, disaster recovery and business continuity planning', 'Network, Wi-Fi and cloud administration', 'Regular reporting and technology reviews']],
            ['quote', 'The best IT support is the kind you rarely notice, because problems are fixed before they affect your work.', 'Rishaan Techno Support Team'],
            ['h', 'Benefits you can measure'],
            ['p', 'Clients typically see reduced downtime, predictable monthly costs and faster issue resolution. Just as importantly, your internal team is freed to focus on projects that move the business forward rather than firefighting.'],
        ],
    ],
];

/* ---------------- Helper functions ---------------- */

function blog_sorted_posts(array $posts)
{
    usort($posts, function ($a, $b) {
        $d = strcmp($b['date'], $a['date']);
        return $d !== 0 ? $d : ($b['id'] - $a['id']);
    });
    return $posts;
}

function blog_thumb(array $post)
{
    return 'assets/images/innerpage/blog/posts/thumb-' . sprintf('%02d', $post['id']) . '.jpg';
}

function blog_hero(array $post)
{
    return 'assets/images/innerpage/blog/posts/hero-' . sprintf('%02d', $post['id']) . '.jpg';
}

function blog_url(array $post)
{
    return 'blog-details.php?slug=' . rawurlencode($post['slug']);
}

function blog_date($date)
{
    return date('F j, Y', strtotime($date));
}

function blog_find_by_slug(array $posts, $slug)
{
    foreach ($posts as $p) {
        if ($p['slug'] === $slug) {
            return $p;
        }
    }
    return null;
}

function blog_categories(array $posts)
{
    $out = [];
    foreach ($posts as $p) {
        $out[$p['category']] = ($out[$p['category']] ?? 0) + 1;
    }
    ksort($out);
    return $out;
}

function blog_all_tags(array $posts)
{
    $out = [];
    foreach ($posts as $p) {
        foreach ($p['tags'] as $t) {
            $out[$t] = true;
        }
    }
    $tags = array_keys($out);
    sort($tags);
    return $tags;
}

/**
 * Build a listing URL keeping the active filters (category / tag / search).
 */
function blog_list_url(array $params = [])
{
    $params = array_filter($params, function ($v) {
        return $v !== null && $v !== '' && $v !== 1 && $v !== '1';
    });
    return 'blog-grid.php' . ($params ? '?' . http_build_query($params) : '');
}

function blog_e($s)
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}
