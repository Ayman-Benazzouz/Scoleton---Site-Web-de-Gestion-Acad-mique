<?php
namespace App\Scoleton\Controleur;

require __DIR__ . '/../Modele/Repository/EtudiantRepository.php';

use App\Scoleton\Modele\Repository\EtudiantRepository;
class ControleurAdmin
{
    public function consulterNotes($idEtudiant) {

        $notes = EtudiantRepository::recupererNotesParEtudiant($idEtudiant);


        $message = "Aucune note trouvée.";
        if (empty($notes)) {
            $notes = [];
        }
        var_dump($notes);

        self::afficherVue('vueGenerale.php', ['notes' => $notes, "cheminCorpsVue" => "/../vue/vueConsultationResultats.php"]);
    }

    private static function afficherVue(string $cheminVue, array $parametres = []) : void {
        extract($parametres); // Crée des variables à partir du tableau $parametres
        require_once __DIR__ . "/../vue/$cheminVue"; // Charge la vue
    }

}