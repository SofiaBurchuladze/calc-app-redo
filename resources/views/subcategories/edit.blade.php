<!DOCTYPE html>
<html>
<head><title>Edit Tenant</title></head>
<body>
<h1>Edit Tenant</h1>
<form action="{{ route('subcategories.update', $subcategory->id) }}" method="POST">
    @csrf @method('PUT')

    <label>Name:</label>
    <input type="text" name="name" value="{{ $subcategory->name }}" required><br>

    <label>Category:</label>
    <select name="category_id" required>
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}" @if($cat->id == $subcategory->category_id) selected @endif>
                {{ $cat->name }}
            </option>
        @endforeach
    </select><br>

    <label>Start Reading:</label>
    <input type="number" name="start_reading" value="{{ $subcategory->start_reading }}"><br>

    <label>End Reading:</label>
    <input type="number" name="end_reading" value="{{ $subcategory->end_reading }}"><br>

    <label>Fee (თერთრი):</label>
    <input type="number" step="0.01" name="fee_per_unit" value="{{ $subcategory->fee_per_unit }}"><br>

    <button type="submit">Update</button>
</form>
</body>
</html>
