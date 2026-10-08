<p class="form-intro">{{ $student->exists ? 'Update the student’s details below.' : 'Add a student to your institute directory.' }} Required fields are marked with *.</p>
<form method="POST" action="{{ $student->exists ? route('students.update', $student) : route('students.store') }}">
    @csrf @if($student->exists) @method('PUT') @endif
    <div class="form-grid">
        <div class="field"><label for="name">Full name *</label><input id="name" name="name" required maxlength="255" autocomplete="name" value="{{ old('name', $student->name) }}" placeholder="e.g. Aarya Sharma">@error('name')<span class="error">{{ $message }}</span>@enderror</div>
        <div class="field"><label for="email">Email address *</label><input id="email" type="email" name="email" required maxlength="255" autocomplete="email" value="{{ old('email', $student->email) }}" placeholder="name@example.com">@error('email')<span class="error">{{ $message }}</span>@enderror</div>
        <div class="field"><label for="phone">Phone number *</label><input id="phone" name="phone" required maxlength="20" autocomplete="tel" value="{{ old('phone', $student->phone) }}" placeholder="+977 98…">@error('phone')<span class="error">{{ $message }}</span>@enderror</div>
        <div class="field"><label for="date_of_birth">Date of birth <span>optional</span></label><input id="date_of_birth" type="date" name="date_of_birth" value="{{ old('date_of_birth', $student->date_of_birth?->format('Y-m-d')) }}">@error('date_of_birth')<span class="error">{{ $message }}</span>@enderror</div>
        <div class="field full"><label for="address">Address <span>optional</span></label><textarea id="address" name="address" maxlength="500" autocomplete="street-address" placeholder="Street, city, district">{{ old('address', $student->address) }}</textarea>@error('address')<span class="error">{{ $message }}</span>@enderror</div>
    </div>
    <div class="form-actions"><a class="btn btn-light" href="{{ $student->exists ? route('students.show', $student) : route('students.index') }}">Cancel</a><button class="btn btn-primary" type="submit">{{ $student->exists ? 'Save changes' : 'Create student' }} &nbsp;→</button></div>
</form>
