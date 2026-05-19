<!DOCTYPE html>
<html>
<head>

    <title>Web Docs</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>

        body{
            background: #f5f5f5;
            font-family: Arial;
            padding: 30px;
        }

        .container{
            background: white;
            max-width: 900px;
            margin: auto;
            padding: 20px;
            border-radius: 10px;
        }

        #status{
            margin-top: 10px;
            color: green;
        }

    </style>

</head>
<body>

<div class="container">

    <h2>{{ $document->title }}</h2>

    <textarea id="editor">

        {!! $document->content !!}

    </textarea>

    <p id="status"></p>

</div>

<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

<script>

let editorInstance;

ClassicEditor
    .create(document.querySelector('#editor'))

    .then(editor => {

        editorInstance = editor;
        window.Echo.channel('document.{{ $document->id }}')
    .listen('DocumentUpdated', (e) => {

    if (editorInstance.getData() !== e.content) {

        editorInstance.setData(e.content);

    }

});

        editor.model.document.on('change:data', () => {

            saveDocument();

        });

    })

    .catch(error => {

        console.error(error);

    });

function saveDocument(){

    fetch('/save/{{ $document->id }}', {

        method: 'POST',

        headers: {

            'Content-Type': 'application/json',

            'X-CSRF-TOKEN':
            document.querySelector('meta[name="csrf-token"]').content

        },

        body: JSON.stringify({

            content: editorInstance.getData()

        })

    })

    .then(response => response.json())

    .then(data => {

        document.getElementById('status').innerHTML =
        "Tersimpan otomatis ✔";

    });

}

</script>

</body>
</html>