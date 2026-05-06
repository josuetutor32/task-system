<form method="POST" action="{{ route('reports.store') }}" enctype="multipart/form-data">
    @csrf
    <input type="text" name="title" placeholder="Task Title" required><br><br>

    <textarea name="description" placeholder="Description"></textarea><br><br>

    <input type="file" name="video"><br><br>

    <button type="submit">Submit Report</button>
</form>