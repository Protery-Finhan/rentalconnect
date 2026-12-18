@extends('layouts.app')

@section('content')

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <div class="mb-8">

        <p class="text-sm font-semibold text-blue-600 uppercase tracking-wider">
            Administration
        </p>

        <h1 class="text-3xl font-bold text-slate-900 mt-1">
            Property Approvals
        </h1>

        <p class="text-slate-500 mt-2">
            Review properties submitted by landlords and agents.
        </p>

    </div>


    <div class="space-y-5">

        @forelse($properties as $property)

            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">

                <div class="p-6">

                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">

                        <div class="flex gap-5">

                            @php
                                $image = $property->images->first();
                            @endphp

                            @if($image)

                                <img
                                    src="{{ asset('storage/'.$image->image_path) }}"
                                    class="w-28 h-28 rounded-xl object-cover">

                            @else

                                <div class="w-28 h-28 rounded-xl bg-slate-100 flex items-center justify-center text-slate-400">
                                    No image
                                </div>

                            @endif


                            <div>

                                <div class="flex flex-wrap items-center gap-2">

                                    <h2 class="text-xl font-bold text-slate-900">
                                        {{ $property->title }}
                                    </h2>

                                    @if($property->status === 'pending')

                                        <span class="status-badge bg-amber-50 text-amber-700">
                                            Pending
                                        </span>

                                    @elseif($property->status === 'rejected')

                                        <span class="status-badge bg-red-50 text-red-700">
                                            Rejected
                                        </span>

                                    @endif

                                </div>

                                <p class="text-slate-500 mt-2">
                                    {{ $property->area?->name }},
                                    {{ $property->area?->ward?->district?->name }}
                                </p>

                                <p class="text-sm text-slate-500 mt-2">
                                    Owner:
                                    <span class="font-medium text-slate-700">
                                        {{ $property->owner->full_name }}
                                    </span>
                                </p>

                                <p class="text-blue-600 font-bold mt-2">
                                    TZS {{ number_format($property->rent_amount) }}
                                    <span class="text-slate-400 font-normal text-sm">
                                        / {{ $property->rent_period }}
                                    </span>
                                </p>

                            </div>

                        </div>


                        <div class="flex flex-wrap gap-2">

                            <a
                                href="{{ route('properties.show', $property) }}"
                                class="btn-secondary px-4 py-2.5 rounded-lg text-sm font-semibold">
                                View Property
                            </a>

                            <form
                                method="POST"
                                action="{{ route('admin.properties.update', $property) }}">

                                @csrf
                                @method('PATCH')

                                <input type="hidden" name="status" value="published">

                                <button
                                    class="px-4 py-2.5 rounded-lg bg-green-600 hover:bg-green-700 text-white text-sm font-semibold">
                                    Approve
                                </button>

                            </form>

                            <form
                                method="POST"
                                action="{{ route('admin.properties.update', $property) }}">

                                @csrf
                                @method('PATCH')

                                <input type="hidden" name="status" value="rejected">

                                <button
                                    class="px-4 py-2.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 text-sm font-semibold">
                                    Reject
                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        @empty

            <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-16 text-center">

                <div class="w-16 h-16 mx-auto rounded-2xl bg-green-50 text-green-600 flex items-center justify-center text-2xl">
                    ✓
                </div>

                <h2 class="text-xl font-bold mt-5">
                    All caught up
                </h2>

                <p class="text-slate-500 mt-2">
                    There are currently no properties waiting for review.
                </p>

            </div>

        @endforelse

    </div>


    <div class="mt-8">
        {{ $properties->links() }}
    </div>

</section>

@endsection