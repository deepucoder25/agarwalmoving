<?php
// Mumbai areas, same format as maharashtra.php: nm = name, lat/lon = area centre, sc = state code.
// Top 15 areas active hain. Baaki comment hain: wapas lane ke liye line uncomment karein.
// Coordinates: cities table (maharashtra.php) where the area was listed; otherwise the Wikipedia/OSM-style
// centre point found on the web (Kandivali, Santacruz, Khar, Dahisar, Kurla, Sion, Govandi, Dadar, Lower Parel, Goregaon).
$cities = array(
		// Western suburbs
		array('nm' => 'Andheri','lat' => '19.11916667','lon' => '72.84694444','sc' => 'MH'),
		array('nm' => 'Bandra','lat' => '19.05444444','lon' => '72.84055556','sc' => 'MH'),
		array('nm' => 'Borivali','lat' => '19.23000000','lon' => '72.86000000','sc' => 'MH'),
		array('nm' => 'Kandivali','lat' => '19.20451100','lon' => '72.83763900','sc' => 'MH'),
		array('nm' => 'Malad','lat' => '19.18611111','lon' => '72.84861111','sc' => 'MH'),
		array('nm' => 'Goregaon','lat' => '19.15500000','lon' => '72.85000000','sc' => 'MH'),
		array('nm' => 'Jogeshwari','lat' => '19.12000000','lon' => '72.85000000','sc' => 'MH'),
		array('nm' => 'Vile Parle','lat' => '19.10000000','lon' => '72.83000000','sc' => 'MH'),
		array('nm' => 'Santacruz','lat' => '19.08166700','lon' => '72.84138900','sc' => 'MH'),
		array('nm' => 'Khar','lat' => '19.07222500','lon' => '72.83023400','sc' => 'MH'),
		array('nm' => 'Dahisar','lat' => '19.25006900','lon' => '72.85934700','sc' => 'MH'),
		// Central and harbour suburbs
		array('nm' => 'Powai','lat' => '19.11640000','lon' => '72.90471000','sc' => 'MH'),
		array('nm' => 'Ghatkopar','lat' => '19.08000000','lon' => '72.91000000','sc' => 'MH'),
		array('nm' => 'Kurla','lat' => '19.07261100','lon' => '72.88450000','sc' => 'MH'),
		array('nm' => 'Chembur','lat' => '19.05871111','lon' => '72.89969444','sc' => 'MH'),
		// 		array('nm' => 'Mulund','lat' => '19.17168056','lon' => '72.95600000','sc' => 'MH'),
		// 		array('nm' => 'Bhandup','lat' => '19.14000000','lon' => '72.93000000','sc' => 'MH'),
		// 		array('nm' => 'Vikhroli','lat' => '19.11000000','lon' => '72.94000000','sc' => 'MH'),
		// 		array('nm' => 'Sion','lat' => '19.04000000','lon' => '72.86000000','sc' => 'MH'),
		// 		array('nm' => 'Wadala','lat' => '19.02163056','lon' => '72.86458889','sc' => 'MH'),
		// 		array('nm' => 'Govandi','lat' => '19.05000000','lon' => '72.90000000','sc' => 'MH'),
		// Island city
		// 		array('nm' => 'Dadar','lat' => '19.02100000','lon' => '72.84100000','sc' => 'MH'),
		// 		array('nm' => 'Matunga','lat' => '19.01798056','lon' => '72.84476389','sc' => 'MH'),
		// 		array('nm' => 'Worli','lat' => '19.00000000','lon' => '72.81500000','sc' => 'MH'),
		// 		array('nm' => 'Lower Parel','lat' => '18.99500000','lon' => '72.83000000','sc' => 'MH'),
		// 		array('nm' => 'Prabhadevi','lat' => '19.01690500','lon' => '72.82864900','sc' => 'MH'),
		// 		array('nm' => 'Mahim','lat' => '19.03500000','lon' => '72.84000000','sc' => 'MH'),
		// 		array('nm' => 'Byculla','lat' => '18.98000000','lon' => '72.83500000','sc' => 'MH'),
		// 		array('nm' => 'Colaba','lat' => '18.91000000','lon' => '72.81000000','sc' => 'MH'),
		// 		array('nm' => 'Malabar Hill','lat' => '18.95000000','lon' => '72.79500000','sc' => 'MH'),
);
