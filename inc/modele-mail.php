<?php
declare(strict_types=1);

?>
<!--Modèle du mail, les valeurs sont sécurisées avec la fonction e() qui évite les failles XSS et on affiche les valeurs du tableau $signalement et le prénom du membre-->
<div style="font-family: Arial, sans-serif; max-width: 560px; margin: 0 auto; background: #ffffff; color: #1f2937; border: 2px solid #1f2937;">
    <div style="background: #1f2937; color: #ffffff; padding: 16px 20px; border-bottom: 8px solid #facc15;">
        <h1 style="margin: 0; font-size: 20px;">Nouveau signalement</h1>
        <p style="margin: 4px 0 0; color: #facc15;">Campus Incident</p>
    </div>

    <div style="padding: 20px;">
        <p style="display: inline-block; margin: 0 0 16px; padding: 4px 10px; background: #facc15; font-weight: bold;"><?= e($signalement['categorie']) ?></p>
        <h2 style="margin: 0 0 16px; font-size: 18px;"><?= e($signalement['titre']) ?></h2>

        <p style="margin: 0 0 8px;"><strong>Lieu :</strong> <?= e($signalement['lieu']) ?></p>
        <p style="margin: 0 0 8px;"><strong>Date :</strong> <?= e($signalement['cree_le']) ?></p>
        <p style="margin: 0 0 16px;"><strong>Signalé par :</strong> <?= e($membre['prenom']) ?></p>

        <p style="margin: 0 0 16px; padding: 12px; background: #f1f5f9; border-left: 4px solid #facc15;"><?= e($signalement['description']) ?></p>

        <img src="http://localhost:8000/photos/<?= e($signalement['photo']) ?>" alt="Photo du problème" style="display: block; max-width: 100%; height: auto;">
    </div>
</div>