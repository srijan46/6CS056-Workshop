<x-layouts.app title="Students">
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div><h1 class="text-2xl font-bold text-gray-900">Students</h1><p class="mt-1 text-sm text-gray-500">Student directory</p></div>
        <a href="{{ route('students.create') }}" class="rounded-md bg-blue-600 px-4 py-2.5 text-center text-sm font-semibold text-white hover:bg-blue-700">Add Student</a>
    </div>
    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] text-sm">
                <thead class="bg-gray-100 text-gray-700">
                    <tr><th class="px-4 py-3 text-left font-semibold">ID</th><th class="px-4 py-3 text-left font-semibold">Name</th><th class="px-4 py-3 text-left font-semibold">Email</th><th class="px-4 py-3 text-left font-semibold">Phone</th><th class="px-4 py-3 text-left font-semibold whitespace-nowrap">Actions</th></tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($students as $student)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">{{ $student->id }}</td>
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $student->name }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ $student->email }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ $student->phone }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <a href="{{ route('students.show', $student) }}" class="mr-2 font-medium text-blue-600 hover:text-blue-800">View</a>
                                <a href="{{ route('students.edit', $student) }}" class="mr-2 font-medium text-gray-700 hover:text-gray-900">Edit</a>
                                <x-delete-form :action="route('students.destroy', $student)" />
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">No students found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>