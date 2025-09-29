<h3>Customers</h3>
<table border="1">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>phone</th>
            <th>address</th>
            <th>
                <a href="{{ route('customer.create') }}">+ Create Cust</a>
            </th>
        </tr>
    </thead>
    <tbody>
        @foreach ($custumers as $v)
            <tr>
                <td>{{ $loop->iteration }}</td> 
                <td>{{ $v->name }}</td>
                <td>{{ $v->phone }}</td>
                <td>{{ $v->address }}</td>
                <td>
                    <form action="{{ route('customer.destroy', $v->custumer_id) }}" method="POST" style="display:inline">
                        {{ csrf_field()}}
                        @method('DELETE')
                        <a href="{{ route('customer.edit', $v->custumer_id) }}">Edit</a>
                        <button type="submit" onclick="return confirm('Are you sure you want to delete this?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
