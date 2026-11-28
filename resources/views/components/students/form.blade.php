@props(['student'])

<x-form-input name="name" label="Name" :value="$student->name" maxlength="255" required />
<x-form-input name="email" label="Email" type="email" :value="$student->email"
              maxlength="255" required />
<x-form-input name="phone" label="Phone" :value="$student->phone" maxlength="20" required />
<x-form-textarea name="address" label="Address" :value="$student->address" maxlength="500" />
<x-form-input name="date_of_birth" label="Date of Birth" type="date"
              :value="$student->date_of_birth?->format('Y-m-d')" />
