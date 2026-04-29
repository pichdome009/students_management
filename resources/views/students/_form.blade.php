<style>
    .field { margin-bottom: 16px; }
    .field label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 6px;
    }
    .field input {
        width: 100%;
        height: 38px;
        border: 1px solid #e2e5ea;
        border-radius: 8px;
        padding: 0 12px;
        font-size: 14px;
        color: #111827;
        outline: none;
        transition: border 0.15s, box-shadow 0.15s;
    }
    .field input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
    }
    .field input.is-error { border-color: #ef4444; }
    .field-error { color: #ef4444; font-size: 12px; margin-top: 4px; }
    .required { color: #ef4444; margin-left: 2px; }
</style>

<div class="field">
    <label>Name <span class="required">*</span></label>
    <input type="text" name="name"
           class="{{ $errors->has('name') ? 'is-error' : '' }}"
           value="{{ old('name', $student->name ?? '') }}"
           placeholder="Full name">
    @error('name') <p class="field-error">{{ $message }}</p> @enderror
</div>

<div class="field">
    <label>Email <span class="required">*</span></label>
    <input type="email" name="email"
           class="{{ $errors->has('email') ? 'is-error' : '' }}"
           value="{{ old('email', $student->email ?? '') }}"
           placeholder="email@example.com">
    @error('email') <p class="field-error">{{ $message }}</p> @enderror
</div>

<div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
    <div class="field">
        <label>Age</label>
        <input type="number" name="age"
               class="{{ $errors->has('age') ? 'is-error' : '' }}"
               value="{{ old('age', $student->age ?? '') }}"
               placeholder="22" min="1" max="100">
        @error('age') <p class="field-error">{{ $message }}</p> @enderror
    </div>

    <div class="field">
        <label>Phone</label>
        <input type="text" name="phone"
               class="{{ $errors->has('phone') ? 'is-error' : '' }}"
               value="{{ old('phone', $student->phone ?? '') }}"
               placeholder="012 345 678">
        @error('phone') <p class="field-error">{{ $message }}</p> @enderror
    </div>
</div>