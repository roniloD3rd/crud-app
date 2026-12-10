@extends('layouts.app')

@section('title', 'Edit contact')

@section('content')
    <div class="mx-auto max-w-2xl">
        <a href="{{ route('contacts.show', $contact) }}" class="mb-6 inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-teal-700">
            <span aria-hidden="true">←</span> Back to contact
        </a>
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <p class="mb-2 text-sm font-semibold uppercase tracking-[0.16em] text-teal-700">Update entry</p>
            <h1 class="text-2xl font-semibold tracking-tight text-slate-950">Edit contact</h1>
            <p class="mb-7 mt-2 text-sm text-slate-600">Update {{ $contact->name }}’s details.</p>
            @include('contacts._form', ['submitLabel' => 'Save changes'])
        </section>
    </div>
@endsection
