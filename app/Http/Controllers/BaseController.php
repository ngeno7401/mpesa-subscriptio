<?php

namespace App\Http\Controllers;

use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\OpenGraph;

class BaseController extends Controller
{
    protected function setSEO($title, $description, $image = null, $keywords = [])
    {
        SEOMeta::setTitle($title);
        SEOMeta::setDescription($description);
        SEOMeta::setCanonical(url()->current());
        
        if (!empty($keywords)) {
            SEOMeta::addKeyword($keywords);
        }
        
        OpenGraph::setTitle($title);
        OpenGraph::setDescription($description);
        OpenGraph::setUrl(url()->current());
        
        if ($image) {
            OpenGraph::addImage($image);
        }
    }
}