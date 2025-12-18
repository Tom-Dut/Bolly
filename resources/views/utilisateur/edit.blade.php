@php use App\Models\Article; @endphp
@extends("layout.app")

@section('contenu')
    @php($user = Auth::user())

    <form method="POST" action="{{ route('utilisateur.update') }}">
        @csrf
        @method('PUT')

        <div>
            <div>
                <img src="{{ $user->avatar_url }}" alt="Avatar" style="width: 100px; height: 100px; object-fit: cover; border-radius: 50%;">
            </div>
            <div class="flex-1">
                <label>Photo de profil</label>
                <div class="flex items-center">
                    <label for="avatar">
                        Choose File
                    </label>
                    <span id="file-name" class="text-sm text-gray-500">Pas de fichier choisi</span>
                </div>
                <input type="file" id="avatar" name="avatar" accept="image/*" class="hidden"
                       onchange="document.getElementById('file-name').textContent = this.files.length ? this.files[0].name : 'No file chosen'">
                <p class="text-xs text-gray-500 mt-1">JPG, PNG or GIF (Max. 2Mo)</p>
            </div>
        </div>

        <div>
            <label for="name" class="block text-lens-dark font-medium mb-1">Nom</label>
            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
        </div>

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>
        </div>

        <div class="flex justify-end pt-4">
            <button type="submit">
                Savegarder les changements
            </button>
        </div>
    </form>

@endsection
