<?php

namespace Modules\City\Controllers;

use App\Controllers\BaseController;
use Modules\Template\Controllers\Template;

class City extends BaseController
{
    // Sirf Mumbai aur Maharashtra dikhte hain. Baaki states comment hain: wapas lane ke liye line uncomment karein.
    private $allStates = [
        // ['slug' => 'delhi',           'name' => 'Delhi',           'code' => 'DL', 'cities_count' => '40+'],
        ['slug' => 'mumbai',          'name' => 'Mumbai',          'code' => 'MUM',
         'blurb' => 'House, flat and office shifting across Mumbai: western suburbs, central and harbour line, and the island city.'],
        ['slug' => 'maharashtra',     'name' => 'Maharashtra',     'code' => 'MH',
         'blurb' => 'Moves between Mumbai or Navi Mumbai and other cities in the state, by road, with packing and vehicle transport.',
         // Locations page par inme se pehli 10 box mein dikhti hain (naam data/maharashtra.php jaise hi hon)
         'featured' => ['Navi Mumbai', 'Thane', 'Pune', 'Nashik', 'Nagpur', 'Kalyan', 'Dombivli', 'Panvel', 'Bhiwandi', 'Ulhasnagar',
                        'Ambarnath', 'Badlapur', 'Uran', 'Karjat', 'Khopoli']],
        // ['slug' => 'uttar-pradesh',   'name' => 'Uttar Pradesh',   'code' => 'UP', 'cities_count' => '85+'],
        // ['slug' => 'bihar',           'name' => 'Bihar',           'code' => 'BR', 'cities_count' => '45+'],
        // ['slug' => 'west-bengal',     'name' => 'West Bengal',     'code' => 'WB', 'cities_count' => '40+'],
        // ['slug' => 'gujarat',         'name' => 'Gujarat',         'code' => 'GJ', 'cities_count' => '50+'],
        // ['slug' => 'karnataka',       'name' => 'Karnataka',       'code' => 'KA', 'cities_count' => '45+'],
        // ['slug' => 'tamil-nadu',      'name' => 'Tamil Nadu',      'code' => 'TN', 'cities_count' => '48+'],
        // ['slug' => 'telangana',       'name' => 'Telangana',       'code' => 'TS', 'cities_count' => '35+'],
        // ['slug' => 'rajasthan',       'name' => 'Rajasthan',       'code' => 'RJ', 'cities_count' => '42+'],
        // ['slug' => 'madhya-pradesh',  'name' => 'Madhya Pradesh',  'code' => 'MP', 'cities_count' => '50+'],
        // ['slug' => 'punjab',          'name' => 'Punjab',          'code' => 'PB', 'cities_count' => '32+'],
        // ['slug' => 'haryana',         'name' => 'Haryana',         'code' => 'HR', 'cities_count' => '30+'],
        // ['slug' => 'kerala',          'name' => 'Kerala',          'code' => 'KL', 'cities_count' => '30+'],
        // ['slug' => 'jharkhand',       'name' => 'Jharkhand',       'code' => 'JH', 'cities_count' => '28+'],
        // ['slug' => 'odisha',          'name' => 'Odisha',          'code' => 'OD', 'cities_count' => '30+'],
        // ['slug' => 'chhattisgarh',    'name' => 'Chhattisgarh',    'code' => 'CG', 'cities_count' => '25+'],
        // ['slug' => 'uttarakhand',     'name' => 'Uttarakhand',     'code' => 'UK', 'cities_count' => '22+'],
        // ['slug' => 'assam',           'name' => 'Assam',           'code' => 'AS', 'cities_count' => '24+'],
        // ['slug' => 'goa',             'name' => 'Goa',             'code' => 'GA', 'cities_count' => '15+'],
        // ['slug' => 'jammu-and-kashmir','name'=> 'Jammu and Kashmir','code' => 'JK', 'cities_count' => '18+'],
    ];

    /**
     * State ke cities: Views/data/<state>.php se. Anjaan state par 404.
     */
    private function citiesOf(string $stateSlug): array
    {
        $known    = in_array($stateSlug, array_column($this->allStates, 'slug'), true);
        $dataFile = APPPATH . "Modules/City/Views/data/{$stateSlug}.php";
        $hasFile  = preg_match('/^[a-z-]+$/', $stateSlug) && !in_array($stateSlug, ['cities', 'states'], true) && is_file($dataFile);

        $cities = [];
        if ($hasFile) {
            include $dataFile; // sets $cities array
        }

        if (empty($cities)) {
            if (!$known) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            }
            $name = ucwords(str_replace('-', ' ', $stateSlug));
            foreach (['Central', 'City', 'North', 'South'] as $area) {
                $cities[] = ['nm' => "{$name} {$area}"];
            }
        }

        return $cities;
    }

    /**
     * All States Listing Page (/city or /states)
     */
    public function index(): string
    {
        $data = [
            'page'        => 'city',
            'module'      => 'city',
            'title'       => "Packers and Movers Across India: States and Cities | " . $this->comp['company3'],
            'description' => "Cities and states where " . $this->comp['company3'] . " moves homes, offices and vehicles.",
            'view_file'   => 'Modules\City\Views\states',
            'states'      => array_map(function ($st) {
                $all = array_column($this->citiesOf($st['slug']), 'nm');
                // featured na ho to data file ke saare active naam (Mumbai)
                return $st + ['cities_count' => count($all), 'places' => $st['featured'] ?? $all];
            }, $this->allStates),
        ];

        return Template::layout2($data);
    }

    /**
     * State Cities Listing Page (/city/bihar, /city/delhi, etc.)
     */
    public function state(string $stateSlug): string
    {
        $stateSlug = strtolower(trim($stateSlug));
        $cities    = $this->citiesOf($stateSlug);
        $stateName = ucwords(str_replace('-', ' ', $stateSlug));

        $data = [
            'page'        => 'city',
            'module'      => 'city',
            'title'       => "Packers and Movers in " . $stateName . ": Cities We Cover | " . $this->comp['company3'],
            'description' => "Packers and movers in " . $stateName . ": pick your city to see services and get a quote from " . $this->comp['company3'] . ".",
            'view_file'   => 'Modules\City\Views\city_list',
            'stateSlug'   => $stateSlug,
            'stateName'   => $stateName,
            'cities'      => $cities,
            'allStates'   => $this->allStates,
        ];

        return Template::layout2($data);
    }

    /**
     * Dedicated City Shifting Page (/city/bihar/patna, etc.)
     */
    public function cityDetail(string $stateSlug, string $citySlug): string
    {
        $stateSlug = strtolower(trim($stateSlug));
        $citySlug  = strtolower(trim($citySlug));
        $cities    = $this->citiesOf($stateSlug);
        $stateName = ucwords(str_replace('-', ' ', $stateSlug));

        // Sirf list wale cities ka page bane, baaki 404
        $cityName = null;
        foreach ($cities as $city) {
            if (city_slug($city['nm']) === $citySlug) {
                $cityName = $city['nm'];
                break;
            }
        }
        if ($cityName === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $nearbyCities = array_slice(array_values(array_filter($cities, fn ($c) => $c['nm'] !== $cityName)), 0, 8);

        $data = [
            'page'         => 'city',
            'module'       => 'city',
            'title'        => "Packers and Movers in {$cityName}, {$stateName}: Home & Vehicle Shifting | " . $this->comp['company3'],
            'description'  => "Packers and movers in {$cityName}, {$stateName}. " . $this->comp['company3'] . " handles home shifting and vehicle transport, with a written quote before packing.",
            'view_file'    => 'Modules\City\Views\city_view',
            'stateSlug'    => $stateSlug,
            'citySlug'     => $citySlug,
            'stateName'    => $stateName,
            'cityName'     => $cityName,
            'nearbyCities' => $nearbyCities,
        ];

        // Latest approved customer reviews (section hides if none / DB unavailable)
        try {
            $data['reviews'] = (new \Modules\Reviews\Models\Reviews_mdl())->get_reviews(6);
        } catch (\Throwable $e) {
            log_message('error', 'City reviews: ' . $e->getMessage());
            $data['reviews'] = [];
        }

        return Template::layout2($data);
    }
}
