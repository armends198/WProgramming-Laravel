<x-layout>
  <x-slot name="title"> Create Job </x-slot>
  <h1>Create Job</h1>
  <form action="/jobs" method="POST">
    @csrf
    <input class="border border-gray-800 rounded p-2 w-full" type="text" name="title" placeholder="Title" />
    <input class="border border-gray-800 rounded p-2 w-full" type="text" name="description" placeholder="Description" />
    <button class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded" type="submit">Submit</button>
  </form>
</x-layout>