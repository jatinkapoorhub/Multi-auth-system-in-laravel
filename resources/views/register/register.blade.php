<!DOCTYPE html>
<html lang="en">
<head>
  <title>{{config('app.name')}}</title>
  <meta charset="utf-8">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body style="background-color:grey">
 
<div class="container">
    <div class="col-sm-6 mx-auto">
        <div class="card">
            <div class="card-header"><p class="text-center">User Registration From</p></div>
            <div class="card-body">
                <form action="{{route('form.store')}}" method="post" enctype="multipart/form-data">
                    @if(Session::has('success'))
                        <div class="btn btn-success w-100">{{ Session::get('success') }}!</div>
                    @endif
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control" name="name" placeholder="Enter Name" value="{{old('name')}}">
                        <p class="text-danger">@error('name') {{$message}}  @enderror</p>
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Email address</label>
                        <input type="email" class="form-control" name="email" aria-describedby="emailHelp" placeholder="Enter Email" value="{{old('email')}}">
                        <p class="text-danger">@error('email') {{$message}}  @enderror</p>
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label">Password</label>
                        <input type="password" class="form-control" name="password" placeholder="Enter Password" value="{{old('password')}}">
                        <p class="text-danger">@error('password') {{$message}}  @enderror</p>
                    </div>
                    <div class="mb-3">
                        <label  class="form-label">File</label>
                        <input type="file" class="form-control" name="file" >
                        <p class="text-danger">@error('file') {{$message}}  @enderror</p>
                    </div>
                    <button type="submit" class="btn btn-primary">Register</button>
                    </form>
            </div> 
            <div class="card-footer">
                <p class="text-center">If already have account then <a href="{{url('login')}}">Login</a>
            </p></div>
        </div>
    </div>
</div>
​
</body>
</html>
​
