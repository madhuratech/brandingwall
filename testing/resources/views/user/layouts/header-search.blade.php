<!--=====================================-->
<!--=      Header Search Start          =-->
<!--=====================================-->
<div id="header-search" class="header-search">
    <button type="button" class="close">×</button>
    {{ Form::open(['route' => 'user.zone-change', 'method' => 'POST', 'id' => 'user-zone-form', 'class' => 'header-search-form']) }}
        {{-- <input type="search" value="" placeholder="Search here..." /> --}}
        <select class="basicAutoSelect" name="zone_id" placeholder="{{ ($currentLocation) ? $currentLocation->zone_name." - ".$currentLocation->city->city_name : 'Type to search...' }}"
            autocomplete="Off"></select>
        <button type="submit" class="search-btn">
            <i class="icofont-location-arrow"></i>
        </button>
    {{ Form::close() }}
</div>
