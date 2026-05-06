<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Reports</h1>

    <form method="GET" class="flex gap-2 mb-4">
        <input type="date" name="date" class="border p-2 rounded">
        <input type="text" name="search" placeholder="Search..." class="border p-2 rounded">
        <button class="bg-blue-500 text-white px-4 rounded">Filter</button>
    </form>

    <div class="grid gap-4">
        @foreach($reports as $report)
        <div class="border p-4 rounded shadow">
            <h2 class="font-semibold">{{ $report->title }}</h2>
            <p>{{ $report->description }}</p>

            <p class="text-sm text-gray-500">
                {{ $report->created_at->format('M d, Y') }}
            </p>

            <span class="px-2 py-1 text-white rounded
                @if($report->status=='approved') bg-green-500
                @elseif($report->status=='rejected') bg-red-500
                @else bg-yellow-500
                @endif
            ">
                {{ $report->status }}
            </span>

            @if($report->video_path)
            <video class="mt-2 w-full" controls>
                <source src="{{ asset('storage/'.$report->video_path) }}">
            </video>
            @endif

            @if(auth()->user()->role === 'admin')
            <form method="POST" action="{{ route('reports.status', $report->id) }}" class="mt-2">
                @csrf
                <select name="status" class="border p-1">
                    <option value="approved">Approve</option>
                    <option value="rejected">Reject</option>
                </select>
                <button class="bg-gray-800 text-white px-2 py-1 rounded">Update</button>
            </form>
            @endif
        </div>
        <div class="grid grid-cols-3 gap-4 mb-4">
            <div class="p-4 bg-blue-100 rounded">Total: {{ $totalReports }}</div>
            <div class="p-4 bg-green-100 rounded">Approved: {{ $approved }}</div>
            <div class="p-4 bg-yellow-100 rounded">Pending: {{ $pending }}</div>
        </div>
        @endforeach
    </div>
</div>