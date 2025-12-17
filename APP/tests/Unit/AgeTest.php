<?php

test('renvoie majeur', function () {
    $result = estMajeur(20);
    expect($result)->toBeTrue();
});

test('renvoie mineur', function () {
    $result = estMajeur(16);
    expect($result)->toBeFalse();
});

test('renvoie majeur pour age egale à 18', function () {
    $result = estMajeur(18);
    expect($result)->toBeTrue();
});

test("renvoie une exception pour un age négatif", function () {
    expect(fn() => estMajeur(-5))->toThrow(\InvalidArgumentException::class);
    expect(fn() => estMajeur(-5))->toThrow("L'âge ne peut pas être négatif");
});