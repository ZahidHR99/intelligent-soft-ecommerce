<?php

namespace App\Http\Controllers\FrontendController;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ShippingController extends Controller
{
    /**
     * Display the home page.
     *
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        return view('frontend.pages.shipping');
    }

    public function confirm(Request $request){
        return view('frontend.pages.order-success');
    }
}
