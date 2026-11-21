<p class="form-intro">{{ $student->exists ? 'Update the student’s details below.' : 'Add a student to your institute directory.' }} Required fields are marked with *.</p>
<div class="form-grid">
    <x-form-input name="name" label="Full name *" :value="$student->name" autocomplete="name" maxlength="255" required placeholder="e.g. Aarya Sharma" />
    <x-form-input name="email" label="Email address *" type="email" :value="$student->email" autocomplete="email" maxlength="255" required placeholder="name@example.com" />
    <x-form-input name="phone" label="Phone number *" :value="$student->phone" autocomplete="tel" maxlength="20" required placeholder="+977 98…" />
    <x-form-input name="date_of_birth" label="Date of birth (optional)" type="date" :value="$student->date_of_birth?->format('Y-m-d')" />
    <x-form-textarea name="address" label="Address (optional)" :value="$student->address" maxlength="500" autocomplete="street-address" placeholder="Street, city, district" full />
</div>
