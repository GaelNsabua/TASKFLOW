<?php

// Cas de base
// ===========

/* test('Cas de base : renvoie majeur', function () {
    $result = estMajeur(20);
    expect($result)->toBeTrue();
});

test('Cas de base : renvoie mineur', function () {
    $result = estMajeur(16);
    expect($result)->toBeFalse();
});

test("Cas de base : renvoie une exception pour un age négatif", function () {
    expect(fn() => estMajeur(-5))->toThrow(\InvalidArgumentException::class);
    expect(fn() => estMajeur(-5))->toThrow("L'âge ne peut pas être négatif");
});*/

// Cas limite
// ===========

/*test('Cas limite : renvoie majeur pour age egale à 18', function () {
    $result = estMajeur(18);
    expect($result)->toBeTrue();
});

test('Cas limite : renvoie mineur pour age égale à 17', function () {
    $result = estMajeur(17);
    expect($result)->toBeFalse();
});

test('Cas limite : renvoie mineur pour age égale à 0', function () {
    $result = estMajeur(0);
    expect($result)->toBeFalse();
});

test('Cas limite : renvoie une exception pour age égale à -1', function () {
    expect(fn() => estMajeur(-1))->toThrow(\InvalidArgumentException::class);
    expect(fn() => estMajeur(-1))->toThrow("L'âge ne peut pas être négatif");
});

test('Cas limite : renvoie une exception pour l\'age negatif limite selon PHP', function () {
    expect(fn() => estMajeur(PHP_INT_MIN))->toThrow(\InvalidArgumentException::class);
    expect(fn() => estMajeur(PHP_INT_MIN))->toThrow("L'âge ne peut pas être négatif");
});

test('Cas limite : renvoie majeur pour l\'age limite selon PHP', function () {
    $result = estMajeur(PHP_INT_MAX);
    expect($result)->toBeTrue();
});*/

// Cas d'exceptions
// ================
/*test('Cas d\'exception : renvoie une exception pour une valeur invalide (entier trop petit)', function () {
    expect(fn() => estMajeur(PHP_INT_MIN - 1))->toThrow(\InvalidArgumentException::class);
});

test('Cas d\'exception : renvoie une exception pour une valeur invalide (entier trop grand)', function () {
    expect(fn() => estMajeur((PHP_INT_MAX + 1)))->toThrow(TypeError::class);
});*/


