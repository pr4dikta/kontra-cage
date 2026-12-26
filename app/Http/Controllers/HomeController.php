<?php

namespace App\Http\Controllers;

use App\Services\BrandCatalogService;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(BrandCatalogService $catalog): View
    {
        return view('pages.home', $catalog->getShowcaseData());
    }
}
