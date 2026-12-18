@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-8 px-4">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Edit Property</h1>
            <p class="text-sm text-gray-500 mt-1">
                Update your property information.
            </p>
        </div>
    </div>

    <form method="POST"
          action="{{ route('properties.update', $property) }}"
          enctype="multipart/form-data"
          class="bg-white p-6 rounded-xl shadow-md border border-gray-100">

        @csrf
        @method('PUT')

        @include('properties._form')

        <div class="flex flex-wrap items-center justify-between gap-4 mt-8 pt-6 border-t">

            <button type="submit"
                    class="bg-black hover:bg-gray-800 text-white font-semibold px-6 py-3 rounded-lg transition">
                Update Property
            </button>

            <button type="button"
                    onclick="confirmPropertyDeletion()"
                    class="bg-red-600 hover:bg-red-700 text-white font-semibold px-6 py-3 rounded-lg transition">
                Delete Property
            </button>

        </div>
    </form>

    <form id="delete-property-form"
          method="POST"
          action="{{ route('properties.destroy', $property) }}"
          class="hidden">
        @csrf
        @method('DELETE')
    </form>

</div>

<script>
    function confirmPropertyDeletion() {
        if (confirm('Are you sure you want to delete this property? This action cannot be undone.')) {
            document.getElementById('delete-property-form').submit();
        }
    }
</script>
@endsection