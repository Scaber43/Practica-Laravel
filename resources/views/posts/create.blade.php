<!DOCTYPE html>
<html>
<head>
    <title>Crear Post</title>
</head>
<body>

<h1>Crear Post</h1>

<form action="{{ route('posts.store') }}" method="POST">

    @csrf

    <div>
        <label>Título</label>

        <input type="text" name="title">
    </div>

    <br>

    <div>
        <label>Contenido</label>

        <textarea name="content"></textarea>
    </div>

    <br>

    <div>
        <label>Categoría</label>

        <select name="category_id">

            @foreach($categories as $category)

                <option value="{{ $category->id }}">
                    {{ $category->name }}
                </option>

            @endforeach

        </select>
    </div>

    <br>

    <div>

        <label>Tags</label>

        <br>

        @foreach($tags as $tag)

            <input type="checkbox"
                   name="tags[]"
                   value="{{ $tag->id }}">

            {{ $tag->name }}

            <br>

        @endforeach

    </div>

    <br>

    <button type="submit">
        Guardar
    </button>

</form>

</body>
</html>