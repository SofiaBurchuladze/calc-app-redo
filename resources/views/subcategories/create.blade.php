<!DOCTYPE html>
<html>
<head><title>Add Tenant</title></head>
<body>
<h1>Add Tenant</h1>
<form action="{{ route('subcategories.store') }}" method="POST">
    @csrf
    <label>Name:</label>
    <input type="text" name="name" required><br>

    <label>Category:</label>
    <select name="category_id" required>
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
        @endforeach
    </select><br>

    <label>Start Reading:</label>
    <input type="number" name="start_reading"><br>

    <label>End Reading:</label>
    <input type="number" name="end_reading"><br>

    <label>Fee (თერთრი):</label>
    <input type="number" step="0.01" name="fee_per_unit"><br>

    <button type="submit">Save</button>
</form>
</body>
</html>
