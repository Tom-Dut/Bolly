<?php

namespace Database\Seeders;

use App\Models\Accessibilite;
use App\Models\Audience;
use App\Models\Conclusion;
use App\Models\Rythme;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $table = [
            "Pour faire du sport",
            "Pour s'endormir",
            "Pour danser avec tout les copains",
            "Pour diminuer le stress",
            "Pour la stabilité du mental en SAE",
        ];

        foreach ($table as $t)
            Rythme::create(['texte' => $t]);

        $table = [
            "Pour les nouveaux auditeurs",
            "Pour les amateurs de musique",
            "Pour les mélomanes avertis",
            "Pour les passionnés de musique",
            "Pour les experts du son",
        ];

        foreach ($table as $t)
            Accessibilite::create(['texte' => $t]);

        $table = [
            "Avant d'écouter cette musique j'étais énervé, maintenant, je le suis encore plus",
            "Cette musique est rentré par une oreille et ressortie par l'autre directement",
            "Une musique sympa pour travailler",
            "Au moins une fois par jour dans ma playlist",
            "JE VIS POUR CETTE MUSIQUE!!!!",
        ];
        foreach ($table as $t)
            Conclusion::create(['texte' => $t]);



    }

}
