<div class="row">
	<div class="col-md-4">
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
					<td>Brand Name</td>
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
					<td>Agreed for Terms & Condition?</td>
					<td>{{ (int) $model->is_agreed ? 'Yes' : 'No' }}</td>
				</tr>
				<tr>
					<th scope="row"></th>
					<td>Date of Birth</td>
					<td>{{ $model->dob }}</td>
				</tr>
				<tr>
					<th scope="row"></th>
					<td>Gender</td>
					<td>{{ $model->gender ? gender($model->gender) : 'Nill' }}</td>
				</tr>
				<tr>
					<th scope="row"></th>
					<td>Profession</td>
					<td>{{ $model->profession ?? 'Nill' }}</td>
				</tr>
				<tr>
					<th scope="row"></th>
					<td>Description</td>
					<td>{{ $model->description ?? 'Nill' }}</td>
				</tr>

			</tbody>
		</table>
	</div>
	<div class="col-md-4">
		<h4 class="text-dark text-center">Address Info</h4>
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
						<img src="{{ $model->profile_img_url }}" style="width: 100px;" onerror="this.src='{{ asset('assets/user/media/user-placeholder.png') }}'"/>
					</td>
				</tr>
				@endif
			</tbody>
		</table>
	</div>
	<div class="col-md-4">
		<h4 class="text-dark text-center">Social Media</h4>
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
					<td>Youtube</td>
					<td>
						{{ $model->youtube_link ?? 'Nill' }}
					</td>
				</tr>
				<tr>
					<th scope="row"></th>
					<td>Facebook</td>
					<td>{{ $model->facebook_link ?? 'Nill' }}</td>
				</tr>
				<tr>
					<th scope="row"></th>
					<td>Twitter</td>
					<td>{{ $model->twitter_link ?? 'Nill' }}</td>
				</tr>
				<tr>
					<th scope="row"></th>
					<td>LinkedIn</td>
					<td>{{ $model->linkedin_link ?? 'Nill' }}</td>
				</tr>
				<tr>
					<th scope="row"></th>
					<td>Address 2</td>
					<td>{{ $model->address_line_2 ?? 'Nill' }}</td>
				</tr>
				<tr>
					<th scope="row"></th>
					<td>Whatsapp</td>
					<td>{{ $model->whatsapp_link ?? 'Nill' }}</td>
				</tr>
				<tr>
					<th scope="row"></th>
					<td>Instagram</td>
					<td>{{ $model->instagram_link ?? 'Nill' }}</td>
				</tr>
				<tr>
					<th scope="row"></th>
					<td>Website</td>
					<td>{{ $model->website ?? 'Nill' }}</td>
				</tr>
				<tr>
					<th scope="row"></th>
					<td>Status</td>
					<td>{{ statusLable($model->status) }}</td>
				</tr>
				<tr>
					<th scope="row"></th>
					<td>Email Verification</td>
					<td>{!! $model->email_verified_at ? '<span class="text-primary">Verified</span>' : '<a href="'. route('admin.customer.verify', ['user_id' => $model->user_id]) .'">Click to verify</a>' !!}</td>
				</tr>
			</tbody>
		</table>
	</div>
</div>
