<!DOCTYPE html>
<html>
<head>
    <title>Edit Project</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #fff;
            color: #111;
        }

        .container {
            max-width: 700px;
            margin: auto;
            padding: 80px 40px;
        }

        h1 {
            font-weight: 300;
            letter-spacing: 2px;
            margin-bottom: 40px;
        }

        input, textarea {
            width: 100%;
            border: 1px solid #ddd;
            padding: 12px;
            margin-bottom: 20px;
            font-size: 14px;
            outline: none;
        }

        input:focus, textarea:focus {
            border-color: #000;
        }

        button {
            padding: 10px 18px;
            border: 1px solid #000;
            background: #fff;
            cursor: pointer;
            font-size: 14px;
        }

        button:hover {
            background: #000;
            color: #fff;
        }

        a {
            display: inline-block;
            margin-top: 20px;
            font-size: 13px;
            color: #666;
            text-decoration: none;
        }

        .file-info {
            font-size: 13px;
            color: #666;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Edit Project</h1>

    {{-- CURRENT FILE INFO --}}
    @if($project->file)
        <div class="file-info">
            Current file:
            <a href="{{ asset('storage/' . $project->file) }}" target="_blank">
                View File
            </a>
        </div>
    @endif

    <form method="POST" action="/projects/{{ $project->id }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <input type="text" name="title" value="{{ $project->title }}" required>

        <textarea name="description" rows="6" required>{{ $project->description }}</textarea>

        <input type="file" name="file">

        <button type="submit">Update Project</button>
    </form>

    <a href="/projects">← Back to Projects</a>

</div>

</body>
</html>