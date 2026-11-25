<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Toon de publieke homepage van tandartspraktijk SmilePro.
     */
    public function index(): View
    {
        $practiceStats = [
            ['value' => '3', 'label' => 'Tandartsen'],
            ['value' => '2', 'label' => 'Mondhygiënisten'],
            ['value' => '4', 'label' => 'Tandartsassistenten'],
            ['value' => 'AVG', 'label' => 'Veilige gegevensopslag'],
        ];

        $treatments = [
            [
                'title' => 'Periodieke controle',
                'description' => 'Regelmatige controle van uw gebit en tandvlees om problemen vroegtijdig te signaleren en te voorkomen.',
                'icon' => 'check',
            ],
            [
                'title' => 'Mondhygiëne & preventie',
                'description' => 'Professionele gebitsreiniging en persoonlijk advies door onze mondhygiënisten voor gezond tandvlees.',
                'icon' => 'sparkle',
            ],
            [
                'title' => 'Restauratieve tandheelkunde',
                'description' => 'Zorgvuldige behandeling van gaatjes, vullingen en herstel van beschadigde tanden of kiezen.',
                'icon' => 'shield',
            ],
            [
                'title' => 'Tandvleesbehandeling',
                'description' => 'Gerichte zorg bij ontstoken tandvlees en parodontale klachten met een duidelijk behandelplan.',
                'icon' => 'heart',
            ],
            [
                'title' => 'Esthetische zorg',
                'description' => 'Natuurlijke verbetering van uw glimlach met aandacht voor gezondheid, functie en uitstraling.',
                'icon' => 'sun',
            ],
            [
                'title' => 'Spoedzorg & pijnklachten',
                'description' => 'Snelle beoordeling en behandeling bij acute kiespijn, afgebroken tanden of andere spoedgevallen.',
                'icon' => 'clock',
            ],
        ];

        $teamGroups = [
            [
                'count' => '3',
                'role' => 'Tandartsen',
                'description' => 'Verantwoordelijk voor controles, behandelplannen, uitvoering van behandelingen en zorgvuldige dossiervoering.',
            ],
            [
                'count' => '2',
                'role' => 'Mondhygiënisten',
                'description' => 'Gespecialiseerd in preventieve mondzorg, gebitsreiniging en begeleiding voor blijvend gezond tandvlees.',
            ],
            [
                'count' => '4',
                'role' => 'Tandartsassistenten',
                'description' => 'Ondersteunen bij behandelingen, verzorgen de patiëntontvangst en houden de praktijkplanning overzichtelijk.',
            ],
        ];

        $portalBenefits = [
            [
                'title' => 'Online afspraken beheren',
                'description' => 'Bekijk beschikbare tijdsloten, plan direct uw afspraak in en voorkom dubbele boekingen.',
            ],
            [
                'title' => 'Persoonlijke gegevens & AVG',
                'description' => 'Beheer veilig uw contactgegevens binnen een afgeschermde omgeving die rekening houdt met uw privacy.',
            ],
            [
                'title' => 'Behandelingen & facturen',
                'description' => 'Houd overzicht op uw afspraken, facturen en bevestigingen op één centrale plek.',
            ],
            [
                'title' => 'Directe communicatie & feedback',
                'description' => 'Ontvang bevestigingen en berichten van de praktijk en deel eenvoudig uw ervaring.',
            ],
        ];

        $openingHours = [
            ['day' => 'Maandag', 'hours' => '08:00 – 17:30'],
            ['day' => 'Dinsdag', 'hours' => '08:00 – 17:30'],
            ['day' => 'Woensdag', 'hours' => '08:00 – 17:30'],
            ['day' => 'Donderdag', 'hours' => '08:00 – 17:30'],
            ['day' => 'Vrijdag', 'hours' => '08:00 – 17:00'],
            ['day' => 'Zaterdag & zondag', 'hours' => 'Gesloten'],
        ];

        return view('public.home', [
            'practiceStats' => $practiceStats,
            'treatments' => $treatments,
            'teamGroups' => $teamGroups,
            'portalBenefits' => $portalBenefits,
            'openingHours' => $openingHours,
        ]);
    }
}
