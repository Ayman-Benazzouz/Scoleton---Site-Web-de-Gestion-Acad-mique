<?php
if(empty($messageErreur)) {
    echo "Problème avec l’utilisateur";
}else{
    /** @var String  $messageErreur */
    echo "Problème avec l’utilisateur : $messageErreur";
}
?>