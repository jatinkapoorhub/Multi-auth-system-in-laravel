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
            <div class="card-header"><p class="text-center">Login First</p></div>
            <div class="card-body">
                <form action="{{route('form.login')}}" method="post">
                    @if(Session::has('success'))
                        <div class="btn btn-success w-100">{{ Session::get('success') }}!</div>
                    @endif
                    @csrf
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
                    <button type="submit" class="btn btn-primary">Login</button>
                    </form>
            </div> 
            <div class="card-footer">
                <p class="text-center">If Dont have account then <a href="{{url('/')}}">Sign In </a> First
            </p></div>
        </div>
    </div>
</div>
​
</body>
</html>
​
