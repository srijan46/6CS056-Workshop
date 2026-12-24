<p><label>Name <input type="text" name="name" value="{{ old('name', $course->name ?? '') }}" required></label></p>
<p><label>Description <textarea name="description">{{ old('description', $course->description ?? '') }}</textarea></label></p>
<p><label>Duration <input type="text" name="duration" value="{{ old('duration', $course->duration ?? '') }}" required></label></p>
<p><label>Fee <input type="number" name="fee" step="0.01" min="0" value="{{ old('fee', $course->fee ?? '') }}" required></label></p>
<p>
    <label>Difficulty
        <select name="difficulty" required>
            @foreach (['Easy', 'Medium', 'Hard'] as $level)
                <option value="{{ $level }}" @selected(old('difficulty', $course->difficulty ?? 'Easy') === $level)>{{ $level }}</option>
            @endforeach
        </select>
    </label>
</p>
<button type="submit">Save</button>