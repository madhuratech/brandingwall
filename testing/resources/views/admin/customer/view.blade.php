<div class="row">
	<div class="col-md-12">
		<h4 class="text-dark text-center">General Info</h4>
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
						{{ $model->name }}
					</td>
				</tr>
				<tr>
					<th scope="row"></th>
					<td>Email</td>
					<td>{{ $model->email }}</td>
				</tr>
				<tr>
					<th scope="row"></th>
					<td>Phone Number</td>
					<td>{{ $model->phone_number }}</td>
				</tr>
				<tr>
					<th scope="row"></th>
					<td>Country</td>
					<td>
						{{ $model->country ? $model->country->country_name : 'Nill' }}
					</td>
				</tr>
				<tr>
					<th scope="row"></th>
					<td>State</td>
					<td>{{ $model->state ? $model->state->state_name : 'Nill' }}</td>
				</tr>
				<tr>
					<th scope="row"></th>
					<td>City</td>
					<td>{{ $model->city ? $model->city->city_name : 'Nill' }}</td>
				</tr>
				<tr>
					<th scope="row"></th>
					<td>Address 1</td>
					<td>{{ $model->address_line_1 ?? 'Nill' }}</td>
				</tr>
				<tr>
					<th scope="row"></th>
					<td>Address 2</td>
					<td>{{ $model->address_line_2 ?? 'Nill' }}</td>
				</tr>
				<tr>
					<th scope="row"></th>
					<td>Pincode</td>
					<td>{{ $model->pincode ?? 'Nill' }}</td>
				</tr>
				@if($model->profile_img)
				<tr>
					<th scope="row"></th>
					<td>Profile Picture</td>
					<td>
						<img src="{{ url('storage/'.$model->profile_img) }}" style="width: 100px;"/>
					</td>
				</tr>
				@endif

			</tbody>
		</table>
	</div>
	
	
</div>
