# MCD

```
    DEPOTS ||--o{ DISTANCES_DEPOT_ZONE : dessert
    ZONES_LIVRAISON ||--o{ DISTANCES_DEPOT_ZONE : est_desservie
    DISTANCES_DEPOT_ZONE ||--o{ TOURNEES : determine
    LIVREURS ||--o{ TOURNEES : effectue
    MOTOS ||--o{ TOURNEES : utilisee
    MOTOS ||--o{ PANNES_MOTO : subit
    MOTOS ||--o{ PARAMETRES_SALAIRE : possede

    DEPOTS {
        int id PK
        string nom
        string adresse
    }
    ZONES_LIVRAISON {
        int id PK
        string nom
        string description
    }
    DISTANCES_DEPOT_ZONE {
        int depot_id PK
        int zone_id PK
        decimal distance_km
    }
    LIVREURS {
        int id PK
        string nom
        string telephone
    }
    MOTOS {
        int id PK
        string immatriculation
        string marque
        string modele
    }
    TOURNEES {
        int id PK
        datetime debut
        datetime fin
        decimal recette
        decimal carburant
    }
    PANNES_MOTO {
        int id PK
        datetime debut
        datetime fin
    }
    PARAMETRES_SALAIRE {
        int id PK
        date applicable_a_partir_du
        decimal versement_minimum
        decimal taux_si_minimum_atteint
        decimal taux_si_inferieur
    }
```
