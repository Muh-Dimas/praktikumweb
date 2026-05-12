<x-default-layout title="Profile" section_title="Profile">
    <div class="flex flex-col w-full gap-4 bg-white border border-zinc-300 shadow-md p-6 max-w-xl space-y-2">
        <div class="flex flex-col gap-2">
            <div class="font-semibold">Name</div>
            <div class="px-3 py-2 border border-zinc-300">{{ $user->name }}</div>
        </div>
        <div class="flex flex-col gap-2">
            <div class="font-semibold">Email</div>
            <div class="px-3 py-2 border border-zinc-300">{{ $user->email }}</div>
        </div>
        <div class="flex flex-col gap-2">
            <div class="font-semibold">Role</div>
            <div class="px-3 py-2 border border-zinc-300">
                {{ $user->role ?? 'guest' }}
            </div>
        </div>
        <form action="{{ route(name: 'auth.logout') }}" method="POST" class="self-end mt-4">
            @csrf
            @method('delete')
            <button type="submit"
                class="bg-red-50 border border-red-500 text-red-500 px-3 py-2 text-sm cursor-pointer">Logout</button>
        </form>
    </div>
</x-default-layout>