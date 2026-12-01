<?php
use App\Enums\Weekday;
use App\Models\Group;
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
        'status' => 'fermee',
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

test('un motif est obligatoire pour fermer une salle', function () {
    $admin = User::factory()->admin()->create();
    $salle = Salle::create([
        'salle' => 'Salle 05',
        'status' => 'ouverte',
    ]);

    $response = $this->actingAs($admin)->post(route('admin.salle.close', $salle), []);

    $response->assertSessionHasErrors('motif');
    $this->assertDatabaseHas('salles', [
        'id' => $salle->id,
        'status' => 'ouverte',
        'motif' => null,
    ]);
});

test('un utilisateur non administrateur ne peut pas fermer une salle', function () {
    $professor = User::factory()->professor()->create();
    $salle = Salle::create([
        'salle' => 'Salle 07',
        'status' => 'ouverte',
    ]);

    $response = $this->actingAs($professor)->post(route('admin.salle.close', $salle), [
        'motif' => 'Panne',
    ]);

    $response->assertForbidden();
    $this->assertDatabaseHas('salles', [
        'id' => $salle->id,
        'status' => 'ouverte',
    ]);
});

test('un cours ne peut pas être créé dans une salle fermée', function () {
    $professor = User::factory()->professor()->create();
    $group = Group::factory()->create();

    Salle::create([
        'salle' => 'Salle 12',
        'status' => 'fermee',
        'motif' => 'Inondation',
    ]);

    $response = $this->actingAs($professor)->post(route('courses.store'), [
        'title' => 'Bases de données',
        'room' => 'Salle 12',
        'day_of_week' => Weekday::Monday->value,
        'starts_at' => '08:00',
        'ends_at' => '10:00',
        'group_id' => $group->id,
    ]);

    $response->assertSessionHasErrors('room');
    $this->assertDatabaseCount('courses', 0);
});

test('un cours peut être créé dans une salle ouverte', function () {
    $professor = User::factory()->professor()->create();
    $group = Group::factory()->create();

    Salle::create([
        'salle' => 'Salle 21',
        'status' => 'ouverte',
    ]);

    $response = $this->actingAs($professor)->post(route('courses.store'), [
        'title' => 'Réseaux',
        'room' => 'Salle 21',
        'day_of_week' => Weekday::Tuesday->value,
        'starts_at' => '10:00',
        'ends_at' => '12:00',
        'group_id' => $group->id,
    ]);

    $response->assertRedirect(route('dashboard'));
    $this->assertDatabaseHas('courses', [
        'title' => 'Réseaux',
        'room' => 'Salle 21',
        'professor_id' => $professor->id,
    ]);
});

test('un cours déjà créé est encore vérifié comme impossible après fermeture', function () {
    $professor = User::factory()->professor()->create();
    $group = Group::factory()->create();

    $salle = Salle::create([
        'salle' => 'Salle 24',
        'status' => 'ouverte',
    ]);

    $this->actingAs($professor)->post(route('courses.store'), [
        'title' => 'Génie logiciel',
        'room' => 'Salle 24',
        'day_of_week' => Weekday::Wednesday->value,
        'starts_at' => '14:00',
        'ends_at' => '16:00',
        'group_id' => $group->id,
    ]);

    $admin = User::factory()->admin()->create();
    $this->actingAs($admin)->post(route('admin.salle.close', $salle), [
        'motif' => 'Travaux',
    ]);

    $this->assertDatabaseHas('courses', [
        'title' => 'Génie logiciel',
        'room' => 'Salle 24',
    ]);
    $this->assertDatabaseHas('salles', [
        'id' => $salle->id,
        'status' => 'fermee',
        'motif' => 'Travaux',
    ]);
});
