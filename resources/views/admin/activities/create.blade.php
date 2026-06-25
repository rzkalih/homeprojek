<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Activity</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    <div class="max-w-4xl mx-auto mt-16 bg-white p-8 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold text-gray-700 mb-6 text-center">
            Create New Activity
        </h2>

        <form action="{{ route('admin.activities.store') }}" method="POST" class="space-y-5">
            @csrf

            <!-- Activity Name -->
            <div>
                <label class="block text-gray-600 font-medium mb-1">
                    Activity Name
                </label>
                <input type="text" name="name" required
                    class="w-full border border-gray-300 rounded-md px-4 py-2
                    focus:outline-none focus:ring-2 focus:ring-gray-700">
            </div>

            <!-- Date -->
            <div>
                <label class="block text-gray-600 font-medium mb-1">
                    Date
                </label>
                <input type="date" name="date" required
                    class="w-full border border-gray-300 rounded-md px-4 py-2
                    focus:outline-none focus:ring-2 focus:ring-gray-700">
            </div>

            <!-- Status -->
            <div>
                <label class="block text-gray-600 font-medium mb-1">
                    Status
                </label>
                <select name="status"
                    class="w-full border border-gray-300 rounded-md px-4 py-2
                    focus:outline-none focus:ring-2 focus:ring-gray-700">
                    <option value="Coming Soon">Coming Soon</option>
                    <option value="Sedang Berjalan">Sedang Berjalan</option>
                    <option value="Sudah Selesai">Sudah Selesai</option>
                </select>
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-between pt-6">
                <a href="{{ route('admin.activities.index') }}"
                    class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded-md">
                    Cancel
                </a>

                <button type="submit"
                    class="bg-gray-800 hover:bg-gray-900 text-white px-5 py-2 rounded-md">
                    Save Activity
                </button>
            </div>
        </form>
    </div>

</body>

</html>