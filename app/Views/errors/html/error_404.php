<?php

// Unmatched routes par koi controller load nahi hota, isliye helpers yahan load karne padte hain.
helper(['url', 'html', 'form']);

// Same layout jo inner pages use karte hain: Header + Navigation + Body + Footer
echo \Modules\Template\Controllers\Template::layout2([
    'title'        => 'Page not found',
    'page'         => '404',
    'robots'       => 'noindex, nofollow',
    'view_file'    => 'Modules\Template\Views\error_404_content',
    'errorMessage' => $message ?? '',
]);
