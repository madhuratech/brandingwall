<?php

namespace App\DataTables\Admin;

use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;
use App\Exports\DtExport;
use App\Models\Town;

class TownDataTable extends DataTable
{
    use DtExport;

    /**
     * Build DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     * @return \Yajra\DataTables\EloquentDataTable
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))

            ->addColumn('checkbox', function ($model) {
            return view('admin.datatables.status-checkbox', ['name' => 'town_id', 'value' => $model->town_id]);
        })
            ->addIndexColumn()
            ->setRowId(function ($model) {
            return $model->town_id;
        })
            ->addColumn('status', function ($model) {
            return statusLable($model->status);
        })
        ->editColumn('dealer_name', function ($model) {
            return $model->dealer_name ? $model->dealer_name : '';
        })
            ->addColumn('action', function ($model) {
            $actions = view('admin.datatables.action', ['hideDelete' => true, 'id' => $model->town_id, 'route' => 'town']);
            $actions .= '<a href="'.route(ADMIN_ROUTE_NAME_PREFIX.'.area.create', ['town_id' => $model->town_id]).'" class="btn btn-primary btn-circle btn-sm" title="Create Town" style="font-weight:bold">
            <i class="fa fa-road" aria-hidden="true"></i>
            </a>
            <a href="' . route(ADMIN_ROUTE_NAME_PREFIX . '.dealer.set-zone', ['zone_type' => ZONE_TYPE_TOWN, 'zone_id' => $model->town_id]) . '" class="btn btn-success btn-circle btn-sm">
                <i class="fas fa-user-circle" aria-hidden="true"></i>
            </a>';
            return $actions;
        });
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\Admin/cityDataTable $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(Town $model): QueryBuilder
    {
        return $model->newQuery()
            ->select('towns.town_id', 'towns.town_name', 'towns.created_at', 'towns.status', 'cities.city_name', 'countries.country_name', 'states.state_name', 'dealers.name as dealer_name')
            ->join('cities', 'towns.city_id', '=', 'cities.id')
            ->join('states', 'cities.state_id', '=', 'states.id')
            ->join('countries', 'cities.country_id', '=', 'countries.id')
            ->leftJoin('dealers', 'towns.dealer_id', '=', 'dealers.id');
    }

    /**
     * Optional method if you want to use html builder.
     *
     * @return \Yajra\DataTables\Html\Builder
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('admin-Towndatatable-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->dom('Bfrtip')
            ->orderBy(3, 'asc')
            ->buttons(
            // Button::make('create'),
            Button::make('export'),
            Button::make('print'),
            Button::make('reset'),
            Button::make('reload'),
        );
    }


    // public function createTownAction()
    // {
    //     return '<a>test</a>';
    // }

    /**
     * Get columns.
     *
     * @return array
     */
    protected function getColumns(): array
    {
        return [
            Column::computed('checkbox')
            ->title(view('admin.datatables.status-checkbox', ['name' => 'town_id', 'value' => 'all', 'id' => 'dt_select_all']))
            ->exportable(false)
            ->printable(false)
            ->searchable(false)
            ->sortable(false),
            Column::computed('DT_RowIndex')
            ->name('id')
            ->sortable(false)
            ->title('S.No'),
            Column::make('town_name'),
            Column::make('city_name')->name('cities.city_name'),
            Column::make('state_name')->name('states.state_name'),
            Column::make('country_name')->name('countries.country_name'),
            Column::make('dealer_name')->name('dealers.name')->title('Dealer Name'),
            Column::make('created_at'),
            Column::make('status'),
            Column::computed('action')
            ->defaultContent('')
            ->exportable(false)
            ->printable(false)
            ->width(100)
            ->addClass('text-center'),
        ];
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename(): string
    {
        return 'Admin-town_' . date('YmdHis');
    }

// protected function getBuilderParameters()
// {
//     return getBuilderParameters();
// }
}
