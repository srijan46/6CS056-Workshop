<x-layouts.app title="Courses">
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div><h1 class="text-2xl font-bold text-gray-900">Courses</h1><p class="mt-1 text-sm text-gray-500">Browse available courses</p></div>
        <a href="{{ route('courses.create') }}" class="rounded-md bg-blue-600 px-4 py-2.5 text-center text-sm font-semibold text-white hover:bg-blue-700">Add Course</a>
    </div>
    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-sm">
                <thead class="bg-gray-100 text-gray-700">
                    <tr><th class="px-4 py-3 text-left font-semibold">Name</th><th class="px-4 py-3 text-left font-semibold">Duration</th><th class="px-4 py-3 text-left font-semibold">Fee</th><th class="px-4 py-3 text-left font-semibold">Difficulty</th><th class="px-4 py-3 text-left font-semibold whitespace-nowrap">Actions</th></tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($courses as $course)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ $course->duration }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">Rs. {{ number_format($course->fee, 2) }}</td>
                            <td class="px-4 py-3">{{ $course->difficulty }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <a href="{{ route('courses.show', $course) }}" class="mr-2 font-medium text-blue-600 hover:text-blue-800">View</a>
                                <a href="{{ route('courses.edit', $course) }}" class="mr-2 font-medium text-gray-700 hover:text-gray-900">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">No courses found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>