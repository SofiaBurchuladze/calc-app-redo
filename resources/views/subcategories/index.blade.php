<!DOCTYPE html>
<html>
<head>
    <title>Electric Usage</title>
</head>
<body>
<h1>All Tenants</h1>
<a href="{{ route('subcategories.create') }}">➕ Add New</a>
<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>Name</th>
        <th>Category</th>
        <th>Start</th>
        <th>End</th>
        <th>Consumption</th>
        <th>Fee (თერთრი)</th>
        <th>Final Usage</th>
        <th>Actions</th>
    </tr>
    @foreach($subcategories as $sub)
        <tr>
            <td>{{ $sub->name }}</td>
            <td>{{ $sub->category->name }}</td>
            <td>{{ $sub->start_reading }}</td>
            <td>{{ $sub->end_reading }}</td>
            <td>{{ $sub->consumption }}</td>
            <td>{{ $sub->fee_per_unit }}</td>
            <td>{{ $sub->final_usage }}</td>
            <td>
                <a href="{{ route('subcategories.edit', $sub->id) }}">✏ Edit</a>
                <form action="{{ route('subcategories.destroy', $sub->id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button type="submit">🗑 Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
</table>
</body>
</html>
