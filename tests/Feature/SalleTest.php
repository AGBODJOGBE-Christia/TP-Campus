<?php
use App\Models\Salle;
use App\Models\User;

test('un admin peut fermer une salle avec un motif ', function () {
    $admin = User::factory()->admin()->create();
    $salle = Salle::create([
        'salle' => 'Salle 01',
        'status' => 'ouverte',
        'motif' => '',
    ]);

    $response = $this->actingAs($admin)->post(route('admin.salle.close',$salle),[
        'motif' => 'Travaux',
        ]);
     
    $response ->assertRedirect();
    $this->assertDatabaseHas('salles',[
        'id' => $salle->id,
        'motif' => 'Travaux',
    ]);
});

test('un admin peut ouvrir une salle', function () {
    $admin = User::factory()->admin()->create();
    $salle = Salle::create([
        'salle' => 'Salle 01',
        'status' => 'fermee',
        'motif' => 'Travaux',
    ]);

    $response = $this->actingAs($admin)->post(route('admin.salle.open',$salle));
     
    $response ->assertRedirect();
    $this->assertDatabaseHas('salles',[
        'id' => $salle->id,
        'status' => 'ouverte',
        'motif' => null,
    ]);
});
