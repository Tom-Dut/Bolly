@extends("layout.app")

@section('contenu')

    <div style="margin-top: 30px; border-top: 2px solid #eee; padding-top: 20px;">
        <h3 style="margin-bottom: 20px; font-size: 1.5rem; font-weight: bold;">Documents Joints</h3>

        <div style="display: flex; gap: 20px; flex-wrap: wrap;">

            <div style="flex: 1; min-width: 300px; border: 1px solid #ddd; padding: 15px; border-radius: 8px; background: #f9fafb;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                    <h4 style="font-weight: bold;">📄 Document PDF</h4>
                    <span style="background: #ef4444; color: white; padding: 2px 8px; border-radius: 4px; font-size: 0.8em;">PDF</span>
                </div>

                <iframe src="{{ asset('Document/Article-Dithyrambique.pdf') }}" width="100%" height="400px" style="border: 1px solid #ccc; border-radius: 4px;">
                    <p>Votre navigateur ne supporte pas l'affichage PDF.</p>
                </iframe>
            </div>

            <div style="flex: 1; min-width: 300px; border: 1px solid #ddd; padding: 15px; border-radius: 8px; background: #f9fafb;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                    <h4 style="font-weight: bold;">📄 Document PDF</h4>
                    <span style="background: #ef4444; color: white; padding: 2px 8px; border-radius: 4px; font-size: 0.8em;">PDF</span>
                </div>

                <iframe src="{{ asset('Document/Critique-Argumentée.pdf') }}" width="100%" height="400px" style="border: 1px solid #ccc; border-radius: 4px;">
                    <p>Votre navigateur ne supporte pas l'affichage PDF.</p>
                </iframe>
            </div>

        </div>
    </div>

@endsection