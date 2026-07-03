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
use App\Models\LeadCost;

class LeadCostDataTable extends DataTable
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
            return view('admin.datatables.status-checkbox', ['name' => 'user_id', 'value' => $model->id]);
        })
            ->addIndexColumn()            
            ->setRowId(function($model) {
                return $model->user_id;
            })
            ->addColumn('status', function ($model) {
                return statusLable($model->status);
            })
            ->addColumn('action', function($model) {
                $actions = view('admin.lead_cost.action', ['hideDelete' => true, 'id' => $model->id, 'route' => 'lead_cost'])->render();
               
                return $actions;
            })
            ->rawColumns(['action']);
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\Admin/CountryDataTable $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(LeadCost $model): QueryBuilder
    {
        return $model->newQuery();
    }

    /**
     * Optional method if you want to use html builder.
     *
     * @return \Yajra\DataTables\Html\Builder
     */
    public function html(): HtmlBuilder
    {
           
        return $this->builder()
                    ->setTableId('admin-customer_datatable-table')
                    ->columns($this->getColumns())
                    ->minifiedAjax()
                    ->dom('Bfrtip')
                    ->orderBy(1, 'asc')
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
            ->title(view('admin.datatables.status-checkbox', ['name' => 'user_id', 'value' => 'all', 'id' => 'dt_select_all'])),
            Column::computed('DT_RowIndex')
                ->name('id')
                ->sortable(false)
                ->addClass('nk-tb-col')
                ->title('S.No'),     
            Column::make('client_name'),
            Column::make('response_commission_amt'),
            Column::make('transaction_completed_amt'),
            Column::computed('action')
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
        return 'Admin-Package_' . date('YmdHis');
    }    

    // protected function getBuilderParameters()
    // {
    //     return getBuilderParameters();
    // }
}