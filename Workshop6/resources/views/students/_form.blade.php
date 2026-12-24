<x-form-input name="name" label="Name" :value="$student->name ?? ''" required />
<x-form-input name="email" label="Email" type="email" :value="$student->email ?? ''" required />
<x-form-input name="phone" label="Phone" :value="$student->phone ?? ''" />
<div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
    <a href="{{ route('students.index') }}"
       class="rounded-md border border-gray-300 bg-white px-4 py-2.5 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50">Cancel</a>
    <button type="submit"
            class="cursor-pointer rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Save Student</button>
</div>