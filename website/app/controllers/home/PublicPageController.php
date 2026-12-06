<?php

namespace app\controllers\home;

use app\services\PublicSeo;
use core\Controller;

abstract class PublicPageController extends Controller
{
    protected function renderPublicPage(string $path): string
    {
        $page = PublicSeo::page($path);

        return $this->render($page['view'], [
            'title' => $page['title'],
            'description' => $page['description'],
            'canonical' => $page['indexable'] ? PublicSeo::url($path) : null,
            'indexable' => $page['indexable'],
            'structuredData' => PublicSeo::structuredData($path),
        ]);
    }
}