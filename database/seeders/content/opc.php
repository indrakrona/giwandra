<?php

/*
 * One-person companies (OPC): Giwandra Capital's view on the trend and its openness to invest.
 * Researched December 2026. Every figure is listed with its source in the "Sources" block.
 * Used by the seeder (fresh installs) and by migration 2026_12_22_000200_one_person_companies.
 */

$b = fn (string $type, array $data) => ['type' => $type, 'data' => $data];

$stats = [
    ['figure' => '36%', 'label' => 'of new US startups in 2025 had a single founder, up from 31% in 2024 (Carta)'],
    ['figure' => '63%', 'label' => 'of companies formed on Stripe Atlas in Q2 2026 were solo-founded, a record'],
    ['figure' => '16M+', 'label' => 'one-person limited companies in China by mid-2025, 27% of all firms'],
    ['figure' => 'Rp50.000', 'label' => 'government fee to register a PT Perorangan online in Indonesia'],
];

return [
    'title' => 'One-person companies',
    'seo_title' => 'One-person companies: our view and our openness to invest',
    'seo_description' => 'Why Giwandra Capital is watching the rise of AI-powered one-person companies, what we look for, the risks we weigh, and how founders can reach us.',

    'blocks' => [
        $b('page_header', [
            'eyebrow' => 'On our radar',
            'title' => 'The one-person company.',
            'lead' => 'AI now lets a single founder build, sell and run what once took a team. We are watching this shift closely, and we are open to backing the best one-person companies in Indonesia.',
        ]),
        $b('intro_stats', [
            'eyebrow' => 'The trend',
            'title' => 'Fewer founders. Bigger ambitions.',
            'body' => 'Across the world, more companies start with one founder, and governments are building for it. In China, one-person companies have become an explicit policy goal. In Indonesia, the PT Perorangan already lets a single founder register a limited company online.',
            'stats' => $stats,
        ]),
        $b('story', [
            'eyebrow' => 'Why now',
            'title' => 'Four reasons the model works today.',
            'items' => [
                ['title' => 'AI does real work', 'text' => 'Models now write code, draft campaigns, answer customers and keep the books. One founder can direct the output of a team, and the best solo founders are about twice as likely to be building AI-native companies.'],
                ['title' => 'Starting costs have collapsed', 'text' => 'Cloud, payments and AI tools are paid by use. On Stripe Atlas, 20% of new startups charge their first customer within 30 days of forming, up from 8% in 2020.'],
                ['title' => 'Markets are global from day one', 'text' => 'Top-decile solo founders earn about half of their revenue outside their home country. A company of one in Jakarta can sell to the region from its first month.'],
                ['title' => 'Indonesia has the structure', 'text' => 'A PT Perorangan lets one Indonesian citizen form a limited company online, without a notary, for micro and small businesses. The legal path from side project to company is short.'],
            ],
            'background' => 'raised',
        ]),
        $b('split_list', [
            'eyebrow' => 'What we look for',
            'title' => 'The one-person companies we want to meet.',
            'body' => 'We are not looking for freelancers with a logo. We are looking for companies that happen to have one founder.',
            'style' => 'stack',
            'items' => [
                ['title' => 'AI-native operations', 'text' => 'AI is how the company runs, from building to selling to support, not only a feature it sells.'],
                ['title' => 'Customers who pay', 'text' => 'Evidence that people pay, and keep paying. Early retention matters more to us than a polished deck.'],
                ['title' => 'A sharp niche', 'text' => 'A problem the founder understands better than anyone, in a market a larger team would overlook.'],
                ['title' => 'Revenue that travels', 'text' => 'A product that can sell across Indonesia and beyond, ideally with recurring revenue.'],
                ['title' => 'A founder who wants a partner', 'text' => 'Someone ready for a board, a second shareholder and shared ambitions, not only a cheque.'],
            ],
            'background' => 'light',
        ]),
        $b('features', [
            'eyebrow' => 'How we can help',
            'title' => 'A company of one, with a group behind it.',
            'lead' => 'The hardest part of running a company alone is everything outside the product. That is where our group of companies comes in.',
            'columns' => 4,
            'background' => 'navy',
            'items' => [
                ['icon' => 'capital', 'title' => 'Capital', 'text' => 'Investment sized to the stage, with room to follow on as the company grows.'],
                ['icon' => 'growth', 'title' => 'Go-to-market', 'text' => 'Marketing, content and campaigns from Krona, and introductions to the clients across our portfolio.'],
                ['icon' => 'strategy', 'title' => 'AI depth', 'text' => 'Access to Impact ThinkLab for AI strategy, training and the tools that make a small team go further.'],
                ['icon' => 'institution', 'title' => 'Structure and governance', 'text' => 'Help moving from a PT Perorangan to a company ready for investors, with sound books and a real board.'],
            ],
        ]),
        $b('split_list', [
            'eyebrow' => 'Clear-eyed',
            'title' => 'The risks we weigh.',
            'body' => 'One-person companies are promising, not proven. These are the questions we ask before we invest.',
            'style' => 'table',
            'items' => [
                ['title' => 'Key-person risk', 'text' => 'Everything rests on one person\'s health, focus and judgement. We look for founders who build systems, not heroics.'],
                ['title' => 'Harder fundraising', 'text' => 'Carta finds solo founders are less likely to raise venture capital than teams. A partner who understands the model matters more.'],
                ['title' => 'Growth ceilings', 'text' => 'Stripe\'s data shows multi-founder startups tend to pull ahead over time, though the gap narrows among the best bootstrapped solo founders.'],
                ['title' => 'Legal structure', 'text' => 'A PT Perorangan has a single shareholder by law, so taking on an investor means converting it into a regular PT first.'],
            ],
            'background' => 'light',
        ]),
        $b('faq', [
            'eyebrow' => 'For founders',
            'title' => 'Questions we expect.',
            'items' => [
                ['question' => 'Are you investing in one-person companies now?', 'answer' => 'We are open to conversations with founders who run, or plan to run, a company of one. Every investment is decided case by case, and nothing on this page is an offer of funding.'],
                ['question' => 'Does my company have to be a PT Perorangan?', 'answer' => 'No. We meet founders whatever their structure, including those not yet incorporated. If we invest, the company will need a structure that can take a second shareholder, usually a regular PT, and we can help with that step.'],
                ['question' => 'Can a one-person company have staff?', 'answer' => 'Yes. We use the term for companies built and led by one founder who relies on AI and partners rather than a large team. A few contractors or a small crew is fine.'],
                ['question' => 'What should I send you?', 'answer' => 'A short note on what you sell, who pays for it, your revenue so far and what you would do with a partner. Use the contact form and mention "one-person company".'],
            ],
            'background' => 'raised',
        ]),
        $b('rich_text', [
            'eyebrow' => 'Sources',
            'title' => 'Where our numbers come from.',
            'width' => 'narrow',
            'content' => '<ul>'
                .'<li>Carta, <a href="https://carta.com/data/founder-ownership-2026/" rel="noopener">Founder Ownership Report 2026</a> and <a href="https://carta.com/data/solo-founders-report" rel="noopener">Solo Founders Report 2025</a>: share of new startups with a solo founder; solo founders and venture funding.</li>'
                .'<li>Stripe, <a href="https://stripe.com/blog/top-solo-founder-traits" rel="noopener">Solo founding is at an all-time high</a> (2026): 63% of Atlas C corps solo-founded in Q2 2026; traits of top-decile solo founders; solo versus multi-founder performance.</li>'
                .'<li>Stripe, <a href="https://stripe.com/blog/stripe-atlas-startups-in-2025-year-in-review" rel="noopener">Stripe Atlas startups in 2025: Year in review</a>: time to first paying customer.</li>'
                .'<li>China Daily, <a href="https://www.chinadaily.com.cn/a/202605/06/WS69fa9a65a310d6866eb47064.html" rel="noopener">One-person companies rise in popularity, gain policy support</a> (May 2026), and Shenzhen Government Online, <a href="https://www.sz.gov.cn/en_szgov/news/infocus/aisz/news/content/post_12605902.html" rel="noopener">SZ boosts support for AI solo ventures</a> (January 2026).</li>'
                .'<li>Indonesia: Peraturan Menteri Hukum No. 49 Tahun 2025 on registering limited companies, including the PT Perorangan; registration fee as published by the Ministry of Law\'s AHU service.</li>'
                .'</ul><p>Figures were checked in December 2026. This page shares our view of a market trend; it is not investment advice or an offer to invest.</p>',
        ]),
        $b('cta', [
            'title' => 'Running a company of one?',
            'text' => 'Tell us what you are building and who pays for it. We read every message.',
            'button_label' => 'Start a conversation',
            'button_url' => '/contact',
        ]),
    ],

    // Home page section, inserted before "Insights".
    'home' => $b('spotlight', [
        'eyebrow' => 'On our radar',
        'title' => 'The rise of the one‑person company.',
        'body' => 'AI now lets one founder do what once took a team. More than a third of new US startups have a single founder, and China counts over 16 million one-person companies. We are watching this closely, and we are open to backing the best of them in Indonesia.',
        'stats' => array_slice($stats, 0, 3),
        'note' => 'Sources: Carta, Stripe, China Daily.',
        'primary_label' => 'Read our view',
        'primary_url' => '/one-person-companies',
        'secondary_label' => 'Pitch your company',
        'secondary_url' => '/contact',
    ]),
];
