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
      <td>Name</td>
      <td>
        {{ $model->package_name }}
      </td>
    </tr>
    <tr>
      <th scope="row"></th>
      <td>Validity (in days)</td>
      <td>{{$model->validity_days}}</td>
    </tr>
    <tr>
        <th scope="row"></th>
        <td>Post Count</td>
        <td>{{$model->post_count}}</td>
    </tr>
    <tr>
        <th scope="row"></th>
        <td>Amount</td>
        <td>{{ moneyFormat($model->amount) }}</td>
    </tr>
    <tr>
        <th scope="row"></th>
        <td>Status</td>
        <td>{{ statusLable($model->status) }}</td>
      </tr>
  </tbody>
</table>
