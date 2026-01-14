<nav class="navbar navbar-expand-lg navbar-light bg-light">
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarTogglerDemo01" aria-controls="navbarTogglerDemo01" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarTogglerDemo01">
            <a class="navbar-brand" href="{{url('dashboard')}}">Dashboard</a>
            <ul class="navbar-nav mr-auto mt-2 mt-lg-0">
            <li class="nav-item active">
                <a class="nav-link" href="{{route('updaterole')}}">Update Role <span class="sr-only">(current)</span></a>
            </li>
            </ul>
            <form class="form-inline my-2 my-lg-0">
            <b class="mr-sm-2">Welcome,{{ ucwords(auth()->user()->role) }} {{ auth()->user()->name }}</b>
            <button class="btn btn-outline-success my-2 my-sm-0" type="submit"><a href="{{route('logout')}}">Logout </a></button>
            </form>
        </div>
    </nav>