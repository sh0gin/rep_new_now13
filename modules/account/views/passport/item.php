<div class="border m-3 p-3">
    <?php

use app\models\DocType;

 if(!$model->passport_another) { ?>
    <div>
        Тип документа: <?= DocType::getTitleId($model->passport_type_id) ?>
    </div>
    <?php } else { ?>
    <div>
        Тип документа: <?= $model->passport_another ?>
    </div>
        <?php } ?>
    <div>
        Номер документ: <?= $model->passport_number ?>
    </div>
    <div>
        Действителен до: <?= $model->passport_expire ?>
    </div>
    <div>
        Статус: <span class="<?= $model->passport_expire >= date("Y-m-d") ? "bg-success" : "bg-danger" ?>"><?= $model->passport_expire >= date("Y-m-d") ? "Годен" : "Негоден" ?><span>
    </div>
</div>