<?php

test('Cas de base : renvoie majeur', function () {
    $result = estMajeur(20);
    expect($result)->toBeTrue();
});

test('Cas de base : renvoie mineur', function () {
    $result = estMajeur(16);
    expect($result)->toBeFalse();
});

test('Cas limite : renvoie majeur pour age egale à 18', function () {
    $result = estMajeur(18);
    expect($result)->toBeTrue();
});

test("Cas de base : renvoie une exception pour un age négatif", function () {
    expect(fn() => estMajeur(-5))->toThrow(\InvalidArgumentException::class);
    expect(fn() => estMajeur(-5))->toThrow("L'âge ne peut pas être négatif");
});

test('renvoie mineur pour age égale à 17', function () {
    $result = estMajeur(17);
    expect($result)->toBeFalse();
});

test('renvoie majeur pour age égale à 0', function () {
    $result = estMajeur(0);
    expect($result)->toBeFalse();
});

test('renvoie une exception pour age égale à -1', function () {
    expect(fn() => estMajeur(-1))->toThrow(\InvalidArgumentException::class);
    expect(fn() => estMajeur(-1))->toThrow("L'âge ne peut pas être négatif");
});