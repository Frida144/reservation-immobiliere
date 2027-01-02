<?php

use App\Livewire\Catalogue;
use App\Models\Booking;
use App\Models\Property;
use Livewire\Livewire;

it('affiche le catalogue à un visiteur', function () {
    Property::factory()->create(['name' => 'Villa Azur']);

    $this->get('/')->assertOk()->assertSee('Villa Azur');
});
it('filtre les biens par texte', function () {
    Property::factory()->create(['name' => 'Villa Azur']);
    Property::factory()->create(['name' => 'Studio Central']);

    Livewire::test(Catalogue::class)
        ->set('search', 'Azur')
        ->assertSee('Villa Azur')
        ->assertDontSee('Studio Central');
});
it('masque les biens déjà réservés sur la période', function () {
    $booked = Property::factory()->create(['name' => 'Villa Azur']);
    Property::factory()->create(['name' => 'Studio Central']);
    Booking::factory()->for($booked)->create([
        'start_date' => today()->addDays(10),
        'end_date' => today()->addDays(15),
    ]);

    Livewire::test(Catalogue::class)
        ->set('startDate', today()->addDays(12)->toDateString())
        ->set('endDate', today()->addDays(14)->toDateString())
        ->assertSee('Studio Central')
        ->assertDontSee('Villa Azur')
        ->set('startDate', today()->addDays(15)->toDateString())
        ->set('endDate', today()->addDays(18)->toDateString())
        ->assertSee('Villa Azur');
});
it('signale une période invalide', function () {
    Livewire::test(Catalogue::class)
        ->set('startDate', today()->addDays(5)->toDateString())
        ->set('endDate', today()->addDays(3)->toDateString())
        ->assertHasErrors('endDate');
});
it('revient à la page 1 quand un filtre change', function () {
    Property::factory()->count(12)->create();

    Livewire::test(Catalogue::class)
        ->call('gotoPage', 2)
        ->assertSet('paginators.page', 2)
        ->set('search', 'a')
        ->assertSet('paginators.page', 1);
});
it('affiche un message quand aucun bien n\'est disponible', function () {
    Livewire::test(Catalogue::class)
        ->set('search', 'introuvable')
        ->assertSee('Aucun bien ne correspond');
});
