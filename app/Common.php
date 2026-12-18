<?php

/**
 * The goal of this file is to allow developers a location
 * where they can overwrite core procedural functions and
 * replace them with their own. This file is loaded during
 * the bootstrap process and is called during the framework's
 * execution.
 *
 * This can be looked at as a `master helper` file that is
 * loaded early on, and may also contain additional functions
 * that you'd like to use throughout your entire application
 */

if (!function_exists('blog_image_url')) {
    /** Blog image: full URL, admin upload, ya placeholder */
    function blog_image_url(?string $image): string
    {
        if (!empty($image)) {
            if (preg_match('#^https?://#i', $image)) {
                return $image;
            }
            $path = 'assets/uploads/blog/' . basename($image);
            if (is_file(FCPATH . $path)) {
                return base_url($path);
            }
        }

        return base_url('assets/img/placeholder.svg');
    }
}

if (!function_exists('blog_image_sm_url')) {
    /** Mobile copy of a blog image ("name-sm.webp" next to it), or '' if there is none */
    function blog_image_sm_url(?string $image): string
    {
        if (empty($image) || preg_match('#^https?://#i', $image)) {
            return '';
        }
        $path = 'assets/uploads/blog/' . pathinfo(basename($image), PATHINFO_FILENAME) . '-sm.webp';

        return is_file(FCPATH . $path) ? base_url($path) : '';
    }
}

if (!function_exists('city_slug')) {
    /** City name se URL-safe slug: "Ara (Bhojpur)" => "ara-bhojpur" */
    function city_slug(string $name): string
    {
        helper(['url', 'text']);

        return url_title(convert_accented_characters($name), '-', true);
    }
}

if (!function_exists('redirect')) {
    /**
     * Dual CI4/CI3 compatible redirect helper
     *
     * @param string|null $route
     * @return \CodeIgniter\HTTP\RedirectResponse|void
     */
    function redirect(?string $route = null)
    {
        if ($route !== null) {
            if ($route === 'login' || $route === 'app' || strpos($route, 'admin') === 0) {
                $dest = site_url('admin/' . trim($route, '/'));
                header("Location: " . $dest);
                exit;
            }
            return service('redirectresponse')->to($route);
        }

        return service('redirectresponse');
    }
}

