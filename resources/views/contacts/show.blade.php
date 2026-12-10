@extends('layouts.app')

@section('title', $contact->name)

@section('content')
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('contacts.index') }}" class="mb-6 inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-teal-700">
            <span aria-hidden="true">←</span> Back to contacts
        </a>
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-5 border-b border-slate-100 p-6 sm:flex-row sm:items-center sm:justify-between sm:p-8">
                <div class="flex items-center gap-4">
                    <span class="flex size-14 shrink-0 items-center justify-center rounded-2xl bg-teal-50 text-lg font-semibold text-teal-800">{{ strtoupper(substr($contact->name, 0, 1)) }}</span>
                    <div>
                        <p class="mb-1 text-sm font-semibold uppercase tracking-[0.16em] text-teal-700">Contact details</p>
                        <h1 class="text-2xl font-semibold tracking-tight text-slate-950">{{ $contact->name }}</h1>
                    </div>
                </div>
                <a href="{{ route('contacts.edit', $contact) }}" class="rounded-lg bg-teal-700 px-4 py-2.5 text-center text-sm font-semibold text-white hover:bg-teal-800">Edit contact</a>
            </div>
            <dl class="grid gap-6 p-6 sm:grid-cols-2 sm:p-8">
                <div>
                    <dt class="text-sm font-medium text-slate-500">Email</dt>
                    <dd class="mt-1 break-all text-slate-900"><a href="mailto:{{ $contact->email }}" class="hover:text-teal-700">{{ $contact->email }}</a></dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-slate-500">Phone</dt>
                    <dd class="mt-1 text-slate-900">{{ $contact->phone ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-slate-500">Added</dt>
                    <dd class="mt-1 text-slate-900">{{ $contact->created_at->format('F j, Y') }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-slate-500">Last updated</dt>
                    <dd class="mt-1 text-slate-900">{{ $contact->updated_at->format('F j, Y') }}</dd>
                </div>
            </dl>
            <div class="border-t border-slate-100 px-6 py-4 text-right sm:px-8">
                <form method="POST" action="{{ route('contacts.destroy', $contact) }}" onsubmit="return confirm('Delete this contact?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-sm font-semibold text-rose-600 hover:text-rose-800">Delete contact</button>
                </form>
            </div>
        </section>
    </div>
@endsection
