<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
        <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <title>dashboard</title>
</head>
<body>
    @include('topbar.topside')
    <div class="col-sm-9 mx-auto mt-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
               <h2>Welcome,{{auth()->user()->name}}</h2> 
            </div>
        </div>
    </div>
</body>
</html>