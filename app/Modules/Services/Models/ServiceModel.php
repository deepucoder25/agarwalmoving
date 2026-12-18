<?php

namespace Modules\Services\Models;

use CodeIgniter\Model;

/**
 * Single source of truth for all services.
 * Navigation, footer, home page, services page, service detail pages,
 * city pages and the enquiry forms all read from this list.
 */
class ServiceModel extends Model
{
    protected array $services = [
        [
            'slug'     => 'home-relocation',
            'title'    => 'Home Relocation',
            'blurb'    => 'Door-to-door home shifting, packed and moved with care.',
            'short'    => 'Home',
            'icon'     => 'fa-house-chimney',
            'desc'     => 'Complete door-to-door home shifting: careful packing, loading, transport, unloading and unpacking of your household goods.',
            'features' => ['Packing with quality material', 'Furniture dismantling & re-fixing', 'Unloading & unpacking at new home'],
        ],
        [
            'slug'     => 'domestic-shifting',
            'title'    => 'Domestic Shifting',
            'blurb'    => 'City-to-city and state-to-state moves across India.',
            'short'    => 'Domestic',
            'icon'     => 'fa-route',
            'desc'     => 'City-to-city and state-to-state moving across India, with safe road and rail transport and doorstep delivery.',
            'features' => ['Pan-India road & rail transport', 'Door-to-door delivery', 'Updates through the journey'],
        ],
        [
            'slug'     => 'fragile-item-moving',
            'title'    => 'Fragile Item Moving',
            'blurb'    => 'Extra-safe packing for glassware, mirrors and electronics.',
            'short'    => 'Fragile',
            'icon'     => 'fa-wine-glass',
            'desc'     => 'Extra care for glassware, crockery, mirrors, electronics and antiques, with multi-layer wrapping and sturdy boxes.',
            'features' => ['Multi-layer bubble & foam wrap', 'Custom boxes for delicate items', '"Fragile" labelling & careful handling'],
        ],
        [
            'slug'     => 'fine-art-moving',
            'title'    => 'Fine Art Moving',
            'blurb'    => 'Paintings and collectibles, wrapped and crated safely.',
            'short'    => 'Fine Art',
            'icon'     => 'fa-palette',
            'desc'     => 'Paintings, sculptures and collectibles packed with acid-free wrap, corner protection and wooden crating where needed.',
            'features' => ['Acid-free wrapping & corner guards', 'Wooden crating for valuable pieces', 'Handled by experienced packers'],
        ],
        [
            'slug'     => 'office-relocation',
            'title'    => 'Office Relocation',
            'blurb'    => 'Quick office moves with minimal downtime.',
            'short'    => 'Office',
            'icon'     => 'fa-briefcase',
            'desc'     => 'Planned office moves with minimal downtime: workstations, computers, files and furniture packed, labelled and set up.',
            'features' => ['Weekend / after-hours moving', 'IT & computer equipment care', 'Labelled, desk-by-desk setup'],
        ],
        [
            'slug'     => 'corporate-shifting',
            'title'    => 'Corporate Shifting',
            'blurb'    => 'Employee and company relocations, handled end to end.',
            'short'    => 'Corporate',
            'icon'     => 'fa-building',
            'desc'     => 'Employee relocation and large-scale corporate moves handled end to end, with one coordinator for your company.',
            'features' => ['Employee home relocation', 'Dedicated move coordinator', 'Clear billing for companies'],
        ],
        [
            'slug'     => 'car-transportation',
            'title'    => 'Car Transportation',
            'blurb'    => 'Car and bike transport in covered carriers.',
            'short'    => 'Car',
            'icon'     => 'fa-car',
            'desc'     => 'Safe car and bike transport in covered carriers, with an inspection report at pickup and doorstep delivery.',
            'features' => ['Covered car carriers', 'Pickup inspection report', 'Bike transport also available'],
        ],
        [
            'slug'     => 'international-moving-services',
            'title'    => 'International Moving Services',
            'blurb'    => 'Packing, customs and freight for moves abroad.',
            'short'    => 'International',
            'icon'     => 'fa-earth-asia',
            'desc'     => 'Moving abroad made simple: export packing, documentation, customs clearance and air or sea freight to your new country.',
            'features' => ['Export-grade packing', 'Customs & documentation support', 'Air & sea freight options'],
        ],
        [
            'slug'     => 'courier-and-cargo-services',
            'title'    => 'Courier and Cargo Services',
            'blurb'    => 'Parcels and cargo, picked up and delivered safely.',
            'short'    => 'Courier & Cargo',
            'icon'     => 'fa-boxes-stacked',
            'desc'     => 'Send parcels and commercial cargo within India and overseas, picked up from your door and delivered safely.',
            'features' => ['Domestic & international cargo', 'Doorstep pickup', 'Secure packing for shipments'],
        ],
        [
            'slug'     => 'luggage-delivery',
            'title'    => 'Luggage Delivery',
            'blurb'    => 'Send your bags ahead, door to door.',
            'short'    => 'Luggage',
            'icon'     => 'fa-suitcase-rolling',
            'desc'     => 'Send your bags and personal luggage ahead: we pick them up, pack them securely and deliver them to your destination.',
            'features' => ['Students & job relocations', 'Secure luggage packing', 'Doorstep pickup & delivery'],
        ],
        [
            'slug'     => 'warehouse-storage-services',
            'title'    => 'Warehouse Storage Services',
            'blurb'    => 'Safe short and long-term storage for your goods.',
            'short'    => 'Storage',
            'icon'     => 'fa-warehouse',
            'desc'     => 'Short and long-term storage for household goods and business stock, packed and kept safely until you need them.',
            'features' => ['Short & long-term storage', 'Household & commercial goods', 'Packed and inventoried items'],
        ],
    ];

    /**
     * Old URLs from the previous service list, kept working.
     */
    protected array $aliases = [
        'household-moving'       => 'home-relocation',
        'packing-moving'         => 'home-relocation',
        'loading-unloading'      => 'home-relocation',
        'vehicle-transportation' => 'car-transportation',
        'warehouse-storage'      => 'warehouse-storage-services',
    ];

    public function getAll(): array
    {
        return $this->services;
    }

    public function getBySlug(string $slug): ?array
    {
        $slug = $this->aliases[$slug] ?? $slug;

        foreach ($this->services as $service) {
            if ($service['slug'] === $slug) {
                return $service;
            }
        }
        return null;
    }

    /** Service titles only, e.g. for <select> options. */
    public function getTitles(): array
    {
        return array_column($this->services, 'title');
    }
}
