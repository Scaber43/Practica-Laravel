<x-app-layout>

<div class="max-w-3xl mx-auto py-10">

    <div class="bg-white p-8 rounded shadow">

        <h1 class="text-3xl font-bold mb-6">
            Editar Post
        </h1>

        <form
            action="{{ route('posts.update', $post) }}"
            method="POST"
        >

            @csrf
            @method('PUT')

            <div class="mb-4">

                <label>Título</label>

                <input
                    type="text"
                    name="title"
                    value="{{ $post->title }}"
                    class="w-full border rounded p-2"
                >

            </div>

            <div class="mb-4">

                <label>Contenido</label>

                <textarea
                    name="content"
                    class="w-full border rounded p-2"
                >{{ $post->content }}</textarea>

            </div>

            <div class="mb-4">

                <label>Categoría</label>

                <select
                    name="category_id"
                    class="w-full border rounded p-2"
                >

                    @foreach($categories as $category)

                        <option
                            value="{{ $category->id }}"
                            @selected($post->category_id == $category->id)
                        >
                            {{ $category->name }}
                        </option>

                    @endforeach

                </select>

            </div>

            <button
                type="submit"
                class="bg-blue-500 text-white px-4 py-2 rounded"
            >
                Actualizar
            </button>

        </form>

    </div>

</div>

</x-app-layout>