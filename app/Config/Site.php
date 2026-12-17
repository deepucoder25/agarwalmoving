<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Site extends BaseConfig
{
    /**
     * Single Unified Company Configuration (CI3 $comp format)
     * Ab aapko 2 jagah define karne ki bilkul zaroorat nahi hai.
     * Sirf is EK jagah details change kijiye, pure project (Controller, Views, Header, Footer, Schema) me apply ho jayega!
     */
    public $comp = [
        'company3'      => 'Agarwal International Movers',
        'companydomain' => 'agarwalinternationalmovers.com',
        'phone'         => '+91 8107481397',
        'phonehtml'     => 'href="tel:+918107481397"',
        'mail'          => 'agarwalmovingmumbai@gmail.com',
        'mailhtml'      => 'mailto:agarwalmovingmumbai@gmail.com',
        'replyToMail'   => 'info@agarwalinternationalmovers.com',
        'whatsapp'      => '918107481397',
        'whatsapphtml'  => 'https://wa.me/918107481397',
        'address'       => 'Plot No. 88, Shop No. 2, Kalash CHS Ltd, 50B, Sector 20 B, Airoli, Navi Mumbai, Maharashtra 400708, India',
        'address1'      => 'Plot No. 88, Shop No. 2, Kalash CHS Ltd, 50B, Sector 20 B, Airoli',
        'address2'      => 'Navi Mumbai, Maharashtra 400708, India',
        'addressRegion' => 'Navi Mumbai',
        'postalCode'    => '400708',
        'companystate'  => 'Maharashtra',
        'themeColor'    => '#e0000f',

        'experience'    => '18+',
        'startYear'     => '2007',

        // Schema / Rich Snippets (Google SEO)
        'sku'           => 'PM28957',
        'mpn'           => 'SPM28957',
        'ratingValue'   => '4.9',
        'ratingCount'   => '39850',
        'datePublished' => '2026-08-02',
        'reviewBody'    => 'Best Packing And Moving Company in India.',
        'reviewperson'  => 'Arshad Ali',

        'tagline'       => 'Home, Office, Car & International Moves from Navi Mumbai',
        'workingHours'  => '24x7 Customer Care',
        'facebookhtml'  => 'https://www.facebook.com/agarwal.international.movers.and.packers',
        'twitterhtml'   => '#',
        'instagramhtml' => 'https://www.instagram.com/agarwalinternationalmovers/',
        'linkedinhtml'  => '#',
        'youtubehtml'   => '#',
    ];

    /**
     * Return exact $comp array
     */
    public function getComp(): array
    {
        return $this->comp;
    }

    /**
     * Dynamic getter: agar koi code $site->name ya $site->phone access kare
     * toh wo bhi isi $this->comp array se dynamically return ho jayega.
     */
    public function __get($key)
    {
        if ($key === 'name') {
            return $this->comp['company3'] ?? '';
        }
        if ($key === 'email') {
            return $this->comp['mail'] ?? '';
        }
        return $this->comp[$key] ?? null;
    }

    public function __isset($key)
    {
        if ($key === 'name') {
            return isset($this->comp['company3']);
        }
        if ($key === 'email') {
            return isset($this->comp['mail']);
        }
        return isset($this->comp[$key]);
    }
}
