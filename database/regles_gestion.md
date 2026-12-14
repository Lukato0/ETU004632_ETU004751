# Règles de gestion

## Tournees

1 - Une tournee correspond à un depart d'un depôt vers une zone de livraison, puis au retour au depôt
2 - La distance parcourue est connue à l'avance et depend du couple depôt de depart / zone de livraison Elle represente la distance totale de la tournee, aller-retour
3 - Chaque tournee est associee à un livreur, une moto, un depôt et une zone
4 - Une tournee possède une date et une heure de debut ainsi qu'une date et une heure de fin La fin doit être posterieure au debut
5 - Le livreur peut changer de moto d'un jour à l'autre, mais ne change pas de moto pendant une tournee
6 - La recette et le coût du carburant sont enregistres pour chaque tournee Ces montants ne peuvent pas être negatifs

## Motos et pannes

7 - Une panne concerne une moto et comprend une date et une heure de debut ainsi qu'une date et une heure de fin Une panne sans date de fin est consideree comme toujours en cours
8 - Une moto est indisponible pendant sa periode de panne Les periodes de panne ne doivent pas se chevaucher pour une même moto

## Salaire

9 - Le versement journalier associe à un livreur et une moto correspond au total des recettes de cette moto pour la journee
10 - Si ce versement atteint ou depasse le minimum defini pour la moto, le salaire est calcule avec le taux de 25 % Sinon, le taux de 8 % s'applique
11 - Le minimum et les taux peuvent être modifies Chaque modification doit avoir une date d'application afin de conserver l'historique et de pouvoir recalculer les salaires passes avec les paramètres qui etaient alors en vigueur
