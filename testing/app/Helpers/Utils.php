<?php


function getBuilderParameters() {
    return [
        'responsive' => true,
        'autoWidth' => false,
        'language' => [
            'search' => "",
            'searchPlaceholder' => "Type in to Search",
            'lengthMenu' => "<span class='d-none d-sm-inline-block'>Show</span><div class='form-control-select'> _MENU_ </div>",
            'info' => "_START_ -_END_ of _TOTAL_",
            'infoEmpty' => "No records found",
            'infoFiltered' => "( Total _MAX_  )",
            'paginate' => [
              "first" => "First",
              "last" => "Last",
              "next" => "Next",
              "previous" => "Prev"
            ]
            ],
        'lengthMenu' => [25, 50, 100, 250, "All"],
        'pageLength' => 25,
        'colReorder' => true,
        'dom' => '<"row justify-between g-2"<"col-7 col-sm-6 text-left"f><"col-5 col-sm-6 text-right"<"datatable-filter"l>>><"datatable-wrap my-3"t><"row align-items-center"<"col-7 col-sm-12 col-md-9"p><"col-5 col-sm-12 col-md-3 text-left text-md-right"i>>',
        'drawCallback' => 'function(e) {
            $("#dataTableBuilder").find("thead tr").addClass("nk-tb-item nk-tb-head");
            $("#dataTableBuilder").find("tfoot").remove();
        }'
    ];
}

function moneyFormat($value, $decialPlaces = 2) {

    $currencySymbol = 'Rs. ';
    $value = decimalPlaces($value, $decialPlaces);
    $value = $currencySymbol."".$value;
    return $value;
}

function decimalPlaces($value, $decialPlaces = 2) {
    return number_format((float)$value, $decialPlaces, '.', '');
}

function statusLable($status) {
    return view('admin.components.status-lable', ['status' => $status]);
}

function gender($gender = null)
{
    $array = [1 => 'Male', 2 => 'Female', 3 => 'Transgender'];
    if($gender) {
        return $array[$gender];
    }
    return $array;
}


function transactionStatus($status = null)
{
    $array = [PACKAGE_PAYMENT_STATUS_PENDING => 'Pending', PACKAGE_PAYMENT_STATUS_APPROVED => 'Approved', PACKAGE_PAYMENT_STATUS_REJECTED => 'Rejected'];
    if($status !== null) {
        return $array[$status];
    }
    return $array;
}

function articleTypes($type = null) {
    $array = [
        1 => 'Brand News',
        2 => 'Announcements',
        3 => 'New Arraivals',
        4 => 'Offers',
        5 => 'Discounts',
        6 => 'Tips',
        7 => 'Updates',
        8 => 'Events',
        9 => 'Jobs',
    ];
    return ($type) ? $array[$type] : $array;
}