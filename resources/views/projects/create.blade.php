<!DOCTYPE html>
<html>
<head>
    <title>Create Project</title>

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
    </style>
</head>

<body>

<div class="container">

    <h1>Create Project</h1>

    <form method="POST" action="/projects" enctype="multipart/form-data">
        @csrf

        <input type="text" name="title" placeholder="Project Title" required>

        <textarea name="description" rows="6" placeholder="Project Description" required></textarea>

        <!-- FILE UPLOAD ADDED HERE -->
        <input type="file" name="file">

        <button type="submit">Save Project</button>
    </form>

    <a href="/projects">← Back to Projects</a>

</div>

</body>
</html>