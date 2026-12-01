<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une chanson | Haguina</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            background: #0b1020;
            color: #f4f6ff;
            font-family: 'Inter', sans-serif;
            padding: 35px 18px;
        }

        .container {
            max-width: 850px;
            margin: auto;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
            gap: 15px;
        }

        .logo {
            font-size: 27px;
            font-weight: 800;
            color: #8b7cff;
        }

        .back {
            color: #c4c9dc;
            text-decoration: none;
            font-size: 14px;
        }

        .heading {
            margin-bottom: 28px;
        }

        .heading h1 {
            font-size: 30px;
            margin-bottom: 10px;
        }

        .heading p {
            color: #929bb4;
            line-height: 1.6;
        }

        .form-card {
            background: #141b30;
            border: 1px solid #27314b;
            border-radius: 18px;
            padding: 30px;
        }

        .field {
            margin-bottom: 23px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-size: 14px;
            font-weight: 600;
        }

        input, select, textarea {
            width: 100%;
            padding: 14px;
            background: #0c1325;
            color: white;
            border: 1px solid #303c59;
            border-radius: 10px;
            outline: none;
            font: inherit;
        }

        input:focus, select:focus, textarea:focus {
            border-color: #8878ff;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        input[type="file"] {
            padding: 12px;
            cursor: pointer;
        }

        .hint {
            display: block;
            margin-top: 8px;
            color: #8792ad;
            font-size: 12px;
        }

        .errors {
            background: #48202b;
            color: #ffb9c5;
            border: 1px solid #8b3b4e;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 22px;
        }

        .success {
            background: #153d34;
            color: #9af0ce;
            border: 1px solid #286b59;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 22px;
        }

        .submit {
            width: 100%;
            border: none;
            padding: 16px;
            border-radius: 11px;
            background: linear-gradient(110deg, #7565f5, #a05bf4);
            color: white;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .submit:hover {
            opacity: .9;
            transform: translateY(-1px);
        }

        @media (max-width: 600px) {
            .form-card {
                padding: 20px;
            }

            .heading h1 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <header class="topbar">
        <div class="logo">HAGUINA</div>
        <a href="/" class="back"> Retour à l'accueil</a>
    </header>

    <section class="heading">
        <h1>Publier une chanson 🎵</h1>
        <p>
            Partage ta musique avec les auditeurs de Haguina.
            Chaque chanson sera examinée avant sa publication.
        </p>
    </section>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="errors">
            <strong>Certains champs nécessitent une correction :</strong>
            <ul style="padding-left:20px; margin-top:10px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="form-card">

        <form action="{{ route('artist.songs.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="field">
                <label for="title">Titre de la chanson *</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title') }}"
                    placeholder="Ex : Ndjamena mon amour"
                    required
                >
            </div>

            <div class="field">
                <label for="genre_id">Genre musical *</label>
                <select id="genre_id" name="genre_id" required>
                    <option value="">Choisir un genre</option>

                    @foreach($genres as $genre)
                        <option
                            value="{{ $genre->id }}"
                            @selected(old('genre_id') == $genre->id)
                        >
                            {{ $genre->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label for="description">Description</label>
                <textarea
                    id="description"
                    name="description"
                    placeholder="Présente ta chanson..."
                >{{ old('description') }}</textarea>
            </div>

            <div class="field">
                <label for="access_type">Type d'accès *</label>
                <select id="access_type" name="access_type" required>
                    <option value="free" @selected(old('access_type') === 'free')>
                        Gratuit
                    </option>

                    <option value="premium" @selected(old('access_type') === 'premium')>
                        Premium
                    </option>
                </select>
                <span class="hint">
                    Les chansons premium seront réservées aux abonnés autorisés.
                </span>
            </div>

            <div class="field">
                <label for="audio">Fichier audio *</label>
                <input
                    type="file"
                    id="audio"
                    name="audio"
                    accept=".mp3,.wav,.m4a,.aac,.ogg"
                    required
                >
                <span class="hint">
                    Formats acceptés : MP3, WAV, M4A, AAC, OGG. Taille maximale : 50 Mo.
                </span>
            </div>

            <div class="field">
                <label for="cover">Pochette de la chanson</label>
                <input
                    type="file"
                    id="cover"
                    name="cover"
                    accept="image/jpeg,image/png,image/webp"
                >
                <span class="hint">
                    Formats JPG, PNG et WEBP. Taille maximale : 5 Mo.
                </span>
            </div>

            <button type="submit" class="submit">
                Envoyer la chanson pour validation
            </button>

        </form>

    </div>

</div>

</body>
</html>
