<!DOCTYPE html>
<html lang="en">
<head>
    <title>{{ config('app.name') }}</title>
    <meta charset="utf-8">
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
</head>

<body>
@include('topbar.topside')

<div class="col-sm-9 mx-auto mt-4">
    <div class="card">

        <div class="card-header d-flex justify-content-between align-items-center">
                <form action="{{ route('updaterole') }}" method="get">
                    <div class="d-flex align-items-center">
                    <input type="text" 
                           name="search" 
                           class="form-control mr-2" 
                           placeholder="Search with name or email"
                           value="{{ request('search') }}">
                    <select class="form-control" name="role">
                        <option value="">Please Select</option>
                        @foreach ($all_user as $users)
                            <option value="{{ $users->role }}"
                                {{ request('role') == $users->role ? 'selected' : '' }}>
                                {{ ucwords($users->role) }}
                            </option>
                        @endforeach
                    </select>&nbsp;
                    <button type="submit" class="btn btn-success btn-sm">
                        Search
                    </button>&nbsp;
                    <a href="{{ route('updaterole') }}" class="btn btn-success btn-sm float-end">
                     Reset
                    </a>
                    </div>
                </form>
            @if(auth()->user()->isSuperAdmin())
            <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#addUserModal">
                Add User
            </button>
            @endif
        </div>

        <div class="card-body">

            @if(Session::has('success'))
                <div class="alert alert-success">{{ Session::get('success') }}</div>
            @endif

            {{-- MULTIPLE DELETE FORM --}}
            <form action="{{ route('multiple-user') }}" method="POST">
                @csrf
                @if(auth()->user()->isSuperAdmin())
                <label class="ml-3">
                   <input type="checkbox" id="selectAll"> 
                </label>&nbsp;
                <button type="submit"
                        class="btn btn-danger mb-2"
                        onclick="return confirm('Delete selected users?')">
                    Delete Selected
                </button>
                @endif
                <span class="btn btn-danger mb-2 float-right">
                   Tota No of user: {{$user->count()}}
                </span>
                <table class="table table-bordered">
                    <thead>
                    <tr>
                        @if(auth()->user()->isSuperAdmin())
                        <th>Select</th>
                        @endif
                        <th>Firstname</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Created At</th>
                        <th>Updated At</th>
                        <th colspan="3" class="text-center">Action</th>
                    </tr>
                    </thead>

                    <tbody>
                    
                    @forelse($user as $users)
                        <tr>
                            @if((auth()->user()->isSuperAdmin()))
                            <td>
                                <input type="checkbox" name="ids[]" value="{{ $users->id }}" class="user-checkbox">
                            </td>
                            @endif
                            <td>{{ $users->name }}</td>
                            <td>{{ $users->email }}</td>
                            <td>
                                @if($users->role === 'super_admin')
                                    <span class="badge badge-success">Super Admin</span>
                                @elseif($users->role === 'manager')
                                    <span class="badge badge-info">Manager</span>
                                @else
                                    <span class="badge badge-danger">User</span>
                                @endif
                            <td>{{ $users->created_at->format('Y-m-d') }}</td>
                            <td>{{ $users->updated_at->format('Y-m-d') }}</td>
                            <td>
                                <button type="button"
                                        class="btn btn-primary btn-sm"
                                        data-toggle="modal"
                                        data-target="#viewUserModal{{ $users->id }}">
                                    View
                                </button>
                            </td>
                            @if(auth()->user()->isManager() || auth()->user()->isSuperAdmin())
                            <td>
                                <button type="button"
                                        class="btn btn-success btn-sm"
                                        data-toggle="modal"
                                        data-target="#editUserModal{{ $users->id }}">
                                    Edit
                                </button>
                            </td>
                            @endif
                            @if(auth()->user()->isSuperAdmin())
                            <td>
                                <a href="{{ route('delete', $users->id) }}"
                                   onclick="return confirm('Delete this user?')"
                                   class="btn btn-danger btn-sm">
                                    Delete
                                </a>
                            </td>
                            @endif
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center text-danger">
                                No users found
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </form>
            {{-- END MULTIPLE DELETE FORM --}}
               {{ $user->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

@foreach($user as $users)
    {{-- EDIT MODAL --}}
    <div class="modal fade" id="editUserModal{{ $users->id }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <form action="{{ route('users.update', $users->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="modal-header">
                        <h5 class="modal-title">Edit User</h5>
                        <button type="button" class="close" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">
                        <div class="form-group">
                            <label>Name</label>
                            <input type="text" name="name"
                                    class="form-control"
                                    value="{{ $users->name }}">
                        </div>

                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email"
                                    class="form-control"
                                    value="{{ $users->email }}">
                        </div>

                        <div class="form-group">
                            <label>Role</label>
                            <select name="role" class="form-control">
                                <option value="super_admin" {{ $users->role == 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                                <option value="manager" {{ $users->role == 'manager' ? 'selected' : '' }}>Manager</option>
                                <option value="user" {{ $users->role == 'user' ? 'selected' : '' }}>User</option>
                            </select>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Update</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    </div>

                </form>

            </div>
        </div>
    </div>
    {{-- END EDIT MODAL --}}
    @endforeach

@foreach($user as $users)
{{-- VIEW MODAL --}}
<div class="modal fade" id="viewUserModal{{ $users->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form>
                <div class="modal-header">
                    <h5 class="modal-title">VIEW USER</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Name:</label>
                                <p>{{ $users->name }}</p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Email:</label>
                                <p>{{ $users->email }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Role:</label>
                                <p>{{ $users->role }}</p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label>File:</label>
                                 <p>
                                    <a href="{{ asset('storage/' . $users->file) }}" download>
                                        <img src="{{ asset('storage/' . $users->file) }}" 
                                            alt="Post Image" 
                                            height="100px"
                                            style="cursor:pointer;">
                                    </a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                </div>
            </form>
        </div>
    </div>
</div>
{{-- END VIEW MODAL --}}
@endforeach
{{-- ADD USER MODAL --}}
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form action="{{ route('form.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Add User</h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}">
                        <p class="text-danger">@error('name') {{$message}}  @enderror</p>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                        <p class="text-danger">@error('email') {{$message}}  @enderror</p>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control">
                        <p class="text-danger">@error('password') {{$message}}  @enderror</p>
                    </div>

                    <div class="form-group">
                        <label>Role</label>
                        <select name="role" class="form-control">
                            <option value="user">User</option>
                            <option value="manager">Manager</option>
                            <option value="super_admin">Super Admin</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary btn-sm">Save</button>
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Cancel</button>
                </div>

            </form>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

@if($errors->any())
<script>
    $(document).ready(function () {
        $('#addUserModal').modal('show');
    });
</script>
@endif
<script>
    document.getElementById('selectAll').addEventListener('change', function () {
    document.querySelectorAll('.user-checkbox')
        .forEach(cb => cb.checked = this.checked);
    });
</script>
</body>
</html>
