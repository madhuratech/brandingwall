<div class="row">

    <div class="col-md-{{(int)$model->article_format === 1 ? '12' : '6'}}">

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

                    <td>User Name</td>

                    <td>

                        {{ $model->user->name }}

                    </td>

                </tr>

                <tr>

                    <th scope="row"></th>

                    <td>Article Title</td>

                    <td>{{ $model->article_title }}</td>

                </tr>

                <tr>

                    <th scope="row"></th>

                    <td>Article Type</td>

                    <td>{{ articleTypes($model->article_type) }}</td>

                </tr>

                <tr>

                    <th scope="row"></th>

                    <td>Content</td>

                    <td>{{ $model->content }}</td>

                </tr>

                <tr>

                    <th scope="row"></th>

                    <td>Navigation</td>

                    <td>{{ $model->navigation_link }}</td>

                </tr>

                <tr>

                    <th scope="row"></th>

                    <td>Targeted Location</td>

                    <td>

                        <ul>

                            @foreach ($targetedLocation as $item)

                                <li>{{ $item->zone_name }}</li>

                            @endforeach

                        </ul>

                    </td>

                </tr>

                <tr>

                    <th scope="row"></th>

                    <td>Tags</td>

                    <td>{{ $model->tags }}</td>

                </tr>

                <tr>

                    <th scope="row"></th>

                    <td>Keywords</td>

                    <td>{{ $model->keywords }}</td>

                </tr>



                <tr>

                    <th scope="row"></th>

                    <td>Created Date</td>

                    <td>{{ $model->created_date }}</td>

                </tr>

                <tr>

                    <th scope="row"></th>

                    <td>Status</td>

                    <td>{{ statusLable($model->status) }}</td>

                </tr>

                <tr>

                    <th scope="row"></th>

                    <td>Is Live</td>

                    <td>

                        @if ((int) $model->is_live === 1)

                            <a href="#" class="btn btn-success btn-sm btn-icon-split">

                                <span class="icon text-white-50">

                                    <i class="fas fa-check"></i>

                                </span>

                                <span class="text">In Live</span>

                            </a>

                        @else

                            <a href="#" class="btn btn-danger btn-sm btn-icon-split">

                                <span class="icon text-white-50">

                                    <i class="fas fa-times"></i>

                                </span>

                                <span class="text">Not In Live</span>

                            </a>

                        @endif

                    </td>

                </tr>

            </tbody>

        </table>

    </div>

	@if((int)$model->article_format !== 1)

    <div class="col-md-6">

        <h4 class="text-dark text-center">Media</h4>

        @if ((int) $model->article_format === 2 || (int) $model->article_format === 3)

            <div class="row">

                @foreach ($model->media as $key => $media)

                    <div class="col-md-4">

                        <div class="card">

							@if((int)$media->media_type === 1)

                            <a href="{{ \App\Services\ImageUploadService::resolveUrl($media->media_path) }}" target="_blank" download><img class="card-img-top" src="{{ \App\Services\ImageUploadService::resolveUrl($media->media_path) }}" alt="{{ $model->article_title }}"></a>

                            

                            <img src="{{ URL::to('public/images/NbuwXdu7VM2niqiDqX8riFXAxDSt7MJPpPStMJQu.png'); }}" alt="Example Image">

							@endif

                        </div>

                    </div>

                @endforeach

            </div>

        @endif

    </div>

	@endif

</div>

