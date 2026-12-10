<form method="POST" action="{{ $contact->exists ? route('contacts.update', $contact) : route('contacts.store') }}" class="space-y-5">
    @csrf
    @if ($contact->exists)
        @method('PUT')
    @endif

    <div>
        <label for="name" class="mb-1.5 block text-sm font-medium text-slate-700">Name <span class="text-rose-600">*</span></label>
        <input id="name" name="name" type="text" value="{{ old('name', $contact->name) }}" required maxlength="160" autocomplete="name" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20 @error('name') border-rose-400 @enderror">
        @error('name') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">Email <span class="text-rose-600">*</span></label>
        <input id="email" name="email" type="email" value="{{ old('email', $contact->email) }}" required maxlength="254" autocomplete="email" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20 @error('email') border-rose-400 @enderror">
        @error('email') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="phone" class="mb-1.5 block text-sm font-medium text-slate-700">Phone <span class="font-normal text-slate-400">optional</span></label>
        <input id="phone" name="phone" type="tel" value="{{ old('phone', $contact->phone) }}" maxlength="40" autocomplete="tel" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20 @error('phone') border-rose-400 @enderror">
        @error('phone') <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">
        <a href="{{ $contact->exists ? route('contacts.show', $contact) : route('contacts.index') }}" class="rounded-lg border border-slate-300 px-4 py-2.5 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50">Cancel</a>
        <button type="submit" class="rounded-lg bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-teal-800 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-2">{{ $submitLabel }}</button>
    </div>
</form>
