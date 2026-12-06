<?php
namespace app\controllers\home;

class ResourcesController extends PublicPageController
{
    public function help()
    {
        return $this->renderPublicPage('/help');
    }

    public function guide()
    {
        return $this->renderPublicPage('/guide');
    }

    public function tutorials()
    {
        return $this->renderPublicPage('/tutorials');
    }

    public function forum()
    {
        return $this->renderPublicPage('/forum');
    }
}
