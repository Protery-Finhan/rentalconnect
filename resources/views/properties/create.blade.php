
@extends('layouts.app')

@section('content')

<div class="min-h-screen bg-slate-50 py-10 px-4 sm:px-6">

    <div class="max-w-7xl mx-auto">

        <!-- Page Header -->
        <div class="mb-8">
            <a href="{{ route('properties.mine') }}"
               class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-indigo-600 mb-5">
                &larr; Back to My Properties
            </a>

            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <p class="text-sm font-semibold text-indigo-600 uppercase tracking-wider mb-2">
                        Property Management
                    </p>

                    <h1 class="text-3xl md:text-4xl font-extrabold text-slate-900">
                        Add New Property
                    </h1>

                    <p class="text-slate-500 mt-2">
                        List your property and connect with potential tenants.
                    </p>
                </div>

                <div class="flex items-center gap-3 bg-white border border-slate-200 rounded-xl px-4 py-3 shadow-sm">
                    <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 text-xl">
                        +
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-slate-800">New Listing</p>
                        <p class="text-xs text-slate-500">Property submission</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- Property Form -->
            <div class="lg:col-span-2">

                <form method="POST"
                      action="{{ route('properties.store') }}"
                      enctype="multipart/form-data"
                      class="space-y-6">

                    @csrf

                    @if ($errors->any())
                        <div class="bg-red-50 border border-red-200 rounded-xl p-5">
                            <h3 class="font-semibold text-red-800 mb-2">
                                Please correct the following errors:
                            </h3>

                            <ul class="list-disc pl-5 text-sm text-red-700 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @include('properties._form')

                    <!-- Submit Button -->
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                            <p class="text-sm text-slate-500">
                                Your property will be reviewed before publication.
                            </p>

                            <button type="submit"
                                    class="inline-flex justify-center items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-8 py-3 rounded-xl shadow-lg shadow-indigo-200 transition duration-200">
                                Submit Property
                                <span>&rarr;</span>
                            </button>

                        </div>
                    </div>

                </form>
            </div>

            <!-- Right Sidebar -->
            <div class="space-y-6">

                <!-- Information Card -->
                <div class="bg-slate-900 rounded-2xl p-6 text-white shadow-lg">
                    <div class="w-12 h-12 bg-white/10 rounded-xl flex items-center justify-center text-2xl mb-5">
                        &#127968;
                    </div>

                    <h2 class="text-xl font-bold mb-3">
                        List Your Property
                    </h2>

                    <p class="text-slate-300 text-sm leading-6">
                        Provide accurate property details and attractive photos
                        to help potential tenants discover your listing.
                    </p>

                    <div class="border-t border-white/10 mt-6 pt-5 space-y-4">

                        <div class="flex gap-3">
                            <span class="text-green-400">&#10003;</span>
                            <p class="text-sm text-slate-300">Add accurate property information</p>
                        </div>

                        <div class="flex gap-3">
                            <span class="text-green-400">&#10003;</span>
                            <p class="text-sm text-slate-300">Upload clear property images</p>
                        </div>

                        <div class="flex gap-3">
                            <span class="text-green-400">&#10003;</span>
                            <p class="text-sm text-slate-300">Set the correct rental price</p>
                        </div>

                    </div>
                </div>

                <!-- Approval Information -->
                <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-amber-100 text-amber-600 rounded-xl flex items-center justify-center text-xl">
                            &#128203;
                        </div>

                        <h3 class="font-bold text-slate-800">
                            Approval Process
                        </h3>
                    </div>

                    <p class="text-sm text-slate-500 leading-6">
                        After submission, your property enters pending review.
                        An administrator must approve it before it becomes publicly visible.
                    </p>

                    <div class="mt-5 inline-flex items-center gap-2 bg-amber-50 text-amber-700 px-3 py-2 rounded-lg text-xs font-semibold">
                        <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                        Pending Admin Approval
                    </div>
                </div>

                <!-- Help Card -->
                <div class="bg-indigo-50 border border-indigo-100 rounded-2xl p-6">
                    <h3 class="font-bold text-indigo-900 mb-2">
                        Need Help?
                    </h3>

                    <p class="text-sm text-indigo-800 leading-6">
                        Make sure your property details, location and rental price
                        are correct before submitting.
                    </p>
                </div>

            </div>

        </div>
    </div>
</div>

@endsection
