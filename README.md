# 🍟 Frituur Momentum - Genk Editie
**Examen Laravel - "Creating Momentum"**

## Concept
Frituur Momentum is een lokaal platform voor de regio Genk om voedselverspilling in frituren tegen te gaan. Het lost het probleem op van overgebleven snacks aan het einde van de dag. 

De app is opgesplitst in twee omgevingen:
1. **Consumenten Webshop (`/`)**: Waar klanten beschikbare SnackBoxen kunnen bekijken en direct kunnen reserveren.
2. **Admin Dashboard (`/admin`)**: Waar frituuruitbaters hun aanbod beheren en binnengekomen reserveringen kunnen opvolgen.

## Technische Realisatie (Examenvoorwaarden)
- **Modellen & Relaties**: 
    - `Frituur`: De aanbieder (HasMany `SnackBox`).
    - `SnackBox`: Het product (BelongsTo `Frituur`).
- **Database**: Volledige migraties en seeders aanwezig voor een direct werkende testomgeving.
- **CRUD Operations**:
    - **Create**: Frituren kunnen nieuwe boxen toevoegen via het admin paneel.
    - **Read**: Dynamische weergave van beschikbare boxen voor klanten.
    - **Update**: De "Momentum Feature" waarbij een status-update (`is_reserved`) het product direct uit de shop haalt.
    - **Delete**: Admins kunnen boxen definitief verwijderen.
- **Creativiteit & Impact**: Focus op duurzaamheid en lokale economie in Genk.

## Hoe te starten
1. `composer install`
2. `php artisan migrate:fresh --seed`
3. `php artisan serve`
4. Bezoek `localhost:8000` voor klanten of `localhost:8000/admin` voor beheer.