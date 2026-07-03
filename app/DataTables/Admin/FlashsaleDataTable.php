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
use App\Models\FlashSale;

class FlashsaleDataTable extends DataTable
{
    use DtExport;

    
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
               
                $actions = view('admin.datatables.supplier_action', ['hideDelete' => true, 'id' => $model->id, 'route' => 'flashsale'])->render();
                return $actions;
            })
            ->rawColumns(['action']);
    }

    
    public function query(FlashSale $model): QueryBuilder
    {
        return $model->newQuery()->where('created_by','admin');
    }

    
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
            // Column::computed('checkbox')
            // ->title(view('admin.datatables.status-checkbox', ['name' => 'user_id', 'value' => 'all', 'id' => 'dt_select_all'])),
            Column::computed('DT_RowIndex')
                ->name('id')
                ->sortable(false)
                ->addClass('nk-tb-col')
                ->title('S.No'),     
            Column::make('title'),
            Column::make('start_date'),
            Column::make('expiry_date'),
            Column::make('otp'),
            Column::make('usage_limit'),
            Column::make('status'),
            Column::computed('action')
                  ->exportable(false)
                  ->printable(false)
                  ->width(100)
                  ->addClass('text-center'),
        ];
    }

   
}