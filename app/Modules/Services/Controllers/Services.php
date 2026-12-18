<?php

namespace Modules\Services\Controllers;

use App\Controllers\BaseController;
use Modules\Template\Controllers\Template;
use Modules\Services\Models\ServiceModel;

class Services extends BaseController
{
    public function index(): string
    {
        $serviceModel = new ServiceModel();

        $data['title']       = "Packers and Movers Services in Navi Mumbai & Mumbai | " . $this->comp['company3'];
        $data['description'] = "Home relocation, domestic & international moving, office & corporate shifting, car transport, cargo, luggage delivery and storage from " . $this->comp['company3'] . ".";
        $data['page']        = 'services';
        $data['module']      = 'services';
        $data['view_file']   = 'Modules\Services\Views\services';
        $data['services']    = $serviceModel->getAll();

        return Template::layout2($data);
    }

    public function detail(string $slug): string
    {
        $serviceModel = new ServiceModel();
        $service = $serviceModel->getBySlug($slug);

        if (!$service) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $seo = $serviceModel->getSeo($service['slug']);
        $data['title']       = ($seo[0] ?? $service['title']) . " | " . $this->comp['company3'];
        $data['description'] = $seo[1] ?? ($service['desc'] . " From " . $this->comp['company3'] . ", Navi Mumbai.");
        $data['page']        = 'services';
        $data['module']      = 'services';
        $data['view_file']   = 'Modules\Services\Views\service_detail';
        $data['service']     = $service;
        $data['allServices'] = $serviceModel->getAll();

        return Template::layout2($data);
    }

    // CI3 method shortcuts
    public function homeShifting(): string
    {
        return $this->detail('home-relocation');
    }

    public function office(): string
    {
        return $this->detail('office-relocation');
    }

    public function bike(): string
    {
        return $this->detail('car-transportation');
    }

    public function car(): string
    {
        return $this->detail('car-transportation');
    }

    public function packingMoving(): string
    {
        return $this->detail('home-relocation');
    }

    public function loadingUnloading(): string
    {
        return $this->detail('home-relocation');
    }

    public function storage(): string
    {
        return $this->detail('warehouse-storage-services');
    }
}
