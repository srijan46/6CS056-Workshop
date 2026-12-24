<p><label>Name <input type="text" name="name" value="{{ old('name', $student->name ?? '') }}" required></label></p>
<p><label>Email <input type="email" name="email" value="{{ old('email', $student->email ?? '') }}" required></label></p>
<p><label>Phone <input type="text" name="phone" value="{{ old('phone', $student->phone ?? '') }}"></label></p>
<button type="submit">Save</button>