@php($employee = $employee ?? null)

<div class="grid grid-cols-2 gap-4">
    <div>
        <x-input-label for="employee_id" value="Employee ID" />
        <x-text-input id="employee_id" name="employee_id" type="text" class="mt-1 block w-full" value="{{ old('employee_id', $employee?->employee_id) }}" required autofocus />
        <x-input-error :messages="$errors->get('employee_id')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="name" value="Full Name" />
        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" value="{{ old('name', $employee?->name) }}" required />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>
</div>

<div class="grid grid-cols-2 gap-4">
    <div>
        <x-input-label for="email" value="Email" />
        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" value="{{ old('email', $employee?->email) }}" />
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="phone" value="Phone" />
        <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" value="{{ old('phone', $employee?->phone) }}" />
        <x-input-error :messages="$errors->get('phone')" class="mt-2" />
    </div>
</div>

<div class="grid grid-cols-2 gap-4">
    <div>
        <x-input-label for="job_title" value="Job Title" />
        <x-text-input id="job_title" name="job_title" type="text" class="mt-1 block w-full" value="{{ old('job_title', $employee?->job_title) }}" />
        <x-input-error :messages="$errors->get('job_title')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="location" value="Location" />
        <x-text-input id="location" name="location" type="text" class="mt-1 block w-full" value="{{ old('location', $employee?->location) }}" />
        <x-input-error :messages="$errors->get('location')" class="mt-2" />
    </div>
</div>

<div>
    <x-input-label for="department_id" value="Department" />
    <select id="department_id" name="department_id" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
        <option value="">— None —</option>
        @foreach ($departments as $department)
            <option value="{{ $department->id }}" @selected(old('department_id', $employee?->department_id) == $department->id)>{{ $department->name }}</option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('department_id')" class="mt-2" />
</div>
