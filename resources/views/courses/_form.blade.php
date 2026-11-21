<p class="form-intro">{{ $course->exists ? 'Update the course details below.' : 'Add a new program to your course catalogue.' }} Required fields are marked with *.</p>
<div class="form-grid">
    <x-form-input name="name" label="Course name *" :value="$course->name" maxlength="255" required placeholder="e.g. Full-Stack Web Development" full />
    <x-form-input name="duration" label="Duration in weeks *" type="number" :value="$course->duration" min="1" max="520" required placeholder="12" />
    <x-form-input name="fee" label="Course fee (Rs.) *" type="number" :value="$course->fee" min="0" max="99999999.99" step="0.01" required placeholder="25000" />
    <div class="field">
        <label for="difficulty">Difficulty *</label>
        <select id="difficulty" name="difficulty" required>
            <option value="">Choose a level</option>
            @foreach(['Easy', 'Medium', 'Hard'] as $level)
                <option value="{{ $level }}" @selected(old('difficulty', $course->difficulty) === $level)>{{ $level }}</option>
            @endforeach
        </select>
        @error('difficulty')<span class="error">{{ $message }}</span>@enderror
    </div>
    <div class="field">
        <label for="is_active">Availability *</label>
        <select id="is_active" name="is_active" required>
            <option value="1" @selected((string) old('is_active', $course->exists ? (int) $course->is_active : 1) === '1')>Active — currently offered</option>
            <option value="0" @selected((string) old('is_active', $course->exists ? (int) $course->is_active : 1) === '0')>Inactive — not currently offered</option>
        </select>
        @error('is_active')<span class="error">{{ $message }}</span>@enderror
    </div>
    <x-form-textarea name="description" label="Description (optional)" :value="$course->description" maxlength="2000" placeholder="What will students learn in this course?" full />
</div>
