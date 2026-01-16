<x-layout>
    <h1>Tea Detail Page</h1>
    <h2 class="text-3xl bg-blue-500 p-3 rounded-xl mt-4">{{ $tea['name'] }}</h2>
    <h2 class="text-3xl bg-blue-500 p-3 rounded-xl mt-4">{{ $tea['price'] }}</h2>
    <a href="/teas" class="bg-orange-500 p-4 m-4 rounded-xl">Go back</a>
</x-layout>