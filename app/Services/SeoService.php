<?php

namespace App\Services;

use Illuminate\Support\Facades\Request;

class SeoService
{
    protected string $siteName = 'OneStall Cargo';
    protected string $corporateName = 'ANYURVA AYURVEDA PRIVATE LIMITED';
    protected string $cin = 'U21003UP2024PTC205462';
    protected string $baseUrl = 'https://onestallcargo.com';
    protected string $defaultImage = 'images/og-preview.jpg';
    protected string $logoUrl = 'images/logo.jpg';

    /**
     * Master route-to-metadata registry for all public routes.
     */
    protected array $routeMeta = [
        'home' => [
            'title' => 'eCommerce Shipping & Logistics in India | OneStall Cargo',
            'description' => 'OneStall Cargo is a technology-driven eCommerce shipping and logistics platform by ANYURVA AYURVEDA PRIVATE LIMITED, powering B2C deliveries, B2B cargo, international freight, and hyperlocal shipping across 29,000+ PIN codes.',
            'keywords' => 'eCommerce Shipping India, eCommerce Logistics Platform, B2C Parcel Delivery, B2B Cargo Services India, International Freight, Hyperlocal Shipping, OneStall Cargo',
            'type' => 'website',
            'priority' => 1.0,
            'changefreq' => 'daily',
        ],
        'services' => [
            'title' => 'eCommerce Shipping & Cargo Logistics Services in India | OneStall Cargo',
            'description' => 'Explore end-to-end logistics solutions from OneStall Cargo: B2C eCommerce delivery, B2B bulk cargo, international freight, hyperlocal shipping, and regional hub fulfillment across India.',
            'keywords' => 'eCommerce Shipping Services India, B2B Cargo Logistics, Express Parcel Delivery, Domestic Freight Transport, Warehousing & Hub Fulfillment',
            'type' => 'website',
            'priority' => 0.9,
            'changefreq' => 'weekly',
        ],
        'solutions.b2c' => [
            'title' => 'B2C eCommerce Shipping & Parcel Delivery in India | OneStall Cargo',
            'description' => 'Scale your online brand with OneStall Cargo B2C eCommerce shipping. Deliver across 29,000+ PIN codes in India with automated NDR management, RTO reduction, and 1-2 day COD remittance.',
            'keywords' => 'B2C eCommerce Shipping India, Express Parcel Delivery, D2C Fulfillment, Doorstep Delivery Network, Fast COD Remittance',
            'type' => 'service',
            'priority' => 0.9,
            'changefreq' => 'weekly',
        ],
        'solutions.b2b' => [
            'title' => 'B2B Cargo Services & Bulk Freight Transport | OneStall Cargo',
            'description' => 'Streamline heavy freight with trusted B2B cargo services in India. Reliable LTL and FTL logistics, commercial freight rates, and 100% transit insurance.',
            'keywords' => 'B2B Cargo Services, Bulk Shipping Services, Heavy Freight Delivery India, LTL and FTL Logistics, Commercial Freight Transport',
            'type' => 'service',
            'priority' => 0.9,
            'changefreq' => 'weekly',
        ],
        'solutions.international' => [
            'title' => 'International Shipping & Air Freight from India | OneStall Cargo',
            'description' => 'Ship parcels worldwide to 220+ countries with OneStall Cargo international logistics. Automated customs clearance, door-to-door tracking, and competitive air freight rates.',
            'keywords' => 'International Shipping India, Cross-Border Logistics India, Export Freight Service, Global Air Cargo, Customs Clearance Logistics',
            'type' => 'service',
            'priority' => 0.9,
            'changefreq' => 'weekly',
        ],
        'solutions.quick' => [
            'title' => 'Same-Day & Hyperlocal Delivery Solutions | OneStall Cargo',
            'description' => 'Fast same-day shipping and hyperlocal 2-hour deliveries in major Indian cities. Live GPS tracking, instant rider dispatch, and on-demand city logistics.',
            'keywords' => 'Same Day Delivery India, Hyperlocal Delivery Service, 2-Hour Local Dispatch, On-Demand City Logistics',
            'type' => 'service',
            'priority' => 0.8,
            'changefreq' => 'weekly',
        ],
        'solutions.ecommerce' => [
            'title' => 'E-Commerce Shipping Solutions & Store Integrations | OneStall Cargo',
            'description' => 'All-in-one eCommerce shipping solutions in India. Integrate Shopify, WooCommerce, Magento, and custom stores to automate AWB generation, smart dispatch, and NDR tracking.',
            'keywords' => 'E-commerce Shipping Solutions, eCommerce Logistics Platform India, Shopify Shipping Integration, WooCommerce Logistics, Automated Order Fulfillment',
            'type' => 'service',
            'priority' => 0.9,
            'changefreq' => 'weekly',
        ],
        'franchise' => [
            'title' => 'Courier Franchise in India | High ROI Logistics Partner | OneStall',
            'description' => 'Start a profitable courier franchise in India with OneStall Cargo. Own exclusive district delivery rights, earn 35-45% profit margins, and access complete tech support.',
            'keywords' => 'Courier Franchise in India, Logistics Hub Franchise, Courier Booking Counter Franchise, High ROI Franchise Opportunity, District Hub Partner',
            'type' => 'business.business',
            'priority' => 0.9,
            'changefreq' => 'weekly',
        ],
        'corporate' => [
            'title' => 'Business Logistics Solutions & Enterprise Cargo | OneStall Cargo',
            'description' => 'Scalable business logistics solutions for corporate enterprises. Custom SLA contracts, dedicated freight trucks, ERP integration, and 15-30 day credit billing.',
            'keywords' => 'Business Logistics Solutions, Enterprise Supply Chain, Corporate Courier Contracts, Credit Billing Shipping, Dedicated Freight Fleet',
            'type' => 'service',
            'priority' => 0.8,
            'changefreq' => 'monthly',
        ],
        'developers' => [
            'title' => 'Logistics API Integration & Shipping APIs | OneStall Cargo',
            'description' => 'Developer-first logistics API integration for e-commerce platforms. Instant rate comparison, AWB generation, live tracking webhooks, and sandbox testing keys.',
            'keywords' => 'Logistics API Integration, Shipping API India, Courier Booking API, Tracking Webhook API, Automated AWB Generation API',
            'type' => 'website',
            'priority' => 0.8,
            'changefreq' => 'monthly',
        ],
        'docs' => [
            'title' => 'Shipping & Courier REST API Documentation | OneStall Cargo',
            'description' => 'Comprehensive developer documentation for OneStall Cargo RESTful APIs. Endpoints for rate calculation, order booking, manifest creation, and webhook event payloads.',
            'keywords' => 'Logistics API Documentation, REST API Logistics, Courier Webhooks Guide, Shipping Integration Docs, Postman Collection',
            'type' => 'article',
            'priority' => 0.8,
            'changefreq' => 'monthly',
        ],
        'pricing' => [
            'title' => 'Shipping Rate Calculator | Domestic & B2B Cargo Pricing | OneStall Cargo',
            'description' => 'Calculate B2C parcel, B2B cargo, and express shipping rates in seconds on OneStall Cargo. Transparent zone-based pricing across 29,000+ Indian PIN codes with zero hidden fees.',
            'keywords' => 'Shipping Rate Calculator India, eCommerce Shipping Rates, B2B Freight Charges, Domestic Parcel Pricing, OneStall Cargo Rates',
            'type' => 'website',
            'priority' => 0.8,
            'changefreq' => 'weekly',
        ],
        'track' => [
            'title' => 'Track Shipment Online | Live Parcel & Cargo Tracking | OneStall Cargo',
            'description' => 'Track your OneStall Cargo shipment in real time across India. Enter your AWB or Shipment ID to get instant milestone updates, transit status, and delivery details.',
            'keywords' => 'Live Shipment Tracking India, Track Consignment AWB, Real Time Parcel Tracking, Track Order Online, OneStall Cargo Tracking',
            'type' => 'website',
            'priority' => 0.8,
            'changefreq' => 'always',
        ],
        'partners' => [
            'title' => 'Logistics & Transport Fleet Network | OneStall Cargo',
            'description' => 'Join India\'s growing logistics and transport fleet network with OneStall Cargo. Connect your commercial fleet or regional hub for daily dispatch loads and automated weekly payouts.',
            'keywords' => 'Logistics Fleet Network, Transport Fleet Partnership, Regional Hub Partner India, OneStall Cargo Network',
            'type' => 'website',
            'priority' => 0.7,
            'changefreq' => 'monthly',
        ],
        'about' => [
            'title' => 'About OneStall Cargo | Technology-Driven eCommerce Logistics Platform',
            'description' => 'Learn about OneStall Cargo (operated by ANYURVA AYURVEDA PRIVATE LIMITED), empowering online sellers, D2C brands, and enterprises with B2C, B2B cargo, international, and hyperlocal shipping across 29,000+ PIN codes.',
            'keywords' => 'About OneStall Cargo, eCommerce Shipping Platform India, Tech-Driven Logistics Infrastructure, Anyurva Ayurveda Private Limited',
            'type' => 'website',
            'priority' => 0.7,
            'changefreq' => 'monthly',
        ],
        'faq' => [
            'title' => 'Shipping & Logistics FAQs | OneStall Cargo Help Center',
            'description' => 'Answers to frequently asked questions about OneStall Cargo shipping rates, COD remittance cycles, doorstep pickup, NDR resolution, and franchise hub setup.',
            'keywords' => 'eCommerce Shipping FAQs India, Logistics Queries, COD Remittance Process, NDR Management FAQs, OneStall Cargo Help',
            'type' => 'website',
            'priority' => 0.7,
            'changefreq' => 'weekly',
        ],
        'help' => [
            'title' => 'Help Center & Shipper Support | OneStall Cargo',
            'description' => 'Access shipper onboarding guides, troubleshooting articles, and dedicated logistics support for seamless order fulfillment and delivery operations.',
            'keywords' => 'Seller Logistics Support, Onboarding Shipping Guide, Shipment Dispute Support, Weight Verification Help, OneStall Support',
            'type' => 'website',
            'priority' => 0.6,
            'changefreq' => 'monthly',
        ],
        'contact' => [
            'title' => 'Contact OneStall Cargo | eCommerce Shipping & Logistics Support India',
            'description' => 'Contact OneStall Cargo for business inquiries, franchise hubs, enterprise cargo rates, or support. Registered office in Lucknow, UP & nationwide operational hubs.',
            'keywords' => 'OneStall Cargo Contact, Logistics Company Office India, eCommerce Shipping Support, Enterprise Cargo Contact, Lucknow HQ',
            'type' => 'website',
            'priority' => 0.7,
            'changefreq' => 'monthly',
        ],
        'platform.evidence' => [
            'title' => 'Video Evidence & Fraud Protection | OneStall Cargo Platform',
            'description' => 'Eliminate fake customer claims and weight disputes with timestamped packaging video evidence and automated hub handover recordings.',
            'keywords' => 'Anti-Fraud Logistics Platform, Packaging Video Evidence, Damage Protection, Weight Dispute Proof, Fraud Prevention Shipping',
            'type' => 'service',
            'priority' => 0.7,
            'changefreq' => 'monthly',
        ],
        'platform.ndr' => [
            'title' => 'Automated NDR Management | Lower E-Commerce RTO | OneStall Cargo',
            'description' => 'Reduce RTO losses with automated Non-Delivery Report (NDR) workflows, WhatsApp/IVR buyer confirmations, and real-time delivery exception resolution.',
            'keywords' => 'Automated NDR Management, RTO Reduction System, Undelivered Shipment Management, Customer Reattempt Logistics, IVR NDR Verification',
            'type' => 'service',
            'priority' => 0.7,
            'changefreq' => 'monthly',
        ],
        'platform.rto' => [
            'title' => 'RTO Management & Reverse Logistics | OneStall Cargo Platform',
            'description' => 'Manage return-to-origin shipments with complete tracking, automated reverse pick-ups, QC inspection verification, and instant inventory restocking.',
            'keywords' => 'Reverse Logistics India, RTO Tracking, Return Shipping Management, Undelivered Parcel Reconciliation, E-Commerce Returns',
            'type' => 'service',
            'priority' => 0.7,
            'changefreq' => 'monthly',
        ],
        'platform.cod' => [
            'title' => 'Fast COD Remittance & Early Settlement | OneStall Cargo Platform',
            'description' => 'Maintain continuous working capital with OneStall Cargo\'s 1-2 day express COD remittance and transparent daily settlement reconciliation.',
            'keywords' => 'Fast COD Remittance India, Early COD Payout, Cash on Delivery Remittance Cycle, E-Commerce Cash Flow, Daily COD Reconciliation',
            'type' => 'service',
            'priority' => 0.7,
            'changefreq' => 'monthly',
        ],
        'platform.tracking' => [
            'title' => 'Real-Time Shipment Live Tracking | OneStall Cargo Platform',
            'description' => 'Provide customers with branded tracking pages, instant WhatsApp/SMS milestone notifications, and real-time delivery visibility across India.',
            'keywords' => 'Real-Time Shipment Tracking, Live Parcel Tracking, Branded Tracking Page, SMS Delivery Alerts, Consignment Milestones',
            'type' => 'service',
            'priority' => 0.7,
            'changefreq' => 'monthly',
        ],
        'platform.awb' => [
            'title' => 'Automated AWB Generation & Bulk Shipping Labels | OneStall Cargo',
            'description' => 'Generate compliant thermal barcode labels, invoices, and AWB slips in bulk in a single click on the OneStall Cargo platform.',
            'keywords' => 'Automated AWB Generation, Shipping Label Generator, Thermal Barcode Print, Bulk AWB Printing, Standardized Shipping Slips',
            'type' => 'service',
            'priority' => 0.7,
            'changefreq' => 'monthly',
        ],
        'privacy' => [
            'title' => 'Privacy Policy | OneStall Cargo Logistics',
            'description' => 'Official privacy policy of OneStall Cargo (Anyurva Ayurveda Private Limited). Learn how we protect personal, business, and shipment tracking data.',
            'keywords' => 'OneStall Privacy Policy, Logistics Data Protection, Shipping Information Security',
            'type' => 'website',
            'priority' => 0.3,
            'changefreq' => 'yearly',
        ],
        'terms' => [
            'title' => 'Terms of Service | OneStall Cargo Logistics',
            'description' => 'Official terms of service governing OneStall Cargo courier shipping, freight transport, wallet transactions, and platform usage.',
            'keywords' => 'OneStall Terms of Service, Logistics Terms, Shipping Contract India',
            'type' => 'website',
            'priority' => 0.3,
            'changefreq' => 'yearly',
        ],
        'cookies' => [
            'title' => 'Cookie Policy | OneStall Cargo Logistics',
            'description' => 'Learn how OneStall Cargo uses cookies and tracking technologies to optimize shipping dashboards, analytics, and user experience.',
            'keywords' => 'OneStall Cookie Policy, Website Cookies Logistics',
            'type' => 'website',
            'priority' => 0.3,
            'changefreq' => 'yearly',
        ],
        'blog.index' => [
            'title' => 'Logistics & Shipping Blog | OneStall Cargo Insights',
            'description' => 'Expert logistics guides, courier comparison tips, eCommerce shipping strategies, and cargo management advice from OneStall Cargo.',
            'keywords' => 'Logistics Blog India, Courier Service Guides, E-commerce Shipping Advice, How to Reduce Shipping Costs, B2B Cargo Guides',
            'type' => 'blog',
            'priority' => 0.9,
            'changefreq' => 'daily',
        ],
        'locations.delhi' => [
            'title' => 'Courier & Cargo Service in Delhi NCR | OneStall Central Hub Okhla',
            'description' => 'OneStall Cargo Delhi Central Hub in Okhla provides express B2C parcel delivery, B2B cargo distribution, and same-day pickups across Delhi, Noida, and Gurugram.',
            'keywords' => 'Courier Service in Delhi NCR, Delhi Cargo Hub, Okhla Logistics Center, Courier Service in South Delhi, Express Parcel Delivery Delhi',
            'type' => 'business.business',
            'priority' => 0.8,
            'changefreq' => 'weekly',
        ],
        'locations.lucknow' => [
            'title' => 'Courier & Cargo Services in Lucknow, UP | OneStall Headquarters',
            'description' => 'OneStall Cargo registered office and central Uttar Pradesh distribution hub in Lucknow. Seamless parcel delivery and bulk cargo across 75 UP districts.',
            'keywords' => 'Courier Service in Lucknow UP, Lucknow Logistics Hub, Uttar Pradesh Cargo Transport, Courier Company Lucknow, Registered Office UP',
            'type' => 'business.business',
            'priority' => 0.8,
            'changefreq' => 'weekly',
        ],
        'serviceability' => [
            'title' => 'Check Courier Serviceability & Pincodes | OneStall Cargo',
            'description' => 'Check courier serviceability and COD availability across 29,000+ Indian pincodes. Verify delivery coverage across metro, tier-2, and remote regions.',
            'keywords' => 'Courier Pincode Checker India, Deliverable Pincodes India, Courier Serviceability Search, Cash on Delivery Pincode List, OneStall Pincode Network',
            'type' => 'website',
            'priority' => 0.8,
            'changefreq' => 'weekly',
        ],
    ];

    /**
     * Get the current route's default metadata or fallback.
     */
    public function getCurrentMeta(): array
    {
        $routeName = Request::route() ? Request::route()->getName() : null;
        $path = trim(Request::path(), '/');

        if (!$routeName || $routeName === '' || $path === '') {
            $routeName = 'home';
        }

        if (isset($this->routeMeta[$routeName])) {
            return $this->routeMeta[$routeName];
        }

        // Path fallback mapping
        if (isset($this->routeMeta[$path])) {
            return $this->routeMeta[$path];
        }

        return [
            'title' => 'OneStall Cargo | eCommerce Shipping & Logistics Platform in India',
            'description' => 'OneStall Cargo is a technology-driven eCommerce shipping and logistics platform operated by ANYURVA AYURVEDA PRIVATE LIMITED, serving 29,000+ PIN codes across B2C, B2B cargo, international freight, and hyperlocal shipping.',
            'keywords' => 'eCommerce Shipping India, Logistics Platform India, B2C Delivery, B2B Cargo Services, International Freight',
            'type' => 'website',
            'priority' => 0.5,
            'changefreq' => 'weekly',
        ];
    }

    /**
     * Get normalized absolute canonical URL.
     */
    public function getCanonicalUrl(?string $override = null): string
    {
        if ($override && filter_var($override, FILTER_VALIDATE_URL)) {
            return $override;
        }

        $path = Request::getPathInfo();
        $path = rtrim($path, '/');
        if ($path === '') {
            return $this->baseUrl;
        }

        return $this->baseUrl . $path;
    }

    /**
     * Get robots meta string.
     */
    public function getRobotsDirective(?string $override = null): string
    {
        if ($override) {
            return $override;
        }

        $path = Request::path();

        // Disallow private or transactional utility paths from indexing
        $noIndexPrefixes = [
            'admin', 'seller', 'hub', 'rider', 'api', 'dashboard',
            'login', 'register', 'forgot-password', 'reset-password', 'ndr/resolve'
        ];

        foreach ($noIndexPrefixes as $prefix) {
            if ($path === $prefix || str_starts_with($path, $prefix . '/')) {
                return 'noindex, nofollow';
            }
        }

        return 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
    }

    /**
     * Organization JSON-LD Schema
     */
    public function organizationSchema(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            '@id' => $this->baseUrl . '/#organization',
            'name' => $this->siteName,
            'alternateName' => ['OneStall', 'OneStall Cargo Logistics'],
            'legalName' => $this->corporateName,
            'url' => $this->baseUrl,
            'logo' => [
                '@type' => 'ImageObject',
                'url' => asset($this->logoUrl),
                'width' => 250,
                'height' => 80,
            ],
            'image' => asset($this->defaultImage),
            'slogan' => 'Powering eCommerce. Built for Business Growth & Scale.',
            'description' => 'OneStall Cargo is a technology-driven eCommerce shipping and logistics platform operated by ANYURVA AYURVEDA PRIVATE LIMITED, providing B2C eCommerce deliveries, B2B cargo, international freight, hyperlocal shipping, and regional fulfillment infrastructure across 29,000+ PIN codes in India.',
            'disambiguatingDescription' => 'OneStall Cargo is a full-stack eCommerce shipping and logistics platform operated by ANYURVA AYURVEDA PRIVATE LIMITED with operational hubs, linehaul logistics, B2B freight, and end-to-end delivery management across India.',
            'knowsAbout' => [
                'eCommerce Shipping & Fulfillment',
                'B2C Express Parcel Delivery',
                'B2B Cargo & Heavy Freight Transport',
                'International Air Freight & Cross-Border Logistics',
                'Hyperlocal & Same-Day City Delivery',
                'NDR Management & COD Remittance',
                'Franchise Sorting & Delivery Hubs',
            ],
            'areaServed' => [
                '@type' => 'Country',
                'name' => 'India',
            ],
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name' => 'OneStall Cargo Logistics & Shipping Services',
                'itemListElement' => [
                    ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'B2C eCommerce Shipping', 'url' => $this->baseUrl . '/solutions/b2c-shipping']],
                    ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'B2B Cargo & Bulk Freight', 'url' => $this->baseUrl . '/solutions/b2b-cargo']],
                    ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'International Air Freight', 'url' => $this->baseUrl . '/solutions/international-shipping']],
                    ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => 'Same-Day & Hyperlocal Delivery', 'url' => $this->baseUrl . '/solutions/quick-delivery']],
                ],
            ],
            'foundingDate' => '2024',
            'identifier' => [
                '@type' => 'PropertyValue',
                'propertyID' => 'CIN',
                'value' => $this->cin,
            ],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => '569/153 KHA, Barigawan, KP Road, 32 BN PAC',
                'addressLocality' => 'Lucknow',
                'addressRegion' => 'Uttar Pradesh',
                'postalCode' => '226023',
                'addressCountry' => 'IN',
            ],
            'contactPoint' => [
                [
                    '@type' => 'ContactPoint',
                    'telephone' => setting('site_phone', '+91 73764 90981'),
                    'contactType' => 'customer service',
                    'areaServed' => 'IN',
                    'availableLanguage' => ['English', 'Hindi'],
                ],
                [
                    '@type' => 'ContactPoint',
                    'telephone' => setting('site_phone', '+91 73764 90981'),
                    'contactType' => 'sales',
                    'areaServed' => 'IN',
                    'availableLanguage' => ['English', 'Hindi'],
                ]
            ],
            'sameAs' => array_values(array_filter([
                setting('facebook_url', 'https://www.facebook.com/onestallcargo'),
                setting('twitter_url', 'https://twitter.com/onestallcargo'),
                setting('linkedin_url', 'https://www.linkedin.com/company/onestallcargo'),
                setting('instagram_url', 'https://www.instagram.com/onestallcargo'),
                setting('youtube_url', 'https://www.youtube.com/@onestallcargoindia'),
            ], fn($url) => !empty($url) && $url !== '#'))
        ];
    }

    /**
     * WebSite JSON-LD Schema with SearchAction
     */
    public function websiteSchema(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            '@id' => $this->baseUrl . '/#website',
            'name' => $this->siteName,
            'alternateName' => 'OneStall Cargo Logistics',
            'url' => $this->baseUrl,
            'inLanguage' => 'en-IN',
            'publisher' => [
                '@id' => $this->baseUrl . '/#organization',
            ],
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => [
                    '@type' => 'EntryPoint',
                    'urlTemplate' => $this->baseUrl . '/track?awb_number={search_term_string}',
                ],
                'query-input' => 'required name=search_term_string',
            ]
        ];
    }

    /**
     * WebPage + Speakable JSON-LD Schema for Google AI Overviews, Gemini, and Answer Engines
     */
    public function speakableWebPageSchema(string $name, string $description, string $url, array $cssSelectors = ['h1', 'main p']): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebPage',
            '@id' => $url . '#webpage',
            'url' => $url,
            'name' => $name,
            'description' => $description,
            'inLanguage' => 'en-IN',
            'isPartOf' => [
                '@id' => $this->baseUrl . '/#website',
            ],
            'about' => [
                '@id' => $this->baseUrl . '/#organization',
            ],
            'speakable' => [
                '@type' => 'SpeakableSpecification',
                'cssSelector' => $cssSelectors,
            ],
        ];
    }

    /**
     * BreadcrumbList JSON-LD Schema
     */
    public function breadcrumbSchema(array $items): array
    {
        $list = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => [],
        ];

        // Always prepend Home
        $position = 1;
        $list['itemListElement'][] = [
            '@type' => 'ListItem',
            'position' => $position,
            'name' => 'Home',
            'item' => $this->baseUrl,
        ];

        foreach ($items as $name => $url) {
            $position++;
            $list['itemListElement'][] = [
                '@type' => 'ListItem',
                'position' => $position,
                'name' => $name,
                'item' => str_starts_with($url, 'http') ? $url : $this->baseUrl . '/' . ltrim($url, '/'),
            ];
        }

        return $list;
    }

    /**
     * Service JSON-LD Schema
     */
    public function serviceSchema(array $data): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => $data['name'] ?? 'Logistics & Courier Service',
            'serviceType' => $data['type'] ?? 'Courier & Freight Shipping',
            'provider' => [
                '@type' => 'Organization',
                '@id' => $this->baseUrl . '/#organization',
                'name' => $this->siteName,
                'url' => $this->baseUrl,
            ],
            'areaServed' => [
                '@type' => 'Country',
                'name' => $data['areaServed'] ?? 'India',
            ],
            'description' => $data['description'] ?? 'Express door-to-door courier and freight cargo delivery service across India.',
            'offers' => [
                '@type' => 'Offer',
                'price' => '0',
                'priceCurrency' => 'INR',
                'availability' => 'https://schema.org/InStock',
                'description' => 'Pay-as-you-go commercial shipping rates with zero monthly platform fee.',
            ]
        ];
    }

    /**
     * FAQPage JSON-LD Schema (Compliant with Google guidelines)
     */
    public function faqSchema(iterable $faqs): array
    {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => [],
        ];

        foreach ($faqs as $faq) {
            $q = is_array($faq) ? ($faq['question'] ?? $faq['q'] ?? '') : ($faq->question ?? '');
            $a = is_array($faq) ? ($faq['answer'] ?? $faq['a'] ?? '') : ($faq->answer ?? '');

            if ($q && $a) {
                $schema['mainEntity'][] = [
                    '@type' => 'Question',
                    'name' => strip_tags($q),
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => strip_tags($a),
                    ]
                ];
            }
        }

        return $schema;
    }

    /**
     * Article JSON-LD Schema
     */
    public function articleSchema(array $article): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $article['title'] ?? '',
            'description' => $article['description'] ?? '',
            'image' => isset($article['image']) && $article['image'] ? asset($article['image']) : asset($this->defaultImage),
            'author' => [
                '@type' => 'Person',
                'name' => $article['author'] ?? 'OneStall Editorial Team',
                'jobTitle' => 'Senior Logistics Specialist',
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => $this->siteName,
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => asset($this->logoUrl),
                ],
            ],
            'datePublished' => $article['published_at'] ?? date('c'),
            'dateModified' => $article['updated_at'] ?? date('c'),
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => $article['url'] ?? Request::url(),
            ]
        ];
    }

    /**
     * LocalBusiness JSON-LD Schema for verified operational hubs
     */
    public function localBusinessSchema(array $location): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            'name' => $location['name'] ?? ($this->siteName . ' Hub'),
            'image' => asset($this->defaultImage),
            'telephone' => $location['phone'] ?? setting('site_phone', '+91 73764 90981'),
            'email' => $location['email'] ?? 'support@onestallcargo.com',
            'url' => $location['url'] ?? $this->baseUrl,
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $location['address'] ?? '',
                'addressLocality' => $location['city'] ?? '',
                'addressRegion' => $location['state'] ?? '',
                'postalCode' => $location['pincode'] ?? '',
                'addressCountry' => 'IN',
            ],
            'openingHoursSpecification' => [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
                'opens' => '08:00',
                'closes' => '20:00',
            ],
            'priceRange' => '₹₹',
        ];
    }

    /**
     * Return all sitemap URLs with metadata
     */
    public function getSitemapEntries(): array
    {
        return $this->routeMeta;
    }
}
