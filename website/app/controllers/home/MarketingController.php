<?php
namespace app\controllers\home;

use app\services\PublicSeo;

class MarketingController extends PublicPageController
{
    public function index()
    {
        return $this->renderPublicPage('/');
    }

    public function features()
    {
        return $this->renderPublicPage('/features');
    }

    public function pricing()
    {
        return $this->renderPublicPage('/pricing');
    }

    public function stories()
    {
        return $this->renderPublicPage('/stories');
    }

    public function integrations()
    {
        return $this->renderPublicPage('/integrations');
    }

    public function changelog()
    {
        return $this->renderPublicPage('/changelog');
    }

    public function about()
    {
        return $this->renderPublicPage('/about');
    }

    public function careers()
    {
        return $this->renderPublicPage('/careers');
    }

    public function contact()
    {
        return $this->renderPublicPage('/contact');
    }

    public function robots(): string
    {
        header('Content-Type: text/plain; charset=UTF-8');
        return PublicSeo::robotsTxt();
    }

    public function sitemap(): string
    {
        header('Content-Type: application/xml; charset=UTF-8');
        return PublicSeo::sitemapXml();
    }
}
