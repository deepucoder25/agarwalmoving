<?php

namespace Modules\About\Controllers;

use App\Controllers\BaseController;
use Modules\Template\Controllers\Template;

class About extends BaseController
{
    public function index(): string
    {
        $data['title']       = "About Us: Packers and Movers in Navi Mumbai since " . $this->comp['startYear'] . " | " . $this->comp['company3'];
        $data['description'] = $this->comp['company3'] . " has packed and moved homes, offices and vehicles from Navi Mumbai since " . $this->comp['startYear'] . ". How we started and how a move with us works.";
        $data['page']        = 'about';
        $data['module']      = 'about';
        $data['view_file']   = 'Modules\About\Views\about';

        return Template::layout2($data);
    }

    public function choose(): string
    {
        $data['title']       = "Why Choose Us: Written Prices, Insured Moves | " . $this->comp['company3'];
        $data['description'] = "What you get on every move with " . $this->comp['company3'] . ", how to compare moving quotes, and warning signs to watch for when hiring any mover.";
        $data['page']        = 'why-choose-us';
        $data['module']      = 'about';
        $data['view_file']   = 'Modules\About\Views\why_choose_us';

        return Template::layout2($data);
    }

    public function faqs(): string
    {
        $data['title']       = "Packers and Movers FAQs: Price, Insurance, Moving Day | " . $this->comp['company3'];
        $data['description'] = "Answers on moving charges, the free survey, payment, moving day, transit insurance, items we cannot carry, storage, car transport and moving abroad.";
        $data['page']        = 'faqs';
        $data['module']      = 'about';
        $data['view_file']   = 'Modules\About\Views\faqs';

        return Template::layout2($data);
    }

    public function testimonials()
    {
        // Customer feedback lives on the Reviews page (real, approved reviews from the database)
        return redirect()->to(site_url('reviews'), 301);
    }

    public function privacy(): string
    {
        $data['title']       = "Privacy Policy | " . $this->comp['company3'];
        $data['description'] = "How " . $this->comp['company3'] . " handles and protects your personal data during your relocation.";
        $data['page']        = 'privacy';
        $data['module']      = 'about';
        $data['view_file']   = 'Modules\About\Views\privacy';

        return Template::layout2($data);
    }

    public function terms(): string
    {
        $data['title']       = "Terms & Conditions | " . $this->comp['company3'];
        $data['description'] = "The terms and conditions governing our relocation services at " . $this->comp['company3'] . ".";
        $data['page']        = 'terms';
        $data['module']      = 'about';
        $data['view_file']   = 'Modules\About\Views\terms';

        return Template::layout2($data);
    }
}
