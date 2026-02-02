<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Artesaos\SEOTools\Facades\SEOMeta;


class SearchController extends Controller
{
    //
    public function index()
{
    SEOMeta::setTitle('nairobi escort | ' . config('app.name'));
    SEOMeta::setDescription('nairobi escort'); 
    
    return view('search.index');
}

}
