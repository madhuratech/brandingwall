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
      <td>Country Name</td>
      <td>
        {{ $model->country->country_name }}
      </td>
    </tr>
    <tr>
      <th scope="row"></th>
      <td>State Name</td>
      <td>{{$model->state_name}}</td>
    </tr>
    <tr>
        <th scope="row"></th>
        <td>Alpha Code (2 Char)</td>
        <td>{{$model->code_alpha_2}}</td>
    </tr>
    <tr>
      <th scope="row"></th>
      <td>Capital</td>
      <td>{{$model->capital}}</td>
    </tr>
    <tr>
        <th scope="row"></th>
        <td>Status</td>
        <td>{{ statusLable($model->status) }}</td>
      </tr>
  </tbody>
</table>
