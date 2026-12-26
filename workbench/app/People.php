<?php

namespace Workbench\App;

use Illuminate\Support\Collection;

/** Invented people, kept in the session so the demo needs no database. */
final class People
{
    public const array ROLES = ['admin' => 'Administrator', 'member' => 'Member', 'viewer' => 'Only sees'];

    public const array SERVICES = ['billing' => 'Billing', 'support' => 'Support', 'reports' => 'Reports'];

    /** @return Collection<int, array{id: int, name: string, email: string, role: string, services: list<string>, active: bool}> */
    public function all(): Collection
    {
        return collect(session('people', fn () => $this->invented()));
    }

    /** @return array<string, mixed> */
    public function find(int $id): array
    {
        return $this->all()->firstWhere('id', $id) ?? abort(404);
    }

    /** @param  array<string, mixed>  $person */
    public function save(?int $id, array $person): void
    {
        $people = $this->all();

        session(['people' => $id === null
            ? $people->push(['id' => $people->max('id') + 1, 'services' => [], 'active' => false, ...$person])->all()
            : $people->map(fn (array $row) => $row['id'] === $id ? [...$row, ...$person] : $row)->all()]);
    }

    public function delete(int $id): void
    {
        session(['people' => $this->all()->reject(fn (array $row) => $row['id'] === $id)->values()->all()]);
    }

    /** @return list<array<string, mixed>> */
    private function invented(): array
    {
        $names = ['Ada Moss', 'Bruno Vale', 'Carla Reis', 'Dylan Park', 'Elena Cruz', 'Felix Stone', 'Grace Lund', 'Hugo Prado', 'Iris Wolfe', 'Jonas Beck', 'Kira Dunn', 'Leo Santoro', 'Mina Okafor', 'Noah Quill', 'Olga Brandt', 'Paulo Serra'];

        return array_map(fn (string $name, int $index) => [
            'id' => $index + 1,
            'name' => $name,
            'email' => str($name)->lower()->replace(' ', '.').'@example.com',
            'role' => array_keys(self::ROLES)[$index % 3],
            'services' => array_slice(array_keys(self::SERVICES), 0, $index % 4),
            'active' => $index % 5 !== 0,
        ], $names, array_keys($names));
    }
}
