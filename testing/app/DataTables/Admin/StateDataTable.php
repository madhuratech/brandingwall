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
use App\Models\State;

class StateDataTable extends DataTable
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
            return view('admin.datatables.status-checkbox', ['name' => 'state_id', 'value' => $model->state_id]);
        })
            ->editColumn('dealer_name', function ($model) {
            return $model->dealer_name ? $model->dealer_name : '';
        })
            ->addIndexColumn()
            ->setRowId(function ($model) {
            return $model->state_id;
        })
            ->addColumn('status', function ($model) {
            return statusLable($model->status);
        })
            ->addColumn('action', function ($model) {
                $actions = view('admin.datatables.action', ['hideDelete' => true, 'id' => $model->state_id, 'route' => 'state']);
                $actions .= '<a href="' . route(ADMIN_ROUTE_NAME_PREFIX . '.city.create', ['state_id' => $model->state_id]) . '" class="btn btn-primary btn-circle btn-sm" title="Create District" style="font-weight:bold">
                        <i class="fa fa-road" aria-hidden="true"></i>
                    </a>';
                return $actions;
        });
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\Admin/StateDataTable $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(State $model): QueryBuilder
    {
        return $model->newQuery()
            ->select('states.state_id', 'states.state_name', 'states.created_at', 'states.status', 'countries.country_name')
            ->join('countries', 'states.country_id', '=', 'countries.id');
    }

    /**
     * Optional method if you want to use html builder.
     *
     * @return \Yajra\DataTables\Html\Builder
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('admin-Statedatatable-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->dom('Bfrtip')
            ->orderBy(3, 'asc')
            ->buttons(
            Button::make('create'),
            Button::make('export'),
            Button::make('print'),
            Button::make('reset'),
            Button::make('reload')
        );
    // ->parameters($this->getBuilderParameters());

    }

    /**
     * Get columns.
     *
     * @return array
     */
    protected function getColumns(): array
    {
        return [
            Column::computed('checkbox')
            ->title(view('admin.datatables.status-checkbox', ['name' => 'state_id', 'value' => 'all', 'id' => 'dt_select_all']))
            ->exportable(false)
            ->printable(false)
            ->searchable(false)
            ->sortable(false),
            Column::computed('DT_RowIndex')
            ->name('id')
            ->sortable(false)
            ->title('S.No'),
            Column::make('country_name')->name('countries.country_name'),
            Column::make('state_name'),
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
        return 'Admin-State_' . date('YmdHis');
    }

// protected function getBuilderParameters()
// {
//     return getBuilderParameters();
// }
}
