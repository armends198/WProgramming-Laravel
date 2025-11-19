<x-layout>
  <x-slot name="title">Create Job</x-slot>

  <h1>Create Job</h1>

  <form action="/job-listings" method="POST">

      @csrf

      <input type="text" name="title" placeholder="Title" />

      <textarea name="description" placeholder="Description"></textarea>

    

      <button type="submit">Submit</button>
  </form>
</x-layout>
