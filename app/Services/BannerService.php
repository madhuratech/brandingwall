<?php

namespace App\Services;

use App\Models\Zone;
use App\Models\Banner;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class BannerService
{
    public function getDisplayBanner($currentUrl)
    {
        $userLocation = $this->getUserLocation();

        // Only get active banners
        $banners = Banner::where('status', 1)->get();

        $isFlashSalePage = request()->is('emart_flash_sale') || request()->is('flashsales*');
        $isBrandPage     = request()->is('brandflashsale/*') || request()->is('brand-profile*') || request()->has('company_id');

        $eligibleBanners = $banners->filter(function($banner) use ($userLocation, $isFlashSalePage, $isBrandPage) {
            if ($banner->type === 'locationwise') {
                // Show locationwise banners on brand pages OR flash sale page when location is selected
                return ($isBrandPage || $isFlashSalePage) && $this->isInLocation($banner, $userLocation);
            }
            // Pagewise banners show on specific pages
            return request()->is('emart_flash_sale') || request()->is('scorecard') || request()->is('points_table');
        });

        // On flash sale page: prefer locationwise banners when location is selected
        if ($isFlashSalePage && !empty($userLocation)) {
            $locationBanners = $eligibleBanners->where('type', 'locationwise');
            if ($locationBanners->isNotEmpty()) {
                return $locationBanners->random()->recordDisplay();
            }
        }

        return $eligibleBanners->isNotEmpty()
            ? $eligibleBanners->random()->recordDisplay()
            : null;
    }

    protected function isFlashSalePage($url)
    {
        $path = ltrim(parse_url($url, PHP_URL_PATH) ?? $url, '/');
        return $path === 'emart_flash_sale';
    }
    
    protected function isPagewiseUrl($url)
    {
        // Extract path from full URL
        $path = parse_url($url, PHP_URL_PATH);        
        $pagewiseUrls = [
            'emart_flash_sale',
            'scorecard', 
            'points_table'
        ];
        
        return in_array($path, $pagewiseUrls);
    }
    
    protected function isBrandsFlashsalePage($url)
    {
        $patterns = [
            '/^brandflashsale\/\d+$/',              // brandflashsale/123
            '/^brand-profile$/',                     // brand-profile?company_id=123
            // Add more patterns here as needed
            // '/^new-pattern\/\d+$/',               // Example for future addition
        ];
        
        $path = parse_url($url, PHP_URL_PATH);
        $query = parse_url($url, PHP_URL_QUERY);
        $normalizedPath = ltrim($path, '/');
        
        // Check path patterns
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $normalizedPath)) {
                return true;
            }
        }
        
        // Special case for query string pattern
        if ($normalizedPath === 'brand-profile') {
            return preg_match('/^company_id=\d+$/', $query);
        }
        
        return false;
    }
    
    protected function isInLocation($banner, $userLocation)
    {
        if (empty($userLocation)) {
            Log::debug('No user location available');
            return false;
        }

        $bannerLocations = $this->getBannerLocationsAsArray($banner);
        
        if (in_array('All Location', $bannerLocations)) {
            return true;
        }
        
        // Match by zone_id (UUID)
        if (in_array($userLocation, $bannerLocations)) {
            return true;
        }

        // Backward compatibility: match by zone name
        $zone = Zone::where('zone_id', $userLocation)->first();
        if ($zone && in_array($zone->zone_name, $bannerLocations)) {
            return true;
        }
        
        return false;
    }

    protected function getBannerLocationsAsArray($banner)
    {
        if (is_array($banner->locations)) {
            return $banner->locations;
        }
        
        if (is_string($banner->locations)) {
            try {
                $decoded = json_decode($banner->locations, true);
                return is_array($decoded) ? $decoded : [];
            } catch (\Exception $e) {
                Log::error("Error decoding banner locations: " . $e->getMessage());
                return [];
            }
        }
        
        return [];
    }
    
    protected function getUserLocation()
    {   
        return session('zone_id');
    }
}