<x-app-layout>

<div class="max-w-4xl mx-auto py-10">

    <div class="flex justify-between items-center mb-6">

        <h1 class="text-4xl font-bold">
            Lista de Posts
        </h1>

        <a
            href="{{ route('posts.create') }}"
            class="bg-blue-500 text-white px-4 py-2 rounded"
        >
            Crear Post
        </a>

    </div>

    @foreach($posts as $post)

        <div class="bg-white shadow rounded-2xl p-6 mb-6">

            <h2 class="text-2xl font-bold mb-3">
                {{ $post->title }}
            </h2>

            <p class="text-gray-700 mb-4">
                {{ $post->content }}
            </p>

            <div class="flex gap-4 items-center">

                <a
                    href="{{ route('posts.show', $post) }}"
                    class="text-blue-500"
                >
                    Ver
                </a>

                <a
                    href="{{ route('posts.edit', $post) }}"
                    class="text-yellow-500"
                >
                    Editar
                </a>

                <form
                    action="{{ route('posts.destroy', $post) }}"
                    method="POST"
                >

                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="text-red-500"
                    >
                        Eliminar
                    </button>

                </form>

            </div>

        </div>

    @endforeach

</div>

</x-app-layout>