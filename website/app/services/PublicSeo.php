<?php

namespace app\services;

final class PublicSeo
{
    private const PAGES = [
        '/' => [
            'view' => 'home',
            'title' => 'Fashion Studio Management Software in Nigeria | AtelierDesk',
            'description' => 'AtelierDesk helps Nigerian fashion designers and tailors manage client measurements, garment orders, production deadlines, payments and studio teams.',
            'indexable' => true,
            'software' => true,
        ],
        '/features' => [
            'view' => 'features',
            'title' => 'Fashion Studio Software Features | AtelierDesk',
            'description' => 'Explore tools for client measurements, order tracking, production stages, delivery reminders, payments, inventory and team workflows.',
            'indexable' => true,
            'software' => true,
        ],
        '/pricing' => [
            'view' => 'pricing',
            'title' => 'AtelierDesk Pricing | ₦10,000 per Month',
            'description' => 'AtelierDesk costs ₦10,000 per month for a fashion studio, with all features and team members included. Annual billing includes two months free.',
            'indexable' => true,
            'software' => true,
        ],
        '/stories' => [
            'view' => 'stories',
            'title' => 'Customer Stories | AtelierDesk',
            'description' => 'See how fashion studios organize customer measurements, garment orders, delivery deadlines and payments with AtelierDesk.',
            'indexable' => true,
        ],
        '/integrations' => [
            'view' => 'integrations',
            'title' => 'AtelierDesk Integrations for Fashion Studios',
            'description' => 'Explore how AtelierDesk fits into the tools and workflows fashion studios use to manage clients, orders and business operations.',
            'indexable' => true,
        ],
        '/changelog' => [
            'view' => 'changelog',
            'title' => 'AtelierDesk Product Updates',
            'description' => 'Read the latest product updates and improvements to AtelierDesk fashion studio management tools.',
            'indexable' => true,
        ],
        '/about' => [
            'view' => 'about',
            'title' => 'About AtelierDesk | Software for Fashion Studios',
            'description' => 'Learn about AtelierDesk and its tools for helping fashion designers and tailors organize studio operations.',
            'indexable' => true,
        ],
        '/careers' => [
            'view' => 'careers',
            'title' => 'Careers at AtelierDesk',
            'description' => 'Explore career opportunities and ways to work with the AtelierDesk team.',
            'indexable' => true,
        ],
        '/contact' => [
            'view' => 'contact',
            'title' => 'Contact AtelierDesk',
            'description' => 'Contact AtelierDesk for product questions, onboarding and support for your fashion studio.',
            'indexable' => true,
        ],
        '/help' => [
            'view' => 'help',
            'title' => 'AtelierDesk Help Center',
            'description' => 'Find help and answers about using AtelierDesk to manage a fashion studio.',
            'indexable' => true,
        ],
        '/guide' => [
            'view' => 'guide',
            'title' => 'Fashion Business Guide | AtelierDesk',
            'description' => 'Practical guidance for organizing customers, measurements, garment orders, finances and daily fashion studio work.',
            'indexable' => true,
        ],
        '/tutorials' => [
            'view' => 'tutorials',
            'title' => 'AtelierDesk Video Tutorials',
            'description' => 'Learn how to use AtelierDesk with walkthroughs for common fashion studio workflows.',
            'indexable' => true,
        ],
        '/privacy' => [
            'view' => 'privacy',
            'title' => 'Privacy Policy | AtelierDesk',
            'description' => 'Read how AtelierDesk handles personal information and customer data when you use the service.',
            'indexable' => true,
        ],
        '/terms' => [
            'view' => 'terms',
            'title' => 'Terms of Service | AtelierDesk',
            'description' => 'Review the terms that govern access to and use of the AtelierDesk service.',
            'indexable' => true,
        ],
        '/cookies' => [
            'view' => 'cookies',
            'title' => 'Cookie Policy | AtelierDesk',
            'description' => 'Read how AtelierDesk uses cookies and similar technologies on its website and service.',
            'indexable' => true,
        ],
        '/forum' => [
            'view' => 'forum',
            'title' => 'AtelierDesk Community Forum',
            'description' => 'Visit the AtelierDesk community forum for fashion studio discussions and support.',
            'indexable' => false,
        ],
    ];

    public static function page(string $path): array
    {
        $normalizedPath = self::normalizePath($path);
        if (!isset(self::PAGES[$normalizedPath])) {
            throw new \InvalidArgumentException('Unknown public page.');
        }

        return self::PAGES[$normalizedPath];
    }

    public static function forPath(string $path): array
    {
        $normalizedPath = self::normalizePath($path);
        $page = self::PAGES[$normalizedPath] ?? null;

        if ($page !== null) {
            $page['canonical'] = $page['indexable'] ? self::url($normalizedPath) : null;
            $page['structuredData'] = !empty($page['software']) ? self::structuredData($normalizedPath) : null;
            return $page;
        }

        $title = match (true) {
            in_array($normalizedPath, ['/auth/signin', '/manage/login'], true) => 'Sign In | AtelierDesk',
            $normalizedPath === '/auth/signup' => 'Sign Up | AtelierDesk',
            $normalizedPath === '/auth/verify' => 'Verify Account | AtelierDesk',
            $normalizedPath === '/auth/forget' => 'Forgot Password | AtelierDesk',
            $normalizedPath === '/auth/reset' => 'Reset Password | AtelierDesk',
            in_array($normalizedPath, ['/app', '/app/', '/app/dashboard'], true) => 'Dashboard | AtelierDesk',
            $normalizedPath === '/app/setup' => 'Business Setup | AtelierDesk',
            $normalizedPath === '/app/assistant' => 'AI Assistant | AtelierDesk',
            $normalizedPath === '/app/billing' => 'Billing & Subscriptions | AtelierDesk',
            preg_match('#^/app/billing/receipt/[^/]+$#', $normalizedPath) === 1 => 'Subscription Receipt | AtelierDesk',
            $normalizedPath === '/app/calendar' => 'Calendar | AtelierDesk',
            $normalizedPath === '/app/customers' => 'Customers | AtelierDesk',
            $normalizedPath === '/app/customers/create' => 'New Customer | AtelierDesk',
            preg_match('#^/app/customers/[^/]+$#', $normalizedPath) === 1 => 'Customer Profile | AtelierDesk',
            $normalizedPath === '/app/expenses' => 'Expenses | AtelierDesk',
            $normalizedPath === '/app/inventory' => 'Inventory | AtelierDesk',
            preg_match('#^/app/inventory/[^/]+$#', $normalizedPath) === 1 => 'Inventory Item | AtelierDesk',
            $normalizedPath === '/app/notifications' => 'Notifications | AtelierDesk',
            $normalizedPath === '/app/orders' => 'Orders | AtelierDesk',
            $normalizedPath === '/app/orders/create' => 'New Order | AtelierDesk',
            preg_match('#^/app/orders/[^/]+/receipt/[^/]+$#', $normalizedPath) === 1 => 'Payment Receipt | AtelierDesk',
            preg_match('#^/app/orders/[^/]+$#', $normalizedPath) === 1 => 'Order Details | AtelierDesk',
            $normalizedPath === '/app/payments' => 'Payments | AtelierDesk',
            $normalizedPath === '/app/reports' => 'Reports | AtelierDesk',
            $normalizedPath === '/app/settings' => 'Settings | AtelierDesk',
            $normalizedPath === '/app/settings/security' => 'Security Settings | AtelierDesk',
            $normalizedPath === '/app/staff' => 'Staff | AtelierDesk',
            $normalizedPath === '/app/tasks' => 'Tasks | AtelierDesk',
            in_array($normalizedPath, ['/manage', '/manage/', '/manage/dashboard'], true) => 'Admin Dashboard | AtelierDesk',
            $normalizedPath === '/manage/businesses' => 'Businesses | AtelierDesk Admin',
            $normalizedPath === '/manage/support' => 'Support Tickets | AtelierDesk Admin',
            $normalizedPath === '/manage/announcements' => 'Announcements | AtelierDesk Admin',
            $normalizedPath === '/manage/audit' => 'Audit Logs | AtelierDesk Admin',
            $normalizedPath === '/manage/plans' => 'Manage Plans | AtelierDesk Admin',
            str_starts_with($normalizedPath, '/track') => 'Track Your Order | AtelierDesk',
            default => 'AtelierDesk',
        };

        return [
            'title' => $title,
            'description' => '',
            'indexable' => false,
            'canonical' => null,
            'structuredData' => null,
        ];
    }

    public static function pages(): array
    {
        return self::PAGES;
    }

    public static function isIndexablePath(string $path): bool
    {
        $page = self::PAGES[self::normalizePath($path)] ?? null;
        return $page !== null && $page['indexable'];
    }

    public static function normalizePath(string $path): string
    {
        $parsedPath = parse_url($path, PHP_URL_PATH);
        $normalizedPath = is_string($parsedPath) && $parsedPath !== '' ? $parsedPath : '/';

        return $normalizedPath === '/' ? '/' : rtrim($normalizedPath, '/');
    }

    public static function url(string $path): string
    {
        return self::baseUrl() . ($path === '/' ? '' : $path);
    }

    public static function baseUrl(): string
    {
        $baseUrl = rtrim((string)env('APP_URL', 'https://atelierdesk.hwebtechnologies.com'), '/');
        $scheme = parse_url($baseUrl, PHP_URL_SCHEME);
        $host = parse_url($baseUrl, PHP_URL_HOST);

        if (!in_array($scheme, ['http', 'https'], true) || !$host) {
            return 'https://atelierdesk.hwebtechnologies.com';
        }

        return $baseUrl;
    }

    public static function robotsTxt(): string
    {
        return "User-agent: *\nSitemap: " . self::url('/sitemap.xml') . "\n";
    }

    public static function sitemapXml(): string
    {
        $urls = [];
        foreach (self::PAGES as $path => $page) {
            if (!$page['indexable']) {
                continue;
            }

            $url = htmlspecialchars(self::url($path), ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $urls[] = "  <url><loc>{$url}</loc></url>";
        }

        return "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n"
            . "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n"
            . implode("\n", $urls)
            . "\n</urlset>\n";
    }

    public static function structuredData(string $path): ?array
    {
        $page = self::page($path);
        if (empty($page['software'])) {
            return null;
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'SoftwareApplication',
            'name' => 'AtelierDesk',
            'applicationCategory' => 'BusinessApplication',
            'operatingSystem' => 'Web',
            'url' => self::url($path),
            'description' => $page['description'],
            'offers' => [
                '@type' => 'Offer',
                'url' => self::url('/pricing'),
                'priceSpecification' => [
                    '@type' => 'UnitPriceSpecification',
                    'price' => '10000',
                    'priceCurrency' => 'NGN',
                    'unitText' => 'month',
                ],
            ],
        ];
    }
}