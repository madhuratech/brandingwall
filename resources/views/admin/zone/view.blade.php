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
      <td>{{$model->state->state_name}}</td>
    </tr>
    <tr>
        <th scope="row"></th>
        <td>District Name</td>
        <td>{{$model->city->city_name}}</td>
    </tr>
    <tr>
        <th scope="row"></th>
        <td>Zone Name</td>
        <td>{{$model->zone_name}}</td>
    </tr>
    <tr>
        <th scope="row"></th>
        <td>Pincode</td>
        <td>{{$model->pincode}}</td>
    </tr>
    <tr>
        <th scope="row"></th>
        <td>Status</td>
        <td>{{ statusLable($model->status) }}</td>
      </tr>
  </tbody>
</table>
