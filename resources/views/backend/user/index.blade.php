<x-layout-admin>
<div class="container mt-4">
    <h1 class="mb-4">Danh sách Users</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover align-middle text-center">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Tên</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Username</th>
                    <th>Address</th>
                    <th>Avatar</th>
                    <th>Roles</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr @if($user->deleted_at) class="table-danger" @endif>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone }}</td>
                    <td>{{ $user->username }}</td>
                    <td>{{ $user->address }}</td>
                    <td>
                        @if($user->avatar)
                            <img src="{{ asset('storage/avatars/' . $user->avatar) }}" class="rounded-circle border" width="50" height="50" alt="Avatar">
                        @else
                            <span class="text-muted">N/A</span>
                        @endif
                    </td>
                    <td><span class="badge bg-warning text-dark">{{ $user->roles }}</span></td>
                    <td>
                        @if($user->status)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-secondary">Inactive</span>
                        @endif
                    </td>
               
                   
                    <td>
                        <div class="d-flex justify-content-center gap-1">
                            @if(!$user->deleted_at)
                                <a href="{{ route('user.edit', $user->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                <form action="{{ route('user.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Bạn chắc chắn muốn xóa?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            @else
                                <form action="{{ route('user.restore', $user->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-warning">Restore</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
</x-layout-admin>
