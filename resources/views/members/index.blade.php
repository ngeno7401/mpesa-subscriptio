<x-app-layout>
    <div class="py-12 max-w-4xl mx-auto">
        <h2 class="text-xl font-bold mb-4">Active Members</h2>

        @foreach ($users as $user)
            <div class="border p-3 mb-2">
                {{ $user->name }}
            </div>
        @endforeach
    </div>
</x-app-layout>
