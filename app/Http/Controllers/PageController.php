<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\JourneyEntry;
use App\Models\LifestylePost;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function journey(): View
    {
        return view('pages.journey', [
            'journeyEntries' => JourneyEntry::query()->published()->get(),
        ]);
    }

    public function achievements(): View
    {
        return view('pages.achievements', [
            'achievements' => Achievement::query()->approved()->get(),
        ]);
    }

    public function lifestyle(): View
    {
        return view('pages.lifestyle', [
            'lifestylePosts' => LifestylePost::query()->published()->get(),
        ]);
    }

    public function store(Request $request): View
    {
        return view('pages.store', array_merge(
            HomeController::buildStoreData($request),
            ['storeRouteName' => 'store.index'],
        ));
    }

    public function calculators(): View
    {
        return view('pages.calculators');
    }

    public function coaching(): View
    {
        return view('pages.coaching');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function shippingReturns(): View
    {
        return view('pages.shipping-returns');
    }

    public function privacy(): View
    {
        return view('pages.privacy');
    }

    public function terms(): View
    {
        return view('pages.terms');
    }
}
