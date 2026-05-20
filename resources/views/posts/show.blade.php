<x-app-layout>

    <div class="max-w-4xl mx-auto py-10">

        <div class="bg-white shadow rounded-2xl p-8">

            <h1 class="text-4xl font-bold mb-6">
                {{ $post->title }}
            </h1>

            <p class="text-gray-700 mb-8">
                {{ $post->content }}
            </p>

            <hr class="my-6">

            <h2 class="text-2xl font-bold mb-4">
                Subir archivo
            </h2>

            @if(session('success'))

                <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                    {{ session('success') }}
                </div>

            @endif

            <form
                action="{{ route('attachments.upload', $post) }}"
                method="POST"
                enctype="multipart/form-data"
                class="mb-8"
            >

                @csrf

                <input
                    type="file"
                    name="file"
                    class="mb-4"
                >

                <br>

                <button
                    type="submit"
                    class="bg-blue-500 text-white px-4 py-2 rounded"
                >
                    Subir
                </button>

            </form>

            <hr class="my-6">

            <h2 class="text-2xl font-bold mb-6">
                Archivos
            </h2>

            @foreach($post->attachments as $attachment)

                <div class="border rounded-xl p-4 mb-4">

                    <p class="font-semibold mb-2">
                        {{ $attachment->original_name }}
                    </p>

                    @if(str_contains($attachment->mime_type, 'image'))

                        <img
                            src="{{ asset('storage/' . $attachment->path) }}"
                            class="w-80 rounded"
                        >

                    @else

                        <a
                            href="{{ asset('storage/' . $attachment->path) }}"
                            target="_blank"
                            class="text-blue-500 underline"
                        >
                            Ver archivo
                        </a>

                    @endif

                </div>

            @endforeach

        </div>

    </div>

</x-app-layout>