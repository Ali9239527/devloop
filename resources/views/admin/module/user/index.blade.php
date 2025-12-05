@extends('main.layout.main')

@section('content')
    <div class="page-title">
        <h3>Users</h3>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">
                    <a href="{{ route('admin.user.create') }}" class="btn btn-primary">Add new</a>
                </h5>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->email }}</td>
                                    <td>
                                        <a href="{{ route('portfolio', $item->user_name) }}" class="btn btn-dark btn-sm"
                                            data-toggle="tooltip" title="Portfolio">
                                            Portfolio
                                        </a>
                                        <a href="{{ route('admin.user.edit', $item->id) }}" class="btn btn-warning btn-sm"
                                            data-toggle="tooltip" title="Edit User">
                                            <i data-feather="edit" width="20"></i>
                                        </a>
                                        <form action="{{ route('admin.user.destroy', $item->id) }}" method="POST"
                                            style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Are you sure you want to delete this user?')"
                                                data-toggle="tooltip" title="Delete User">
                                                <i data-feather="trash" width="20"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <script>
        $(function() {
            $('[data-toggle="tooltip"]').tooltip();
        });
    </script>
@endsection
