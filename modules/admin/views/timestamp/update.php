<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Timestamp $model */

$this->title = 'Update Timestamp: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Timestamps', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="timestamp-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
