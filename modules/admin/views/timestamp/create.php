<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Timestamp $model */

$this->title = 'Create Timestamp';
$this->params['breadcrumbs'][] = ['label' => 'Timestamps', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="timestamp-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
