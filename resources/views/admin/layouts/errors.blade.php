@if($errors->any())
<div class="alert alert-danger">
  <strong>Whoops!</strong> Fix the errors below:
  <ul class="mb-0">
    @foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach
  </ul>
</div>
@endif
