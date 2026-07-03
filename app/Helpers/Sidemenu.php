<?php

namespace App\Helpers;

use App\Helpers\PermissionHelper;

class Sidemenu {

    public static function addMenu($name, $route = null, $subMenu = [], $options = [])
    {
        $role = auth()->user()->role;

        $permissionHelper = new PermissionHelper;
        $excludeRoute = $permissionHelper->excludeRoute;
        $menu = '';
        $subMenuHtml = '';
        $parentToggleAttr = '';
        $parentActive = '';

        if($route) {
            if(((int)$role->is_admin === 0) && !in_array($route, $excludeRoute) && !$role->hasPermissionTo($route)) {
                return '';
            }
        } else {
            $subMenuPermissionCount = 0;
            if(count($subMenu) > 0) {
                foreach($subMenu as $value) {
                    if(((int)$role->is_admin === 0) && !$role->hasPermissionTo($value['route'])) {
                        $subMenuPermissionCount ++;
                    }
                }
            }
            if(count($subMenu) === $subMenuPermissionCount) { return ''; }
        }


        $currentRouteName = \Request::route()->getName();
        if(self::minimizedRoute($currentRouteName) === self::minimizedRoute($route) ) {
            $parentActive = 'active';
        }

        if(count($subMenu) > 0) {

            $expanded = 'false';
            $subRoutes = self::prepareSubRoutes($subMenu);
            if(in_array(self::minimizedRoute($currentRouteName), $subRoutes)) {
                $parentActive = 'active';
                $expanded = 'true';
            }

            $toggleId = randomString();
            $parentToggleAttr = 'data-toggle="collapse" data-target="#'.$toggleId.'" aria-expanded="'.$expanded.'" aria-controls="'.$toggleId.'"';
            $subMenuHtml =  self::childMenu($subMenu, $toggleId, $options);
        }

        $parentRoute = ($route) ? route($route) : '#';
        $menu = '
            <li class="nav-item '.$parentActive.'">
                <a class="nav-link collapsed" href="'.$parentRoute.'"  '.$parentToggleAttr.'>
                    <i class="'.@$options['icon'].'"></i>
                    <span>'.$name.'</span>
                </a>
                '.$subMenuHtml.'
            </li>';
        return $menu;
    }

    public static function childMenu($menus, $toggleId, $options)
    {
        $role = auth()->user()->role;

        $currentRouteName = \Request::route()->getName();

        $expanded = '';
        $activeClass = '';
        $subRoutes = self::prepareSubRoutes($menus);
        if(in_array( self::minimizedRoute($currentRouteName), $subRoutes)) {
            $activeClass = 'active';
            $expanded = 'show';
        }

        $list = '';
        foreach($menus as $value) {

            if($value['route']) {
                if(((int)$role->is_admin === 0) && !$role->hasPermissionTo($value['route'])) {
                    continue;
                }
            }

            $activeAnc = '';
            if(self::minimizedRoute($currentRouteName) === self::minimizedRoute($value['route']) ) {
                $activeAnc = 'active';
            }
            $list .= '<a class="collapse-item '.$activeAnc.'" href="'.route($value['route']).'">'.$value['name'].'</a>';
        }

        $submenu =
        '<div id="'.$toggleId.'" class="collapse '.$expanded.'" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">'.@$options['sub_title'].'</h6>
                '.$list.'
            </div>
        </div>';

        return $submenu;
    }

    public static function prepareSubRoutes($subRoutes)
    {
        $routes = [];
        foreach($subRoutes as $value) {
            $routes[] = self::minimizedRoute($value['route']);
        }
        return $routes;
    }

    public static function minimizedRoute($route)
    {
        $routeParts = explode('.',$route);
        if(count($routeParts) > 2) {
            return $routeParts[0].".".$routeParts[1];
        }
        return $route;
    }
}
