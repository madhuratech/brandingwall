<?php

namespace App\DataTables\Admin;

use App\Models\Transaction;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;
use App\Exports\DtExport;

class TransactionDataTable extends DataTable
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
            ->addColumn(
                'checkbox', function ($model) {
                    return view('admin.datatables.status-checkbox', ['name' => 'transaction_id', 'value' => $model->transaction_id]);
                }
            )
            ->addIndexColumn(
            )
            ->setRowId(
                function ($model) {
                return $model->transaction_id;
            }
            )
            ->addColumn(
                'status', function ($model) {
                return transactionStatus($model->status);
            }
            )

            ->addColumn(
                'action', function ($model) {
                return view('admin.datatables.action', ['hideDelete' => true, 'hideEdit' => true, 'id' => $model->transaction_id, 'route' => 'transaction'])->render();
            }
            )
            ->rawColumns(
                ['action']
            );
    }

    /**
     * Get query source of dataTable.
     *
     * @param \App\Models\Admin/TransactionDataTable $model
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function query(Transaction $model): QueryBuilder
    {
        return $model->newQuery()
            ->select(
                'transactions.*',
                'users.name'
            )
            ->join(
                'users',
                'transactions.user_id',
                '=',
                'users.id'
            )
            ->when(
                request()->user_id, function ($query) {
                    return $query->where('users.user_id', request()->user_id);
                }
            );
    }

    /**
     * Optional method if you want to use html builder.
     *
     * @return \Yajra\DataTables\Html\Builder
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId(
                'admin-transactiondatatable-table'
            )
            ->columns(
                $this->getColumns()
            )
            ->minifiedAjax(
            )
            ->dom(
                'Bfrtip'
            )
            ->orderBy(
                1,
                'desc'
            )
            ->buttons(
                // Button::make('create'),
                // Button::make('export'),
                // Button::make('print'),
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
                ->title(
                    view('admin.datatables.status-checkbox', ['name' => 'article_id', 'value' => 'all', 'id' => 'dt_select_all'])
                ),
            Column::computed('DT_RowIndex')
                ->name(
                    'id'
                )
                ->sortable(
                    false
                )
                ->addClass(
                    'nk-tb-col'
                )
                ->title(
                    'S.No'
                ),
            Column::make('users.name')->data('name')->title('User name'),
            Column::make('package_name'),
            Column::make('amount_paid'),
            Column::make('validity_days'),
            Column::make('post_count')->title('No of Post'),
            Column::make('reference_id'),
            Column::make('paid_datetime'),
            Column::make('status'),
            Column::computed('action')
                ->exportable(
                    false
                )
                ->printable(
                    false
                )
                ->width(
                    100
                )
                ->addClass(
                    'text-center'
                ),
        ];
    }

    /**
     * Get filename for export.
     *
     * @return string
     */
    protected function filename(): string
    {
        return 'Admin-Transaction_' . date('YmdHis');
    }

// protected function getBuilderParameters()
// {
//     return getBuilderParameters();
// }
}