<x-app-layout>

<div style="padding:40px;">

    <h1>My Documents ✨</h1>

    <br>

    <form action="/documents/create" method="POST">

        @csrf

        <button style="
            padding:12px 20px;
            background:black;
            color:white;
            border:none;
            border-radius:10px;
            cursor:pointer;
        ">

            + New Document

        </button>

    </form>

    <br><br>

    @foreach($documents as $document)

        <div style="
            padding:20px;
            background:white;
            margin-bottom:10px;
            border-radius:10px;
        ">

            <a href="/editor/{{ $document->id }}">

                <h3>{{ $document->title }}</h3>

            </a>

            <p>
                Last edited by:
                {{ $document->last_edited_by }}
            </p>

        </div>

    @endforeach

</div>

</x-app-layout>