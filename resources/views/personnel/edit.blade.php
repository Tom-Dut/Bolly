@php use App\Models\Article; @endphp
@extends("layout.app")

@section('contenu')
    @php($user = Auth::user())

<div class="article-form-container">
    <div class="article-form-card" style="max-width: 600px;"> <!-- Smaller card for profile -->
        <h1 class="article-form-title">Modifier mon profil</h1>

        <form method="POST" action="{{ route('personnel.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Avatar Section -->
            <div style="display: flex; flex-direction: column; align-items: center; margin-bottom: 30px;">
                <img src="{{ Str::startsWith($user->avatar, 'http') ? $user->avatar : asset('storage/' . $user->avatar) }}" alt="Avatar" style="width: 150px; height: 150px; object-fit: cover; border-radius: 50%; border: 4px solid #9370db; margin-bottom: 20px;">
                
                <label class="article-form-label">Photo de profil</label>
                
                <div class="file-upload-wrapper">
                    <label for="avatar" class="file-upload-label">
                        <i class="fas fa-cloud-upload-alt"></i> Choisir une photo
                    </label>
                    <input type="file" id="avatar" name="avatar" class="file-upload-input" accept=".jpg,.jpeg,.png,.gif" onchange="document.getElementById('file-name').textContent = this.files[0] ? this.files[0].name : 'Aucun fichier choisi'">
                    <span id="file-name" class="file-name-display">Aucun fichier choisi</span>
                </div>

                <p style="font-size: 0.9rem; color: #666; margin-top: 5px;">JPG, PNG or GIF (Max. 2Mo)</p>
            </div>

            <div style="margin-bottom: 20px;">
                <label for="name" class="article-form-label">Nom</label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="input-field input-green" required>
            </div>

            <div style="margin-bottom: 20px;">
                <label for="email" class="article-form-label">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" class="input-field input-email" required>
            </div>

            <div style="margin-top: 40px; text-align: center;">
                <button type="submit" class="btn-submit">
                    Sauvegarder les changements
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
