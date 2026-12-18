<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    My Properties
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Manage your property listings.
                </p>
            </div>

            <a href="{{ route('agent.properties.create') }}"
               class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                Add Property
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-6 bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">

                <div class="p-6">

                    @if ($properties->count())

                        <div class="overflow-x-auto">

                            <table class="min-w-full divide-y divide-gray-200">

                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            Property
                                        </th>

                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            Location
                                        </th>

                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            Rent
                                        </th>

                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            Status
                                        </th>

                                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">
                                            Action
                                        </th>
                                    </tr>
                                </thead>

                                <tbody class="bg-white divide-y divide-gray-200">

                                    @foreach ($properties as $property)

                                        <tr class="hover:bg-gray-50">

                                            <td class="px-6 py-4">

                                                <div class="flex items-center">

                                                    @if ($property->images->first())
                                                        <img
                                                            src="{{ asset('storage/' . $property->images->first()->image_path) }}"
                                                            class="w-16 h-16 object-cover rounded-lg mr-4"
                                                            alt="{{ $property->title }}">
                                                    @else
                                                        <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center mr-4">
                                                            <span class="text-xs text-gray-500">
                                                                No image
                                                            </span>
                                                        </div>
                                                    @endif

                                                    <div>
                                                        <div class="font-semibold text-gray-900">
                                                            {{ $property->title }}
                                                        </div>

                                                        <div class="text-sm text-gray-500">
                                                            {{ ucfirst($property->property_type) }}
                                                        </div>
                                                    </div>

                                                </div>

                                            </td>

                                            <td class="px-6 py-4 text-sm text-gray-600">

                                                @if ($property->area)
                                                    {{ $property->area->name }}

                                                    @if ($property->area->ward)
                                                        , {{ $property->area->ward->name }}
                                                    @endif
                                                @else
                                                    Not specified
                                                @endif

                                            </td>

                                            <td class="px-6 py-4 text-sm text-gray-700">

                                                TZS {{ number_format($property->rent_amount, 0) }}

                                                <div class="text-xs text-gray-500">
                                                    / {{ $property->rent_period }}
                                                </div>

                                            </td>

                                            <td class="px-6 py-4">

                                                @php
                                                    $statusClasses = [
                                                        'draft' => 'bg-gray-100 text-gray-800',
                                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                                        'published' => 'bg-green-100 text-green-800',
                                                        'rented' => 'bg-blue-100 text-blue-800',
                                                        'rejected' => 'bg-red-100 text-red-800',
                                                        'inactive' => 'bg-gray-200 text-gray-700',
                                                    ];
                                                @endphp

                                                <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $statusClasses[$property->status] ?? 'bg-gray-100 text-gray-800' }}">
                                                    {{ ucfirst($property->status) }}
                                                </span>

                                            </td>

                                            <td class="px-6 py-4 text-right">

                                                <a
                                                    href="{{ route('agent.properties.show', $property) }}"
                                                    class="text-indigo-600 hover:text-indigo-900 font-medium"
                                                >
                                                    View
                                                </a>

                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>

                            </table>

                        </div>

                        <div class="mt-6">
                            {{ $properties->links() }}
                        </div>

                    @else

                        <div class="text-center py-12">

                            <h3 class="text-lg font-semibold text-gray-800">
                                No properties yet
                            </h3>

                            <p class="text-gray-500 mt-2">
                                Start by adding your first property.
                            </p>

                            <a
                                href="{{ route('agent.properties.create') }}"
                                class="inline-block mt-5 px-5 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700"
                            >
                                Add Your First Property
                            </a>

                        </div>

                    @endif

                </div>

            </div>

        </div>
    </div>

</x-app-layout>