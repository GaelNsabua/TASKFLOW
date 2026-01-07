<?php

use TaskFlow\TaskFlow;

describe('F.1.3 : L\'utilisateur doit pouvoir marquer une tâche comme terminée', function () {
    test('une tâche qui vient d\'être créée n\'est pas complétée', function () {
        // ÉTANT DONNÉ une tâche active qui existe
        $task = new TaskFlow("Tâche de test");
        expect($task->isCompleted())->toBeFalse();
    });

    test('une tâche est complétée après avoir été marquée comme terminée', function () {
        // ÉTANT DONNÉ une tâche active qui existe
        $task = new TaskFlow("Tâche de test");
        $task->completeTask();
        expect($task->isCompleted())->toBeTrue();
    });
});