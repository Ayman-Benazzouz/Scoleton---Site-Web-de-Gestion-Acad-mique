<?php
namespace App\Scoleton\Controleur;

use App\Scoleton\Modele\Repository\EtudiantRepository;

class ControleurResultat {

    public static function afficherNotesEtudiant() {
        if (isset($_GET['idEtudiant']) && !empty($_GET['idEtudiant'])) {
            $idEtudiant = $_GET['idEtudiant'];


            $notes = (new EtudiantRepository())->recupererNotesParEtudiant($idEtudiant);


            $message = empty($notes) ? "Aucune note trouvée pour cet étudiant." : '';


            self::afficherVue('vueGenerale.php', ['notes' => $notes, 'message' => $message , "cheminCorpsVue" => "/../vue/vueConsultationResultats.php"]);
        } else {
            echo "ID d'étudiant non fourni.";
        }
    }

    private static function afficherVue(string $cheminVue, array $parametres = []) : void {
        extract($parametres);
        require_once __DIR__ . '/../vue/' . $cheminVue;
    }
}