<table class="table view_table">
    <thead class="thead-dark">
        <tr>
            <th scope="col">#</th>
            <th scope="col">Attributes</th>
            <th scope="col">Values</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <th scope="row"></th>
            <td>Package Name</td>
            <td>
                {{ $model->package_name }}
            </td>
        </tr>
        <tr>
            <th scope="row"></th>
            <td>Validity (in days)</td>
            <td>{{ $model->validity_days }}</td>
        </tr>
        <tr>
            <th scope="row"></th>
            <td>Post Count</td>
            <td>{{ $model->post_count }}</td>
        </tr>
        <tr>
            <th scope="row"></th>
            <td>Amount</td>
            <td>{{ moneyFormat($model->amount_paid) }}</td>
        </tr>
        <tr>
            <th scope="row"></th>
            <td>Reference ID</td>
            <td>{{ $model->reference_id }}</td>
        </tr>
        <tr>
            <th scope="row"></th>
            <td>From ID</td>
            <td>{{ $model->from_id }}</td>
        </tr>
        <tr>
            <th scope="row"></th>
            <td>Transaction Datetime</td>
            <td>{{ $model->transaction_datetime }}</td>
        </tr>
        <tr>
            <th scope="row"></th>
            <td>Paid DateTime</td>
            <td>{{ $model->paid_datetime }}</td>
        </tr>
        <tr>
            <th scope="row"></th>
            <td>Reference File</td>
            <td>
                <a href="{{ \App\Services\ImageUploadService::resolveUrl($model->transaction_file) }}" target="_blank" download>
                    <img src="{{ \App\Services\ImageUploadService::resolveUrl($model->transaction_file) }}" />
                </a>
            </td>
        </tr>
        <tr>
            <th scope="row"></th>
            <td>Status</td>
            <td>{{ transactionStatus($model->status) }}</td>
        </tr>
    </tbody>
</table>
