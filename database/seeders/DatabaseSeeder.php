<?php

namespace Database\Seeders;

use App\Models\Attestation;
use App\Models\Encadrant;
use App\Models\Evaluation;
use App\Models\Stage;
use App\Models\Stagiaire;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@gestion.test'],
            ['name' => 'Administrateur', 'password' => Hash::make('password'), 'role' => 'admin']
        );

        $u1 = User::updateOrCreate(
            ['email' => 'stagiaire@gestion.test'],
            ['name' => 'Stagiaire Demo', 'password' => Hash::make('password'), 'role' => 'stagiaire']
        );

        $s1 = Stagiaire::create(['user_id' => $u1->id, 'nom' => 'Dupont', 'prenom' => 'Alice', 'email' => 'alice@exemple.com', 'telephone' => '0600000001', 'filiere' => 'Informatique', 'etablissement' => 'IUT']);
        $s2 = Stagiaire::create(['nom' => 'Martin', 'prenom' => 'Karim', 'email' => 'karim@exemple.com', 'telephone' => '0600000002', 'filiere' => 'Réseaux', 'etablissement' => 'EST']);

        $e1 = Encadrant::create(['nom' => 'Bernard', 'prenom' => 'Sara', 'email' => 'sara@exemple.com', 'telephone' => '0700000001', 'specialite' => 'Développement Web']);
        $e2 = Encadrant::create(['nom' => 'Leroy', 'prenom' => 'Yassine', 'email' => 'yassine@exemple.com', 'telephone' => '0700000002', 'specialite' => 'Systèmes']);

        $st1 = Stage::create(['stagiaire_id' => $s1->id, 'encadrant_id' => $e1->id, 'sujet' => 'Application de gestion', 'type' => 'PFE', 'date_debut' => '2026-02-01', 'date_fin' => '2026-05-01', 'statut' => 'termine', 'description' => 'Développement d\'une application Laravel.']);
        $st2 = Stage::create(['stagiaire_id' => $s2->id, 'encadrant_id' => $e2->id, 'sujet' => 'Administration réseau', 'type' => 'Initiation', 'date_debut' => '2026-06-01', 'date_fin' => '2026-07-01', 'statut' => 'en_cours', 'description' => 'Mise en place d\'un réseau local.']);

        Attestation::create(['stage_id' => $st1->id, 'numero' => 'ATT-2026-DEMO01', 'date_delivrance' => '2026-05-05', 'commentaire' => 'Très bon travail.']);
        Evaluation::create(['stage_id' => $st1->id, 'note' => 16, 'appreciation' => 'Sérieux et autonome.', 'date_evaluation' => '2026-05-02']);
    }
}
