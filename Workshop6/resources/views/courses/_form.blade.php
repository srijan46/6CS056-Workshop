<x-form-input name="name" label="Name" :value="$course->name ?? ''" required />
<x-form-textarea name="description" label="Description" :value="$course->description ?? ''" rows="4" />
<x-form-input name="duration" label="Duration" :value="$course->duration ?? ''" required />
<x-form-input name="fee" label="Fee" type="number" step="0.01" min="0" :value="$course->fee ?? ''" required />
<x-form-select name="difficulty" label="Difficulty" required>
    @foreach (['Easy', 'Medium', 'Hard'] as $level)
        <option value="{{ $level }}" @selected(old('difficulty', $course->difficulty ?? 'Easy') === $level)>{{ $level }}</option>
    @endforeach
</x-form-select>
<div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
    <a href="{{ route('courses.index') }}"
       class="rounded-md border border-gray-300 bg-white px-4 py-2.5 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50">Cancel</a>
    <button type="submit"
            class="cursor-pointer rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Save Course</button>
</div>