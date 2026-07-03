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
use App\Models\Zone;

class ZoneDataTable extends DataTable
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
            return view('admin.datatables.status-checkbox', ['name' => 'zone_id', 'value' => $model->zone_id]);
        })
            ->addIndexColumn()
            ->setRowId(function ($model) {
            return $model->city_id;
        })
            ->addColumn('status', function ($model) {
            return statusLable($model->status);
        })
            ->editColumn('dealer_name', function ($model) {
            return $model->dealer_name ? $model->dealer_name : '';
        })
            ->addColumn('action', function ($model) {
            return view('admin.datatables.action', ['hideDelete' => true, 'id' => $model->zone_id, 'route' => 'zone']);
        });
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\Admin/ZoneDataTable $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(Zone $model): QueryBuilder
    {
        return $model->newQuery()
            ->select('zones.zone_id', 'zones.zone_name', 'zones.pincode', 'zones.created_at', 'zones.status', 'countries.country_name', 'states.state_name', 'cities.city_name')
            ->join('cities', 'zones.city_id', '=', 'cities.id')
            ->join('states', 'cities.state_id', '=', 'states.id')
            ->join('countries', 'cities.country_id', '=', 'countries.id');
    }

    /**
     * Optional method if you want to use html builder.
     *
     * @return \Yajra\DataTables\Html\Builder
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('admin-Zonedatatable-table')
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
            ->title(view('admin.datatables.status-checkbox', ['name' => 'zone_id', 'value' => 'all', 'id' => 'dt_select_all']))
            ->exportable(false)
            ->printable(false)
            ->searchable(false)
            ->sortable(false),
            Column::computed('DT_RowIndex')
            ->name('id')
            ->sortable(false)
            ->title('S.No'),
            Column::make('zone_name'),
            Column::make('pincode'),
            Column::make('city_name')->name('cities.city_name'),
            Column::make('state_name')->name('states.state_name'),
            Column::make('country_name')->name('countries.country_name'),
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
        return 'Admin-zone_' . date('YmdHis');
    }

// protected function getBuilderParameters()
// {
//     return getBuilderParameters();
// }
}
