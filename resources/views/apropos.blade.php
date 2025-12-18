@extends("layout.app")

@section('contenu')
    <style>
        .apropos-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 40px 20px;
            text-align: center;
        }

        .apropos-title {
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 30px;
            font-weight: bold;
        }

        .apropos-image {
            width: 100%;
            max-width: 600px;
            height: auto;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            margin: 20px auto;
            display: block;
        }

        .documents-section {
            max-width: 1000px;
            margin: 60px auto;
            padding: 0 20px;
        }

        .documents-title {
            font-size: 2rem;
            color: #333;
            margin-bottom: 40px;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .document-card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .document-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
        }

        .document-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 15px;
        }

        .document-header h3 {
            font-size: 1.5rem;
            color: #333;
            margin: 0;
        }

        .document-description {
            color: #666;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .pdf-preview {
            width: 100%;
            height: 500px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .download-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #3b82f6;
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: background 0.3s;
        }

        .download-btn:hover {
            background: #2563eb;
            color: white;
        }

        .pdf-icon {
            font-size: 2rem;
        }
    </style>

    <div class="apropos-container">
        <h1 class="apropos-title">À propos de notre équipe</h1>
        <img src="{{ Vite::asset('resources/images/PhotoEquipe.jpg') }}" alt="A propos de l'équipe" class="apropos-image">
        <p style="color: #666; max-width: 600px; margin: 0 auto;">
            Voici l'équipe qui travaille chaque jour pour vous proposer les meilleurs articles.
        </p>
    </div>

    <div class="documents-section">
        <h2 class="documents-title">
            📚 Documents disponibles
        </h2>

        <div class="document-card">
            <div class="document-header">
                <span class="pdf-icon">📄</span>
                <h3>MMI FIGMA</h3>
            </div>
            <p class="document-description">
                Document présentant le projet MMI réalisé sur Figma.
            </p>
            <iframe src="{{ url('Document/MMI_FIGMA.pdf') }}" class="pdf-preview"></iframe>
            <a href="{{ url('Document/MMI_FIGMA.pdf') }}" class="download-btn" download>
                ⬇️ Télécharger MMI FIGMA
            </a>
        </div>

        <div class="document-card">
            <div class="document-header">
                <span class="pdf-icon">📄</span>
                <h3>Article Dithyrambique</h3>
            </div>
            <p class="document-description">
                Article élogieux présentant une analyse positive du projet.
            </p>
            <iframe src="{{ url('Document/Article-Dithyrambique.pdf') }}" class="pdf-preview"></iframe>
            <a href="{{ url('Document/Article-Dithyrambique.pdf') }}" class="download-btn" download>
                ⬇️ Télécharger Article Dithyrambique
            </a>
        </div>

        <div class="document-card">
            <div class="document-header">
                <span class="pdf-icon">📄</span>
                <h3>Critique Argumentée</h3>
            </div>
            <p class="document-description">
                Critique constructive et argumentée du projet.
            </p>
            <iframe src="{{ url('Document/Critique-Argumentée.pdf') }}" class="pdf-preview"></iframe>
            <a href="{{ url('Document/Critique-Argumentée.pdf') }}" class="download-btn" download>
                ⬇️ Télécharger Critique Argumentée
            </a>
        </div>

        <div class="document-card">
            <div class="document-header">
                <span class="pdf-icon">📄</span>
                <h3>Charte graphique logo</h3>
            </div>
            <p class="document-description">
                Charte graphique et logo du site.
            </p>
            <iframe src="{{ url('Document/Charte-graphique-logo-v2.pdf') }}" class="pdf-preview"></iframe>
            <a href="{{ url('Document/Charte-graphique-logo-v2.pdf') }}" class="download-btn" download>
                ⬇️ Télécharger Charte graphique logo
            </a>
        </div>

        <div class="document-card">
            <div class="document-header">
                <span class="pdf-icon">🎥</span>
                <h3>Présentation Vidéo</h3>
            </div>
            <p class="document-description">
                Vidéo de présentation du projet.
            </p>
            <video class="pdf-preview" controls>
                <source src="{{ url('Document/groupe-9.mp4') }}" type="video/mp4">
                Votre navigateur ne supporte pas la lecture de vidéos.
            </video>
            <a href="{{ url('Document/presentation.mp4') }}" class="download-btn" download>
                ⬇️ Télécharger la vidéo
            </a>
        </div>

    </div>
@endsection
