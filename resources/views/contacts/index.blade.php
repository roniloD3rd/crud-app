@extends('layouts.app')

@section('title', 'Contacts')

@section('content')
    <div class="mb-8 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="mb-2 text-sm font-semibold uppercase tracking-[0.16em] text-teal-700">Directory</p>
            <h1 class="text-3xl font-semibold tracking-tight text-slate-950 sm:text-4xl">Your contacts</h1>
            <p class="mt-2 text-slate-600">Keep the people you work with in one simple place.</p>
        </div>
        <p class="text-sm text-slate-500">{{ $contacts->total() }} {{ Str::plural('contact', $contacts->total()) }}</p>
    </div>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 p-4 sm:p-5">
            <form method="GET" action="{{ route('contacts.index') }}" class="flex flex-col gap-3 sm:flex-row">
                <label for="search" class="sr-only">Search contacts</label>
                <input
                    id="search"
                    name="search"
                    type="search"
                    value="{{ $search }}"
                    placeholder="Search by name or email"
                    class="min-w-0 flex-1 rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm placeholder:text-slate-400 focus:border-teal-600 focus:outline-none focus:ring-2 focus:ring-teal-600/20"
                >
                <button type="submit" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:ring-offset-2">
                    Search
                </button>
                @if ($search)
                    <a href="{{ route('contacts.index') }}" class="rounded-lg px-3 py-2.5 text-center text-sm font-medium text-slate-600 hover:bg-slate-50">Clear</a>
                @endif
            </form>
        </div>

        @if ($contacts->isEmpty())
            <div class="px-6 py-16 text-center">
                <div class="mx-auto mb-4 flex size-12 items-center justify-center rounded-full bg-teal-50 text-teal-700">
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="size-6">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m16 0v-2a4 4 0 0 0-3-3.87M14 3.13a4 4 0 0 1 0 7.75M14 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <h2 class="text-lg font-semibold text-slate-900">{{ $search ? 'No matching contacts' : 'No contacts yet' }}</h2>
                <p class="mt-1 text-sm text-slate-500">{{ $search ? 'Try another name or email address.' : 'Add your first contact to get started.' }}</p>
                @unless ($search)
                    <a href="{{ route('contacts.create') }}" class="mt-5 inline-flex rounded-lg bg-teal-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-teal-800">Create a contact</a>
                @endunless
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th scope="col" class="px-5 py-3.5 sm:px-6">Name</th>
                            <th scope="col" class="px-5 py-3.5">Email</th>
                            <th scope="col" class="px-5 py-3.5">Phone</th>
                            <th scope="col" class="px-5 py-3.5">Added</th>
                            <th scope="col" class="px-5 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($contacts as $contact)
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="whitespace-nowrap px-5 py-4 font-semibold text-slate-900 sm:px-6">
                                    <a href="{{ route('contacts.show', $contact) }}" class="hover:text-teal-700">{{ $contact->name }}</a>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $contact->email }}</td>
                                <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $contact->phone ?: '—' }}</td>
                                <td class="whitespace-nowrap px-5 py-4 text-slate-500">{{ $contact->created_at->format('M j, Y') }}</td>
                                <td class="whitespace-nowrap px-5 py-4 text-right">
                                    <div class="flex items-center justify-end gap-3">
                                        <a href="{{ route('contacts.edit', $contact) }}" class="font-medium text-teal-700 hover:text-teal-900">Edit</a>
                                        <form method="POST" action="{{ route('contacts.destroy', $contact) }}" onsubmit="return confirm('Delete this contact?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="font-medium text-rose-600 hover:text-rose-800">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($contacts->hasPages())
                <div class="border-t border-slate-100 px-5 py-4 sm:px-6">{{ $contacts->links() }}</div>
            @endif
        @endif
    </section>
@endsection
