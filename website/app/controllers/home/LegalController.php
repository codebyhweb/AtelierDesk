<?php
namespace app\controllers\home;

class LegalController extends PublicPageController
{
    public function privacy()
    {
        return $this->renderPublicPage('/privacy');
    }

    public function terms()
    {
        return $this->renderPublicPage('/terms');
    }

    public function cookies()
    {
        return $this->renderPublicPage('/cookies');
    }
}
