<div class="field">
    <label class="form-label" for="name">Full name <span aria-hidden="true">*</span></label>
    <input id="name" name="name" type="text" class="form-input" value="{{ old('name', $customer->name) }}" maxlength="255" autocomplete="name" required>
    <x-input-error :messages="$errors->get('name')" />
</div>
<div class="field">
    <label class="form-label" for="email">Email address <span aria-hidden="true">*</span></label>
    <input id="email" name="email" type="email" class="form-input" value="{{ old('email', $customer->email) }}" maxlength="255" autocomplete="email" required>
    <x-input-error :messages="$errors->get('email')" />
</div>
<div class="field">
    <label class="form-label" for="phone">Phone number <small>(optional)</small></label>
    <input id="phone" name="phone" type="tel" class="form-input" value="{{ old('phone', $customer->phone) }}" maxlength="30" autocomplete="tel" >
    <x-input-error :messages="$errors->get('phone')" />
</div>
<div class="field field-full">
    <label class="form-label" for="address">Address <small>(optional)</small></label>
    <textarea id="address" name="address" rows="4" class="form-textarea" maxlength="1000" autocomplete="street-address">{{ old('address', $customer->address) }}</textarea>
    <x-input-error :messages="$errors->get('address')" />
</div>
