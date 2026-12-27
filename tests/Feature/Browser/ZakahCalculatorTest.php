<?php

declare(strict_types=1);

it('navigates to the zakah calculator and calculates each category using its nisab and rate', function () {
    $page = visit('/', ['waitUntil' => 'domcontentloaded']);

    resetBrowserState($page);
    hashAction($page, '#zakah-calculator', true);

    waitForScript($page, homeDataScript('data.activeView'), 'zakah-calculator');
    $calculator = <<<'JS'
window.Alpine.$data(document.querySelector('[data-zakah-calculator]'))
JS;
    waitForScript($page, "Boolean({$calculator})", true);

    $page->script("{$calculator}.money.silverPrice = 1;");
    $page->script("{$calculator}.money.cash = 594;");
    $page->script("{$calculator}.money.hawlElapsed = true;");
    expect($page->script("{$calculator}.wealthZakah"))->toBe(0);

    $page->script("{$calculator}.money.cash = 1000;");
    expect($page->script("{$calculator}.wealthZakah"))->toBe(25);

    $page->script("{$calculator}.crops.kilograms = 1000;");
    expect($page->script("{$calculator}.cropZakah"))->toBe(100);
    $page->script("{$calculator}.crops.irrigation = 'cost';");
    expect($page->script("{$calculator}.cropZakah"))->toBe(50);

    $page->script("{$calculator}.livestock.hawlElapsed = true;");
    $page->script("{$calculator}.livestock.freeGrazing = true;");
    $page->script("{$calculator}.livestock.camels = 50;");
    $page->script("{$calculator}.livestock.cattle = 70;");
    $page->script("{$calculator}.livestock.sheep = 400;");
    expect($page->script("{$calculator}.camelSchedule[0].count"))->toBe(1);
    expect($page->script("{$calculator}.camelSchedule[0].label"))->toBe('حقة');
    expect($page->script("{$calculator}.cattleSchedule.length"))->toBe(2);
    expect($page->script("{$calculator}.cattleSchedule[0].count"))->toBe(1);
    expect($page->script("{$calculator}.cattleSchedule[1].count"))->toBe(1);
    expect($page->script("{$calculator}.sheepSchedule[0].count"))->toBe(4);

    $page->script("{$calculator}.fitra.people = 4;");
    expect($page->script("{$calculator}.fitraSaa"))->toBe(4);

    $page->script("{$calculator}.minerals.silverPrice = 1;");
    $page->script("{$calculator}.minerals.value = 1000;");
    expect($page->script("{$calculator}.mineralZakah"))->toBe(25);

    $page->script("{$calculator}.rikaz.value = 1000;");
    expect($page->script("{$calculator}.rikazZakah"))->toBe(200);
});