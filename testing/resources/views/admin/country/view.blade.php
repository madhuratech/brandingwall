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
        {{ $model->country_name }}
      </td>
    </tr>
    <tr>
      <th scope="row"></th>
      <td>Alpha Code (2 Char)</td>
      <td>{{$model->code_alpha_2}}</td>
    </tr>
    <tr>
        <th scope="row"></th>
        <td>Alpha Code (3 Char)</td>
        <td>{{$model->code_alpha_3}}</td>
    </tr>
    <tr>
        <th scope="row"></th>
        <td>Phone Code</td>
        <td>{{$model->phone_code}}</td>
    </tr>
    <tr>
      <th scope="row"></th>
      <td>Capital</td>
      <td>{{$model->capital}}</td>
    </tr>
    <tr>
      <th scope="row"></th>
      <td>Currency</td>
      <td>{{$model->currency}}</td>
    </tr>
    <tr>
      <th scope="row"></th>
      <td>Currency Symbol</td>
      <td>{{$model->currency_symbol}}</td>
    </tr>
    <tr>
      <th scope="row"></th>
      <td>Continent</td>
      <td>{{$model->continent}}</td>
    </tr>
    <tr>
      <th scope="row"></th>
      <td>Continent Name</td>
      <td>{{$model->continent_code}}</td>
    </tr>
    <tr>
        <th scope="row"></th>
        <td>Status</td>
        <td>{{ statusLable($model->status) }}</td>
      </tr>
  </tbody>
</table>
