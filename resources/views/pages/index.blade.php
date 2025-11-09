@extends('layout') @section('content')
<h1>Welcome to Workopia</h1>
<p>Find your dream job today</p>
@endsection
```

Do the same for the `jobs/create.blade.php` file:

```html
@extends('layout') @section('content')
<h1>Create Job</h1>
<form action="/jobs" method="POST">
  @csrf
  <input type="text" name="title" placeholder="Title" />
  <input type="text" name="description" placeholder="Description" />
  <button type="submit">Submit</button>
</form>
@endsection