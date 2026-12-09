<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Partner;
use App\Models\Testimonial;

class AboutController extends Controller
{
    public function index()
    {
        $partners = Partner::active()->ordered()
            ->select('id', 'name', 'logo', 'website_url')
            ->get();

        $testimonials = Testimonial::published()->ordered()
            ->select('id', 'name', 'designation', 'organization', 'quote', 'photo')
            ->get();

        $faqs = Faq::active()->ordered()
            ->select('id', 'question', 'answer', 'category')
            ->get()
            ->groupBy('category');

        return view('pages.about', compact('partners', 'testimonials', 'faqs'));
    }

    public function mission()
    {
        return view('pages.about-mission');
    }
}
