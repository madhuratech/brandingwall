<table class="table">
    <thead class="thead-dark">
        <tr>
            <th scope="col">#</th>
            <th scope="col">Detail</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <th scope="row">Package name</th>
            <td>{{ $model->package_name }}</td>
        </tr>
        <tr>
            <th scope="row">Package Validity</th>
            <td>{{ $model->validity_days }} days</td>
        </tr>
        <tr>
            <th scope="row">Package Post</th>
            <td>{{ $model->post_count }} post</td>
        </tr>
        <tr>
            <th scope="row">Amount Paid</th>
            <td>{{ moneyFormat($model->amount_paid) }}</td>
        </tr>
        <tr>
            <th scope="row">Payment Reference</th>
            <td>{{ $model->reference_id }}</td>
        </tr>
        <tr>
            <th scope="row">From ID</th>
            <td>{{ $model->from_id }}</td>
        </tr>
        <tr>
            <th scope="row">Paid Date & Time</th>
            <td>{{ $model->paid_datetime }}</td>
        </tr>
        @if ($model->transaction_file)
        <tr>
            <th scope="row">Transaction File</th>
            <td>
                <a style="text-align: center" href="{{ \App\Services\ImageUploadService::resolveUrl($model->transaction_file) }}">
                    <i class="icofont-download"></i> Download
                </a>
            </td>
        </tr>
        @endif
        <tr>
            <th scope="row">Status</th>
            <td>{{ transactionStatus($model->status) }}</td>
        </tr>
    </tbody>
</table>
