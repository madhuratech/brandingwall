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
use App\Models\User;

class SupplierDataTable extends DataTable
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
            return view('admin.datatables.status-checkbox', ['name' => 'user_id', 'value' => $model->user_id]);
        })
            ->addIndexColumn()            
            ->setRowId(function($model) {
                return $model->user_id;
            })
            ->addColumn('status', function ($model) {
                return statusLable($model->status);
            })
            ->addColumn('action', function($model) {
                $actions = view('admin.datatables.action', ['hideDelete' => false, 'id' => $model->user_id, 'route' => 'supplier'])->render();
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
    public function query(User $model): QueryBuilder
    {
        return $model->newQuery()
        ->select('suppliers.company_name', 'users.*')
        ->join('suppliers', 'suppliers.user_id', '=', 'users.id')
        ->where('users.account_type',3);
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
            Column::make('name')->title('Brand Name'),
            Column::make('email'),
            Column::make('phone_number'),
            Column::make('company_name'),
            Column::make('status'),
            Column::computed('action')
                  ->exportable(false)
                  ->printable(false)
                  ->width(100)
                  ->addClass('text-center'),
        ];
    }

   
}