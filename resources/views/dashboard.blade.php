<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-white text-gray-800 font-sans min-h-screen px-4 py-8">

    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-8">
            <h1 class="text-3xl font-extrabold text-green-700 mb-4 md:mb-0">Welcome, {{ auth()->user()->name }}</h1>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded transition">Logout</button>
            </form>
        </div>

        <!-- Report Button -->
        <div class="mb-6">
            <a href="{{ route('items.create') }}"
                class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-md font-medium shadow-sm transition">
                + Report Lost/Found Item
            </a>
        </div>

        <!-- Items Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($items as $item)
                <div class="bg-white border border-gray-200 p-6 rounded-lg shadow-sm hover:shadow-md transition">

                    <!-- Editable by owner -->
                    @if (auth()->id() === $item->user_id)
                        <form action="{{ route('items.update', $item) }}" method="POST" enctype="multipart/form-data"
                            class="space-y-3">
                            @csrf
                            @method('PUT')

                            <input type="text" name="title" value="{{ $item->title }}"
                                class="w-full p-2 border border-gray-300 rounded" required>

                            <textarea name="description" class="w-full p-2 border border-gray-300 rounded resize-none" required>{{ $item->description }}</textarea>

                            <input type="text" name="location" value="{{ $item->location }}"
                                class="w-full p-2 border border-gray-300 rounded" required>

                            <select name="type" class="w-full p-2 border border-gray-300 rounded" required>
                                <option value="lost" {{ $item->type === 'lost' ? 'selected' : '' }}>Lost</option>
                                <option value="found" {{ $item->type === 'found' ? 'selected' : '' }}>Found</option>
                            </select>

                            @if ($item->image)
                                <img src="{{ asset('storage/' . $item->image) }}"
                                    class="mt-2 max-h-40 rounded border" />
                            @endif

                            <input type="file" name="image" class="w-full border border-gray-300 p-2 rounded">

                            <div class="flex gap-2">
                                <button type="submit"
                                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                                    Update
                                </button>
                        </form>

                        <form action="{{ route('items.destroy', $item) }}" method="POST"
                            onsubmit="return confirm('Delete this item?');">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">
                                Delete
                            </button>
                        </form>
                </div>

                <!-- Claim form for others -->
            @else
                <div class="space-y-3">
                    <h3 class="text-xl font-bold text-green-700">{{ $item->title }}</h3>
                    <p>{{ $item->description }}</p>
                    <p><span class="font-medium">Location:</span> {{ $item->location }}</p>
                    <p>
                        <span class="font-medium">Type:</span>
                        <span class="{{ $item->type === 'lost' ? 'text-red-500' : 'text-green-600' }}">
                            {{ ucfirst($item->type) }}
                        </span>
                    </p>
                    @if ($item->image)
                        <img src="{{ asset('storage/' . $item->image) }}" class="mt-2 max-h-40 rounded border" />
                    @endif
                    <p class="text-sm text-gray-500">Posted by: {{ $item->user->name }}</p>

                    @if (!$item->claims->contains('user_id', auth()->id()))
                        <form action="{{ route('claims.store') }}" method="POST" class="space-y-2 mt-3">
                            @csrf
                            <input type="hidden" name="item_id" value="{{ $item->id }}">
                            <textarea name="message" placeholder="Why do you claim this item?" class="w-full border p-2 rounded resize-none"
                                required></textarea>
                            <button type="submit"
                                class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded">
                                Claim Item
                            </button>
                        </form>
                    @else
                        <p class="text-sm text-green-600 mt-2">You have already submitted a claim.</p>
                    @endif
                </div>
            @endif

            <!-- Claims Section -->
            @if ($item->claims->count())
                <div class="mt-4 bg-gray-100 border border-gray-200 p-3 rounded space-y-2 text-sm">
                    <h4 class="font-semibold text-gray-700">Claims:</h4>
                    @foreach ($item->claims as $claim)
                        <div class="border-t pt-2">
                            <p><strong>{{ $claim->user->name }}:</strong> {{ $claim->note ?? $claim->message }}</p>
                            <p>Status:
                                <span
                                    class="font-semibold
                                            {{ $claim->status === 'approved'
                                                ? 'text-green-600'
                                                : ($claim->status === 'rejected'
                                                    ? 'text-red-500'
                                                    : 'text-yellow-600') }}">
                                    {{ ucfirst($claim->status) }}
                                </span>
                            </p>

                            @if (auth()->id() === $item->user_id && $claim->status === 'pending')
                                <div class="flex gap-2 mt-2">
                                    <form action="{{ route('claims.update', $claim) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="approved">
                                        <button type="submit"
                                            class="bg-green-500 text-white px-3 py-1 text-xs rounded">Approve</button>
                                    </form>

                                    <form action="{{ route('claims.update', $claim) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="status" value="rejected">
                                        <button type="submit"
                                            class="bg-red-500 text-white px-3 py-1 text-xs rounded">Reject</button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @empty
        <p class="text-gray-500 col-span-full">No items reported yet.</p>
        @endforelse
    </div>
    </div>
</body>

</html>
