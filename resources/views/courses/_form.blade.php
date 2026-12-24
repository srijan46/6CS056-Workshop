<p><label>Name <input type="text" name="name" value="{{ old('name', $course->name ?? '') }}" required></label></p>
<p><label>Description <textarea name="description">{{ old('description', $course->description ?? '') }}</textarea></label></p>
<p><label>Duration <input type="text" name="duration" value="{{ old('duration', $course->duration ?? '') }}" required></label></p>
<button type="submit">Save</button>